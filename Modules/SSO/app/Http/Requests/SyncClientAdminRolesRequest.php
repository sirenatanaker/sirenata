<?php

namespace Modules\SSO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncClientAdminRolesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super-admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'string', 'exists:users,id'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
