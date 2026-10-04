# Admin Profile Frontend Integration Prompt

You are tasked with building the **Admin Profile Management Screen** (View Profile and Update Profile) for the administrative dashboard.

---

## 1. Actor & Context
- **Actor**: `Admin`
- **Role/Permissions**: Requires active JWT token on the `admin` guard.
- **Flow**:
  1. On page mount, fetch profile data via `GET /api/v1/admin/profile`.
  2. Populate the form inputs with `name` and `email`.
  3. Allow updating `name`, `email`, and optionally changing `password` (with confirmation).
  4. Submit updates via `PUT /api/v1/admin/profile`.
  5. Reflect updated data in the UI and show a success notification toast.

---

## 2. Endpoints Specification

| Action | Method | Full Endpoint | Auth Required | Headers |
|---|---|---|---|---|
| **Get Profile** | `GET` | `/api/v1/admin/profile` | `Bearer <token>` | `Authorization: Bearer <token>`, `Accept: application/json`, `Accept-Language: ar \| en` |
| **Update Profile** | `PUT` | `/api/v1/admin/profile` | `Bearer <token>` | `Authorization: Bearer <token>`, `Accept: application/json`, `Accept-Language: ar \| en` |

---

## 3. Headers Required
```http
Accept: application/json
Content-Type: application/json
Accept-Language: ar # or en
Authorization: Bearer <token>
```

---

## 4. Request Payloads & Validation Rules

### `PUT /api/v1/admin/profile`
```json
{
  "name": "Super Admin Updated",
  "email": "admin.new@example.com",
  "password": "newSecurePassword123",
  "password_confirmation": "newSecurePassword123"
}
```

| Field | Type | Required | Constraints | Description |
|---|---|---|---|---|
| `name` | string | Yes | Max 255 chars | Full name of the administrator |
| `email` | string | Yes | Email format, unique in `admins` | Email address (can be same as current) |
| `password` | string | Optional | Min 8 chars, confirmed | New password (leave blank to keep unchanged) |
| `password_confirmation` | string | Required if password provided | Must match `password` | Password confirmation |

---

## 5. API Response Contracts

### 5.1 Get Profile Success (HTTP 200)
```json
{
  "success": true,
  "message": "Profile retrieved successfully.",
  "data": {
    "id": 1,
    "name": "Super Admin",
    "email": "admin@example.com",
    "is_active": true,
    "created_at": "2026-10-04T10:00:00.000000Z"
  }
}
```

### 5.2 Update Profile Success (HTTP 200)
```json
{
  "success": true,
  "message": "Profile updated successfully.",
  "data": {
    "id": 1,
    "name": "Super Admin Updated",
    "email": "admin.new@example.com",
    "is_active": true,
    "created_at": "2026-10-04T10:00:00.000000Z"
  }
}
```

### 5.3 Validation Error (HTTP 422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": [
      "The email has already been taken."
    ],
    "password": [
      "The password field confirmation does not match."
    ]
  }
}
```

### 5.4 Unauthenticated (HTTP 401)
```json
{
  "success": false,
  "message": "Unauthorized"
}
```

---

## 6. Frontend UI & State Handling Guidance

1. **Profile Form**:
   - Split into two visual cards/sections:
     - **Personal Details**: `name` and `email`.
     - **Security / Password**: `password` and `password_confirmation` with a visibility toggle icon.
2. **Loading & Feedback**:
   - Display a skeleton loader while initial profile data is being loaded.
   - Show inline validation error messages beneath inputs when 422 errors return.
   - Display a floating green toast alert upon receiving `200` with the API's localized `message`.
