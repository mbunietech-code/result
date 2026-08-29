# 07. Laravel Admin Panel — Build Plan

**Status:** in progress · Depends on: Doc 05 (Database), Doc 06 (API)

## Technology decision (ADR-001)

| Concern | Choice | Rationale |
|---|---|---|
| Admin UI | **Filament 4** (Livewire-based) | 24 admin resources with tables/forms/filters/exports/dashboards. Filament is the de-facto Laravel admin panel, pure Livewire (no SPA), matches the SDD's "Blade/Livewire, no unnecessary frontend complexity". Hand-building 24 CRUD screens is months of avoidable work. |
| RBAC | **spatie/laravel-permission** | Superset of Doc 05's `roles/permissions/role_user/permission_role`. Filament integrates natively. Doc 05 tables map 1:1 (`model_has_roles` = `role_user`). Deviation documented here. |
| Auth (API) | **Laravel Sanctum** personal access tokens | Per Doc 06. |
| Multi-tenancy | Custom `BelongsToSchool` trait + `TenantScope` global scope + Filament tenancy on the `School` model | Server-side isolation at model layer; Filament panel scoping for School Admins. |
| Money | `bcmath` + integer-safe `decimal:2` casts | No float arithmetic on money/marks. |
| IDs | `bigIncrements` PK + `ulid` `public_id` (unique) for external exposure | Per Doc 05 §5. |

## Two Filament panels

1. **`/admin`** — `SUPER_ADMIN`. Global scope. Schools, plans, subscriptions, platform users, cross-tenant payments/SMS/audit monitoring, platform dashboard.
2. **`/school`** — `SCHOOL_ADMIN` (+ scoped staff). Tenant-scoped automatically. Academic structure, people, examinations, marks oversight, results review/approval/publication, analytics, services & pricing, SMS templates & announcements, reports, school audit log, settings.

Teachers, parents and students do **not** use Filament — they use the Flutter app via the API.

## Module checklist (master prompt §42)

| Module | Panel | Status |
|---|---|---|
| Dashboard (platform) | admin | ☐ |
| Dashboard (school) | school | ☐ |
| Schools | admin | ☐ |
| Subscriptions & Plans | admin | ☐ |
| Users & Roles & Permissions | admin | ☐ |
| Academic Years / Terms | school | ☐ |
| Classes / Sections / Subjects | school | ☐ |
| Grading Schemes | school | ☐ |
| Teachers + Assignments | school | ☐ |
| Students + Enrollments | school | ☐ |
| Parents + Linking | school | ☐ |
| Examinations + lifecycle | school | ☐ |
| Marks (oversight, read + unlock) | school | ☐ |
| Results (process / review / approve / publish / adjust) | school | ☐ |
| Analytics | school | ☐ |
| Payments (services, pricing, transactions) | school + admin | ☐ |
| SMS (templates, announcements, logs) | school + admin | ☐ |
| Notifications | both | ☐ |
| Reports | school | ☐ |
| Audit Logs | both | ☐ |
| Settings / Integrations | both | ☐ |

## Stage order (backend)

1. Packages: Sanctum, Filament, spatie/permission, pint, larastan, pest.
2. `.env`, config, DB connection, `bootstrap/app.php` middleware, exception → JSON envelope, `Idempotency-Key` middleware, rate-limit groups, `/api/health`.
3. Migrations (Doc 05 order) + model layer + `BelongsToSchool`/`TenantScope` + factories + seeders (roles, permissions, demo school).
4. Domain enums + `GradingEngine` + `ResultEngine` services (unit-tested, framework-free).
5. Filament `/admin` panel + resources.
6. Filament `/school` panel + resources + tenancy.
7. API controllers per Doc 06 §21 order.
8. Beem + ClickPesa adapters (interface + fake + real), queued jobs, webhooks.
9. Feature tests: tenant isolation matrix, authz, result correctness, payment idempotency, publication gate.
10. OpenAPI generation + CI.

Every resource/endpoint ships with: FormRequest/Filament validation, policy, resource transformer (API), factory, and tests (happy + authz + tenant-isolation).
