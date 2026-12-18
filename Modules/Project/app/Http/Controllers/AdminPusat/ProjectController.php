<?php

namespace Modules\Project\Http\Controllers\AdminPusat;

use App\Http\Controllers\Controller;
use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\MasterData\Models\Province;
use Modules\Project\Enums\ProjectType;
use Modules\Project\Exports\ProjectExport;
use Modules\Project\Models\Project;
use Modules\Project\Services\ProjectService;

class ProjectController extends Controller
{
    protected string $routePrefix = 'admin-pusat.project.';

    public function export(Request $request)
    {
        $filename = 'Daftar Proyek' . '-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(
            new ProjectExport(
                search: $request->string('search')->toString() ?: null,
                status: $request->string('status')->toString() ?: null,
                type: $request->string('type')->toString() ?: 'pusat',
            ),
            $filename
        );
    }

    public function index(Request $request, ProjectService $projectService)
    {
        $query = Project::with(['leader.profile', 'creator.scopeArea.province', 'creator.scopeArea.regency'])->latest();

        $projectScope = $request->get('type', $request->status === 'Draft' ? 'daerah' : 'pusat');
        $provinceSummaries = collect();
        $selectedProvince = null;
        $selectedProvinceCode = null;
        $selectedLevel = $request->get('level');
        $totalRegionalProjects = 0;

        if ($projectScope === 'daerah') {
            $query->whereIn('type', [ProjectType::PROVINSI->value, ProjectType::KAB_KOTA->value]);
            $selectedProvinceCode = $request->filled('province') ? (string) $request->get('province') : null;

            if ($selectedProvinceCode !== null) {
                if ($selectedProvinceCode === 'unassigned') {
                    $query->whereDoesntHave('creator.scopeArea.province');
                    $selectedProvince = (object) ['code' => 'unassigned', 'name' => 'Wilayah Belum Tercatat'];
                } else {
                    $query->whereHas('creator.scopeArea', function ($q) use ($selectedProvinceCode) {
                        $q->where('province_code', $selectedProvinceCode);
                    });
                    $selectedProvince = Province::where('code', $selectedProvinceCode)->first()
                        ?? (object) ['code' => $selectedProvinceCode, 'name' => 'Provinsi #' . $selectedProvinceCode];
                }

                if ($selectedLevel === 'provinsi') {
                    $query->where('type', ProjectType::PROVINSI->value);
                } elseif ($selectedLevel === 'kab_kota') {
                    $query->where('type', ProjectType::KAB_KOTA->value);
                }
            } else {
                $provinceSummaries = $projectService->getRegionalProvinceSummaries();
                $totalRegionalProjects = (int) $provinceSummaries->sum('total');
            }
        } else {
            $projectScope = 'pusat';
            $query->where('type', ProjectType::NASIONAL->value);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $projects = $query->paginate($request->get('per_page', 10))->withQueryString();
        $routePrefix = $this->routePrefix;

        return view('project::index', compact(
            'projects',
            'routePrefix',
            'projectScope',
            'provinceSummaries',
            'selectedProvince',
            'selectedProvinceCode',
            'selectedLevel',
            'totalRegionalProjects'
        ));
    }

    public function create()
    {
        // 1. Ambil daftar Master Kursus dari LMS (prasyarat berbasis course_id, lintas semua event/gelombang)
        $courses = \Modules\LMS\Models\Course::select('id', 'name')->orderBy('name')->get();

        // 2. Ambil user pusat (non-Swasta) beserta profil (instansi & unit kerja) dan daftar UUID kursus yang sudah 100% selesai (lintas event)
        $rawUsers = User::role('user')
            ->nonSwasta()
            ->with('profile')
            ->where(function ($query) {
                $query->doesntHave('scopeArea')
                    ->orWhereHas('scopeArea', function ($q) {
                        $q->whereNull('province_code')->whereNull('regency_code');
                    });
            })
            ->orderBy('name')
            ->get();

        $completedMap = ProjectService::getCompletedCourseIdsByUser($rawUsers->pluck('id')->all());

        $users = $rawUsers->map(fn (User $user) => [
            'id'                => (string) $user->id,
            'name'              => $user->name,
            'email'             => $user->email,
            'instansi'          => $user->profile?->instansi,
            'unit_kerja'        => $user->profile?->unit_kerja,
            'completed_courses' => $completedMap[(string) $user->id] ?? [],
        ])->values();

        $routePrefix = $this->routePrefix;

        return view('project::create', compact('courses', 'users', 'routePrefix'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proyekName'                => 'required|string|max:255',
            'startDate'                 => 'required|date',
            'endDate'                   => 'required|date',
            'duration'                  => 'nullable|integer',
            'prerequisite_course_ids'   => 'nullable|array',
            'prerequisite_course_ids.*' => ['string', 'exists:courses,id'],
            'sk_document'               => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $prerequisiteCourseIds = array_values(array_unique(array_filter(
            (array) $request->input('prerequisite_course_ids', [])
        )));

        $usersQuery = User::role('user')
            ->nonSwasta()
            ->where(function ($query) {
                $query->doesntHave('scopeArea')
                    ->orWhereHas('scopeArea', function ($q) {
                        $q->whereNull('province_code')->whereNull('regency_code');
                    });
            });

        ProjectService::applyCoursePrerequisites($usersQuery, $prerequisiteCourseIds);

        $allowedUserIds = $usersQuery->pluck('id')->toArray();

        $request->validate([
            'teamLeader' => [
                'required',
                'exists:users,id',
                \Illuminate\Validation\Rule::in($allowedUserIds),
            ],
            'teamMembers'   => 'nullable|array',
            'teamMembers.*' => [
                'exists:users,id',
                'different:teamLeader',
                \Illuminate\Validation\Rule::in($allowedUserIds),
            ],
        ]);

        $skPath = null;
        if ($request->hasFile('sk_document')) {
            $skPath = $request->file('sk_document')->store('projects/sk', 'public');
        }

        Project::create([
            'name' => $request->proyekName,
            'start_date' => $request->startDate,
            'end_date' => $request->endDate,
            'duration' => $request->duration,
            'created_by' => Auth::id(),
            'team_leader' => $request->teamLeader,
            'team_members' => $request->teamMembers,
            'prerequisite_course_id' => $prerequisiteCourseIds[0] ?? null,
            'prerequisite_course_ids' => $prerequisiteCourseIds ?: null,
            'is_prerequisite_active' => !empty($prerequisiteCourseIds),
            'sk_document' => $skPath,
            'type' => ProjectType::NASIONAL->value,
            'status' => 'On Progress', // Langsung Aktif / ACC
        ]);

        ToastMagic::success('Proyek berhasil dibuat dan langsung diaktifkan!');
        return redirect()->route($this->routePrefix . 'index');
    }

    public function show($id)
    {
        $project = Project::with(['leader.profile', 'members.profile'])->findOrFail($id);
        $routePrefix = $this->routePrefix;
        return view('project::show', compact('project', 'routePrefix'));
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);

        // KUNCI ROLE: Jika proyek ini milik Provinsi atau Kab/Kota, 
        // langsung "lempar" Admin Pusat ke halaman khusus Prasyarat!
        if (in_array($project->type, [ProjectType::PROVINSI->value, ProjectType::KAB_KOTA->value])) {
            return redirect()->route($this->routePrefix . 'prerequisite', $project->id);
        }

        // Jika ini Proyek Nasional (milik Pusat sendiri), buka form edit normal
        $usersQuery = User::role('user')->nonSwasta()->with('profile')->where(function ($query) {
            $query->doesntHave('scopeArea')
                ->orWhereHas('scopeArea', function ($q) {
                    $q->whereNull('province_code')->whereNull('regency_code');
                });
        });

        if ($project->is_prerequisite_active) {
            ProjectService::applyCoursePrerequisites($usersQuery, $project->prerequisiteCourseIds());
        }

        $users = $usersQuery->orderBy('name')->get();

        $routePrefix = $this->routePrefix;
        return view('project::edit', compact('project', 'users', 'routePrefix'));
    }



    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        ToastMagic::success('Proyek berhasil dihapus!');
        return redirect()->route($this->routePrefix . 'index');
    }

    /**
     * Menampilkan halaman persetujuan dan pengaturan prasyarat (Khusus Pusat)
     */
    public function prerequisite($id)
    {
        $project = Project::findOrFail($id);

        // Ambil semua daftar kursus dari LMS untuk dijadikan pilihan prasyarat
        $courses = \Modules\LMS\Models\Course::select('id', 'name')->orderBy('name')->get();

        $routePrefix = $this->routePrefix;

        return view('project::admin-pusat.prerequisite', compact('project', 'courses', 'routePrefix'));
    }

    /**
     * Menyimpan pengaturan prasyarat dan mengubah status proyek
     */
    public function updatePrerequisite(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'prerequisite_course_ids'   => 'nullable|array|required_if:is_prerequisite_active,1',
            'prerequisite_course_ids.*' => 'exists:courses,id',
            'status'                    => 'required|in:Draft,Menunggu Tim,On Progress,Completed,Kedaluwarsa',
        ]);

        $prerequisiteCourseIds = $request->input('prerequisite_course_ids', []);
        $previousStatus = $project->status;
        $newStatus = $request->status;

        $updateData = [
            'prerequisite_course_id'  => $prerequisiteCourseIds[0] ?? null,
            'prerequisite_course_ids' => $prerequisiteCourseIds ?: null,
            'is_prerequisite_active'  => $request->has('is_prerequisite_active'),
            'status'                  => $newStatus,
        ];

        // Jika berubah dari Draft -> Menunggu Tim ATAU dari Kedaluwarsa -> Menunggu Tim (Buka Kembali)
        if (($previousStatus === 'Draft' && $newStatus === 'Menunggu Tim') ||
            ($previousStatus === 'Kedaluwarsa' && $newStatus === 'Menunggu Tim')
        ) {
            $updateData['approved_at'] = now(); // Reset/Set timestamp persetujuan
        }

        $project->update($updateData);

        if ($previousStatus !== $project->status) {
            event(new \Modules\Project\Events\ProjectApprovalDecided(
                projectId: $project->id,
                projectName: $project->name,
                projectType: $project->type,
                creatorId: $project->created_by,
                previousStatus: $previousStatus,
                newStatus: (string) $project->status,
                actorId: auth()->id(),
            ));
        }

        ToastMagic::success('Status dan prasyarat proyek berhasil diperbarui!');
        return redirect()->route($this->routePrefix . 'index', ['type' => 'daerah']);
    }

    /**
     * Digunakan oleh Admin Daerah/Sistem untuk mengisi detail tim.
     */
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        // Proteksi Real-time: Jika masa 14 hari sudah terlampaui saat menekan simpan
        if ($project->status === 'Menunggu Tim' && $project->approved_at) {
            if (now()->diffInDays($project->approved_at) >= 14) {
                $project->update(['status' => 'Kedaluwarsa']);

                ToastMagic::error('Masa tenggang penentuan tim (14 hari) telah berakhir. Status proyek berubah menjadi Kedaluwarsa.');
                return redirect()->back();
            }
        }

        $usersQuery = User::role('user')
            ->nonSwasta()
            ->where(function ($query) {
                $query->doesntHave('scopeArea')
                    ->orWhereHas('scopeArea', function ($q) {
                        $q->whereNull('province_code')->whereNull('regency_code');
                    });
            });

        if ($project->is_prerequisite_active) {
            ProjectService::applyCoursePrerequisites($usersQuery, $project->prerequisiteCourseIds());
        }

        $allowedUserIds = $usersQuery->pluck('id')->toArray();

        $request->validate([
            'proyekName'    => 'required|string|max:255',
            'startDate'     => 'required|date',
            'endDate'       => 'required|date',
            'duration'      => 'nullable|integer',
            'teamLeader'    => [
                'required',
                'exists:users,id',
                \Illuminate\Validation\Rule::in($allowedUserIds),
            ],
            'teamMembers'   => 'nullable|array',
            'teamMembers.*' => [
                'exists:users,id',
                'different:teamLeader',
                \Illuminate\Validation\Rule::in($allowedUserIds),
            ],
        ]);

        $updateData = [
            'name'        => $request->proyekName,
            'start_date'  => $request->startDate,
            'end_date'    => $request->endDate,
            'duration'    => $request->duration,
            'team_leader' => $request->teamLeader,
            'team_members' => $request->teamMembers,
        ];

        // Transisi otomatis: Menunggu Tim -> On Progress (saat Ketua Tim terisi)
        if ($project->status === 'Menunggu Tim' && !empty($request->teamLeader)) {
            $updateData['status'] = 'On Progress';
        }

        $project->update($updateData);

        ToastMagic::success('Proyek berhasil diperbarui!');
        return redirect()->route($this->routePrefix . 'index');
    }
}
