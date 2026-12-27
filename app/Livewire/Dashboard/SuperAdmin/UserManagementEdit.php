<?php

namespace App\Livewire\Dashboard\SuperAdmin;

use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Modules\Roles\Models\Role;
use Modules\SSO\Models\SsoClient;
use Modules\SSO\Models\SsoUserClientRole;
use Modules\SSO\Services\SsoClientService;
use Modules\User\Services\UserService;

class UserManagementEdit extends Component
{
    use WithFileUploads;

    public User $user;

    public $join_date;
    public $name;
    public $email;
    public $full_name;
    public $phone;
    public $instansi;
    public $unitKerja;
    public $password;
    public $password_confirmation;
    public ?string $province = null;
    public ?string $regency  = null;
    public $suratTugas = null;

    /** Single-select role SIRENATA (UUID role) */
    public ?string $selectedRoleId = null;

    /** Multi-select role per aplikasi SSO: [client_id => ['role-a', 'role-b']] */
    public array $ssoClientRoles = [];

    public bool $isSsoMode = false;

    public int $currentStep = 1;

    protected UserService $userService;
    protected SsoClientService $ssoClientService;

    public function boot(UserService $userService, SsoClientService $ssoClientService)
    {
        $this->userService = $userService;
        $this->ssoClientService = $ssoClientService;
    }

    public function mount(User $user)
    {
        $this->isSsoMode = app()->isProduction();
        $user->load(['roles', 'profile', 'scopeArea']);

        $this->user = $user;

        $this->name      = $user->name;
        $this->email     = $user->email;
        $this->full_name = $user->profile?->full_name;
        $this->phone     = $user->profile?->phone;
        $this->instansi  = $user->profile?->instansi;
        $this->unitKerja = $user->profile?->unit_kerja;
        $this->join_date = $user->created_at->format('Y-m-d');

        $this->selectedRoleId = $user->roles->first()?->uuid ? (string) $user->roles->first()->uuid : null;

        $this->province = $user->scopeArea?->province_code;
        $this->regency  = $user->scopeArea?->regency_code;

        $this->loadExistingSsoClientRoles();
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,'.$this->user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'selectedRoleId' => 'required|string|exists:roles,uuid',
            'ssoClientRoles' => 'nullable|array',
            'ssoClientRoles.*' => 'array',
            'ssoClientRoles.*.*' => 'string|max:80',
            'instansi' => 'nullable|string|max:255',
            'unitKerja' => 'nullable|string|max:255',
            'province' => 'nullable|string|size:2',
            'regency'  => 'nullable|string|max:5',
            'suratTugas' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    protected function validationAttributes()
    {
        return [
            'name' => 'username',
            'password' => 'kata sandi baru',
            'selectedRoleId' => 'role SIRENATA',
            'suratTugas' => 'surat tugas',
            'unitKerja' => 'unit kerja',
        ];
    }

    /**
     * true bila salah satu role yang dipilih adalah role admin (selain peserta/user).
     */
    public function isAdminScope(): bool
    {
        return $this->scopeLevel() !== null;
    }

    /**
     * Tingkatan akun saat ini berdasarkan role SIRENATA yang dipilih: 'pusat' | 'provinsi' | 'kabkota' | null.
     */
    public function scopeLevel(): ?string
    {
        if (empty($this->selectedRoleId)) {
            return null;
        }

        $roleName = Role::where('uuid', $this->selectedRoleId)->value('name');

        if ($roleName === 'admin-kab-kota') {
            return 'kabkota';
        }
        if ($roleName === 'admin-province') {
            return 'provinsi';
        }
        if ($roleName && $roleName !== 'user') {
            return 'pusat';
        }

        return null;
    }

    public function updatedSelectedRoleId(): void
    {
        $this->ensureSsoClientRoleKeys();
    }

    public function goToStep2(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,'.$this->user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'instansi' => 'nullable|string|max:255',
            'unitKerja' => 'nullable|string|max:255',
            'province' => 'nullable|string|size:2',
            'regency'  => 'nullable|string|max:5',
            'suratTugas' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $this->ensureSsoClientRoleKeys();
        $this->currentStep = 2;
    }

    public function goToStep1(): void
    {
        $this->currentStep = 1;
    }

    public function save()
    {
        try {
            $this->validate();

            $data = [
                'name'       => trim((string) $this->name),
                'email'      => $this->email,
                'full_name'  => $this->full_name ? trim((string) $this->full_name) : trim((string) $this->name),
                'phone'      => $this->phone ? trim((string) $this->phone) : null,
                'instansi'   => $this->instansi,
                'unit_kerja' => $this->unitKerja ? trim((string) $this->unitKerja) : null,
                'roles'      => $this->selectedRoleId ? [$this->selectedRoleId] : [],
                'province'   => $this->province,
                'regency'    => $this->regency,
            ];

            if (! empty($this->password)) {
                $data['password'] = (string) $this->password;
            }

            if ($this->suratTugas) {
                $data['surat_tugas'] = $this->suratTugas->store('surat-tugas', 'public');
            }

            $this->userService->updateUser($this->user, $data);

            // Sinkronkan role untuk setiap aplikasi SSO terhubung (jika akun admin)
            $scope = $this->scopeLevel();
            if ($scope !== null) {
                $activeClients = SsoClient::with('profile')->where('revoked', false)->get();
                foreach ($activeClients as $client) {
                    $clientId = (string) $client->getKey();
                    $selected = $this->ssoClientRoles[$clientId] ?? [];
                    $cleanRoles = array_values(array_unique(array_filter((array) $selected)));

                    $this->ssoClientService->syncUserRolesForClient(
                        client: $client,
                        user: $this->user,
                        roles: $cleanRoles,
                        isActive: ! empty($cleanRoles),
                        scopeOverride: $scope
                    );
                }
            }

            if (! empty($this->password) && class_exists(\Modules\SSO\Services\SsoTokenService::class)) {
                app(\Modules\SSO\Services\SsoTokenService::class)->revokeAllForUser($this->user);
            }

            ToastMagic::success("Perubahan akun {$this->user->name} dan akses aplikasi berhasil disimpan.");

            return redirect()->route('super-admin.user-management.index');
        } catch (\Exception $e) {
            ToastMagic::error($e->getMessage());
            throw $e;
        }
    }

    public function updatedProvince($value)
    {
        $this->regency = null;
    }

    #[Computed]
    public function connectedSsoClients()
    {
        $scope = $this->scopeLevel();
        if ($scope === null) {
            return collect();
        }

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

    private function loadExistingSsoClientRoles(): void
    {
        $existing = SsoUserClientRole::where('user_id', $this->user->id)->get();

        foreach ($existing as $row) {
            $this->ssoClientRoles[(string) $row->client_id] = $row->is_active
                ? array_values(array_unique(array_filter((array) $row->roles)))
                : [];
        }

        $this->ensureSsoClientRoleKeys();
    }

    private function ensureSsoClientRoleKeys(): void
    {
        foreach ($this->connectedSsoClients as $client) {
            $clientId = (string) $client->getKey();
            if (! isset($this->ssoClientRoles[$clientId]) || ! is_array($this->ssoClientRoles[$clientId])) {
                $this->ssoClientRoles[$clientId] = [];
            }
        }
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.user-management-edit', [
            'roles' => Role::select('uuid', 'name')->orderBy('name')->get(),
        ]);
    }
}
