# API Documentation

## Base URL
- Local XAMPP example: `http://localhost/my-portfolio/api`
- Public homepage aggregate endpoint: `GET /public/home`
- Contact-only public endpoint: `GET /public/contact`

All API responses are JSON and follow this shape:

```json
{
  "success": true,
  "data": {},
  "meta": {}
}
```

Error shape:

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "field": "Problem description"
  }
}
```

## REST CRUD Pattern
Every configured table supports the same reusable CRUD pattern:
- `GET /{resource}`: fetch all records
- `GET /{resource}/{id}`: fetch one record by primary key
- `POST /{resource}`: create a record
- `PUT /{resource}/{id}`: update a record
- `DELETE /{resource}/{id}`: delete a record

Example resources:
- `users`
- `categories`
- `projects`
- `posts`
- `messages`
- `contacts` (alias of `messages`)
- `skills`
- `testimonials`
- `site_settings`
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
- `admin_sessions`
- `auth_refresh_tokens`
- `activity_logs`
- `about_timeline_items`
- `services`
- `team_members`
- `client_logos`
- `achievements`
- `process_steps`
- `footer_links`
- `contact_subjects`

## Collection Endpoint Example
### `GET /projects`
Description: Returns all project records.

Sample request:
```http
GET /api/projects
```

Sample response:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Portfolio Website",
      "slug": "portfolio-website",
      "status": "published"
    }
  ],
  "meta": {}
}
```

### `POST /projects`
Description: Creates a new project.

Sample request:
```http
POST /api/projects
Content-Type: application/json
```

```json
{
  "category_id": 1,
  "title": "New Project",
  "slug": "new-project",
  "description": "API created project",
  "technologies": ["PHP", "MySQL"],
  "featured": true,
  "status": "draft"
}
```

Sample response: `201 Created`

## Single Record Endpoint Example
### `GET /projects/1`
Description: Fetches one project.

### `PUT /projects/1`
Description: Updates only the fields sent in the request body.

```json
{
  "title": "Updated Project Title",
  "featured": false
}
```

### `DELETE /projects/1`
Description: Deletes the record.

```json
{
  "success": true,
  "data": {
    "deleted": true,
    "id": "1"
  },
  "meta": {}
}
```

## Public UI Endpoints
### `GET /public/home`
Description: Returns all datasets needed by the existing landing page UI without changing the design.

Returned groups:
- `settings`
- `profile`
- `social_links`
- `resume_url`
- `skills`
- `projects`
- `posts`
- `testimonials`
- `about_timeline`
- `services`
- `team_members`
- `clients`
- `achievements`
- `process_steps`
- `contact_subjects`
- `footer_links`

### `GET /public/contact`
Description: Returns only contact-specific content and subject options.

### `POST /contacts`
Description: Stores a public contact form submission in the `messages` table.

Request body:
```json
{
  "name": "Aman Verma",
  "email": "aman@example.com",
  "phone": "+91 9999999999",
  "subject": "web-development",
  "message": "I need a portfolio website."
}
```

Success response: `201 Created`

Validation errors: `422 Unprocessable Entity`

## Request Parameters
- Path parameters: the resource id, for example `/projects/1`
- Query parameters: optional equality filters for list endpoints, for example `/projects?status=published`
- JSON body: required for `POST` and `PUT`

## Status Codes
- `200 OK`: successful read, update, or delete
- `201 Created`: successful create
- `400 Bad Request`: malformed request
- `404 Not Found`: endpoint or record missing
- `405 Method Not Allowed`: unsupported HTTP method
- `422 Unprocessable Entity`: validation problem
- `500 Internal Server Error`: unexpected server or database error

## Security Notes
- Uses PDO prepared statements
- Sanitizes and normalizes scalar and JSON values
- Validates contact submissions
- Restricts CRUD access to an internal allowlist of known tables/resources

## Frontend Fetch Example
```js
fetch('./api/public/home')
  .then(response => response.json())
  .then(result => {
    if (!result.success) throw new Error(result.message);
    console.log(result.data.projects);
  });
```

Contact submit example:
```js
fetch('./api/contacts', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Aman',
    email: 'aman@example.com',
    subject: 'consultation',
    message: 'Let us build something together.'
  })
});
```

## Testing
- Browser: open `http://localhost/my-portfolio/api/projects`
- Postman: import the base URL and test each CRUD method
- PHP UI: open `http://localhost/my-portfolio/` and confirm content loads from `/api/public/home`

## Database File
Use [`database/portfolio_api_schema.sql`](../database/portfolio_api_schema.sql) to create all tables and insert dummy data.
