JWT Authentication

Overview
- Authentication is now JWT-only.
- PHP sessions are not used in active application code.
- Access tokens are stored in the `access_token` HTTP-only cookie and expire after 15 minutes.
- Refresh tokens are stored in the `refresh_token` HTTP-only cookie and expire after 30 days.
- Refresh tokens are hashed in `auth_refresh_tokens` and revoked on logout and on refresh rotation.

Token Flow
1. Login validates the user credentials.
2. The server issues:
   - an access JWT with `type=access`, `sub=user_id`, `role`, `jti`, and 15-minute expiry
   - a refresh JWT with `type=refresh`, `sub=user_id`, `role`, `jti`, and 30-day expiry
3. Both tokens are written to secure cookies:
   - `HttpOnly=true`
   - `SameSite=Lax` by default
   - `Secure=true` automatically when HTTPS is enabled, or by `AUTH_COOKIE_SECURE=true`
4. Protected routes read the access token from the cookie and verify the JWT signature, issuer, type, and expiry.
5. When the access token expires, `POST /refresh-token` or `POST /api/auth/refresh-token` reads the refresh token cookie, validates it, checks the hashed token record in the database, revokes the old refresh token, and rotates both cookies.
6. Logout clears both cookies and revokes the active refresh token row.

Cookie Usage
- `access_token`
  - Purpose: authorize protected web and API requests
  - Expiry: 15 minutes
  - Flags: HTTP-only, SameSite, Secure on HTTPS
- `refresh_token`
  - Purpose: obtain new access tokens without re-entering credentials
  - Expiry: 30 days
  - Flags: HTTP-only, SameSite, Secure on HTTPS
- `csrf_token`
  - Purpose: double-submit CSRF protection for form posts
  - Expiry: 24 hours
  - Flags: SameSite, not HTTP-only so forms or JS can echo it if needed

Endpoints
- `POST /admin/login`
  - Form login for admin UI
  - Sets `access_token` and `refresh_token` cookies
  - Redirects to `/admin/dashboard`
- `POST /admin/logout`
  - Requires CSRF token
  - Revokes refresh token and clears cookies
- `POST /refresh-token`
  - Reads refresh token from cookie
  - Rotates refresh token
  - Issues a new access token cookie
  - Returns JSON
- `POST /api/auth/login`
  - JSON login endpoint
  - Sets auth cookies and returns user metadata
- `POST /api/auth/register`
  - Creates a moderator account, sets auth cookies, and returns the user
- `POST /api/auth/refresh-token`
  - API refresh endpoint
  - Reads refresh token from cookie and rotates cookies
- `POST /api/auth/logout`
  - Clears cookies and revokes the stored refresh token

Middleware
- `App\Middleware\AuthMiddleware`
  - Reads the access token cookie
  - Verifies the JWT
  - Returns `401` for APIs and redirects to `/admin/login` for web requests
- `App\Middleware\AdminAuthMiddleware`
  - Extends auth enforcement with `admin` role checks for admin pages
- `App\Middleware\RoleMiddleware`
  - Enforces `admin` role for protected admin APIs

Database
- `auth_refresh_tokens`
  - `user_id`
  - `jti`
  - `token_hash`
  - `ip_address`
  - `user_agent`
  - `last_used_at`
  - `expires_at`
  - `revoked_at`

Configuration
- `JWT_SECRET`
- `JWT_ISSUER`
- `JWT_ACCESS_TTL`
- `JWT_REFRESH_TTL`
- `JWT_ACCESS_COOKIE`
- `JWT_REFRESH_COOKIE`
- `AUTH_COOKIE_SECURE`
- `AUTH_COOKIE_SAME_SITE`
- `CSRF_COOKIE_SAME_SITE`
