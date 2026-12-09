<?php

namespace Modules\Project\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectRtkData;

class KalkulatorController extends Controller
{
    public function sandbox()
    {
        if (Auth::user()?->isSwastaUser()) {
            abort(403, 'Layanan Penghitung RTK tidak tersedia untuk sektor Swasta.');
        }

        return redirect()->away('https://pusren.kemnaker.go.id/demo/mesin-rtk-makro/');
    }

    public function project($projectId)
    {
        $project = Project::with('participants')->findOrFail($projectId);
        $user = Auth::user();

        if (! $user || ! $user->can('viewProjection', $project)) {
            if ($user && $project->hasParticipant($user)) {
                abort(403, 'Lembar kerja proyeksi hanya dapat dibuka ketika proyek berstatus On Progress atau Selesai.');
            }

            abort(403, 'Anda bukan anggota proyek ini.');
        }

        $projectRole = $project->roleFor($user);
        $canEdit = $user->can('editProjection', $project);

        return view('project::kalkulator.index', [
            'mode'        => 'project',
            'projectId'   => $project->id,
            'project'     => $project,
            'projectRole' => $projectRole,
            'isLeader'    => $project->isLeader($user),
            'canEdit'     => $canEdit,
            'isReadOnly'  => ! $canEdit,
        ]);
    }

    public function save(Request $request)
    {
        $projectId = $request->input('project_id');

        if (!$projectId) {
            return response()->json(['success' => false, 'error' => 'project_id diperlukan'], 400);
        }

        $project = Project::find($projectId);
        if (!$project) {
            return response()->json(['success' => false, 'error' => 'Proyek tidak ditemukan'], 404);
        }

        $user = Auth::user();
        if (! $user || ! $user->can('editProjection', $project)) {
            $message = ($user && $project->isMember($user))
                ? 'Anggota tim hanya memiliki akses melihat (read-only). Hanya Ketua Tim yang dapat mengubah data proyeksi.'
                : (($user && $project->isLeader($user))
                    ? 'Data proyeksi tidak dapat diubah karena proyek tidak berstatus On Progress.'
                    : 'Akses ditolak');

            return response()->json(['success' => false, 'error' => $message], 403);
        }

        $namaDaerah = trim($request->input('nama_daerah', ''));
        $data = $request->input('data', '');

        if ($namaDaerah === '' || $data === '') {
            return response()->json(['success' => false, 'error' => 'Data tidak lengkap'], 400);
        }

        $hA = (int) $request->input('hA', 0);
        $hZ = (int) $request->input('hZ', 0);
        $pA = (int) $request->input('pA', 0);
        $pZ = (int) $request->input('pZ', 0);
        $sizeBytes = strlen($data);

        $record = ProjectRtkData::updateOrCreate(
            [
                'project_id' => $projectId,
                'tahun_hist_awal' => $hA,
                'tahun_hist_akhir' => $hZ,
                'tahun_proj_awal' => $pA,
                'tahun_proj_akhir' => $pZ,
            ],
            [
                'nama_daerah' => $namaDaerah,
                'jml_sheet' => (int) $request->input('jml_sheet', 0),
                'data' => $data,
                'size_bytes' => $sizeBytes,
                'updated_by' => $user->id,
            ]
        );

        return response()->json([
            'success' => true,
            'user_id' => $record->id,
            'kode_user' => (string) $projectId,
            'size_bytes' => $sizeBytes,
        ]);
    }

    public function load(Request $request)
    {
        $id = (int) $request->query('id', 0);

        if ($id <= 0) {
            return response()->json(['success' => false, 'error' => 'Parameter ?id diperlukan'], 400);
        }

        $record = ProjectRtkData::find($id);
        if (!$record) {
            return response()->json(['success' => false, 'error' => 'Data tidak ditemukan'], 404);
        }

        $project = Project::find($record->project_id);
        $user = Auth::user();

        if (! $project || ! $user || ! $user->can('viewProjection', $project)) {
            return response()->json(['success' => false, 'error' => 'Akses ditolak'], 403);
        }

        return response()->json([
            'success'      => true,
            'user_id'      => $record->id,
            'kode_user'    => (string) $record->project_id,
            'nama_daerah'  => $record->nama_daerah,
            'data'         => $record->data,
            'project_role' => $project->roleFor($user),
            'can_edit'     => $user->can('editProjection', $project),
        ]);
    }

    public function sessions(Request $request)
    {
        $user = Auth::user();

        $projectIds = Project::forUser($user)
            ->whereIn('status', [Project::STATUS_ON_PROGRESS, Project::STATUS_COMPLETED])
            ->pluck('id');

        $q = trim($request->query('q', ''));

        $query = ProjectRtkData::whereIn('project_id', $projectIds)
            ->select('id', 'project_id as kode_user', 'nama_daerah', 'tahun_hist_awal', 'tahun_hist_akhir', 'tahun_proj_awal', 'tahun_proj_akhir', 'jml_sheet', 'size_bytes', 'updated_by', 'created_at', 'updated_at');

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_daerah', 'like', "%{$q}%");
            });
        }

        $rows = $query->orderByDesc('updated_at')->limit(200)->get();

        return response()->json(['success' => true, 'users' => $rows]);
    }

    public function delete(Request $request)
    {
        $recordId = (int) ($request->input('user_id') ?? 0);

        if ($recordId <= 0) {
            return response()->json(['success' => false, 'error' => 'user_id tidak valid']);
        }

        $record = ProjectRtkData::find($recordId);
        if (!$record) {
            return response()->json(['success' => false, 'error' => "Record #{$recordId} tidak ditemukan"]);
        }

        $project = Project::find($record->project_id);
        $user = Auth::user();

        if (! $project || ! $user || ! $user->can('deleteProjection', $project)) {
            $message = ($project && $user && $project->isMember($user))
                ? 'Anggota tim tidak diperkenankan menghapus data proyeksi. Hanya Ketua Tim yang dapat menghapus.'
                : 'Akses ditolak';

            return response()->json(['success' => false, 'error' => $message], 403);
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'deleted_id' => $recordId,
            'kode_user' => (string) $record->project_id,
            'nama_daerah' => $record->nama_daerah,
        ]);
    }
}
