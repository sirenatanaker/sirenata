<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Modules\MasterData\Database\Seeders\MasterDataDatabaseSeeder;
use Modules\MasterData\Models\Institution;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Modules\MasterData\Services\BpsWilayahSyncService;
use Modules\MasterData\Services\DaerahInstitutionGeneratorService;

uses(RefreshDatabase::class);

test('bps wilayah sync fetches and upserts provinces and regencies cleanly', function () {
    config()->set('services.bps.api_key', 'dummy-test-key');
    config()->set('services.bps.base_url', 'https://webapi.bps.go.id/v1/api');

    Http::fake([
        'https://webapi.bps.go.id/v1/api/domain/type/all/key/dummy-test-key/' => Http::response([
            'status' => 'OK',
            'data-availability' => 'available',
            'data' => [
                ['page' => 1, 'pages' => 1, 'total' => 5],
                [
                    ['domain_id' => '0000', 'domain_name' => 'Indonesia', 'domain_url' => 'https://www.bps.go.id'],
                    ['domain_id' => '1100', 'domain_name' => 'Aceh', 'domain_url' => 'https://aceh.bps.go.id'],
                    ['domain_id' => '1101', 'domain_name' => 'Simeulue', 'domain_url' => 'https://simeuluekab.bps.go.id'],
                    ['domain_id' => '3200', 'domain_name' => 'Jawa Barat', 'domain_url' => 'https://jabar.bps.go.id'],
                    ['domain_id' => '3273', 'domain_name' => 'Kota Bandung', 'domain_url' => 'https://bandungkota.bps.go.id'],
                ],
            ],
        ], 200),
    ]);

    $service = app(BpsWilayahSyncService::class);
    $result = $service->sync();

    expect($result['provinces_count'])->toBe(2)
        ->and($result['regencies_count'])->toBe(2)
        ->and(Province::count())->toBe(2)
        ->and(Regency::count())->toBe(2);

    $jabar = Province::with('regencies')->find('32');
    expect($jabar)->not->toBeNull()
        ->and($jabar->bps_code)->toBe('3200')
        ->and($jabar->name)->toBe('Jawa Barat')
        ->and($jabar->regencies)->toHaveCount(1)
        ->and($jabar->regencies->first()->code)->toBe('32.73')
        ->and($jabar->regencies->first()->bps_code)->toBe('3273')
        ->and($jabar->regencies->first()->province->name)->toBe('Jawa Barat');

    expect(Province::search('Jawa')->count())->toBe(1)
        ->and(Regency::search('3273')->count())->toBe(1);
});

test('bps wilayah sync throws helpful error when api key is missing', function () {
    config()->set('services.bps.api_key', '');

    $service = app(BpsWilayahSyncService::class);

    expect(fn () => $service->sync())->toThrow(RuntimeException::class, 'BPS_API_KEY belum diatur');
});

test('master data seeder seeds central institutions idempotently', function () {
    $this->seed(MasterDataDatabaseSeeder::class);
    $firstCount = Institution::where('type', 'pusat')->count();

    expect($firstCount)->toBeGreaterThanOrEqual(80)
        ->and(Institution::where('type', 'pusat')->where('name', 'Kementerian Ketenagakerjaan')->exists())->toBeTrue()
        ->and(Institution::where('type', 'pusat')->where('name', 'Badan Pusat Statistik (BPS)')->exists())->toBeTrue();

    // Run twice -> no duplicates
    $this->seed(MasterDataDatabaseSeeder::class);
    expect(Institution::where('type', 'pusat')->count())->toBe($firstCount);
});

test('daerah institution generator builds entries from local wilayah and preserves manual edits', function () {
    Province::create(['code' => '32', 'bps_code' => '3200', 'name' => 'Jawa Barat']);
    Regency::create(['code' => '32.04', 'province_code' => '32', 'bps_code' => '3204', 'name' => 'Bandung']);
    Regency::create(['code' => '32.73', 'province_code' => '32', 'bps_code' => '3273', 'name' => 'Kota Bandung']);

    $generator = app(DaerahInstitutionGeneratorService::class);
    $first = $generator->generate('Dinas Tenaga Kerja', 'all');

    expect($first['created_provinces'])->toBe(1)
        ->and($first['created_regencies'])->toBe(2)
        ->and($first['skipped'])->toBe(0);

    $jabar = Institution::where('type', 'daerah')->where('province_code', '32')->whereNull('regency_code')->first();
    $kabBandung = Institution::where('type', 'daerah')->where('regency_code', '32.04')->first();
    $kotaBandung = Institution::where('type', 'daerah')->where('regency_code', '32.73')->first();

    expect($jabar->name)->toBe('Dinas Tenaga Kerja Provinsi Jawa Barat')
        ->and($kabBandung->name)->toBe('Dinas Tenaga Kerja Kabupaten Bandung')
        ->and($kotaBandung->name)->toBe('Dinas Tenaga Kerja Kota Bandung');

    // Super Admin edits a custom name
    $jabar->update(['name' => 'Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Barat']);

    // Re-running generator must NOT overwrite the custom name
    $second = $generator->generate('Dinas Tenaga Kerja', 'all');
    expect($second['created_provinces'])->toBe(0)
        ->and($second['created_regencies'])->toBe(0)
        ->and($second['skipped'])->toBe(3)
        ->and($jabar->fresh()->name)->toBe('Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Barat');
});
