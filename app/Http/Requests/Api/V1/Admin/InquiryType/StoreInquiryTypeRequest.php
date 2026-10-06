<?php

namespace App\Http\Requests\Api\V1\Admin\InquiryType;

use Illuminate\Foundation\Http\FormRequest;

class StoreInquiryTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => ['nullable', 'string', 'max:255', 'unique:inquiry_types,key'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],

            'translations' => ['required', 'array', 'min:1'],
            'translations.*.language_id' => ['required', 'exists:languages,id'],
            'translations.*.name' => ['required', 'string', 'max:255'],
        ];
    }
}
