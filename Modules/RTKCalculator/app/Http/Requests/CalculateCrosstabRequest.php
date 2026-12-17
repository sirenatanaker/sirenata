<?php

namespace Modules\RTKCalculator\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateCrosstabRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'baris' => ['required', 'array', 'min:1'],
            'kolom' => ['required', 'array', 'min:2'],
            'opsi' => ['nullable', 'array'],
            'auto_penyetabil' => ['nullable', 'boolean'],
        ];
    }
}
