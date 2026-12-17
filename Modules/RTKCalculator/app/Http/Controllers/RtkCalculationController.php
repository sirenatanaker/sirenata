<?php

namespace Modules\RTKCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\RTKCalculator\Http\Requests\CalculateCrosstabRequest;
use Modules\RTKCalculator\Http\Requests\CalculateRtkRequest;
use Modules\RTKCalculator\Http\Requests\CalculateTrendRequest;
use Modules\RTKCalculator\Services\RtkCalculationOrchestrator;

class RtkCalculationController extends Controller
{
    public function __construct(private readonly RtkCalculationOrchestrator $orchestrator) {}

    public function calculate(CalculateRtkRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $computed = $this->orchestrator->calculate(
            $validated['raw'],
            $validated['params'],
            $validated['target'] ?? null
        );

        return response()->json([
            'success' => true,
            'computed' => $computed,
            'konsistensi' => $computed['_KONSISTENSI'] ?? [],
        ]);
    }

    public function trend(CalculateTrendRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $trends = $this->orchestrator->pdrb()->calculateTrendRates(
            $validated['pdrb_nilai'],
            (int) $validated['dari'],
            (int) $validated['sampai'],
            $validated['py'],
            (int) $validated['th_dasar']
        );

        return response()->json([
            'success' => true,
            'trends' => $trends,
        ]);
    }

    public function crosstab(CalculateCrosstabRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $opsi = $validated['opsi'] ?? [];

        if (! empty($validated['auto_penyetabil'])) {
            $opsi['penyetabil'] = $this->orchestrator->crosstab()->penyetabilCrosstab(
                $validated['baris'],
                $validated['kolom'],
                $opsi
            );
        }

        $result = $this->orchestrator->crosstab()->calculate(
            $validated['baris'],
            $validated['kolom'],
            $opsi
        );

        return response()->json([
            'success' => true,
            'crosstab' => $result,
            'opsi' => $opsi,
        ]);
    }
}
