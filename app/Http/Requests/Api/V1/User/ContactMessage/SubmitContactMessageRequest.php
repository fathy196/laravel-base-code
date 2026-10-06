<?php

namespace App\Http\Requests\Api\V1\User\ContactMessage;

use Illuminate\Foundation\Http\FormRequest;

class SubmitContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isAuth = auth('api')->check();

        return [
            'name' => [$isAuth ? 'nullable' : 'required', 'string', 'max:255'],
            'phone' => [$isAuth ? 'nullable' : 'required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'inquiry_type_id' => ['required', 'exists:inquiry_types,id'],
            'inquiry_type' => ['nullable', 'string', 'max:100'],
            'order_number' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }
}
