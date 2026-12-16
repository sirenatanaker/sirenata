<?php

namespace Modules\RTKCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;
use Modules\RTKCalculator\Models\RtkActivityLog;
use Modules\RTKCalculator\Models\RtkComment;
use Modules\RTKCalculator\Services\RtkCalculationOrchestrator;

class RtkCollaborationController extends Controller
{
    public function __construct(private readonly RtkCalculationOrchestrator $orchestrator) {}

    public function save(Request $request, int $projectId): JsonResponse
    {
        $project = Project::findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('editProjection', $project)) {
            $message = ($user && $project->isMember($user))
                ? 'Anggota tim hanya memiliki akses melihat dan berkomentar. Hanya Ketua Tim yang dapat mengubah data proyeksi.'
                : 'Akses ditolak untuk mengubah data proyeksi.';

            return response()->json(['success' => false, 'error' => $message], 403);
        }

        $validated = $request->validate([
            'nama_daerah' => ['required', 'string', 'max:100'],
            'hA' => ['required', 'integer'],
            'hZ' => ['required', 'integer'],
            'pA' => ['required', 'integer'],
            'pZ' => ['required', 'integer'],
            'jml_sheet' => ['nullable', 'integer', 'min:0'],
            'data' => ['required', 'string'],
            'expected_revision' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string', 'max:255'],
        ]);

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
            return response()->json([
                'success' => false,
                'conflict' => true,
                'error' => 'Data proyeksi telah diperbarui di sesi lain. Muat ulang revisi terbaru.',
                'latest_revision' => (int) $existing->revision,
            ], 409);
        }

        // Hitung snapshot 9 proyeksi di server menggunakan 9 Service PHP bila payload valid
        $computedJson = null;
        $decoded = json_decode($validated['data'], true);
        if (is_array($decoded) && ! empty($decoded['raw']) && ! empty($decoded['params'])) {
            $computed = $this->orchestrator->calculate(
                $decoded['raw'],
                $decoded['params'],
                $decoded['target'] ?? null
            );
            $computedJson = json_encode($computed);
        }

        $nextRevision = $existing ? ((int) $existing->revision + 1) : 1;

        if ($existing) {
            $existing->update([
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
                'last_edited_at' => now(),
            ]);
            $record = $existing;
            $record->revision = $nextRevision;
            $record->nama_daerah = trim($validated['nama_daerah']);
            $record->tahun_proj_awal = (int) $validated['pA'];
            $record->tahun_proj_akhir = (int) $validated['pZ'];
            $record->last_edited_at = now();
        } else {
            $record = ProjectRtkData::create([
                'project_id' => $project->id,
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
                'last_edited_at' => now(),
            ]);
        }

        $recentLog = RtkActivityLog::where('project_id', $project->id)
            ->where('user_id', $user->id)
            ->where('action', 'save_projection')
            ->where('created_at', '>=', now()->subMinutes(5))
            ->latest('created_at')
            ->first();

        $logSummary = $validated['summary'] ?? "Memperbarui proyeksi {$record->nama_daerah}";
        $logMeta = [
            'revision' => $record->revision,
            'tahun_proj' => "{$record->tahun_proj_awal}-{$record->tahun_proj_akhir}",
        ];

        if ($recentLog) {
            $recentLog->update([
                'rtk_data_id' => $record->id,
                'summary' => $logSummary,
                'meta' => $logMeta,
                'created_at' => now(),
            ]);
        } else {
            RtkActivityLog::create([
                'project_id' => $project->id,
                'rtk_data_id' => $record->id,
                'user_id' => $user->id,
                'action' => 'save_projection',
                'summary' => $logSummary,
                'meta' => $logMeta,
                'created_at' => now(),
            ]);
        }

        $this->forgetSyncMeta($project->id);

        return response()->json([
            'success' => true,
            'rtk_data_id' => $record->id,
            'revision' => (int) $record->revision,
            'last_edited_at' => $record->last_edited_at?->toIso8601String(),
            'has_computed_snapshot' => $computedJson !== null,
        ]);
    }

    public function sync(Request $request, int $projectId): JsonResponse
    {
        $project = Project::findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('viewProjection', $project)) {
            return response()->json(['success' => false, 'error' => 'Akses ditolak'], 403);
        }

        // Update presence heartbeat
        $presence = $this->touchPresence(
            $project->id,
            (string) $user->id,
            $user->profile?->full_name ?? $user->name,
            $project->roleFor($user) ?? 'member',
            (string) $request->query('indicator', ''),
            ! empty($user->profile?->avatar) ? $user->avatar_url : null
        );

        $sinceRevision = (int) $request->query('since_revision', 0);
        $meta = $this->getSyncMeta($project->id);

        if (! $meta['rtk_data_id']) {
            return response()->json([
                'success' => true,
                'changed' => false,
                'revision' => 0,
                'presence' => $presence,
                'open_comments_count' => $meta['open_comments_count'],
                'latest_comment_at' => $meta['latest_comment_at'],
            ]);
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

        // Muat payload JSON besar (data & computed_data) hanya ketika revisi benar-benar berubah
        if ($changed) {
            $blob = ProjectRtkData::select(['id', 'data', 'computed_data'])
                ->find($meta['rtk_data_id']);
            if ($blob) {
                $payload['data'] = $blob->data;
                $payload['computed_data'] = $blob->computed_data;
            }
        }

        return response()->json($payload);
    }

    public function comments(Request $request, int $projectId): JsonResponse
    {
        $project = Project::findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('viewProjection', $project)) {
            return response()->json(['success' => false, 'error' => 'Akses ditolak'], 403);
        }

        $query = RtkComment::with(['author.profile', 'resolver', 'replies.author.profile'])
            ->where('project_id', $project->id)
            ->whereNull('parent_id')
            ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at');

        if ($status = $request->query('status')) {
            if (in_array($status, ['open', 'resolved'], true)) {
                $query->where('status', $status);
            }
        }

        if ($indicator = $request->query('indicator_id')) {
            $query->where('indicator_id', $indicator);
        }

        $leaderIds = $this->resolveLeaderIds($project);
        $comments = $query->get()->map(fn (RtkComment $c) => $this->formatComment($c, $leaderIds));

        return response()->json([
            'success' => true,
            'comments' => $comments,
        ]);
    }

    public function storeComment(Request $request, int $projectId): JsonResponse
    {
        $project = Project::findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('viewProjection', $project)) {
            return response()->json(['success' => false, 'error' => 'Anda tidak memiliki akses ke proyek ini.'], 403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'indicator_id' => ['nullable', 'string', 'max:40'],
            'characteristic_id' => ['nullable', 'string', 'max:40'],
            'table_code' => ['nullable', 'string', 'max:32'],
            'row_label' => ['nullable', 'string', 'max:180'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId) {
            $parent = RtkComment::where('project_id', $project->id)
                ->whereNull('parent_id')
                ->find($parentId);
            if (! $parent) {
                return response()->json(['success' => false, 'error' => 'Komentar induk tidak ditemukan.'], 404);
            }
        }

        $rtkRecordId = ProjectRtkData::where('project_id', $project->id)
            ->orderByDesc('updated_at')
            ->value('id');

        $comment = RtkComment::create([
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

        $comment->load(['author.profile', 'resolver', 'replies.author.profile']);
        $this->forgetSyncMeta($project->id);
        $leaderIds = $this->resolveLeaderIds($project);

        return response()->json([
            'success' => true,
            'comment' => $this->formatComment($comment, $leaderIds),
        ], 201);
    }

    public function resolveComment(Request $request, int $projectId, int $commentId): JsonResponse
    {
        $project = Project::findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('viewProjection', $project)) {
            return response()->json(['success' => false, 'error' => 'Akses ditolak'], 403);
        }

        $comment = RtkComment::where('project_id', $project->id)
            ->whereNull('parent_id')
            ->findOrFail($commentId);

        if (! $user->can('editProjection', $project) && (string) $comment->user_id !== (string) $user->id) {
            return response()->json(['success' => false, 'error' => 'Hanya Ketua Tim atau pembuat komentar yang dapat menyelesaikan komentar ini.'], 403);
        }

        $isResolving = $comment->status !== 'resolved';
        $comment->update([
            'status' => $isResolving ? 'resolved' : 'open',
            'resolved_by' => $isResolving ? $user->id : null,
            'resolved_at' => $isResolving ? now() : null,
        ]);

        $comment->load(['author.profile', 'resolver', 'replies.author.profile']);
        $this->forgetSyncMeta($project->id);
        $leaderIds = $this->resolveLeaderIds($project);

        return response()->json([
            'success' => true,
            'comment' => $this->formatComment($comment, $leaderIds),
        ]);
    }

    public function deleteComment(Request $request, int $projectId, int $commentId): JsonResponse
    {
        $project = Project::findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('viewProjection', $project)) {
            return response()->json(['success' => false, 'error' => 'Akses ditolak'], 403);
        }

        $comment = RtkComment::where('project_id', $project->id)->findOrFail($commentId);

        if (! $user->can('editProjection', $project) && (string) $comment->user_id !== (string) $user->id) {
            return response()->json(['success' => false, 'error' => 'Anda tidak dapat menghapus komentar milik pengguna lain.'], 403);
        }

        $comment->delete();
        $this->forgetSyncMeta($project->id);

        return response()->json(['success' => true, 'deleted_id' => $commentId]);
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

            $latestCommentAt = RtkComment::where('project_id', $projectId)
                ->max('updated_at');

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
     * Ambil daftar ID Ketua Tim proyek sekali di awal agar formatComment() tidak memicu query per komentar.
     *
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
