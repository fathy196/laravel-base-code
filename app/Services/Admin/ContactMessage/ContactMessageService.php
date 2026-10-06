<?php

namespace App\Services\Admin\ContactMessage;

use App\Models\ContactMessage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactMessageService
{
    public function list(array $filters = [], int|string $perPage = 15): LengthAwarePaginator
    {
        $query = ContactMessage::query()->with(['user', 'inquiryType.translations']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['inquiry_type_id'])) {
            $query->where('inquiry_type_id', $filters['inquiry_type_id']);
        }

        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('order_number', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->latest('id')->paginate($perPageCount);
    }

    public function findById(int $id): ContactMessage
    {
        return ContactMessage::with(['user', 'inquiryType.translations'])->findOrFail($id);
    }

    public function updateStatus(int $id, string $status, ?string $adminNotes = null): ContactMessage
    {
        $message = $this->findById($id);

        $updateData = [
            'status' => $status,
            'admin_notes' => $adminNotes ?? $message->admin_notes,
        ];

        if ($status === 'closed' && ! $message->replied_at) {
            $updateData['replied_at'] = now();
        }

        $message->update($updateData);

        return $message->fresh(['user', 'inquiryType.translations']);
    }

    public function delete(int $id): bool
    {
        $message = $this->findById($id);

        return (bool) $message->delete();
    }
}
