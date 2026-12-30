<?php

namespace Modules\RTKCalculator\Services;

use App\Models\User;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;
use Symfony\Component\HttpKernel\Exception\HttpException;

class RtkWorkspaceService
{
    public function getSandboxViewData(?User $user): array
    {
        if ($user?->isSwastaUser()) {
            throw new HttpException(403, 'Layanan Penghitung RTK tidak tersedia untuk pengguna non-ASN/Swasta.');
        }

        $user?->loadMissing(['scopeArea.province', 'scopeArea.regency']);

        return [
            'mode' => 'sandbox',
            'project' => null,
            'projectId' => null,
            'projectRole' => 'sandbox',
            'isLeader' => true,
            'canEdit' => true,
            'isReadOnly' => false,
            'rtkRecord' => null,
            'savedAtDisplay' => null,
            'scopeRegion' => $this->resolveScopeRegion(null, $user),
            'syncIntervalMs' => (int) config('rtkcalculator.sync_interval_ms', 4000),
        ];
    }

    public function getProjectViewData(int $projectId, ?User $user): array
    {
        $project = Project::with([
            'leader.scopeArea.province',
            'leader.scopeArea.regency',
            'creator.scopeArea.province',
            'creator.scopeArea.regency',
            'participants',
        ])->findOrFail($projectId);

        if (! $user || ! $user->can('viewProjection', $project)) {
            $message = ($user && $project->hasParticipant($user))
                ? 'Lembar kerja proyeksi hanya dapat dibuka ketika proyek berstatus On Progress atau Selesai.'
                : 'Anda bukan anggota proyek ini.';

            throw new HttpException(403, $message);
        }

        $user->loadMissing(['scopeArea.province', 'scopeArea.regency']);

        $canEdit = $user->can('editProjection', $project);
        $rtkRecord = ProjectRtkData::where('project_id', $project->id)
            ->orderByDesc('updated_at')
            ->first();

        $savedAt = $rtkRecord?->last_edited_at ?? $rtkRecord?->updated_at;
        $savedAtDisplay = $savedAt?->timezone(config('app.timezone'))->format('d/m/Y H.i');

        return [
            'mode' => 'project',
            'project' => $project,
            'projectId' => $project->id,
            'projectRole' => $project->roleFor($user),
            'isLeader' => $project->isLeader($user),
            'canEdit' => $canEdit,
            'isReadOnly' => ! $canEdit,
            'rtkRecord' => $rtkRecord,
            'savedAtDisplay' => $savedAtDisplay,
            'scopeRegion' => $this->resolveScopeRegion($project, $user),
            'syncIntervalMs' => (int) config('rtkcalculator.sync_interval_ms', 4000),
        ];
    }

    /**
     * Pusat users without province_code and regency_code return null so region dropdown stays unlocked.
     */
    private function resolveScopeRegion(?Project $project, ?User $user): ?array
    {
        $scope = $project?->leader?->scopeArea
            ?? $project?->creator?->scopeArea
            ?? $user?->scopeArea;

        if (! $scope || (empty($scope->province_code) && empty($scope->regency_code))) {
            return null;
        }

        return [
            'province_code' => $scope->province_code ? preg_replace('/\D+/', '', (string) $scope->province_code) : null,
            'province_name' => $scope->province?->name,
            'regency_code' => $scope->regency_code ? preg_replace('/\D+/', '', (string) $scope->regency_code) : null,
            'regency_name' => $scope->regency?->name,
            'locked' => true,
        ];
    }
}
