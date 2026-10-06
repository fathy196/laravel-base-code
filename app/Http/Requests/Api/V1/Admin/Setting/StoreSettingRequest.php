<?php

namespace App\Http\Requests\Api\V1\Admin\Setting;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:255', 'unique:settings,key'],
            'value' => ['nullable', 'string'],
            'type' => ['sometimes', 'string', 'in:text,boolean,json,image,number'],
            'group' => ['sometimes', 'string', 'max:100'],
            'is_public' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
