<?php

namespace App\Http\Requests\Api\V1\Admin\ContactMessage;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactMessageStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:pending,in_progress,closed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
