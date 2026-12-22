<?php

namespace Modules\SSO\Services;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Laravel\Passport\Token;

class SsoTokenService
{
    /**
     * Cabut seluruh access token & refresh token Passport milik user
     * (dipanggil saat logout, reset password, atau akun dinonaktifkan).
     */
    public function revokeAllForUser(User|string|null $user): void
    {
        if ($user === null || ! Schema::hasTable('oauth_access_tokens')) {
            return;
        }

        $userId = $user instanceof User ? (string) $user->getKey() : (string) $user;
        if ($userId === '') {
            return;
        }

        Token::where('user_id', $userId)
            ->where('revoked', false)
            ->with('refreshToken')
            ->get()
            ->each(function (Token $token): void {
                $token->refreshToken?->revoke();
                $token->revoke();
            });
    }
}
