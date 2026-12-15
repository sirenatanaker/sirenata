<?php

use Modules\RTKCalculator\Services\RtkCalculationOrchestrator;
use Modules\RTKCalculator\Services\RtkFormulaPrimitives;
use Modules\RTKCalculator\Services\Projections\CrosstabProjectionService;
use Modules\RTKCalculator\Services\Projections\PdrbProjectionService;

uses(\Tests\TestCase::class);

test('9 projection services match engine.js and Excel Kaltara 2021-2026 cell-by-cell', function () {
    $fixturePath = __DIR__.'/../Fixtures/kaltara_golden.json';
    expect(file_exists($fixturePath))->toBeTrue();

    $fixture = json_decode(file_get_contents($fixturePath), true);

    /** @var RtkCalculationOrchestrator $orchestrator */
    $orchestrator = app(RtkCalculationOrchestrator::class);

    $C = $orchestrator->calculate($fixture['RAW'], $fixture['P'], $fixture['target']);

    // 1. Verify all 12 consistency checks pass
    $cek = $C['_KONSISTENSI'];
    expect(count($cek))->toBe(12);
    foreach ($cek as $item) {
        expect($item['lulus'])->toBeTrue("Cek #{$item['no']} ({$item['nama']}) gagal: w={$item['w']}");
    }

    // 2. Verify bandingExcel matches every table in the JS golden run
    $banding = $orchestrator->hasil()->bandingExcel(
        $C,
        $fixture['EXCEL'],
        (int) $fixture['P']['pA'],
        (int) $fixture['P']['pZ']
    );
    expect(count($banding))->toBe(count($fixture['expectedBanding']));

    foreach ($banding as $idx => $b) {
        $expected = $fixture['expectedBanding'][$idx];
        expect($b['kode'])->toBe($expected['kode']);
        expect($b['cocok'])->toBe($expected['cocok'], "Tabel {$b['kode']} tidak cocok (worst={$b['worst']})");
        expect(abs($b['worst'] - $expected['worst']))->toBeLessThanOrEqual(1e-7);
    }

    // 3. Verify _NERACA parity <= 1e-9 against engine.js
    foreach ($fixture['expectedNeraca'] as $i => $expRow) {
        $actRow = $C['_NERACA'][$i];
        expect($actRow['tahun'])->toBe($expRow['tahun']);
        foreach (['puk', 'ak', 'kk', 'pt', 'tpt', 'tkk', 'tpak'] as $metric) {
            expect(abs($actRow[$metric] - $expRow[$metric]))->toBeLessThanOrEqual(
                1e-9,
                "Neraca tahun {$expRow['tahun']} metrik {$metric} berbeda"
            );
        }
    }
});

test('R17 linear trend and R18 crosstab formulas match engine.js', function () {
    $math = app(RtkFormulaPrimitives::class);
    $crosstabService = app(CrosstabProjectionService::class);
    $pdrbService = app(PdrbProjectionService::class);

    // R17 trenLinier: y = 2x + 10
    $yPred = $math->trenLinier([2020, 2021, 2022, 2023], [10, 12, 14, 16], 2025);
    expect(abs($yPred - 20.0))->toBeLessThanOrEqual(1e-12);

    // R18 crosstab + penyetabilCrosstab
    $baris = [100.0, 200.0, 150.0, 50.0];
    $kolom = [120.0, 180.0, 200.0];
    $opsi = ['bebasPertanian' => 0, 'bebasNonPertanian' => 3];
    $stab = $crosstabService->penyetabilCrosstab($baris, $kolom, $opsi);
    $res = $crosstabService->crosstab($baris, $kolom, array_merge($opsi, ['penyetabil' => $stab]));

    expect($res)->not->toBeNull();
    foreach ($res['cek'] as $diff) {
        expect(abs($diff))->toBeLessThanOrEqual(1e-9);
    }
});
