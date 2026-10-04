# Postman Collections Directory (`postman/`)

This directory houses dedicated **Postman Collection (v2.1.0)** files for every feature in the application, organized by actor / user type.

## Directory Structure

```text
postman/
  admin/
    {feature}.postman_collection.json
  user/
    {feature}.postman_collection.json
  company/
    {feature}.postman_collection.json
```

## Mandatory Rule for Every New Feature

Whenever a new feature is added to the backend, a dedicated Postman collection file MUST be generated immediately:
`postman/{user_type}/{feature}.postman_collection.json`

## Collection Requirements

Each Postman collection file must be completely self-contained and feature-ready:

1. **Schema**: Standard Postman Collection Schema v2.1.0 (`https://schema.getpostman.com/json/collection/v2.1.0/collection.json`).
2. **Environment Variables**:
   - `{{base_url}}`: Base API URL (e.g. `http://localhost:8000/api/v1`).
   - `{{token}}`: JWT bearer authentication token.
   - `{{lang}}`: Dynamic locale code (`en` or `ar`).
3. **Pre-Configured Headers on Every Request**:
   - `Accept`: `application/json`
   - `Content-Type`: `application/json` (for POST/PUT/PATCH)
   - `Authorization`: `Bearer {{token}}` (for protected routes)
   - `Accept-Language`: `{{lang}}`
4. **Complete Endpoint Coverage**:
   - List / Index (including sample query parameters: `search`, `page`, `per_page=15`, `per_page=all`, filters).
   - Show / Detail (`GET /{{base_url}}/{user_type}/{feature}/:id`).
   - Create / Store (`POST /{{base_url}}/{user_type}/{feature}` with realistic sample payload).
   - Update (`PUT/PATCH /{{base_url}}/{user_type}/{feature}/:id` with realistic sample payload).
   - Delete (`DELETE /{{base_url}}/{user_type}/{feature}/:id`).
   - Status Toggle (`PATCH /{{base_url}}/{user_type}/{feature}/:id/toggle` if feature has active status).
5. **Separation**:
   - Each feature MUST be in its own separated file, never bundled into a monolithic file.
