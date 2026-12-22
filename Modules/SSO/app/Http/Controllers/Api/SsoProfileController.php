<?php

namespace Modules\SSO\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\SSO\Http\Resources\SsoAdminProfileResource;
use Modules\SSO\Services\SsoClientService;

class SsoProfileController extends Controller
{
    public function __construct(
        private SsoClientService $ssoClientService
    ) {}

    /**
     * Endpoint profil admin yang dipanggil aplikasi client (mis. IPK)
     * setelah menukar authorization code menjadi access token OAuth2.
     */
    public function profile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sso');
        $user->loadMissing(['roles', 'scopeArea.province', 'scopeArea.regency']);

        $accessToken = $user->currentAccessToken();
        $rawClientId = $accessToken?->oauth_client_id
            ?? ($accessToken instanceof \Laravel\Passport\Token ? $accessToken->client_id : null)
            ?? $user->token()?->client_id;
        $clientId = $rawClientId ? (string) $rawClientId : null;
        $appRoles = $this->ssoClientService->resolveAppRolesForUser($user, $clientId);

        if (empty($appRoles)) {
            return response()->json([
                'message' => 'Akun ini belum memiliki hak akses role untuk aplikasi tersebut.',
            ], 403);
        }

        return response()->json(
            (new SsoAdminProfileResource($user, $appRoles))->toArray($request)
        );
    }
}
