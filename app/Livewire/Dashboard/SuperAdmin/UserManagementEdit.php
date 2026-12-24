<?php

namespace App\Livewire\Dashboard\SuperAdmin;

use App\Models\User;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Permission\Models\Permission;
use Modules\Roles\Models\Role;
use Modules\User\Services\UserService;
use Devrabiul\ToastMagic\Facades\ToastMagic;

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
    public $password;
    public $password_confirmation;
    public ?string $province = null;
    public ?string $regency  = null;
    public $suratTugas = null;

    public array $roleIds = [];
    public bool $isSsoMode = false;

    protected UserService $userService;

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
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
        $this->instansi   = $user->profile?->instansi;
        $this->join_date = $user->created_at->format('Y-m-d');

        $this->roleIds = $user->roles->pluck('uuid')->toArray();

        $this->province = $user->scopeArea?->province_code;
        $this->regency  = $user->scopeArea?->regency_code;
    }


    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,'.$this->user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'roleIds' => 'required|array',
            'roleIds.*' => 'required|exists:roles,uuid',
            'instansi' => 'nullable|string|max:255',
            'province' => 'nullable|string|size:2',
            'regency'  => 'nullable|string|max:5',
            'suratTugas' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    protected function validationAttributes()
    {
        return [
            'name' => 'nama akun / divisi',
            'password' => 'kata sandi baru',
            'roleIds' => 'role',
            'suratTugas' => 'surat tugas',
        ];
    }

    /**
     * true bila salah satu role yang dipilih adalah role admin
     * (semua role selain peserta/user).
     */
    public function isAdminScope(): bool
    {
        if (empty($this->roleIds)) {
            return false;
        }

        return Role::whereIn('uuid', $this->roleIds)
            ->where('name', '!=', 'user')
            ->exists();
    }

    public function save()
    {
        try {
            $this->validate();
            $data = [
                'name'      => trim((string) $this->name),
                'email'     => $this->email,
                'full_name' => $this->full_name ? trim((string) $this->full_name) : trim((string) $this->name),
                'phone'     => $this->phone ? trim((string) $this->phone) : null,
                'instansi'  => $this->instansi,
                'roles'     => $this->roleIds,
                'province'  => $this->province,
                'regency'   => $this->regency,
            ];

            if (! empty($this->password)) {
                $data['password'] = (string) $this->password;
            }

            if ($this->suratTugas) {
                $data['surat_tugas'] = $this->suratTugas->store('surat-tugas', 'public');
            }

            $this->userService->updateUser($this->user, $data);

            if (! empty($this->password) && class_exists(\Modules\SSO\Services\SsoTokenService::class)) {
                app(\Modules\SSO\Services\SsoTokenService::class)->revokeAllForUser($this->user);
            }

            return redirect()->route('super-admin.user-management.index');

        } catch (\Exception $e) {
            ToastMagic::error($e->getMessage());
            throw $e;
        }
    }

    public function updatedProvince($value)             
    {
        // Ganti/clear provinsi selalu mereset kab/kota agar tidak
        // tersisa pilihan dari provinsi sebelumnya.
        $this->regency = null;
    }

    #[Computed()]
    public function provinces()
    {
        return Province::select('code', 'name')->lazy();
    }

    #[Computed()]
    public function regencies()
    {
        return Regency::where('province_code', $this->province)->select('code', 'name')->lazy();
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.user-management-edit', [
            'roles'       => Role::select('uuid', 'name')->get(),
        ]);
    }
}
