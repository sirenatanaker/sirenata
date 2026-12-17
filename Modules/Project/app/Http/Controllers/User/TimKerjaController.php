<?php

namespace Modules\Project\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Modules\Project\Models\Project;
use Modules\RTKCalculator\Models\RtkComment;

class TimKerjaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user || $user->isSwastaUser()) {
            abort(403, 'Layanan Proyeksi RTK tidak tersedia untuk pengguna non-ASN/Swasta.');
        }

        $user->loadMissing(['scopeArea.province', 'scopeArea.regency']);

        $projects = Project::forUser($user)
            ->with([
                'leader.profile',
                'leader.scopeArea.province',
                'leader.scopeArea.regency',
                'creator.scopeArea.province',
                'creator.scopeArea.regency',
                'participants.profile',
                'rtkData' => fn ($q) => $q->with('updater.profile')->orderByDesc('updated_at'),
            ])
            ->latest()
            ->get();

        // Fallback untuk proyek lama yang team_members-nya belum tersinkron ke tabel pivot project_members
        $missingMemberIds = [];
        foreach ($projects as $project) {
            if ($project->participants->isEmpty() && is_array($project->team_members) && count($project->team_members) > 0) {
                foreach ($project->team_members as $mid) {
                    $missingMemberIds[] = (string) $mid;
                }
            }
        }

        $fallbackUsers = empty($missingMemberIds)
            ? collect()
            : User::with('profile')
                ->whereIn('id', array_values(array_unique($missingMemberIds)))
                ->get()
                ->keyBy('id');

        $openCommentsByProject = collect();
        if ($projects->isNotEmpty() && Schema::hasTable('rtk_comments')) {
            $openCommentsByProject = RtkComment::query()
                ->selectRaw('project_id, COUNT(*) as total')
                ->whereIn('project_id', $projects->pluck('id'))
                ->whereNull('parent_id')
                ->where('status', 'open')
                ->groupBy('project_id')
                ->pluck('total', 'project_id');
        }

        $projects->each(function (Project $project) use ($user, $fallbackUsers, $openCommentsByProject) {
            $leaderId = $project->team_leader ? (string) $project->team_leader : null;

            if ($project->participants->isNotEmpty()) {
                $members = $project->participants
                    ->filter(fn (User $u) => ($u->pivot?->role === Project::ROLE_MEMBER) && ((string) $u->id !== $leaderId))
                    ->values();
            } else {
                $members = collect(is_array($project->team_members) ? $project->team_members : [])
                    ->map(fn ($id) => $fallbackUsers->get((string) $id))
                    ->filter()
                    ->values();
            }

            $scope = $project->leader?->scopeArea
                ?? $project->creator?->scopeArea
                ?? $user->scopeArea;

            $regionLabel = null;
            if ($scope?->regency?->name) {
                $regionLabel = $scope->province?->name
                    ? "{$scope->regency->name}, {$scope->province->name}"
                    : $scope->regency->name;
            } elseif ($scope?->province?->name) {
                $regionLabel = $scope->province->name;
            }

            $project->setAttribute('resolved_members', $members);
            $project->setAttribute('resolved_region_label', $regionLabel);
            $project->setAttribute('latest_rtk', $project->rtkData->first());
            $project->setAttribute('open_comments_count', (int) ($openCommentsByProject[$project->id] ?? 0));
        });

        return view('project::tim-kerja.index', compact('projects'));
    }
}
