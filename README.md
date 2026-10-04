# Al-Wathiqa / Enterprise Clean Laravel API Boilerplate 🚀

A production-ready, highly structured Laravel RESTful API starter kit and architecture template designed for multi-actor platforms (Admin, User, Company, etc.), mobile app backends, and dashboard systems.

---

## 🏛️ Architectural Highlights

- **Actor / User-Type Scoped Hierarchy**: Strict directory segregation across all layers (`Admin`, `User`, `Company`, etc.). No messy, flat controller or service directories.
- **Single-Action Invokable Controllers**: Clean, single-responsibility `__invoke` controllers containing zero business logic.
- **Dedicated Service Layer**: All business rules, transactions, and queries are encapsulated in domain services.
- **Standardized API Responses**: Unified JSON envelope (`status`, `message`, `data`, `links`, `meta`) via `ApiResponse` trait and `ApiResponder`.
- **JWT Authentication**: Fully configured JWT auth (`php-open-source-saver/jwt-auth`) with guards and token handlers.
- **Automatic Route Discovery**: Recursive route file loader in `routes/api/v1/` automatically prefixes routes based on directory hierarchy.
- **Flexible List Pagination**: Built-in support for `per_page=all` alongside standard limits (15, 25, 50, etc.) preserving the paginated envelope.
- **Multilingual Support**: Header-driven locale switching (`Accept-Language: ar|en`) with relational database translation pattern.
- **Per-Feature Frontend Prompts (`docs/`)**: Ready-to-use markdown specs for frontend developers and AI agents.
- **Per-Feature Postman Collections (`postman/`)**: Standalone Postman v2.1.0 collections with variable placeholders for every feature.

---

## 📂 Project Directory Structure

```text
app/
├── Helpers/
│   └── ApiResponder.php               # Unified error/success formatting
├── Http/
│   ├── Controllers/
│   │   └── Api/V1/
│   │       ├── Admin/                 # Admin-specific controllers
│   │       └── User/                  # User-specific controllers
│   ├── Middleware/
│   │   └── SetApiLanguage.php         # Locale from Accept-Language header
│   ├── Requests/
│   │   └── Api/V1/                    # Form requests scoped by actor
│   └── Resources/
│       └── Api/V1/                    # Lean API resources scoped by actor
├── Models/                            # Eloquent models
├── Services/                          # Business logic services scoped by actor
└── Traits/
    └── ApiResponse.php                # Unified API response helper trait

docs/                                  # Frontend integration prompts per feature
postman/                               # Postman collections (v2.1.0) per feature
routes/
└── api/
    └── v1/
        ├── admin/                     # Admin API routes
        └── user/                      # User API routes
```

---

## ⚡ Quick Start

### 1. Requirements
- PHP 8.2+
- Composer
- SQLite / MySQL / PostgreSQL

### 2. Installation
```bash
# Clone the repository
git clone <repository-url>
cd <project-folder>

# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# Run migrations
php artisan migrate

# Run test suite
php artisan test --compact

# Start local server
php artisan serve
```

---

## 🧪 Testing

```bash
php artisan test --compact
```

---

## 📖 Project Guidelines & Standards

For detailed architectural standards, form request rules, exception formatting, and pre-completion checklists, refer to:
👉 [AGENTS.md](AGENTS.md)
