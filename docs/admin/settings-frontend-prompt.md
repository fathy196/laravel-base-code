# Admin Settings Management — Frontend Integration Guide

## 1. Context & Overview
This documentation provides complete guidance for frontend developers integrating the **Admin Settings API**. Admins can view, update individual key-value settings, bulk update settings, filter settings by group, or create/delete configuration keys.

## 2. API Endpoints Overview

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/admin/settings` | List all settings (supports `group`, `search`, `per_page`) | `Bearer Token (Admin)` |
| `GET` | `/api/v1/admin/settings/{key}` | Get single setting details by key | `Bearer Token (Admin)` |
| `POST` | `/api/v1/admin/settings` | Create a new setting key-value pair | `Bearer Token (Admin)` |
| `PUT` | `/api/v1/admin/settings/{key}` | Update an existing setting by key | `Bearer Token (Admin)` |
| `POST` | `/api/v1/admin/settings/bulk` | Bulk update multiple key-value pairs | `Bearer Token (Admin)` |
| `DELETE` | `/api/v1/admin/settings/{key}` | Delete a setting key | `Bearer Token (Admin)` |

---

## 3. Headers Required
```http
Authorization: Bearer <admin_jwt_token>
Accept: application/json
Accept-Language: ar | en
Content-Type: application/json
```

---

## 4. Query Parameters (List Endpoint)
- `group`: Filter by setting group (e.g. `general`, `contact`, `social`, `app_config`).
- `is_public`: `true` | `false`
- `search`: Search query string matching `key`, `value`, or `description`.
- `per_page`: `15` | `25` | `50` | `all`

---

## 5. Sample Payloads & Responses

### 5.1 Create Setting (`POST /api/v1/admin/settings`)
**Request Body:**
```json
{
  "key": "contact_email",
  "value": "support@alwathiqa.com",
  "type": "text",
  "group": "contact",
  "is_public": true,
  "description": "Primary support email address"
}
```

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Setting created successfully.",
  "data": {
    "id": 1,
    "key": "contact_email",
    "value": "support@alwathiqa.com",
    "type": "text",
    "group": "contact",
    "is_public": true,
    "description": "Primary support email address",
    "created_at": "2026-10-06 10:00:00",
    "updated_at": "2026-10-06 10:00:00"
  }
}
```

### 5.2 Bulk Update Settings (`POST /api/v1/admin/settings/bulk`)
**Request Body:**
```json
{
  "settings": [
    {
      "key": "contact_email",
      "value": "info@alwathiqa.com"
    },
    {
      "key": "contact_phone",
      "value": "+966500000000"
    }
  ]
}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Settings updated successfully.",
  "data": {
    "updated_count": 2
  }
}
```

---

## 6. UI Recommendations
- Use tabbed groups for settings (`General`, `Contact Info`, `App Config`).
- Provide instant save or a single "Save Changes" bulk update button for settings form.
