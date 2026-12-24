<?php

namespace Modules\SSO\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Token;
use Modules\SSO\Models\SsoClient;
use Modules\SSO\Models\SsoClientProfile;
use Modules\SSO\Models\SsoUserClientRole;

class SsoClientService
{
    public function __construct(
        private ClientRepository $clientRepository
    ) {}

    public function paginateClients(array $filters = []): LengthAwarePaginator
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $status = (string) ($filters['status'] ?? '');
        $perPage = (int) ($filters['per_page'] ?? 10);

        return SsoClient::with('profile')
            ->withCount(['userRoleAssignments as assigned_admins_count' => function ($q) {
                $q->where('is_active', true);
            }])
            ->where(function ($q) {
                $q->whereJsonContains('grant_types', 'authorization_code')
                    ->orWhereHas('profile');
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('id', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('revoked', false))
            ->when($status === 'revoked', fn ($q) => $q->where('revoked', true))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Buat OAuth2 Client baru beserta metadata profil SSO-nya.
     *
     * @return array{client: SsoClient, plain_secret: ?string}
     */
    public function createClient(array $data, ?string $creatorId = null): array
    {
        return DB::transaction(function () use ($data, $creatorId) {
            $redirectUris = $this->parseRedirectUris($data['redirect_uris']);
            $availableRoles = $this->parseScopedAvailableRoles($data);

            /** @var SsoClient $client */
            $client = $this->clientRepository->createAuthorizationCodeGrantClient(
                name: trim((string) $data['name']),
                redirectUris: $redirectUris,
                confidential: true,
            );

            $plainSecret = $client->plainSecret;

            SsoClientProfile::create([
                'client_id' => (string) $client->getKey(),
                'app_url' => ! empty($data['app_url']) ? trim((string) $data['app_url']) : null,
                'description' => ! empty($data['description']) ? trim((string) $data['description']) : null,
                'available_roles' => $availableRoles,
                'auto_approve' => (bool) ($data['auto_approve'] ?? true),
                'created_by' => $creatorId,
            ]);

            return [
                'client' => $client->load('profile'),
                'plain_secret' => $plainSecret,
            ];
        });
    }

    public function updateClient(SsoClient $client, array $data): SsoClient
    {
        return DB::transaction(function () use ($client, $data) {
            $redirectUris = $this->parseRedirectUris($data['redirect_uris']);
            $availableRoles = $this->parseScopedAvailableRoles($data);

            $this->clientRepository->update($client, trim((string) $data['name']), $redirectUris);

            SsoClientProfile::updateOrCreate(
                ['client_id' => (string) $client->getKey()],
                [
                    'app_url' => ! empty($data['app_url']) ? trim((string) $data['app_url']) : null,
                    'description' => ! empty($data['description']) ? trim((string) $data['description']) : null,
                    'available_roles' => $availableRoles,
                    'auto_approve' => (bool) ($data['auto_approve'] ?? true),
                ]
            );

            return $client->fresh('profile');
        });
    }

    public function rotateSecret(SsoClient $client): string
    {
        $this->clientRepository->regenerateSecret($client);

        return (string) $client->plainSecret;
    }

    public function toggleStatus(SsoClient $client): bool
    {
        if (! $client->revoked) {
            $this->clientRepository->delete($client);

            return false;
        }

        $client->forceFill(['revoked' => false])->save();

        return true;
    }

    /**
     * Daftar akun admin SIRENATA beserta pemetaan role pada client tertentu.
     */
    public function getAdminUsersForClient(SsoClient $client, ?string $search = null): Collection
    {
        $assignments = SsoUserClientRole::where('client_id', (string) $client->getKey())
            ->get()
            ->keyBy('user_id');

        $admins = User::with(['roles', 'scopeArea.province', 'scopeArea.regency'])
            ->whereHas('roles', fn ($q) => $q->where('name', '!=', 'user'))
            ->when($search && trim($search) !== '', function ($q) use ($search) {
                $term = trim($search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->get();

        return $admins->map(function (User $user) use ($assignments, $client) {
            $assignment = $assignments->get((string) $user->id);
            $scopeLevel = $this->resolveUserScopeLevel($user);

            return [
                'user' => $user,
                'scope_level' => $scopeLevel,
                'allowed_roles' => $client->profile?->rolesForScope($scopeLevel) ?? [],
                'assigned_roles' => $assignment?->roles ?? [],
                'is_active' => $assignment ? (bool) $assignment->is_active : false,
            ];
        });
    }

    /**
     * Tentukan tingkatan akun admin ('pusat' | 'provinsi' | 'kabkota') dari role & wilayahnya.
     */
    public function resolveUserScopeLevel(User $user): string
    {
        $roleNames = $user->getRoleNames();

        if ($roleNames->contains('admin-kab-kota') || ! empty($user->scopeArea?->regency_code)) {
            return 'kabkota';
        }

        if ($roleNames->contains('admin-province') || ! empty($user->scopeArea?->province_code)) {
            return 'provinsi';
        }

        return 'pusat';
    }

    /**
     * Simpan atau perbarui pemetaan role 1 admin pada client tertentu.
     * Hanya role yang sesuai dengan tingkatan akun admin tersebut yang diizinkan tersimpan.
     *
     * @param  array<int, string>  $roles
     */
    public function syncUserRolesForClient(SsoClient $client, User $user, array $roles, bool $isActive, ?string $explicitScopeLevel = null): void
    {
        $cleanRoles = array_values(array_unique(array_filter(
            array_map(static fn ($r) => trim((string) $r), $roles),
            static fn (string $r) => $r !== ''
        )));

        $profile = $client->relationLoaded('profile') ? $client->profile : $client->profile()->first();
        if ($profile && ! empty($profile->allAvailableRoles())) {
            $scopeLevel = $explicitScopeLevel ?: $this->resolveUserScopeLevel($user);
            $allowedRoles = $profile->rolesForScope($scopeLevel);
            $cleanRoles = array_values(array_intersect($cleanRoles, $allowedRoles));
        }

        if (! $isActive || empty($cleanRoles)) {
            SsoUserClientRole::where('user_id', (string) $user->id)
                ->where('client_id', (string) $client->getKey())
                ->delete();

            // Cabut token aktif user untuk client ini bila akses dicabut
            Token::where('user_id', (string) $user->id)
                ->where('client_id', (string) $client->getKey())
                ->where('revoked', false)
                ->each(function (Token $token): void {
                    $token->refreshToken?->revoke();
                    $token->revoke();
                });

            return;
        }

        SsoUserClientRole::updateOrCreate(
            [
                'user_id' => (string) $user->id,
                'client_id' => (string) $client->getKey(),
            ],
            [
                'roles' => $cleanRoles,
                'is_active' => true,
            ]
        );
    }

    /**
     * Ambil daftar app_roles eksplisit untuk user pada client tertentu.
     * Tidak ada fallback otomatis ke role SIRENATA; admin wajib diberi akses di sso_user_client_roles.
     *
     * @return array<int, string>
     */
    public function resolveAppRolesForUser(User $user, ?string $clientId): array
    {
        if (! $clientId) {
            return [];
        }

        $assignment = SsoUserClientRole::where('user_id', (string) $user->id)
            ->where('client_id', $clientId)
            ->first();

        if (! $assignment || ! $assignment->is_active) {
            return [];
        }

        return array_values(array_filter((array) $assignment->roles));
    }

    /**
     * @return array<int, string>
     */
    private function parseRedirectUris(string $raw): array
    {
        $lines = preg_split('/[\r\n,]+/', $raw) ?: [];

        return array_values(array_unique(array_filter(
            array_map(static fn ($uri) => trim((string) $uri), $lines),
            static fn (string $uri) => $uri !== ''
        )));
    }

    /**
     * @return array{pusat: array<int, string>, provinsi: array<int, string>, kabkota: array<int, string>, all: array<int, string>}
     */
    private function parseScopedAvailableRoles(array $data): array
    {
        $hasScopedInputs = array_key_exists('roles_pusat', $data)
            || array_key_exists('roles_provinsi', $data)
            || array_key_exists('roles_kabkota', $data)
            || array_key_exists('roles_all', $data);

        if ($hasScopedInputs) {
            return [
                'pusat' => $this->parseAvailableRoles($data['roles_pusat'] ?? null),
                'provinsi' => $this->parseAvailableRoles($data['roles_provinsi'] ?? null),
                'kabkota' => $this->parseAvailableRoles($data['roles_kabkota'] ?? null),
                'all' => $this->parseAvailableRoles($data['roles_all'] ?? null),
            ];
        }

        $raw = $data['available_roles'] ?? null;
        if (is_array($raw) && ! array_is_list($raw)) {
            return [
                'pusat' => $this->parseAvailableRoles($raw['pusat'] ?? null),
                'provinsi' => $this->parseAvailableRoles($raw['provinsi'] ?? null),
                'kabkota' => $this->parseAvailableRoles($raw['kabkota'] ?? null),
                'all' => $this->parseAvailableRoles($raw['all'] ?? null),
            ];
        }

        return [
            'pusat' => [],
            'provinsi' => [],
            'kabkota' => [],
            'all' => $this->parseAvailableRoles($raw),
        ];
    }

    /**
     * @param  string|array<int, string>|null  $raw
     * @return array<int, string>
     */
    private function parseAvailableRoles(string|array|null $raw): array
    {
        if ($raw === null) {
            return [];
        }

        $items = is_array($raw)
            ? $raw
            : (trim($raw) === '' ? [] : (preg_split('/[\r\n,]+/', $raw) ?: []));

        return array_values(array_unique(array_filter(
            array_map(static fn ($role) => trim((string) $role), $items),
            static fn (string $role) => $role !== ''
        )));
    }
}
