<?php

namespace Modules\RTKCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;

class RtkWorkspaceController extends Controller
{
    public function sandbox()
    {
        if (Auth::user()?->isSwastaUser()) {
            abort(403, 'Layanan Penghitung RTK tidak tersedia untuk pengguna non-ASN/Swasta.');
        }

        return view('rtkcalculator::workspace', [
            'mode' => 'sandbox',
            'project' => null,
            'projectId' => null,
            'projectRole' => 'sandbox',
            'isLeader' => true,
            'canEdit' => true,
            'isReadOnly' => false,
            'rtkRecord' => null,
            'syncIntervalMs' => (int) config('rtkcalculator.sync_interval_ms', 4000),
        ]);
    }

    public function project(int $projectId)
    {
        $project = Project::with(['leader', 'participants'])->findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('viewProjection', $project)) {
            if ($user && $project->hasParticipant($user)) {
                abort(403, 'Lembar kerja proyeksi hanya dapat dibuka ketika proyek berstatus On Progress atau Selesai.');
            }

            abort(403, 'Anda bukan anggota proyek ini.');
        }

        $projectRole = $project->roleFor($user);
        $canEdit = $user->can('editProjection', $project);
        $rtkRecord = ProjectRtkData::where('project_id', $project->id)
            ->orderByDesc('updated_at')
            ->first();

        return view('rtkcalculator::workspace', [
            'mode' => 'project',
            'project' => $project,
            'projectId' => $project->id,
            'projectRole' => $projectRole,
            'isLeader' => $project->isLeader($user),
            'canEdit' => $canEdit,
            'isReadOnly' => ! $canEdit,
            'rtkRecord' => $rtkRecord,
            'syncIntervalMs' => (int) config('rtkcalculator.sync_interval_ms', 4000),
        ]);
    }
}
