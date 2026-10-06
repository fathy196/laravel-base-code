<?php

namespace App\Services\User\ContactMessage;

use App\Models\ContactMessage;
use App\Models\InquiryType;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactMessageService
{
    public function submit(array $data, ?User $user = null): ContactMessage
    {
        $inquiryTypeObj = null;
        if (! empty($data['inquiry_type_id'])) {
            $inquiryTypeObj = InquiryType::find($data['inquiry_type_id']);
        }

        $payload = [
            'user_id' => $user?->id,
            'name' => $data['name'] ?? $user?->name,
            'phone' => $data['phone'] ?? $user?->phone,
            'email' => $data['email'] ?? $user?->email,
            'inquiry_type_id' => $data['inquiry_type_id'] ?? null,
            'inquiry_type' => $inquiryTypeObj?->getNameByLocale() ?? ($data['inquiry_type'] ?? 'general'),
            'order_number' => $data['order_number'] ?? null,
            'message' => $data['message'],
            'status' => 'pending',
        ];

        return ContactMessage::create($payload);
    }

    public function listForUser(int $userId, int|string $perPage = 15): LengthAwarePaginator
    {
        $query = ContactMessage::where('user_id', $userId)->with('inquiryType.translations');

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->latest('id')->paginate($perPageCount);
    }
}
