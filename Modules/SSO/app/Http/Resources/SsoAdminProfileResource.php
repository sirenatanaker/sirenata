<?php

namespace Modules\SSO\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SsoAdminProfileResource extends JsonResource
{
    /**
     * @param  array<int, string>  $appRoles
     */
    public function __construct($resource, private array $appRoles = [])
    {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        $scope = $this->scopeArea;

        return [
            'id' => (string) $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => true,
            'sirenata_roles' => $this->getRoleNames()->values()->all(),
            'app_roles' => $this->appRoles,
            'scope_area' => [
                'province_code' => $scope?->province_code,
                'province_name' => $scope?->province?->name,
                'regency_code' => $scope?->regency_code,
                'regency_name' => $scope?->regency?->name,
            ],
        ];
    }
}
