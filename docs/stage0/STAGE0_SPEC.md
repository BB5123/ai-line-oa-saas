# Stage 0 Implementation Contract

> **Status:** Working implementation contract (not a baseline).
> **Authority:** `BASELINE_MANIFEST.md` (BM-1.0) → DB-1.0, PB-1.0, DAB-1.0.
> **Scope source:** `docs/IMPLEMENTATION_KICKOFF.md` §3.
> **Rule:** If this contract and an approved baseline disagree, the **baseline wins** and the
> conflict is reported, not silently resolved.

---

## 0. Hard guardrails (non-negotiable)

1. No LINE / AI / Billing / KYC / Automation implementation in Stage 0.
2. **No schema for deferred domains.** Specifically: no `audit_logs` table (D12 deferred),
   no `support_access_grants` (D13), no `feature_flags`, no `domain_event_registry`,
   no `automation_*`, no `integration_*`, no `ai_tool_*`, no CRM/Notification tables.
3. No secrets in the repository.
4. No baseline document edits without a CR (BM-1.0 §5).
5. Every new endpoint ships with an allow test **and** a deny test.

---

## 1. Runtime facts (verified 2026-11-21)

| Component | Version | Notes |
|---|---|---|
| PHP | 8.4.15 (ZTS, NTS build flags irrelevant) | `pdo_pgsql`, `pgsql`, `intl`, `bcmath`, `sodium` available |
| Laravel | 13.43.0 | `backend/` |
| Composer | 2.8.3 | |
| PostgreSQL | 16.16 + pgvector 0.8.7 | container `lineoa-postgres`, host port **55432** |
| Redis | 7.4.12 | container `lineoa-redis`, host port **56379** |
| Node.js | 26.7.0 | Angular 22 support unproven — see §9 |
| pnpm / npm | 11.25.0 / 11.12.1 | |

**Databases (created for Stage 0):**

| Name | Purpose |
|---|---|
| `ai_line_oa_saas` | development |
| `ai_line_oa_saas_test` | test suite (Postgres, **not** sqlite) |

Credentials for local dev only: user `lineoa`, password `lineoa_local_only`, host `127.0.0.1`, port `55432`.

> **Stale schemas quarantined:** the databases `lineoa` and `lineoa_test` in the same container hold a
> superseded schema (`membership_roles`, `line_channel_credentials`, `branches`,
> `conversation_messages`→`conversations`) that **contradicts** the approved baseline
> (A-01/REJ-02/REJ-03). They are empty (0 rows) and must **not** be used or migrated. Do not drop
> them without PO approval.

---

## 2. Repository layout

```
/                       repo root (git)
├─ backend/             Laravel 13 modular monolith
├─ frontend/            Angular 22 workspace (Stage 0: build-only, no feature work)
├─ docs/                governance + baselines (read-only in Stage 0)
├─ references/          third-party reference sources (not built)
├─ docker-compose.yml   dev stack (postgres+pgvector, redis, minio)
└─ README.md            must record baseline versions + hashes
```

Backend module layout (modular monolith; one namespace root per module):

```
backend/app/
├─ Domain/
│  ├─ Identity/        User, Membership, Invitation, Session, Role, Permission
│  ├─ Tenant/          Tenant, TenantBusinessProfile, tenant status
│  ├─ Authorization/   PermissionRegistry, RoleMatrix, Gate glue, KillSwitch
│  └─ Audit/           AuditEvent, AuditSink contract + log sink
├─ Http/
│  ├─ Controllers/Api/V1/
│  ├─ Middleware/      RequestId, ResolveTenantContext
│  ├─ Requests/
│  └─ Resources/
├─ Support/            TenantContext, ValueObjects (TenantId, RequestId)
└─ Providers/
```

Rules:
- A module may not import another module's `Models` directly from controllers; go through
  the module's service/action classes. (Reviewer-enforced in Stage 0, not yet static.)
- `app/Models` keeps only the framework `User` bridge if necessary; all domain models live in
  their module namespace.

---

## 3. D01/D02 schema (only these 9 entities)

UUID primary keys everywhere (`HasUuids`), `timestamps` (timestamptz), no soft deletes unless stated.
All FKs are real constraints. Every tenant-owned table has `tenant_id` (uuid, indexed, FK).

### D02 — `tenants`
| Column | Type | Notes |
|---|---|---|
| id | uuid PK | |
| name | string(120) | not null |
| slug | string(63) | unique, `^[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$` |
| status | string(16) | enum: `pending`,`active`,`suspended`,`closed`; default `active`; indexed |
| suspended_at / closed_at | timestamp nullable | lifecycle stamps |
| created_at / updated_at | timestamptz | |

### D02 — `tenant_business_profiles` (1:1 tenants)
`id`, `tenant_id` (uuid unique FK cascade), `legal_name` string(200) nullable,
`tax_id` string(64) nullable, `address_line1` string(200) nullable, `address_line2` nullable,
`city` nullable, `province` nullable, `postal_code` string(20) nullable, `country_code` char(2) nullable,
`contact_email` nullable, `contact_phone` string(32) nullable, timestamps.

### D01 — `users` (align the existing table; do not create a second one)
`id` uuid PK, `name` string(120), `email` citext unique, `email_verified_at` nullable,
`password` string, `status` string(16) default `active`, `last_login_at` nullable,
`remember_token` nullable, timestamps. Removed: `auto_increment` id.

Consequences that must be handled in the same change:
- `password_reset_tokens.email` becomes `citext` (must match `users.email`).
- `personal_access_tokens` must use `uuidMorphs('tokenable')`, not `morphs()`, or Sanctum breaks.
- The default `sessions` table is **not** created; `user_sessions` (below) replaces it.

### D01 — `user_sessions`

This table **is** Laravel's database session store (`SESSION_TABLE=user_sessions`), extended with the
D01 fields, so there is exactly one session concept in the system (no duplicate `sessions` table).
Laravel's `DatabaseSessionHandler` requires `id` (string), `user_id`, `ip_address`, `user_agent`,
`payload`, `last_activity`, so the primary key stays a string and is **not** a UUID — the one
documented deviation from the "UUID everywhere" rule, justified by framework integration.
`id` string(255) PK · `user_id` uuid nullable FK→users nullOnDelete · `tenant_id` uuid nullable
FK→tenants nullOnDelete (active tenant at the time) · `ip_address` string(45) nullable ·
`user_agent` text nullable · `payload` longText · `last_activity` integer indexed ·
`expires_at` nullable · `revoked_at` nullable.

### D01 — `roles` (9 rows: 5 tenant + 4 platform)
`id` uuid PK, `key` string(40) **unique**, `name` string(80), `area` string(8) enum `tenant|platform`,
`is_system` boolean default true (all 9 are system roles in v1.0), `description` nullable, timestamps.

Keys: `owner`, `tenant_admin`, `bot_manager`, `agent`, `viewer`,
`platform_super_admin`, `platform_operations`, `platform_finance`, `platform_support`.

### D01 — `permissions` (57 rows: 39 tenant + 18 platform)
`id` uuid PK, `key` string(80) **unique**, `area` string(8) enum `tenant|platform`,
`scope` string(20), `description` nullable, timestamps.

### D01 — `role_permissions`
`role_id` FK→roles cascade, `permission_id` FK→permissions cascade, unique(`role_id`,`permission_id`).
No `id` column.

### D01 — `tenant_memberships` (single role — A-01)
`id` uuid PK, `tenant_id` FK→tenants cascade, `user_id` FK→users cascade, `role_id` FK→roles restrict,
`status` string(16) enum `invited|active|suspended|revoked` default `active`,
`joined_at` nullable, `revoked_at` nullable, timestamps.
Unique(`tenant_id`,`user_id`). Index(`user_id`,`status`). Index(`role_id`).
**No join table for roles** (REJ-02 / PR-03).

### D01 — `tenant_invitations`
`id` uuid PK, `tenant_id` FK cascade, `email` citext, `role_id` FK restrict,
`invited_by_user_id` FK→users nullOnDelete, `token_hash` char(64) unique,
`status` string(16) enum `pending|accepted|revoked|expired` default `pending`,
`expires_at` timestamp, `accepted_at` nullable, `revoked_at` nullable, timestamps.
Unique(`tenant_id`,`email`,`status`) is **not** required; instead partial unique index on
(`tenant_id`,`email`) where `status = 'pending'`.

Constraints to add at DB level where cheap: `role_id` must reference a role whose `area='tenant'`
(enforced in application layer + test; document as an invariant).

---

## 4. Permission registry (PB-1.0)

- Single source of truth: `App\Domain\Authorization\PermissionRegistry` (PHP class, constants + `all()`).
- 57 keys exactly: 39 `tenant.*` + 18 `platform.*`, transcribed from PB-1.0 §6/§7.
- Canonical seed data derived from the registry, not hand-written SQL.
- Role matrix from PB-1.0 §6.1/§7 seeded into `role_permissions`:
  `Y` → granted, `S` → granted **and** flagged as scoped, `C`/`J` → **not granted** by default,
  `—` → not granted.
  `C` (conditional) and `J` (JIT) are *not* default grants; they must be requested per-action.
  Scoped keys are granted but every check must also resolve the object scope.
- **Key lint test** (`tests/Unit/PermissionRegistryTest.php`) asserts:
  1. exactly 57 keys, 39 tenant, 18 platform;
  2. every key matches `^[a-z][a-z0-9_]*(\.[a-z][a-z0-9_]*)+$`;
  3. no duplicates; no expansion/deferred keys present (assert the known deferred list is absent);
  4. the key list equals the table parsed from `docs/PERMISSION_BASELINE.md` §6.1/§7 at test time
     (parse the markdown; fail loudly if the doc changes).
- **Kill switch:** `PERMISSIONS_ENFORCE` (default `true`).
  - `true` → normal evaluation.
  - `false` → **fail-closed**: every permission check denies, and a `critical` audit/log record is
    emitted once per request. This is deliberate: a security system's kill switch must not open the
    system. (Flagged as `DEC-STAGE0-01` for PO confirmation.)

---

## 5. Tenant context and isolation (DAB-1.0)

- `ResolveTenantContext` middleware, order: `auth` → `ResolveTenantContext` → controller.
- Resolution order: (1) `X-Tenant-Id` header, (2) session/active tenant record. **Never** from
  request body or query string. The header is a *selector*, never an authority: it must match an
  `active` membership for the authenticated user, else `403` (no tenant enumeration: `404` when the
  caller has no membership — choose `403` and document).
- `TenantContext` is a request-scoped singleton (`app()->scoped`), exposing `id()`, `require()`,
  `has()`, `run($tenantId, fn)`.
- `BelongsToTenant` trait + `TenantScope` global scope on every tenant-owned model:
  - applies `where tenant_id = current` whenever a context exists;
  - **throws** `MissingTenantContext` when a query runs without a context (fail-closed);
  - explicit escape hatch `withoutTenantScope()` allowed only in: queue/console contexts that set a
    context first, seeders, and tests.
- Writes: creating a tenant-owned row without a matching context throws.
- Queue jobs: `TenantAware` interface + `SetTenantContext` job middleware; job payloads carry
  `tenant_id`; the middleware re-verifies the tenant still exists and is `active` (TI-03).

---

## 6. Audit + correlation foundation

- **No `audit_logs` table** (D12 deferred, guardrail §0.2).
- `App\Domain\Audit\AuditEvent` (immutable value object): `action` (dotted), `actorUserId`,
  `tenantId`, `subjectType`, `subjectId`, `metadata` (array, redacted), `occurredAt`, `requestId`.
- `AuditSink` interface with `record(AuditEvent): void`; bindings:
  `LogAuditSink` (default, writes a redacted JSON line to the `audit` log channel),
  `NullAuditSink` (tests).
- Redaction is mandatory: keys matching `password|secret|token|authorization|api_key|channel_access_token`
  are replaced with `[redacted]` before reaching any sink or log (TI-09).
- `RequestId` middleware: accept a valid inbound `X-Request-ID` (uuid or 8–64 chars `[A-Za-z0-9._-]`),
  otherwise generate a UUIDv7; store on `RequestContext`; add to every log record via
  `Log::shareContext`/monolog processor; echo in the response header `X-Request-ID`.
- Stage 0 audit call sites: auth login/logout, membership invite/role-change/remove, tenant setting update.

---

## 7. API surface (v1) — Stage 0 only

All under `/api/v1`, JSON, Sanctum token auth for machine clients, session for browsers.
Success/error envelope consistent; validation errors `422`; auth `401`; authorization `403`; missing `404`.

| Method | Path | Permission | Notes |
|---|---|---|---|
| POST | `/api/v1/auth/register` | public | creates user + tenant + `owner` membership in one transaction |
| POST | `/api/v1/auth/login` | public | issues Sanctum token; rate-limited |
| POST | `/api/v1/auth/logout` | auth | revokes current token/session |
| GET | `/api/v1/me` | auth | user + memberships + active tenant + effective permission keys |
| GET | `/api/v1/tenants` | auth | tenants the caller is an active member of |
| GET | `/api/v1/tenants/{tenant}` | `tenant.settings.view` | metadata only |
| PATCH | `/api/v1/tenants/{tenant}` | `tenant.settings.update` | name/status-independent fields |
| GET | `/api/v1/tenants/{tenant}/members` | `tenant.member.view` | paginated |
| POST | `/api/v1/tenants/{tenant}/invitations` | `tenant.member.invite` | hashed token, no plaintext secret |
| PATCH | `/api/v1/tenants/{tenant}/members/{membership}` | `tenant.member.update_role` | cannot change an `owner` (Admin); no self-escalation |
| DELETE | `/api/v1/tenants/{tenant}/members/{membership}` | `tenant.member.remove` | cannot remove the last `owner` |
| GET | `/health/live` | public | process is up |
| GET | `/health/ready` | public | DB + Redis reachable |
| GET | `/metrics` | `platform.audit.view` or local only | Prometheus text, basic counters |

Authorization is enforced by Laravel Gates backed by `PermissionRegistry` + `AuthorizationService`.
Policies for `Tenant`, `Membership` resolve tenant boundary **and** permission key.

---

## 8. Observability & CI

- Structured JSON logging in `staging`/`production`, human-readable locally; every line carries
  `request_id`, `tenant_id` (when present), `user_id` (when present). Never secrets/PII (TI-09).
- `docker-compose.yml`: `postgres` (pgvector/pgvector:pg16, ports 55432:5432, two DBs), `redis`
  (56379:6379), `minio` (9000/9001) — S3-compatible storage for TI-06 groundwork only.
- CI (`.github/workflows/backend-ci.yml`): PHP 8.4, services postgres+pgvector and redis,
  steps: `composer validate` → `composer install` → `pint --test` → `phpstan analyse` →
  `php artisan test`. Frontend job: `npm ci` + `npm run build` (non-blocking until Angular/Node
  compatibility is settled — see §9).
- `README.md` records baseline IDs, versions, SHA-256 hashes, and how to run everything.

---

## 9. Known open items to report (do not silently decide)

| ID | Item | Why it blocks |
|---|---|---|
| `DEC-STAGE0-01` | Kill-switch semantics: fail-closed (chosen) vs allow-all | Security posture; needs PO sign-off |
| `DEC-STAGE0-02` | Audit persistence is log-sink only; `audit_logs` waits for D12 | Stage 5 dependency |
| `DEC-STAGE0-03` | Angular 22 on Node 26 is unverified; frontend CI is non-blocking | Frontend scaffold may need Node 22 LTS |
| `DEC-STAGE0-04` | Stale `lineoa`/`lineoa_test` databases retained; drop requires PO approval | Avoid destructive action |
| `DEC-STAGE0-05` | Tenant selector may arrive via `X-Tenant-Id` header (validated against membership) | Confirm no body/query tenant is ever required |

---

## 10. Acceptance for Stage 0 exit

1. `php artisan migrate:fresh --seed` succeeds on `ai_line_oa_saas`; only the 9 D01/D02 tables
   (+ framework tables) exist. A schema test asserts no deferred table exists.
2. `php artisan test` green, including:
   - permission registry lint (57 keys, matches doc);
   - role matrix seed matches PB-1.0 §6.1/§7 for every cell;
   - CT-01 cross-tenant read/update/delete/publish denied with no side effect;
   - CT-02 nested parent mismatch denied;
   - CT-03 queue job with missing/forged tenant context rejected;
   - CT-10 tenant role cannot perform platform action;
   - CT-11 list/search/count never leaks another tenant's rows;
   - single-role enforcement (a membership has exactly one role);
   - kill switch fail-closed;
   - correlation id generated/propagated/echoed;
   - audit redaction of secrets.
3. `pint --test` and `phpstan` clean at the configured level.
4. `/health/live` and `/health/ready` return the documented payloads.
5. README records baseline version + hashes.
