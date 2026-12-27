<?php

namespace Modules\MasterData\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\MasterData\Models\Institution;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Modules\MasterData\Services\DaerahInstitutionGeneratorService;
use Throwable;

class InstansiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $level = (string) $request->get('level', '');
        $search = trim((string) $request->get('search', ''));

        $institutions = Institution::where('type', 'daerah')
            ->with(['province', 'regency'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($level === 'province', fn ($q) => $q->whereNull('regency_code'))
            ->when($level === 'regency', fn ($q) => $q->whereNotNull('regency_code'))
            ->orderBy('province_code')
            ->orderBy('regency_code')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $provincesCount = Province::count();
        $regenciesCount = Regency::count();

        return view('masterdata::super-admin.instansi.index', compact(
            'institutions',
            'provincesCount',
            'regenciesCount',
            'level'
        ));
    }

    /**
     * Generate instansi daerah otomatis dari tabel lokal provinces & regencies.
     */
    public function generate(Request $request, DaerahInstitutionGeneratorService $generator): RedirectResponse
    {
        $validated = $request->validate([
            'prefix' => 'required|string|max:120',
            'scope'  => 'required|in:all,province,regency',
        ]);

        try {
            $result = $generator->generate($validated['prefix'], $validated['scope']);
            $totalCreated = $result['created_provinces'] + $result['created_regencies'];

            if ($totalCreated === 0) {
                ToastMagic::info(sprintf(
                    'Tidak ada instansi baru ditambahkan (%d wilayah sudah memiliki instansi terdaftar).',
                    $result['skipped']
                ));
            } else {
                ToastMagic::success(sprintf(
                    'Berhasil generate %d instansi daerah (%d provinsi, %d kab/kota). %d wilayah yang sudah ada tidak ditimpa.',
                    $totalCreated,
                    $result['created_provinces'],
                    $result['created_regencies'],
                    $result['skipped']
                ));
            }
        } catch (Throwable $e) {
            ToastMagic::error($e->getMessage());
        }

        return redirect()->route('super-admin.instansi.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();
        $data['type'] = 'daerah';
        $data['is_active'] = $request->has('is_active');

        Institution::create($data);

        ToastMagic::success("Instansi Daerah berhasil ditambahkan!");
        return redirect()->route('super-admin.instansi.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Institution $instansi)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Institution $instansi)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $data = $request->only(['name']);
        $data['type'] = 'daerah';
        $data['is_active'] = $request->has('is_active');

        $instansi->update($data);

        ToastMagic::success("Instansi Daerah berhasil diperbarui!");
        return redirect()->route('super-admin.instansi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Institution $instansi)
    {
        $instansi->delete();

        ToastMagic::success("Instansi Daerah berhasil dihapus!");
        return redirect()->route('super-admin.instansi.index');
    }

    /**
     * Toggle the status of the specified resource.
     */
    public function toggleStatus(Institution $instansi)
    {
        $instansi->update([
            'is_active' => !$instansi->is_active,
        ]);

        $statusText = $instansi->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ToastMagic::success("Instansi Daerah berhasil {$statusText}!");
        return redirect()->back();
    }
}
