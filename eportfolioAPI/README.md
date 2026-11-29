# ePortfolio API

Laravel 13 + MongoDB backend for the ePortfolio site. It serves a read-only
public JSON API and a Blade admin panel for editing projects, blog posts,
experience, metrics, skills, tech skills and work history.

There is no SQL database: application data, users, sessions metadata and
activity logs all live in MongoDB. Sessions and cache deliberately use the
file driver so the app still boots when MongoDB is unreachable.

**Stack:** PHP 8.3 · Laravel 13 · MongoDB 7 (`mongodb/laravel-mongodb`) ·
Blade + Alpine.js · Tailwind CSS 4 · Vite 8

## Requirements

- PHP 8.3 with `ext-mongodb` (and `gd`, `zip`, `bcmath` for uploads/images)
- Composer 2
- Node.js 20+
- MongoDB 7 (local, Docker, or Atlas)
- Docker (optional, for MongoDB and for the production image)

## Quick start

```bash
# 1. Install PHP + JS dependencies
composer install
npm install

# 2. Configure
cp .env.example .env
php artisan key:generate
# Edit .env: MONGODB_URI, MONGODB_DATABASE, ADMIN_NAME/EMAIL/PASSWORD

# 3. Start MongoDB (skip if you already have one on 127.0.0.1:27017)
docker compose up -d --wait mongo

# 4. Create the schema-free collections, seed content and the admin user
php artisan migrate:fresh --seed
php artisan storage:link

# 5. Build assets and run
npm run build
php artisan serve
```

Then open:

- `http://localhost:8000/` — portfolio landing page
- `http://localhost:8000/admin/login` — admin panel (credentials from `.env`)
- `http://localhost:8000/api/v1/projects` — public API
- `http://localhost:8000/docs` — interactive API reference
- `http://localhost:8000/up` — health check

`AdminUserSeeder` refuses to create an account without `ADMIN_PASSWORD`, so a
deployment cannot accidentally ship `admin@example.com` / `password`.

## Tests

The Feature suite talks to a real MongoDB and drops collections, so it runs
only against a database named `eportfolio_testing` (pinned in `phpunit.xml`,
enforced by `tests/TestCase.php`).

```bash
docker compose up -d --wait mongo
php artisan test                 # full suite
php artisan test --testsuite=Unit  # no database required
```

Formatting is enforced by Pint:

```bash
vendor/bin/pint --test   # check
vendor/bin/pint          # fix
```

## API

Every endpoint is read-only and unauthenticated, under `/api/v1`:

```
GET /api/v1/blogs                  GET /api/v1/projects
GET /api/v1/blogs/{slug}           GET /api/v1/projects/{id}
GET /api/v1/experiences            GET /api/v1/skills
GET /api/v1/metrics                GET /api/v1/tech-skills
GET /api/v1/work-histories         GET /api/v1/tech-skills/{category}
GET /api/v1/work-histories/{id}
```

- Interactive reference: `/docs`
- Raw OpenAPI 3 schema: `/openapi.yaml` ([`docs/openapi.yaml`](docs/openapi.yaml))
- Human-readable guide: [`docs/api.md`](docs/api.md)

When MongoDB is unavailable (or a collection has never been seeded), the API
serves the fallback content in `database/mock-data.json` and marks the
response with `X-Data-Source: mock` and `X-Data-Degraded: mongo-unavailable`,
plus a `no-store` cache directive. It does not pretend the data is live.

## Admin panel

`/admin` is protected by a session guard and an `is_admin` check; content
changes are written to the activity log by `ActivityObserver`. See
[`docs/admin-setup.md`](docs/admin-setup.md) for the dashboard tour and
troubleshooting.

## Deployment

`docker/Dockerfile` builds a production image with **php-fpm + nginx** (the
PHP built-in server is not used), and `docker/start.sh` supervises both
processes. `render.yaml` at the repo root deploys it; do not set a
`startCommand` there — the image's CMD must run. The service answers `/up`.

Required production environment: `APP_KEY`, `APP_ENV=production`,
`APP_DEBUG=false`, `APP_URL`, `MONGODB_URI`, `MONGODB_DATABASE`, and
`ADMIN_*` if you seed the admin account.

On every boot the container runs `docker/init-db.sh` → `php artisan db:init`
before php-fpm starts:

- **Empty database** — applies migrations, seeds the content from
  `database/mock-data.json`, and creates the admin account from
  `ADMIN_EMAIL`/`ADMIN_PASSWORD`.
- **Any collection already has data** — applies pending migrations, then
  seeds only content collections that are still empty (e.g. a collection added
  by a new release). Populated collections are never truncated, so redeploys
  do not overwrite content edited in the admin panel.
- **MongoDB unreachable** — skips the bootstrap, starts anyway and serves the
  fallback content; the next boot retries.

The same command can be run by hand in a running container:
`docker exec <container> /init-db.sh`.

## Project layout

```
app/
  Enums/                  ProjectStatus, TechCategory
  Http/Controllers/Api/V1 Public read-only API
  Http/Controllers/Admin Blade CRUD + dashboard
  Http/Middleware/        IsAdmin, TrustProxies, FlagDegradedResponse
  Models/                 Mongo-backed Eloquent models
  Services/               MockDataService, GitHubMetricsService
  Support/                MongoProbe, MongoSchema, DegradedMode
database/
  mock-data.json          Single source of fallback/seed content
  seeders/                Admin, content, activity
docker/                   Dockerfile, nginx, php-fpm, supervisor
docs/                     API, OpenAPI, admin setup
resources/views/          Landing page + admin Blade views
routes/                   api.php (public API), web.php (landing + admin)
tests/                    PHPUnit Unit + Mongo-backed Feature suites
```
