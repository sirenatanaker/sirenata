<?php

namespace Modules\RTKCalculator\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;
use Modules\RTKCalculator\Models\RtkActivityLog;
use Modules\RTKCalculator\Models\RtkComment;

class RtkCollaborationService
{
    public function __construct(private readonly RtkCalculationOrchestrator $orchestrator) {}

    public function saveProjection(int $projectId, ?User $user, array $validated): array
    {
        $project = Project::findOrFail($projectId);

        if (! $user || ! $user->can('editProjection', $project)) {
            $message = ($user && $project->isMember($user))
                ? 'Anggota tim hanya memiliki akses melihat dan berkomentar. Hanya Ketua Tim yang dapat mengubah data proyeksi.'
                : 'Akses ditolak untuk mengubah data proyeksi.';

            return ['status' => 403, 'body' => ['success' => false, 'error' => $message]];
        }

        $existing = ProjectRtkData::select(['id', 'project_id', 'revision'])
            ->where('project_id', $project->id)
            ->orderByDesc('updated_at')
            ->first();

        if (
            $existing
            && isset($validated['expected_revision'])
            && (int) $validated['expected_revision'] > 0
            && (int) $existing->revision > (int) $validated['expected_revision']
        ) {
            return [
                'status' => 409,
                'body' => [
                    'success' => false,
                    'conflict' => true,
                    'error' => 'Data proyeksi telah diperbarui di sesi lain. Muat ulang revisi terbaru.',
                    'latest_revision' => (int) $existing->revision,
                ],
            ];
        }

        $computedJson = $this->computeServerSnapshot($validated['data']);
        $nextRevision = $existing ? ((int) $existing->revision + 1) : 1;
        $now = now();

        $record = DB::transaction(function () use ($project, $user, $existing, $validated, $computedJson, $nextRevision, $now) {
            $attributes = [
                'nama_daerah' => trim($validated['nama_daerah']),
                'tahun_hist_awal' => (int) $validated['hA'],
                'tahun_hist_akhir' => (int) $validated['hZ'],
                'tahun_proj_awal' => (int) $validated['pA'],
                'tahun_proj_akhir' => (int) $validated['pZ'],
                'jml_sheet' => (int) ($validated['jml_sheet'] ?? 0),
                'data' => $validated['data'],
                'computed_data' => $computedJson,
                'size_bytes' => strlen($validated['data']),
                'revision' => $nextRevision,
                'updated_by' => $user->id,
                'last_edited_at' => $now,
            ];

            if ($existing) {
                $existing->update($attributes);
                $saved = $existing;
                $saved->fill($attributes);
            } else {
                $saved = ProjectRtkData::create(array_merge(['project_id' => $project->id], $attributes));
            }

            $this->upsertSaveActivityLog($project->id, $saved, $user->id, $validated['summary'] ?? null, $now);

            return $saved;
        });

        $this->forgetSyncMeta($project->id);

        return [
            'status' => 200,
            'body' => [
                'success' => true,
                'rtk_data_id' => $record->id,
                'revision' => (int) $record->revision,
                'last_edited_at' => $record->last_edited_at?->toIso8601String(),
                'has_computed_snapshot' => $computedJson !== null,
            ],
        ];
    }

    public function syncProject(int $projectId, ?User $user, int $sinceRevision, string $indicator): array
    {
        $project = Project::findOrFail($projectId);

        if (! $user || ! $user->can('viewProjection', $project)) {
            return ['status' => 403, 'body' => ['success' => false, 'error' => 'Akses ditolak']];
        }

        $presence = $this->touchPresence(
            $project->id,
            (string) $user->id,
            $user->profile?->full_name ?? $user->name,
            $project->roleFor($user) ?? 'member',
            $indicator,
            ! empty($user->profile?->avatar) ? $user->avatar_url : null
        );

        $meta = $this->getSyncMeta($project->id);

        if (! $meta['rtk_data_id']) {
            return [
                'status' => 200,
                'body' => [
                    'success' => true,
                    'changed' => false,
                    'revision' => 0,
                    'presence' => $presence,
                    'open_comments_count' => $meta['open_comments_count'],
                    'latest_comment_at' => $meta['latest_comment_at'],
                ],
            ];
        }

        $changed = (int) $meta['revision'] > $sinceRevision;
        $payload = [
            'success' => true,
            'changed' => $changed,
            'rtk_data_id' => $meta['rtk_data_id'],
            'revision' => (int) $meta['revision'],
            'nama_daerah' => $meta['nama_daerah'],
            'updated_by_name' => $meta['updated_by_name'],
            'last_edited_at' => $meta['last_edited_at'],
            'presence' => $presence,
            'open_comments_count' => $meta['open_comments_count'],
            'latest_comment_at' => $meta['latest_comment_at'],
        ];

        // Load large JSON columns only when client revision is behind server revision.
        if ($changed) {
            $blob = ProjectRtkData::select(['id', 'data', 'computed_data'])->find($meta['rtk_data_id']);
            if ($blob) {
                $payload['data'] = $blob->data;
                $payload['computed_data'] = $blob->computed_data;
            }
        }

        return ['status' => 200, 'body' => $payload];
    }

    public function listComments(int $projectId, ?User $user, ?string $status, ?string $indicatorId): array
    {
        $project = Project::findOrFail($projectId);

        if (! $user || ! $user->can('viewProjection', $project)) {
            return ['status' => 403, 'body' => ['success' => false, 'error' => 'Akses ditolak']];
        }

        $query = RtkComment::with(['author.profile', 'resolver', 'replies.author.profile'])
            ->where('project_id', $project->id)
            ->whereNull('parent_id')
            ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at');

        if ($status && in_array($status, ['open', 'resolved'], true)) {
            $query->where('status', $status);
        }

        if ($indicatorId) {
            $query->where('indicator_id', $indicatorId);
        }

        $leaderIds = $this->resolveLeaderIds($project);
        $comments = $query->get()->map(fn (RtkComment $c) => $this->formatComment($c, $leaderIds));

        return ['status' => 200, 'body' => ['success' => true, 'comments' => $comments]];
    }

    public function createComment(int $projectId, ?User $user, array $validated): array
    {
        $project = Project::findOrFail($projectId);

        if (! $user || ! $user->can('viewProjection', $project)) {
            return ['status' => 403, 'body' => ['success' => false, 'error' => 'Anda tidak memiliki akses ke proyek ini.']];
        }

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId) {
            $parentExists = RtkComment::where('project_id', $project->id)
                ->whereNull('parent_id')
                ->where('id', $parentId)
                ->exists();

            if (! $parentExists) {
                return ['status' => 404, 'body' => ['success' => false, 'error' => 'Komentar induk tidak ditemukan.']];
            }
        }

        $rtkRecordId = ProjectRtkData::where('project_id', $project->id)
            ->orderByDesc('updated_at')
            ->value('id');

        $comment = DB::transaction(function () use ($project, $user, $validated, $parentId, $rtkRecordId) {
            $created = RtkComment::create([
                'project_id' => $project->id,
                'rtk_data_id' => $rtkRecordId,
                'user_id' => $user->id,
                'parent_id' => $parentId,
                'indicator_id' => $validated['indicator_id'] ?? 'general',
                'characteristic_id' => $validated['characteristic_id'] ?? null,
                'table_code' => $validated['table_code'] ?? null,
                'row_label' => $validated['row_label'] ?? null,
                'year' => $validated['year'] ?? null,
                'body' => trim($validated['body']),
                'status' => 'open',
            ]);

            if ($parentId) {
                RtkComment::where('id', $parentId)->update(['updated_at' => now()]);
            }

            return $created;
        });

        $comment->load(['author.profile', 'resolver', 'replies.author.profile']);
        $this->forgetSyncMeta($project->id);

        return [
            'status' => 201,
            'body' => [
                'success' => true,
                'comment' => $this->formatComment($comment, $this->resolveLeaderIds($project)),
            ],
        ];
    }

    public function toggleResolveComment(int $projectId, int $commentId, ?User $user): array
    {
        $project = Project::findOrFail($projectId);

        if (! $user || ! $user->can('viewProjection', $project)) {
            return ['status' => 403, 'body' => ['success' => false, 'error' => 'Akses ditolak']];
        }

        $comment = RtkComment::where('project_id', $project->id)
            ->whereNull('parent_id')
            ->findOrFail($commentId);

        if (! $user->can('editProjection', $project) && (string) $comment->user_id !== (string) $user->id) {
            return [
                'status' => 403,
                'body' => ['success' => false, 'error' => 'Hanya Ketua Tim atau pembuat komentar yang dapat menyelesaikan komentar ini.'],
            ];
        }

        $isResolving = $comment->status !== 'resolved';
        $comment->update([
            'status' => $isResolving ? 'resolved' : 'open',
            'resolved_by' => $isResolving ? $user->id : null,
            'resolved_at' => $isResolving ? now() : null,
        ]);

        $comment->load(['author.profile', 'resolver', 'replies.author.profile']);
        $this->forgetSyncMeta($project->id);

        return [
            'status' => 200,
            'body' => [
                'success' => true,
                'comment' => $this->formatComment($comment, $this->resolveLeaderIds($project)),
            ],
        ];
    }

    public function deleteComment(int $projectId, int $commentId, ?User $user): array
    {
        $project = Project::findOrFail($projectId);

        if (! $user || ! $user->can('viewProjection', $project)) {
            return ['status' => 403, 'body' => ['success' => false, 'error' => 'Akses ditolak']];
        }

        $comment = RtkComment::where('project_id', $project->id)->findOrFail($commentId);

        if (! $user->can('editProjection', $project) && (string) $comment->user_id !== (string) $user->id) {
            return ['status' => 403, 'body' => ['success' => false, 'error' => 'Anda tidak dapat menghapus komentar milik pengguna lain.']];
        }

        $comment->delete();
        $this->forgetSyncMeta($project->id);

        return ['status' => 200, 'body' => ['success' => true, 'deleted_id' => $commentId]];
    }

    private function computeServerSnapshot(string $rawJson): ?string
    {
        $decoded = json_decode($rawJson, true);
        if (! is_array($decoded) || empty($decoded['raw']) || empty($decoded['params'])) {
            return null;
        }

        $computed = $this->orchestrator->calculate(
            $decoded['raw'],
            $decoded['params'],
            $decoded['target'] ?? null
        );

        return json_encode($computed);
    }

    private function upsertSaveActivityLog(int $projectId, ProjectRtkData $record, string $userId, ?string $summary, $now): void
    {
        // Coalesce consecutive auto-saves within 5 minutes into one activity entry.
        $recentLog = RtkActivityLog::where('project_id', $projectId)
            ->where('user_id', $userId)
            ->where('action', 'save_projection')
            ->where('created_at', '>=', $now->copy()->subMinutes(5))
            ->latest('created_at')
            ->first();

        $logSummary = $summary ?? "Memperbarui proyeksi {$record->nama_daerah}";
        $logMeta = [
            'revision' => $record->revision,
            'tahun_proj' => "{$record->tahun_proj_awal}-{$record->tahun_proj_akhir}",
        ];

        if ($recentLog) {
            $recentLog->update([
                'rtk_data_id' => $record->id,
                'summary' => $logSummary,
                'meta' => $logMeta,
                'created_at' => $now,
            ]);

            return;
        }

        RtkActivityLog::create([
            'project_id' => $projectId,
            'rtk_data_id' => $record->id,
            'user_id' => $userId,
            'action' => 'save_projection',
            'summary' => $logSummary,
            'meta' => $logMeta,
            'created_at' => $now,
        ]);
    }

    private function touchPresence(int $projectId, string $userId, string $name, string $role, string $indicator, ?string $avatar = null): array
    {
        $key = "rtk_presence:{$projectId}";
        $ttl = (int) config('rtkcalculator.presence_ttl_seconds', 25);
        $now = now()->timestamp;
        $entries = Cache::get($key, []);

        $entries[$userId] = [
            'user_id' => $userId,
            'name' => $name,
            'role' => $role,
            'indicator' => $indicator,
            'avatar' => $avatar,
            'seen_at' => $now,
        ];

        $active = [];
        foreach ($entries as $uid => $item) {
            if (($now - (int) ($item['seen_at'] ?? 0)) <= $ttl) {
                $active[$uid] = $item;
            }
        }

        Cache::put($key, $active, $ttl + 10);

        return array_values($active);
    }

    private function getSyncMeta(int $projectId): array
    {
        return Cache::remember("rtk_sync_meta:{$projectId}", 30, function () use ($projectId) {
            $record = ProjectRtkData::select([
                'id',
                'project_id',
                'nama_daerah',
                'revision',
                'updated_by',
                'last_edited_at',
                'updated_at',
            ])
                ->with('updater:id,name')
                ->where('project_id', $projectId)
                ->orderByDesc('updated_at')
                ->first();

            $openCommentsCount = RtkComment::where('project_id', $projectId)
                ->whereNull('parent_id')
                ->where('status', 'open')
                ->count();

            $latestCommentAt = RtkComment::where('project_id', $projectId)->max('updated_at');

            return [
                'rtk_data_id' => $record?->id,
                'revision' => (int) ($record?->revision ?? 0),
                'nama_daerah' => $record?->nama_daerah,
                'updated_by_name' => $record?->updater?->name,
                'last_edited_at' => $record?->last_edited_at?->toIso8601String() ?? $record?->updated_at?->toIso8601String(),
                'open_comments_count' => $openCommentsCount,
                'latest_comment_at' => $latestCommentAt,
            ];
        });
    }

    private function forgetSyncMeta(int $projectId): void
    {
        Cache::forget("rtk_sync_meta:{$projectId}");
    }

    /**
     * @return array<int, string>
     */
    private function resolveLeaderIds(Project $project): array
    {
        $ids = [];
        if ($project->team_leader) {
            $ids[] = (string) $project->team_leader;
        }

        $pivotLeaderIds = $project->participants()
            ->wherePivot('role', Project::ROLE_LEADER)
            ->pluck('users.id')
            ->map(fn ($id) => (string) $id)
            ->all();

        return array_values(array_unique(array_merge($ids, $pivotLeaderIds)));
    }

    /**
     * @param  array<int, string>  $leaderIds
     */
    private function formatComment(RtkComment $c, array $leaderIds): array
    {
        $authorId = $c->author?->id ?? $c->user_id;
        $authorRole = ($authorId && in_array((string) $authorId, $leaderIds, true)) ? 'leader' : 'member';

        return [
            'id' => $c->id,
            'parent_id' => $c->parent_id,
            'indicator_id' => $c->indicator_id,
            'characteristic_id' => $c->characteristic_id,
            'table_code' => $c->table_code,
            'row_label' => $c->row_label,
            'year' => $c->year,
            'body' => $c->body,
            'status' => $c->status,
            'author' => [
                'id' => $c->author?->id,
                'name' => $c->author?->profile?->full_name ?? $c->author?->name ?? 'Pengguna',
                'role' => $authorRole,
                'avatar' => ! empty($c->author?->profile?->avatar) ? $c->author->avatar_url : null,
            ],
            'resolver_name' => $c->resolver?->name,
            'resolved_at' => $c->resolved_at?->toIso8601String(),
            'created_at' => $c->created_at?->toIso8601String(),
            'created_human' => $c->created_at?->copy()->locale('id')->diffForHumans(),
            'replies' => $c->relationLoaded('replies')
                ? $c->replies->map(fn (RtkComment $r) => $this->formatComment($r, $leaderIds))->values()->all()
                : [],
        ];
    }
}
