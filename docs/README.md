# Documentation Directory (`docs/`)

This directory contains standalone **Frontend Integration Prompts** for every feature in the application, organized by actor / user type.

## Directory Structure

```text
docs/
  admin/
    {feature}-frontend-prompt.md
  user/
    {feature}-frontend-prompt.md
  company/
    {feature}-frontend-prompt.md
```

## Mandatory Rule for Every New Feature

Whenever a new feature or endpoint group is added to the backend, a dedicated frontend prompt file MUST be created immediately:
`docs/{user_type}/{feature}-frontend-prompt.md`

## Frontend Prompt File Requirements

Each frontend prompt markdown document must provide complete, self-contained instructions so a frontend engineer or an AI code generator can implement the complete UI without guessing backend contracts:

1. **Feature Overview & Persona**: Who is using this screen/feature (`Admin`, `User`, etc.) and the business goal.
2. **Endpoints Table**: HTTP methods, full URLs (`/api/v1/{user_type}/{feature}`), auth requirements (`auth:api`), and permissions.
3. **Headers Required**:
   - `Authorization: Bearer <token>`
   - `Accept: application/json`
   - `Accept-Language: ar | en` (for multilingual messages and responses)
4. **Request Specifications**:
   - Query parameters (filtering, search, pagination with `per_page=all` support).
   - JSON Request payloads with field types, required/optional status, and validation constraints.
5. **Response Specifications (Unified Envelope)**:
   - Success responses (`status`, `message`, `data`, and pagination `links` / `meta` where applicable).
   - Validation failure format (422 with localized error messages).
   - Common error codes (401 Unauthorized, 403 Forbidden, 404 Not Found, 500 Server Error).
6. **UI Component & State Guidelines**:
   - Recommended UI components (tables, filter bars, modals, drawers, status toggles).
   - Form state management, loading states, debounce handling for search, and toast notifications.
