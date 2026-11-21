# AI LINE OA SaaS

Multi-tenant SaaS for managing LINE Official Account operations with AI assistance.
Repository layout: `backend/` (Laravel 13), `frontend/` (Angular 22, build-only in Stage 0), `docs/` (governance and baselines, read-only in Stage 0).

## Baselines

| Baseline ID | Name | Version |
|---|---|---|
| `BM-1.0` | Baseline Manifest | 1.0 |
| `DB-1.0` | Domain Baseline | 1.0 |
| `PB-1.0` | Permission Baseline | 1.0 |
| `DAB-1.0` | Data Access Baseline | 1.0 |

SHA-256 hashes of baseline documents (from `docs/BASELINE_MANIFEST.md` section 2.1):

| File | SHA-256 |
|---|---|
| `DOMAIN_BASELINE.md` | `85701D265E00EAB8A7A2DF93C2D44B7F73978D40978FA085ACA8644518326AF6` |
| `PERMISSION_BASELINE.md` | `0685AF01373E3D2CA258C8AB3FAF5EF39043C43F739C5E90A535B43E2CD5F079` |
| `DATA_ACCESS_BASELINE.md` | `60F7A69B9834A642D88BC5B49EC00EB399B5285492E8C566875291614896D7FF` |

## Stage 0 scope

- Modular monolith skeleton (Laravel 13 backend).
- Dev environment: PostgreSQL 16 + pgvector, Redis 7, MinIO (S3-compatible).
- Identity, tenant, membership with single-role model (A-01); 9 D01/D02 entities only.
- Permission registry (57 Core keys) and `PERMISSIONS_ENFORCE` kill switch (fail-closed).
- Tenant context and isolation foundation; cross-tenant negative tests.
- Audit log sink and request-ID/correlation foundation (no `audit_logs` table).
- Health checks, structured logging, CI harness.

> **Out of scope:** LINE, AI, Billing, KYC and Automation are out of scope for Stage 0 and remain out of scope until their decisions (D-01..D-28) are approved by the Product Owner. Do not implement them.

## Local development

### Start the dev stack

From the repository root:

```sh
docker compose up -d
docker compose ps
```

Services:

| Service | Container | Host port |
|---|---|---|
| PostgreSQL 16 + pgvector | `ailine-postgres` | `55432` |
| Redis 7 | `ailine-redis` | `56379` |
| MinIO | `ailine-minio` | `9000` (API), `9001` (console) |

Local-only credentials are defined in `docker-compose.yml` and `backend/.env.example`. Do not reuse them outside local development.

> **Port conflict warning:** if containers named `lineoa-postgres` / `lineoa-redis` are already running on
> this machine they occupy `55432` and `56379`. Stop them (`docker stop lineoa-postgres lineoa-redis`)
> before starting the compose stack, or point `backend/.env` at whichever instance you keep. Never run
> both against the same ports.

> **Redis client:** PHP here has no `redis` extension, so `REDIS_CLIENT=predis` (pure PHP). Set it to
> `phpredis` only on hosts where the extension is installed.

### Backend setup and tests

```sh
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan test
```

The test suite runs against PostgreSQL database `ai_line_oa_saas_test` (not SQLite), configured in `backend/phpunit.xml`.

### Quality gates

```sh
cd backend
composer lint      # Pint, style
composer analyse   # PHPStan / Larastan level 6
composer test      # PHPUnit
composer check     # all three, in that order
```

All three are enforced in CI (`.github/workflows/backend-ci.yml`) against real PostgreSQL (pgvector) and
Redis service containers.

## Stage 0 API surface

| Method | Path | Permission |
|---|---|---|
| POST | `/api/v1/auth/register` | public (creates user + tenant + owner) |
| POST | `/api/v1/auth/login` | public, throttled 5/min |
| POST | `/api/v1/auth/logout` | authenticated |
| GET | `/api/v1/me` | authenticated |
| GET | `/api/v1/tenants` | authenticated (own tenants only) |
| GET | `/api/v1/tenants/{tenant}` | `tenant.settings.view` |
| PATCH | `/api/v1/tenants/{tenant}` | `tenant.settings.update` |
| GET | `/api/v1/tenants/{tenant}/members` | `tenant.member.view` |
| POST | `/api/v1/tenants/{tenant}/invitations` | `tenant.member.invite` |
| PATCH | `/api/v1/tenants/{tenant}/members/{membership}` | `tenant.member.update_role` |
| DELETE | `/api/v1/tenants/{tenant}/members/{membership}` | `tenant.member.remove` |
| GET | `/health/live`, `/health/ready` | public |
| GET | `/metrics` | local only, or `platform.audit.view` |

Tenant selection is server-side: the route `{tenant}` or the `X-Tenant-Id` header must match an **active
membership**, otherwise the request is `403` (TI-01). See `docs/stage0/STAGE0_SPEC.md`.

## Where the governance decisions live

Engineering decisions taken during Stage 0, including the ones that still need Product Owner sign-off,
are recorded in [`docs/stage0/DECISIONS_AND_STATUS.md`](docs/stage0/DECISIONS_AND_STATUS.md).

