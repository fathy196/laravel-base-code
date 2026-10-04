# Al-Wathiqa API Architecture Standards & Agent Guidelines

These standards are **mandatory** for every feature, module, and modification in this project. Every AI agent or developer working on this codebase must adhere strictly to these rules.

---

## 🛑 Golden Rule: Feature Planning Protocol (Plan Before Coding)

Whenever a user requests a new feature, module, or non-trivial change:
1. **Never write code immediately**: Do NOT create, modify, or delete production code files, database migrations, controllers, services, or routes right away.
2. **Present an Implementation Plan First**: Always create an implementation plan artifact to present to the user covering:
   - Target Actor & Scope (`Admin`, `User`, `Company`, etc.)
   - Architecture & Directory breakdown
   - Database schema & migrations
   - Model & auth guard setup
   - Services layer & business rules
   - Form Requests & API Resources
   - Single-Action Invokable Controllers & Modular Routes
   - Localization keys (`en` & `ar`)
   - Frontend prompt (`docs/{user_type}/{feature}-frontend-prompt.md`) & Postman collection (`postman/{user_type}/{feature}.postman_collection.json`)
   - Feature test scenarios
3. **Wait for Explicit Approval**: Stop and wait for the user to review, request adjustments, or approve the plan before implementing any code.

---

## 1. Authentication (JWT)

- The API uses `php-open-source-saver/jwt-auth` on the `api` guard (`auth('api')`).
- The `User` model (`App\Models\User`) and any authenticatable entity must implement `PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject` with:
  - `getJWTIdentifier()`
  - `getJWTCustomClaims()`
- Protected API routes must use the `auth:api` middleware.
- Client requests must send tokens via `Authorization: Bearer <token>`.

---

## 2. User-Type / Role-Based Scoped Directory Architecture

Every layer of the codebase must be organized and separated by the actor or user type (e.g., `Admin`, `User`, `Company`, or any newly added user persona). 

**Never place controllers, requests, resources, services, or routes in a flat, unsegregated directory.** Each user type must have its own dedicated folder containing all logic specific to that actor.

### Standard Layout Across All Layers:

```text
app/
  Http/
    Controllers/
      Api/
        V1/
          {UserType}/               # e.g., Admin, User, Company
            {Module}/               # e.g., Product, Order, Auth, Profile
              {Action}{Entity}Controller.php
    Requests/
      Api/
        V1/
          {UserType}/
            {Module}/
              {Action}{Entity}Request.php
    Resources/
      Api/
        V1/
          {UserType}/
            {Module}/
              {Entity}Resource.php
              {Entity}ListResource.php
  Services/
    {UserType}/
      {Module}/
        {Entity}Service.php
routes/
  api/
    v1/
      {user_type}/                  # e.g., admin, user, company
        {feature}.php               # e.g., products.php, orders.php
docs/
  {user_type}/
    {feature}-frontend-prompt.md    # Dedicated frontend AI/dev prompt per feature
postman/
  {user_type}/
    {feature}.postman_collection.json # Dedicated Postman collection per feature
```

---

## 3. Thin Controllers & Single-Action Controller Pattern

Controllers must contain **zero business logic**.

- Prefer **Single-Action Invokable Controllers** (`__invoke(Request $request)`), grouped by version, user type, and module:
  ```text
  app/Http/Controllers/Api/V1/{UserType}/{Module}/{Action}{Entity}Controller.php
  ```
  *Examples:*
  - `App\Http\Controllers\Api\V1\Admin\Product\ListProductsController`
  - `App\Http\Controllers\Api\V1\Admin\Product\StoreProductController`
  - `App\Http\Controllers\Api\V1\Admin\Product\ShowProductController`
  - `App\Http\Controllers\Api\V1\Admin\Product\UpdateProductController`
  - `App\Http\Controllers\Api\V1\Admin\Product\DeleteProductController`
  - `App\Http\Controllers\Api\V1\User\Product\ListProductsController`
  - `App\Http\Controllers\Api\V1\User\Product\ShowProductController`

- Responsibilities are strictly limited to:
  1. Receive request or validated `FormRequest`
  2. Call the corresponding Service method
  3. Return an API Resource wrapped using the `ApiResponse` trait

- Controllers must **never**:
  - Query models or construct Eloquent queries directly
  - Run database transactions
  - Process data or apply business validation rules
  - Directly call `response()->json()`

---

## 4. Services Layer

All business logic belongs strictly inside Services, scoped under the actor/user type:
```text
app/Services/{UserType}/{Module}/{Entity}Service.php
```

*Examples:*
- `App\Services\Admin\Product\ProductService`
- `App\Services\Admin\User\UserService`
- `App\Services\User\Order\OrderService`
- `App\Services\User\Profile\ProfileService`

Services are responsible for:
- CRUD operations, queries, and Eloquent relationship loading
- Database transactions (`DB::transaction(...)` whenever multiple tables or records are modified)
- Searching, filtering, and sorting
- Status changes and toggles
- File uploads and polymorphic media associations
- Dispatching events, notifications, or external API calls

---

## 5. API Resources & Unified Responses

### API Resources
- Never return Eloquent models or raw arrays directly.
- Every endpoint returning model data must use an API Resource scoped under the user type and module:
  ```text
  app/Http/Resources/Api/V1/{UserType}/{Module}/{Entity}Resource.php
  ```
- Single records use `EntityResource::make($model)`
- Collections use `EntityResource::collection($collection)`

### Clean & Lean Resource Guidelines (Payload Hygiene)
- **Only necessary fields**: Only include fields and objects that are strictly necessary and will be used by the client/consumer. Never dump entire Eloquent models, extraneous database columns, internal flags, or redundant timestamps.
- **No unnecessary relations loaded**: Do not include unnecessary related models or deep relation objects in the resource. Avoid bloating response payload sizes and unnecessary database joins/queries.
- **Always guard relations with `whenLoaded()`**: Any relationship included in an API Resource MUST be guarded with `$this->whenLoaded('relationName')` or `$this->whenLoaded('relationName', fn() => ...)`. Never access relations directly as properties (e.g. `$this->relation->field`) which triggers accidental lazy loading and N+1 query overhead.
- **Dedicated list resources**: If an index/list endpoint does not require the heavy relationships or large fields that a detail/show endpoint requires, use dedicated lightweight resources (e.g. `ProductListResource` vs `ProductResource`) or conditional attributes so list responses stay lean, clean, and fast.

### Unified Responses (`ApiResponse` Trait)
- Controllers must use the `App\Traits\ApiResponse` trait:
  ```php
  use App\Traits\ApiResponse;

  class StoreProductController extends Controller
  {
      use ApiResponse;

      public function __invoke(StoreProductRequest $request): JsonResponse
      {
          $product = $this->productService->store($request->validated());

          return $this->success(
              ProductResource::make($product),
              __('product.created'),
              201
          );
      }
  }
  ```
- **Paginated collections**: When passing a `ResourceCollection` of a paginated query to `$this->success()`, the trait automatically structures `data`, `links`, and `meta`.
- **Global exception formatting**: Validation, unauthenticated, unauthorized, 404, and 500 exceptions are automatically formatted in `bootstrap/app.php` using `App\Helpers\ApiResponder::error()`.

---

## 6. Form Requests & Validation

- Every endpoint accepting user input must use a dedicated Form Request, scoped under the user type and module:
  ```text
  app/Http/Requests/Api/V1/{UserType}/{Module}/{Action}{Entity}Request.php
  ```
  *Examples:*
  - `App\Http\Requests\Api\V1\Admin\Product\StoreProductRequest`
  - `App\Http\Requests\Api\V1\Admin\Product\UpdateProductRequest`
  - `App\Http\Requests\Api\V1\User\Order\CreateOrderRequest`
- Controllers must never perform inline `$request->validate()` calls.
- Validation messages must be translatable when custom messages are required.

---

## 7. Modular Routing Architecture

- Routes are organized into modular files inside `routes/api/v1/{user_type}/`:
  ```text
  routes/api/v1/{user_type}/{feature}.php
  ```
- The main `routes/api.php` file automatically and recursively registers every `.php` file in `routes/api/v1/` and automatically prefixes the route group with `/api/v1/{user_type}` (matching the subdirectory path).
- To add a new feature (e.g. `products` under `admin`), create `routes/api/v1/admin/products.php`. It will automatically be accessible at `/api/v1/admin/products`.
- For regular user features, create `routes/api/v1/user/products.php`. It will automatically be accessible at `/api/v1/user/products`.

---

## 8. Frontend Integration Prompts (`docs/`)

Whenever a new feature is added, the developer or AI agent **MUST directly create a dedicated frontend prompt markdown file**:
```text
docs/{user_type}/{feature}-frontend-prompt.md
```
*Example:* `docs/admin/products-frontend-prompt.md`, `docs/user/orders-frontend-prompt.md`

### Rules & Structure for the Frontend Prompt:
1. **Isolated Per Feature**: Each feature must have its own separate prompt file. Never combine multiple features into a single prompt.
2. **Context & Persona**: Specify the intended actor (`Admin`, `User`, `Company`) and user journey.
3. **Endpoints Table**: Full list of HTTP methods, endpoints, authorization middlewares, and URL params.
4. **Header Requirements**:
   - `Authorization: Bearer <token>`
   - `Accept: application/json`
   - `Accept-Language: ar | en`
5. **Payload & Validation Specs**: Full JSON body examples, field types, required/optional status, and error states.
6. **Query Parameters**: All filters, search terms, and pagination parameters (specifically documenting `per_page=all` alongside standard limits).
7. **Unified Response Examples**:
   - Success (200 / 201) with full `data`, `links`, and `meta` payloads.
   - 422 Validation Error structure.
   - 401 / 403 / 404 / 500 error formats.
8. **UI State & Implementation Guidance**: Recommended components (forms, tables, drawers, status badges, confirmation modals) and state handling (loading, debounced search, toast notifications).

---

## 9. Postman Collections (`postman/`)

Whenever a new feature is added, the developer or AI agent **MUST directly create a dedicated Postman collection file**:
```text
postman/{user_type}/{feature}.postman_collection.json
```
*Example:* `postman/admin/products.postman_collection.json`, `postman/user/orders.postman_collection.json`

### Rules & Structure for Postman Collections:
1. **Isolated Per Feature**: Each feature must have its own separate collection file in Postman format v2.1.0.
2. **Environment Variables**: Use variables for portability:
   - `{{base_url}}`: e.g. `http://localhost:8000/api/v1`
   - `{{token}}`: Bearer JWT token
   - `{{lang}}`: `en` or `ar`
3. **Pre-configured Headers on All Requests**:
   - `Accept: application/json`
   - `Content-Type: application/json`
   - `Authorization: Bearer {{token}}` (on authenticated routes)
   - `Accept-Language: {{lang}}`
4. **Full Endpoint Coverage**: Include every action for the feature:
   - `GET /{{base_url}}/{user_type}/{feature}` (with query params: `search`, `page`, `per_page=15`, `per_page=all`)
   - `GET /{{base_url}}/{user_type}/{feature}/:id`
   - `POST /{{base_url}}/{user_type}/{feature}` (with realistic JSON payload)
   - `PUT/PATCH /{{base_url}}/{user_type}/{feature}/:id` (with realistic JSON payload)
   - `DELETE /{{base_url}}/{user_type}/{feature}/:id`
   - `PATCH /{{base_url}}/{user_type}/{feature}/:id/toggle` (if status toggling exists)

---

## 10. Response Localization & Translation Files

- Hardcoded strings in API responses are forbidden.
- Always use the `__()` translation helper:
  ```php
  __('product.created')
  __('auth.unauthorized')
  ```
- Translation files must be modularized by feature in `lang/`:
  ```text
  lang/
    en/
      product.php
      auth.php
      common.php
    ar/
      product.php
      auth.php
      common.php
  ```
- Both `en` and `ar` files must have identical keys.
- The `App\Http\Middleware\SetApiLanguage` middleware dynamically sets the application locale from the `Accept-Language` request header.

---

## 11. Database Translation Pattern (Multilingual Models)

When an entity requires multilingual fields (e.g. Arabic and English names/descriptions), do NOT add `name_ar` or `name_en` columns. Use separate translation tables:

- **Primary Table**: `products` (`id`, `is_active`, `price`, `created_at`, `updated_at`)
- **Translation Table**: `product_translations` (`id`, `product_id`, `language_id`, `name`, `description`)
  - Must reference `languages.id` via `language_id` (do not store locale strings in translation tables).
- Models must define:
  ```php
  public function translations(): HasMany
  {
      return $this->hasMany(ProductTranslation::class);
  }

  public function getNameByLocale(?string $locale = null): ?string
  {
      $locale = $locale ?: app()->getLocale();
      $language = Language::where('code', $locale)->first() ?: Language::where('code', 'en')->first();
      if (! $language) {
          return null;
      }
      $translation = $this->translations->firstWhere('language_id', $language->id);
      return $translation ? $translation->name : null;
  }
  ```
- API Resources output translated attributes directly:
  ```php
  'name' => $this->getNameByLocale(),
  ```

---

## 12. Polymorphic Media Pattern

For entities with single or multiple file/image attachments:
- Use the polymorphic `media` table:
  - `id`
  - `model_type`
  - `model_id`
  - `file_path`
  - `collection_name` (default: `'default'`)
  - `mime_type`
  - `size`
- Models define relationships:
  - `media()`: `morphMany(Media::class, 'model')`
  - `image()`: `morphOne(Media::class, 'model')->where('collection_name', 'image')`
- Models with a primary image expose an `image_url` accessor:
  ```php
  public function getImageUrlAttribute(): ?string
  {
      return $this->image ? asset('storage/' . $this->image->file_path) : null;
  }
  ```
- API Resources output:
  ```php
  'image_url' => $this->image_url,
  ```

---

## 13. List Pagination, Filtering, and Search

- All resource index/list endpoints must be paginated via `LengthAwarePaginator`.
- **Mandatory `per_page=all` Support**: Every paginated list endpoint MUST support the query parameter `per_page=all` (in addition to standard integer limits like 15, 25, 50, 100):
  - When `per_page=all` is provided, return all matching records on a single page.
  - Always retain the `LengthAwarePaginator` instance so the unified response envelope (`data`, `links`, `meta`) remains 100% consistent for API consumers.
- Services implement standard filtering, search, and `per_page` handling:
  ```php
  public function list(array $filters = [], int|string $perPage = 15): LengthAwarePaginator
  {
      $query = Product::query();

      if (isset($filters['is_active'])) {
          $query->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
      }

      if (! empty($filters['search'])) {
          $search = $filters['search'];
          $query->whereHas('translations', function ($q) use ($search) {
              $q->where('name', 'like', "%{$search}%");
          });
      }

      // Support 'per_page=all' to retrieve all records within a paginated collection
      $perPageCount = ($perPage === 'all')
          ? max(1, (clone $query)->count())
          : (int) $perPage;

      return $query->with(['translations'])->latest('id')->paginate($perPageCount);
  }
  ```
- Form Requests for list endpoints should validate `per_page`:
  ```php
  'per_page' => ['sometimes', 'regex:/^(all|[0-9]+)$/'],
  ```
- Controllers simply pass `per_page` to the service and return:
  ```php
  public function __invoke(Request $request): JsonResponse
  {
      $perPage = $request->input('per_page', 15);
      $products = $this->productService->list($request->all(), $perPage);

      return $this->success(
          ProductResource::collection($products),
          __('product.list_retrieved')
      );
  }
  ```

---

## 14. Status Toggles

- Any resource with an `is_active` boolean must expose a dedicated toggle PATCH endpoint:
  ```text
  PATCH /api/v1/{user_type}/{entity}/{id}/toggle
  ```
- Handled by a single-action controller (e.g. `ToggleProductStatusController`) that delegates to `$service->toggleStatus($id)`.

---

## 15. Code Quality & Pre-Completion Checklist

Before finishing any feature, verify every item below:
1. **Plan Approved**: An implementation plan was presented and approved by the user prior to coding.
2. **User-Type Scoped Hierarchy**: Controllers, Form Requests, Resources, Services, and Routes are strictly grouped under `{UserType}/` (`Admin/`, `User/`, `Company/`, etc.).
3. **Controllers**: Purely single-action invokable, zero business logic, zero raw JSON responses.
4. **Services**: All business logic, queries, and transactions reside inside the user-type scoped service.
5. **Form Requests**: Used for all POST/PUT/PATCH input and list queries (validating `per_page` for `'all'` or integer).
6. **Resources & Trait**: Responses use API Resources and the `ApiResponse` trait. Resources are lean, clean, include only necessary fields, and relations are strictly guarded with `whenLoaded()`.
7. **List Pagination**: All resource list endpoints are paginated and support `per_page=all` while maintaining the standard paginated structure (`data`, `links`, `meta`).
8. **Frontend Prompt (`docs/`)**: Dedicated `docs/{user_type}/{feature}-frontend-prompt.md` created with complete UI specifications, payload models, and integration prompts.
9. **Postman Collection (`postman/`)**: Dedicated `postman/{user_type}/{feature}.postman_collection.json` created in v2.1.0 format with variables, pre-configured headers, and sample requests.
10. **Translations**: All user-facing response messages use `__('feature.key')` in both `en` and `ar`.
11. **Code Style**: Run `vendor/bin/pint --dirty --format agent` to format all changed PHP files.
12. **Testing**: Run `php artisan test --compact` and ensure all feature/unit tests pass.
