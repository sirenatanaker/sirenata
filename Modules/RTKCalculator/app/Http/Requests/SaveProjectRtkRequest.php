<?php

namespace Modules\RTKCalculator\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveProjectRtkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_daerah' => ['required', 'string', 'max:100'],
            'hA' => ['required', 'integer'],
            'hZ' => ['required', 'integer'],
            'pA' => ['required', 'integer'],
            'pZ' => ['required', 'integer'],
            'jml_sheet' => ['nullable', 'integer', 'min:0'],
            'data' => ['required', 'string'],
            'expected_revision' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string', 'max:255'],
        ];
    }
}
