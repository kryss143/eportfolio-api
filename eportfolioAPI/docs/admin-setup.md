# Admin Dashboard Setup

## Prerequisites

- PHP 8.3+
- Composer
- Node.js 18+
- MongoDB 7+ (a local install, or the Compose service in the Quick Start below)
- `ext-mongodb` PHP extension

## Quick Start

```bash
cd eportfolio-api/eportfolioAPI

# 0. Start MongoDB (skip if you already run one on 127.0.0.1:27017)
docker compose up -d --wait mongo

# 1. Install dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Edit .env with your MongoDB connection
MONGODB_URI=mongodb://127.0.0.1:27017
MONGODB_DATABASE=eportfolio
ADMIN_NAME="Your Name"
ADMIN_EMAIL="you@example.com"
ADMIN_PASSWORD="your-secure-password"

# 4. Seed the database
#    (the production container does this automatically on boot via
#    `php artisan db:init`: full migrate + seed when empty, otherwise pending
#    migrations plus backfill of empty content collections)
php artisan migrate:fresh --seed

# 5. Create storage link (for image uploads)
php artisan storage:link

# 6. Build frontend assets
npm run build

# 7. Start the server
php artisan serve
```

## Running the Tests

`php artisan test` needs a reachable MongoDB, because the Feature suite creates and drops collections. The Compose service from step 0 is enough:

```bash
# Start MongoDB if it is not already running
docker compose up -d --wait mongo

# Full suite (Unit + Feature)
php artisan test

# Unit tests only (no database required)
php artisan test --testsuite=Unit
```

Tests run against `MONGODB_DATABASE=eportfolio_testing` (pinned in `phpunit.xml`), so the `eportfolio` database you seed for development is never touched. `tests/TestCase.php` refuses to run if the database name is anything else. Stop the service with `docker compose down`; the data survives in the `mongo-data` volume.

## First Login

1. Open `http://localhost:8000/admin/login`
2. Enter the admin email and password from your `.env`
3. You'll be redirected to the dashboard

## What's Included

### Dashboard
- KPI cards: projects, blogs, tech skills, users
- Projects by status chart
- Skills by category breakdown
- Needs attention panel
- Recent blog posts
- Recent activity feed

### Content Management
- **Projects**: Full CRUD, image uploads, featured toggle, status management
- **Blog Posts**: Full CRUD, publish/unpublish toggle, slug management
- **Experience**: Edit experience summary (position, years, project counts)
- **Metrics**: Edit portfolio stat values (total projects, commits, etc.)
- **Skills**: Edit skill categories (proficient, familiar, auth, etc.)
- **Tech Skills**: Full CRUD, category filtering

### Activity Log
- Audit trail of all content changes
- Filter by event type and model
- Shows user, model, changed fields, and timestamp

## File Structure

```
app/
├── Enums/
│   ├── ProjectStatus.php
│   └── TechCategory.php
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/          # Public API controllers
│   │   └── Admin/           # Admin panel controllers
│   └── Middleware/
│       └── IsAdmin.php
├── Models/
│   ├── ActivityLog.php
│   ├── Blog.php
│   ├── Experience.php
│   ├── Metric.php
│   ├── Project.php
│   ├── Skill.php
│   └── TechSkill.php
├── Observers/
│   └── ActivityObserver.php
└── Providers/
    └── AppServiceProvider.php

database/
├── factories/               # 6 factories for testing
├── migrations/              # is_admin + activity_log
└── seeders/
    ├── AdminUserSeeder.php
    ├── ContentSeeder.php
    └── DatabaseSeeder.php

resources/
├── css/admin.css            # Admin styles + design tokens
├── js/admin.js              # Admin Alpine.js stores
└── views/admin/
    ├── layouts/app.blade.php
    ├── auth/login.blade.php
    ├── dashboard.blade.php
    ├── projects/             # index, create, edit
    ├── blogs/                # index, create, edit
    ├── experiences/          # index, edit
    ├── metrics/              # index, edit
    ├── skills/               # index, edit
    ├── tech-skills/          # index, create, edit
    └── activity/             # index

routes/
├── api.php                   # Public API routes
└── web.php                   # Admin + auth routes
```

## Troubleshooting

### "Class not found" errors
Run `composer dump-autoload`.

### MongoDB connection errors
Ensure MongoDB is running and the `MONGODB_URI` in `.env` is correct.

### Image uploads not working
Run `php artisan storage:link` to create the public storage symlink.

### Session not persisting
The session driver is `file` (see `.env.example`). Do not switch it to
`mongodb`: the session middleware runs before any controller, so an
unreachable MongoDB would make every page — including `/admin/login` — fail
instead of entering mock mode. Ensure `storage/` is writable by the web user.
