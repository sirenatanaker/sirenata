<?php

namespace Modules\SSO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSsoClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super-admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'app_url' => ['nullable', 'url', 'max:255'],
            'redirect_uris' => ['required', 'string', function (string $attribute, mixed $value, \Closure $fail): void {
                $uris = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $value) ?: [])));
                if (empty($uris)) {
                    $fail('Minimal satu Redirect URI wajib diisi.');

                    return;
                }
                foreach ($uris as $uri) {
                    if (! filter_var($uri, FILTER_VALIDATE_URL)) {
                        $fail("Format Redirect URI tidak valid: {$uri}");

                        return;
                    }
                }
            }],
            'description' => ['nullable', 'string', 'max:500'],
            'available_roles' => ['nullable', 'string', 'max:1000'],
            'auto_approve' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama aplikasi wajib diisi.',
            'redirect_uris.required' => 'Redirect URI wajib diisi.',
            'app_url.url' => 'URL aplikasi harus berupa alamat URL yang valid (diawali https:// atau http://).',
        ];
    }
}
