<?php

namespace Modules\Project\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\LMS\Models\Course;
use Modules\Project\Enums\ProjectType;
use Modules\Project\Models\Project;
use Modules\User\Models\UserProfile;
use Modules\User\Models\UserScope;

class RegionalProjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensureJabarProvinceTeamUsers();

        $adminJabar = $this->findProvinceAdmin('32');
        $adminSumut = $this->findProvinceAdmin('12');
        $adminJakarta = $this->findProvinceAdmin('31');
        $adminAceh = $this->findProvinceAdmin('11');

        $adminKotaBandung = $this->findRegencyAdmin('32.73');
        $adminKabBandung = $this->findRegencyAdmin('32.04');
        $adminKotaMedan = $this->findRegencyAdmin('12.71');

        $jabarUsers = $this->findProvinceUsers('32');
        $sumutUsers = $this->findProvinceUsers('12');
        $kotaBandungUsers = $this->findRegencyUsers('32.73');
        $kotaMedanUsers = $this->findRegencyUsers('12.71');

        $jabarCourseId = $this->findSharedCompletedCourseId($jabarUsers) ?? Course::orderBy('name')->value('id');
        $sumutCourseId = $this->findSharedCompletedCourseId($sumutUsers) ?? Course::orderBy('name')->value('id');

        $definitions = [
            // 1. Provinsi - On Progress (siap uji Tim Kerja & Penghitung RTK: Ketua edit, Anggota read-only)
            [
                'name'                    => 'RTKD Provinsi Jawa Barat 2026–2030',
                'type'                    => ProjectType::PROVINSI->value,
                'status'                  => Project::STATUS_ON_PROGRESS,
                'created_by'              => $adminJabar?->id,
                'team_leader'             => $jabarUsers[0]->id ?? null,
                'team_members'            => $jabarUsers->slice(1, 4)->pluck('id')->values()->all(),
                'start_date'              => now()->subDays(14)->toDateString(),
                'end_date'                => now()->addMonths(4)->toDateString(),
                'duration'                => 135,
                'approved_at'             => now()->subDays(16),
                'is_prerequisite_active'  => (bool) $jabarCourseId,
                'prerequisite_course_id'  => $jabarCourseId,
                'prerequisite_course_ids' => $jabarCourseId ? [$jabarCourseId] : null,
            ],

            // 2. Kab/Kota - On Progress (siap uji Tim Kerja level Kab/Kota)
            [
                'name'                    => 'RTKD Kota Bandung Sektor Jasa & Ekonomi Kreatif 2026',
                'type'                    => ProjectType::KAB_KOTA->value,
                'status'                  => Project::STATUS_ON_PROGRESS,
                'created_by'              => $adminKotaBandung?->id,
                'team_leader'             => $kotaBandungUsers[0]->id ?? null,
                'team_members'            => isset($kotaBandungUsers[1]) ? [$kotaBandungUsers[1]->id] : [],
                'start_date'              => now()->subDays(7)->toDateString(),
                'end_date'                => now()->addMonths(3)->toDateString(),
                'duration'                => 97,
                'approved_at'             => now()->subDays(10),
                'is_prerequisite_active'  => false,
                'prerequisite_course_id'  => null,
                'prerequisite_course_ids' => null,
            ],

            // 3. Provinsi - Menunggu Tim (siap uji penentuan Ketua & Anggota Tim oleh Admin Prov Sumut)
            [
                'name'                    => 'RTKD Provinsi Sumatera Utara 2026–2030',
                'type'                    => ProjectType::PROVINSI->value,
                'status'                  => Project::STATUS_WAITING_TEAM,
                'created_by'              => $adminSumut?->id,
                'team_leader'             => null,
                'team_members'            => [],
                'start_date'              => now()->addDays(5)->toDateString(),
                'end_date'                => now()->addMonths(5)->toDateString(),
                'duration'                => 150,
                'approved_at'             => now()->subDays(3),
                'is_prerequisite_active'  => (bool) $sumutCourseId,
                'prerequisite_course_id'  => $sumutCourseId,
                'prerequisite_course_ids' => $sumutCourseId ? [$sumutCourseId] : null,
            ],

            // 4. Kab/Kota - Draft (siap uji persetujuan & prasyarat oleh Admin Pusat)
            [
                'name'                    => 'RTKD Kabupaten Bandung Sektor Industri Tekstil 2026',
                'type'                    => ProjectType::KAB_KOTA->value,
                'status'                  => Project::STATUS_DRAFT,
                'created_by'              => $adminKabBandung?->id,
                'team_leader'             => null,
                'team_members'            => [],
                'start_date'              => now()->addDays(14)->toDateString(),
                'end_date'                => now()->addMonths(4)->toDateString(),
                'duration'                => 110,
                'approved_at'             => null,
                'is_prerequisite_active'  => false,
                'prerequisite_course_id'  => null,
                'prerequisite_course_ids' => null,
            ],

            // 5. Provinsi - Draft (siap uji persetujuan & prasyarat oleh Admin Pusat)
            [
                'name'                    => 'RTKD Provinsi DKI Jakarta 2026–2030',
                'type'                    => ProjectType::PROVINSI->value,
                'status'                  => Project::STATUS_DRAFT,
                'created_by'              => $adminJakarta?->id,
                'team_leader'             => null,
                'team_members'            => [],
                'start_date'              => now()->addDays(10)->toDateString(),
                'end_date'                => now()->addMonths(6)->toDateString(),
                'duration'                => 170,
                'approved_at'             => null,
                'is_prerequisite_active'  => false,
                'prerequisite_course_id'  => null,
                'prerequisite_course_ids' => null,
            ],

            // 6. Kab/Kota - Completed (siap uji mode read-only proyek selesai)
            [
                'name'                    => 'RTKD Kota Medan 2025–2029',
                'type'                    => ProjectType::KAB_KOTA->value,
                'status'                  => Project::STATUS_COMPLETED,
                'created_by'              => $adminKotaMedan?->id,
                'team_leader'             => $kotaMedanUsers[0]->id ?? null,
                'team_members'            => isset($kotaMedanUsers[1]) ? [$kotaMedanUsers[1]->id] : [],
                'start_date'              => now()->subMonths(5)->toDateString(),
                'end_date'                => now()->subDays(10)->toDateString(),
                'duration'                => 140,
                'approved_at'             => now()->subMonths(5)->subDays(5),
                'is_prerequisite_active'  => false,
                'prerequisite_course_id'  => null,
                'prerequisite_course_ids' => null,
            ],

            // 7. Provinsi - Kedaluwarsa (siap uji buka kembali batas waktu oleh Admin Pusat)
            [
                'name'                    => 'RTKD Provinsi Aceh 2025',
                'type'                    => ProjectType::PROVINSI->value,
                'status'                  => Project::STATUS_EXPIRED,
                'created_by'              => $adminAceh?->id,
                'team_leader'             => null,
                'team_members'            => [],
                'start_date'              => now()->subMonth()->toDateString(),
                'end_date'                => now()->addMonths(2)->toDateString(),
                'duration'                => 90,
                'approved_at'             => now()->subDays(20),
                'is_prerequisite_active'  => false,
                'prerequisite_course_id'  => null,
                'prerequisite_course_ids' => null,
            ],
        ];

        foreach ($definitions as $data) {
            if (! $data['created_by']) {
                continue;
            }

            $project = Project::updateOrCreate(
                [
                    'name' => $data['name'],
                    'type' => $data['type'],
                ],
                $data
            );

            // Pastikan tabel pivot project_members selalu tersinkron meski dipanggil di dalam WithoutModelEvents
            $project->syncParticipantsFromAttributes();
        }
    }

    private function findProvinceAdmin(string $provinceCode): ?User
    {
        return User::role('admin-province')
            ->whereHas('scopeArea', fn ($q) => $q->where('province_code', $provinceCode)->whereNull('regency_code'))
            ->first();
    }

    private function findRegencyAdmin(string $regencyCode): ?User
    {
        return User::role('admin-kab-kota')
            ->whereHas('scopeArea', fn ($q) => $q->where('regency_code', $regencyCode))
            ->first();
    }

    /**
     * @return \Illuminate\Support\Collection<int, User>
     */
    private function findProvinceUsers(string $provinceCode)
    {
        return User::role('user')
            ->nonSwasta()
            ->whereHas('scopeArea', fn ($q) => $q->where('province_code', $provinceCode)->whereNull('regency_code'))
            ->orderBy('email')
            ->get()
            ->values();
    }

    /**
     * @return \Illuminate\Support\Collection<int, User>
     */
    private function findRegencyUsers(string $regencyCode)
    {
        return User::role('user')
            ->nonSwasta()
            ->whereHas('scopeArea', fn ($q) => $q->where('regency_code', $regencyCode))
            ->orderBy('email')
            ->get()
            ->values();
    }

    private function findSharedCompletedCourseId($users): ?string
    {
        $userIds = collect($users)->pluck('id')->all();
        if (empty($userIds)) {
            return null;
        }

        $courseId = DB::table('course_student')
            ->select('course_id')
            ->whereIn('user_id', $userIds)
            ->where(function ($q) {
                $q->where('progress', '>=', 100)
                    ->orWhere('status', 'completed');
            })
            ->groupBy('course_id')
            ->orderByRaw('COUNT(DISTINCT user_id) DESC')
            ->value('course_id');

        return $courseId ? (string) $courseId : null;
    }

    private function ensureJabarProvinceTeamUsers(): void
    {
        $jabarTeam = [
            [
                'email' => 'user.jawa-barat@gmail.com',
                'name' => 'Rina Kartika',
                'instansi' => 'Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Barat',
                'unit_kerja' => 'Seksi Analisis & Proyeksi Tenaga Kerja',
                'gender' => 'female',
            ],
            [
                'email' => 'user.jabar2@gmail.com',
                'name' => 'Dedi Kurniawan',
                'instansi' => 'Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Barat',
                'unit_kerja' => 'Bidang Pelatihan & Produktivitas Kerja',
                'gender' => 'male',
            ],
            [
                'email' => 'user.jabar3@gmail.com',
                'name' => 'Siti Nurhaliza',
                'instansi' => 'Bappeda Provinsi Jawa Barat',
                'unit_kerja' => 'Bidang Pemerintahan dan Pembangunan Manusia',
                'gender' => 'female',
            ],
            [
                'email' => 'user.jabar4@gmail.com',
                'name' => 'Hendra Wijaya',
                'instansi' => 'Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Barat',
                'unit_kerja' => 'Bidang Penempatan & Perluasan Kesempatan Kerja',
                'gender' => 'male',
            ],
        ];

        foreach ($jabarTeam as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            if (! $user->hasRole('user')) {
                $user->assignRole('user');
            }

            UserScope::updateOrCreate(
                ['user_id' => $user->id],
                ['province_code' => '32', 'regency_code' => null]
            );

            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'full_name' => $item['name'],
                    'institution_type' => 'provinsi',
                    'instansi' => $item['instansi'],
                    'unit_kerja' => $item['unit_kerja'],
                    'gender' => $item['gender'],
                ]
            );
        }
    }
}
