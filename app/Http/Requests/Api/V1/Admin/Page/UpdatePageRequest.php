<?php

namespace App\Http\Requests\Api\V1\Admin\Page;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pageId = $this->route('id');

        return [
            'key' => ['sometimes', 'string', 'max:255', 'alpha_dash', 'unique:pages,key,'.$pageId],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp,svg', 'max:5120'],

            'translations' => ['sometimes', 'array', 'min:1'],
            'translations.*.language_id' => ['required_with:translations', 'exists:languages,id'],
            'translations.*.title' => ['required_with:translations', 'string', 'max:255'],
            'translations.*.description' => ['nullable', 'string'],
            'translations.*.meta_title' => ['nullable', 'string', 'max:255'],
            'translations.*.meta_description' => ['nullable', 'string'],

            'items' => ['nullable', 'array'],
            'items.*.id' => ['nullable', 'exists:page_items,id'],
            'items.*.sort_order' => ['sometimes', 'integer'],
            'items.*.is_active' => ['sometimes', 'boolean'],
            'items.*.image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp,svg', 'max:5120'],
            'items.*.translations' => ['required_with:items', 'array', 'min:1'],
            'items.*.translations.*.language_id' => ['required', 'exists:languages,id'],
            'items.*.translations.*.title' => ['required', 'string', 'max:255'],
            'items.*.translations.*.description' => ['nullable', 'string'],
        ];
    }
}
