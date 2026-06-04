# Production Readiness Report

## Database Issues Fixed

- The repo shipped with two competing schemas: `portfolio_db.sql` for the actual portfolio app and `portfolio_admin.sql` for a different admin-oriented system. The application code was also pointing at a third schema, `portfolio_commerce`. The project is now standardized on `portfolio_db`.
- The old migration created unrelated commerce tables such as `products`, `orders`, `payments`, `cart_items`, and `wishlists`. It has been replaced with a portfolio production schema that matches the live code paths: `users`, `admin_sessions`, `activity_logs`, `categories`, `projects`, `posts`, `messages`, `skills`, `testimonials`, and `site_settings`.
- Redundant / unused tables in the provided SQL dumps were identified as schema drift: `messages1`, `messages2`, `blog_posts`, `admin_users`, and `admin_activity_logs`. These are intentionally not recreated in the production migration.
- The cleaned schema adds or preserves the constraints the code actually needs:
  - Unique keys on `users.username`, `users.email`, `categories.slug`, `categories.name`, `projects.slug`, `posts.slug`, and `site_settings.setting_key`
  - Foreign keys from `admin_sessions.user_id`, `activity_logs.user_id`, `projects.category_id`, `testimonials.project_id`, and `testimonials.approved_by`
  - Check constraints for JSON validity, project progress range, testimonial rating range, and safe project date ordering
  - Supporting indexes for common reads on messages, project status/featured/display order, skills ordering, public profile lookup, and testimonials

## Backend / Code Issues Fixed

- Unified the project on a single PDO-backed connection path by changing both [includes/database.php](/C:/xampp/htdocs/my-portfolio/includes/database.php:1) and [admin/config/database.php](/C:/xampp/htdocs/my-portfolio/admin/config/database.php:1) to use the shared app bootstrap and `App\Core\Database`.
- Added [app/models/PortfolioRepository.php](/C:/xampp/htdocs/my-portfolio/app/models/PortfolioRepository.php:1) as the shared data layer for:
  - public settings/profile/skills/projects/posts/testimonials reads
  - contact message persistence
  - admin dashboard stats
  - admin project CRUD reads
  - admin user CRUD and uniqueness validation
  - admin authentication lookups
- Reworked [functions.php](/C:/xampp/htdocs/my-portfolio/functions.php:1) to stop using ad hoc `mysqli_*` queries and instead call the shared repository with prepared PDO statements.
- Added real admin authentication via [admin/includes/auth.php](/C:/xampp/htdocs/my-portfolio/admin/includes/auth.php:1) and [admin/auth.php](/C:/xampp/htdocs/my-portfolio/admin/auth.php:1).
  - login now validates against `users.password_hash`
  - admin pages now require an authenticated `admin` or `moderator`
  - logout now clears the session properly
- Fixed admin API / AJAX endpoints that previously targeted wrong columns or even nonexistent classes:
  - [admin/add_project.php](/C:/xampp/htdocs/my-portfolio/admin/add_project.php:1)
  - [admin/get_project.php](/C:/xampp/htdocs/my-portfolio/admin/get_project.php:1)
  - [admin/get_projects_data.php](/C:/xampp/htdocs/my-portfolio/admin/get_projects_data.php:1)
  - [admin/update_user.php](/C:/xampp/htdocs/my-portfolio/admin/update_user.php:1)
  - [admin/api/user.php](/C:/xampp/htdocs/my-portfolio/admin/api/user.php:1)
  - [admin/users/add_user.php](/C:/xampp/htdocs/my-portfolio/admin/users/add_user.php:1)
  - [admin/users/delete_user.php](/C:/xampp/htdocs/my-portfolio/admin/users/delete_user.php:1)
  - [admin/users/get_user.php](/C:/xampp/htdocs/my-portfolio/admin/users/get_user.php:1)
  - [admin/users/get_users_data.php](/C:/xampp/htdocs/my-portfolio/admin/users/get_users_data.php:1)
- Hardened user and project creation rules:
  - password minimum length enforcement
  - email validation
  - unique username/email enforcement
  - URL normalization
  - automatic slug generation
  - category creation/lookup from incoming project category values
  - prevention of deleting the last admin account
- Repaired the newer MVC layer enough to stop querying nonexistent commerce columns/tables:
  - [app/models/User.php](/C:/xampp/htdocs/my-portfolio/app/models/User.php:1)
  - [app/controllers/AdminAuthController.php](/C:/xampp/htdocs/my-portfolio/app/controllers/AdminAuthController.php:1)
  - [app/models/Category.php](/C:/xampp/htdocs/my-portfolio/app/models/Category.php:1)
  - [app/models/Product.php](/C:/xampp/htdocs/my-portfolio/app/models/Product.php:1)
  - [app/models/Review.php](/C:/xampp/htdocs/my-portfolio/app/models/Review.php:1)
  - [app/models/Order.php](/C:/xampp/htdocs/my-portfolio/app/models/Order.php:1)

## Files Changed

- [.env](/C:/xampp/htdocs/my-portfolio/.env:1)
- [.env.example](/C:/xampp/htdocs/my-portfolio/.env.example:1)
- [functions.php](/C:/xampp/htdocs/my-portfolio/functions.php:1)
- [includes/database.php](/C:/xampp/htdocs/my-portfolio/includes/database.php:1)
- [admin/auth.php](/C:/xampp/htdocs/my-portfolio/admin/auth.php:1)
- [admin/login.php](/C:/xampp/htdocs/my-portfolio/admin/login.php:1)
- [admin/includes/auth.php](/C:/xampp/htdocs/my-portfolio/admin/includes/auth.php:1)
- [admin/includes/header.php](/C:/xampp/htdocs/my-portfolio/admin/includes/header.php:1)
- [admin/config/database.php](/C:/xampp/htdocs/my-portfolio/admin/config/database.php:1)
- [admin/add_project.php](/C:/xampp/htdocs/my-portfolio/admin/add_project.php:1)
- [admin/get_project.php](/C:/xampp/htdocs/my-portfolio/admin/get_project.php:1)
- [admin/get_projects_data.php](/C:/xampp/htdocs/my-portfolio/admin/get_projects_data.php:1)
- [admin/index.php](/C:/xampp/htdocs/my-portfolio/admin/index.php:1)
- [admin/messages.php](/C:/xampp/htdocs/my-portfolio/admin/messages.php:1)
- [admin/update_user.php](/C:/xampp/htdocs/my-portfolio/admin/update_user.php:1)
- [admin/api/user.php](/C:/xampp/htdocs/my-portfolio/admin/api/user.php:1)
- [admin/users/add_user.php](/C:/xampp/htdocs/my-portfolio/admin/users/add_user.php:1)
- [admin/users/delete_user.php](/C:/xampp/htdocs/my-portfolio/admin/users/delete_user.php:1)
- [admin/users/get_user.php](/C:/xampp/htdocs/my-portfolio/admin/users/get_user.php:1)
- [admin/users/get_users_data.php](/C:/xampp/htdocs/my-portfolio/admin/users/get_users_data.php:1)
- [app/config/app.php](/C:/xampp/htdocs/my-portfolio/app/config/app.php:1)
- [app/config/database.php](/C:/xampp/htdocs/my-portfolio/app/config/database.php:1)
- [app/controllers/AdminAuthController.php](/C:/xampp/htdocs/my-portfolio/app/controllers/AdminAuthController.php:1)
- [app/models/Category.php](/C:/xampp/htdocs/my-portfolio/app/models/Category.php:1)
- [app/models/Order.php](/C:/xampp/htdocs/my-portfolio/app/models/Order.php:1)
- [app/models/PortfolioRepository.php](/C:/xampp/htdocs/my-portfolio/app/models/PortfolioRepository.php:1)
- [app/models/Product.php](/C:/xampp/htdocs/my-portfolio/app/models/Product.php:1)
- [app/models/Review.php](/C:/xampp/htdocs/my-portfolio/app/models/Review.php:1)
- [app/models/User.php](/C:/xampp/htdocs/my-portfolio/app/models/User.php:1)
- [database/migrate.php](/C:/xampp/htdocs/my-portfolio/database/migrate.php:1)
- [database/migrations/001_portfolio_commerce.sql](/C:/xampp/htdocs/my-portfolio/database/migrations/001_portfolio_commerce.sql:1)

## Updated Schema Summary

- `users`: admin/moderator accounts plus public profile data
- `admin_sessions`: persistent admin session tracking
- `activity_logs`: auditable backend actions
- `categories`: shared taxonomy for projects
- `projects`: portfolio showcase entries
- `posts`: blog entries
- `messages`: contact form submissions
- `skills`: portfolio skills grouped by category
- `testimonials`: approved client feedback linked to projects and approvers
- `site_settings`: configurable site-wide content/settings

## Relationship Summary

- `admin_sessions.user_id -> users.id`
- `activity_logs.user_id -> users.id`
- `projects.category_id -> categories.id`
- `testimonials.project_id -> projects.id`
- `testimonials.approved_by -> users.id`

## Setup Instructions

1. Keep `.env` and `.env.example` pointing at `portfolio_db`.
2. Run `php database/migrate.php`.
3. Import or merge content from your existing `portfolio_db.sql` data as needed.
4. Access the public site from `http://localhost/my-portfolio`.
5. Access admin from `http://localhost/my-portfolio/admin/login.php`.
6. Default seeded admin email is `admin@yogeshmishra.com`. Use the password matching the seeded hash in your environment, or create/update users through SQL/admin flows before production deployment.

## Verification Performed

- `php -l` passed on the changed PHP files
- `php tests/smoke.php` passed
- `php database/migrate.php` completed successfully against `portfolio_db`

## Remaining Risks

- Several public section files still contain hardcoded presentation copy because the UI was locked; the backend now supports dynamic content, but not every static section has been converted to DB-driven rendering.
- The repository is the new source of truth, but the codebase still contains legacy/static admin pages that could be further consolidated into controller-driven routes in a future cleanup pass.
