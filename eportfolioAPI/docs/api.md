# Public API Documentation

Base URL: `/api/v1` (production: `https://eportfolio-api-4j67.onrender.com/api/v1`)

All endpoints are **read-only** and require no authentication.

- Interactive reference: [`/docs`](http://localhost:8000/docs)
- Raw OpenAPI 3 spec: [`/openapi.yaml`](http://localhost:8000/openapi.yaml) (source: `docs/openapi.yaml`)

## Conventions

### List envelopes

Every list endpoint returns the same paginated envelope. `data` holds the
items; `links` holds the previous/next page URLs; `meta` describes the page.

```json
{
  "data": [ "..." ],
  "links": {
    "first": "http://localhost:8000/api/v1/blogs?page=1",
    "last": "http://localhost:8000/api/v1/blogs?page=6",
    "prev": null,
    "next": "http://localhost:8000/api/v1/blogs?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 6,
    "links": [
      { "url": null, "label": "&laquo; Previous", "page": null, "active": false },
      { "url": "http://localhost:8000/api/v1/blogs?page=1", "label": "1", "page": 1, "active": true },
      { "url": "http://localhost:8000/api/v1/blogs?page=2", "label": "2", "page": 2, "active": false }
    ],
    "path": "http://localhost:8000/api/v1/blogs",
    "per_page": 15,
    "to": 1,
    "total": 6
  }
}
```

Every list endpoint accepts `page` and `per_page`. `per_page` must be between
1 and 100; the default is **15**, except `/tech-skills` where it is **50**.
Out-of-range or non-numeric values return `422`.

### Dates

`Blog.date` is a UTC timestamp formatted `Y-m-d H:i:s`, for example
`"2024-03-15 00:00:00"`. It is **not** ISO-8601. To parse it in JavaScript:

```js
new Date(value.replace(" ", "T") + "Z")
```

`WorkHistory.date` is free-form display text such as
`"Aug 2024 – Apr 2026"`, not a machine-readable date.

### Ids

`id` values are MongoDB ObjectId strings (24 hex characters), for example
`"6b0c02843178a1d63a0561d4"`. Blog detail lookups use the `slug` instead.

---

## Blog Posts

### List Blog Posts

```
GET /api/v1/blogs
```

| Param | Type | Description |
|-------|------|-------------|
| search | string | Search title or excerpt (max 255 chars) |
| status | string | `published` (has a date), `draft` or `unpublished` (no date) |
| sort | string | `date` (default), `created_at`, or `title` |
| direction | string | `asc` or `desc` (default: `desc`) |
| per_page | int | Results per page, 1–100 (default: 15) |
| page | int | Page number (default: 1) |

Drafts never appear unless you pass `?status=draft` or
`?status=unpublished`.

```bash
curl "http://localhost:8000/api/v1/blogs?per_page=1"
```

```json
{
  "data": [
    {
      "id": "6b0c02843178a1d63a0561d6",
      "title": "Exploring Next.js 14 App Router and Performance Improvements",
      "excerpt": "A breakdown of App Router architecture and rendering optimizations in Next.js 14.",
      "date": "2024-03-15 00:00:00",
      "readTime": "5 min read",
      "slug": "nextjs-app-router",
      "content": "<p>When I started building JobLedger...</p>"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "from": 1, "last_page": 6, "per_page": 1, "to": 1, "total": 6 }
}
```

### Get Blog Post by Slug

```
GET /api/v1/blogs/{slug}
```

```bash
curl "http://localhost:8000/api/v1/blogs/nextjs-app-router"
```

Returns the same `Blog` object as the list, wrapped in `data`:

```json
{
  "data": {
    "id": "6b0c02843178a1d63a0561d6",
    "title": "Exploring Next.js 14 App Router and Performance Improvements",
    "excerpt": "...",
    "date": "2024-03-15 00:00:00",
    "readTime": "5 min read",
    "slug": "nextjs-app-router",
    "content": "<p>...</p>"
  }
}
```

Unknown or unpublished slugs return `404`:

```json
{ "message": "Blog not found" }
```

---

## Experience

### List Experience

```
GET /api/v1/experiences
```

| Param | Type | Description |
|-------|------|-------------|
| per_page | int | 1–100 (default: 15) |
| page | int | Page number (default: 1) |

```json
{
  "data": [
    {
      "id": "6b0c02843178a1d63a0561c2",
      "position": "full-stack developer",
      "yearsOfExperience": 2,
      "soloProjects": 2,
      "collabProjects": 2
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": null },
  "meta": { "current_page": 1, "from": 1, "last_page": 1, "per_page": 15, "to": 1, "total": 1 }
}
```

---

## Metrics

### List Metrics

```
GET /api/v1/metrics
```

| Param | Type | Description |
|-------|------|-------------|
| per_page | int | 1–100 (default: 15) |
| page | int | Page number (default: 1) |

`value` is an integer; `suffix` is a nullable string. Clients render
`value + suffix`.

```json
{
  "data": [
    {
      "id": "6b0c02843178a1d63a0561ca",
      "label": "Total Commits",
      "value": 289,
      "suffix": "+",
      "metricDescription": "Visible delivery cadence across shipped and in-progress work."
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": null },
  "meta": { "current_page": 1, "from": 1, "last_page": 1, "per_page": 15, "to": 1, "total": 4 }
}
```

---

## Projects

### List Projects

```
GET /api/v1/projects
```

| Param | Type | Description |
|-------|------|-------------|
| search | string | Search title or description (max 255 chars) |
| status | string | `built` or `in-progress` |
| featured | boolean | `true` / `false` |
| technology | string | Match a technology name inside the `technologies` array |
| sort | string | `created_at` (default), `title`, `status`, or `priority` |
| direction | string | `asc` or `desc` (default: `desc`) |
| per_page | int | 1–100 (default: 15) |
| page | int | Page number (default: 1) |

```json
{
  "data": [
    {
      "id": "6b0c02843178a1d63a0561d4",
      "title": "JobLedger Job Tracker App",
      "description": "Next.js job search dashboard: track applications across status stages and visualise your full pipeline in one view.",
      "technologies": ["Next.js", "Next.js Server Actions", "Supabase", "RestAPI"],
      "status": "built",
      "githubLink": "https://github.com/kryss143/application-tracker",
      "demoLink": "https://jobledger-app-tracker.vercel.app/",
      "image": "/projects/JobLedger.webp",
      "outcome": "Full-stack with Next.js Server Actions and Supabase, deployed on Vercel.",
      "metrics": ["Supabase auth + DB", "Multi-stage status pipeline"],
      "featured": false,
      "priority": 5
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "from": 1, "last_page": 5, "per_page": 15, "to": 1, "total": 5 }
}
```

#### Priority

`priority` is an optional integer used for homepage curation. Lower numbers
appear first. Projects without a `priority` are not included in the curated
homepage section. The public API returns this field so clients can mirror
the portfolio's display order.

### Get Project by ID

```
GET /api/v1/projects/{id}
```

```bash
curl "http://localhost:8000/api/v1/projects/6b0c02843178a1d63a0561d4"
```

Returns the `Project` object in `data`. Unknown ids return `404`:

```json
{ "message": "Project not found" }
```

---

## Skills

### List Skills

```
GET /api/v1/skills
```

| Param | Type | Description |
|-------|------|-------------|
| per_page | int | 1–100 (default: 15) |
| page | int | Page number (default: 1) |

The portfolio has a single skill record, but the endpoint still returns the
standard paginated envelope.

```json
{
  "data": [
    {
      "id": "6b0c02843178a1d63a0561e2",
      "proficient": ["JavaScript", "TypeScript", "React"],
      "familiar": ["Next.js", "Angular", "PHP"],
      "authentication": ["Firebase Authentication", "JWT"],
      "architecture": ["Lazy Loading", "Code Splitting"],
      "toolsPlatforms": ["GitHub Actions", "Vercel"],
      "practices": ["Agile/Scrum", "CI/CD"],
      "ai": ["GitHub Copilot", "Claude"]
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": null },
  "meta": { "current_page": 1, "from": 1, "last_page": 1, "per_page": 15, "to": 1, "total": 1 }
}
```

---

## Tech Skills

### List Tech Skills

```
GET /api/v1/tech-skills
```

| Param | Type | Description |
|-------|------|-------------|
| category | string | One of `frontend`, `backend`, `fullstack`, `cicd`, `ai`, `database`, `deploy`, `fundamental` |
| per_page | int | 1–100 (default: **50**) |
| page | int | Page number (default: 1) |

Results are ordered by `label`. An unknown `category` returns `422`.

```json
{
  "data": [
    {
      "id": "6b0c02843178a1d63a0561f7",
      "category": "backend",
      "logo": "./devicons/dot-net-original.svg",
      "label": ".NET"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "from": 1, "last_page": 1, "per_page": 50, "to": 1, "total": 35 }
}
```

### Get Tech Skills by Category

```
GET /api/v1/tech-skills/{category}
```

This endpoint does **not** use the paginated envelope. It returns the category,
the number of matches, and the skills themselves (ordered by `label`):

```json
{
  "category": "frontend",
  "count": 5,
  "skills": [
    {
      "id": "6b0c02843178a1d63a0561e5",
      "category": "frontend",
      "logo": "./devicons/angular-original.svg",
      "label": "Angular"
    }
  ]
}
```

Unknown categories return `422`:

```json
{
  "message": "The selected category is invalid.",
  "errors": { "category": ["The selected category is invalid."] }
}
```

---

## Work History

### List Work History

```
GET /api/v1/work-histories
```

| Param | Type | Description |
|-------|------|-------------|
| per_page | int | 1–100 (default: 15) |
| page | int | Page number (default: 1) |

`date` is display text, not a timestamp. Results are newest first.

```json
{
  "data": [
    {
      "id": "6b0c02843178a1d63a05622b",
      "date": "Aug 2024 – Apr 2026",
      "title": "Technical Specialist I · Software Developer",
      "org": "Alliance Software Incorporated",
      "location": "On-site · Cebu City, Cebu, Philippines",
      "bullets": ["Built a library of 10+ reusable React components..."],
      "icon": "briefcase",
      "orgIcon": "building"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "from": 1, "last_page": 4, "per_page": 15, "to": 1, "total": 4 }
}
```

### Get Work History Entry by ID

```
GET /api/v1/work-histories/{id}
```

Returns the entry in `data`. Unknown ids return `404`:

```json
{ "message": "Work history not found." }
```

---

## Error Responses

All errors return JSON. For API routes, Laravel is configured to render JSON
regardless of the `Accept` header.

### Validation failure (`422`)

`message` is a summary and `errors` maps each invalid field to its messages:

```json
{
  "message": "The selected category is invalid.",
  "errors": { "category": ["The selected category is invalid."] }
}
```

```json
{
  "message": "The per page field must not be greater than 100.",
  "errors": { "per_page": ["The per page field must not be greater than 100."] }
}
```

### Not found (`404`)

Unknown resource:

```json
{ "message": "Project not found" }
```

Unknown route:

```json
{ "message": "The route api/v1/nope could not be found." }
```

### Method not allowed (`405`)

```json
{
  "message": "The POST method is not supported for route api/v1/projects. Supported methods: GET, HEAD."
}
```

### Server error (`500`)

```json
{ "message": "Server Error" }
```

**Status codes:**

| Code | Meaning |
|------|---------|
| 200 | Success |
| 404 | Resource or route not found |
| 405 | Method not allowed (the API is read-only) |
| 422 | Query validation failed |
| 500 | Server error |

## Degraded (mock data) responses

If MongoDB is unreachable, or a collection is empty, the API answers with the
seed content from `database/mock-data.json` so the portfolio site stays up.
Those responses are still `200` but are explicitly marked:

```
X-Data-Source: mock
X-Data-Degraded: mongo-unavailable
Cache-Control: no-store, private
```

A response without `X-Data-Source` is live database content. A server-side
warning is logged for every degraded response. Demo/mock mode is described in
[admin-setup.md](admin-setup.md).

## Rate Limiting

No rate limiting is currently applied to the public API.
