# User Static Pages API — Frontend Integration Guide

## 1. Context & Overview
Client API to fetch active static pages (Privacy Policy, About Us, Terms & Conditions, FAQs, etc.) localized automatically based on the `Accept-Language` request header (`ar` or `en`).

## 2. API Endpoints Overview

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/user/pages` | List all active static pages | `None (Public)` |
| `GET` | `/api/v1/user/pages/{key}` | Fetch static page by unique key (e.g. `privacy-policy`, `about-us`, `terms-conditions`) | `None (Public)` |

---

## 3. Headers Required
```http
Accept: application/json
Accept-Language: ar | en
```

---

## 4. Response Example (`GET /api/v1/user/pages/privacy-policy`)
```json
{
  "success": true,
  "message": "Static pages retrieved successfully.",
  "data": {
    "key": "privacy-policy",
    "title": "Privacy Policy",
    "description": "<p>Full localized privacy policy content...</p>",
    "meta_title": "Privacy Policy - Example App",
    "meta_description": "Our official privacy policy statement",
    "image_url": "http://localhost:8000/storage/pages/privacy.png",
    "items": [
      {
        "id": 1,
        "title": "Section 1: Data Collection",
        "description": "We collect essential account details...",
        "sort_order": 1,
        "image_url": null
      },
      {
        "id": 2,
        "title": "Section 2: Usage of Data",
        "description": "Information is used solely to provide services...",
        "sort_order": 2,
        "image_url": null
      }
    ]
  }
}
```
