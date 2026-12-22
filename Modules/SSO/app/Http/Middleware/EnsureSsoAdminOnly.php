<?php

namespace Modules\SSO\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSsoAdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('sso') ?? $request->user();
        $allowedRoles = config('sso.allowed_admin_roles', [
            'super-admin',
            'admin-pusat',
            'admin-province',
            'admin-kab-kota',
        ]);

        if (! $user || ! $user->hasAnyRole($allowedRoles)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Akses SSO hanya diizinkan untuk akun admin.',
                ], 403);
            }

            abort(403, 'Akses SSO hanya diizinkan untuk akun admin.');
        }

        return $next($request);
    }
}
