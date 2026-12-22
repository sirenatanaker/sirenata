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
            $availableRoles = $this->parseAvailableRoles($data['available_roles'] ?? null);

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
            $availableRoles = $this->parseAvailableRoles($data['available_roles'] ?? null);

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
        $allowedRoles = config('sso.allowed_admin_roles', [
            'super-admin',
            'admin-pusat',
            'admin-province',
            'admin-kab-kota',
        ]);

        $assignments = SsoUserClientRole::where('client_id', (string) $client->getKey())
            ->get()
            ->keyBy('user_id');

        $admins = User::with(['roles', 'scopeArea.province', 'scopeArea.regency'])
            ->whereHas('roles', fn ($q) => $q->whereIn('name', $allowedRoles))
            ->when($search && trim($search) !== '', function ($q) use ($search) {
                $term = trim($search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->get();

        return $admins->map(function (User $user) use ($assignments) {
            $assignment = $assignments->get((string) $user->id);

            return [
                'user' => $user,
                'assigned_roles' => $assignment?->roles ?? [],
                'is_active' => $assignment ? (bool) $assignment->is_active : false,
            ];
        });
    }

    /**
     * Simpan atau perbarui pemetaan role 1 admin pada client tertentu.
     *
     * @param  array<int, string>  $roles
     */
    public function syncUserRolesForClient(SsoClient $client, User $user, array $roles, bool $isActive): void
    {
        $cleanRoles = array_values(array_unique(array_filter(
            array_map(static fn ($r) => trim((string) $r), $roles),
            static fn (string $r) => $r !== ''
        )));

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
     * Ambil daftar app_roles untuk user pada client tertentu.
     * Jika tidak ada pemetaan khusus, fallback ke role admin SIRENATA jika client tidak mendefinisikan available_roles.
     *
     * @return array<int, string>
     */
    public function resolveAppRolesForUser(User $user, ?string $clientId): array
    {
        if (! $clientId) {
            return $user->getRoleNames()->values()->all();
        }

        $assignment = SsoUserClientRole::where('user_id', (string) $user->id)
            ->where('client_id', $clientId)
            ->first();

        if ($assignment) {
            return $assignment->is_active ? array_values((array) $assignment->roles) : [];
        }

        $profile = SsoClientProfile::where('client_id', $clientId)->first();
        $definedRoles = $profile?->available_roles ?? [];

        // Jika client mendefinisikan role khusus (mis. verifikator-ipk), admin wajib diberi akses eksplisit.
        if (! empty($definedRoles)) {
            return [];
        }

        // Jika client tidak membatasi daftar role khusus, izinkan auto-mapping dari role admin SIRENATA.
        return $user->getRoleNames()->values()->all();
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
     * @return array<int, string>
     */
    private function parseAvailableRoles(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        $items = preg_split('/[\r\n,]+/', $raw) ?: [];

        return array_values(array_unique(array_filter(
            array_map(static fn ($role) => trim((string) $role), $items),
            static fn (string $role) => $role !== ''
        )));
    }
}
