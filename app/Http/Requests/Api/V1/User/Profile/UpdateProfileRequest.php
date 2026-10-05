<?php

namespace App\Http\Requests\Api\V1\User\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['sometimes', 'string', Rule::unique('users', 'phone')->ignore($userId)],
            'national_id' => ['sometimes', 'string', Rule::unique('users', 'national_id')->ignore($userId)],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
        ];
    }
}
