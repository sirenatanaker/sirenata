<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Modules\Auth\Http\Requests\LoginRequest;
use Modules\Auth\Services\AuthService;

class AdminLoginController extends Controller
{
    private const MAX_FAILED_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 900; // 15 menit

    public function __construct(
        private AuthService $authService
    ) {}

    public function showLoginForm(): Response
    {
        $intendedUrl = (string) session('url.intended', '');
        $isFromSso = str_contains($intendedUrl, '/oauth/authorize');
        $ssoClientName = null;

        if ($isFromSso) {
            $queryString = (string) parse_url($intendedUrl, PHP_URL_QUERY);
            parse_str($queryString, $queryParams);
            $clientId = trim((string) ($queryParams['client_id'] ?? ''));

            if ($clientId !== '' && class_exists(\Modules\SSO\Models\SsoClient::class)) {
                $ssoClientName = \Modules\SSO\Models\SsoClient::where('id', $clientId)
                    ->where('revoked', false)
                    ->value('name');
            }
        }

        return response()
            ->view('auth::auth.admin-login', [
                'isFromSso' => $isFromSso,
                'ssoClientName' => $ssoClientName,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function authenticate(LoginRequest $request): RedirectResponse
    {
        // Honeypot: bot otomatis biasanya mengisi seluruh input tersembunyi
        if (filled($request->input('website'))) {
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Permintaan masuk tidak dapat diproses. Silakan muat ulang halaman dan coba lagi.']);
        }

        $email = Str::lower(trim((string) $request->input('email')));
        $emailKey = 'admin-login:email:' . sha1($email);
        $comboKey = 'admin-login:combo:' . sha1($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($comboKey, self::MAX_FAILED_ATTEMPTS)
            || RateLimiter::tooManyAttempts($emailKey, self::MAX_FAILED_ATTEMPTS)) {
            $seconds = max(
                RateLimiter::availableIn($comboKey),
                RateLimiter::availableIn($emailKey)
            );
            $waitText = $seconds >= 60
                ? (int) ceil($seconds / 60) . ' menit'
                : max(1, $seconds) . ' detik';

            return redirect()->route('admin.login')
                ->withErrors(['email' => "Terlalu banyak percobaan masuk gagal. Silakan coba lagi dalam {$waitText}."])
                ->onlyInput('email');
        }

        $credentials = [
            'email' => $email,
            'password' => (string) $request->input('password'),
        ];
        $remember = $request->boolean('remember');

        if (! $this->authService->authenticate($credentials, $remember)) {
            RateLimiter::hit($comboKey, self::LOCKOUT_SECONDS);
            RateLimiter::hit($emailKey, self::LOCKOUT_SECONDS);

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])
                ->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->roles()->where('name', '!=', 'user')->exists();

        if (! $isAdmin) {
            $this->authService->logout();
            RateLimiter::hit($comboKey, self::LOCKOUT_SECONDS);

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Halaman ini khusus untuk akun Admin. Peserta silakan masuk melalui SSO SIAPkerja.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($comboKey);
        RateLimiter::clear($emailKey);

        return redirect()->intended(route($user->getRedirectRoute()));
    }
}
