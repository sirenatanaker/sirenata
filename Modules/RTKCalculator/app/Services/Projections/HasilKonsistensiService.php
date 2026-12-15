<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 9: Hasil Proyeksi (Struktur % R06), 12 Cek Konsistensi (no. 1-10, 12, 13),
 * dan Pembanding Excel (bandingExcel).
 */
class HasilKonsistensiService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function cekKonsistensi(array $C): array
    {
        $hasil = [];
        $maks = function (array $arr): float {
            $m = 0.0;
            foreach ($arr as $v) {
                if ($this->math->isNum($v)) {
                    $m = max($m, abs((float) $v));
                }
            }

            return $m;
        };
        $add = function (int $no, string $nama, float $w, float $tol, string $cat = '') use (&$hasil): void {
            $hasil[] = [
                'no' => $no,
                'nama' => $nama,
                'w' => $w,
                'tol' => $tol,
                'lulus' => $this->math->isNum($w) && $w <= $tol,
                'cat' => $cat,
            ];
        };

        // 1. AK = PUK * TPAK / 100
        $d = [];
        foreach ([['3.A.1', '3.B.1', '3.C.1'], ['3.A.2', '3.B.2', '3.C.2'], ['3.A.3', '3.B.3', '3.C.3'], ['3.A.4', '3.B.4', '3.C.4']] as [$kp, $kt, $ka]) {
            $p = $C[$kp] ?? null;
            $t = $C[$kt] ?? null;
            $a = $C[$ka] ?? null;
            if (! $p || ! $t || ! $a) {
                continue;
            }
            foreach (($a['rows'] ?? []) as $ra) {
                if (! empty($ra['isJumlah'])) {
                    continue;
                }
                $rp = $this->math->cari($p, $ra['label']);
                $rt = $this->math->cari($t, $ra['label']);
                if (! $rp || ! $rt) {
                    continue;
                }
                foreach ($ra['vals'] as $c => $v) {
                    $calc = $this->math->akDariPukTpak($rp['vals'][$c] ?? null, $rt['vals'][$c] ?? null);
                    if ($this->math->isNum($v) && $this->math->isNum($calc)) {
                        $d[] = (float) $v - $calc;
                    }
                }
            }
        }
        $add(1, 'AK = PUK × TPAK ÷ 100', $maks($d), 5.0, 'orang');

        // 2. PT historis = AK - PYB
        $d = [];
        if (! empty($C['2.E.1']) && ! empty($C['2.F.2']) && ! empty($C['2.G.1'])) {
            foreach ($C['2.G.1']['rows'] as $rg) {
                if (! empty($rg['isJumlah'])) {
                    continue;
                }
                $ra = $this->math->cari($C['2.E.1'], $rg['label']);
                $rb = $this->math->cari($C['2.F.2'], $rg['label']);
                if (! $ra || ! $rb) {
                    continue;
                }
                foreach ($rg['vals'] as $c => $v) {
                    if ($this->math->isNum($v) && $this->math->isNum($ra['vals'][$c] ?? null) && $this->math->isNum($rb['vals'][$c] ?? null)) {
                        $d[] = (float) $v - ((float) $ra['vals'][$c] - (float) $rb['vals'][$c]);
                    }
                }
            }
        }
        $add(2, 'PT historis = AK − PYB', $maks($d), 1e-6);

        // 3. TPT = PT / AK * 100
        $d = [];
        if (! empty($C['2.G.2']) && ! empty($C['2.G.1']) && ! empty($C['2.E.1'])) {
            foreach ($C['2.G.2']['rows'] as $rt) {
                if (! empty($rt['isJumlah'])) {
                    continue;
                }
                $rp = $this->math->cari($C['2.G.1'], $rt['label']);
                $ra = $this->math->cari($C['2.E.1'], $rt['label']);
                if (! $rp || ! $ra) {
                    continue;
                }
                foreach ($rt['vals'] as $c => $v) {
                    $d[] = (float) ($v ?? 0.0) - (float) ($this->math->tpt($rp['vals'][$c] ?? null, $ra['vals'][$c] ?? null) ?? 0.0);
                }
            }
        }
        $add(3, 'TPT = PT ÷ AK × 100', $maks($d), 1e-9);

        // 4. Σ4.C.1 = ... = Σ4.C.8
        $kodeKK = ['4.C.1', '4.C.2', '4.C.3', '4.C.4', '4.C.5', '4.C.6', '4.C.7', '4.C.8'];
        $terisi = array_values(array_filter($kodeKK, function ($k) use ($C) {
            if (empty($C[$k]['rows'])) {
                return false;
            }
            foreach ($C[$k]['rows'] as $r) {
                if (empty($r['isJumlah'])) {
                    return true;
                }
            }

            return false;
        }));
        $totals = [];
        foreach ($terisi as $k) {
            $j = $this->math->barisJumlah($C[$k]);
            if ($j) {
                $totals[] = $j['vals'];
            }
        }
        $d = [];
        if (! empty($totals)) {
            foreach ($totals as $v) {
                foreach ($v as $c => $x) {
                    $d[] = (float) $x - (float) ($totals[0][$c] ?? 0.0);
                }
            }
        }
        $nKosong = count($kodeKK) - count($terisi);
        $add(
            4,
            'Σ4.C.1 = Σ4.C.2 = … = Σ4.C.8',
            $maks($d),
            1.0,
            count($terisi).' karakteristik diuji'.($nKosong ? " · {$nKosong} tak berisi data, dilewati" : '')
        );

        // 5. 5.X.1 = 3.C.X - 4.C.X
        $d = [];
        foreach (RtkFormulaPrimitives::NERACA as [$kPt, , $kAk, $kKk]) {
            $p = $C[$kPt] ?? null;
            $a = $C[$kAk] ?? null;
            $k = $C[$kKk] ?? null;
            if (! $p || ! $a || ! $k) {
                continue;
            }
            foreach ($p['rows'] as $rp) {
                if (! empty($rp['isJumlah'])) {
                    continue;
                }
                $ra = $this->math->cari($a, $rp['label']);
                $rk = $this->math->cari($k, $rp['label']);
                if (! $ra || ! $rk) {
                    continue;
                }
                foreach ($rp['vals'] as $c => $v) {
                    if ($this->math->isNum($v) && $this->math->isNum($ra['vals'][$c] ?? null) && $this->math->isNum($rk['vals'][$c] ?? null)) {
                        $d[] = (float) $v - ((float) $ra['vals'][$c] - (float) $rk['vals'][$c]);
                    }
                }
            }
        }
        $add(5, '5.X.1 = 3.C.X − 4.C.X (pasangan silang)', $maks($d), 1.0, '3.C.1↔4.C.2 · 3.C.2↔4.C.3 · 3.C.3↔4.C.4 · 3.C.4↔4.C.8');

        // 6. 5.X.2 = 5.X.1 / 3.C.X * 100
        $d = [];
        foreach (RtkFormulaPrimitives::NERACA as [$kPt, $kTpt, $kAk]) {
            $p = $C[$kPt] ?? null;
            $t = $C[$kTpt] ?? null;
            $a = $C[$kAk] ?? null;
            if (! $p || ! $t || ! $a) {
                continue;
            }
            foreach ($t['rows'] as $rt) {
                if (! empty($rt['isJumlah'])) {
                    continue;
                }
                $rp = $this->math->cari($p, $rt['label']);
                $ra = $this->math->cari($a, $rt['label']);
                if (! $rp || ! $ra) {
                    continue;
                }
                foreach ($rt['vals'] as $c => $v) {
                    $d[] = (float) ($v ?? 0.0) - (float) ($this->math->tpt($rp['vals'][$c] ?? null, $ra['vals'][$c] ?? null) ?? 0.0);
                }
            }
        }
        $add(6, '5.X.2 = 5.X.1 ÷ 3.C.X × 100', $maks($d), 1e-9);

        // 7. TPAK total = ΣAK / ΣPUK * 100
        $d = [];
        foreach (['1', '2', '3', '4'] as $i) {
            $t = $C['3.B.'.$i] ?? null;
            $a = $this->math->barisJumlah($C['3.C.'.$i] ?? null);
            $p = $this->math->barisJumlah($C['3.A.'.$i] ?? null);
            $agg = $this->math->barisJumlah($t);
            if (! $agg || ! $a || ! $p) {
                continue;
            }
            foreach ($agg['vals'] as $c => $v) {
                if (empty($p['vals'][$c])) {
                    continue;
                }
                $d[] = (float) ($v ?? 0.0) - (float) ($this->math->tpakBalik($a['vals'][$c] ?? null, $p['vals'][$c] ?? null) ?? 0.0);
            }
        }
        $add(7, 'TPAK total = ΣAK ÷ ΣPUK × 100 (bukan SUM)', $maks($d), 1e-9);

        // 8. Elastisitas negatif dibiarkan
        $eh = $C['_ELAS_HIST'] ?? null;
        $neg = 0;
        foreach (($eh['rows'] ?? []) as $r) {
            if ($this->math->isNum($r['E'] ?? null) && $r['E'] < 0) {
                $neg++;
            }
        }
        $add(8, 'Elastisitas negatif tidak dipaksa positif', 0.0, 1e-9, "{$neg} sektor bernilai negatif");

        // 9. KK boleh < PYB historis
        $turun = 0;
        if (! empty($C['4.C.1']) && ! empty($C['2.F.1'])) {
            foreach ($C['4.C.1']['rows'] as $r) {
                if (! empty($r['isJumlah'])) {
                    continue;
                }
                $rh = $this->math->cari($C['2.F.1'], $r['label']);
                $lastProj = end($r['vals']);
                $lastHist = $rh ? end($rh['vals']) : null;
                if ($this->math->isNum($lastProj) && $this->math->isNum($lastHist) && $lastProj < $lastHist) {
                    $turun++;
                }
            }
        }
        $add(9, 'KK boleh lebih kecil dari PYB historis', 0.0, 1e-9, "{$turun} sektor menyusut");

        // 10. Data historis >= 4 tahun
        $nH = isset($C['2.C.1']['years']) ? count($C['2.C.1']['years']) : 0;
        $add(10, 'Data historis minimal 4 tahun', $nH >= 4 ? 0.0 : 99.0, 1e-9, "n = {$nH} tahun");

        // 12. Σ proporsi = 1
        $d = [];
        foreach (['4.C.2', '4.C.3', '4.C.4', '4.C.5', '4.C.6', '4.C.7', '4.C.8'] as $k) {
            $t = $C[$k] ?? null;
            if (! $t) {
                continue;
            }
            $j = $this->math->barisJumlah($t);
            if (! $j) {
                continue;
            }
            foreach ($j['vals'] as $c => $tot) {
                if (! $tot) {
                    continue;
                }
                $sumRows = $this->math->jumlah(array_map(
                    fn ($r) => empty($r['isJumlah']) ? ($r['vals'][$c] ?? null) : null,
                    $t['rows']
                ));
                $d[] = $sumRows / (float) $tot - 1.0;
            }
        }
        $add(12, 'Σ proporsi = 1', $maks($d), 1e-12);

        // 13. TKK + TPT = 100
        $d = [];
        foreach (($C['_NERACA'] ?? []) as $n) {
            $d[] = (float) ($n['tkk'] ?? 0.0) + (float) ($n['tpt'] ?? 0.0) - 100.0;
        }
        $add(13, 'TKK + TPT = 100', $maks($d), 1e-9);

        return $hasil;
    }

    public function hitungStrukturTabel(?array $tbl): ?array
    {
        if (! $tbl || empty($tbl['rows'])) {
            return null;
        }
        $jml = $this->math->barisJumlah($tbl);
        if (! $jml) {
            return null;
        }
        $rows = [];
        foreach ($tbl['rows'] as $r) {
            if (! empty($r['isJumlah'])) {
                continue;
            }
            $vals = [];
            foreach ($r['vals'] as $c => $v) {
                $vals[] = $this->math->strukturPersen($v, $jml['vals'][$c] ?? null);
            }
            $rows[] = ['label' => $r['label'], 'vals' => $vals];
        }

        return [
            'years' => $tbl['years'] ?? [],
            'rowLabel' => $tbl['rowLabel'] ?? '',
            'rows' => $rows,
            'persen' => true,
        ];
    }

    public function bandingExcel(array $C, array $excelRaw, int $pA, int $pZ): array
    {
        $out = [];
        $aggSet = ['jumlah', 'tpak', 'tpt', 'rata rata', 'total'];
        $agregat = fn (string $s): bool => in_array($s, $aggSet, true) || (bool) preg_match('/^(jumlah|total|rata rata)\b/', $s);
        $cocokLabel = function (string $a, string $b) use ($agregat): bool {
            $na = $this->math->norm($a);
            $nb = $this->math->norm($b);
            if ($na === $nb) {
                return true;
            }
            if ($agregat($na) && $agregat($nb)) {
                return true;
            }

            return $this->math->normLoose($a) === $this->math->normLoose($b);
        };

        foreach ($excelRaw as $kode => $theirs) {
            if (! preg_match('/^[345]\./', (string) $kode)) {
                continue;
            }
            $mine = $C[$kode] ?? null;
            if (! $mine || ! $theirs) {
                continue;
            }
            $worst = 0.0;
            $n = 0;
            $ok = true;
            foreach (($theirs['rows'] ?? []) as $rt) {
                $rm = null;
                foreach (($mine['rows'] ?? []) as $r) {
                    if ($cocokLabel($r['label'] ?? '', $rt['label'] ?? '')) {
                        $rm = $r;
                        break;
                    }
                }
                if (! $rm) {
                    $ok = false;
                    continue;
                }
                foreach (($theirs['years'] ?? []) as $i => $y) {
                    if ($y < $pA || $y > $pZ) {
                        continue;
                    }
                    $c = array_search($y, $mine['years'] ?? [], true);
                    if ($c === false) {
                        continue;
                    }
                    $a = $rm['vals'][$c] ?? null;
                    $b = $rt['vals'][$i] ?? null;
                    if (! $this->math->isNum($a) || ! $this->math->isNum($b)) {
                        continue;
                    }
                    $n++;
                    $worst = max($worst, abs((float) $a - (float) $b));
                }
            }
            if ($n > 0) {
                $out[] = [
                    'kode' => $kode,
                    'n' => $n,
                    'worst' => $worst,
                    'cocok' => $ok && $worst <= (! empty($mine['persen']) ? 1e-7 : 1e-4),
                ];
            }
        }

        usort($out, fn ($a, $b) => strcmp($a['kode'], $b['kode']));

        return $out;
    }
}
