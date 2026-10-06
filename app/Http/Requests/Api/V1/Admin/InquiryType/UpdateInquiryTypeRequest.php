<?php

namespace App\Http\Requests\Api\V1\Admin\InquiryType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInquiryTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'key' => ['nullable', 'string', 'max:255', 'unique:inquiry_types,key,'.$id],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],

            'translations' => ['sometimes', 'array', 'min:1'],
            'translations.*.language_id' => ['required_with:translations', 'exists:languages,id'],
            'translations.*.name' => ['required_with:translations', 'string', 'max:255'],
        ];
    }
}
