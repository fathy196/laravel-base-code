# Admin Authentication Frontend Integration Prompt

You are tasked with building the **Admin Authentication Screen & State Management** (Login, Token Handling, Logout, and Token Refresh) for the administrative dashboard.

---

## 1. Actor & Context
- **Actor**: `Admin` (Dashboard Administrator)
- **Role/Permissions**: System Administrator with administrative privileges
- **Flow**:
  1. The administrator enters their `email` and `password`.
  2. On success, the API returns a JWT `access_token`, `expires_in`, and the authenticated `admin` object.
  3. Store the token securely (e.g. secure cookie or local storage) and attach it to subsequent requests.
  4. Provide a logout function that invalidates the session both locally and on the server.
  5. Provide a token refresh mechanism before expiration.

---

## 2. Endpoints Specification

| Action | Method | Full Endpoint | Auth Required | Headers |
|---|---|---|---|---|
| **Login** | `POST` | `/api/v1/admin/auth/login` | None | `Accept: application/json`, `Accept-Language: ar \| en` |
| **Logout** | `POST` | `/api/v1/admin/auth/logout` | `Bearer <token>` | `Authorization: Bearer <token>`, `Accept: application/json`, `Accept-Language: ar \| en` |
| **Refresh Token** | `POST` | `/api/v1/admin/auth/refresh` | `Bearer <token>` | `Authorization: Bearer <token>`, `Accept: application/json`, `Accept-Language: ar \| en` |

---

## 3. Headers Required
```http
Accept: application/json
Content-Type: application/json
Accept-Language: ar # or en
Authorization: Bearer <token> # For authenticated routes
```

---

## 4. Request Payloads & Validation Rules

### `POST /api/v1/admin/auth/login`
```json
{
  "email": "admin@example.com",
  "password": "password123"
}
```

| Field | Type | Required | Constraints | Description |
|---|---|---|---|---|
| `email` | string | Yes | Valid email format | Registered admin email |
| `password` | string | Yes | Min 6 characters | Admin account password |

---

## 5. API Response Contracts

### 5.1 Login Success (HTTP 200)
```json
{
  "success": true,
  "message": "Logged in successfully.",
  "data": {
    "admin": {
      "id": 1,
      "name": "Super Admin",
      "email": "admin@example.com",
      "is_active": true,
      "created_at": "2026-10-04T10:00:00.000000Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

### 5.2 Logout Success (HTTP 200)
```json
{
  "success": true,
  "message": "Logged out successfully.",
  "data": null
}
```

### 5.3 Refresh Token Success (HTTP 200)
```json
{
  "success": true,
  "message": "Token refreshed successfully.",
  "data": {
    "admin": {
      "id": 1,
      "name": "Super Admin",
      "email": "admin@example.com",
      "is_active": true,
      "created_at": "2026-10-04T10:00:00.000000Z"
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.new...",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

### 5.4 Validation Error (HTTP 422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": [
      "These credentials do not match our records."
    ]
  }
}
```

### 5.5 Inactive Account Error (HTTP 422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": [
      "Your account has been deactivated. Please contact support."
    ]
  }
}
```

### 5.6 Unauthenticated / Expired Token (HTTP 401)
```json
{
  "success": false,
  "message": "Unauthorized"
}
```

---

## 6. Frontend UI & State Handling Guidance

1. **State Management**:
   - Store `access_token` and `admin` state in a secure client store (e.g. Pinia, Redux, Zustand).
   - Configure an HTTP interceptor (e.g. Axios) to automatically append `Authorization: Bearer <token>` and `Accept-Language: <currentLocale>`.
2. **Form Interaction**:
   - Disable the submit button and show a spinner while authentication is in progress.
   - Map field-specific errors returned under `errors` to their respective inputs (`email`, `password`).
   - If `success === false` without field errors, display a top toast or alert banner with `message`.
3. **Automatic Token Expiry & Interception**:
   - When a 401 response is caught by the Axios interceptor on protected routes, attempt a refresh via `/api/v1/admin/auth/refresh`. If refresh fails, clear auth state and redirect to `/login`.
