<?php

namespace Modules\Project\Policies;

use App\Models\User;
use Modules\Project\Models\Project;

class ProjectPolicy
{
    /**
     * Anggota & Ketua Tim dapat melihat lembar kerja / data proyeksi selama proyek aktif atau selesai.
     */
    public function viewProjection(User $user, Project $project): bool
    {
        return $project->canViewProjection($user);
    }

    /**
     * Hanya Ketua Tim yang dapat mengubah / menyimpan data proyeksi ketika proyek berstatus On Progress.
     */
    public function editProjection(User $user, Project $project): bool
    {
        return $project->canEditProjection($user);
    }

    /**
     * Hanya Ketua Tim yang dapat menghapus sesi proyeksi ketika proyek berstatus On Progress.
     */
    public function deleteProjection(User $user, Project $project): bool
    {
        return $project->canEditProjection($user);
    }
}
