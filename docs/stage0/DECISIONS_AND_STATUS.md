# Stage 0 — Decisions and Status

> **Scope:** engineering record for Stage 0 of `docs/IMPLEMENTATION_KICKOFF.md`.
> **Authority:** `BM-1.0` → `DB-1.0`, `PB-1.0`, `DAB-1.0`. This file records decisions taken
> *inside* the baselines; it never changes a baseline. Baseline changes need a CR (BM-1.0 §5).

---

## 1. Status summary

| Area | State | Evidence |
|---|---|---|
| Repo skeleton (modular monolith) | Done | `backend/app/Domain/{Identity,Tenant,Authorization,Audit}` |
| Docker dev environment | Done | `docker-compose.yml`, `docker/postgres/init/01-create-databases.sql` |
| D01/D02 migrations | Done | 9 entities only; no deferred-domain tables |
| Auth + Tenant + Membership, single role (A-01) | Done | `tenant_memberships.role_id`, no role join table |
| Permission registry, 57 keys | Done | generated from `docs/stage0/permission_matrix.json`, verified against PB-1.0 |
| Role matrix seed | Done | 140 grants (38/35/17/7/5 + 16/11/6/5) |
| Tenant context + isolation rules | Done | `TenantContext`, `TenantScope`, `ResolveTenantContext` |
| Audit + correlation foundation | Done | `AuditSink` → log file; no `audit_logs` table (D12) |
| Health, logging, metrics | Done | `/health/live`, `/health/ready`, `/metrics` |
| CI gates | Done | `.github/workflows/backend-ci.yml` |
| Cross-tenant negative tests (first set) | Done | CT-01, CT-02, CT-03, CT-10, CT-11 |

**Verification (last run):** `composer lint` PASS (121 files) · `composer analyse` level 6, no errors ·
`composer test` 99 passed, 825 assertions · `php artisan migrate:fresh --seed` clean.

---

## 2. Baseline conformance

### 2.1 Entities created (DB-1.0 §3.3)

Only D01/D02 entities exist, as the kickoff §5 requires:

`users`, `user_sessions`, `tenant_memberships`, `tenant_invitations`, `roles`, `permissions`,
`role_permissions` (D01) · `tenants`, `tenant_business_profiles` (D02).

Framework tables (`cache`, `jobs`, `failed_jobs`, `job_batches`, `password_reset_tokens`,
`personal_access_tokens`, `migrations`) are infrastructure, not domain entities.

**No table exists for a deferred domain.** Confirmed by test: `AuditTest::there_is_no_audit_logs_table_in_stage_0`.

### 2.2 Normative decisions honoured

| Decision | Implementation |
|---|---|
| A-01 single role per membership | `tenant_memberships.role_id`; REJ-02 / PR-03 not implemented |
| PB-1.0 deny by default | `AuthorizationService` returns false unless every layer passes |
| PB-1.0 §6.2 / §8 SoD | admin cannot touch an owner; no self role change; last owner protected; only an owner may assign owner |
| DAB-1.0 §3 decision flow | auth → membership → resource → key → state → audit |
| TI-01 | tenant resolved only from the route tenant or validated membership selector; never body/query |
| TI-02 | `TenantScope` fail-closed on every tenant-owned model |
| TI-03 | `SetTenantContext` job middleware re-verifies the tenant before the handler |
| TI-09 | `Redactor` + `AssignRequestId`; no secrets or PII in logs |
| INV-19 | invitation tokens stored as SHA-256 only, never returned or audited |

### 2.3 Cross-tenant test coverage (DAB-1.0 §7)

| ID | State | Where |
|---|---|---|
| CT-01 | Covered | `CrossTenantIsolationTest::ct_01_*`, `TenantApiTest` |
| CT-02 | Covered | `CrossTenantIsolationTest::ct_02_*` |
| CT-03 | Covered | `CrossTenantIsolationTest::ct_03_*` |
| CT-10 | Covered | `CrossTenantIsolationTest::ct_10_*`, `PermissionSeedTest` |
| CT-11 | Covered | `CrossTenantIsolationTest::ct_11_*`, `TenantMemberApiTest` |
| CT-04, CT-05, CT-06, CT-07, CT-08, CT-09, CT-12 | **Not covered** | Depend on RAG/vector, export, AI context and support grants — all deferred. These remain release gates for their stages. |

---

## 3. Decisions taken (not all are approved)

### 3.1 Engineering decisions (inside baseline authority)

| ID | Decision | Rationale |
|---|---|---|
| `DEC-STAGE0-07` | `user_sessions` **is** the framework database session store (`SESSION_TABLE=user_sessions`), with a string primary key | One session concept instead of two tables; the D01 entity is actually used. Documented deviation from "UUID everywhere" |
| `DEC-STAGE0-08` | `email` columns use `citext` (`users`, `password_reset_tokens`, `tenant_invitations`) | Case-insensitive identity without application-level normalisation |
| `DEC-STAGE0-09` | `REDIS_CLIENT=predis` | The PHP build here has no `redis` extension; predis keeps cache/queue/session working |
| `DEC-STAGE0-10` | `personal_access_tokens` uses `uuidMorphs` | Sanctum requires a matching morph key type for UUID users |
| `DEC-STAGE0-11` | Tenant-owned models are an explicit set (membership, invitation, business profile). `UserSession` is excluded | The session driver writes rows with no tenant context; isolation there is by `user_id` |
| `DEC-STAGE0-12` | Permission data is generated (`database/scripts/generate_permission_data.php`) from `docs/stage0/permission_matrix.json` | Removes transcription risk for 57 keys / 285 cells; a test re-checks the matrix against PB-1.0 |
| `DEC-STAGE0-13` | Membership routes resolve the membership through the tenant scope, so a foreign id is `404`, not `403` | `404` does not disclose that a foreign id exists (CT-01) |

### 3.2 Decisions that need Product Owner sign-off

| ID | Open decision | Current behaviour | Impact if unconfirmed |
|---|---|---|---|
| `DEC-STAGE0-01` | Kill-switch semantics | `PERMISSIONS_ENFORCE=false` **denies everything** (fail-closed) and logs critical once per process | If the intended switch is "allow all in an emergency", this must be changed deliberately — it is a security posture decision |
| `DEC-STAGE0-02` | Audit persistence | Log sink only; **no `audit_logs` table** | Durable, queryable audit needs D12 (entity + retention). Until then, audit evidence is log files |
| `DEC-STAGE0-03` | Angular 22 on Node 26 | Frontend is build-only and its CI job is non-blocking; CI pins Node 22 | A supported Node version must be chosen before frontend feature work |
| `DEC-STAGE0-04` | Stale databases `lineoa` / `lineoa_test` | Left untouched (empty, superseded schema with `membership_roles`, `line_channel_credentials`, `branches`) | They contradict the baseline and must not be used. Dropping them needs explicit approval |
| `DEC-STAGE0-05` | Tenant selector via `X-Tenant-Id` | Header accepted only when it matches an active membership; route `{tenant}` takes precedence | Confirm no client needs tenant selection from body/query (which stays forbidden) |
| `DEC-STAGE0-06` | Platform staff roles | No platform-staff table (D13 deferred). `AuthorizationService::canPlatform()` reads a `platform_role_key` attribute and denies otherwise | Real platform roles need D13 plus a staff entity; until then platform endpoints are effectively closed |

---

## 4. Deviations from `docs/stage0/STAGE0_SPEC.md` worth noting

1. `user_sessions` primary key is a string, not a UUID (see `DEC-STAGE0-07`).
2. `PermissionScope` enum values follow the PB-1.0 scope strings (`tenant/bot`, `tenant/conversation`)
   rather than inventing separate cases, so a seeded row always maps to an enum case.
3. The `tenant` middleware is applied per route after `auth:sanctum` instead of being appended to the
   `api` group; in the group it would run before authentication and never see a user.
4. `/metrics` is available in local/testing or with `platform.audit.view`, not publicly.

---

## 5. What Stage 0 deliberately does not do

- No LINE connect/webhook, no AI provider/key management, no billing, no KYC, no automation.
- No `support_access_grants`, `feature_flags`, `audit_logs`, `domain_event_*`, `automation_*`,
  `integration_*`, `ai_tool_*`, CRM or notification tables.
- No RLS. TI-11 is optional and compensating policy tests are what Stage 0 provides.
- No production secrets: `.env.example` has an empty `APP_KEY` and local-only credentials.

---

## 6. Suggested next steps

1. PO sign-off on `DEC-STAGE0-01` … `DEC-STAGE0-06`.
2. Record baseline version + hashes in the release notes for the Stage 0 tag (already in README).
3. Decide the fate of the stale `lineoa` / `lineoa_test` databases.
4. Before Stage 1: close R07 (Channel↔Bot multiplicity), secret reference/vault, webhook conflict consent.
5. Approve the Test Plans as working drafts so CT-04..CT-12 can be scheduled against their stages.
