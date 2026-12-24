<?php

namespace Modules\SSO\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoClientProfile extends Model
{
    public const SCOPE_LEVELS = ['pusat', 'provinsi', 'kabkota', 'all'];

    protected $table = 'sso_client_profiles';

    protected $fillable = [
        'client_id',
        'app_url',
        'description',
        'available_roles',
        'auto_approve',
        'created_by',
    ];

    protected $casts = [
        'available_roles' => 'array',
        'auto_approve' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(SsoClient::class, 'client_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Kembalikan role terkelompok per tingkatan:
     * ['pusat' => [...], 'provinsi' => [...], 'kabkota' => [...], 'all' => [...]]
     * Backward-compatible dengan format lama berupa flat array ['role-a', 'role-b'].
     *
     * @return array{pusat: array<int, string>, provinsi: array<int, string>, kabkota: array<int, string>, all: array<int, string>}
     */
    public function rolesByScope(): array
    {
        $raw = $this->available_roles;

        if (! is_array($raw) || empty($raw)) {
            return ['pusat' => [], 'provinsi' => [], 'kabkota' => [], 'all' => []];
        }

        if (array_is_list($raw)) {
            return [
                'pusat' => [],
                'provinsi' => [],
                'kabkota' => [],
                'all' => self::normalizeRoleList($raw),
            ];
        }

        return [
            'pusat' => self::normalizeRoleList($raw['pusat'] ?? []),
            'provinsi' => self::normalizeRoleList($raw['provinsi'] ?? []),
            'kabkota' => self::normalizeRoleList($raw['kabkota'] ?? []),
            'all' => self::normalizeRoleList($raw['all'] ?? []),
        ];
    }

    /**
     * Daftar role yang diizinkan untuk tingkatan akun tertentu ('pusat' | 'provinsi' | 'kabkota').
     *
     * @return array<int, string>
     */
    public function rolesForScope(?string $scopeLevel): array
    {
        $grouped = $this->rolesByScope();

        if ($scopeLevel === null || ! in_array($scopeLevel, ['pusat', 'provinsi', 'kabkota'], true)) {
            return $this->allAvailableRoles();
        }

        return array_values(array_unique(array_merge($grouped[$scopeLevel], $grouped['all'])));
    }

    /**
     * Gabungan seluruh role unik dari semua tingkatan.
     *
     * @return array<int, string>
     */
    public function allAvailableRoles(): array
    {
        $grouped = $this->rolesByScope();

        return array_values(array_unique(array_merge(
            $grouped['pusat'],
            $grouped['provinsi'],
            $grouped['kabkota'],
            $grouped['all'],
        )));
    }

    /**
     * @param  mixed  $items
     * @return array<int, string>
     */
    private static function normalizeRoleList(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map(static fn ($r) => trim((string) $r), $items),
            static fn (string $r) => $r !== ''
        )));
    }
}
