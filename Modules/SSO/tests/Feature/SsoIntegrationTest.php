<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Modules\SSO\Models\SsoClient;
use Modules\SSO\Services\SsoClientService;
use Spatie\Permission\Models\Role;

uses(Tests\TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    foreach (['super-admin', 'admin-pusat', 'admin-province', 'user'] as $roleName) {
        Role::firstOrCreate(
            ['name' => $roleName, 'guard_name' => 'web'],
            ['uuid' => (string) Str::uuid()]
        );
    }
});

it('allows super admin to create, update, rotate secret, and toggle SSO client via GUI', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super-admin');

    $this->actingAs($superAdmin)
        ->get(route('super-admin.sso-clients.index'))
        ->assertOk()
        ->assertSee('Integrasi SSO Admin');

    $storeResponse = $this->actingAs($superAdmin)
        ->post(route('super-admin.sso-clients.store'), [
            'name' => 'IPK Kemnaker',
            'app_url' => 'https://ipk.kemnaker.go.id',
            'redirect_uris' => 'https://ipk.kemnaker.go.id/auth/sirenata/callback',
            'description' => 'Aplikasi Informasi Pasar Kerja',
            'roles_pusat' => 'admin-ipk-pusat',
            'roles_provinsi' => 'verifikator-ipk-provinsi',
            'roles_kabkota' => 'operator-ipk-kabkota',
            'auto_approve' => 1,
        ]);

    $storeResponse->assertRedirect(route('super-admin.sso-clients.index'))
        ->assertSessionHas('sso_revealed_credentials');

    $revealed = session('sso_revealed_credentials');
    expect($revealed['client_id'])->not->toBeEmpty()
        ->and($revealed['client_secret'])->not->toBeEmpty()
        ->and($revealed['name'])->toBe('IPK Kemnaker');

    $client = SsoClient::with('profile')->findOrFail($revealed['client_id']);
    expect($client->profile->rolesForScope('pusat'))->toBe(['admin-ipk-pusat'])
        ->and($client->profile->rolesForScope('provinsi'))->toBe(['verifikator-ipk-provinsi'])
        ->and($client->profile->rolesForScope('kabkota'))->toBe(['operator-ipk-kabkota'])
        ->and($client->skipsAuthorization($superAdmin, []))->toBeTrue();

    // Update client
    $this->actingAs($superAdmin)
        ->put(route('super-admin.sso-clients.update', $client->getKey()), [
            'name' => 'IPK Nasional',
            'app_url' => 'https://ipk.kemnaker.go.id',
            'redirect_uris' => "https://ipk.kemnaker.go.id/auth/sirenata/callback\nhttp://localhost:8001/auth/sirenata/callback",
            'available_roles' => 'admin-ipk-pusat, verifikator-ipk, operator-daerah',
            'auto_approve' => 1,
        ])
        ->assertRedirect(route('super-admin.sso-clients.index'));

    $client->refresh();
    expect($client->name)->toBe('IPK Nasional')
        ->and($client->redirect_uris)->toHaveCount(2);

    // Rotate secret
    $this->actingAs($superAdmin)
        ->post(route('super-admin.sso-clients.rotate-secret', $client->getKey()))
        ->assertRedirect(route('super-admin.sso-clients.index'))
        ->assertSessionHas('sso_revealed_credentials.action', 'rotated');

    // Toggle status (revoke then reactivate)
    $this->actingAs($superAdmin)
        ->patch(route('super-admin.sso-clients.toggle-status', $client->getKey()))
        ->assertRedirect(route('super-admin.sso-clients.index'));

    expect($client->fresh()->revoked)->toBeTrue();

    $this->actingAs($superAdmin)
        ->patch(route('super-admin.sso-clients.toggle-status', $client->getKey()))
        ->assertRedirect(route('super-admin.sso-clients.index'));

    expect($client->fresh()->revoked)->toBeFalse();
});

it('forbids non super-admin users from accessing SSO client management', function () {
    $adminPusat = User::factory()->create();
    $adminPusat->assignRole('admin-pusat');

    $this->actingAs($adminPusat)
        ->get(route('super-admin.sso-clients.index'))
        ->assertForbidden();
});

it('maps per-app admin roles and returns admin profile JSON on SSO API', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super-admin');

    $adminProv = User::factory()->create([
        'name' => 'Admin Jawa Barat',
        'email' => 'admin.jabar@kemnaker.go.id',
    ]);
    $adminProv->assignRole('admin-province');

    $unassignedAdmin = User::factory()->create();
    $unassignedAdmin->assignRole('admin-pusat');

    /** @var SsoClientService $service */
    $service = app(SsoClientService::class);
    $created = $service->createClient([
        'name' => 'IPK Kemnaker',
        'redirect_uris' => 'https://ipk.kemnaker.go.id/auth/sirenata/callback',
        'available_roles' => 'admin-ipk-pusat, verifikator-ipk',
        'auto_approve' => true,
    ], (string) $superAdmin->id);

    $client = $created['client'];

    // Assign role verifikator-ipk ke adminProv
    $this->actingAs($superAdmin)
        ->post(route('super-admin.sso-clients.roles.sync', $client->getKey()), [
            'user_id' => (string) $adminProv->id,
            'roles' => ['verifikator-ipk'],
            'is_active' => 1,
        ])
        ->assertRedirect();

    // Simulasi token Passport milik adminProv untuk client IPK
    Passport::actingAs($adminProv, [], 'sso');
    $adminProv->withAccessToken(new \Laravel\Passport\AccessToken([
        'oauth_client_id' => (string) $client->getKey(),
        'oauth_scopes' => ['*'],
    ]));

    $this->getJson('/api/sso/admin-profile')
        ->assertOk()
        ->assertJson([
            'id' => (string) $adminProv->id,
            'name' => 'Admin Jawa Barat',
            'email' => 'admin.jabar@kemnaker.go.id',
            'is_active' => true,
            'app_roles' => ['verifikator-ipk'],
        ]);

    // Admin lain yang belum diberi akses role aplikasi wajib ditolak (tidak auto-fallback ke role SIRENATA)
    Passport::actingAs($unassignedAdmin, [], 'sso');
    $unassignedAdmin->withAccessToken(new \Laravel\Passport\AccessToken([
        'oauth_client_id' => (string) $client->getKey(),
        'oauth_scopes' => ['*'],
    ]));

    $this->getJson('/api/sso/admin-profile')
        ->assertForbidden();
});

it('rejects regular non-admin users on SSO admin profile API', function () {
    $regularUser = User::factory()->create();
    $regularUser->assignRole('user');

    Passport::actingAs($regularUser, [], 'sso');

    $this->getJson('/api/sso/admin-profile')
        ->assertForbidden();
});

it('allows admin users to log in via dedicated /admin/login and blocks regular users', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('Masuk sebagai Admin');

    $regularUser = User::factory()->create([
        'email' => 'peserta@example.com',
        'password' => bcrypt('password123'),
    ]);
    $regularUser->assignRole('user');

    $this->post('/admin/login', [
        'email' => 'peserta@example.com',
        'password' => 'password123',
    ])->assertRedirect(route('admin.login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();

    $admin = User::factory()->create([
        'email' => 'admin.pusat@kemnaker.go.id',
        'password' => bcrypt('password123'),
    ]);
    $admin->assignRole('admin-pusat');

    $this->post('/admin/login', [
        'email' => 'admin.pusat@kemnaker.go.id',
        'password' => 'password123',
    ])->assertRedirect(route($admin->getRedirectRoute()));

    $this->assertAuthenticatedAs($admin);
});

it('redirects unauthenticated OAuth authorize requests to /admin/login', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super-admin');

    /** @var SsoClientService $service */
    $service = app(SsoClientService::class);
    $created = $service->createClient([
        'name' => 'IPK Kemnaker',
        'redirect_uris' => 'https://ipk.kemnaker.go.id/auth/sirenata/callback',
        'auto_approve' => true,
    ], (string) $superAdmin->id);

    $query = http_build_query([
        'client_id' => (string) $created['client']->getKey(),
        'redirect_uri' => 'https://ipk.kemnaker.go.id/auth/sirenata/callback',
        'response_type' => 'code',
        'state' => 'test-state-123',
    ]);

    $this->get('/oauth/authorize?' . $query)
        ->assertRedirect(route('admin.login'));
});

it('prevents provincial admin from being assigned pusat-only SSO roles', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super-admin');

    $adminProv = User::factory()->create();
    $adminProv->assignRole('admin-province');

    /** @var SsoClientService $service */
    $service = app(SsoClientService::class);
    $created = $service->createClient([
        'name' => 'IPK Kemnaker',
        'redirect_uris' => 'https://ipk.kemnaker.go.id/auth/sirenata/callback',
        'roles_pusat' => 'admin-ipk-pusat',
        'roles_provinsi' => 'verifikator-ipk-provinsi',
        'roles_kabkota' => 'operator-ipk-kabkota',
        'auto_approve' => true,
    ], (string) $superAdmin->id);

    $client = $created['client'];

    // Mencoba memasangkan role pusat + provinsi ke admin provinsi: role pusat harus tersaring keluar
    $this->actingAs($superAdmin)
        ->post(route('super-admin.sso-clients.roles.sync', $client->getKey()), [
            'user_id' => (string) $adminProv->id,
            'roles' => ['admin-ipk-pusat', 'verifikator-ipk-provinsi'],
            'is_active' => 1,
        ])
        ->assertRedirect();

    expect($service->resolveAppRolesForUser($adminProv, (string) $client->getKey()))
        ->toBe(['verifikator-ipk-provinsi']);
});

it('sends password reset link only to admin emails with neutral response and redirects to admin.login after reset', function () {
    \Illuminate\Support\Facades\Notification::fake();

    $admin = User::factory()->create([
        'email' => 'admin.reset@kemnaker.go.id',
        'password' => bcrypt('password-lama'),
    ]);
    $admin->assignRole('admin-pusat');

    $regularUser = User::factory()->create([
        'email' => 'peserta.biasa@example.com',
    ]);
    $regularUser->assignRole('user');

    // 1. Email tidak dikenal tetap mendapat pesan sukses netral (anti email enumeration)
    $this->post(route('password.email'), ['email' => 'tidak.ada@kemnaker.go.id'])
        ->assertRedirect()
        ->assertSessionHas('success');
    \Illuminate\Support\Facades\Notification::assertNothingSent();

    // 2. Email peserta (non-admin) juga mendapat pesan netral dan tidak dikirimi email reset
    $this->post(route('password.email'), ['email' => 'peserta.biasa@example.com'])
        ->assertRedirect()
        ->assertSessionHas('success');
    \Illuminate\Support\Facades\Notification::assertNothingSent();

    // 3. Email admin terdaftar menerima notifikasi reset dengan token valid
    $this->post(route('password.email'), ['email' => 'admin.reset@kemnaker.go.id'])
        ->assertRedirect()
        ->assertSessionHas('success');

    $capturedToken = null;
    \Illuminate\Support\Facades\Notification::assertSentTo(
        $admin,
        \Modules\Auth\Notifications\Auth\ResetPasswordNotification::class,
        function ($notification) use (&$capturedToken) {
            $capturedToken = $notification->token;

            return true;
        }
    );

    expect($capturedToken)->not->toBeEmpty();

    // 4. Token palsu ditolak di form reset
    $this->get(route('password.reset', ['token' => 'token-palsu', 'email' => 'admin.reset@kemnaker.go.id']))
        ->assertRedirect(route('forgot-password'));

    // 5. Token valid menampilkan form reset, lalu reset mengarahkan ke /admin/login
    $this->get(route('password.reset', ['token' => $capturedToken, 'email' => 'admin.reset@kemnaker.go.id']))
        ->assertOk()
        ->assertSee('Atur Ulang Kata Sandi');

    $this->post(route('password.update'), [
        'token' => $capturedToken,
        'email' => 'admin.reset@kemnaker.go.id',
        'password' => 'PasswordBaru123!',
        'password_confirmation' => 'PasswordBaru123!',
    ])->assertRedirect(route('admin.login'))
        ->assertSessionHas('success');

    expect(\Illuminate\Support\Facades\Hash::check('PasswordBaru123!', $admin->fresh()->password))->toBeTrue();
});

it('blocks bots via honeypot and locks out admin login after 5 failed attempts', function () {
    \Illuminate\Support\Facades\Notification::fake();

    $admin = User::factory()->create([
        'email' => 'admin.lockout@kemnaker.go.id',
        'password' => bcrypt('SecretAdmin123!'),
    ]);
    $admin->assignRole('admin-pusat');

    // 1. Honeypot pada login menolak permintaan bot walau kredensial benar
    $this->post('/admin/login', [
        'email' => 'admin.lockout@kemnaker.go.id',
        'password' => 'SecretAdmin123!',
        'website' => 'https://bot-spam.example',
    ])->assertRedirect(route('admin.login'))
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    // 2. Honeypot pada lupa kata sandi mengembalikan respons netral tanpa mengirim email
    $this->post(route('password.email'), [
        'email' => 'admin.lockout@kemnaker.go.id',
        'website' => 'https://bot-spam.example',
    ])->assertRedirect()
        ->assertSessionHas('success');
    \Illuminate\Support\Facades\Notification::assertNothingSent();

    // 3. Gagal login 5 kali berturut-turut memicu lockout sementara (percobaan ke-6 walau benar tetap ditolak)
    for ($i = 0; $i < 5; $i++) {
        $this->post('/admin/login', [
            'email' => 'admin.lockout@kemnaker.go.id',
            'password' => 'salah-' . $i,
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
    }

    $this->post('/admin/login', [
        'email' => 'admin.lockout@kemnaker.go.id',
        'password' => 'SecretAdmin123!',
    ])->assertRedirect(route('admin.login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
