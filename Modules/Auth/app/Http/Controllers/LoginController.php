<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Http\Requests\LoginRequest;
use Modules\Auth\Services\AuthService;

class LoginController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function login()
    {
        if (config('app.env') === 'local') {
            return response()
                ->view('auth::auth.login')
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        return redirect()
            ->route('siapkerja.redirect')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function authenticate(LoginRequest $request): RedirectResponse
    {
        if (config('app.env') !== 'local') {
            return redirect()->route('siapkerja.redirect');
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if ($this->authService->authenticate($credentials, $remember)) {
            /** @var User $user */
            $user = Auth::user();

            return redirect()->intended(route($user->getRedirectRoute()));
        }

        return redirect()->route('login')->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user && class_exists(\Modules\SSO\Services\SsoTokenService::class)) {
            app(\Modules\SSO\Services\SsoTokenService::class)->revokeAllForUser($user);
        }

        $this->authService->logout();

        return redirect()->route('landingpage.index')
            ->with('success', 'Anda telah keluar.')
            ->with('logged_out', true)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
