<?php

namespace Modules\SSO\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Passport\Client as PassportClient;

class SsoClient extends PassportClient
{
    public function profile(): HasOne
    {
        return $this->hasOne(SsoClientProfile::class, 'client_id', 'id');
    }

    public function userRoleAssignments(): HasMany
    {
        return $this->hasMany(SsoUserClientRole::class, 'client_id', 'id');
    }

    /**
     * Lewati layar persetujuan OAuth untuk aplikasi internal terpercaya (seperti IPK).
     */
    public function skipsAuthorization(Authenticatable $user, array $scopes): bool
    {
        $profile = $this->relationLoaded('profile') ? $this->profile : $this->profile()->first();

        return $profile ? (bool) $profile->auto_approve : true;
    }

    /**
     * Ambil Redirect URI pertama secara aman (kompatibel Passport v13 array redirect_uris).
     */
    public function primaryRedirectUri(): string
    {
        $uris = $this->redirect_uris;
        if (is_array($uris)) {
            return (string) ($uris[0] ?? '');
        }

        return (string) ($this->redirect ?? '');
    }
}
