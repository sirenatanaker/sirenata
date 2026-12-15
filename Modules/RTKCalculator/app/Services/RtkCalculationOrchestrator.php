<?php

namespace Modules\RTKCalculator\Services;

use Modules\RTKCalculator\Services\Projections\AngkatanKerjaProjectionService;
use Modules\RTKCalculator\Services\Projections\CrosstabProjectionService;
use Modules\RTKCalculator\Services\Projections\HasilKonsistensiService;
use Modules\RTKCalculator\Services\Projections\KesempatanKerjaProjectionService;
use Modules\RTKCalculator\Services\Projections\PdrbProjectionService;
use Modules\RTKCalculator\Services\Projections\PengangguranNeracaService;
use Modules\RTKCalculator\Services\Projections\ProduktivitasProjectionService;
use Modules\RTKCalculator\Services\Projections\PukProjectionService;
use Modules\RTKCalculator\Services\Projections\TpakProjectionService;

/**
 * Orkestrator perhitungan 9 proyeksi RTK Makro (Bab II -> Bab III -> Bab IV -> Bab V).
 * Menjamin urutan ketergantungan antar-service identik dengan RTK.hitung() di engine.js.
 */
class RtkCalculationOrchestrator
{
    public function __construct(
        private readonly RtkFormulaPrimitives $math,
        private readonly PukProjectionService $pukService,
        private readonly TpakProjectionService $tpakService,
        private readonly AngkatanKerjaProjectionService $akService,
        private readonly PdrbProjectionService $pdrbService,
        private readonly KesempatanKerjaProjectionService $kkService,
        private readonly PengangguranNeracaService $neracaService,
        private readonly ProduktivitasProjectionService $produktivitasService,
        private readonly CrosstabProjectionService $crosstabService,
        private readonly HasilKonsistensiService $hasilService,
    ) {}

    public function calculate(array $raw, array $P, ?array $target = null): array
    {
        $C = [];
        $pA = (int) ($P['pA'] ?? 0);
        $pZ = (int) ($P['pZ'] ?? 0);
        $hA = (int) ($P['hA'] ?? 0);
        $hZ = (int) ($P['hZ'] ?? 0);

        $py = [];
        for ($y = $pA; $y <= $pZ; $y++) {
            $py[] = $y;
        }

        // Bab II: iris data historis
        foreach ($raw as $k => $tbl) {
            if (str_starts_with((string) $k, '2.')) {
                $t = $this->math->irisHistoris($tbl, $hA, $hZ);
                if ($t) {
                    $t['status'] = 'input';
                    $C[$k] = $t;
                }
            }
        }

        $pdrb = $this->pdrbService->pisahPdrb($C);

        // Bab II turunan historis
        $this->akService->calculateHistorical($C);
        $this->neracaService->calculateHistorical($C);
        $this->produktivitasService->calculateHistorical($C, $pdrb);

        // Bab III: Persediaan (PUK -> TPAK sementara -> AK -> TPAK final)
        $pukTot = $this->pukService->calculate($C, $P, $py);
        $tpakSementara = $this->tpakService->calculatePreliminary($C, $P, $py);
        $akTotJml = $this->akService->calculateProjection($C, $tpakSementara, $py);
        $this->tpakService->calculateFinal($C, $tpakSementara, $py, $akTotJml, $pukTot);

        // Bab IV: Kebutuhan (PDRB -> KK -> Produktivitas)
        $this->pdrbService->calculate($C, $pdrb, $P, $py);
        $kkTot = $this->kkService->calculate($C, $pdrb, $P, $py);
        $this->produktivitasService->calculateProjection($C, $py);

        // Bab V: Neraca & Target
        $this->neracaService->calculateProjection($C, $py, $pukTot, $akTotJml, $kkTot, $target);

        // 12 Cek Konsistensi
        $C['_KONSISTENSI'] = $this->hasilService->cekKonsistensi($C);

        return $C;
    }

    public function crosstab(): CrosstabProjectionService
    {
        return $this->crosstabService;
    }

    public function pdrb(): PdrbProjectionService
    {
        return $this->pdrbService;
    }

    public function hasil(): HasilKonsistensiService
    {
        return $this->hasilService;
    }

    public function math(): RtkFormulaPrimitives
    {
        return $this->math;
    }
}
