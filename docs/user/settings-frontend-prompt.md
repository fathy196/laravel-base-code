# User Public Settings API — Frontend Integration Guide

## 1. Context & Overview
Provides public settings for client applications (Mobile App & Web App). Users can retrieve public settings or query a setting by key (e.g. `contact_phone`, `social_facebook`).

## 2. API Endpoints Overview

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/user/settings` | List all public settings (supports `group`, `per_page`) | `None (Public)` |
| `GET` | `/api/v1/user/settings/{key}` | Get single setting by key | `None (Public)` |

---

## 3. Headers Required
```http
Accept: application/json
Accept-Language: ar | en
```

---

## 4. Response Example (`GET /api/v1/user/settings/contact_email`)
```json
{
  "success": true,
  "message": "Settings retrieved successfully.",
  "data": {
    "key": "contact_email",
    "value": "info@alwathiqa.com",
    "type": "text",
    "group": "contact"
  }
}
```
