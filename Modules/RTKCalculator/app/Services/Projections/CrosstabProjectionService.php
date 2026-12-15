<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 8: Crosstab Tambahan Kesempatan Kerja — R18 (4.F.1 Status x Lapangan Usaha & 4.E.1 Status x Pendidikan).
 * Terjemahan 1:1 dari crosstab() dan penyetabilCrosstab() di engine.js.
 */
class CrosstabProjectionService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function crosstab(array $baris, array $kolom, array $opsi = []): ?array
    {
        if (empty($baris) || count($kolom) < 2) {
            return null;
        }
        foreach ($baris as $v) {
            if (! $this->math->isNum($v)) {
                return null;
            }
        }
        foreach ($kolom as $v) {
            if (! $this->math->isNum($v)) {
                return null;
            }
        }

        $iP = $opsi['bebasPertanian'] ?? null;
        $iN = $opsi['bebasNonPertanian'] ?? null;
        $stab = isset($opsi['penyetabil']) && $this->math->isNum($opsi['penyetabil'])
            ? (float) $opsi['penyetabil']
            : 0.0;

        $U = [];
        foreach ($baris as $i => $t) {
            if ($iP !== null && $i === $iP) {
                $U[] = 0.0;
            } elseif ($iN !== null && $i === $iN) {
                $U[] = (float) $t + $stab;
            } else {
                $U[] = (float) $t;
            }
        }

        $sU = array_sum($U);
        if ($sU == 0.0) {
            return null;
        }

        $proporsi = array_map(fn ($u) => $u / $sU, $U);
        $sel = [];
        foreach ($baris as $i => $t) {
            $r = [];
            foreach ($kolom as $j => $k) {
                $r[] = ($j === 0 || ($iP !== null && $i === $iP)) ? null : ($proporsi[$i] * (float) $k);
            }
            if ($iN === null || $i !== $iN) {
                $sumRest = 0.0;
                foreach ($r as $v) {
                    $sumRest += (float) ($v ?? 0.0);
                }
                $r[0] = (float) $t - $sumRest;
            }
            $sel[] = $r;
        }

        $jumlahBaris = array_map(function ($r) {
            $s = 0.0;
            foreach ($r as $v) {
                $s += (float) ($v ?? 0.0);
            }

            return $s;
        }, $sel);

        $jumlahKolom = [];
        $cek = [];
        foreach ($kolom as $j => $k) {
            $s = 0.0;
            foreach ($sel as $r) {
                $s += (float) ($r[$j] ?? 0.0);
            }
            $jumlahKolom[] = $s;
            $cek[] = $s - (float) $k;
        }

        return [
            'sel' => $sel,
            'proporsi' => $proporsi,
            'jumlahBaris' => $jumlahBaris,
            'jumlahKolom' => $jumlahKolom,
            'cek' => $cek,
        ];
    }

    public function penyetabilCrosstab(array $baris, array $kolom, array $opsi = []): float
    {
        $iP = $opsi['bebasPertanian'] ?? null;
        $iN = $opsi['bebasNonPertanian'] ?? null;
        if (! $this->math->isNum($iN) || ! isset($baris[$iN]) || ! $this->math->isNum($baris[$iN])) {
            return 0.0;
        }

        $lain = 0.0;
        foreach ($baris as $i => $t) {
            if ($i === $iP || $i === $iN || ! $this->math->isNum($t)) {
                continue;
            }
            $lain += (float) $t;
        }

        $kolomLain = 0.0;
        foreach ($kolom as $j => $k) {
            if ($j === 0 || ! $this->math->isNum($k)) {
                continue;
            }
            $kolomLain += (float) $k;
        }

        $tN = (float) $baris[$iN];
        if (($kolomLain - $tN) == 0.0) {
            return 0.0;
        }

        return $tN * $lain / ($kolomLain - $tN) - $tN;
    }
}
