<?php

namespace App\Livewire\Dashboard\SuperAdmin;

use Devrabiul\ToastMagic\Facades\ToastMagic;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\MasterData\Models\Institution;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Modules\Roles\Models\Role;
use Modules\SSO\Models\SsoClient;
use Modules\SSO\Services\SsoClientService;
use Modules\User\Enums\InstitutionType;
use Modules\User\Services\UserService;

class UserManagementCreate extends Component
{
    use WithFileUploads;

    public const CUSTOM_INSTITUTION = '__custom';
    public const PUSAT_INSTITUTION = 'Kementerian Ketenagakerjaan';
    public const DEFAULT_ADMIN_PASSWORD = 'password';

    public $name;
    public $email;
    public $phone;
    public $province;
    public $regency;
    public $instansiOption;
    public $instansiCustom;
    public $unitKerja;
    public $suratTugas = null;

    /** Tingkatan admin: 'pusat' | 'provinsi' | 'kabkota' */
    public ?string $scopeLevelSelected = null;

    /** Single-select role SIRENATA (UUID role) */
    public ?string $selectedSirenataRole = null;

    /** Multi-select role per aplikasi SSO: [client_id => ['role-a', 'role-b']] */
    public array $ssoClientRoles = [];

    public int $currentStep = 1;

    protected UserService $userService;
    protected SsoClientService $ssoClientService;

    public function boot(UserService $userService, SsoClientService $ssoClientService)
    {
        $this->userService = $userService;
        $this->ssoClientService = $ssoClientService;
    }

    public function mount()
    {
        $this->initializeSsoClientRoles();

        $preset = strtolower(trim((string) request()->query('role', '')));
        if ($preset !== '' && $preset !== 'user') {
            $presetRole = Role::where('name', $preset)->first();
            if (! $presetRole) {
                return;
            }

            $level = match ($preset) {
                'admin-kab-kota' => 'kabkota',
                'admin-province' => 'provinsi',
                default => 'pusat',
            };

            $this->scopeLevelSelected = $level;
            $this->selectedSirenataRole = (string) $presetRole->uuid;
            $this->initializeSsoClientRoles();
            $this->currentStep = 2;
        }
    }

    protected function rules(): array
    {
        $scope = $this->scopeLevel();
        $needsRegion = $scope === 'kabkota' || $scope === 'provinsi';
        $needsInstansi = $needsRegion;

        return [
            'scopeLevelSelected' => 'required|in:pusat,provinsi,kabkota',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'selectedSirenataRole' => 'required|string|exists:roles,uuid',
            'ssoClientRoles' => 'nullable|array',
            'ssoClientRoles.*' => 'array',
            'ssoClientRoles.*.*' => 'string|max:80',
            'province' => ($needsRegion ? 'required' : 'nullable') . '|string|size:2',
            'regency' => ($scope === 'kabkota' ? 'required' : 'nullable') . '|string|max:5',
            'instansiOption' => ($needsInstansi ? 'required' : 'nullable') . '|string|max:255',
            'instansiCustom' => 'required_if:instansiOption,' . self::CUSTOM_INSTITUTION . '|nullable|string|max:255',
            'unitKerja' => ($scope ? 'required' : 'nullable') . '|string|max:255',
            'suratTugas' => ($scope ? 'required' : 'nullable') . '|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'scopeLevelSelected' => 'tingkatan akun',
            'name' => 'username',
            'selectedSirenataRole' => 'role SIRENATA',
            'instansiOption' => 'instansi',
            'instansiCustom' => 'nama instansi',
            'unitKerja' => 'unit kerja',
            'suratTugas' => 'surat tugas',
        ];
    }

    public function scopeLevel(): ?string
    {
        return $this->scopeLevelSelected;
    }

    public function updatedScopeLevelSelected(?string $value): void
    {
        $this->resetRegion();
        $this->ssoClientRoles = [];
        if ($value) {
            $this->applyDefaultRoleForLevel($value);
            $this->initializeSsoClientRoles();
        } else {
            $this->selectedSirenataRole = null;
        }
    }

    public function goToStep2(): void
    {
        $this->validate([
            'scopeLevelSelected' => 'required|in:pusat,provinsi,kabkota',
        ]);

        if (empty($this->selectedSirenataRole)) {
            $this->applyDefaultRoleForLevel((string) $this->scopeLevelSelected);
        }

        $this->initializeSsoClientRoles();
        $this->currentStep = 2;
    }

    public function goToStep3(): void
    {
        $scope = $this->scopeLevel();
        $needsRegion = $scope === 'kabkota' || $scope === 'provinsi';
        $needsInstansi = $needsRegion;

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'province' => ($needsRegion ? 'required' : 'nullable') . '|string|size:2',
            'regency' => ($scope === 'kabkota' ? 'required' : 'nullable') . '|string|max:5',
            'instansiOption' => ($needsInstansi ? 'required' : 'nullable') . '|string|max:255',
            'instansiCustom' => 'required_if:instansiOption,' . self::CUSTOM_INSTITUTION . '|nullable|string|max:255',
            'unitKerja' => ($scope ? 'required' : 'nullable') . '|string|max:255',
            'suratTugas' => ($scope ? 'required' : 'nullable') . '|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $this->initializeSsoClientRoles();
        $this->currentStep = 3;
    }

    public function goToStep1(): void
    {
        $this->currentStep = 1;
    }

    public function store()
    {
        try {
            $this->validate();

            $scope = $this->scopeLevel();
            $needsInstansi = $scope === 'kabkota' || $scope === 'provinsi';
            $needsDokumen = $scope !== null;

            $suratTugasPath = null;
            if ($needsDokumen && $this->suratTugas) {
                $suratTugasPath = $this->suratTugas->store('surat-tugas', 'public');
            }

            if ($scope === 'pusat') {
                Institution::firstOrCreate(
                    ['name' => self::PUSAT_INSTITUTION, 'type' => 'pusat'],
                    ['is_active' => true]
                );
            }

            $instansi = $needsInstansi && $this->instansiOption === self::CUSTOM_INSTITUTION
                ? trim((string) $this->instansiCustom)
                : ($needsInstansi ? $this->instansiOption : ($scope === 'pusat' ? self::PUSAT_INSTITUTION : null));

            if ($needsInstansi && $this->instansiOption === self::CUSTOM_INSTITUTION && $instansi !== '') {
                Institution::firstOrCreate(
                    [
                        'name' => $instansi,
                        'type' => 'daerah',
                        'province_code' => $this->province,
                        'regency_code' => $scope === 'kabkota' ? $this->regency : null,
                    ],
                    ['is_active' => true]
                );
            }

            $data = [
                'name' => trim((string) $this->name),
                'email' => trim((string) $this->email),
                'full_name' => trim((string) $this->name),
                'phone' => $this->phone ? trim((string) $this->phone) : null,
                'instansi' => $instansi,
                'unit_kerja' => $this->unitKerja,
                'surat_tugas' => $suratTugasPath,
                'institution_type' => match ($scope) {
                    'pusat' => InstitutionType::PUSAT->value,
                    'provinsi' => InstitutionType::PROVINSI->value,
                    'kabkota' => InstitutionType::KAB_KOTA->value,
                    default => null,
                },
                'roles' => $this->selectedSirenataRole ? [$this->selectedSirenataRole] : [],
                'province' => $this->province,
                'regency' => $this->regency,
                'password' => self::DEFAULT_ADMIN_PASSWORD,
            ];

            $user = $this->userService->createUser($data);

            // Simpan role untuk aplikasi SSO terhubung (misalnya IPK) sesuai tingkatan akun
            foreach ($this->ssoClientRoles as $clientId => $roles) {
                $cleanRoles = array_values(array_unique(array_filter((array) $roles)));
                if (empty($cleanRoles)) {
                    continue;
                }

                $client = SsoClient::with('profile')->find($clientId);
                if ($client && ! $client->revoked) {
                    $this->ssoClientService->syncUserRolesForClient($client, $user, $cleanRoles, true, $scope);
                }
            }

            ToastMagic::success("Akun admin {$user->name} berhasil ditambahkan.");

            return redirect()->route('super-admin.user-management.index');
        } catch (\Exception $e) {
            ToastMagic::error($e->getMessage());
            throw $e;
        }
    }

    #[Computed]
    public function availableSirenataRoles()
    {
        $query = Role::where('name', '!=', 'user')->select('uuid', 'name')->orderBy('name', 'asc');

        return match ($this->scopeLevelSelected) {
            'provinsi' => $query->where('name', 'admin-province')->get(),
            'kabkota' => $query->where('name', 'admin-kab-kota')->get(),
            'pusat' => $query->whereNotIn('name', ['admin-province', 'admin-kab-kota'])->get(),
            default => $query->get(),
        };
    }

    #[Computed]
    public function connectedSsoClients()
    {
        $scope = $this->scopeLevelSelected;

        return SsoClient::with('profile')
            ->where('revoked', false)
            ->whereHas('profile', function ($q) {
                $q->whereNotNull('available_roles');
            })
            ->orderBy('name')
            ->get()
            ->filter(fn (SsoClient $client) => ! empty($client->profile?->rolesForScope($scope)))
            ->values();
    }

    #[Computed]
    public function provinces()
    {
        return Province::select('code', 'name')->lazy();
    }

    #[Computed]
    public function regencies()
    {
        return Regency::where('province_code', $this->province)->select('code', 'name')->lazy();
    }

    #[Computed]
    public function institutions()
    {
        $scope = $this->scopeLevel();
        $query = Institution::where('is_active', true)->orderBy('name', 'asc');

        if ($scope === 'provinsi' && ! empty($this->province)) {
            return $query->where('type', 'daerah')
                ->where('province_code', $this->province)
                ->where(fn ($q) => $q->whereNull('regency_code')->orWhere('regency_code', ''))
                ->select('id', 'name')->get();
        }

        if ($scope === 'kabkota' && ! empty($this->regency)) {
            return $query->where('type', 'daerah')
                ->where('regency_code', $this->regency)
                ->select('id', 'name')->get();
        }

        return collect();
    }

    public function updatedProvince($value)
    {
        $this->regency = null;
        $this->instansiOption = null;
        $this->instansiCustom = null;
    }

    public function updatedRegency($value)
    {
        $this->instansiOption = null;
        $this->instansiCustom = null;
    }

    private function applyDefaultRoleForLevel(string $level, ?string $preferredRoleName = null): void
    {
        $defaultRoleName = $preferredRoleName ?: match ($level) {
            'provinsi' => 'admin-province',
            'kabkota' => 'admin-kab-kota',
            default => 'admin-pusat',
        };

        $role = Role::where('name', $defaultRoleName)->first();
        $this->selectedSirenataRole = $role ? (string) $role->uuid : null;
    }

    private function initializeSsoClientRoles(): void
    {
        foreach ($this->connectedSsoClients as $client) {
            $clientId = (string) $client->getKey();
            if (! isset($this->ssoClientRoles[$clientId]) || ! is_array($this->ssoClientRoles[$clientId])) {
                $this->ssoClientRoles[$clientId] = [];
            }
        }
    }

    private function resetRegion(): void
    {
        $this->province = null;
        $this->regency = null;
        $this->instansiOption = null;
        $this->instansiCustom = null;
        $this->suratTugas = null;
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.user-management-create');
    }
}
