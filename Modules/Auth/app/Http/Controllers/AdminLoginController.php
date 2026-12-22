<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Http\Requests\LoginRequest;
use Modules\Auth\Services\AuthService;

class AdminLoginController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function showLoginForm(): Response
    {
        return response()
            ->view('auth::auth.admin-login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function authenticate(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! $this->authService->authenticate($credentials, $remember)) {
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])
                ->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();
        $allowedAdminRoles = config('sso.allowed_admin_roles', [
            'super-admin',
            'admin-pusat',
            'admin-province',
            'admin-kab-kota',
        ]);

        if (! $user->hasAnyRole($allowedAdminRoles)) {
            $this->authService->logout();

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Halaman ini khusus untuk akun Admin. Peserta silakan masuk melalui SSO SIAPkerja.'])
                ->onlyInput('email');
        }

        return redirect()->intended(route($user->getRedirectRoute()));
    }
}
