<?php

namespace Modules\SSO\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\SSO\Http\Requests\StoreSsoClientRequest;
use Modules\SSO\Http\Requests\SyncClientAdminRolesRequest;
use Modules\SSO\Http\Requests\UpdateSsoClientRequest;
use Modules\SSO\Models\SsoClient;
use Modules\SSO\Services\SsoClientService;

class SsoClientController extends Controller
{
    public function __construct(
        private SsoClientService $ssoClientService
    ) {}

    public function index(Request $request): View
    {
        $clients = $this->ssoClientService->paginateClients($request->only(['search', 'status', 'per_page']));

        return view('sso::super-admin.clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('sso::super-admin.clients.create');
    }

    public function store(StoreSsoClientRequest $request): RedirectResponse
    {
        $result = $this->ssoClientService->createClient($request->validated(), (string) $request->user()?->id);

        ToastMagic::success('Aplikasi SSO berhasil didaftarkan.');

        return redirect()
            ->route('super-admin.sso-clients.index')
            ->with('sso_revealed_credentials', [
                'action' => 'created',
                'name' => $result['client']->name,
                'client_id' => (string) $result['client']->getKey(),
                'client_secret' => $result['plain_secret'],
                'redirect_uri' => $result['client']->primaryRedirectUri(),
            ]);
    }

    public function edit(SsoClient $ssoClient): View
    {
        $ssoClient->load('profile');

        return view('sso::super-admin.clients.edit', ['client' => $ssoClient]);
    }

    public function update(UpdateSsoClientRequest $request, SsoClient $ssoClient): RedirectResponse
    {
        $this->ssoClientService->updateClient($ssoClient, $request->validated());

        ToastMagic::success('Pengaturan aplikasi SSO berhasil diperbarui.');

        return redirect()->route('super-admin.sso-clients.index');
    }

    public function rotateSecret(SsoClient $ssoClient): RedirectResponse
    {
        $plainSecret = $this->ssoClientService->rotateSecret($ssoClient);

        ToastMagic::success('Client Secret baru berhasil dibuat.');

        return redirect()
            ->route('super-admin.sso-clients.index')
            ->with('sso_revealed_credentials', [
                'action' => 'rotated',
                'name' => $ssoClient->name,
                'client_id' => (string) $ssoClient->getKey(),
                'client_secret' => $plainSecret,
                'redirect_uri' => $ssoClient->primaryRedirectUri(),
            ]);
    }

    public function toggleStatus(SsoClient $ssoClient): RedirectResponse
    {
        $isNowActive = $this->ssoClientService->toggleStatus($ssoClient);

        ToastMagic::success($isNowActive
            ? 'Aplikasi SSO berhasil diaktifkan kembali.'
            : 'Aplikasi SSO dinonaktifkan dan seluruh token aktifnya telah dicabut.');

        return redirect()->route('super-admin.sso-clients.index');
    }

    public function roles(Request $request, SsoClient $ssoClient): View
    {
        $ssoClient->load('profile');
        $adminRows = $this->ssoClientService->getAdminUsersForClient($ssoClient, $request->string('search')->toString());

        return view('sso::super-admin.clients.roles', [
            'client' => $ssoClient,
            'adminRows' => $adminRows,
        ]);
    }

    public function syncUserRoles(SyncClientAdminRolesRequest $request, SsoClient $ssoClient): RedirectResponse
    {
        $data = $request->validated();
        $user = User::findOrFail($data['user_id']);

        $this->ssoClientService->syncUserRolesForClient(
            client: $ssoClient,
            user: $user,
            roles: $data['roles'] ?? [],
            isActive: (bool) ($data['is_active'] ?? false),
        );

        ToastMagic::success("Akses role {$user->name} pada {$ssoClient->name} berhasil diperbarui.");

        return redirect()->route('super-admin.sso-clients.roles', [
            'ssoClient' => $ssoClient->getKey(),
            'search' => $request->input('search'),
        ]);
    }
}
