# Technical Documentation

## 1. Project Overview

### 1.1 Purpose of the Project

This project is a hybrid portfolio platform built in core PHP. It combines:

- A public-facing personal portfolio website
- A modular JSON API used by the public frontend
- A legacy/procedural admin dashboard for managing portfolio data
- A second MVC-style application layer for commerce/product management
- A lightweight admin API for dashboard widgets

The project is not a single cleanly isolated architecture. It is a codebase that contains multiple generations of implementation:

- The current public homepage flow is API-driven and section-based.
- The `app/` folder contains a classic MVC application for products, orders, auth, and protected admin pages.
- The `admin/` folder contains a procedural admin panel that still manages portfolio content through `PortfolioRepository`.
- The `admin-panel/` folder contains a newer modular dashboard shell that consumes `/api/admin/dashboard.php`.

From an architectural point of view, the repo acts as both:

- A portfolio CMS-like system for profile, projects, testimonials, skills, services, team, footer content, and contact messages
- A commerce demo/application for products, carts, orders, coupons, users, and JWT-based auth

### 1.2 Current Runtime Architecture

The codebase is best understood as four interacting layers:

1. Public frontend layer
- Entry point: [index.php](C:\xampp\htdocs\my-portfolio\index.php)
- Layout fragments: [includes/header.php](C:\xampp\htdocs\my-portfolio\includes\header.php), [includes/footer.php](C:\xampp\htdocs\my-portfolio\includes\footer.php)
- Section shells: `sections/*.php`
- Client runtime: [assets/js/script.js](C:\xampp\htdocs\my-portfolio\assets\js\script.js)

2. Public API layer
- Entry point: [api/index.php](C:\xampp\htdocs\my-portfolio\api\index.php)
- Routes: [api/routes/public.php](C:\xampp\htdocs\my-portfolio\api\routes\public.php)
- Controller: [core/Controllers/Api/PublicContentController.php](C:\xampp\htdocs\my-portfolio\core\Controllers\Api\PublicContentController.php)
- Service: [core/Services/PublicContentModuleService.php](C:\xampp\htdocs\my-portfolio\core\Services\PublicContentModuleService.php)
- Data source: [app/models/PortfolioRepository.php](C:\xampp\htdocs\my-portfolio\app\models\PortfolioRepository.php)

3. MVC application layer
- Bootstrap: [bootstrap/app.php](C:\xampp\htdocs\my-portfolio\bootstrap\app.php)
- Routing: [routes/web.php](C:\xampp\htdocs\my-portfolio\routes\web.php), [routes/api.php](C:\xampp\htdocs\my-portfolio\routes\api.php)
- Core framework: `app/core/*`
- Controllers: `app/controllers/*`
- Models: `app/models/*`
- Views: `app/views/*`

4. Admin management layer
- Procedural admin entry: [admin.php](C:\xampp\htdocs\my-portfolio\admin.php) redirects to [admin/login.php](C:\xampp\htdocs\my-portfolio\admin\login.php)
- Legacy dashboard pages: `admin/*.php`
- Admin AJAX CRUD endpoints: `admin/add_project.php`, `admin/update_project.php`, `admin/delete_project.php`, `admin/users/*.php`
- Modular admin dashboard shell: [admin-panel/dashboard.php](C:\xampp\htdocs\my-portfolio\admin-panel\dashboard.php)
- Admin dashboard API: [api/admin/dashboard.php](C:\xampp\htdocs\my-portfolio\api\admin\dashboard.php)

## 2. Folder Structure Explanation

### 2.1 Root-Level Files

### [index.php](C:\xampp\htdocs\my-portfolio\index.php)
Primary public homepage entry point. It assembles the homepage by including the header, all public section templates, the CTA block, and the footer.

### [admin.php](C:\xampp\htdocs\my-portfolio\admin.php)
Simple redirect to the admin login area.

### [functions.php](C:\xampp\htdocs\my-portfolio\functions.php)
Global helper layer for older or procedural parts of the project. It provides repository accessors, sanitizers, portfolio helper functions, contact form helpers, and compatibility wrappers.

### [.env](C:\xampp\htdocs\my-portfolio\.env)
Environment configuration source for database credentials, app URL, JWT secrets, cookie behavior, and payment/mail placeholders.

### [.htaccess](C:\xampp\htdocs\my-portfolio\.htaccess)
Apache rewrite support at the root level.

### `_db_tables_check.php`, `_db_columns_check.php`
Debug/inspection utilities for checking schema state.

### 2.2 `app/`

The `app/` directory contains the MVC application layer.

#### `app/config/`
- [app.php](C:\xampp\htdocs\my-portfolio\app\config\app.php): application metadata, base URL, environment mode, payment config.
- [database.php](C:\xampp\htdocs\my-portfolio\app\config\database.php): database connection settings consumed by `App\Core\Database`.

#### `app/controllers/`
These classes handle MVC routes.

- [HomeController.php](C:\xampp\htdocs\my-portfolio\app\controllers\HomeController.php): renders the product-oriented homepage from the MVC app.
- [AboutController.php](C:\xampp\htdocs\my-portfolio\app\controllers\AboutController.php): serves the about page.
- [ContactController.php](C:\xampp\htdocs\my-portfolio\app\controllers\ContactController.php): serves contact page view.
- [ProductController.php](C:\xampp\htdocs\my-portfolio\app\controllers\ProductController.php): public product catalog and single product page.
- [AdminController.php](C:\xampp\htdocs\my-portfolio\app\controllers\AdminController.php): protected admin pages for products, orders, users.
- [AdminAuthController.php](C:\xampp\htdocs\my-portfolio\app\controllers\AdminAuthController.php): login, logout, refresh token flow for MVC admin.

#### `app/controllers/Api/`
- [AuthApiController.php](C:\xampp\htdocs\my-portfolio\app\controllers\Api\AuthApiController.php): login/register/refresh/logout APIs for JWT-cookie auth.
- [OrderApiController.php](C:\xampp\htdocs\my-portfolio\app\controllers\Api\OrderApiController.php): order listing and order creation from cart.
- [ProductApiController.php](C:\xampp\htdocs\my-portfolio\app\controllers\Api\ProductApiController.php): product listing/detail and admin product APIs.

#### `app/core/`
This is the framework kernel for the MVC side.

- [Auth.php](C:\xampp\htdocs\my-portfolio\app\core\Auth.php): cookie/JWT auth orchestration.
- [Config.php](C:\xampp\htdocs\my-portfolio\app\core\Config.php): loads and resolves config values.
- [Controller.php](C:\xampp\htdocs\my-portfolio\app\core\Controller.php): base controller with `view()`, `json()`, `redirect()`.
- [Cookie.php](C:\xampp\htdocs\my-portfolio\app\core\Cookie.php): cookie abstraction.
- [Csrf.php](C:\xampp\htdocs\my-portfolio\app\core\Csrf.php): CSRF token generation/validation via cookie.
- [Database.php](C:\xampp\htdocs\my-portfolio\app\core\Database.php): shared PDO connection factory.
- [Env.php](C:\xampp\htdocs\my-portfolio\app\core\Env.php): `.env` loader.
- [Flash.php](C:\xampp\htdocs\my-portfolio\app\core\Flash.php): flash state via cookie payloads.
- [Jwt.php](C:\xampp\htdocs\my-portfolio\app\core\Jwt.php): JWT encode/decode implementation.
- [Model.php](C:\xampp\htdocs\my-portfolio\app\core\Model.php): base model with PDO injection.
- [Request.php](C:\xampp\htdocs\my-portfolio\app\core\Request.php): request parsing.
- [Response.php](C:\xampp\htdocs\my-portfolio\app\core\Response.php): redirects and JSON responses.
- [Router.php](C:\xampp\htdocs\my-portfolio\app\core\Router.php): route registration and dispatch.
- [Session.php](C:\xampp\htdocs\my-portfolio\app\core\Session.php): compatibility wrapper; sessions are intentionally not used.
- [Validator.php](C:\xampp\htdocs\my-portfolio\app\core\Validator.php): simple rule-based validator.
- [View.php](C:\xampp\htdocs\my-portfolio\app\core\View.php): view/layout renderer.
- [helpers.php](C:\xampp\htdocs\my-portfolio\app\core\helpers.php): global helper functions like `env()`, `config()`, `app_url()`, `csrf_token()`.

#### `app/middleware/`
- [AuthMiddleware.php](C:\xampp\htdocs\my-portfolio\app\middleware\AuthMiddleware.php): blocks unauthenticated access.
- [AdminAuthMiddleware.php](C:\xampp\htdocs\my-portfolio\app\middleware\AdminAuthMiddleware.php): blocks non-admin users.
- [AdminGuestMiddleware.php](C:\xampp\htdocs\my-portfolio\app\middleware\AdminGuestMiddleware.php): prevents logged-in admins from revisiting login.
- [ApiAuthMiddleware.php](C:\xampp\htdocs\my-portfolio\app\middleware\ApiAuthMiddleware.php): API auth check.
- [RoleMiddleware.php](C:\xampp\htdocs\my-portfolio\app\middleware\RoleMiddleware.php): admin role restriction.

#### `app/models/`
- [PortfolioRepository.php](C:\xampp\htdocs\my-portfolio\app\models\PortfolioRepository.php): the central data access layer for portfolio/admin content.
- [Product.php](C:\xampp\htdocs\my-portfolio\app\models\Product.php): commerce product CRUD and pagination.
- [Order.php](C:\xampp\htdocs\my-portfolio\app\models\Order.php): order creation and lookup.
- [User.php](C:\xampp\htdocs\my-portfolio\app\models\User.php): user fetch/create/update helpers.
- [RefreshToken.php](C:\xampp\htdocs\my-portfolio\app\models\RefreshToken.php): refresh token persistence.
- [Category.php](C:\xampp\htdocs\my-portfolio\app\models\Category.php): category lookup.
- [Cart.php](C:\xampp\htdocs\my-portfolio\app\models\Cart.php): cart item management.
- Other models such as `Coupon`, `Review` support the commerce schema.

#### `app/views/`
MVC-rendered HTML views for public pages and admin pages.

Key files:
- [home/index.php](C:\xampp\htdocs\my-portfolio\app\views\home\index.php)
- [products/index.php](C:\xampp\htdocs\my-portfolio\app\views\products\index.php)
- [products/show.php](C:\xampp\htdocs\my-portfolio\app\views\products\show.php)
- [admin/dashboard.php](C:\xampp\htdocs\my-portfolio\app\views\admin\dashboard.php)
- [admin/products.php](C:\xampp\htdocs\my-portfolio\app\views\admin\products.php)
- [admin/orders.php](C:\xampp\htdocs\my-portfolio\app\views\admin\orders.php)
- [admin/users.php](C:\xampp\htdocs\my-portfolio\app\views\admin\users.php)
- [layouts/app.php](C:\xampp\htdocs\my-portfolio\app\views\layouts\app.php)
- [layouts/admin.php](C:\xampp\htdocs\my-portfolio\app\views\layouts\admin.php)

### 2.3 `api/`

This is the current API front controller area for the portfolio site.

- [index.php](C:\xampp\htdocs\my-portfolio\api\index.php): public API entry point and lightweight dispatcher.
- [routes/public.php](C:\xampp\htdocs\my-portfolio\api\routes\public.php): explicit route definitions for public content.
- [admin/dashboard.php](C:\xampp\htdocs\my-portfolio\api\admin\dashboard.php): admin dashboard API endpoint.
- [public/home.php](C:\xampp\htdocs\my-portfolio\api\public\home.php): older direct endpoint that returns homepage content through the modular service.
- `support/`: legacy support helpers retained from an earlier API generation.

### 2.4 `core/`

This folder contains the newer modular API/service layer that sits on top of the shared `app/` models.

- [bootstrap.php](C:\xampp\htdocs\my-portfolio\core\bootstrap.php): loads `bootstrap/init.php` and registers `Core\` autoloading.
- [Controllers/Api/PublicContentController.php](C:\xampp\htdocs\my-portfolio\core\Controllers\Api\PublicContentController.php): section endpoint handlers.
- [Services/PublicContentModuleService.php](C:\xampp\htdocs\my-portfolio\core\Services\PublicContentModuleService.php): service composition for public site sections.
- [Services/AdminDashboardModuleService.php](C:\xampp\htdocs\my-portfolio\core\Services\AdminDashboardModuleService.php): admin dashboard aggregation.
- [Repositories/PortfolioModuleRepository.php](C:\xampp\htdocs\my-portfolio\core\Repositories\PortfolioModuleRepository.php): wrapper around `PortfolioRepository`.
- [Middleware/AdminApiMiddleware.php](C:\xampp\htdocs\my-portfolio\core\Middleware\AdminApiMiddleware.php): auth/role check for admin API.
- [Support/ApiResponse.php](C:\xampp\htdocs\my-portfolio\core\Support\ApiResponse.php): canonical API response wrapper.
- [Support/Logger.php](C:\xampp\htdocs\my-portfolio\core\Support\Logger.php): error logging to `logs/app.log`.

### 2.5 `bootstrap/`

- [init.php](C:\xampp\htdocs\my-portfolio\bootstrap\init.php): loads helpers, environment variables, config, and defines `BASE_URL`.
- [app.php](C:\xampp\htdocs\my-portfolio\bootstrap\app.php): builds the MVC router and loads route files.

### 2.6 `config/`

- [database.php](C:\xampp\htdocs\my-portfolio\config\database.php): bridge function `api_db()` for the older API helper layer.
- [api_tables.php](C:\xampp\htdocs\my-portfolio\config\api_tables.php): old generic table mapping for API resources.

### 2.7 `routes/`

- [web.php](C:\xampp\htdocs\my-portfolio\routes\web.php): MVC web routes.
- [api.php](C:\xampp\htdocs\my-portfolio\routes\api.php): MVC API routes for auth/products/orders.

### 2.8 `includes/`

- [header.php](C:\xampp\htdocs\my-portfolio\includes\header.php): public site head, nav, Tailwind config, and API base bootstrapping.
- [footer.php](C:\xampp\htdocs\my-portfolio\includes\footer.php): footer markup and public JS include.
- [database.php](C:\xampp\htdocs\my-portfolio\includes\database.php): older include-based DB bridge.

### 2.9 `sections/`

Public homepage section shells. These are mostly structural HTML containers with IDs that are filled by JavaScript.

Key section files:
- [hero.php](C:\xampp\htdocs\my-portfolio\sections\hero.php)
- [about2.php](C:\xampp\htdocs\my-portfolio\sections\about2.php)
- [skills2.php](C:\xampp\htdocs\my-portfolio\sections\skills2.php)
- [projects.php](C:\xampp\htdocs\my-portfolio\sections\projects.php)
- [testimonials_dynamic.php](C:\xampp\htdocs\my-portfolio\sections\testimonials_dynamic.php)
- [blog.php](C:\xampp\htdocs\my-portfolio\sections\blog.php)
- [contact.php](C:\xampp\htdocs\my-portfolio\sections\contact.php)
- [team.php](C:\xampp\htdocs\my-portfolio\sections\team.php)
- [services.php](C:\xampp\htdocs\my-portfolio\sections\services.php)
- [clients.php](C:\xampp\htdocs\my-portfolio\sections\clients.php)
- [achievements_dynamic.php](C:\xampp\htdocs\my-portfolio\sections\achievements_dynamic.php)
- [process.php](C:\xampp\htdocs\my-portfolio\sections\process.php)

Files like `skills.php`, `testimonials.php`, `about.php`, `achievements.php` represent older static or alternate versions.

### 2.10 `assets/`

#### `assets/css/`
- [style.css](C:\xampp\htdocs\my-portfolio\assets\css\style.css): primary stylesheet for the public site.
- `styles2.css`: alternate/legacy stylesheet.

#### `assets/js/`
- [script.js](C:\xampp\htdocs\my-portfolio\assets\js\script.js): the public homepage runtime. This is the main frontend engine for API fetching and DOM rendering.

#### `assets/images/`
- `hero-image.jpg`: fallback public profile image.

### 2.11 `admin/`

Legacy procedural admin dashboard and AJAX endpoints.

Representative files:
- [login.php](C:\xampp\htdocs\my-portfolio\admin\login.php): admin login screen.
- [auth.php](C:\xampp\htdocs\my-portfolio\admin\auth.php): login/logout handler.
- [index.php](C:\xampp\htdocs\my-portfolio\admin\index.php): dashboard page using `PortfolioRepository`.
- [projects.php](C:\xampp\htdocs\my-portfolio\admin\projects.php): older mostly static projects management UI.
- [add_project.php](C:\xampp\htdocs\my-portfolio\admin\add_project.php): AJAX create endpoint.
- [update_project.php](C:\xampp\htdocs\my-portfolio\admin\update_project.php): AJAX update endpoint.
- [delete_project.php](C:\xampp\htdocs\my-portfolio\admin\delete_project.php): AJAX delete endpoint.
- [users.php](C:\xampp\htdocs\my-portfolio\admin\users.php): user management UI.
- `users/*.php`: AJAX CRUD for users.
- [includes/auth.php](C:\xampp\htdocs\my-portfolio\admin\includes\auth.php): admin auth helpers backed by `Auth` + `PortfolioRepository`.
- [config/function.php](C:\xampp\htdocs\my-portfolio\admin\config\function.php): legacy helper file.

### 2.12 `admin-panel/`

Minimal modular dashboard shell.

- [dashboard.php](C:\xampp\htdocs\my-portfolio\admin-panel\dashboard.php): renders admin dashboard layout.
- [assets/js/dashboard.js](C:\xampp\htdocs\my-portfolio\admin-panel\assets\js\dashboard.js): consumes `/api/admin/dashboard.php`.

### 2.13 `frontend/`

An alternate simplified frontend module.

- [frontend/index.php](C:\xampp\htdocs\my-portfolio\frontend\index.php): lighter frontend example that reads from the older `/api/public/home.php`.
- [frontend/assets/js/home.js](C:\xampp\htdocs\my-portfolio\frontend\assets\js\home.js): JS for that alternate frontend.

This folder is not the main public runtime if the site is loaded through root `index.php`, but it demonstrates another API-driven view.

### 2.14 `database/`

- [migrate.php](C:\xampp\htdocs\my-portfolio\database\migrate.php): migration runner.
- [portfolio_api_schema.sql](C:\xampp\htdocs\my-portfolio\database\portfolio_api_schema.sql): consolidated schema and seed data.
- `migrations/*.sql`: staged migration files that build the schema over time.

### 2.15 `docs/`, `logs/`, `public/`, `resume/`, `storage/`, `tests/`

- `docs/`: project documentation.
- `logs/`: runtime logs such as `app.log`.
- `public/`: upload destination and public assets for MVC product module.
- `resume/`: downloadable resume PDF used by public site APIs.
- `storage/`: reserved storage area.
- `tests/`: placeholder for automated tests.

## 3. Execution Flow

## 3.1 Public Homepage Flow

### Step 1: Browser requests root page

The request hits [index.php](C:\xampp\htdocs\my-portfolio\index.php).

`index.php`:
- includes [includes/header.php](C:\xampp\htdocs\my-portfolio\includes\header.php)
- includes all homepage section templates
- includes CTA markup
- includes [includes/footer.php](C:\xampp\htdocs\my-portfolio\includes\footer.php)

At this stage, most sections contain only empty containers such as:

- `#projects-grid`
- `#services-grid`
- `#testimonials-grid`
- `#skills-technical-list`
- `#skills-soft-list`

The server does not pre-render those content lists. The section templates define the DOM targets only.

### Step 2: Header bootstraps frontend config

[includes/header.php](C:\xampp\htdocs\my-portfolio\includes\header.php) sets:

```html
<script>
    window.PORTFOLIO_API_BASE = './api';
</script>
```

This global variable tells the frontend JavaScript where the API root lives.

### Step 3: Footer loads the public JS runtime

[includes/footer.php](C:\xampp\htdocs\my-portfolio\includes\footer.php) includes:

```html
<script src="./assets/js/script.js"></script>
```

That script is responsible for fetching all live homepage data and injecting it into the DOM.

### Step 4: `DOMContentLoaded` starts the JS application

In [assets/js/script.js](C:\xampp\htdocs\my-portfolio\assets\js\script.js), this block initializes runtime behavior:

- `initUi()`
- `loadHomePage()`
- `initPostRenderEffects()`
- `initContactForm()`

`loadHomePage()` is the main data bootstrap function for the public homepage.

### Step 5: Frontend fetches section endpoints

`loadHomePage()` calls a map of section endpoints:

- `/public/site`
- `/public/about`
- `/public/skills`
- `/public/projects?limit=6`
- `/public/testimonials?limit=4`
- `/public/posts?limit=4`
- `/public/services`
- `/public/team`
- `/public/clients`
- `/public/achievements`
- `/public/process`
- `/public/contact`
- `/public/footer`
- `/public/cta`

These requests are performed in parallel with `Promise.allSettled()`.

### Step 6: Browser requests API entry point

Each API request hits [api/index.php](C:\xampp\htdocs\my-portfolio\api\index.php).

That file:
- enables CORS/JSON headers
- computes the path from the request URI
- loads route definitions from `api/routes/public.php`
- parses JSON request body if needed
- loops through route definitions
- instantiates the matching controller

### Step 7: Route dispatch to controller

Example route:

```php
['method' => 'GET', 'path' => '/public/projects', 'handler' => [PublicContentController::class, 'projects']]
```

This is dispatched to [core/Controllers/Api/PublicContentController.php](C:\xampp\htdocs\my-portfolio\core\Controllers\Api\PublicContentController.php).

### Step 8: Controller delegates to service

The controller:
- validates query params like `limit` and `featured`
- calls the appropriate method in `PublicContentModuleService`
- wraps the result in `ApiResponse::success(...)`

### Step 9: Service delegates to repository

[core/Services/PublicContentModuleService.php](C:\xampp\htdocs\my-portfolio\core\Services\PublicContentModuleService.php) aggregates section data.

It uses [core/Repositories/PortfolioModuleRepository.php](C:\xampp\htdocs\my-portfolio\core\Repositories\PortfolioModuleRepository.php), which simply exposes a [PortfolioRepository](C:\xampp\htdocs\my-portfolio\app\models\PortfolioRepository.php) instance.

### Step 10: Repository queries database

[PortfolioRepository.php](C:\xampp\htdocs\my-portfolio\app\models\PortfolioRepository.php) runs the actual SQL through the shared PDO connection from `App\Core\Database`.

Examples:
- `getPublicProjects()`
- `getServices()`
- `getPublicTestimonials()`
- `getSkillsByCategory()`
- `getTeamMembers()`
- `getFooterLinks()`
- `createMessage()`

### Step 11: JSON response returns to browser

[core/Support/ApiResponse.php](C:\xampp\htdocs\my-portfolio\core\Support\ApiResponse.php) formats responses as:

```json
{
  "success": true,
  "message": "Projects fetched successfully.",
  "data": {
    "projects": [...]
  },
  "errors": [],
  "timestamp": "..."
}
```

### Step 12: Frontend merges section data and renders

`loadHomePage()` merges all successful payloads into one `pageData` object, then calls section renderers:

- `renderHero(pageData)`
- `renderAbout(pageData)`
- `renderSkills(pageData)`
- `renderProjects(pageData)`
- `renderTestimonials(pageData)`
- `renderBlog(pageData)`
- `renderServices(pageData)`
- `renderClients(pageData)`
- `renderAchievements(pageData)`
- `renderProcess(pageData)`
- `renderTeam(pageData)`
- `renderContact(pageData)`
- `renderFooter(pageData)`
- `renderCta(pageData)`

### Step 13: DOM is populated

Each renderer writes HTML strings into target nodes such as:

- `innerHTML` for list/grid containers
- `textContent` for labels/titles/stats
- `href` for links
- `src` / `alt` for images

That is the complete data path:

Browser -> `index.php` -> `script.js` -> `/api/index.php` -> `PublicContentController` -> `PublicContentModuleService` -> `PortfolioRepository` -> MySQL -> JSON response -> DOM update

## 3.2 Contact Form Submission Flow

1. User submits `#contact-form`
2. `initContactForm()` serializes form data with `FormData`
3. JS posts JSON to `/api/public/contact-messages`
4. [api/index.php](C:\xampp\htdocs\my-portfolio\api\index.php) routes to `storeContact`
5. `PublicContentController::storeContact()` calls `PublicContentModuleService::storeContact()`
6. Service validates required fields
7. Service calls `PortfolioRepository::createMessage()`
8. DB row is inserted into `messages`
9. API returns JSON confirmation
10. Frontend displays success or error notice

## 3.3 MVC Application Flow

The separate MVC application flow is:

1. Web server routes request into bootstrap
2. [bootstrap/app.php](C:\xampp\htdocs\my-portfolio\bootstrap\app.php) creates `Router`
3. It loads [routes/web.php](C:\xampp\htdocs\my-portfolio\routes\web.php) and [routes/api.php](C:\xampp\htdocs\my-portfolio\routes\api.php)
4. `Router::dispatch()` matches path regex patterns
5. Middleware executes
6. Controller method is called with `Request`
7. Controller either renders a view or returns JSON

This flow powers product pages, admin MVC pages, and JWT-based commerce APIs.

## 4. Frontend Working

## 4.1 Public Rendering Strategy

The public homepage is intentionally split into:

- PHP section structure
- JavaScript data binding

PHP creates the structural HTML and semantic anchors. JavaScript fills them using API data.

This creates a pseudo-SPA-like rendering experience without a frontend framework.

## 4.2 Important Frontend Utility Functions

### `fetchApi(path)`

Defined in [assets/js/script.js](C:\xampp\htdocs\my-portfolio\assets\js\script.js).

Purpose:
- performs `fetch()` against `${API_BASE}${path}`
- parses JSON
- throws if HTTP status is not OK or `payload.success !== true`
- returns `payload.data`

Responsibility:
- centralizes API error handling
- keeps renderer functions free from transport logic

### `renderList(id, items, renderer, emptyMessage)`

Purpose:
- generic list rendering helper
- writes `innerHTML`
- uses a fallback empty state when the API returns no items

This function is the general pattern used by the section renderers.

### `setText(id, value)`, `setHref(id, value)`, `setImage(id, src, alt)`

Purpose:
- safe atomic DOM updates
- simplify repetitive DOM writes

## 4.3 Section Renderer Functions

### `renderHero(data)`
- reads `settings`, `profile`, `social_links`
- updates brand name, initials, hero description, resume URL, profile image, social links

### `renderAbout(data)`
- reads `about_timeline`, `settings`, `profile`, `skills.technical`
- renders timeline cards into `#about-timeline-list`
- populates stats and technology chips

### `renderSkills(data)`
- reads `skills.technical` and `skills.soft`
- renders progress bars into `#skills-technical-list`
- renders soft skill cards into `#skills-soft-list`

### `renderProjects(data)`
- reads `projects`
- renders project cards into `#projects-grid`
- uses `technologies` array to create badges

### `renderTestimonials(data)`
- reads `testimonials` and settings-based stat labels
- renders testimonial cards into `#testimonials-grid`
- updates summary metrics

### `renderBlog(data)`
- reads `posts`
- treats the first post as featured
- fills `#blog-featured-post` and `#blog-posts-grid`

### `renderServices(data)`
- reads `services`
- renders service cards into `#services-grid`
- uses `features` array from DB JSON

### `renderTeam(data)`
- reads `team_members`
- renders skill badges and social links from decoded JSON arrays

### `renderClients(data)`
- renders logo/brand text entries into `#clients-grid`

### `renderAchievements(data)`
- renders achievement cards into `#achievements-grid`

### `renderProcess(data)`
- renders process steps into `#process-grid`

### `renderContact(data)`
- updates contact fields and subject dropdown

### `renderFooter(data)`
- populates quick links, service links, legal links, contact details, social links

### `renderCta(data)`
- binds CTA copy from `site_settings`

## 4.4 DOM Update Pattern

The frontend does not use a templating engine or framework diffing model.

Instead, every renderer:

- converts DB/API data into HTML strings with template literals
- escapes risky values with `escapeHtml()`
- injects the resulting markup using `innerHTML`

This makes the rendering pipeline easy to follow, but it also means:

- there is no component isolation
- all view logic lives in one large file
- testing individual renderers is harder

## 5. API Layer

## 5.1 Public Endpoints

Defined in [api/routes/public.php](C:\xampp\htdocs\my-portfolio\api\routes\public.php):

- `GET /api/public/home`
- `GET /api/public/site`
- `GET /api/public/about`
- `GET /api/public/skills`
- `GET /api/public/projects`
- `GET /api/public/testimonials`
- `GET /api/public/posts`
- `GET /api/public/services`
- `GET /api/public/team`
- `GET /api/public/clients`
- `GET /api/public/achievements`
- `GET /api/public/process`
- `GET /api/public/contact`
- `GET /api/public/footer`
- `GET /api/public/cta`
- `POST /api/public/contact-messages`
- compatibility endpoints: `POST /api/contacts`, `POST /api/messages`

## 5.2 Routing System

[api/index.php](C:\xampp\htdocs\my-portfolio\api\index.php) implements a small explicit dispatcher instead of using the MVC router.

It:
- normalizes the request path
- reads route definitions from `api/routes/public.php`
- matches exact method/path pairs
- passes a normalized request array to the controller

This is separate from `app/core/Router.php`.

## 5.3 Controller Logic

[PublicContentController.php](C:\xampp\htdocs\my-portfolio\core\Controllers\Api\PublicContentController.php) exposes one method per section.

Examples:
- `projects()` validates `limit` and `featured`
- `testimonials()` validates `limit` and `featured`
- `posts()` validates `limit`
- `storeContact()` passes payload to service

The controller is intentionally thin. Business logic lives in the service/repository.

## 5.4 JSON Response Structure

All modular public endpoints return:

```json
{
  "success": true,
  "message": "Human-readable message",
  "data": { ... },
  "errors": [],
  "timestamp": "ISO 8601 / UTC"
}
```

Error responses use:

```json
{
  "success": false,
  "message": "Validation failed.",
  "data": null,
  "errors": {
    "field": "Error message"
  },
  "timestamp": "..."
}
```

## 5.5 Admin Dashboard API

[api/admin/dashboard.php](C:\xampp\htdocs\my-portfolio\api\admin\dashboard.php):
- loads `core/bootstrap.php`
- checks `AdminApiMiddleware`
- calls `AdminDashboardModuleService::overview()`
- returns stats + recent projects + recent messages

This endpoint is consumed by [admin-panel/assets/js/dashboard.js](C:\xampp\htdocs\my-portfolio\admin-panel\assets\js\dashboard.js).

## 6. Backend (Core PHP)

## 6.1 Two Backend Styles Exist

This project has two PHP backend styles:

1. MVC core in `app/core/*`
2. Modular API/service layer in `core/*` + `api/*`

They share:
- bootstrap/init
- environment/config
- PDO database connection
- models in `app/models/`

## 6.2 MVC Router

[app/core/Router.php](C:\xampp\htdocs\my-portfolio\app\core\Router.php) supports:
- GET routes
- POST routes
- URI parameter placeholders like `/products/{slug}`

Dispatch algorithm:
- build regex pattern for route
- compare against request path
- run middleware in order
- instantiate controller and call action
- pass route params to the action

If nothing matches, it renders `app/views/errors/404.php`.

## 6.3 Request Handling

[app/core/Request.php](C:\xampp\htdocs\my-portfolio\app\core\Request.php):
- determines HTTP method
- strips base path from URI
- parses JSON request body when `Content-Type` is `application/json`
- merges `$_GET` and `$_POST` otherwise
- provides helpers `input()`, `only()`, `header()`, `cookie()`

## 6.4 Response Handling

[app/core/Response.php](C:\xampp\htdocs\my-portfolio\app\core\Response.php):
- `json()`: sends JSON with `status`, `message`, `data`
- `redirect()`: sends Location header
- `noContent()`: returns empty response with status code

The modular API layer uses [core/Support/ApiResponse.php](C:\xampp\htdocs\my-portfolio\core\Support\ApiResponse.php) instead.

## 6.5 Middleware

### MVC middleware
- `AuthMiddleware`: requires authenticated user
- `AdminAuthMiddleware`: requires admin role
- `AdminGuestMiddleware`: blocks authenticated admin from login screen
- `RoleMiddleware`: API role restriction

### Modular admin API middleware
- `AdminApiMiddleware`: checks `Auth::user()` and role against `admin` / `moderator`

## 6.6 Authentication Design

Auth is cookie + JWT based, not session based.

[Auth.php](C:\xampp\htdocs\my-portfolio\app\core\Auth.php):
- issues access and refresh tokens
- stores refresh token hashes in `auth_refresh_tokens`
- stores access and refresh JWTs in cookies
- resolves current user from cookie token
- refreshes access using refresh token
- revokes refresh token on logout

[Session.php](C:\xampp\htdocs\my-portfolio\app\core\Session.php) explicitly notes that sessions are intentionally disabled.

## 6.7 CSRF Protection

[Csrf.php](C:\xampp\htdocs\my-portfolio\app\core\Csrf.php):
- creates a random token in a cookie
- returns token for hidden form fields
- validates submitted token against cookie token

This is used by:
- `admin/login.php`
- `AdminController` forms
- `AdminAuthController`

## 7. Admin Panel

## 7.1 Admin Surface Areas

There are three admin-related flows:

1. MVC admin under `/admin/*` in `routes/web.php`
2. Legacy procedural `admin/` dashboard
3. Modular dashboard shell in `admin-panel/`

## 7.2 Procedural Admin Authentication

Flow:

1. User opens [admin/login.php](C:\xampp\htdocs\my-portfolio\admin\login.php)
2. Form posts to [admin/auth.php](C:\xampp\htdocs\my-portfolio\admin\auth.php)
3. `auth.php` validates CSRF
4. It calls `admin_login_attempt()` from [admin/includes/auth.php](C:\xampp\htdocs\my-portfolio\admin\includes\auth.php)
5. `admin_login_attempt()` uses `PortfolioRepository::findAdminByIdentity()`
6. Password is verified via `password_verify()`
7. `Auth::login()` issues JWT cookies
8. User is redirected to [admin/index.php](C:\xampp\htdocs\my-portfolio\admin\index.php)

## 7.3 Legacy Admin Dashboard

[admin/index.php](C:\xampp\htdocs\my-portfolio\admin\index.php):
- uses `admin_repository()->getDashboardStats()`
- fetches recent messages and recent projects
- builds the dashboard server-side

This page is directly tied to `PortfolioRepository`.

## 7.4 Project CRUD in Legacy Admin

The actual AJAX endpoints for project CRUD are:

- [admin/add_project.php](C:\xampp\htdocs\my-portfolio\admin\add_project.php)
- [admin/update_project.php](C:\xampp\htdocs\my-portfolio\admin\update_project.php)
- [admin/delete_project.php](C:\xampp\htdocs\my-portfolio\admin\delete_project.php)

Flow:

1. Admin submits form or AJAX request
2. Endpoint checks `require_admin_auth()`
3. Endpoint calls one of:
   - `PortfolioRepository::createProject()`
   - `PortfolioRepository::updateProject()`
   - `PortfolioRepository::deleteProject()`
4. Repository writes into `projects`
5. Public API subsequently exposes updated data on next fetch
6. Public frontend re-renders those updated records from DB

This means admin updates become visible on the homepage because both admin and public API share the same underlying repository and tables.

## 7.5 User CRUD in Legacy Admin

AJAX endpoints:
- [admin/users/add_user.php](C:\xampp\htdocs\my-portfolio\admin\users\add_user.php)
- [admin/users/update_user.php](C:\xampp\htdocs\my-portfolio\admin\users\update_user.php)
- [admin/users/delete_user.php](C:\xampp\htdocs\my-portfolio\admin\users\delete_user.php)
- [admin/users/get_user.php](C:\xampp\htdocs\my-portfolio\admin\users\get_user.php)
- [admin/users/get_users_data.php](C:\xampp\htdocs\my-portfolio\admin\users\get_users_data.php)

These call:
- `createUser()`
- `updateUser()`
- `deleteUser()`
- `findUser()`
- `getUsers()`

all from `PortfolioRepository`.

## 7.6 MVC Admin CRUD

[AdminController.php](C:\xampp\htdocs\my-portfolio\app\controllers\AdminController.php) powers the newer protected MVC admin for products.

Product flow:
- GET `/admin/products` -> list + optional edit state
- POST `/admin/products` with `action=create|update|delete`
- CSRF is validated
- file upload is stored in `public/uploads/products`
- `Product` model persists records

This admin area is different from the legacy portfolio admin. It mainly manages commerce products.

## 7.7 Modular Admin Dashboard

[admin-panel/dashboard.php](C:\xampp\htdocs\my-portfolio\admin-panel\dashboard.php) is a thin frontend that consumes [api/admin/dashboard.php](C:\xampp\htdocs\my-portfolio\api\admin\dashboard.php).

This is closer to the public site’s API-driven style than the legacy `admin/` pages.

## 8. Database Design

## 8.1 Main Table Groups

The schema is split into two domains.

### Portfolio/content domain
- `users`
- `categories`
- `projects`
- `posts`
- `messages`
- `skills`
- `testimonials`
- `site_settings`
- `about_timeline_items`
- `services`
- `team_members`
- `client_logos`
- `achievements`
- `process_steps`
- `footer_links`
- `contact_subjects`

### Commerce/application domain
- `products`
- `coupons`
- `cart_items`
- `orders`
- `order_items`
- `payments`
- `reviews`
- `wishlists`
- `notifications`
- `password_resets`
- `auth_refresh_tokens`
- `admin_sessions`
- `activity_logs`

## 8.2 Key Relationships

### `projects.category_id -> categories.id`
Projects belong to a category.

### `testimonials.project_id -> projects.id`
Testimonials can reference the project they are associated with.

### `testimonials.approved_by -> users.id`
Tracks which user approved the testimonial.

### `products.category_id -> categories.id`
Commerce products share the `categories` table.

### `cart_items.user_id -> users.id`
Cart belongs to a user.

### `cart_items.product_id -> products.id`
Cart item references a product.

### `orders.user_id -> users.id`
Order belongs to a user.

### `order_items.order_id -> orders.id`
Order items belong to an order.

### `order_items.product_id -> products.id`
Order items reference purchased products.

### `payments.order_id -> orders.id`
Payments belong to orders.

### `reviews.user_id -> users.id`
Review belongs to a user.

### `reviews.product_id -> products.id`
Review belongs to a product.

## 8.3 Important Data Modeling Decisions

### `site_settings`
Acts as key-value storage for labels, UI copy, and configurable text used throughout the homepage.

### JSON columns
Used for presentation-oriented repeatable lists:
- `projects.technologies`
- `posts.tags`
- `services.features`
- `team_members.skills`
- `team_members.social_links`
- `payments.payload`

These are decoded in the repository before being returned to the frontend.

### `skills.category`
Uses enum values such as `frontend`, `backend`, `database`, `tools`, `soft`. The repository maps everything except `soft` into the frontend’s `technical` grouping.

## 8.4 Data Flow Between Tables

Example: Project testimonial shown on homepage

1. `projects` stores the project record
2. `testimonials.project_id` references that project
3. `PortfolioRepository::getPublicTestimonials()` joins `testimonials` to `projects`
4. API returns `project_title`
5. Frontend displays testimonial + linked project name

Example: Footer quick links

1. `footer_links` stores records with `link_group`
2. `getFooterLinks('quick_links')` fetches one subset
3. `getFooterLinks('legal_links')` fetches another subset
4. API groups both under `footer_links`
5. `renderFooter()` writes them into separate DOM containers

## 9. Class and Method Breakdown

## 9.1 `App\Models\PortfolioRepository`

Purpose:
- central content repository for public portfolio, admin dashboard, project CRUD, user CRUD, messages, and shared settings

Important methods:
- `getSiteSettings()`: fetches key-value UI settings
- `getPrimaryProfile()`: fetches the public user profile
- `getSkillsByCategory()`: groups skills into `technical` and `soft`
- `getPublicProjects()`: fetches published projects for public API
- `getPublicTestimonials()`: fetches approved testimonials for public API
- `getPublicPosts()`: fetches published posts
- `getServices()`, `getTeamMembers()`, `getClients()`, `getAchievements()`, `getProcessSteps()`
- `getFooterLinks()`, `getContactSubjects()`
- `createMessage()`: inserts contact message
- `getDashboardStats()`: summary data for admin dashboard
- `createProject()`, `updateProject()`, `deleteProject()`: portfolio project CRUD
- `createUser()`, `updateUser()`, `deleteUser()`: admin user CRUD

When it is called:
- public API service layer
- procedural admin pages
- admin AJAX CRUD endpoints
- admin auth helper

## 9.2 `Core\Services\PublicContentModuleService`

Purpose:
- section-focused orchestration for the public site

Methods:
- `home()`: merged payload of all sections
- `site()`, `about()`, `skills()`, `projects()`, `testimonials()`, `posts()`, `services()`, `team()`, `clients()`, `achievements()`, `process()`, `contact()`, `footer()`, `cta()`
- `storeContact()`: validates and persists contact messages

When called:
- by `PublicContentController`

## 9.3 `Core\Controllers\Api\PublicContentController`

Purpose:
- map HTTP API requests to service calls

Methods:
- one per section endpoint
- validates query inputs like `limit`
- returns JSON via `ApiResponse`

When called:
- by `api/index.php`

## 9.4 `App\Core\Router`

Purpose:
- route matcher and dispatcher for the MVC app

Methods:
- `get()`, `post()`, `map()`, `dispatch()`

When called:
- through `bootstrap/app.php`

## 9.5 `App\Core\Auth`

Purpose:
- cookie/JWT authentication layer

Important methods:
- `login()`
- `logout()`
- `check()`
- `user()`
- `role()`
- `refresh()`

When called:
- MVC admin auth
- API auth controller
- admin include auth helper
- admin API middleware

## 9.6 `App\Models\Product`

Purpose:
- commerce product data access

Important methods:
- `paginate()`
- `findBySlug()`
- `adminList()`
- `find()`
- `create()`
- `update()`
- `delete()`
- `categories()`

When called:
- MVC public product pages
- MVC admin product management
- product API controller

## 9.7 `App\Models\Order`

Purpose:
- order creation and retrieval

Important methods:
- `createFromCart()`
- `forUser()`
- `find()`
- `findWithItems()`
- `all()`

When called:
- order API controller
- admin controller

## 9.8 `Core\Services\AdminDashboardModuleService`

Purpose:
- aggregate modular dashboard payload for admin panel

Methods:
- `overview()`

When called:
- `api/admin/dashboard.php`

## 10. Rendering Logic by Section

### Hero
- API sources: `settings`, `profile`, `social_links`, `resume_url`
- Renderer: `renderHero()`
- DOM targets: `#hero-title-prefix`, `#hero-title-name`, `#hero-description`, `#hero-profile-image`

### About
- API sources: `about_timeline`, `settings`, `profile`, `skills.technical`
- Renderer: `renderAbout()`
- DOM targets: `#about-timeline-list`, stat labels, `#about-tech-list`

### Skills
- API source: `skills`
- Renderer: `renderSkills()`
- DOM targets: `#skills-technical-list`, `#skills-soft-list`

### Projects
- API source: `projects`
- Renderer: `renderProjects()`
- DOM target: `#projects-grid`

### Testimonials
- API source: `testimonials`
- Renderer: `renderTestimonials()`
- DOM target: `#testimonials-grid`

### Blog
- API source: `posts`
- Renderer: `renderBlog()`
- DOM targets: `#blog-featured-post`, `#blog-posts-grid`

### Services
- API source: `services`
- Renderer: `renderServices()`
- DOM target: `#services-grid`

### Team
- API source: `team_members`
- Renderer: `renderTeam()`
- DOM target: `#team-grid`

### Clients
- API source: `clients`
- Renderer: `renderClients()`
- DOM target: `#clients-grid`

### Achievements
- API source: `achievements`
- Renderer: `renderAchievements()`
- DOM target: `#achievements-grid`

### Process
- API source: `process_steps`
- Renderer: `renderProcess()`
- DOM target: `#process-grid`

### Contact
- API source: `settings`, `profile`, `social_links`, `contact_subjects`
- Renderer: `renderContact()`
- DOM targets: `#contact-email`, `#contact-phone`, `#contact-address`, `#subject`

### Footer
- API source: `settings`, `profile`, `social_links`, `footer_links`, `services`
- Renderer: `renderFooter()`
- DOM targets: `#footer-quick-links`, `#footer-services-list`, `#footer-legal-links`

### CTA
- API source: `settings`
- Renderer: `renderCta()`
- DOM targets: `#cta-title-prefix`, `#cta-title-highlight`, `#cta-title-suffix`, button labels

## 11. Error Handling

## 11.1 API Error Handling

Public API:
- `api/index.php` catches `InvalidArgumentException` as validation errors
- catches all other `Throwable`
- logs details through `Logger::error()`
- returns structured JSON errors

Admin API:
- `api/admin/dashboard.php` wraps execution in `try/catch`
- logs failures
- returns `ApiResponse::error()`

## 11.2 Frontend Error Handling

In [assets/js/script.js](C:\xampp\htdocs\my-portfolio\assets\js\script.js):
- `fetchApi()` throws on non-success payloads
- `loadHomePage()` uses `Promise.allSettled()`, so one broken section does not prevent every other section from rendering
- failures are collected and shown as a partial-load notice
- `initContactForm()` shows inline success/error messages

This is a strong design choice: the homepage degrades partially rather than failing completely.

## 11.3 MVC/Admin Error Handling

MVC admin:
- `AdminController` uses `try/catch`
- failures become flash messages
- redirects back to edit/list pages

Procedural admin:
- AJAX CRUD endpoints return JSON with `success` and `message`
- caught exceptions are serialized into the response

Weakness:
- some legacy admin pages still contain static content and `alert()`-style UX
- error handling is inconsistent across MVC, modular API, and procedural admin layers

## 12. Improvements

## 12.1 Structural Improvements

1. Consolidate to one backend architecture
- today the repo contains MVC, modular API, and procedural admin simultaneously
- pick one primary application model and phase out duplicates

2. Split portfolio domain and commerce domain
- `PortfolioRepository` currently does too much
- separate repositories or services by domain:
  - `PortfolioContentRepository`
  - `AdminUserRepository`
  - `ProjectRepository`
  - `MessageRepository`

3. Move public JS renderers into modules
- `assets/js/script.js` is very large
- split by feature or section for maintainability

4. Unify response envelopes
- MVC `Response::json()` uses `status`
- modular API uses `success`
- standardize on one schema

## 12.2 Performance Improvements

1. Add server-side caching for `site_settings`
2. Cache assembled homepage payload in memory or file cache
3. Reduce number of parallel API calls by reusing `/public/home` for first render when appropriate
4. Add lazy loading for non-critical sections like blog/testimonials

## 12.3 Security Improvements

1. Remove or retire legacy helpers that bypass stricter layers
2. Add stronger authorization checks around all procedural admin endpoints
3. Avoid serving overly broad user payloads from admin AJAX endpoints
4. Enforce HTTPS in production for auth cookies
5. Rotate the default `APP_KEY` and `JWT_SECRET`
6. Add rate limiting on login and contact endpoints

## 12.4 Code Quality Improvements

1. Add automated tests for repository/service/controller layers
2. Add request DTO-style validation instead of ad hoc arrays
3. Introduce dedicated error classes
4. Add OpenAPI-style documentation for API endpoints
5. Replace inline SQL repetition with smaller query-specific repositories

## 13. Interview Framing Guidance

If you need to present this project in an interview, the most accurate framing is:

- It is a core PHP portfolio platform that evolved over time.
- The current public homepage is API-driven and hydrated by vanilla JavaScript.
- A modular public API layer sits on top of a shared repository and MySQL schema.
- The repo also contains a classic MVC app for commerce/product management and protected admin routes.
- A legacy procedural admin module still exists for portfolio CRUD and user management.
- The strongest architectural theme is reuse of a single repository/data layer across public API and admin management.

That framing shows that you understand not only the happy-path flow, but also the historical layering and tradeoffs present in a real-world evolving codebase.
