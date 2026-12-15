<?php

namespace Modules\RTKCalculator\Services;

/**
 * Primitif rumus matematika RTK Makro (R01 s/d R18).
 * Terjemahan 1:1 dari engine.js tanpa mengubah rumus perhitungan.
 */
class RtkFormulaPrimitives
{
    public const SKIP_LABELS = [
        'jumlah',
        'tpak',
        'tpt',
        'rata-rata',
        'total',
        'pdrb ( miliar )',
        'pdrb (miliar)',
        'laju pdrb',
        'pdrb',
    ];

    public const PUK_KAR = [
        ['3.A.1', '2.C.1'],
        ['3.A.2', '2.C.2'],
        ['3.A.3', '2.C.3'],
        ['3.A.4', '2.C.4'],
    ];

    public const TPAK_KAR = [
        ['3.B.1', '2.D.1'],
        ['3.B.2', '2.D.2'],
        ['3.B.3', '2.D.3'],
        ['3.B.4', '2.D.4'],
    ];

    public const AK_KAR = ['3.C.1', '3.C.2', '3.C.3', '3.C.4'];

    public const KK_KAR = [
        ['4.C.1', '2.F.1'],
        ['4.C.3', '2.F.3'],
        ['4.C.4', '2.F.4'],
        ['4.C.2', '2.F.2'],
        ['4.C.5', '2.F.5'],
        ['4.C.6', '2.F.6'],
        ['4.C.7', '2.F.7'],
        ['4.C.8', '2.F.8'],
    ];

    /** Pasangan Bab V (sengaja bersilangan sesuai spesifikasi RTK Makro). */
    public const NERACA = [
        ['5.A.1', '5.A.2', '3.C.1', '4.C.2'],
        ['5.B.1', '5.B.2', '3.C.2', '4.C.3'],
        ['5.C.1', '5.C.2', '3.C.3', '4.C.4'],
        ['5.D.1', '5.D.2', '3.C.4', '4.C.8'],
    ];

    public function isNum(mixed $v): bool
    {
        return (is_int($v) || is_float($v)) && is_finite((float) $v);
    }

    /** R05: Laju pertumbuhan CAGR = ((vAkhir / vAwal)^(1/n) - 1) * 100. */
    public function lajuCAGR(mixed $vAwal, mixed $vAkhir, int|float $n): ?float
    {
        if (! $this->isNum($vAwal) || ! $this->isNum($vAkhir) || ! $n) {
            return null;
        }
        if ($vAwal <= 0 || $vAkhir <= 0) {
            return null;
        }

        return (pow((float) $vAkhir / (float) $vAwal, 1.0 / (float) $n) - 1.0) * 100.0;
    }

    /** R14: Rata tambahan = (vAkhir - vAwal) / n. */
    public function rataTambahan(mixed $vAwal, mixed $vAkhir, int|float $n): ?float
    {
        if (! $this->isNum($vAwal) || ! $this->isNum($vAkhir) || ! $n) {
            return null;
        }

        return ((float) $vAkhir - (float) $vAwal) / (float) $n;
    }

    /** R01: Proyeksi geometrik = vBase * (1 + r/100)^(tahun - tahunDasar). */
    public function proyeksiGeometrik(mixed $vBase, mixed $lajuPersen, int|float $tahun, int|float $tahunDasar): ?float
    {
        if (! $this->isNum($vBase) || ! $this->isNum($lajuPersen)) {
            return null;
        }

        return (float) $vBase * pow(1.0 + ((float) $lajuPersen / 100.0), (float) $tahun - (float) $tahunDasar);
    }

    /** R02: Proporsionalisasi agar jumlah komponen tepat sama dengan total pengendali. */
    public function proporsionalisasi(array $vals, float $totalPengendali): array
    {
        $s = 0.0;
        foreach ($vals as $v) {
            if ($this->isNum($v)) {
                $s += (float) $v;
            }
        }
        if (! $s) {
            return array_fill(0, count($vals), 0.0);
        }

        return array_map(
            fn ($v) => $this->isNum($v) ? ((float) $v / $s * $totalPengendali) : 0.0,
            $vals
        );
    }

    /** R15: AK = PUK * TPAK / 100. */
    public function akDariPukTpak(mixed $puk, mixed $tpak): ?float
    {
        if (! $this->isNum($puk) || ! $this->isNum($tpak)) {
            return null;
        }

        return (float) $puk * (float) $tpak / 100.0;
    }

    /** Invers R15: TPAK = AK / PUK * 100. */
    public function tpakBalik(mixed $ak, mixed $puk): ?float
    {
        if (! $this->isNum($ak) || ! $this->isNum($puk) || (float) $puk == 0.0) {
            return null;
        }

        return (float) $ak / (float) $puk * 100.0;
    }

    /** R16: Elastisitas = laju PYB / laju PDRB. */
    public function elastisitas(mixed $lajuPyb, mixed $lajuPdrb): ?float
    {
        if (! $this->isNum($lajuPyb) || ! $this->isNum($lajuPdrb) || (float) $lajuPdrb == 0.0) {
            return null;
        }

        return (float) $lajuPyb / (float) $lajuPdrb;
    }

    /** KK Lapangan Usaha = pybBase * (1 + (E * g) / 100)^(tahun - tahunDasar). */
    public function kkLapanganUsaha(mixed $pybBase, mixed $E, mixed $g, int|float $tahun, int|float $tahunDasar): ?float
    {
        if (! $this->isNum($pybBase) || ! $this->isNum($E) || ! $this->isNum($g)) {
            return null;
        }

        return (float) $pybBase * pow(1.0 + ((float) $E * (float) $g) / 100.0, (float) $tahun - (float) $tahunDasar);
    }

    /** R07: Produktivitas = (PDRB Miliar / KK Orang) * 1000. */
    public function produktivitas(mixed $pdrbMiliar, mixed $kkOrang): ?float
    {
        if (! $this->isNum($pdrbMiliar) || ! $this->isNum($kkOrang) || (float) $kkOrang == 0.0) {
            return null;
        }

        return (float) $pdrbMiliar / (float) $kkOrang * 1000.0;
    }

    /** PT = AK - KK (boleh negatif sesuai spesifikasi). */
    public function penganggurTerbuka(mixed $ak, mixed $kk): ?float
    {
        if (! $this->isNum($ak) || ! $this->isNum($kk)) {
            return null;
        }

        return (float) $ak - (float) $kk;
    }

    public function tpt(mixed $pt, mixed $ak): ?float
    {
        if (! $this->isNum($pt) || ! $this->isNum($ak) || (float) $ak == 0.0) {
            return null;
        }

        return (float) $pt / (float) $ak * 100.0;
    }

    public function tkk(mixed $kk, mixed $ak): ?float
    {
        if (! $this->isNum($kk) || ! $this->isNum($ak) || (float) $ak == 0.0) {
            return null;
        }

        return (float) $kk / (float) $ak * 100.0;
    }

    /** R03: Selisih terhadap target = hasil - target. */
    public function selisih(mixed $h, mixed $t): ?float
    {
        if (! $this->isNum($h) || ! $this->isNum($t)) {
            return null;
        }

        return (float) $h - (float) $t;
    }

    /** R06: Struktur persen = v / tot * 100. */
    public function strukturPersen(mixed $v, mixed $tot): ?float
    {
        if (! $this->isNum($v) || ! $this->isNum($tot) || (float) $tot == 0.0) {
            return null;
        }

        return (float) $v / (float) $tot * 100.0;
    }

    /** R09: Penjumlahan kolom. */
    public function jumlah(array $vals): float
    {
        $acc = 0.0;
        foreach ($vals as $v) {
            if ($this->isNum($v)) {
                $acc += (float) $v;
            }
        }

        return $acc;
    }

    public function lajuTahunan(mixed $now, mixed $prev): ?float
    {
        if (! $this->isNum($now) || ! $this->isNum($prev) || (float) $prev == 0.0) {
            return null;
        }

        return ((float) $now - (float) $prev) / (float) $prev * 100.0;
    }

    /** R17: Tren linier kuadrat terkecil (TREND() Excel). */
    public function trenLinier(array $xs, array $ys, mixed $xBaru): ?float
    {
        $titik = [];
        foreach ($xs as $i => $x) {
            $y = $ys[$i] ?? null;
            if ($this->isNum($x) && $this->isNum($y)) {
                $titik[] = [(float) $x, (float) $y];
            }
        }
        if (count($titik) < 2 || ! $this->isNum($xBaru)) {
            return null;
        }
        $n = count($titik);
        $mx = array_sum(array_column($titik, 0)) / $n;
        $my = array_sum(array_column($titik, 1)) / $n;
        $sxx = 0.0;
        $sxy = 0.0;
        foreach ($titik as [$x, $y]) {
            $sxx += ($x - $mx) * ($x - $mx);
            $sxy += ($x - $mx) * ($y - $my);
        }
        if ($sxx == 0.0) {
            return null;
        }

        return $my + ($sxy / $sxx) * ((float) $xBaru - $mx);
    }

    /** R17: Laju PDRB dari rentang tren historis. */
    public function lajuTren(array $tahun, array $vals, int|float $dari, int|float $sampai, array $py, mixed $nilaiDasar): ?array
    {
        $xs = [];
        $ys = [];
        foreach ($tahun as $i => $y) {
            $v = $vals[$i] ?? null;
            if ($y >= $dari && $y <= $sampai && $this->isNum($v)) {
                $xs[] = $y;
                $ys[] = $v;
            }
        }
        if (count($xs) < 2) {
            return null;
        }
        $tren = array_map(fn ($y) => $this->trenLinier($xs, $ys, $y), $py);
        $laju = [];
        foreach ($tren as $c => $v) {
            $laju[] = $this->lajuTahunan($v, $c === 0 ? $nilaiDasar : $tren[$c - 1]);
        }

        return ['tren' => $tren, 'laju' => $laju];
    }

    /** Invers R01: Laju yang dibutuhkan untuk mencapai target pada tahun t. */
    public function lajuYangDibutuhkan(mixed $vBase, mixed $vTarget, int|float $tahun, int|float $tahunDasar): ?float
    {
        $t = (float) $tahun - (float) $tahunDasar;
        if (! $this->isNum($vBase) || ! $this->isNum($vTarget) || $t <= 0) {
            return null;
        }
        if ($vBase <= 0 || $vTarget <= 0) {
            return null;
        }

        return (pow((float) $vTarget / (float) $vBase, 1.0 / $t) - 1.0) * 100.0;
    }

    /* ── Helper Tabel ─────────────────────────────────────────────── */

    public function isSkip(?string $lab): bool
    {
        return in_array(strtolower(trim((string) $lab)), self::SKIP_LABELS, true);
    }

    public function norm(?string $s): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', ' ', strtolower((string) $s)));
    }

    public function normLoose(?string $s): string
    {
        $t = preg_replace('/^[\d\/]{1,6}\s*[.)]\s*/', '', trim((string) $s));
        $t = $this->norm($t);
        $k = $t === '' ? [] : explode(' ', $t);
        while (! empty($k) && in_array($k[0], ['kabupaten', 'kota', 'kab'], true)) {
            array_shift($k);
        }

        return implode(' ', $k);
    }

    public function irisHistoris(?array $src, int $hA, int $hZ): ?array
    {
        if (! $src || empty($src['years'])) {
            return null;
        }
        $idx = [];
        $years = [];
        foreach ($src['years'] as $i => $y) {
            if ($y >= $hA && $y <= $hZ) {
                $idx[] = $i;
                $years[] = $y;
            }
        }
        if (empty($years)) {
            return null;
        }
        $rows = [];
        foreach (($src['rows'] ?? []) as $r) {
            if ($this->isSkip($r['label'] ?? '')) {
                continue;
            }
            $rows[] = [
                'label' => $r['label'],
                'vals' => array_map(fn ($i) => $r['vals'][$i] ?? null, $idx),
            ];
        }

        return [
            'years' => $years,
            'title' => $src['title'] ?? null,
            'rowLabel' => $src['rowLabel'] ?? '',
            'rows' => $rows,
        ];
    }

    public function tambahJumlah(array $tbl, string $label = 'Jumlah'): array
    {
        $inti = array_values(array_filter(
            $tbl['rows'] ?? [],
            fn ($r) => ! $this->isSkip($r['label'] ?? '')
        ));
        $years = $tbl['years'] ?? [];
        $jmlVals = [];
        foreach ($years as $c => $_) {
            $jmlVals[] = $this->jumlah(array_map(fn ($r) => $r['vals'][$c] ?? null, $inti));
        }
        $inti[] = [
            'label' => $label,
            'isJumlah' => true,
            'vals' => $jmlVals,
        ];
        $tbl['rows'] = $inti;

        return $tbl;
    }

    public function cari(?array $tbl, ?string $label): ?array
    {
        if (! $tbl || empty($tbl['rows'])) {
            return null;
        }
        $targetNorm = $this->norm($label);
        foreach ($tbl['rows'] as $r) {
            if ($this->norm($r['label'] ?? '') === $targetNorm) {
                return $r;
            }
        }
        $targetLoose = $this->normLoose($label);
        foreach ($tbl['rows'] as $r) {
            if ($this->normLoose($r['label'] ?? '') === $targetLoose) {
                return $r;
            }
        }

        return null;
    }

    public function barisJumlah(?array $tbl): ?array
    {
        if (! $tbl || empty($tbl['rows'])) {
            return null;
        }
        foreach ($tbl['rows'] as $r) {
            if (! empty($r['isJumlah'])) {
                return $r;
            }
        }

        return null;
    }

    public function jumlahVals(?array $tbl, int $n): array
    {
        $r = $this->barisJumlah($tbl);

        return $r ? $r['vals'] : array_fill(0, max(0, $n), 0.0);
    }

    public function proyeksiTabel(?array $srcHist, array $lajuPeta, int $tahunDasar, array $py, bool $batas100 = false): ?array
    {
        if (! $srcHist) {
            return null;
        }
        $iBase = array_search($tahunDasar, $srcHist['years'] ?? [], true);
        if ($iBase === false) {
            return null;
        }
        $rows = [];
        foreach (($srcHist['rows'] ?? []) as $r) {
            if ($this->isSkip($r['label'] ?? '')) {
                continue;
            }
            $base = $r['vals'][$iBase] ?? null;
            $laju = $lajuPeta[$r['label']] ?? [];
            $vals = [];
            foreach ($py as $i => $y) {
                $v = $this->proyeksiGeometrik($base, $laju[$i] ?? null, $y, $tahunDasar);
                if ($v === null) {
                    $vals[] = null;
                    continue;
                }
                if ($v < 0) {
                    $v = 0.0;
                }
                if ($batas100 && $v > 100) {
                    $v = 100.0;
                }
                $vals[] = $v;
            }
            $rows[] = ['label' => $r['label'], 'vals' => $vals];
        }

        return [
            'years' => array_values($py),
            'rowLabel' => $srcHist['rowLabel'] ?? '',
            'rows' => $rows,
        ];
    }

    public function lajuBawaan(?array $srcHist, int $hA, int $hZ, int $nKolom): array
    {
        $out = [];
        if (! $srcHist) {
            return $out;
        }
        $nk = max(0, $nKolom);
        $years = $srcHist['years'] ?? [];
        $ia = array_search($hA, $years, true);
        $iz = array_search($hZ, $years, true);
        $n = $hZ - $hA;
        foreach (($srcHist['rows'] ?? []) as $r) {
            if ($this->isSkip($r['label'] ?? '')) {
                continue;
            }
            $r0 = ($ia !== false && $iz !== false)
                ? $this->lajuCAGR($r['vals'][$ia] ?? null, $r['vals'][$iz] ?? null, $n)
                : null;
            $out[$r['label']] = array_fill(0, $nk, $this->isNum($r0) ? $r0 : 0.0);
        }

        return $out;
    }
}
