# Portfolio Refactor Analysis Report

## Phase 1: Current State Analysis

### Executive summary

The codebase is not a single architecture. It currently contains three overlapping application styles inside one workspace:

1. A legacy flat PHP portfolio site rooted at `/index.php`, `/sections`, and `/includes`
2. A legacy admin panel rooted at `/admin`
3. A newer MVC/API stack rooted at `/public`, `/app`, `/routes`, and `/api`

These layers share the same database and some shared domain logic, but they are not consistently wired together. The frontend portfolio UI is partially modernized already because the root page renders static HTML shells and hydrates them through JavaScript from `/api/public/home`. The admin area is still mostly page-specific PHP plus AJAX endpoints inside `/admin`.

### Codebase inventory

#### Frontend / user-side code

- Legacy/public entry:
  - `/index.php`
  - `/about.php`
  - `/contact.php`
  - `/projects.php`
- Shared public layout:
  - `/includes/header.php`
  - `/includes/footer.php`
- Page sections:
  - `/sections/*.php`
- Frontend assets:
  - `/assets/css/*`
  - `/assets/js/script.js`

#### Admin panel code

- Admin pages:
  - `/admin/index.php`
  - `/admin/projects.php`
  - `/admin/users.php`
  - `/admin/messages.php`
  - `/admin/blog.php`
  - `/admin/settings.php`
  - `/admin/testimonials.php`
- Admin auth and AJAX handlers:
  - `/admin/auth.php`
  - `/admin/add_project.php`
  - `/admin/update_project.php`
  - `/admin/delete_project.php`
  - `/admin/get_project.php`
  - `/admin/get_projects_data.php`
  - `/admin/message_action.php`
  - `/admin/users/*.php`
- Admin shared layout/assets:
  - `/admin/includes/*`
  - `/admin/assets/*`

#### Backend / business logic

- Shared helpers:
  - `/functions.php`
- Shared DB entry:
  - `/includes/database.php`
- Modern application core:
  - `/app/core/*`
  - `/app/models/*`
  - `/app/controllers/*`
  - `/app/middleware/*`
- Bootstrapping/routing:
  - `/bootstrap/*`
  - `/routes/web.php`
  - `/routes/api.php`

#### Existing API-like logic

- Generic API router:
  - `/api/index.php`
- Generic table-backed API support:
  - `/api/support/ApiResponse.php`
  - `/api/support/ApiTableRepository.php`
  - `/api/support/PublicContentService.php`
- Legacy admin AJAX endpoints:
  - `/admin/*.php`
  - `/admin/users/*.php`
- MVC JSON APIs:
  - `/app/controllers/Api/*`
  - routed through `/routes/api.php`

### Database structure and query sources

Primary schema source:

- `/database/migrations/999_final_portfolio_schema.sql`

Observed tables:

- Portfolio/content tables:
  - `users`
  - `categories`
  - `projects`
  - `posts`
  - `messages`
  - `skills`
  - `testimonials`
  - `site_settings`
- Commerce/API tables from the newer stack:
  - `products`
  - `orders`
  - `order_items`
  - `coupons`
  - `cart_items`
  - `payments`
  - `reviews`
  - `wishlists`
  - `notifications`
  - `password_resets`
  - `auth_refresh_tokens`
  - `admin_sessions`
  - `activity_logs`

Primary DB access patterns:

- Portfolio/admin content uses `App\Models\PortfolioRepository`
- Newer commerce/app features use `App\Models\Product`, `Order`, `User`, etc.
- Generic `/api/index.php` can expose raw CRUD against configured tables via `ApiTableRepository`

### Dependency map

#### Public frontend flow

`/index.php`
-> `/includes/header.php`
-> `/sections/*.php`
-> `/includes/footer.php`
-> `/assets/js/script.js`
-> `GET /api/public/home`
-> `/api/index.php`
-> `/api/support/PublicContentService.php`
-> `App\Models\PortfolioRepository`
-> `App\Core\Database`
-> MySQL

Contact form flow:

`/sections/contact.php`
-> `/assets/js/script.js`
-> `POST /api/contacts`
-> `/api/index.php`
-> `ApiTableRepository(messages)`
-> MySQL

#### Admin flow

`/admin/*.php`
-> `/admin/includes/header.php`
-> `/admin/includes/auth.php`
-> `App\Core\Auth`
-> DB-backed `App\Models\PortfolioRepository`

Admin AJAX flows:

- `/admin/users.php`
  -> fetch `./users/get_users_data.php`
  -> `admin_repository()->getUsers()`
- `/admin/users.php`
  -> fetch `./users/get_user.php`
  -> `admin_repository()->findUser()`
- `/admin/users.php`
  -> fetch `./users/add_user.php`, `./users/update_user.php`, `./users/delete_user.php`
  -> `admin_repository()->createUser()/updateUser()/deleteUser()`
- `/admin/index.php`
  -> direct PHP calls to `admin_repository()->getDashboardStats()/getMessages()/getProjects()`

#### Modern MVC stack

`/public/index.php`
-> `/bootstrap/app.php`
-> `/routes/web.php` and `/routes/api.php`
-> controllers and middleware in `/app`
-> models in `/app/models`
-> MySQL

### Tight coupling findings

1. UI, routing, and DB access are mixed in the same PHP files.
2. Admin pages call repository methods directly instead of consuming a module boundary.
3. Multiple backend styles coexist.
4. Database layer is shared implicitly rather than through stable service interfaces.
5. Frontend still depends on root-relative path assumptions.

### Duplication findings

1. Duplicate utility function names exist.
2. Admin JavaScript is globally shared but page-specific logic is bundled together.
3. Repeated modal and helper functions exist in `/admin/users.php`.
4. Multiple API paradigms duplicate responsibility.

### Security issues

1. Generic table API is too permissive.
2. Internal exception details are exposed in API responses.
3. Admin mutation endpoints do not consistently validate CSRF.
4. Wide-open CORS headers are used in the legacy API.
5. Generic schema-driven CRUD expands the attack surface.

### Performance issues

1. Dashboard stats are composed from many separate `COUNT(*)` queries.
2. Admin dashboard loads full collections and slices them in PHP.
3. Public homepage payload is large and always fetched as a single response.
4. Admin assets JS executes page-specific code globally.

### Current architecture diagram

```text
Browser
|
+-- Legacy Public UI (/index.php, /sections, /includes)
|   |
|   +-- assets/js/script.js
|       |
|       +-- /api/public/home
|       +-- /api/contacts
|
+-- Legacy Admin UI (/admin/*.php)
|   |
|   +-- /admin/includes/auth.php
|   |   |
|   |   +-- App\Core\Auth
|   |
|   +-- Direct repository calls in page render
|   +-- AJAX calls to /admin/*.php and /admin/users/*.php
|
+-- New MVC App (/public/index.php)
    |
    +-- Router
    +-- Controllers
    +-- Middleware
    +-- Models

Shared backend layer
|
+-- App\Core\Database
+-- App\Models\PortfolioRepository
+-- App\Models\Product / Order / User / etc.
|
MySQL
```

### Problem list

1. The project is architecturally split between legacy flat PHP and a partially introduced MVC/API application.
2. Admin functionality is not isolated and still uses direct repository/DB access from UI-adjacent scripts.
3. The public API and admin AJAX layer overlap in responsibility.
4. There is no single module contract that clearly separates frontend, admin, API, and core.
5. Several endpoints expose internal implementation details or lack consistent CSRF/auth/error handling.
6. Shared assets and scripts contain cross-page logic, increasing fragility.
7. The database schema includes unrelated commerce features that increase complexity beyond the portfolio use case.

## Phase 2: Refactoring Plan

### Target module boundaries

- `/core`
  - configuration
  - DB connection access
  - repositories/services
  - middleware
  - JSON responses
  - logging
- `/api`
  - public endpoints under `/api/public/*`
  - admin endpoints under `/api/admin/*`
  - no UI rendering
- `/frontend`
  - public-facing HTML only
  - JavaScript fetches public APIs only
- `/admin-panel`
  - admin-facing HTML only
  - JavaScript fetches admin APIs only
- `/logs`
  - application and API error logs

### Safe migration sequence

1. Introduce a stable shared `core` layer without removing the current app.
2. Add new API endpoints that wrap existing repository logic behind clean JSON contracts.
3. Add new modular `frontend` and `admin-panel` sample entry points that consume the new APIs.
4. Migrate legacy admin AJAX endpoints page by page to `/api/admin/*`.
5. Migrate remaining legacy public forms and data loaders to `/api/public/*`.
6. Once parity is confirmed, retire duplicated legacy endpoints and unused MVC/commerce surfaces.

### UI preservation strategy

- Keep the same HTML fragments, class names, IDs, and visual assets.
- Replace only data-fetching and mutation paths.
- Perform migration through adapter pages and progressive API swapping rather than full template rewrites.

### Migration priority

Move first:

1. Shared core bootstrap, API response, logger, middleware
2. Public homepage read API
3. Admin dashboard read API
4. Admin users/projects CRUD APIs

Move later:

1. Blog/settings/testimonials management
2. Legacy root pages into `/frontend`
3. Legacy `/admin` pages into `/admin-panel`
4. Removal of obsolete parallel MVC/commerce code if not required

## Phase 3: Initial implementation scope

This refactor iteration establishes the new modular skeleton and delivers:

1. Shared `core` services
2. One public API endpoint
3. One admin API endpoint
4. Admin middleware
5. A sample modular frontend page using the public API
6. A sample modular admin dashboard using the admin API

This is the lowest-risk migration slice because it proves the architecture while keeping the existing legacy application available as a fallback.
