<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 5: Kesempatan Kerja (KK) — Bab IV (4.C.1 s/d 4.C.8) & Elastisitas Historis (_ELAS_HIST).
 * 4.C.1 dihitung via PYB0 * (1 + E*g/100)^(t - t0); 4.C.2 s/d 4.C.8 diproporsionalisasi (R02).
 */
class KesempatanKerjaProjectionService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function calculate(array &$C, array $pdrb, array $P, array $py): array
    {
        $nK = count($py);
        $td = (int) $P['thDasar'];
        $hA = (int) $P['hA'];
        $hZ = (int) $P['hZ'];
        $lajuAll = $P['laju'] ?? [];

        // Elastisitas historis (_ELAS_HIST)
        if (! empty($pdrb['nilai']) && ! empty($C['2.F.1'])) {
            $n = $hZ - $hA;
            $f1 = $C['2.F.1'];
            $pdrbNilai = $pdrb['nilai'];
            $ia = array_search($hA, $f1['years'] ?? [], true);
            $iz = array_search($hZ, $f1['years'] ?? [], true);
            $ja = array_search($hA, $pdrbNilai['years'] ?? [], true);
            $jz = array_search($hZ, $pdrbNilai['years'] ?? [], true);

            $elasRows = [];
            foreach (($f1['rows'] ?? []) as $r) {
                if ($this->math->isSkip($r['label'] ?? '')) {
                    continue;
                }
                $rp = $this->math->cari($pdrbNilai, $r['label']);
                $Rl = ($ia !== false && $iz !== false)
                    ? $this->math->lajuCAGR($r['vals'][$ia] ?? null, $r['vals'][$iz] ?? null, $n)
                    : null;
                $Ry = ($rp && $ja !== false && $jz !== false)
                    ? $this->math->lajuCAGR($rp['vals'][$ja] ?? null, $rp['vals'][$jz] ?? null, $n)
                    : null;
                $elasRows[] = [
                    'label' => $r['label'],
                    'Rl' => $Rl,
                    'Ry' => $Ry,
                    'E' => $this->math->elastisitas($Rl, $Ry),
                ];
            }

            $C['_ELAS_HIST'] = [
                'years' => [$hA, $hZ],
                'rowLabel' => 'Lapangan Usaha',
                'rows' => $elasRows,
            ];
        }

        // 4.C.1 KK Lapangan Usaha
        $src = $C['2.F.1'] ?? null;
        $iBase = $src ? array_search($td, $src['years'] ?? [], true) : false;
        $gmap = $P['gpdrb'] ?? [];
        $emap = $P['elas'] ?? [];
        $rows = [];

        if ($src) {
            foreach (($src['rows'] ?? []) as $r) {
                if ($this->math->isSkip($r['label'] ?? '')) {
                    continue;
                }
                $base = $iBase !== false ? ($r['vals'][$iBase] ?? null) : null;
                $E = $emap[$r['label']] ?? array_fill(0, $nK, 0.0);
                $g = $gmap[$r['label']] ?? array_fill(0, $nK, 0.0);
                $vals = [];
                foreach ($py as $c => $y) {
                    $vals[] = $this->math->kkLapanganUsaha($base, $E[$c] ?? null, $g[$c] ?? null, $y, $td);
                }
                $rows[] = ['label' => $r['label'], 'vals' => $vals];
            }
        }

        $C['4.C.1'] = $this->math->tambahJumlah([
            'years' => array_values($py),
            'rowLabel' => $src['rowLabel'] ?? '',
            'rows' => $rows,
            'status' => 'proj',
        ]);

        $kkTot = $this->math->jumlahVals($C['4.C.1'], $nK);

        // 4.C.2 - 4.C.8 KK karakteristik lain: R01 mandiri lalu R02
        foreach (array_slice(RtkFormulaPrimitives::KK_KAR, 1) as [$kode, $srcKode]) {
            $m = $this->math->proyeksiTabel($C[$srcKode] ?? null, $lajuAll[$kode] ?? [], $td, $py, false);
            if (! $m) {
                $C[$kode] = ['years' => array_values($py), 'rows' => [], 'status' => 'proj'];
                continue;
            }
            $karRows = [];
            foreach ($m['rows'] as $r) {
                $karRows[] = [
                    'label' => $r['label'],
                    'mandiri' => $r['vals'],
                    'vals' => $r['vals'],
                ];
            }
            foreach ($py as $c => $_) {
                $n2 = $this->math->proporsionalisasi(
                    array_map(fn ($r) => $r['mandiri'][$c] ?? null, $karRows),
                    (float) ($kkTot[$c] ?? 0.0)
                );
                foreach ($karRows as $i => $r) {
                    $karRows[$i]['vals'][$c] = $n2[$i];
                }
            }
            $C[$kode] = $this->math->tambahJumlah([
                'years' => array_values($py),
                'rowLabel' => $m['rowLabel'] ?? '',
                'rows' => $karRows,
                'status' => 'proj',
            ]);
        }

        return $kkTot;
    }
}
