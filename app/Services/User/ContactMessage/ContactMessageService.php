<?php

namespace App\Services\User\ContactMessage;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactMessageService
{
    public function submit(array $data, ?User $user = null): ContactMessage
    {
        $payload = [
            'user_id' => $user?->id,
            'name' => $data['name'] ?? $user?->name,
            'phone' => $data['phone'] ?? $user?->phone,
            'email' => $data['email'] ?? $user?->email,
            'inquiry_type' => $data['inquiry_type'],
            'order_number' => $data['order_number'] ?? null,
            'message' => $data['message'],
            'status' => 'pending',
        ];

        return ContactMessage::create($payload);
    }

    public function listForUser(int $userId, int|string $perPage = 15): LengthAwarePaginator
    {
        $query = ContactMessage::where('user_id', $userId);

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->latest('id')->paginate($perPageCount);
    }
}
