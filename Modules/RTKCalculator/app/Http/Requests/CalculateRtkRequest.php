<?php

namespace Modules\RTKCalculator\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateRtkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'raw' => ['required', 'array'],
            'params' => ['required', 'array'],
            'params.*' => ['nullable'],
            'params.thDasar' => ['required', 'integer'],
            'params.hA' => ['required', 'integer'],
            'params.hZ' => ['required', 'integer'],
            'params.pA' => ['required', 'integer'],
            'params.pZ' => ['required', 'integer'],
            'target' => ['nullable', 'array'],
        ];
    }
}
