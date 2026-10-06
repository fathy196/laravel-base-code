# Admin Contact Messages / Support Tickets Management — Frontend Integration Guide

## 1. Context & Overview
Provides administrative endpoints to view, search, filter, update status (`pending`, `in_progress`, `closed`), and delete submitted contact messages & support tickets.

## 2. API Endpoints Overview

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/admin/contact-messages` | List paginated contact messages (supports filters) | `Bearer Token (Admin)` |
| `GET` | `/api/v1/admin/contact-messages/{id}` | Get single contact message details | `Bearer Token (Admin)` |
| `PATCH` | `/api/v1/admin/contact-messages/{id}/status` | Update message status (`pending`, `in_progress`, `closed`) and add notes | `Bearer Token (Admin)` |
| `DELETE` | `/api/v1/admin/contact-messages/{id}` | Delete a contact message | `Bearer Token (Admin)` |

---

## 3. Query Parameters (`GET /api/v1/admin/contact-messages`)
- `status`: `pending` | `in_progress` | `closed`
- `inquiry_type`: e.g. `insurance_request`, `general`, `complaint`, `technical_support`
- `search`: Search term matching `name`, `phone`, `order_number`, or `message`
- `per_page`: `15` | `25` | `50` | `all`

---

## 4. Update Status Payload (`PATCH /api/v1/admin/contact-messages/{id}/status`)
```json
{
  "status": "closed",
  "admin_notes": "Issue resolved and customer contacted via phone."
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Contact message status updated successfully.",
  "data": {
    "id": 1,
    "user_id": 5,
    "user_name": "Ahmed Ali",
    "name": "Ahmed Ali",
    "phone": "0501234567",
    "email": "ahmed@example.com",
    "inquiry_type": "insurance_request",
    "order_number": "ORD-9921",
    "message": "I would like to inquire about medical insurance plans.",
    "status": "closed",
    "admin_notes": "Issue resolved and customer contacted via phone.",
    "replied_at": "2026-10-06 12:00:00",
    "created_at": "2026-10-06 11:30:00",
    "updated_at": "2026-10-06 12:00:00"
  }
}
```
