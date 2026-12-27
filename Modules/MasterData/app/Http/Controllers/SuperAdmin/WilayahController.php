<?php

namespace Modules\MasterData\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Modules\MasterData\Services\BpsWilayahSyncService;
use Throwable;

class WilayahController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'provinces');
        if (!in_array($tab, ['provinces', 'regencies'], true)) {
            $tab = 'provinces';
        }

        $search = trim((string) $request->get('search', ''));
        $provinceFilter = trim((string) $request->get('province_code', ''));

        $totalProvinces = Province::count();
        $totalRegencies = Regency::count();
        $lastSyncedAt = Province::max('synced_at') ?? Regency::max('synced_at');
        $hasApiKey = trim((string) config('services.bps.api_key')) !== '';

        $allProvinces = Province::orderBy('code')->get(['code', 'name']);

        if ($tab === 'regencies') {
            $regencies = Regency::with('province')
                ->when($provinceFilter !== '', fn ($q) => $q->where('province_code', $provinceFilter))
                ->search($search)
                ->orderBy('code')
                ->paginate(20)
                ->withQueryString();
            $provinces = null;
        } else {
            $provinces = Province::withCount('regencies')
                ->search($search)
                ->orderBy('code')
                ->paginate(20)
                ->withQueryString();
            $regencies = null;
        }

        return view('masterdata::super-admin.wilayah.index', compact(
            'tab',
            'search',
            'provinceFilter',
            'totalProvinces',
            'totalRegencies',
            'lastSyncedAt',
            'hasApiKey',
            'allProvinces',
            'provinces',
            'regencies'
        ));
    }

    public function sync(BpsWilayahSyncService $syncService): RedirectResponse
    {
        try {
            $result = $syncService->sync();

            ToastMagic::success(sprintf(
                'Sinkronisasi BPS berhasil: %d provinsi dan %d kabupaten/kota diperbarui.',
                $result['provinces_count'],
                $result['regencies_count']
            ));
        } catch (Throwable $e) {
            ToastMagic::error($e->getMessage());
        }

        return redirect()->back();
    }
}
