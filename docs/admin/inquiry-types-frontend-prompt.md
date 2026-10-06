# Admin Inquiry Types Management — Frontend Integration Guide

## 1. Context & Overview
Allows Admins to manage inquiry categories/types used in the Contact Us dropdown form. Supports multilingual titles (`en` & `ar`), custom key, sorting, and active status toggling.

## 2. API Endpoints Overview

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/admin/inquiry-types` | List all inquiry types (supports `search`, `is_active`, `per_page`) | `Bearer Token (Admin)` |
| `GET` | `/api/v1/admin/inquiry-types/{id}` | Get single inquiry type with translations | `Bearer Token (Admin)` |
| `POST` | `/api/v1/admin/inquiry-types` | Create a new inquiry type with translations | `Bearer Token (Admin)` |
| `PUT` | `/api/v1/admin/inquiry-types/{id}` | Update an existing inquiry type | `Bearer Token (Admin)` |
| `PATCH` | `/api/v1/admin/inquiry-types/{id}/toggle` | Toggle active status of inquiry type | `Bearer Token (Admin)` |
| `DELETE` | `/api/v1/admin/inquiry-types/{id}` | Delete an inquiry type | `Bearer Token (Admin)` |

---

## 3. Create Inquiry Type Request (`POST /api/v1/admin/inquiry-types`)
```json
{
  "key": "insurance_request",
  "is_active": true,
  "sort_order": 1,
  "translations": [
    {
      "language_id": 1,
      "name": "Insurance Request"
    },
    {
      "language_id": 2,
      "name": "طلب تأمين"
    }
  ]
}
```
