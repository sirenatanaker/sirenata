<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 6: Penganggur Terbuka & Neraca Ketenagakerjaan — Bab II (2.G.x), Bab V (5.A.1 s/d 5.D.2),
 * Neraca Ringkas (_NERACA), dan Target & Selisih (_TARGET).
 */
class PengangguranNeracaService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function calculateHistorical(array &$C): void
    {
        $pairs = [
            ['2.G.1', '2.G.2', '2.E.1', '2.F.2'],
            ['2.G.3', '2.G.4', '2.E.2', '2.F.3'],
            ['2.G.5', '2.G.6', '2.E.3', '2.F.4'],
            ['2.G.7', '2.G.8', '2.E.4', '2.F.8'],
        ];

        foreach ($pairs as [$kp, $kt, $kak, $kpyb]) {
            $a = $C[$kak] ?? null;
            $b = $C[$kpyb] ?? null;
            if (! $a || ! $b) {
                continue;
            }
            $rows = [];
            foreach (($a['rows'] ?? []) as $ra) {
                if ($this->math->isSkip($ra['label'] ?? '')) {
                    continue;
                }
                $rb = $this->math->cari($b, $ra['label']);
                $vals = [];
                foreach (($a['years'] ?? []) as $i => $y) {
                    $j = array_search($y, $b['years'] ?? [], true);
                    $pybVal = ($rb && $j !== false) ? ($rb['vals'][$j] ?? null) : null;
                    $vals[] = $this->math->penganggurTerbuka($ra['vals'][$i] ?? null, $pybVal);
                }
                $rows[] = ['label' => $ra['label'], 'vals' => $vals];
            }

            $C[$kp] = $this->math->tambahJumlah([
                'years' => array_values($a['years']),
                'rowLabel' => $a['rowLabel'] ?? '',
                'rows' => $rows,
                'status' => 'calc',
            ]);

            $jp = $this->math->barisJumlah($C[$kp]);
            $ja = $this->math->barisJumlah($a);
            $rowsT = [];
            foreach ($C[$kp]['rows'] as $r) {
                if (! empty($r['isJumlah'])) {
                    continue;
                }
                $ra = $this->math->cari($a, $r['label']);
                $tVals = [];
                foreach ($r['vals'] as $i => $v) {
                    $tVals[] = $this->math->tpt($v, $ra ? ($ra['vals'][$i] ?? null) : null);
                }
                $rowsT[] = ['label' => $r['label'], 'vals' => $tVals];
            }

            $aggTpt = [];
            foreach (($jp['vals'] ?? []) as $i => $v) {
                $aggTpt[] = $this->math->tpt($v, $ja ? ($ja['vals'][$i] ?? null) : null);
            }
            $rowsT[] = ['label' => 'TPT', 'isJumlah' => true, 'vals' => $aggTpt];

            $C[$kt] = [
                'years' => array_values($a['years']),
                'rowLabel' => $a['rowLabel'] ?? '',
                'rows' => $rowsT,
                'status' => 'calc',
                'persen' => true,
            ];
        }
    }

    public function calculateProjection(array &$C, array $py, array $pukTot, array $akTotJml, array $kkTot, ?array $target = null): void
    {
        $nK = count($py);

        foreach (RtkFormulaPrimitives::NERACA as [$kPt, $kTpt, $kAk, $kKk]) {
            $ak = $C[$kAk] ?? null;
            $kk = $C[$kKk] ?? null;
            if (! $ak || ! $kk) {
                continue;
            }

            $rows = [];
            foreach (($ak['rows'] ?? []) as $ra) {
                if (! empty($ra['isJumlah'])) {
                    continue;
                }
                $rk = $this->math->cari($kk, $ra['label']);
                $vals = [];
                foreach ($ra['vals'] as $c => $v) {
                    $vals[] = $this->math->penganggurTerbuka($v, $rk ? ($rk['vals'][$c] ?? null) : null);
                }
                $rows[] = ['label' => $ra['label'], 'vals' => $vals];
            }

            $C[$kPt] = $this->math->tambahJumlah([
                'years' => array_values($py),
                'rowLabel' => $ak['rowLabel'] ?? '',
                'rows' => $rows,
                'status' => 'proj',
            ]);

            $jp = $this->math->jumlahVals($C[$kPt], $nK);
            $ja = $this->math->jumlahVals($ak, $nK);

            $rowsT = [];
            foreach ($C[$kPt]['rows'] as $r) {
                if (! empty($r['isJumlah'])) {
                    continue;
                }
                $ra = $this->math->cari($ak, $r['label']);
                $tVals = [];
                foreach ($r['vals'] as $c => $v) {
                    $tVals[] = $this->math->tpt($v, $ra ? ($ra['vals'][$c] ?? null) : null);
                }
                $rowsT[] = ['label' => $r['label'], 'vals' => $tVals];
            }

            $aggTpt = [];
            foreach ($jp as $c => $v) {
                $aggTpt[] = $this->math->tpt($v, $ja[$c] ?? null);
            }
            $rowsT[] = ['label' => 'TPT', 'isJumlah' => true, 'vals' => $aggTpt];

            $C[$kTpt] = [
                'years' => array_values($py),
                'rowLabel' => $ak['rowLabel'] ?? '',
                'rows' => $rowsT,
                'status' => 'proj',
                'persen' => true,
            ];
        }

        // Neraca ringkas (_NERACA)
        $neraca = [];
        foreach ($py as $c => $y) {
            $akVal = $akTotJml[$c] ?? null;
            $kkVal = $kkTot[$c] ?? null;
            $ptVal = $this->math->penganggurTerbuka($akVal, $kkVal);
            $neraca[] = [
                'tahun' => $y,
                'puk' => $pukTot[$c] ?? null,
                'ak' => $akVal,
                'kk' => $kkVal,
                'pt' => $ptVal,
                'tpt' => $this->math->tpt($ptVal, $akVal),
                'tkk' => $this->math->tkk($kkVal, $akVal),
                'tpak' => $this->math->tpakBalik($akVal, $pukTot[$c] ?? null),
            ];
        }
        $C['_NERACA'] = $neraca;

        // Target & selisih (_TARGET)
        $C['_TARGET'] = [];
        if (! empty($target)) {
            $peta = [
                '3.A.1' => 'Penduduk Usia Kerja (PUK)',
                '3.B.1' => 'Tingkat Partisipasi Angkatan Kerja (TPAK)',
                '3.C.1' => 'Angkatan Kerja (AK)',
                '4.C.1' => 'Kesempatan Kerja (KK)',
                '5.A.1' => 'Penganggur Terbuka (PT)',
                '5.A.2' => 'Tingkat Penganggur Terbuka (TPT)',
            ];
            foreach ($peta as $kode => $nama) {
                $tg = $target[$nama] ?? null;
                if (! $tg) {
                    continue;
                }
                $jml = $this->math->barisJumlah($C[$kode] ?? null);
                if (! $jml) {
                    continue;
                }
                $selisihVals = [];
                foreach ($jml['vals'] as $c => $v) {
                    $selisihVals[] = $this->math->selisih($v, $tg[$c] ?? null);
                }
                $C['_TARGET'][$kode] = [
                    'nama' => $nama,
                    'target' => $tg,
                    'hasil' => array_values($jml['vals']),
                    'selisih' => $selisihVals,
                ];
            }
        }
    }
}
