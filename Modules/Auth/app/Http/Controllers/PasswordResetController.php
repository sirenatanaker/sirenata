<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    private const MAX_RESET_EMAIL_ATTEMPTS = 3;
    private const RESET_LOCKOUT_SECONDS = 900; // 15 menit
    public function showForgotForm(): Response
    {
        return response()
            ->view('auth::auth.forgot-password')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $neutralMessage = 'Jika email tersebut terdaftar sebagai akun Admin SIRENATA, tautan atur ulang kata sandi telah dikirim. Periksa kotak masuk atau folder spam Anda.';

        // Honeypot: bot otomatis yang mengisi input tersembunyi diabaikan dengan respons netral
        if (filled($request->input('website'))) {
            return back()->with('success', $neutralMessage);
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = Str::lower(trim((string) $validated['email']));
        $emailKey = 'admin-reset:email:' . sha1($email);

        if (RateLimiter::tooManyAttempts($emailKey, self::MAX_RESET_EMAIL_ATTEMPTS)) {
            return back()->with('success', $neutralMessage);
        }

        // Kirim tautan hanya jika akun terdaftar dan merupakan akun Admin (bukan peserta SIAPkerja).
        // Respons selalu dibuat netral untuk mencegah email enumeration.
        $user = User::where('email', $email)->first();
        if ($user && $user->roles()->where('name', '!=', 'user')->exists()) {
            RateLimiter::hit($emailKey, self::RESET_LOCKOUT_SECONDS);
            Password::sendResetLink(['email' => $email]);
        }

        return back()->with('success', $neutralMessage);
    }

    public function showResetForm(Request $request): Response|RedirectResponse
    {
        $email = trim((string) $request->query('email', ''));
        $token = (string) $request->query('token', '');

        if ($email === '' || $token === '' || ! $this->hasValidResetToken($email, $token)) {
            return redirect()->route('forgot-password')
                ->withErrors(['email' => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan baru.']);
        }

        return response()
            ->view('auth::auth.reset-password', [
                'token' => $token,
                'email' => $email,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = trim((string) $request->input('email'));
        $targetUser = User::where('email', $email)->first();

        if (! $targetUser || ! $targetUser->roles()->where('name', '!=', 'user')->exists()) {
            return back()->withErrors([
                'email' => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                // Cabut seluruh token SSO Passport aktif (mis. sesi IPK) demi keamanan
                if (class_exists(\Modules\SSO\Services\SsoTokenService::class)) {
                    app(\Modules\SSO\Services\SsoTokenService::class)->revokeAllForUser($user);
                }

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('admin.login')
                ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk kembali dengan kata sandi baru Anda.');
        }

        return back()->withErrors([
            'email' => match ($status) {
                Password::INVALID_TOKEN => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa.',
                default => 'Gagal mengatur ulang kata sandi. Silakan ajukan permintaan baru.',
            },
        ]);
    }

    private function hasValidResetToken(string $email, string $plainToken): bool
    {
        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $record || empty($record->token)) {
            return false;
        }

        $expireMinutes = (int) config('auth.passwords.users.expire', 60);
        if (! empty($record->created_at) && Carbon::parse($record->created_at)->addMinutes($expireMinutes)->isPast()) {
            return false;
        }

        return Hash::check($plainToken, (string) $record->token);
    }
}
