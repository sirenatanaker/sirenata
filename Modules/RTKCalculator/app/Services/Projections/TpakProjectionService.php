<?php

namespace Modules\RTKCalculator\Services\Projections;

use Modules\RTKCalculator\Services\RtkFormulaPrimitives;

/**
 * Proyeksi 2: Tingkat Partisipasi Angkatan Kerja (TPAK) — Bab III (3.B.1 s/d 3.B.4).
 * Tahap 1: TPAK sementara via R01 (dibatasi <= 100%).
 * Tahap 2: TPAK akhir dihitung balik dari AK / PUK * 100 (invers R15).
 */
class TpakProjectionService
{
    public function __construct(private readonly RtkFormulaPrimitives $math) {}

    public function calculatePreliminary(array $C, array $P, array $py): array
    {
        $td = (int) $P['thDasar'];
        $lajuAll = $P['laju'] ?? [];
        $tpakSementara = [];

        foreach (RtkFormulaPrimitives::TPAK_KAR as [$kode, $src]) {
            $tpakSementara[$kode] = $this->math->proyeksiTabel($C[$src] ?? null, $lajuAll[$kode] ?? [], $td, $py, true);
        }

        return $tpakSementara;
    }

    public function calculateFinal(array &$C, array $tpakSementara, array $py, array $akTotJml, array $pukTot): void
    {
        foreach (RtkFormulaPrimitives::TPAK_KAR as $idx => [$kode]) {
            $puk = $C[RtkFormulaPrimitives::PUK_KAR[$idx][0]] ?? null;
            $ak = $C[RtkFormulaPrimitives::AK_KAR[$idx]] ?? null;
            $sem = $tpakSementara[$kode] ?? null;

            $rows = [];
            $akRows = $ak ? array_filter($ak['rows'] ?? [], fn ($r) => empty($r['isJumlah'])) : [];
            foreach ($akRows as $ra) {
                $rp = $this->math->cari($puk, $ra['label']);
                $rs = $this->math->cari($sem, $ra['label']);
                $vals = [];
                foreach ($ra['vals'] as $c => $v) {
                    $vals[] = $this->math->tpakBalik($v, $rp ? ($rp['vals'][$c] ?? null) : null);
                }
                $rows[] = [
                    'label' => $ra['label'],
                    'mandiri' => $rs ? $rs['vals'] : null,
                    'vals' => $vals,
                ];
            }

            $aggVals = [];
            foreach ($py as $c => $_) {
                $aggVals[] = $this->math->tpakBalik($akTotJml[$c] ?? null, $pukTot[$c] ?? null);
            }
            $rows[] = [
                'label' => 'TPAK',
                'isJumlah' => true,
                'vals' => $aggVals,
            ];

            $C[$kode] = [
                'years' => array_values($py),
                'rowLabel' => $puk['rowLabel'] ?? '',
                'rows' => $rows,
                'status' => 'proj',
                'persen' => true,
            ];
        }
    }
}
