<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 1: Penduduk Usia Kerja (PUK) — Bab III (3.A.1 s/d 3.A.4).
 * 3.A.1 (Golongan Umur) menjadi tabel pengendali; 3.A.2 s/d 3.A.4 diproporsionalisasi (R02).
 */
class PukProjectionService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function calculate(array &$C, array $P, array $py): array
    {
        $nK = count($py);
        $td = (int) $P['thDasar'];
        $lajuAll = $P['laju'] ?? [];

        // 3.A.1 PUK pengendali
        $projPengendali = $this->math->proyeksiTabel($C['2.C.1'] ?? null, $lajuAll['3.A.1'] ?? [], $td, $py, false)
            ?? ['years' => array_values($py), 'rows' => []];
        $projPengendali['status'] = 'proj';
        $C['3.A.1'] = $this->math->tambahJumlah($projPengendali);

        $pukTot = $this->math->jumlahVals($C['3.A.1'], $nK);

        // 3.A.2 - 3.A.4 PUK karakteristik lain: proyeksi mandiri lalu R02
        foreach (array_slice(RtkFormulaPrimitives::PUK_KAR, 1) as [$kode, $src]) {
            $m = $this->math->proyeksiTabel($C[$src] ?? null, $lajuAll[$kode] ?? [], $td, $py, false);
            if (! $m) {
                $C[$kode] = ['years' => array_values($py), 'rows' => [], 'status' => 'proj'];
                continue;
            }
            $rows = [];
            foreach ($m['rows'] as $r) {
                $rows[] = [
                    'label' => $r['label'],
                    'vals' => $r['vals'],
                    'mandiri' => $r['vals'],
                ];
            }
            foreach ($py as $c => $_) {
                $norm2 = $this->math->proporsionalisasi(
                    array_map(fn ($r) => $r['mandiri'][$c] ?? null, $rows),
                    (float) ($pukTot[$c] ?? 0.0)
                );
                foreach ($rows as $i => $r) {
                    $rows[$i]['vals'][$c] = $norm2[$i];
                }
            }
            $C[$kode] = $this->math->tambahJumlah([
                'years' => array_values($py),
                'rowLabel' => $m['rowLabel'] ?? '',
                'rows' => $rows,
                'status' => 'proj',
                'antara' => true,
            ]);
        }

        return $pukTot;
    }
}
