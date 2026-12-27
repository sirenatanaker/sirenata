<?php

namespace Modules\MasterData\Services;

use Illuminate\Support\Facades\DB;
use Modules\MasterData\Models\Institution;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use RuntimeException;

class DaerahInstitutionGeneratorService
{
    /**
     * Generate instansi daerah secara otomatis dari tabel lokal provinces & regencies.
     * Entri yang sudah ada (berdasarkan province_code + regency_code) tidak akan ditimpa
     * agar penamaan khusus yang sudah diedit Super Admin tetap aman.
     *
     * @return array{created_provinces: int, created_regencies: int, skipped: int}
     */
    public function generate(string $prefix = 'Dinas Tenaga Kerja', string $scope = 'all'): array
    {
        $prefix = trim($prefix) !== '' ? trim($prefix) : 'Dinas Tenaga Kerja';
        if (!in_array($scope, ['all', 'province', 'regency'], true)) {
            $scope = 'all';
        }

        $provinces = Province::orderBy('code')->get(['code', 'name']);
        if ($provinces->isEmpty()) {
            throw new RuntimeException(
                'Data wilayah (Provinsi & Kabupaten/Kota) masih kosong. Sinkronkan Data Wilayah dari API BPS terlebih dahulu.'
            );
        }

        $regencies = in_array($scope, ['all', 'regency'], true)
            ? Regency::orderBy('code')->get(['code', 'province_code', 'name'])
            : collect();

        // Ambil pasangan province_code|regency_code yang sudah ada agar idempoten & tidak menimpa edit manual
        $existingKeys = Institution::where('type', 'daerah')
            ->whereNotNull('province_code')
            ->get(['province_code', 'regency_code'])
            ->mapWithKeys(static fn (Institution $inst): array => [
                ($inst->province_code ?? '') . '|' . ($inst->regency_code ?? '') => true,
            ])
            ->all();

        $createdProvinces = 0;
        $createdRegencies = 0;
        $skipped = 0;

        DB::transaction(function () use (
            $prefix,
            $scope,
            $provinces,
            $regencies,
            &$existingKeys,
            &$createdProvinces,
            &$createdRegencies,
            &$skipped
        ): void {
            if (in_array($scope, ['all', 'province'], true)) {
                foreach ($provinces as $prov) {
                    $key = $prov->code . '|';
                    if (isset($existingKeys[$key])) {
                        $skipped++;
                        continue;
                    }

                    Institution::create([
                        'name'          => $this->formatProvinceInstitutionName($prefix, $prov->name),
                        'type'          => 'daerah',
                        'province_code' => $prov->code,
                        'regency_code'  => null,
                        'is_active'     => true,
                    ]);

                    $existingKeys[$key] = true;
                    $createdProvinces++;
                }
            }

            if (in_array($scope, ['all', 'regency'], true)) {
                foreach ($regencies as $reg) {
                    $key = $reg->province_code . '|' . $reg->code;
                    if (isset($existingKeys[$key])) {
                        $skipped++;
                        continue;
                    }

                    Institution::create([
                        'name'          => $this->formatRegencyInstitutionName($prefix, $reg->name),
                        'type'          => 'daerah',
                        'province_code' => $reg->province_code,
                        'regency_code'  => $reg->code,
                        'is_active'     => true,
                    ]);

                    $existingKeys[$key] = true;
                    $createdRegencies++;
                }
            }
        });

        return [
            'created_provinces' => $createdProvinces,
            'created_regencies' => $createdRegencies,
            'skipped'           => $skipped,
        ];
    }

    private function formatProvinceInstitutionName(string $prefix, string $provinceName): string
    {
        $cleanName = trim($provinceName);
        if (preg_match('/^provinsi\s+/i', $cleanName)) {
            return "{$prefix} {$cleanName}";
        }

        return "{$prefix} Provinsi {$cleanName}";
    }

    private function formatRegencyInstitutionName(string $prefix, string $regencyName): string
    {
        $cleanName = trim($regencyName);
        if (preg_match('/^(kota|kabupaten|kab\.)\s+/i', $cleanName)) {
            return "{$prefix} {$cleanName}";
        }

        return "{$prefix} Kabupaten {$cleanName}";
    }
}
