# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

The primary user is the site's owner-operator: one developer (Kryss) who maintains every piece of
portfolio content himself through `/admin`, with no other editors, roles, or multi-user workflows.
The public landing page and the read-only `/api/v1` endpoints are outputs of that owner workflow
rather than separate products with their own operators.

Recruiters, clients, and other developers do read those outputs, but no audience-specific
requirement was confirmed for them; treat their needs as inferred until the owner states one.

## Product Purpose

One place to hold the owner's working record — projects, blog posts, work history, skills and
headline metrics — and publish it in two forms: a personal portfolio landing page and a documented,
read-only JSON API. Success is that the owner can change any published content from the admin panel
without a redeploy, and that the portfolio stays accurate and readable while he is looking for
work.

## Positioning

No differentiated market position is claimed. This is a personal portfolio that exists to show the
owner's work; the API and admin panel are how he maintains and distributes that work, not a product
he sells to others.

## Operating Context

- Content is edited through the Blade admin panel at `/admin` (session guard plus an `is_admin`
  check); every content change is written to the activity log by `ActivityObserver`.
- Content models are Mongo-backed Eloquent models with no SQL database; sessions and cache use the
  file driver on purpose so the app boots when MongoDB is unreachable.
- `database/mock-data.json` is the single source of truth for portfolio content: `ContentSeeder`
  seeds MongoDB from it, and degraded mode serves it verbatim. Content is ported from the separate
  `eportfolio/portfolio` frontend, so the two must be kept in sync by editing there first.
- Public API is unauthenticated and read-only under `/api/v1`; consumers include the owner's own
  portfolio frontend and anyone reading `/docs`.
- Production runs as a php-fpm + nginx image deployed through `render.yaml`; `docker/init-db.sh`
  seeds only empty collections on boot, so redeploys never overwrite admin-edited content.

## Capabilities and Constraints

- Admin CRUD for projects, blogs, experiences, metrics, tech skills and work histories; skills is a
  singleton record; blogs support publish toggling; most lists support bulk delete.
- Projects carry status (`built` / `in-progress`), technologies, repo and demo links, an outcome
  statement, short metric bullets, featured flag and priority ordering.
- Public API endpoints: blogs, projects, experiences, skills, metrics, tech-skills (and by
  category), work histories — plus OpenAPI 3 at `/openapi.yaml` and a browsable reference at `/docs`.
- Degraded mode is a hard product rule: with MongoDB down or a collection unseeded, responses come
  from `database/mock-data.json` and are marked `X-Data-Source: mock`, `X-Data-Degraded:
  mongo-unavailable` with `no-store` caching. The product must never present fallback data as live.
- Admin login is rate-limited (5 attempts per minute per IP); `AdminUserSeeder` refuses to create an
  account without `ADMIN_PASSWORD`.
- No pagination, search, or filtering contract was confirmed for the public API; do not invent one
  in UI copy.
- Content language is English only; no i18n requirement was confirmed.

## Brand Commitments

- Name: **Kryss**, presented as a full-stack developer. The landing hero currently states
  "Available for opportunities" and the page is first-person portfolio copy.
- Links point at the owner's real GitHub account (`kryss143`) and deployed demos.
- No other brand constraint (palette, typeface, tone-of-voice rule) was confirmed as binding.

## Evidence on Hand

Real personal content, confirmed by the owner and present in `database/mock-data.json`:

- 5 projects, of which some have live demos and public repositories (e.g. Property Management
  System with a Vercel demo; GrabCat in progress).
- 6 blog posts, 4 work-history entries, 4 headline metrics, 1 experience record (2 years, 2 solo and
  2 collaboration projects), and 35 tech-skill rows behind the skills singleton.
- Screenshot paths recorded on each project as `/projects/*.webp`. The image files themselves are
  **not in this repository** — `public/` holds only favicons — so a page must only emit an `<img>`
  when `file_exists(public_path(...))` confirms the file, and fall back to a text plate otherwise.

Absences future work must not fabricate: there are no testimonials, client logos, press mentions,
case studies, or measured performance benchmarks in this repository, and no screenshot assets.

## Product Principles

1. **The dashboard is the source of truth.** Any content change must be possible from `/admin`
   without a deploy; seeding exists to bootstrap, not to outrank edits.
2. **Never pretend.** Fallback content is served honestly and labelled; missing data is shown as
   missing rather than invented.
3. **One record, two surfaces.** The landing page and the API must never disagree about the same
   fact; changes belong in the model layer, not in a view.
4. **Show working software.** Every project claim is backed by a real artefact — a live demo, a
   repository, or an explicit in-progress statement.
5. **Stay maintainable by one person.** Prefer the smaller mechanism the owner can debug alone over
   infrastructure that needs a team.
