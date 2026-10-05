# Admin Notification Integration Prompt

## Persona & User Journey
Actor: `Admin` (Dashboard application using JWT auth guard `admin`).
The admin receives system alerts, new bookings, and platform notifications in realtime via Laravel Echo WebSockets and manages their notification list.

## Headers Required
- `Authorization: Bearer <token>`
- `Accept: application/json`
- `Accept-Language: ar | en`

## WebSockets / Laravel Echo Setup
- **Private Channel**: `App.Models.Admin.{adminId}`
- **Auth Endpoint**: `/api/v1/broadcasting/auth` (or `/broadcasting/auth`)
- **Event Name**: `Illuminate\Notifications\Events\BroadcastNotificationCreated`

```js
window.Echo.private(`App.Models.Admin.${adminId}`)
    .notification((notification) => {
        console.log('Admin Realtime Alert:', notification);
    });
```

## Endpoints

| Method | Endpoint | Description | Query Params |
| --- | --- | --- | --- |
| GET | `/api/v1/admin/notifications` | List admin notifications | `per_page` (number or `all`), `page` |
| GET | `/api/v1/admin/notifications/unread-count` | Get unread count badge | N/A |
| PATCH | `/api/v1/admin/notifications/{id}/read` | Mark single notification read | N/A |
| PATCH | `/api/v1/admin/notifications/read-all` | Mark all notifications read | N/A |
| DELETE | `/api/v1/admin/notifications/{id}` | Delete single notification | N/A |
| DELETE | `/api/v1/admin/notifications` | Delete all notifications | N/A |
| PATCH | `/api/v1/admin/notifications/toggle-preference` | Toggle notification receiving preference | N/A |
