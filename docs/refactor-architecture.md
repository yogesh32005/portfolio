# Refactor Architecture

## Canonical Structure

```text
frontend/
|-- assets/
|   |-- css/
|   |-- images/
|   `-- js/
|-- components/
|-- includes/
|-- pages/
|   |-- api-preview.php
|   `-- home.php
`-- index.php

admin-panel/
|-- assets/
|   |-- css/
|   |-- images/
|   `-- js/
|-- auth/
|   |-- index.php
|   `-- login.php
|-- includes/
|   |-- auth.php
|   |-- bootstrap.php
|   |-- footer.php
|   `-- header.php
|-- modules/
|   |-- blog/
|   |-- messages/
|   |-- projects/
|   |-- settings/
|   |-- skills/
|   |-- testimonials/
|   `-- users/
|-- dashboard.php
|-- get_notifications.php
`-- notification_action.php
```

## Compatibility Layer

- `index.php` now boots `frontend/index.php`
- `admin.php` now redirects to `admin-panel/auth/login.php`
- `admin/` is retained only as compatibility shims
- `includes/` and `sections/` now proxy to `frontend/includes/` and `frontend/components/`

## Key File Mapping

| Old path | New canonical path |
| --- | --- |
| `index.php` | `frontend/index.php` |
| `includes/header.php` | `frontend/includes/header.php` |
| `includes/footer.php` | `frontend/includes/footer.php` |
| `sections/*.php` | `frontend/components/*.php` |
| `assets/*` | `frontend/assets/*` |
| `admin/index.php` | `admin-panel/dashboard.php` |
| `admin/login.php` | `admin-panel/auth/login.php` |
| `admin/auth.php` | `admin-panel/auth/index.php` |
| `admin/projects.php` | `admin-panel/modules/projects/index.php` |
| `admin/add_project.php` | `admin-panel/modules/projects/add_project.php` |
| `admin/update_project.php` | `admin-panel/modules/projects/update_project.php` |
| `admin/delete_project.php` | `admin-panel/modules/projects/delete_project.php` |
| `admin/get_projects_data.php` | `admin-panel/modules/projects/get_projects_data.php` |
| `admin/users.php` | `admin-panel/modules/users/index.php` |
| `admin/users/*.php` | `admin-panel/modules/users/*.php` |
| `admin/blog.php` | `admin-panel/modules/blog/index.php` |
| `admin/blog/*.php` | `admin-panel/modules/blog/*.php` |
| `admin/skills.php` | `admin-panel/modules/skills/index.php` |
| `admin/skills/*.php` | `admin-panel/modules/skills/*.php` |
| `admin/messages.php` | `admin-panel/modules/messages/index.php` |
| `admin/message_action.php` | `admin-panel/modules/messages/message_action.php` |
| `admin/profile.php` | `admin-panel/modules/settings/profile.php` |
| `admin/system_settings.php` | `admin-panel/modules/settings/system_settings.php` |
| `admin/download_backup.php` | `admin-panel/modules/settings/download_backup.php` |
| `admin/testimonials.php` | `admin-panel/modules/testimonials/index.php` |

## Refactor Pattern

- Views stay in PHP files with the same HTML and Tailwind structure
- Shared admin navigation/auth now lives in `admin-panel/includes/`
- Shared path resolution now lives in `admin-panel/includes/bootstrap.php`
- Database and validation logic still flow through `bootstrap/`, `app/`, `core/`, `config/`, and `api/`
- Legacy locations are wrappers only, so functionality is preserved while duplication is removed from the active architecture

## Migration Order

1. Use `frontend/index.php` and `admin-panel/` as the only canonical application surfaces.
2. Keep `app/`, `core/`, `config/`, and `api/` as the backend layer.
3. Treat `admin/`, `includes/`, and `sections/` as backward-compatibility shims only.
4. Move any future admin feature into `admin-panel/modules/<feature>/`.
5. Move any future public section into `frontend/components/` and compose it through `frontend/pages/home.php`.
