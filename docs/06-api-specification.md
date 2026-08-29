# 06. API Specification

**Document ID:** API-001 · **Version:** 1.0 (MVP) · **Status:** Development baseline
**Platform:** Multi-School Examination, Results & Parent Communication Platform
**Base technology:** Laravel REST API · JSON · Token auth (Laravel Sanctum personal access tokens)

> This document replaces `docs/source/06-CONTAMINATED-face-matching-template.pdf`, which belonged to
> an unrelated "Camera-Based Face Matching" product. It is derived from documents 01–05
> (Vision, SRS, SDD, System Architecture, Database Design) and the Master Development Instructions.

---

## 1. Conventions

### 1.1 Base URL & versioning

| Environment | Base URL |
|---|---|
| Local | `http://localhost:8000/api/v1` |
| Staging | `https://staging.<domain>/api/v1` |
| Production | `https://api.<domain>/api/v1` |

URL-based versioning. Breaking changes → `/api/v2`. Existing clients on `/api/v1` must keep working.

### 1.2 Protocol

HTTPS only in staging/production. `Accept: application/json` required on every request.
Request bodies are JSON except file uploads (`multipart/form-data`). Charset UTF-8.

### 1.3 Authentication

Token-based via Sanctum personal access tokens.

```
Authorization: Bearer <token>
```

The token is issued at login and encodes nothing sensitive; all role/tenant resolution is
server-side from the authenticated user. Clients never send `school_id` to assert identity —
it is ignored for authorization and derived from the token.

### 1.4 Standard response envelope

Success:

```json
{ "success": true, "message": "Results retrieved successfully.", "data": { } }
```

List (paginated):

```json
{
  "success": true,
  "message": "OK",
  "data": [ ],
  "meta": { "current_page": 1, "per_page": 20, "total": 135, "last_page": 7 }
}
```

Error:

```json
{
  "success": false,
  "message": "Validation failed.",
  "code": "VALIDATION_ERROR",
  "errors": { "mark": ["Marks must not exceed the maximum mark."] }
}
```

`errors` is present only for `422`. `code` is a stable machine string (see §1.7).
Production responses never contain SQL, stack traces, or internal paths.

### 1.5 HTTP status codes

| Code | Use |
|---|---|
| 200 | OK |
| 201 | Resource created |
| 202 | Accepted (queued: bulk SMS, report generation) |
| 204 | OK, no body |
| 400 | Malformed request |
| 401 | Missing/invalid/expired token |
| 403 | Authenticated but not permitted (role, tenant, ownership, or business rule) |
| 404 | Not found *or* not visible to this tenant (see §2.3) |
| 409 | Conflict (duplicate, illegal state transition, idempotency replay with different body) |
| 422 | Validation error |
| 429 | Rate limit exceeded |
| 500 | Unhandled server error |
| 503 | Dependency unavailable (health only) |

### 1.6 Pagination, filtering, sorting

Query params: `?page=1&per_page=20&search=<term>&sort=-created_at`.
`per_page` max 100 (default 20). `sort` accepts a comma list; `-` prefix = descending.
Resource-specific filters are listed per endpoint.

### 1.7 Error codes (`code` field)

`VALIDATION_ERROR`, `UNAUTHENTICATED`, `TOKEN_EXPIRED`, `FORBIDDEN`, `TENANT_MISMATCH`,
`NOT_FOUND`, `STATE_CONFLICT`, `DUPLICATE`, `RATE_LIMITED`, `PAYMENT_REQUIRED`,
`SERVICE_DISABLED`, `RESULT_NOT_PUBLISHED`, `IDEMPOTENCY_REPLAY`, `PROVIDER_ERROR`,
`SERVER_ERROR`.

### 1.8 Rate limits (default; configurable per environment)

| Group | Limit |
|---|---|
| `auth/login`, `auth/forgot-password`, `auth/otp/*` | 5 / min / IP |
| `payments/*` initiate | 10 / min / user |
| authenticated general | 120 / min / user |
| webhooks (`/webhooks/*`) | unauthenticated, IP allow-list + signature, 300 / min |

`429` returns `Retry-After` seconds.

### 1.9 Idempotency

Unsafe POSTs that create money/message side effects (`payments`, `marks bulk submit`,
`results publish`) accept an `Idempotency-Key: <uuid>` header. Same key + same body within 24h
returns the original result; same key + different body → `409 IDEMPOTENCY_REPLAY`.

### 1.10 Roles

`SUPER_ADMIN` (platform), `SCHOOL_ADMIN` (one tenant), `TEACHER`, `PARENT`, `STUDENT`.
Permissions are granular (`marks.submit`, `results.publish`, …) and attached to roles.
Every protected endpoint lists **Permission** and **Scope**.

---

## 2. Authorization model

### 2.1 The six checks

Every protected request passes, in order:

1. **Authenticated** — valid token → else `401`.
2. **Role** — user holds a role permitted for the route → else `403 FORBIDDEN`.
3. **Permission** — role grants the specific permission → else `403 FORBIDDEN`.
4. **Tenant** — target resource `school_id` == user's `school_id` (SUPER_ADMIN exempt; may pass `?school_id=` to scope) → else `404` (see §2.3).
5. **Ownership** — teacher↔assignment, parent↔`parent_student` link, student↔self → else `403`.
6. **Business rule** — e.g. exam is open for marks, result is published → else `403` / `409` with a specific `code`.

### 2.2 Tenant resolution

`school_id` comes from `auth()->user()->school_id`. A `TenantScope` global query scope is
applied to every tenant-owned model. Requests that reference a cross-tenant id resolve to
nothing under the scope and return `404`.

### 2.3 Existence hiding

Cross-tenant reads return `404 NOT_FOUND`, not `403`, so one school cannot probe another's id space.
Cross-tenant *writes* that pass id validation but fail the ownership check return `403 TENANT_MISMATCH`.

---

## 3. Authentication endpoints

### POST `/auth/login`
Public. Rate-limited.

Request:
```json
{ "identifier": "0754000000", "password": "secret", "device_name": "pixel-7" }
```
`identifier` = phone or email.

`200`:
```json
{
  "success": true,
  "message": "Login successful.",
  "data": {
    "token": "1|xxxxxxxx",
    "user": {
      "id": "01J...", "name": "Asha Juma", "email": null, "phone": "0754000000",
      "roles": ["TEACHER"], "permissions": ["marks.view","marks.create","marks.submit"],
      "school": { "id": "01J...", "name": "Mtoni Sekondari", "code": "MTN" }
    }
  }
}
```
Errors: `422` (missing fields), `401 UNAUTHENTICATED` (bad credentials), `403 FORBIDDEN`
(`user.status != active`), `429`.

### POST `/auth/logout`
Auth. Revokes the current token. `204`.

### GET `/auth/me`
Auth. Returns the same `user` object as login (fresh roles/permissions/school).

### POST `/auth/forgot-password`
Public, rate-limited. `{ "identifier": "0754000000" }` → `202` always (no account enumeration).
Sends OTP or reset link per `school_settings`/platform config.

### POST `/auth/reset-password`
Public. `{ "identifier","token","password","password_confirmation" }` → `200`.
Invalidates all existing tokens for that user.

### POST `/auth/otp/request` · POST `/auth/otp/verify`
Public, rate-limited. Used where a school enables OTP login for parents.
`request` → `202`. `verify` `{ "identifier","code","device_name" }` → same payload as login.

### POST `/auth/password` (change)
Auth. `{ "current_password","password","password_confirmation" }` → `200`. Revokes other tokens.

---

## 4. Profile & notifications

### GET `/profile` · PUT `/profile`
Auth. Editable: `name`, `email`, `phone` (subject to uniqueness per school). Role/school immutable here.

### GET `/notifications`
Auth. Filters: `?read=false&type=result_published`. Paginated, newest first.
Item: `{ "id","type","title","message","data":{},"read_at","created_at" }`.

### PATCH `/notifications/{id}/read` · PATCH `/notifications/read-all`
Auth. `200`. Only the authenticated user's notifications.

---

## 5. Platform administration (SUPER_ADMIN)

Scope: platform. All endpoints require role `SUPER_ADMIN`.

### Schools
| Method | Path | Permission | Notes |
|---|---|---|---|
| GET | `/admin/schools` | `schools.view` | Filters: `status`, `search`, `subscription_status` |
| POST | `/admin/schools` | `schools.create` | Creates school + first `SCHOOL_ADMIN` user |
| GET | `/admin/schools/{id}` | `schools.view` | |
| PUT | `/admin/schools/{id}` | `schools.update` | |
| PATCH | `/admin/schools/{id}/status` | `schools.update` | `{ "status": "active\|suspended\|inactive" }` |

Create request:
```json
{
  "name": "Mtoni Sekondari", "code": "MTN", "registration_number": "S.1234",
  "email": "info@mtoni.ac.tz", "phone": "0222000000", "address": "Dar es Salaam",
  "admin": { "name": "Head Teacher", "phone": "0754111222", "email": "head@mtoni.ac.tz" }
}
```
`201`. `code` unique globally → `409 DUPLICATE`.

### Platform config, plans, subscriptions
| Method | Path | Permission |
|---|---|---|
| GET/PUT | `/admin/settings` | `settings.manage` |
| GET/POST | `/admin/plans` | `plans.manage` |
| GET/PUT | `/admin/plans/{id}` | `plans.manage` |
| GET/POST | `/admin/schools/{id}/subscription` | `subscriptions.manage` |

### Platform dashboard
GET `/admin/dashboard` → totals: schools (active/total), users by role, students, examinations,
results published, SMS volume (30d), payment volume (30d), active subscriptions, system alerts.
Global figures only — never mixed with a single tenant's numbers.

### Cross-tenant monitoring
GET `/admin/payments`, `/admin/sms`, `/admin/audit-logs` — read-only, paginated,
`?school_id=` optional filter.

---

## 6. School configuration (SCHOOL_ADMIN)

Scope: own tenant.

### GET `/school` · PUT `/school`
`school.view` / `school.update`. Profile fields; not `code`, `status`, `subscription`.

### GET `/school/settings` · PUT `/school/settings`
`school.settings`. Key/value. Recognised keys include `result_visibility`, `default_currency`,
`sms_enabled`, `ranking_enabled`, `default_grading_scheme_id`, `pass_average`.
Unknown keys rejected `422`.

### School services (pricing) — `payment_services`
| Method | Path | Permission |
|---|---|---|
| GET | `/school/services` | `services.view` |
| POST | `/school/services` | `services.manage` |
| PUT | `/school/services/{id}` | `services.manage` |

Service object:
```json
{
  "id": "01J...", "code": "SMS_RESULT", "name": "SMS Result Delivery",
  "price": "500.00", "currency": "TZS", "payment_required": true, "status": "enabled"
}
```
`code` ∈ `{RESULT_VIEW, RESULT_DETAILED, SMS_RESULT, RESULT_PDF, CERTIFICATE}` (extensible).
`payment_required=false` ⇒ service is free regardless of `price`.
Pricing is **never** returned to clients as a hard-coded value — clients read it from
`/parent/services` / the payment quote endpoint.

### GET `/school/dashboard`
`dashboard.view`. Tenant figures only: students, teachers, classes, subjects, open examinations,
pending mark submissions, pending approvals, published results, latest performance snapshot.

---

## 7. Academic structure (SCHOOL_ADMIN)

CRUD, tenant-scoped, soft-delete where noted. All list endpoints paginated + `search`.

| Resource | Paths | Permissions | Key fields / rules |
|---|---|---|---|
| Academic years | `GET/POST /academic-years`, `GET/PUT /academic-years/{id}`, `PATCH /academic-years/{id}/activate` | `academics.manage` | `name, start_date, end_date, status`. One `active` per school. |
| Terms | `GET/POST /terms`, `GET/PUT /terms/{id}` | `academics.manage` | belongs to `academic_year_id`; `name, start_date, end_date, status` |
| Classes | `GET/POST /classes`, `GET/PUT /classes/{id}` | `academics.manage` | `name, level, status` |
| Sections | `GET/POST /classes/{id}/sections`, `PUT /sections/{id}` | `academics.manage` | `name, capacity, status` |
| Subjects | `GET/POST /subjects`, `GET/PUT /subjects/{id}` | `academics.manage` | `code, name, short_name, status`; `code` unique per school |
| Grading schemes | `GET/POST /grading-schemes`, `GET/PUT /grading-schemes/{id}` | `academics.manage` | see §7.1 |

### 7.1 Grading schemes & rules

GET `/grading-schemes/{id}` returns nested rules:
```json
{
  "id":"01J...", "name":"Ordinary Secondary (NECTA)", "status":"active",
  "rules":[
    {"grade":"A","min_mark":75,"max_mark":100,"points":1,"remark":"Excellent"},
    {"grade":"B","min_mark":65,"max_mark":74,"points":2,"remark":"Very Good"},
    {"grade":"C","min_mark":45,"max_mark":64,"points":3,"remark":"Good"},
    {"grade":"D","min_mark":30,"max_mark":44,"points":4,"remark":"Pass"},
    {"grade":"F","min_mark":0,"max_mark":29,"points":5,"remark":"Fail"}
  ]
}
```
PUT replaces the full rule set atomically. Validation: ranges cover `0..100` with no gaps or
overlaps → else `422`. **These values are examples; every school configures its own.**
A grading scheme referenced by any published result is frozen — edits create a new scheme
version instead of mutating → `409 STATE_CONFLICT` on direct edit.

---

## 8. People (SCHOOL_ADMIN)

### Teachers
| Method | Path | Permission |
|---|---|---|
| GET | `/teachers` | `teachers.view` |
| POST | `/teachers` | `teachers.manage` |
| GET | `/teachers/{id}` | `teachers.view` |
| PUT | `/teachers/{id}` | `teachers.manage` |
| PATCH | `/teachers/{id}/status` | `teachers.manage` |
| POST | `/teachers/{id}/reset-password` | `teachers.manage` |

POST creates a linked `users` row (role `TEACHER`). Request:
`{ "first_name","middle_name","last_name","phone","email","employee_number" }`.
`phone` unique per school → `409`.

### Teacher assignments
| Method | Path | Permission |
|---|---|---|
| GET | `/teachers/{id}/assignments` | `teachers.view` |
| POST | `/teacher-assignments` | `teachers.manage` |
| DELETE | `/teacher-assignments/{id}` | `teachers.manage` |

POST: `{ "teacher_id","class_id","subject_id","academic_year_id","term_id" }`.
Unique on that tuple → `409 DUPLICATE`.

### Students
| Method | Path | Permission |
|---|---|---|
| GET | `/students` | `students.view` — filters `class_id, section_id, status, academic_year_id` |
| POST | `/students` | `students.manage` |
| GET | `/students/{id}` | `students.view` |
| PUT | `/students/{id}` | `students.manage` |
| PATCH | `/students/{id}/status` | `students.manage` |
| POST | `/students/{id}/enrollments` | `students.manage` — move class/year, preserves history |
| GET | `/students/{id}/enrollments` | `students.view` |

POST student: `{ "admission_number","first_name","middle_name","last_name","gender",
"date_of_birth","class_id","section_id","academic_year_id" }`.
`admission_number` unique per school → `409`.
Creates a `student_enrollments` row for the given year/class.

### Parents & linking
| Method | Path | Permission |
|---|---|---|
| GET | `/parents` | `parents.view` |
| POST | `/parents` | `parents.manage` |
| GET | `/parents/{id}` | `parents.view` |
| PUT | `/parents/{id}` | `parents.manage` |
| POST | `/parents/{id}/students` | `parents.manage` — link |
| DELETE | `/parents/{id}/students/{studentId}` | `parents.manage` — unlink |

Link body: `{ "student_id","relationship":"father|mother|guardian","is_primary":true }`.
Unique `(parent_id, student_id)` → `409`. **Only SCHOOL_ADMIN may create links.**
Parents can never self-link (no such endpoint in the parent surface).

### Bulk import (async)
POST `/imports/{type}` where `type` ∈ `students|teachers|parents|marks`.
`multipart/form-data` with `file` (CSV/XLSX, ≤ 5 MB). → `202` + `{ "import_id" }`.
GET `/imports/{import_id}` → `{ "status","processed","failed","errors":[{row,messages}] }`.
Invalid rows are rejected individually and reported; valid rows commit.

---

## 9. Examinations (SCHOOL_ADMIN)

| Method | Path | Permission | Notes |
|---|---|---|---|
| GET | `/examinations` | `exams.view` | filters `academic_year_id, term_id, status` |
| POST | `/examinations` | `exams.create` | |
| GET | `/examinations/{id}` | `exams.view` | includes classes, subjects, progress |
| PUT | `/examinations/{id}` | `exams.update` | only while `status=draft` |
| POST | `/examinations/{id}/classes` | `exams.update` | `{ "class_ids":[...] }` |
| POST | `/examinations/{id}/subjects` | `exams.update` | `[{ "subject_id","maximum_mark","pass_mark" }]` |
| POST | `/examinations/{id}/transition` | `exams.update` | `{ "to": "open\|closed" }` |

Create request:
```json
{
  "name": "Terminal Examination", "description": null,
  "academic_year_id": "01J...", "term_id": "01J...",
  "start_date": "2026-09-15", "end_date": "2026-09-26"
}
```

Status lifecycle: `draft → open → closed → submitted → approved → published → archived`.
`open` = teachers may enter marks. Illegal transitions → `409 STATE_CONFLICT`.
`grading_scheme_id` resolves from the exam override or `school_settings.default_grading_scheme_id`.

---

## 10. Marks (TEACHER)

Scope: teacher's own assignments only. Server verifies `teacher_assignments` for
`(class, subject, academic_year, term)` matching the examination.

### GET `/teacher/assignments`
Auth `TEACHER`. The teacher's classes/subjects for the active year+term, with any open exams.

### GET `/teacher/examinations/{id}/subjects/{examinationSubjectId}/students`
Permission `marks.view`. Roster for a class the teacher is assigned to, with any existing mark:
```json
{
  "success": true,
  "data": {
    "examination": { "id":"01J...", "name":"Terminal Examination", "status":"open" },
    "subject": { "id":"01J...", "name":"Mathematics", "maximum_mark":100, "pass_mark":30 },
    "class": { "id":"01J...", "name":"Form 2" },
    "students": [
      { "student_id":"01J...", "admission_number":"MTN/023", "name":"Juma Ali",
        "mark": 76.0, "status":"draft" },
      { "student_id":"01J...", "admission_number":"MTN/024", "name":"Neema Paul",
        "mark": null, "status": null }
    ]
  }
}
```

### PUT `/teacher/marks`  (upsert draft, bulk)
Permission `marks.create`. Idempotent per student.
```json
{
  "examination_id": "01J...",
  "examination_subject_id": "01J...",
  "marks": [
    { "student_id": "01J...", "mark": 76 },
    { "student_id": "01J...", "mark": 54.5 }
  ]
}
```
Validation per row: student ∈ class ∈ exam; `mark` numeric, `0 ≤ mark ≤ maximum_mark`;
exam `status=open`; teacher assigned. Any row invalid → whole request `422` with per-index
errors (`marks.0.mark`). On success marks are `status=draft`. `200` with the refreshed roster.

### POST `/teacher/marks/submit`
Permission `marks.submit`. `Idempotency-Key` supported.
`{ "examination_id","examination_subject_id" }` → transitions all that teacher's draft marks for
that subject to `submitted`, sets `submitted_at`. Requires every enrolled student to have a mark
→ else `409 STATE_CONFLICT` with `data.missing:[student_id,...]`.
After submission, edits require `marks.update` and a school policy flag; each edit writes an
audit record.

---

## 11. Results

### 11.1 Processing (system + SCHOOL_ADMIN)

Results are computed **only by the backend Result Engine**. Triggered by:

POST `/examinations/{id}/process-results` — Permission `results.process`, role `SCHOOL_ADMIN`.
Runs when exam `status=submitted` (all subjects submitted) → computes `results` + `result_items`
for every student: `total_marks`, `average`, `grade`, `grade_points`, `position`
(only if `school_settings.ranking_enabled`), `pass/fail` (`average ≥ pass_average`).
Long runs are queued → `202` + `{ "job_id" }`; GET `/jobs/{job_id}` for status.
Exam moves `submitted → approved` candidate state `review`.

### 11.2 Review, approval, publication (SCHOOL_ADMIN)

| Method | Path | Permission | Effect |
|---|---|---|---|
| GET | `/examinations/{id}/results` | `results.view` | all students; any status |
| GET | `/examinations/{id}/results/{studentId}` | `results.view` | one student, full breakdown |
| POST | `/examinations/{id}/results/approve` | `results.approve` | `review → approved` |
| POST | `/examinations/{id}/results/publish` | `results.publish` | `approved → published`; `Idempotency-Key`; dispatches `ResultsPublished` event (notifications + eligible SMS jobs) |
| POST | `/examinations/{id}/results/{studentId}/adjust` | `results.adjust` | change a published result; body `{ "reason", "items":[{examination_subject_id, mark}] }`; writes `result_change_logs`, recomputes, re-audits; `403` without reason |

Publication returns `202` (SMS/notifications queued).

### 11.3 Result object

```json
{
  "student": { "id":"01J...", "name":"Juma Ali", "admission_number":"MTN/023", "class":"Form 2" },
  "examination": { "id":"01J...", "name":"Terminal Examination", "term":"Term 2", "year":"2026" },
  "status": "published", "published_at": "2026-09-30T09:00:00Z",
  "total_marks": 512.0, "average": 73.14, "grade": "B", "grade_points": 2,
  "position": 4, "position_out_of": 52, "ranking_enabled": true,
  "passed": true,
  "items": [
    { "subject":"Mathematics", "mark":76.0, "grade":"A", "points":1, "remark":"Excellent" },
    { "subject":"English", "mark":68.0, "grade":"B", "points":2, "remark":"Very Good" }
  ],
  "analysis": {
    "strongest_subjects": ["Mathematics"], "weakest_subjects": ["Kiswahili"],
    "trend": "up", "previous_average": 69.0
  }
}
```

---

## 12. Parent surface (PARENT)

Scope: students linked via `parent_student` only. Any other `student_id` → `404`.

### GET `/parent/children`
List linked students: `{ student_id, name, admission_number, class, has_new_results }`.

### GET `/parent/children/{studentId}/results`
Published results only. Filters `?academic_year_id=&term_id=`.
Each entry summarised; `access` block tells the client what is unlocked:
```json
{
  "examination": { "id":"01J...", "name":"Terminal Examination" },
  "published_at": "2026-09-30T09:00:00Z",
  "summary": { "average": 73.14, "grade": "B", "position": 4, "passed": true },
  "access": {
    "RESULT_VIEW":     { "unlocked": true,  "payment_required": false },
    "RESULT_DETAILED": { "unlocked": false, "payment_required": true, "price": "1000.00", "currency": "TZS" },
    "RESULT_PDF":      { "unlocked": false, "payment_required": true, "price": "1500.00", "currency": "TZS" }
  }
}
```

### GET `/parent/children/{studentId}/results/{examinationId}`
Returns the §11.3 object **filtered to unlocked services**:
- `RESULT_VIEW` free/unlocked → summary + per-subject grade.
- `RESULT_DETAILED` locked → `items[].mark`, `analysis` omitted; response `code: PAYMENT_REQUIRED` fields under `access`.
Never `403` for a locked paid extra — the base view returns, extras are gated in-body.
Result not published → `404 RESULT_NOT_PUBLISHED`.

### GET `/parent/children/{studentId}/results/{examinationId}/pdf`
Requires `RESULT_PDF` unlocked → `200` streamed `application/pdf` (signed URL, 10-min TTL).
Locked → `403 PAYMENT_REQUIRED`.

### GET `/parent/children/{studentId}/history`
Cross-examination performance series (published only): averages, grades, positions over terms.

### GET `/parent/services`
School's enabled services with prices (the authoritative source for the client — no hard-coding).

---

## 13. Student surface (STUDENT) — architecture present, minimal in MVP

`GET /student/results`, `GET /student/results/{examinationId}`, `GET /student/history`.
Same shape as parent surface, scoped to `student.user_id == auth id`. Paid gating uses the
linked parent's entitlements or school policy (`school_settings.student_result_access`).

---

## 14. Payments (PARENT) — ClickPesa

All amounts/verification server-side. The client never reports payment success.

### GET `/payments/quote`
`?service_code=RESULT_DETAILED&student_id=01J...&examination_id=01J...`
→ `{ "service_code","amount","currency","payment_required":true, "already_unlocked":false }`.
`payment_required=false` or `already_unlocked=true` → client skips payment.

### POST `/payments`
Permission `payments.create`. `Idempotency-Key` **required**.
```json
{
  "service_code": "RESULT_DETAILED",
  "student_id": "01J...",
  "examination_id": "01J...",
  "channel": "mobile_money",
  "payer_phone": "0754000000"
}
```
Server: resolves price from `payment_services` (tenant), creates `payment_transactions`
row `status=pending` with unique `internal_reference` (`PAY-2026-00000123`), calls the
ClickPesa adapter to initiate, returns:
```json
{
  "success": true,
  "message": "Payment initiated. Confirm the prompt on your phone.",
  "data": {
    "payment": { "id":"01J...", "internal_reference":"PAY-2026-00000123",
      "amount":"1000.00", "currency":"TZS", "status":"processing" },
    "provider": { "reference":"CP-abc123", "instructions":"Enter your mobile-money PIN" }
  }
}
```
Amount is authoritative from the DB; any client-sent amount is ignored.

### GET `/payments` · GET `/payments/{id}`
Permission `payments.view`. The parent's own transactions. `{ status, amount, currency,
service_code, student, examination, internal_reference, provider_reference, created_at, paid_at }`.

### POST `/payments/{id}/verify`
Permission `payments.view`. Forces a server→ClickPesa status re-check (for clients that lost the
callback). Never trusts request body. Returns the current transaction.

### Transaction status
`pending → processing → paid | failed | cancelled | expired`; `paid → refunded` (admin only).
On `paid`: `service_access` row created (entitlement), `PaymentCompleted` event →
notification + (for `SMS_RESULT`) SMS job. Idempotent — replays do not double-grant.

### POST `/webhooks/clickpesa`
Public, no auth token. Verified by signature header + IP allow-list.
Body = ClickPesa's callback (exact schema per their live docs — adapter maps it).
Processing: look up by `provider_reference`/`internal_reference`; if already terminal → `200`
no-op (idempotent); else verify with a server-side status call, update transaction in a DB
transaction, grant entitlement, fire events. Always `200` on receipt unless signature invalid
(`400`). Unknown reference → `200` + logged (do not leak).

---

## 15. SMS (SCHOOL_ADMIN) — Beem

Server-side only. Credentials in env, never returned by any endpoint.

| Method | Path | Permission | Notes |
|---|---|---|---|
| GET | `/sms/templates` | `sms.view` | |
| POST/PUT | `/sms/templates`, `/sms/templates/{id}` | `sms.configure` | `{ code, name, content }`; `content` uses `{{placeholders}}` |
| GET | `/sms/messages` | `sms.view` | filters `status, student_id, parent_id, type, date range`; paginated |
| POST | `/sms/announcements` | `sms.send` | `{ "audience":{"class_id"?, "all":true?}, "template_code" \| "message" }` → `202` (queued, bulk) |
| GET | `/sms/messages/{id}` | `sms.view` | provider status, delivery, failure reason; no secrets |

Result SMS is automatic on publication (§11.2) for parents with a phone, subject to
`school_settings.sms_enabled` and, if `SMS_RESULT.payment_required`, a `paid` entitlement.
Rendering: template placeholders resolved server-side; SMS omits position/detailed marks unless
the school template explicitly includes them. Queue with retry (3 attempts, backoff); permanent
failure logged, not retried. Every send writes `sms_messages` (school, recipient, type, template,
provider, provider_message_id, status, cost, timestamps, failure_reason).

---

## 16. Analytics (SCHOOL_ADMIN, TEACHER-scoped)

Derived from published/authoritative results only. No fabricated values; empty datasets → zeros
with `"sample_size": 0`.

| Method | Path | Permission | Scope |
|---|---|---|---|
| GET | `/analytics/students/{studentId}` | `analytics.view` | admin: any tenant student; teacher: assigned only |
| GET | `/analytics/classes/{classId}` | `analytics.view` | `?examination_id=` optional |
| GET | `/analytics/subjects/{subjectId}` | `analytics.view` | |
| GET | `/analytics/school` | `analytics.view` | `SCHOOL_ADMIN` only |

Class analytics payload: `average, highest, lowest, pass_rate, grade_distribution{A..F},
subject_performance[], sample_size`.
School analytics: `overall_average, class_comparison[], subject_comparison[],
examination_comparison[], historical_trend[]`.

---

## 17. Reports (SCHOOL_ADMIN)

POST `/reports/{type}` where `type` ∈
`student_result | class_result | subject_performance | examination | school_performance |
payments | sms | audit`. Body carries filters (ids, date range, `format: pdf|xlsx|csv`).
Small → `200` streamed. Large → `202` + `{ "report_id" }`; GET `/reports/{report_id}` →
`{ status, download_url }` (signed, 15-min TTL). Every report respects tenant + role.

---

## 18. Audit logs

GET `/audit-logs` — Permission `audit.view`. `SCHOOL_ADMIN` sees own tenant; `SUPER_ADMIN`
via `/admin/audit-logs`. Filters `action, entity_type, entity_id, user_id, date range`.
Append-only; no create/update/delete endpoints. Item:
`{ id, user, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent, created_at }`.
Recorded actions include `USER_LOGIN, MARK_UPDATED, MARKS_SUBMITTED, RESULTS_PROCESSED,
RESULTS_APPROVED, RESULTS_PUBLISHED, RESULT_ADJUSTED, PAYMENT_CREATED, PAYMENT_VERIFIED,
SMS_SENT, SCHOOL_CREATED, SCHOOL_STATUS_CHANGED, ROLE_CHANGED, PARENT_LINKED`.

---

## 19. System

### GET `/health`
Public. `{ "status":"ok", "checks": { "db":"ok", "redis":"ok", "queue":"ok" } }`.
`503` if any critical check fails. No version/build details exposed publicly.

### GET `/meta`
Auth. Client bootstrap: enum values, the user's school settings relevant to the client
(`ranking_enabled`, `default_currency`), enabled services, feature flags.

---

## 20. Webhooks summary

| Path | Source | Auth |
|---|---|---|
| `/webhooks/clickpesa` | ClickPesa | Signature header + IP allow-list |
| `/webhooks/beem` (optional) | Beem delivery reports | Signature / shared secret |

Both: idempotent, always `200` on valid receipt, map via adapter, update logs in a DB transaction.

---

## 21. Implementation order for this document

1. Envelope, error handler, `Idempotency-Key` middleware, rate-limit groups, `/health`.
2. Auth (`login`, `logout`, `me`, password reset, OTP), Sanctum, `TenantScope`, six-check middleware + base policy.
3. Platform: schools, plans, subscriptions, `/admin/dashboard`.
4. School config + services + settings.
5. Academic structure + grading schemes.
6. Teachers + assignments; students + enrollments; parents + linking; imports.
7. Examinations + lifecycle.
8. Marks (roster, upsert, submit).
9. Result Engine + review/approve/publish + adjust.
10. Parent/student surfaces + entitlement gating.
11. Payments + ClickPesa adapter + webhook.
12. SMS + Beem adapter + result-publication SMS.
13. Analytics, reports, audit log read, `/meta`.

Each endpoint ships with: FormRequest validation, policy, resource transformer, feature test
(happy path + authz + tenant isolation), and an OpenAPI path entry.

---

## 22. OpenAPI

The machine-readable contract lives at `backend/openapi/openapi.yaml`, generated/verified in CI.
Swagger UI served at `/docs` in non-production environments only.
