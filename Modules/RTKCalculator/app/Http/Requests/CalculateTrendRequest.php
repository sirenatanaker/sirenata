<?php

namespace Modules\RTKCalculator\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateTrendRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pdrb_nilai' => ['required', 'array'],
            'dari' => ['required', 'integer'],
            'sampai' => ['required', 'integer'],
            'py' => ['required', 'array', 'min:1'],
            'th_dasar' => ['required', 'integer'],
        ];
    }
}
