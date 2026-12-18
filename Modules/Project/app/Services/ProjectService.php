<?php

namespace Modules\Project\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Project\Enums\ProjectType;
use Modules\Project\Models\Project;

class ProjectService
{
    public function paginateFiltered(
        ProjectType $type,
        ?string $search = null,
        ?string $status = null,
        int $limit = 10
    ): LengthAwarePaginator {
        return Project::with('leader')
            ->latest()
            ->where('type', $type->value)
            ->when($search, fn($query) => $query->where('name', 'like', '%' . $search . '%'))
            ->when($status, fn($query) => $query->where('status', $status))
            ->paginate($limit)
            ->withQueryString();
    }

    public function createProject(array $data, ProjectType $type): Project
    {
        return Project::create([
            'name' => $data['proyekName'],
            'start_date' => $data['startDate'],
            'end_date' => $data['endDate'],
            'duration' => $data['duration'],
            'created_by' => Auth::id(),
            'team_leader' => $data['teamLeader'],
            'team_members' => $data['teamMembers'],
            'type' => $type->value,
            'status' => 'On Progress',
        ]);
    }

    public function updateProject(Project $project, array $data): Project
    {
        $project->update([
            'name' => $data['proyekName'],
            'start_date' => $data['startDate'],
            'end_date' => $data['endDate'],
            'duration' => $data['duration'],
            'team_leader' => $data['teamLeader'],
            'team_members' => $data['teamMembers'],
        ]);

        return $project;
    }

    public function deleteProject(Project $project): void
    {
        $project->delete();
    }

    public function getUsersByScope(?string $provinceCode = null, ?string $regencyCode = null)
    {
        $query = User::role('user')->nonSwasta();

        if ($regencyCode) {
            $query->whereHas('scopeArea', function ($q) use ($regencyCode) {
                $q->where('regency_code', $regencyCode);
            });
        } elseif ($provinceCode) {
            $query->whereHas('scopeArea', function ($q) use ($provinceCode) {
                $q->where('province_code', $provinceCode)
                  ->whereNull('regency_code');
            });
        } else {
            $query->where(function ($q) {
                $q->doesntHave('scopeArea')
                    ->orWhereHas('scopeArea', function ($sq) {
                        $sq->whereNull('province_code')->whereNull('regency_code');
                    });
            });
        }

        return $query->get();
    }

    /**
     * Filter query user agar hanya menyertakan user yang telah menyelesaikan 100%
     * seluruh kursus prasyarat (berdasarkan course_id Master Kursus, lintas semua event/gelombang).
     *
     * @param  array<int, string>  $prerequisiteCourseIds
     */
    public static function applyCoursePrerequisites(Builder $usersQuery, array $prerequisiteCourseIds): Builder
    {
        $courseIds = array_values(array_unique(array_filter(
            array_map(static fn ($id) => trim((string) $id), $prerequisiteCourseIds),
            static fn (string $id) => $id !== ''
        )));

        if (empty($courseIds)) {
            return $usersQuery;
        }

        return $usersQuery->whereIn('id', function ($query) use ($courseIds) {
            $query->select('user_id')
                ->from('course_student')
                ->whereIn('course_id', $courseIds)
                ->where(function ($sub) {
                    $sub->where('progress', '>=', 100)
                        ->orWhere('status', 'completed');
                })
                ->groupBy('user_id')
                ->havingRaw('COUNT(DISTINCT course_id) = ?', [count($courseIds)]);
        });
    }

    /**
     * Ambil peta user_id => [course_id, ...] (UUID string) yang telah 100% diselesaikan
     * oleh masing-masing user lintas semua event/gelombang.
     *
     * @param  array<int, string>  $userIds
     * @return array<string, array<int, string>>
     */
    public static function getCompletedCourseIdsByUser(array $userIds): array
    {
        if (empty($userIds)) {
            return [];
        }

        $rows = DB::table('course_student')
            ->select('user_id', 'course_id')
            ->whereIn('user_id', $userIds)
            ->where(function ($sub) {
                $sub->where('progress', '>=', 100)
                    ->orWhere('status', 'completed');
            })
            ->distinct()
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $uid = (string) $row->user_id;
            $cid = (string) $row->course_id;
            $map[$uid][] = $cid;
        }

        return $map;
    }

    /**
     * Ringkasan jumlah proyek daerah (Provinsi + Kab/Kota) dikelompokkan per provinsi.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getRegionalProvinceSummaries(): Collection
    {
        $regionalProjects = Project::with(['creator.scopeArea.province'])
            ->whereIn('type', [ProjectType::PROVINSI->value, ProjectType::KAB_KOTA->value])
            ->get(['id', 'type', 'status', 'approved_at', 'created_by']);

        $grouped = [];

        foreach ($regionalProjects as $project) {
            $province = $project->creator?->scopeArea?->province;
            $code = $province?->code ? (string) $province->code : 'unassigned';
            $name = $province?->name ?: 'Wilayah Belum Tercatat';

            if (! isset($grouped[$code])) {
                $grouped[$code] = [
                    'code' => $code,
                    'name' => $name,
                    'total' => 0,
                    'provinsi_count' => 0,
                    'kab_kota_count' => 0,
                    'draft_count' => 0,
                    'waiting_team_count' => 0,
                    'on_progress_count' => 0,
                    'completed_count' => 0,
                    'expired_count' => 0,
                ];
            }

            $grouped[$code]['total']++;

            if ($project->type === ProjectType::PROVINSI->value) {
                $grouped[$code]['provinsi_count']++;
            } else {
                $grouped[$code]['kab_kota_count']++;
            }

            $status = $project->status ?? Project::STATUS_DRAFT;
            match ($status) {
                Project::STATUS_DRAFT => $grouped[$code]['draft_count']++,
                Project::STATUS_WAITING_TEAM => $grouped[$code]['waiting_team_count']++,
                Project::STATUS_ON_PROGRESS => $grouped[$code]['on_progress_count']++,
                Project::STATUS_COMPLETED => $grouped[$code]['completed_count']++,
                Project::STATUS_EXPIRED => $grouped[$code]['expired_count']++,
                default => null,
            };
        }

        return collect(array_values($grouped))
            ->sort(function (array $a, array $b) {
                if ($a['code'] === 'unassigned') {
                    return 1;
                }
                if ($b['code'] === 'unassigned') {
                    return -1;
                }

                $aNeedsAction = $a['draft_count'] + $a['expired_count'];
                $bNeedsAction = $b['draft_count'] + $b['expired_count'];
                if ($aNeedsAction !== $bNeedsAction) {
                    return $bNeedsAction <=> $aNeedsAction;
                }

                if ($a['total'] !== $b['total']) {
                    return $b['total'] <=> $a['total'];
                }

                return strcasecmp($a['name'], $b['name']);
            })
            ->values();
    }
}
