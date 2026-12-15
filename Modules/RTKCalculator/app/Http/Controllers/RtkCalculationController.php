<?php

namespace Modules\RTKCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\RTKCalculator\Services\RtkCalculationOrchestrator;

class RtkCalculationController extends Controller
{
    public function __construct(private readonly RtkCalculationOrchestrator $orchestrator) {}

    public function calculate(Request $request): JsonResponse
    {
        $request->validate([
            'raw' => ['required', 'array'],
            'params' => ['required', 'array'],
            'params.thDasar' => ['required', 'integer'],
            'params.hA' => ['required', 'integer'],
            'params.hZ' => ['required', 'integer'],
            'params.pA' => ['required', 'integer'],
            'params.pZ' => ['required', 'integer'],
            'target' => ['nullable', 'array'],
        ]);

        $computed = $this->orchestrator->calculate(
            $request->input('raw'),
            $request->input('params'),
            $request->input('target')
        );

        return response()->json([
            'success' => true,
            'computed' => $computed,
            'konsistensi' => $computed['_KONSISTENSI'] ?? [],
        ]);
    }

    public function trend(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pdrb_nilai' => ['required', 'array'],
            'dari' => ['required', 'integer'],
            'sampai' => ['required', 'integer'],
            'py' => ['required', 'array', 'min:1'],
            'th_dasar' => ['required', 'integer'],
        ]);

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

    public function crosstab(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'baris' => ['required', 'array', 'min:1'],
            'kolom' => ['required', 'array', 'min:2'],
            'opsi' => ['nullable', 'array'],
            'auto_penyetabil' => ['nullable', 'boolean'],
        ]);

        $opsi = $validated['opsi'] ?? [];
        if (! empty($validated['auto_penyetabil'])) {
            $opsi['penyetabil'] = $this->orchestrator->crosstab()->penyetabilCrosstab(
                $validated['baris'],
                $validated['kolom'],
                $opsi
            );
        }

        $result = $this->orchestrator->crosstab()->crosstab(
            $validated['baris'],
            $validated['kolom'],
            $opsi
        );

        return response()->json([
            'success' => $result !== null,
            'penyetabil' => $opsi['penyetabil'] ?? 0.0,
            'result' => $result,
        ]);
    }
}
