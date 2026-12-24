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
            'roles_pusat' => ['nullable', 'string', 'max:1000'],
            'roles_provinsi' => ['nullable', 'string', 'max:1000'],
            'roles_kabkota' => ['nullable', 'string', 'max:1000'],
            'roles_all' => ['nullable', 'string', 'max:1000'],
            'available_roles' => ['nullable', 'string', 'max:1000'],
            'auto_approve' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $combined = implode(',', array_filter([
                (string) $this->input('roles_pusat', ''),
                (string) $this->input('roles_provinsi', ''),
                (string) $this->input('roles_kabkota', ''),
                (string) $this->input('roles_all', ''),
                (string) $this->input('available_roles', ''),
            ]));

            $roles = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $combined) ?: [])));

            if (empty($roles)) {
                $validator->errors()->add(
                    'roles_pusat',
                    'Minimal satu role aplikasi wajib diisi pada salah satu tingkatan (Pusat, Provinsi, Kab/Kota, atau Lintas Tingkatan).'
                );
            }
        });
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
