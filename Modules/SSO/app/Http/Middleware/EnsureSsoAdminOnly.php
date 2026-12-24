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
        $isAdmin = $user && $user->roles()->where('name', '!=', 'user')->exists();

        if (! $isAdmin) {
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
