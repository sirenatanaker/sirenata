<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 3: Angkatan Kerja (AK) — Bab II historis (2.E.1 s/d 2.E.4) & Bab III proyeksi (3.C.1 s/d 3.C.4).
 * Menggunakan R15 (AK = PUK * TPAK / 100) lalu R02 (proporsionalisasi pita B s/d D terhadap 3.C.1).
 */
class AngkatanKerjaProjectionService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function calculateHistorical(array &$C): void
    {
        $pairs = [
            ['2.E.1', '2.C.1', '2.D.1'],
            ['2.E.2', '2.C.2', '2.D.2'],
            ['2.E.3', '2.C.3', '2.D.3'],
            ['2.E.4', '2.C.4', '2.D.4'],
        ];

        foreach ($pairs as [$k, $cp, $ct]) {
            $p = $C[$cp] ?? null;
            $t = $C[$ct] ?? null;
            if (! $p || ! $t) {
                continue;
            }
            $rows = [];
            foreach (($p['rows'] ?? []) as $rp) {
                if ($this->math->isSkip($rp['label'] ?? '')) {
                    continue;
                }
                $rt = $this->math->cari($t, $rp['label']);
                $vals = [];
                foreach (($p['years'] ?? []) as $i => $y) {
                    $j = array_search($y, $t['years'] ?? [], true);
                    $tpVal = ($rt && $j !== false) ? ($rt['vals'][$j] ?? null) : null;
                    $vals[] = $this->math->akDariPukTpak($rp['vals'][$i] ?? null, $tpVal);
                }
                $rows[] = ['label' => $rp['label'], 'vals' => $vals];
            }
            $C[$k] = $this->math->tambahJumlah([
                'years' => array_values($p['years']),
                'rowLabel' => $p['rowLabel'] ?? '',
                'rows' => $rows,
                'status' => 'calc',
            ]);
        }
    }

    public function calculateProjection(array &$C, array $tpakSementara, array $py): array
    {
        $nK = count($py);

        foreach (RtkFormulaPrimitives::AK_KAR as $idx => $kode) {
            $pukKode = RtkFormulaPrimitives::PUK_KAR[$idx][0];
            $tpKode = RtkFormulaPrimitives::TPAK_KAR[$idx][0];
            $puk = $C[$pukKode] ?? null;
            $tps = $tpakSementara[$tpKode] ?? null;

            if (! $puk || ! $tps) {
                $C[$kode] = ['years' => array_values($py), 'rows' => [], 'status' => 'proj'];
                continue;
            }

            $rows = [];
            foreach (($puk['rows'] ?? []) as $rp) {
                if (! empty($rp['isJumlah'])) {
                    continue;
                }
                $rt = $this->math->cari($tps, $rp['label']);
                $mandiri = [];
                foreach ($py as $c => $_) {
                    $mandiri[] = $this->math->akDariPukTpak($rp['vals'][$c] ?? null, $rt ? ($rt['vals'][$c] ?? null) : null);
                }
                $rows[] = [
                    'label' => $rp['label'],
                    'mandiri' => $mandiri,
                    'vals' => $mandiri,
                ];
            }

            if ($idx > 0) {
                $akTot = $this->math->jumlahVals($C['3.C.1'] ?? null, $nK);
                foreach ($py as $c => $_) {
                    $n2 = $this->math->proporsionalisasi(
                        array_map(fn ($r) => $r['mandiri'][$c] ?? null, $rows),
                        (float) ($akTot[$c] ?? 0.0)
                    );
                    foreach ($rows as $i => $r) {
                        $rows[$i]['vals'][$c] = $n2[$i];
                    }
                }
            }

            $C[$kode] = $this->math->tambahJumlah([
                'years' => array_values($py),
                'rowLabel' => $puk['rowLabel'] ?? '',
                'rows' => $rows,
                'status' => 'proj',
            ]);
        }

        return $this->math->jumlahVals($C['3.C.1'] ?? null, $nK);
    }
}
