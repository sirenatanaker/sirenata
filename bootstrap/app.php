<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Console\Scheduling\Schedule;
use Modules\RTK\Console\ExpireRTKCommand;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust semua reverse proxy (Nginx/Apache di server) agar X-Forwarded-Proto, 
        // X-Forwarded-For, dll terbaca dengan benar — mencegah InvalidStateException SSO
        $middleware->trustProxies(at: '*');

        // Arahkan tamu yang mengakses jalur OAuth SSO atau dashboard admin ke /admin/login
        $middleware->redirectGuestsTo(function (Request $request): string {
            if ($request->is('oauth/*')
                || $request->is('super-admin*')
                || $request->is('admin-pusat*')
                || $request->is('admin-province*')
                || $request->is('admin-kab-kota*')) {
                return route('admin.login');
            }

            return route('login');
        });

        // Pastikan pengguna yang sudah terautentikasi tidak pernah dipantulkan kembali
        // ke landing page ('/') oleh middleware guest (RedirectIfAuthenticated).
        $middleware->redirectUsersTo(function (Request $request): string {
            $user = $request->user();

            return $user ? route($user->getRedirectRoute()) : route('landingpage.index');
        });

        $middleware->web(append: [
            \App\Http\Middleware\AutoInvalidateSmartCache::class,
        ]);

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withSchedule(function (Schedule $schedule) {
        // $schedule->job(new SendPaymentReminderEmailJob())->everyMinute();
        // daily everyThreeMinutes
        // weekly
        $schedule->command(ExpireRTKCommand::class)->monthly();
    })
    ->create();
