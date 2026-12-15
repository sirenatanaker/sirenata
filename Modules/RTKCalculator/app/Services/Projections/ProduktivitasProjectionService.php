<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 7: Produktivitas Tenaga Kerja Bruto — Bab II historis (2.H.1) & Bab IV proyeksi (4.D.1).
 * Rumus R07: (PDRB Miliar / KK Orang) * 1000.
 */
class ProduktivitasProjectionService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function calculateHistorical(array &$C, array $pdrb): void
    {
        if (empty($pdrb['nilai']) || empty($C['2.F.1'])) {
            return;
        }
        $pv = $pdrb['nilai'];
        $kk = $C['2.F.1'];
        $rows = [];

        foreach (($pv['rows'] ?? []) as $rp) {
            if ($this->math->isSkip($rp['label'] ?? '')) {
                continue;
            }
            $rk = $this->math->cari($kk, $rp['label']);
            $vals = [];
            foreach (($pv['years'] ?? []) as $i => $y) {
                $j = array_search($y, $kk['years'] ?? [], true);
                $kkVal = ($rk && $j !== false) ? ($rk['vals'][$j] ?? null) : null;
                $vals[] = $this->math->produktivitas($rp['vals'][$i] ?? null, $kkVal);
            }
            $rows[] = ['label' => $rp['label'], 'vals' => $vals];
        }

        $jp = null;
        foreach (($pv['rows'] ?? []) as $r) {
            if ($this->math->isSkip($r['label'] ?? '')) {
                $jp = $r;
                break;
            }
        }
        if (! $jp) {
            $jpVals = [];
            foreach (($pv['years'] ?? []) as $c => $_) {
                $jpVals[] = $this->math->jumlah(array_map(fn ($r) => $r['vals'][$c] ?? null, $pv['rows'] ?? []));
            }
            $jp = ['vals' => $jpVals];
        }

        $jk = $this->math->barisJumlah($kk);
        if (! $jk) {
            $jkVals = [];
            foreach (($kk['years'] ?? []) as $c => $_) {
                $jkVals[] = $this->math->jumlah(array_map(fn ($r) => $r['vals'][$c] ?? null, $kk['rows'] ?? []));
            }
            $jk = ['vals' => $jkVals];
        }

        $avgVals = [];
        foreach (($pv['years'] ?? []) as $i => $y) {
            $j = array_search($y, $kk['years'] ?? [], true);
            $avgVals[] = $this->math->produktivitas($jp['vals'][$i] ?? null, $j !== false ? ($jk['vals'][$j] ?? null) : null);
        }
        $rows[] = ['label' => 'Rata-rata', 'isJumlah' => true, 'vals' => $avgVals];

        $C['2.H.1'] = [
            'years' => array_values($pv['years']),
            'rowLabel' => $pv['rowLabel'] ?? '',
            'rows' => $rows,
            'status' => 'calc',
        ];
    }

    public function calculateProjection(array &$C, array $py): void
    {
        if (empty($C['4.A.2']) || empty($C['4.C.1'])) {
            return;
        }
        $nK = count($py);
        $pv = $C['4.A.2'];
        $kk = $C['4.C.1'];
        $rows = [];

        foreach (($pv['rows'] ?? []) as $rp) {
            if (! empty($rp['isJumlah'])) {
                continue;
            }
            $rk = $this->math->cari($kk, $rp['label']);
            $vals = [];
            foreach ($rp['vals'] as $c => $v) {
                $vals[] = $this->math->produktivitas($v, $rk ? ($rk['vals'][$c] ?? null) : null);
            }
            $rows[] = ['label' => $rp['label'], 'vals' => $vals];
        }

        $jp = $this->math->jumlahVals($pv, $nK);
        $jk = $this->math->jumlahVals($kk, $nK);
        $avgVals = [];
        foreach ($jp as $c => $v) {
            $avgVals[] = $this->math->produktivitas($v, $jk[$c] ?? null);
        }
        $rows[] = ['label' => 'Rata-rata', 'isJumlah' => true, 'vals' => $avgVals];

        $C['4.D.1'] = [
            'years' => array_values($py),
            'rowLabel' => $pv['rowLabel'] ?? '',
            'rows' => $rows,
            'status' => 'proj',
        ];
    }
}
