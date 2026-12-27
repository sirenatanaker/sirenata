<?php

namespace Modules\Roles\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Permission\Models\Permission;
use Modules\Roles\Models\Role;

class RolesDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $this->call([]);
        $permissions = [
            // User Management
            'user-view',
            'user-create',
            'user-edit',
            'user-delete',

            // Role Management
            'role-view',
            'role-create',
            'role-edit',
            'role-delete',

            // Permission Management
            'permission-view',
            'permission-create',
            'permission-edit',
            'permission-delete',

            // Post Management
            'post-view',
            'post-create',
            'post-edit',
            'post-delete',

            // Project Management
            'project-view',
            'project-create',
            'project-edit',
            'project-delete',

            // Faq Management
            'faq-view',
            'faq-create',
            'faq-edit',
            'faq-delete',

            'rtkn-view',
            'rtkn-create',
            'rtkn-edit',
            'rtkn-delete',

            'rtkd-view',
            'rtkd-create',
            'rtkd-edit',
            'rtkd-delete',

            // Library Management
            'library-view',
            'library-create',
            'library-edit',
            'library-delete',

            // Library Type Management
            'library-type-view',
            'library-type-create',
            'library-type-edit',
            'library-type-delete',

            // Survey Period Management
            'survey-period-view',
            'survey-period-create',
            'survey-period-edit',
            'survey-period-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // --- Data referensi esensial: aman dijalankan di semua environment ---
        // (firstOrCreate + givePermissionTo idempoten, boleh di-re-run)

        // Super Admin - Full Access
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin Pusat
        $adminPusat = Role::firstOrCreate(['name' => 'admin-pusat']);
        $adminPusat->givePermissionTo(Permission::all());

        // Admin Province
        $adminProvince = Role::firstOrCreate(['name' => 'admin-province']);
        $adminProvince->givePermissionTo(Permission::all());

        // Admin Kab Kota
        $adminKabKota = Role::firstOrCreate(['name' => 'admin-kab-kota']);
        $adminKabKota->givePermissionTo(Permission::all());

        // User - Basic Access
        $user = Role::firstOrCreate(['name' => 'user']);
        $user->givePermissionTo(Permission::all());

        // --- Akun awal & dummy: HANYA untuk local/testing ---
        // Jangan pernah membuat akun berpassword tebakan di production.
        if (! app()->environment('local', 'testing')) {
            return;
        }

        // Create Users dengan Role & Profil lengkap
        $superAdminUser = \App\Models\User::firstOrCreate([
            'email' => 'superadmin@gmail.com',
        ], [
            'name' => 'Super Admin',
            'password' => bcrypt('password'),
        ]);
        $superAdminUser->assignRole('super-admin');
        \Modules\User\Models\UserProfile::updateOrCreate(
            ['user_id' => $superAdminUser->id],
            [
                'full_name'        => 'Super Admin SIRENATA',
                'institution_type' => 'pusat',
                'instansi'         => 'Kementerian Ketenagakerjaan',
                'unit_kerja'       => 'Pusat Perencanaan Ketenagakerjaan',
            ]
        );

        // Admin Pusat User
        $adminPusatUser = \App\Models\User::firstOrCreate([
            'email' => 'adminpusat@gmail.com',
        ], [
            'name' => 'Perencanaan Pusat',
            'password' => bcrypt('password'),
        ]);
        $adminPusatUser->assignRole('admin-pusat');
        \Modules\User\Models\UserProfile::updateOrCreate(
            ['user_id' => $adminPusatUser->id],
            [
                'full_name'        => 'Perencanaan Pusat',
                'institution_type' => 'pusat',
                'instansi'         => 'Kementerian Ketenagakerjaan',
                'unit_kerja'       => 'Direktorat Bina Perencanaan Tenaga Kerja',
            ]
        );



        // Create Dummy Users for testing — 1 per location level
        $dummyUsers = [
            ['email' => 'user.pusat@gmail.com', 'name' => 'User Pusat', 'institution_type' => 'pusat', 'instansi' => 'Kementerian Ketenagakerjaan RI', 'unit_kerja' => 'Pusat Perencanaan Ketenagakerjaan', 'gender' => 'male'],
            ['email' => 'user.jabar@gmail.com', 'name' => 'User Prov Jawa Barat', 'institution_type' => 'provinsi', 'instansi' => 'Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Barat', 'unit_kerja' => 'Bidang Perencanaan Tenaga Kerja', 'gender' => 'female'],
            ['email' => 'user.sumut@gmail.com', 'name' => 'User Prov Sumatera Utara', 'institution_type' => 'provinsi', 'instansi' => 'Dinas Ketenagakerjaan Provinsi Sumatera Utara', 'unit_kerja' => 'Bidang Perencanaan Tenaga Kerja', 'gender' => 'male'],
            ['email' => 'user.kotabandung@gmail.com', 'name' => 'User Kota Bandung', 'institution_type' => 'kab_kota', 'instansi' => 'Dinas Ketenagakerjaan Kota Bandung', 'unit_kerja' => 'Seksi Perencanaan & Informasi Pasar Kerja', 'gender' => 'female'],
            ['email' => 'user.kabbandung@gmail.com', 'name' => 'User Kab Bandung', 'institution_type' => 'kab_kota', 'instansi' => 'Dinas Ketenagakerjaan Kabupaten Bandung', 'unit_kerja' => 'Seksi Perencanaan & Informasi Pasar Kerja', 'gender' => 'male'],
            ['email' => 'user.kotamedan@gmail.com', 'name' => 'User Kota Medan', 'institution_type' => 'kab_kota', 'instansi' => 'Dinas Ketenagakerjaan Kota Medan', 'unit_kerja' => 'Seksi Perencanaan & Informasi Pasar Kerja', 'gender' => 'female'],
        ];

        foreach ($dummyUsers as $data) {
            $dummyUser = \App\Models\User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => bcrypt('password')]
            );
            $dummyUser->assignRole('user');

            $profile = \Modules\User\Models\UserProfile::firstOrCreate(
                ['user_id' => $dummyUser->id],
                [
                    'full_name'        => $data['name'],
                    'institution_type' => $data['institution_type'],
                    'instansi'         => $data['instansi'],
                    'unit_kerja'       => $data['unit_kerja'],
                    'gender'           => $data['gender'],
                ]
            );

            $updates = [];
            if (empty($profile->institution_type)) {
                $updates['institution_type'] = $data['institution_type'];
            }
            if (empty($profile->unit_kerja)) {
                $updates['unit_kerja'] = $data['unit_kerja'];
            }
            if (!empty($updates)) {
                $profile->update($updates);
            }
        }
    }
}
