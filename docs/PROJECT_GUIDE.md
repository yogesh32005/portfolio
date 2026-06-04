# Portfolio Commerce Rebuild

## Overview
This project was transformed from a mixed portfolio/admin codebase into a production-oriented PHP MVC application with secure authentication, REST APIs, and an extensible e-commerce data model.

## Tech Stack
- Core PHP 8+
- MySQL / MariaDB
- HTML, CSS, JavaScript
- PDO for database access
- Apache with `.htaccess` front controller routing

## Folder Structure
- `app/controllers`: Web and API controllers
- `app/models`: Database-backed domain models
- `app/views`: Server-rendered templates
- `app/core`: Router, config, request/response, auth, CSRF, session
- `app/middleware`: Auth and role guards
- `bootstrap`: Application bootstrap
- `public`: Front controller and web rewrite rules
- `routes`: Web and API route maps
- `database/migrations`: SQL schema
- `tests`: Smoke tests and API examples
- `docs`: Project documentation

## Features
- Login, register, logout, forgot/reset password
- Role-ready access control with `admin` and `user`
- Product, category, subcategory-ready schema
- Cart and order creation
- Coupon discount support
- Review and rating schema
- Notification schema and order alerts
- Invoice page rendering
- Search, filters, and pagination
- REST API response standardization

## Security Improvements
- Replaced raw SQL in the new application layer with PDO prepared statements
- Added CSRF protection for mutating web forms
- Added secure session initialization and password hashing with bcrypt
- Added API token authentication middleware
- Hardened several legacy endpoints that previously accepted injectable input

## API Format
All new APIs return:

```json
{
  "status": true,
  "message": "Readable status text",
  "data": {}
}
```

## Database Schema
Primary tables:
- `users`
- `password_resets`
- `categories`
- `products`
- `wishlists`
- `cart_items`
- `coupons`
- `orders`
- `order_items`
- `payments`
- `reviews`
- `notifications`

## Setup
1. Copy `.env.example` to `.env`.
2. Update database values and set `APP_URL` / `BASE_URL` to your project root URL such as `http://localhost/my-portfolio`.
3. Run `php database/migrate.php`.
4. Point Apache/Nginx to `public/` or access through the root bootstrap.

## Deployment
### Apache
- Enable `mod_rewrite`
- Set document root to `public`
- Keep `.env` outside web-accessible paths where possible

### Nginx
- Use `try_files $uri $uri/ /index.php?$query_string;`
- Pass PHP requests to PHP-FPM

### Shared Hosting
- If you cannot change the document root, keep the root `index.php` as the bootstrap proxy to `public/index.php`.
- Upload `.env`, `app`, `bootstrap`, `database`, and `public`.

## Path Handling
- `APP_URL` / `BASE_URL` define the canonical project root URL.
- Use `app_url()` or `base_url()` for links, redirects, and API endpoints.
- The root `.htaccess` forwards requests into `public/index.php` without hardcoding the project folder name.

## Payment Integration Notes
- Schema supports `stripe` and `razorpay` transactions in the `payments` table.
- Add live checkout and webhook verification once API keys are supplied in `.env`.
- Current order flow is payment-ready but intentionally keyless in local development.

## Interview Readiness
- Clear MVC boundaries
- Safer database access patterns
- Production config via environment variables
- Documented migration and deployment flow
- Expandable API and domain model
