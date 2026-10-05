# User Notification Integration Prompt

## Persona & User Journey
Actor: `User` (Client app using JWT auth guard `api`).
The user can view realtime notifications, subscribe to private WebSockets channels via Laravel Echo, update unread counters, mark notifications as read, and delete notification items.

## Headers Required
- `Authorization: Bearer <token>`
- `Accept: application/json`
- `Accept-Language: ar | en`

## WebSockets / Laravel Echo Setup
- **Private Channel**: `App.Models.User.{userId}`
- **Auth Endpoint**: `/api/v1/broadcasting/auth` (or `/broadcasting/auth`)
- **Event Name**: `Illuminate\Notifications\Events\BroadcastNotificationCreated`

```js
window.Echo.private(`App.Models.User.${userId}`)
    .notification((notification) => {
        console.log('Realtime Notification:', notification);
        // Payload keys: id, title, message, title_ar, title_en, message_ar, message_en, icon, icon_color, event_type, event_id, created_at
    });
```

## Endpoints

| Method | Endpoint | Description | Query Params |
| --- | --- | --- | --- |
| GET | `/api/v1/user/notifications` | List user notifications | `per_page` (number or `all`), `page` |
| GET | `/api/v1/user/notifications/unread-count` | Get unread count badge | N/A |
| PATCH | `/api/v1/user/notifications/{id}/read` | Mark single notification read | N/A |
| PATCH | `/api/v1/user/notifications/read-all` | Mark all notifications read | N/A |
| DELETE | `/api/v1/user/notifications/{id}` | Delete single notification | N/A |
| DELETE | `/api/v1/user/notifications` | Delete all notifications | N/A |
| PATCH | `/api/v1/user/notifications/toggle-preference` | Toggle notification receiving preference | N/A |

## Example Response (GET `/api/v1/user/notifications`)
```json
{
  "success": true,
  "message": "Notifications retrieved successfully.",
  "data": [
    {
      "id": "uuid-v4-string",
      "type": "App\\Notifications\\RealtimeNotification",
      "title_key": "notification.booking_created_title",
      "message_key": "notification.booking_created_message",
      "title": "New Booking Created",
      "message": "A new booking has been created with number #1002.",
      "title_ar": "تم إنشاء حجز جديد",
      "title_en": "New Booking Created",
      "message_ar": "تم إنشاء حجز جديد برقم #1002.",
      "message_en": "A new booking has been created with number #1002.",
      "params": {
        "booking_number": "#1002"
      },
      "icon": "bell",
      "icon_color": "#3B82F6",
      "event_type": "booking",
      "event_id": 1002,
      "read_at": null,
      "is_read": false,
      "created_at": "2026-10-05T10:45:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/v1/user/notifications?page=1",
    "last": "http://localhost:8000/api/v1/user/notifications?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "path": "http://localhost:8000/api/v1/user/notifications",
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```
