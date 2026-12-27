<?php

namespace Modules\Roles\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\MasterData\Models\Province;
use Modules\User\Enums\InstitutionType;
use Modules\User\Models\UserProfile;
use Modules\User\Models\UserScope;

class RegionUserSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = Province::all();
        if ($provinces->isEmpty()) {
            $this->command?->warn('Tabel provinces masih kosong. Sinkronkan Data Wilayah dari API BPS terlebih dahulu.');

            return;
        }

        $password = Hash::make('password');
        $this->command?->info('Mulai generate akun Provinsi & Kab/Kota...');

        $focusProvinceCodes = ['31', '32', '12'];

        foreach ($provinces as $province) {
            $slugProv = Str::slug($province->name);
            $provInstansi = preg_match('/^provinsi\s+/i', $province->name)
                ? "Dinas Tenaga Kerja {$province->name}"
                : "Dinas Tenaga Kerja Provinsi {$province->name}";

            $this->createUser(
                email: "admin.{$slugProv}@gmail.com",
                name: "Disnaker Provinsi {$province->name}",
                instansi: $provInstansi,
                unitKerja: 'Bidang Perencanaan Tenaga Kerja',
                institutionType: InstitutionType::PROVINSI,
                gender: ['male', 'female'][array_rand(['male', 'female'])],
                role: 'admin-province',
                password: $password,
                provCode: $province->code,
                regCode: null
            );

            if (in_array($province->code, $focusProvinceCodes, true)) {
                $this->createUser(
                    email: "user.{$slugProv}@gmail.com",
                    name: "Peserta Provinsi {$province->name}",
                    instansi: $provInstansi,
                    unitKerja: 'Bidang Perencanaan Tenaga Kerja',
                    institutionType: InstitutionType::PROVINSI,
                    gender: ['male', 'female'][array_rand(['male', 'female'])],
                    role: 'user',
                    password: $password,
                    provCode: $province->code,
                    regCode: null
                );

                $regencies = $province->regencies()->get();

                foreach ($regencies as $regency) {
                    $slugRegency = Str::slug($regency->name);
                    $regLabel = preg_match('/^(kota|kabupaten|kab\.)\s+/i', $regency->name)
                        ? $regency->name
                        : "Kabupaten {$regency->name}";
                    $regInstansi = "Dinas Tenaga Kerja {$regLabel}";

                    $this->createUser(
                        email: "admin.{$slugRegency}@gmail.com",
                        name: "Disnaker {$regLabel}",
                        instansi: $regInstansi,
                        unitKerja: 'Seksi Perencanaan & Informasi Pasar Kerja',
                        institutionType: InstitutionType::KAB_KOTA,
                        gender: ['male', 'female'][array_rand(['male', 'female'])],
                        role: 'admin-kab-kota',
                        password: $password,
                        provCode: $province->code,
                        regCode: $regency->code
                    );

                    $this->createUser(
                        email: "user.{$slugRegency}@gmail.com",
                        name: "Peserta {$regLabel}",
                        instansi: $regInstansi,
                        unitKerja: 'Seksi Perencanaan & Informasi Pasar Kerja',
                        institutionType: InstitutionType::KAB_KOTA,
                        gender: ['male', 'female'][array_rand(['male', 'female'])],
                        role: 'user',
                        password: $password,
                        provCode: $province->code,
                        regCode: $regency->code
                    );
                }
            }
        }

        $this->command?->info('Semua data akun Provinsi & Kab/Kota berhasil digenerate.');
    }

    private function createUser(
        string $email,
        string $name,
        string $instansi,
        string $unitKerja,
        InstitutionType $institutionType,
        string $gender,
        string $role,
        string $password,
        string $provCode,
        ?string $regCode
    ): void {
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => $password]
        );

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name'        => $name,
                'instansi'         => $instansi,
                'unit_kerja'       => $unitKerja,
                'institution_type' => $institutionType,
                'gender'           => $gender,
            ]
        );

        UserScope::updateOrCreate(
            ['user_id' => $user->id],
            ['province_code' => $provCode, 'regency_code' => $regCode]
        );
    }
}
