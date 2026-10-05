# User Auth & Profile Integration Prompt

## Persona & User Journey
Actor: `User` (Client app using JWT auth guard `api`).
The user registers using `national_id`, `name`, `email`, `phone`, and `password`. An initial 4-digit OTP (`1111`, valid for 1 minute) is issued. The user verifies the phone via OTP to receive their JWT bearer token. Login requires `national_id` + `password`. Authenticated users can retrieve and update their profile.

## Headers Required
- `Authorization: Bearer <token>` (on protected routes)
- `Accept: application/json`
- `Accept-Language: ar | en`

## Endpoints

| Method | Endpoint | Description | Auth Required | Body Params |
| --- | --- | --- | --- | --- |
| POST | `/api/v1/user/auth/register` | Register new user | Public | `national_id`, `name`, `email`, `phone`, `password` |
| POST | `/api/v1/user/auth/verify-otp` | Verify registration OTP | Public | `phone`, `code` (`1111`) |
| POST | `/api/v1/user/auth/resend-otp` | Resend registration OTP | Public | `phone` |
| POST | `/api/v1/user/auth/login` | Login with National ID | Public | `national_id`, `password` |
| POST | `/api/v1/user/auth/forgot-password` | Request password reset OTP | Public | `identifier` (phone or national_id) |
| POST | `/api/v1/user/auth/verify-reset-otp` | Verify reset OTP | Public | `identifier`, `code` (`1111`) |
| POST | `/api/v1/user/auth/reset-password` | Set new password | Public | `identifier`, `code`, `password`, `password_confirmation` |
| POST | `/api/v1/user/auth/logout` | Logout current session | Yes | N/A |
| POST | `/api/v1/user/auth/refresh` | Refresh JWT token | Yes | N/A |
| GET | `/api/v1/user/profile` | Get current user profile | Yes | N/A |
| PUT | `/api/v1/user/profile` | Update profile details | Yes | `name`, `email`, `phone`, `national_id`, `password` (optional) |

## Example Response (POST `/api/v1/user/auth/verify-otp`)
```json
{
  "success": true,
  "message": "Phone number verified successfully.",
  "data": {
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "token_type": "bearer",
    "expires_in": 31536000,
    "user": {
      "id": 1,
      "national_id": "1098765432",
      "name": "Ahmed Hasan",
      "email": "ahmed@example.com",
      "phone": "+966500000000",
      "phone_verified": true,
      "phone_verified_at": "2026-10-05T15:30:00.000000Z",
      "receives_notifications": true,
      "created_at": "2026-10-05T15:28:00.000000Z"
    }
  }
}
```
