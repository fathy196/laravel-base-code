# Admin Static Pages Management — Frontend Integration Guide

## 1. Context & Overview
This documentation provides complete guidance for frontend developers integrating the **Admin Static Pages API** (Privacy Policy, About Us, Terms & Conditions, FAQs, How It Works, etc.). Admins can manage page key, main image, multilingual translations (`en` & `ar`), and appendable step items/sections with their own translations and icons/images.

## 2. API Endpoints Overview

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/admin/pages` | List all static pages | `Bearer Token (Admin)` |
| `GET` | `/api/v1/admin/pages/{id_or_key}` | Get single static page details with items & translations | `Bearer Token (Admin)` |
| `POST` | `/api/v1/admin/pages` | Create new static page with translations & items | `Bearer Token (Admin)` |
| `POST` | `/api/v1/admin/pages/{id}` | Update existing static page (Use `multipart/form-data` with `_method=PUT` if uploading file) | `Bearer Token (Admin)` |
| `PATCH` | `/api/v1/admin/pages/{id}/toggle` | Toggle active status of a page | `Bearer Token (Admin)` |
| `DELETE` | `/api/v1/admin/pages/{id}` | Delete a static page | `Bearer Token (Admin)` |

---

## 3. Headers Required
```http
Authorization: Bearer <admin_jwt_token>
Accept: application/json
Accept-Language: ar | en
```

---

## 4. Sample Request (Create Page with Items & Image)
**Content-Type:** `multipart/form-data`

| Form Key | Value / Example |
| :--- | :--- |
| `key` | `privacy-policy` |
| `is_active` | `1` |
| `sort_order` | `1` |
| `image` | `(file object)` |
| `translations[0][language_id]` | `1` (English ID) |
| `translations[0][title]` | `Privacy Policy` |
| `translations[0][description]` | `<p>Privacy Policy Content...</p>` |
| `translations[1][language_id]` | `2` (Arabic ID) |
| `translations[1][title]` | `سياسة الخصوصية` |
| `translations[1][description]` | `<p>محتوى سياسة الخصوصية...</p>` |
| `items[0][sort_order]` | `1` |
| `items[0][is_active]` | `1` |
| `items[0][translations][0][language_id]` | `1` |
| `items[0][translations][0][title]` | `Data Collection` |
| `items[0][translations][0][description]` | `We collect personal details...` |
| `items[0][translations][1][language_id]` | `2` |
| `items[0][translations][1][title]` | `جمع البيانات` |
| `items[0][translations][1][description]` | `نقوم بجمع البيانات الشخصية...` |

---

## 5. Success Response Structure
```json
{
  "success": true,
  "message": "Static page created successfully.",
  "data": {
    "id": 1,
    "key": "privacy-policy",
    "title": "Privacy Policy",
    "description": "<p>Privacy Policy Content...</p>",
    "is_active": true,
    "sort_order": 1,
    "image_url": "http://localhost:8000/storage/pages/sample.png",
    "items": [
      {
        "id": 1,
        "title": "Data Collection",
        "description": "We collect personal details...",
        "sort_order": 1,
        "is_active": true,
        "image_url": null
      }
    ],
    "translations": [
      {
        "language_id": 1,
        "language_code": "en",
        "title": "Privacy Policy",
        "description": "<p>Privacy Policy Content...</p>"
      },
      {
        "language_id": 2,
        "language_code": "ar",
        "title": "سياسة الخصوصية",
        "description": "<p>محتوى سياسة الخصوصية...</p>"
      }
    ]
  }
}
```
