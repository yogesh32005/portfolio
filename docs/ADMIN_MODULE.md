# Admin Module Documentation

## Project Overview

The admin module powers the operational side of the portfolio application. It provides authenticated access for administrators and moderators to review dashboard metrics, manage projects, manage admin users, inspect inbound messages, review blog/testimonial content, update their own profile, and control website-level system settings.

The module runs on:

- Frontend: server-rendered HTML with Tailwind-based UI and focused page-level JavaScript
- Backend: core PHP with a shared repository layer
- Database: MySQL using PDO with prepared statements

## Admin Module Architecture

The admin area is split into three layers:

1. Presentation layer
   Files under `admin/*.php` render the dashboard and admin pages.

2. Security and bootstrap layer
   `admin/includes/auth.php`, `bootstrap/init.php`, `app/core/Auth.php`, and `app/core/Csrf.php` handle authentication, user resolution, JWT-backed cookies, and CSRF protection.

3. Data access layer
   `app/Models/PortfolioRepository.php` centralizes reads/writes for users, projects, messages, posts, testimonials, and settings.

## Folder Structure

Relevant admin files:

- `admin/index.php`
  Dashboard overview with repository-backed counts and summaries.

- `admin/login.php`
  Admin sign-in form with CSRF token.

- `admin/auth.php`
  Login/logout controller for admin access.

- `admin/projects.php`
  Fully functional project management UI with search, filtering, create, update, delete, and image upload.

- `admin/users.php`
  Fully functional user management UI with search, filtering, create, update, and delete.

- `admin/messages.php`
  Message review screen with live filtering plus secure read/delete actions.

- `admin/blog.php`
  Full blog CRUD UI with search, filtering, scheduling, and image upload.

- `admin/testimonials.php`
  Live database-backed overview of testimonials, ratings, and approval state.

- `admin/profile.php`
  Dedicated admin profile module for personal details, avatar upload, and password changes.

- `admin/settings.php`
  Backward-compatible redirect to `admin/profile.php`.

- `admin/system_settings.php`
  Website-level controls for meta settings, module toggles, maintenance mode, backups, and logs.

- `admin/skills.php`
  Full skills CRUD UI backed by the shared `skills` table.

- `admin/download_backup.php`
  Secure authenticated download endpoint for backup files stored in `/backups/`.

- `admin/get_notifications.php`
  JSON endpoint for loading live admin notifications.

- `admin/notification_action.php`
  JSON endpoint for marking notifications as read.

- `admin/get_projects_data.php`
  JSON endpoint for refreshing project data in the UI.

- `admin/add_project.php`
  JSON endpoint for creating projects.

- `admin/update_project.php`
  JSON endpoint for updating projects.

- `admin/delete_project.php`
  JSON endpoint for deleting projects.

- `admin/users/get_users_data.php`
  JSON endpoint for refreshing user data in the UI.

- `admin/users/add_user.php`
  JSON endpoint for creating users.

- `admin/users/update_user.php`
  JSON endpoint for updating users.

- `admin/users/delete_user.php`
  JSON endpoint for deleting users.

- `admin/message_action.php`
  Form endpoint for marking messages as read and deleting them.

- `app/models/SystemSettingsModel.php`
  Shared model for system settings, backup records, and activity log reads.

- `app/services/BackupService.php`
  Generates SQL backups, stores them under `/backups/`, and records backup logs.

- `app/services/MaintenanceModeService.php`
  Enforces maintenance mode for public traffic while allowing admin access.

- `app/services/AdminActivityLogService.php`
  Centralized writer for admin login, logout, profile, backup, and system-setting activity logs.

- `app/controllers/SystemSettingsController.php`
  MVC-aligned controller for the new system settings module.

- `app/views/admin/system-settings.php`
  MVC-aligned admin view for system settings.

## API Endpoints

### `POST /admin/auth.php`

Authenticates an admin user.

Request fields:

- `_token`
- `username`
- `password`

Response:

- Redirect to `/admin/index.php` on success
- Redirect to `/admin/login.php` with flash error on failure

### `GET /admin/get_projects_data.php`

Returns current project statistics and list.

Response shape:

```json
{
  "success": true,
  "stats": {
    "totalProjects": 2,
    "published": 1,
    "inProgress": 1,
    "draft": 0
  },
  "projects": []
}
```

### `POST /admin/add_project.php`

Creates a project.

Request fields:

- `_token`
- `title`
- `slug` optional
- `description`
- `full_description` optional
- `category` optional
- `status`
- `progress`
- `project_url` optional
- `github_url` optional
- `image_url` optional
- `technologies` optional comma-separated or JSON array
- `display_order` optional
- `start_date` optional
- `end_date` optional
- `featured` optional

Response shape:

```json
{
  "success": true,
  "message": "Project created successfully!",
  "project_id": 3
}
```

### `POST /admin/update_project.php`

Updates an existing project.

Additional required field:

- `project_id`

### `POST /admin/delete_project.php`

Deletes a project.

Request fields:

- `_token`
- `project_id`

The project form also supports:

- `image_file` optional uploaded image file

### `GET /admin/users/get_users_data.php`

Returns current user stats and user list.

Response shape:

```json
{
  "success": true,
  "stats": {
    "totalUsers": 2,
    "activeUsers": 2,
    "adminUsers": 1,
    "moderatorUsers": 1
  },
  "users": []
}
```

### `POST /admin/users/add_user.php`

Creates a user.

Request fields:

- `_token`
- `full_name`
- `username`
- `email`
- `password`
- `confirm_password`
- `role`
- `is_active`
- `phone` optional
- `bio` optional
- `location` optional
- `website` optional
- `github_url` optional
- `linkedin_url` optional
- `public_profile` optional

### `POST /admin/users/update_user.php`

Updates an existing user.

Additional required field:

- `user_id`

### `POST /admin/users/delete_user.php`

Deletes a user.

Request fields:

- `_token`
- `user_id`

### `POST /admin/message_action.php`

Secure message action endpoint.

Request fields:

- `_token`
- `message_id`
- `action`

Valid actions:

- `mark_read`
- `delete`

### `GET /admin/get_notifications.php`

Returns unread count plus recent notifications for the signed-in admin user.

### `POST /admin/notification_action.php`

Marks an admin notification as read.

Request fields:

- `_token`
- `notification_id`
- `action=mark_read`

### `GET /admin/blog/get_posts_data.php`

Returns blog stats plus the full post list.

### `POST /admin/blog/add_post.php`

Creates a blog post.

Request fields:

- `_token`
- `title`
- `slug` optional
- `excerpt` optional
- `content`
- `category`
- `tags` optional comma-separated or JSON array
- `status`
- `scheduled_at` optional
- `featured_image` optional
- `featured_image_file` optional uploaded image file

### `POST /admin/blog/update_post.php`

Updates an existing blog post.

Additional required field:

- `post_id`

### `POST /admin/blog/delete_post.php`

Deletes a blog post.

Request fields:

- `_token`
- `post_id`

### `GET /admin/skills/get_skills_data.php`

Returns skill stats plus the full skills list.

### `POST /admin/skills/add_skill.php`

Creates a skill.

Request fields:

- `_token`
- `skill_name`
- `skill_level`
- `category`
- `icon_class` optional
- `display_order` optional
- `is_active` optional

### `POST /admin/skills/update_skill.php`

Updates an existing skill.

Additional required field:

- `skill_id`

### `POST /admin/skills/delete_skill.php`

Deletes a skill.

Request fields:

- `_token`
- `skill_id`

## Database Schema

Primary admin tables used by this module:

### `users`

Important columns:

- `id`
- `username`
- `email`
- `password_hash`
- `full_name`
- `role`
- `avatar_url`
- `last_login`
- `is_active`
- `phone`
- `bio`
- `location`
- `website`
- `github_url`
- `linkedin_url`
- `twitter_url`
- `instagram_url`
- `public_profile`
- `created_at`
- `updated_at`

### `projects`

Important columns:

- `id`
- `category_id`
- `title`
- `slug`
- `description`
- `full_description`
- `image_url`
- `demo_url`
- `github_url`
- `technologies`
- `featured`
- `status`
- `display_order`
- `progress`
- `start_date`
- `end_date`
- `created_at`
- `updated_at`

### `messages`

Important columns:

- `id`
- `name`
- `email`
- `phone`
- `subject`
- `message`
- `is_read`
- `is_archived`
- `created_at`
- `updated_at`

### `posts`

Important columns:

- `id`
- `title`
- `slug`
- `excerpt`
- `content`
- `featured_image`
- `category`
- `tags`
- `status`
- `views`
- `created_at`
- `updated_at`

### `skills`

Important columns:

- `id`
- `name`
- `category`
- `proficiency`
- `icon_class`
- `display_order`
- `is_active`
- `created_at`

Admin note:

- UI field `skill_name` maps to database column `name`
- UI field `skill_level` maps to database column `proficiency`

### `notifications`

Important columns:

- `id`
- `user_id`
- `title`
- `body`
- `is_read`
- `created_at`

### `testimonials`

Important columns:

- `id`
- `project_id`
- `approved_by`
- `client_name`
- `client_company`
- `client_position`
- `content`
- `rating`
- `featured`
- `status`
- `approved_at`
- `created_at`

### `site_settings`

Important columns:

- `id`
- `setting_key`
- `setting_value`
- `setting_type`
- `description`
- `created_at`
- `updated_at`

### `backups_log`

Important columns:

- `id`
- `filename`
- `file_path`
- `file_size`
- `backup_type`
- `status`
- `notes`
- `created_by`
- `created_at`

### Relations

- `projects.category_id -> categories.id`
- `testimonials.project_id -> projects.id`
- `testimonials.approved_by -> users.id`
- `backups_log.created_by -> users.id`
- authentication refresh tokens link back to `users.id`

## Security Model

The admin module now enforces:

- Authentication checks on all protected admin screens and JSON handlers
- Role-based access limited to `admin` and `moderator`
- CSRF validation on admin login/logout and all destructive/mutating admin POST endpoints
- Password hashing using PHP `password_hash`
- Prepared statements via PDO for repository writes and filtered reads
- Output escaping with `htmlspecialchars` in templates
- Uploaded image validation by MIME type, extension, and size limit
- Uploaded files stored under `public/uploads/projects`, `public/uploads/blog`, `public/uploads/avatars`, and `public/uploads/branding`
- Backup files stored under `/backups/` with direct web access denied through Apache rules

## Setup Instructions

1. Configure database credentials in `.env`.
2. Import one of the provided schema files:
   Recommended: `database/portfolio_api_schema.sql`
3. Apply `database/migrations/003_admin_system_settings.sql` if your database predates the profile/system settings split.
4. Ensure the web server can write to:
   - `public/uploads/`
   - `backups/`
5. Ensure XAMPP Apache and MySQL are running.
6. Open the project from the configured local host path.
7. Navigate to `/admin/login.php`.
8. Sign in with an active admin or moderator account.

## How To Use The Admin Panel

### Dashboard

Use the dashboard to monitor project counts, message counts, user totals, approved testimonial totals, and live admin notifications.

### Image Upload Flow

Project, blog, profile avatar, and branding uploads follow this flow:

1. The admin selects an image file in the form.
2. The form submits as `multipart/form-data` using `FormData`.
3. Server-side upload handling validates extension, MIME type, and 5MB size limit.
4. The file is stored in a scoped directory such as `public/uploads/projects`, `public/uploads/blog`, `public/uploads/avatars`, or `public/uploads/branding`.
5. The final public URL is saved into the appropriate database column or `site_settings` key.
6. The admin UI re-renders using the stored image path.

### Projects

- Search by title, category, or technology
- Filter by status
- Create new projects
- Update project metadata
- Upload a project image from the add/edit modal
- Delete obsolete projects

### Users

- Search by name, username, email, role, or location
- Filter by role and status
- Create admin/moderator accounts
- Update profile and visibility data
- Delete users except the currently signed-in account through the UI

### Messages

- Filter inbox items by read state
- Search by sender or message text
- Mark unread messages as read
- Delete processed messages

### Blog System Usage

- Create a post from the `Create New Blog` button
- Edit existing posts from the post card actions
- Delete posts from the post card actions
- Set status to `draft`, `published`, or `scheduled`
- Upload a featured image or provide an image URL
- Use comma-separated tags in the form and they are normalized into JSON

### Skills Module Usage

- Open the module from the sidebar or from Profile/System Settings navigation
- Add a skill with name, level, category, icon, and order
- Edit or delete existing skills
- Active/inactive status controls whether the skill remains enabled for frontend use

### Blog and Testimonials

These pages now surface live content and operational metrics from the database so admins can audit current content safely.

### Profile vs System Settings

`Profile` is for the signed-in administrator's personal account data:

- full name
- email
- phone
- location
- bio
- personal social/profile links
- avatar image
- password changes

`System Settings` is for website-level behavior and public branding:

- site title and brand name
- SEO meta description and keywords
- logo and favicon
- hero and about copy
- public social/contact details
- maintenance mode
- module visibility toggles
- backup controls and logs

### Profile Module Usage

Use the profile page to update:

- Admin identity details
- Profile avatar
- Password
- Personal social links

### System Settings Usage

Use the system settings page to update:

- Site title and brand name
- Meta description and keywords
- Site contact information
- Hero text
- About copy
- Global social links stored in `site_settings`
- Module enable/disable toggles
- Maintenance mode and maintenance message
- Monthly backup schedule

### Backup System Usage

1. Open `System Settings`.
2. Click `Create Backup Now` to generate a manual SQL dump.
3. Backup files are written to `/backups/`.
4. Each backup is recorded in `backups_log`.
5. Download backups from the admin backup table through `admin/download_backup.php?id={id}`.
6. If monthly backups are enabled, a backup is created automatically the first time an admin visits on or after the configured day of the month.

### Maintenance Mode Behavior

- When maintenance mode is enabled, public pages return a maintenance page with HTTP `503`.
- Public API routes also return HTTP `503` JSON responses.
- Admin routes remain available so administrators can still sign in and turn maintenance mode off.
- Static uploaded/admin assets remain accessible so the admin UI continues rendering correctly.

## MVC Structure Note

The current project still has a legacy direct-admin layer under `admin/`, but this update also adds MVC-aligned system settings files:

- `app/controllers/SystemSettingsController.php`
- `app/models/SystemSettingsModel.php`
- `app/views/admin/system-settings.php`

The existing MVC-aligned skills files remain in place as well:

- `app/controllers/SkillsController.php`
- `app/models/Skill.php`
- `app/views/admin/skills.php`
