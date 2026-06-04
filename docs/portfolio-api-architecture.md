# Portfolio API Architecture

## Updated Flow

- `index.php` keeps the homepage layout and section containers only.
- `assets/js/script.js` calls section-based REST endpoints under `/api/public/*`.
- `api/index.php` acts as the single front controller for public API requests.
- `api/routes/public.php` holds explicit route definitions.
- `core/Controllers/Api/PublicContentController.php` validates requests and returns JSON responses.
- `core/Services/PublicContentModuleService.php` aggregates homepage section data.
- `app/models/PortfolioRepository.php` remains the data-access layer for portfolio content.

## Public Endpoints

- `GET /api/public/site`
- `GET /api/public/about`
- `GET /api/public/skills`
- `GET /api/public/projects?limit=6&featured=0`
- `GET /api/public/testimonials?limit=4&featured=0`
- `GET /api/public/posts?limit=4`
- `GET /api/public/services`
- `GET /api/public/team`
- `GET /api/public/clients`
- `GET /api/public/achievements`
- `GET /api/public/process`
- `GET /api/public/contact`
- `GET /api/public/footer`
- `GET /api/public/cta`
- `GET /api/public/home`
- `POST /api/public/contact-messages`

## Database Notes

- No new tables were required for the homepage conversion because `projects`, `services`, `testimonials`, `skills`, `about_timeline_items`, `team_members`, `client_logos`, `achievements`, `process_steps`, `footer_links`, and `contact_subjects` already support normalized section content.
- `projects.category_id` and `testimonials.project_id` are already normalized through foreign keys.
- JSON columns such as `projects.technologies`, `services.features`, and `team_members.skills` are acceptable for repeatable UI lists, though they should stay limited to presentation metadata rather than relational business data.
- Existing indexes on status, featured, display order, and foreign keys are appropriate for the public listing queries used by the homepage.
