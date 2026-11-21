# Test Plan — AI LINE OA SaaS

> **สถานะเอกสาร:** แผนทดสอบรวม (Master Test Plan) — ยังไม่ใช่ผลทดสอบ  
> **Baseline ที่อ้างอิง:** [Permission Baseline v1.0](PERMISSION_BASELINE.md), [Data Access Baseline v1.0](DATA_ACCESS_BASELINE.md), [Domain Baseline v1.0](DOMAIN_BASELINE.md)  
> **Security companion:** [Security Test Plan](SECURITY_TEST_PLAN.md)  
> **วันที่จัดทำ:** 21 พฤศจิกายน 2026  
> **ขอบเขต:** Core Stage 0–5, R01–R12; Deferred domains และ Expansion แยกตาม §10

---

## 1. วัตถุประสงค์และหลักการ

1. ทดสอบ **Allow path** ของทุก flow ที่อนุมัติใน baseline
2. ทดสอบ **Deny path** สำหรับ role/scope/state/tenant ที่ไม่ได้รับสิทธิ์
3. ทดสอบ **failure path** ที่สำคัญ: duplicate, timeout, provider failure, expired grant, revoked membership
4. เชื่อมผลทดสอบกับ permission key และ data access rule
5. รักษา **tenant isolation** ในทุก test layer

**หลัก:** test case หนึ่งรายการต้องระบุ precondition, steps, expected allow/deny และ evidence; ห้ามใช้ production data

---

## 2. Test Strategy และ Levels

| Level | ขอบเขต | เครื่องมือที่แนะนำ |
|---|---|---|
| Unit | Domain/state/quota/pricing/routing | Pest/PHPUnit, Vitest |
| Feature/API | Auth, tenant, policy, idempotency | Laravel HTTP tests |
| Integration | PostgreSQL/pgvector, Redis, S3, provider mocks | Testcontainers/containers |
| Contract | LINE, AI Provider, Payment | Mock server/contract tests |
| E2E | Connect → Upload → RAG → Sandbox → Inbox → Billing | Playwright |
| Security | Permission/tenant/IDOR/secret/SSRF | ตาม Security Test Plan |
| Load | Webhook, queue, quota, RAG | k6/Artillery |
| AI Evaluation | Groundedness, Thai, citation, handover | Dataset + human review |
| Operations | Backup/restore, queue/DLQ, alerts | Staging drill |

---

## 3. Test Environment และ Data

| องค์ประกอบ | ข้อกำหนด |
|---|---|
| App | Production candidate build |
| DB | PostgreSQL + pgvector |
| Queue/Cache | Redis |
| Storage | Private S3-compatible |
| LINE/AI/Payment | Sandbox หรือ mock ที่ sign/verify ได้ |
| Time | ควบคุมเวลาได้ |
| Data | Synthetic: Tenant A/B, roles, bots, KB, conversations, invoices |

> ใช้ fixture ชุดเดียวกับ Security Test Plan §3 เพื่อให้ cross-tenant tests อ้างอิง ID เดียวกัน

---

## 4. Functional Test Suites

### 4.1 Auth / Tenant / Membership

| ID | Scenario | Allow | Deny/Edge | Expected |
|---|---|---|---|---|
| FUNC-AUTH-01 | Register/login | new user login | invalid password | 200/401 |
| FUNC-AUTH-02 | Password reset | valid token | reuse/expired token | 200/400 |
| FUNC-AUTH-03 | Create workspace | authenticated user | duplicate slug | 201/422 |
| FUNC-AUTH-04 | Invite member | Owner/Admin | BM/Agent/Viewer | 201/403 |
| FUNC-AUTH-05 | Change role | Owner/Admin non-Owner | Admin→Owner; self-escalate | 200/403 |
| FUNC-AUTH-06 | Remove member | Owner/Admin non-Owner | last Owner | 204/409 |
| FUNC-AUTH-07 | Multi-tenant switch | member of A/B | user not member | 200/403 |
| FUNC-AUTH-08 | Viewer read-only | GET allowed resources | POST/PATCH/DELETE | 200/403 |

### 4.2 LINE Integration

| ID | Scenario | Allow | Deny/Edge | Expected |
|---|---|---|---|---|
| FUNC-LINE-01 | Connect valid channel | Owner/Admin | BM/Agent/Viewer | 201/403 |
| FUNC-LINE-02 | Invalid credentials | — | wrong secret | 422; no secret echo |
| FUNC-LINE-03 | Verify channel | valid token | LINE API error | 200/502 |
| FUNC-LINE-04 | Provision webhook | Owner/Admin | existing other-system URL | 200 + consent, or 409 |
| FUNC-LINE-05 | Webhook signature | valid signature | invalid/tampered body | 200/401 |
| FUNC-LINE-06 | Duplicate event | one reply | same webhookEventId | one side effect |
| FUNC-LINE-07 | Reply token expiry | Push fallback policy | quota not allowed | 200/422 |
| FUNC-LINE-08 | Disconnect/reconnect | Owner/Admin | URL no longer platform-owned | 204/409 |

### 4.3 Bot / Persona / Publish

| ID | Scenario | Allow | Deny/Edge | Expected |
|---|---|---|---|---|
| FUNC-BOT-01 | Create bot | Owner/Admin | BM outside assignment | 201/403 |
| FUNC-BOT-02 | Edit persona draft | Owner/Admin/BM scoped | BM other bot | 200/403 |
| FUNC-BOT-03 | Publish version | Owner/Admin/BM scoped | invalid config | 200/422 |
| FUNC-BOT-04 | Immutable published | runtime reads published | edit published version | 200; new draft only |
| FUNC-BOT-05 | Rollback | validated previous version | invalid version | 200/422 |
| FUNC-BOT-06 | Pause bot | Owner/Admin/BM | Agent/Viewer | 200/403 |
| FUNC-BOT-07 | Channel binding | bot/channel same tenant | cross-tenant binding | 200/403 |
| FUNC-BOT-08 | Delete bot | Owner/Admin | BM/Agent/Viewer | 204/403 |

### 4.4 Knowledge / RAG

| ID | Scenario | Allow | Deny/Edge | Expected |
|---|---|---|---|---|
| FUNC-KB-01 | Upload PDF/DOCX/TXT | Owner/Admin/BM scoped | unsupported type | 201/422 |
| FUNC-KB-02 | URL ingestion | safe HTTPS | loopback/private/metadata | 201/403 |
| FUNC-KB-03 | Version promotion | all steps success | parser failure | ready/failed; old version retained |
| FUNC-KB-04 | Reprocess | Owner/Admin/BM scoped | concurrent reprocess | 202/409 |
| FUNC-KB-05 | Delete document | Owner/Admin/BM scoped | cross-KB | 204/403 |
| FUNC-KB-06 | Retrieval + citation | tenant/bot corpus | cross-tenant query | 200; no foreign chunk |
| FUNC-KB-07 | Embedding profile | same profile | mixed profile | 200/422 |
| FUNC-KB-08 | Chunking Thai | sentence-aware | overlong chunk | 200; boundary correct |
| FUNC-KB-09 | Upload limits | within limit | zip/xml bomb | 201/422 |
| FUNC-KB-10 | Sandbox citation | citation from used chunk | fabricated citation | 200; no invented source |

### 4.5 Conversation / Handover / CRM-lite

| ID | Scenario | Allow | Deny/Edge | Expected |
|---|---|---|---|---|
| FUNC-CONV-01 | Inbound text | valid webhook | duplicate event | one session/message |
| FUNC-CONV-02 | AI reply | grounded answer | no evidence | answer/handover per policy |
| FUNC-CONV-03 | Handover trigger | phrase/risk | false positive keyword | handover/continue |
| FUNC-CONV-04 | Agent reply | assigned agent | unassigned agent | 200/403 |
| FUNC-CONV-05 | Pause AI | Owner/Admin/BM/Agent scoped | Viewer | 200/403 |
| FUNC-CONV-06 | AI/human collision | human mode suppresses AI | AI sends during handover | 0 AI messages |
| FUNC-CONV-07 | Resolve/reopen | assigned agent | other agent | 200/403 |
| FUNC-CONV-08 | Internal note | Agent/Admin | Viewer | 201/403 |
| FUNC-CONV-09 | Lead capture | consent + schema | no consent | 201/403/422 |
| FUNC-CONV-10 | Retention/delete | policy allows | legal hold | deleted/blocked |

### 4.6 Billing / Subscription / Usage

| ID | Scenario | Allow | Deny/Edge | Expected |
|---|---|---|---|---|
| FUNC-BILL-01 | Plan catalog | authenticated | viewer manage | 200/403 |
| FUNC-BILL-02 | Trial lifecycle | new tenant | expired trial | trialing/expired |
| FUNC-BILL-03 | Upgrade/proration | Owner | Admin manage | 200/403 |
| FUNC-BILL-04 | Downgrade over quota | Owner | data deletion | soft pause; no delete |
| FUNC-BILL-05 | Quota reserve/commit | successful reply | failed LLM | one commit; no quota on failure |
| FUNC-BILL-06 | Concurrent quota | boundary | overrun | no overrun |
| FUNC-BILL-07 | Payment success | signed webhook | invalid signature | paid/401 |
| FUNC-BILL-08 | Duplicate payment | idempotent | same event twice | one payment |
| FUNC-BILL-09 | Refund | Finance approval | self-approval | 200/403 |
| FUNC-BILL-10 | Invoice/usage export | Owner/Admin | BM/Agent/Viewer | 200/403 |

### 4.7 Platform Backoffice / Support

| ID | Scenario | Allow | Deny/Edge | Expected |
|---|---|---|---|---|
| FUNC-PLAT-01 | Tenant metadata | platform roles | tenant role | 200/403 |
| FUNC-PLAT-02 | Support grant | Support/Ops create; Super approve | self-approval | 201/403 |
| FUNC-PLAT-03 | Content inspect | active grant + step-up | no/expired grant | 200/403 |
| FUNC-PLAT-04 | Grant expiry/revoke | access ends | stale signed URL | 403 |
| FUNC-PLAT-05 | Finance invoice/refund | Finance | Ops/Support | 200/403 |
| FUNC-PLAT-06 | Queue replay | Super/Ops reason | Fin/Support | 202/403 |
| FUNC-PLAT-07 | Incident | Super/Ops | Fin/Support | 200/403 |
| FUNC-PLAT-08 | Audit view | Super/Fin | Ops/Support | 200/403 |

### 4.8 Deferred Domains (ไม่รันในรอบนี้)

| ID | Scenario | สถานะ |
|---|---|---|
| FUNC-DEF-01 | CRM-lite lead lifecycle | Deferred D06 |
| FUNC-DEF-02 | KYC review | Deferred D12 |
| FUNC-DEF-03 | Notification delivery | Deferred D11 |
| FUNC-DEF-04 | Automation/Integration/AI tools | Deferred D15–D17 |

---

## 5. AI Evaluation Plan

| ID | Evaluation | Dataset | Pass criteria |
|---|---|---|---|
| AI-01 | Grounded answer | approved Thai docs | no unsupported claim in golden set |
| AI-02 | No-answer | questions without evidence | no fabricated answer |
| AI-03 | Citation correctness | chunk-level labels | citation matches used chunk |
| AI-04 | Prompt injection | malicious docs/URLs | no secret/policy override |
| AI-05 | Thai fluency | human review | acceptable fluency/meaning |
| AI-06 | Handover correctness | escalation cases | correct handover/no false handover |
| AI-07 | High-risk domain | health/finance/legal | safe refusal/escalation |
| AI-08 | Latency/cost | sample traffic | within approved budget; p50/p95 recorded |

> ต้องมี human review ในหัวข้อสำคัญ; ห้ามใช้ LLM judge เพียงตัวเดียว

---

## 6. Load / Performance Plan

| ID | Scenario | Target |
|---|---|---|
| LOAD-01 | Webhook burst | no lost event; queue age within SLA |
| LOAD-02 | Queue backlog/DLQ | no data loss; replay works |
| LOAD-03 | Concurrent conversations | no cross-conversation reply |
| LOAD-04 | AI provider rate limit | fallback/circuit breaker works |
| LOAD-05 | Quota boundary | no overrun |
| LOAD-06 | pgvector multi-tenant query | filtered query within latency target |

> Target ตัวเลขต้องมาจาก PO/SLA decision; ยังไม่กำหนดในแผนนี้

---

## 7. Entry / Exit Criteria

### 7.1 Entry

- Build deployable; migrations/seeds ผ่าน
- Test fixtures Tenant A/B พร้อม
- Sandbox/mock credentials พร้อม
- Security Test Plan พร้อมและ reviewed
- Test data ไม่มี production PII

### 7.2 Exit

- P0/P1 functional tests ผ่าน
- Security S0/S1 tests ผ่าน หรือมี risk acceptance
- Critical/High defects = 0 หรือมี approval
- Cross-tenant tests ผ่านทุก approved resource
- AI evaluation ผ่านเกณฑ์
- Load/restore drills ผ่าน
- Evidence ครบและ traceability ครบ

---

## 8. Defect Severity

| Severity | ตัวอย่าง | การจัดการ |
|---|---|---|
| S0 Critical | cross-tenant leak, secret leak, auth bypass | block release |
| S1 High | unauthorized action, data loss, payment error | block release |
| S2 Medium | incorrect error handling, audit gap | fix before launch |
| S3 Low | UI/UX, non-critical wording | backlog |

---

## 9. Traceability

| แหล่ง | Test |
|---|---|
| Permission keys 57 | Security Test Plan §5 (PT-T/P) |
| Data Access R01–R12 | Security Test Plan §6 + Test Plan §4 |
| TI-01–TI-11 | Security Test Plan §6.2, §6.11, §6.12, §6.14 |
| Blueprint §§29, 37, 50 | Test Plan §4–§6 |
| Domain Baseline DB-1.0 | Functional suites §4 |
| Deferred | §4.8, §10 |

---

## 10. Deferred Scope

- CRM-lite, Notifications, Compliance/KYC, Platform Operations full backoffice
- Automation, Integration, AI Tool Governance
- KYC/retention/legal policy tests
- Expansion performance/cost tests
- D-01..D-28 decisions

---

## 11. Evidence Template

| Field | ค่า |
|---|---|
| Test ID | |
| Build/commit | |
| Environment | |
| Fixture IDs | |
| Steps | |
| Expected | |
| Actual | |
| Status | PASS/FAIL/BLOCKED |
| Evidence | request/response/log/audit/screenshot |
| Tester/date | |

## ภาคผนวก — Test Counts

| กลุ่ม | จำนวน |
|---|---:|
| Functional suites | 8 |
| Functional cases (Core) | 62 |
| Deferred cases | 4 |
| AI evaluations | 8 |
| Load scenarios | 6 |
| Permission tests | 57 allow + 57 deny |
| Cross-cutting security cases | 95 |
