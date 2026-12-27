<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Modules\MasterData\Services\BpsWilayahSyncService;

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
