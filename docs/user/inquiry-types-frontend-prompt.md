# User Inquiry Types List API — Frontend Integration Guide

## 1. Context & Overview
Public endpoint to retrieve the list of active inquiry types to populate dropdown menus on the Contact Us / Support forms.

## 2. API Endpoint

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/user/inquiry-types` | Fetch list of active inquiry types localized | `None (Public)` |

---

## 3. Headers Required
```http
Accept: application/json
Accept-Language: ar | en
```

---

## 4. Response Example (`GET /api/v1/user/inquiry-types`)
```json
{
  "success": true,
  "message": "Inquiry types retrieved successfully.",
  "data": [
    {
      "id": 1,
      "key": "general_inquiry",
      "name": "استفسار عام"
    },
    {
      "id": 2,
      "key": "technical_support",
      "name": "الدعم الفني"
    },
    {
      "id": 3,
      "key": "complaint",
      "name": "شكوى"
    },
    {
      "id": 4,
      "key": "payment_invoice",
      "name": "دفعة أو فاتورة"
    },
    {
      "id": 5,
      "key": "account_data",
      "name": "الحساب والبيانات"
    }
  ]
}
```
