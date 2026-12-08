<?php

namespace Modules\Auth\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Http\Requests\RegisterRequest;
use Modules\Auth\Services\AuthService;
use Devrabiul\ToastMagic\Facades\ToastMagic;

class RegisterController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function register()
    {
        if (config('app.env') === 'local') {
            return response()
                ->view('auth::auth.register')
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        return redirect()
            ->route('siapkerja.redirect')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function store(RegisterRequest $request)
    {
        if (config('app.env') !== 'local') {
            return redirect()->route('siapkerja.redirect');
        }

        $validated = $request->validated();
        $user = $this->authService->register($validated);

        Auth::login($user);
        $request->session()->regenerate();

        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;
        session(['api_token' => $token]);

        ToastMagic::success('User registered successfully');
        /** @var User $authenticatedUser */
        $authenticatedUser = Auth::user();

        return redirect()->route($authenticatedUser->getRedirectRoute());
    }
}
