<?php

namespace Modules\RTKCalculator\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRtkCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:2000'],
            'indicator_id' => ['nullable', 'string', 'max:40'],
            'characteristic_id' => ['nullable', 'string', 'max:40'],
            'table_code' => ['nullable', 'string', 'max:32'],
            'row_label' => ['nullable', 'string', 'max:180'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'parent_id' => ['nullable', 'integer'],
        ];
    }
}
