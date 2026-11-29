# ePortfolio API

Laravel 13 + MongoDB backend and admin panel for the ePortfolio site.

The application lives in [`eportfolioAPI/`](eportfolioAPI/). Its
[README](eportfolioAPI/README.md) has the full setup guide; this file only
covers the repository layout and the deployment entry point.

## Layout

```
eportfolioAPI/    Laravel application (API, admin panel, landing page)
  app/            Controllers, models, services, middleware
  database/       mock-data.json (seed + fallback content), seeders
  docker/         Production Dockerfile, nginx, php-fpm, supervisor
  docs/           API reference, OpenAPI spec, admin setup
  tests/          PHPUnit Unit + MongoDB-backed Feature suites
render.yaml       Render blueprint (Docker service, health check /up)
```

## Quick start

```bash
cd eportfolioAPI
composer install
npm install
cp .env.example .env
php artisan key:generate
docker compose up -d --wait mongo
php artisan migrate:fresh --seed   # requires ADMIN_PASSWORD in .env
npm run build
php artisan serve
```

- Landing page: <http://localhost:8000/>
- Admin panel: <http://localhost:8000/admin/login>
- Public API: <http://localhost:8000/api/v1/projects>
- Health check: <http://localhost:8000/up>

## Documentation

- [API reference](eportfolioAPI/docs/api.md)
- [OpenAPI 3 spec](eportfolioAPI/docs/openapi.yaml)
- [Admin panel setup](eportfolioAPI/docs/admin-setup.md)

## Deployment

Render builds `eportfolioAPI/docker/Dockerfile` and runs the image's default
command (`docker/start.sh`: php-fpm + nginx). Do not configure a
`startCommand` on the service — overriding it with `php artisan serve` is what
previously caused connection resets under load. Configure `APP_KEY`,
`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `MONGODB_URI` and
`MONGODB_DATABASE` in the service environment.

The production deployment is <https://eportfolio-api-4j67.onrender.com>.
