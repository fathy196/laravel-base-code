# User Contact Us / Support Messages — Frontend Integration Guide

## 1. Context & Overview
Allows visitors (Guests) and logged-in users (Auth Users) to submit support tickets and contact messages matching the UI design specifications.

## 2. API Endpoints Overview

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/user/contact-messages` | Submit a new contact message / support ticket | `Optional` (Guest or Auth) |
| `GET` | `/api/v1/user/contact-messages` | List user's submitted contact messages / tickets | `Bearer Token (User)` |

---

## 3. Form Specifications & Fields

### Scenario A: Guest User (Unauthenticated Form)
- `name` (string, required): Full Name
- `phone` (string, required): Phone Number
- `email` (string, optional): Email Address
- `inquiry_type` (string, required): Type of Inquiry (e.g., `insurance_request`, `general`, `complaint`, `technical_support`)
- `order_number` (string, optional): Related Order / Policy Number
- `message` (string, required): Message Details

### Scenario B: Authenticated User (Support Ticket Form)
- `Authorization: Bearer <user_jwt_token>` header sent.
- `inquiry_type` (string, required): Subject / Inquiry Category
- `order_number` (string, optional): Related Order / Policy Number
- `message` (string, required): Detailed Inquiry
- *Note*: `name` and `phone` are automatically derived from user profile, but can be provided to override.

---

## 4. Sample Requests & Responses

### 4.1 Submit Message as Guest
**Request (`POST /api/v1/user/contact-messages`):**
```json
{
  "name": "Ahmed Ali",
  "phone": "0501234567",
  "inquiry_type": "insurance_request",
  "order_number": "ORD-9921",
  "message": "I would like to inquire about medical insurance plans."
}
```

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Your message has been submitted successfully. We will get back to you soon.",
  "data": {
    "id": 1,
    "name": "Ahmed Ali",
    "phone": "0501234567",
    "email": null,
    "inquiry_type": "insurance_request",
    "order_number": "ORD-9921",
    "message": "I would like to inquire about medical insurance plans.",
    "status": "pending",
    "created_at": "2026-10-06 11:30:00"
  }
}
```

### 4.2 Submit Message as Authenticated User
**Header:** `Authorization: Bearer <user_token>`

**Request (`POST /api/v1/user/contact-messages`):**
```json
{
  "inquiry_type": "technical_support",
  "order_number": "ORD-5512",
  "message": "I cannot download my policy PDF document."
}
```

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Your message has been submitted successfully. We will get back to you soon.",
  "data": {
    "id": 2,
    "name": "Logged User Name",
    "phone": "0559998877",
    "email": "user@example.com",
    "inquiry_type": "technical_support",
    "order_number": "ORD-5512",
    "message": "I cannot download my policy PDF document.",
    "status": "pending",
    "created_at": "2026-10-06 11:35:00"
  }
}
```
