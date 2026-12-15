<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 4: PDRB — Bab IV (4.A.1 Laju PDRB & 4.A.2 Nilai PDRB) serta Tren Linier (R17).
 */
class PdrbProjectionService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function jenisPdrb(?array $t): ?string
    {
        $s = $this->math->norm($t['title'] ?? '');
        if ($s === '') {
            return null;
        }
        if (preg_match('/\blaju\b|pertumbuhan/', $s)) {
            return 'laju';
        }
        if (preg_match('/\bnilai\b|miliar|milyar|rupiah|\brp\b|struktur/', $s)) {
            return 'nilai';
        }

        return null;
    }

    public function pisahPdrb(array $raw, string $kodeA = '2.A.1', string $kodeB = '2.A.2'): array
    {
        $a = $raw[$kodeA] ?? null;
        $b = $raw[$kodeB] ?? null;

        $skala = function (?array $t): float {
            if (! $t) {
                return 0.0;
            }
            $m = 0.0;
            foreach (($t['rows'] ?? []) as $r) {
                foreach (($r['vals'] ?? []) as $v) {
                    if ($this->math->isNum($v)) {
                        $m = max($m, abs((float) $v));
                    }
                }
            }

            return $m;
        };

        $hasil = $skala($a) >= $skala($b)
            ? ['nilai' => $a, 'laju' => $b]
            : ['nilai' => $b, 'laju' => $a];

        $jn = $hasil['nilai'] ? $this->jenisPdrb($hasil['nilai']) : null;
        $jl = $hasil['laju'] ? $this->jenisPdrb($hasil['laju']) : null;

        $sejalan = ($hasil['nilai'] ? $jn === 'nilai' : true)
            && ($hasil['laju'] ? $jl === 'laju' : true)
            && (! $hasil['laju'] || $skala($hasil['laju']) < 100.0)
            && (bool) ($hasil['nilai'] || $hasil['laju']);

        $hasil['dari'] = $sejalan ? 'judul' : 'besaran';

        return $hasil;
    }

    public function calculate(array &$C, array $pdrb, array $P, array $py): void
    {
        if (empty($pdrb['nilai'])) {
            return;
        }

        $nilai = $pdrb['nilai'];
        $nK = count($py);
        $td = (int) $P['thDasar'];
        $iBase = array_search($td, $nilai['years'] ?? [], true);
        $gmap = $P['gpdrb'] ?? [];

        $rowsLaju = [];
        $rowsNilai = [];

        foreach (($nilai['rows'] ?? []) as $r) {
            if ($this->math->isSkip($r['label'] ?? '')) {
                continue;
            }
            $g = $gmap[$r['label']] ?? array_fill(0, $nK, 0.0);
            $rowsLaju[] = [
                'label' => $r['label'],
                'vals' => array_values($g),
            ];

            $base = $iBase !== false ? ($r['vals'][$iBase] ?? null) : null;
            $vals = [];
            $prev = $base;
            foreach ($py as $c => $_) {
                $gc = $g[$c] ?? null;
                $v = ($this->math->isNum($prev) && $this->math->isNum($gc))
                    ? (float) $prev * (1.0 + ((float) $gc / 100.0))
                    : null;
                $vals[] = $v;
                $prev = $v;
            }
            $rowsNilai[] = ['label' => $r['label'], 'vals' => $vals];
        }

        $C['4.A.2'] = $this->math->tambahJumlah([
            'years' => array_values($py),
            'rowLabel' => $nilai['rowLabel'] ?? '',
            'rows' => $rowsNilai,
            'status' => 'proj',
        ]);

        $nJml = $this->math->jumlahVals($C['4.A.2'], $nK);
        $totBaseVals = [];
        foreach (($nilai['rows'] ?? []) as $r) {
            if (! $this->math->isSkip($r['label'] ?? '')) {
                $totBaseVals[] = $iBase !== false ? ($r['vals'][$iBase] ?? null) : null;
            }
        }
        $totBase = $this->math->jumlah($totBaseVals);

        $lajuAgg = [];
        foreach ($nJml as $c => $v) {
            $lajuAgg[] = $this->math->lajuTahunan($v, $c === 0 ? $totBase : $nJml[$c - 1]);
        }

        $rowsLaju[] = [
            'label' => 'Laju PDRB',
            'isJumlah' => true,
            'vals' => $lajuAgg,
        ];

        $C['4.A.1'] = [
            'years' => array_values($py),
            'rowLabel' => $nilai['rowLabel'] ?? '',
            'rows' => $rowsLaju,
            'status' => 'proj',
            'persen' => true,
        ];
    }

    /** R17: Hitung laju PDRB berbasis rentang tren linier historis untuk seluruh sektor. */
    public function calculateTrendRates(array $pdrbNilai, int $dari, int $sampai, array $py, int $thDasar): array
    {
        $years = $pdrbNilai['years'] ?? [];
        $iBase = array_search($thDasar, $years, true);
        $result = [];

        foreach (($pdrbNilai['rows'] ?? []) as $r) {
            if ($this->math->isSkip($r['label'] ?? '')) {
                continue;
            }
            $base = $iBase !== false ? ($r['vals'][$iBase] ?? null) : null;
            $res = $this->math->lajuTren($years, $r['vals'] ?? [], $dari, $sampai, $py, $base);
            if ($res) {
                $result[$r['label']] = $res;
            }
        }

        return $result;
    }
}
