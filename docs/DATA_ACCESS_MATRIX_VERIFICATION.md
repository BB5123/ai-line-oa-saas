# Data Access Matrix Verification — AI LINE OA SaaS

> **สถานะเอกสาร:** รายงานตรวจสอบ Data Access Matrix — ไม่ใช่ Data Access Baseline และไม่ใช่การอนุมัติสิทธิ์  
> **แหล่งหลัก:** [Permission Baseline v1.0](PERMISSION_BASELINE.md), [Domain Baseline v1.0](DOMAIN_BASELINE.md), [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)  
> **Baseline ที่อนุมัติแล้ว:** [Data Access Baseline v1.0](DATA_ACCESS_BASELINE.md) — รายงานนี้เป็นผลตรวจก่อนการอนุมัติ  
> **วันที่ตรวจ:** 21 พฤศจิกายน 2026  
> **ข้อจำกัด:** ตรวจจากเอกสารเท่านั้น ไม่ได้ตรวจโค้ดหรือรัน cross-tenant tests

---

## 1. ผลการตรวจโดยสรุป

Data Access Matrix ใน Blueprint มี **หลักการ tenant isolation ที่แข็งแรง** และ Permission Baseline v1.0 ให้ **57 keys** สำหรับ Core แล้ว แต่ยังไม่มี **resource-level access matrix ที่ครบทุก entity/action** และยังไม่มี **tenant isolation test matrix** ที่พิสูจน์ cross-tenant denial ได้ทุกเส้นทาง

| ตัวชี้วัด | ผลที่ตรวจพบ |
|---|---:|
| Approved Core entity identities | **58** |
| Core resource groups | **11** |
| Platform support/audit groups | **2** |
| Deferred domain groups | **4** |
| Permission keys ที่มีใน baseline | **57** |
| Resource groups ที่มี tenant keys ครบ | **9/11** |
| Resource groups ที่ไม่มี tenant-facing keys | **2/11** (Event/Outbox, AI Platform) |
| Tenant isolation control layers | **11** |
| Cross-tenant tests ที่ระบุชัดใน §29.2 | **3** (Bot, RAG, queue context) |
| Resource groups ที่ถึงระดับ D1 | **0** |
| Resource groups ที่เป็น D2 | **9** |
| Resource groups ที่เป็น D3 | **2** |
| Resource groups ที่เป็น D2/D3 (Platform Support) | **1** |
| Resource groups ที่เป็น D4 | **5** (Audit + 4 deferred domains) |

**ข้อสรุป:** ใช้ Permission Baseline เป็นฐานของ Data Access Matrix ได้ในระดับ **D2 (Partial)** แต่ยังยืนยันเป็น **Data Access Baseline** ไม่ได้ เพราะยังขาด per-resource parent-chain contract, cross-tenant test matrix, field-level export scope และ platform support grant lifecycle

---

## 2. ระดับการยืนยัน

| ระดับ | ความหมาย |
|---|---|
| **D1 — Verified** | มี owner, tenant scope, action keys, isolation contract และ cross-tenant test ครบ |
| **D2 — Partial** | มี owner และ keys แต่ขาด test/field scope/isolation contract บางส่วน |
| **D3 — Not verified** | ไม่มี tenant-facing action keys หรือไม่มี isolation contract |
| **D4 — Deferred** | domain/entity ยังไม่ถูกอนุมัติใน baseline |

---

## 3. Resource Inventory

### 3.1 Core Resource Groups (11)

| ID | Resource group | ตัวแทน entities | Owner domain | Tenant boundary |
|---|---|---|---|---|
| R01 | Tenant/Workspace Profile | `tenants`, `tenant_business_profiles` | D02 | Tenant root |
| R02 | Membership/Invitation | `users`, `user_sessions`, `tenant_memberships`, `tenant_invitations`, `roles`, `permissions`, `role_permissions` | D01 | Tenant |
| R03 | LINE Channel | `line_channels`, `line_channel_health_checks` | D03 | Tenant |
| R04 | Bot | `bots`, `bot_channel_bindings`, `bot_config_versions`, `bot_publish_events` | D04 | Tenant + Bot |
| R05 | Knowledge/RAG | `knowledge_bases`, `knowledge_sources`, `knowledge_documents`, `knowledge_document_versions`, `knowledge_ingestion_jobs`, `knowledge_chunks`, `embedding_profiles`, `knowledge_chunk_embeddings`, `retrieval_evaluations` | D07 | Tenant + KB/Bot |
| R06 | Conversation/Handover | `conversation_sessions`, `conversation_messages`, `conversation_message_attachments`, `conversation_assignments`, `conversation_handover_events`, `conversation_internal_notes`, `outbound_message_attempts` | D05 | Tenant + Bot + Conversation |
| R07 | Subscription/Plan | `plans`, `plan_versions`, `plan_entitlements`, `subscriptions`, `subscription_events`, `subscription_snapshots` | D09 | Tenant + platform plan catalog |
| R08 | Invoice/Payment/Refund | `invoices`, `invoice_lines`, `payments`, `payment_attempts`, `payment_webhook_events`, `refunds` | D09 | Tenant |
| R09 | Usage Metering | `usage_periods`, `usage_ledger`, `usage_aggregates` | D10 | Tenant |
| R10 | Event/Outbox | `webhook_events`, `outbox_messages` | D14 | Tenant event scope |
| R11 | AI Platform | `ai_providers`, `ai_models`, `ai_model_prices`, `ai_provider_credentials`, `ai_routing_policies`, `ai_routing_policy_steps`, `ai_call_logs`, `ai_prompt_templates`, `ai_prompt_versions`, `ai_safety_events` | D08 | Platform catalog + tenant usage |

### 3.2 Platform/Deferred Groups

| ID | Group | สถานะ |
|---|---|---|
| R12 | Platform Support/Access (`support_access_grants`, `system_incidents`, `feature_flags`) | D13 deferred |
| R13 | Audit (`audit_logs`) | D12 deferred |
| R14 | CRM-lite (`line_contacts`, `leads`, `lead_*`) | D06 deferred |
| R15 | Notifications (`notifications`, `notification_deliveries`) | D11 deferred |
| R16 | Compliance/KYC (`kyc_*`, `legal_*`, `privacy_requests`) | D12 deferred |
| R17 | Expansion (`automation_*`, `integration_*`, `ai_tool_*`) | D15–D17 deferred |

---

## 4. Core Data Access Matrix

Matrix นี้ใช้ key จาก [Permission Baseline v1.0](PERMISSION_BASELINE.md) เท่านั้น; ไม่มีการเพิ่มหรืออนุมัติสิทธิ์ใหม่

Legend: `T-xx` = tenant permission key; `P-xx` = platform permission key; `J` = JIT/step-up; `—` = ไม่มี key หรือไม่กำหนด; `N/A` = ไม่ใช้ action นั้น

| Resource | Read | Create | Update | Delete | Publish/Execute | Export | Approve | Inspect Sensitive | Tenant scope | Status |
|---|---|---|---|---|---|---|---|---|---|---|
| R01 Tenant profile | T-05 | N/A | T-06 | N/A | N/A | N/A | N/A | N/A | tenant root | D2 |
| R02 Membership | T-01 | T-02 | T-03 | T-04 | N/A | N/A | N/A | N/A | tenant | D2 |
| R03 LINE Channel | T-07 | T-08 | T-10/T-12 | T-09 | T-11 | N/A | N/A | — | tenant | D2 |
| R04 Bot | T-13 | T-14 | T-15 | T-16 | T-17/T-18/T-19 | N/A | N/A | — | tenant+bot | D2 |
| R05 Knowledge/RAG | T-20 | T-21 | T-22 | T-23 | T-22 | T-24 | N/A | — | tenant+KB/bot | D2 |
| R06 Conversation/Handover | T-25 | T-26 | T-27/T-28/T-29/T-30/T-31/T-32 | N/A | T-26 | N/A | N/A | T-33 (J) | tenant+bot+conversation | D2 |
| R07 Subscription/Plan | T-34 | N/A | T-35 | T-35 | N/A | N/A | N/A | N/A | tenant | D2 |
| R08 Invoice/Payment/Refund | T-36/T-37 | N/A | N/A | N/A | N/A | T-36 | P-12 | — | tenant | D2 |
| R09 Usage | T-38 | N/A | N/A | N/A | N/A | T-39 | N/A | N/A | tenant | D2 |
| R10 Event/Outbox | P-07 | N/A | N/A | N/A | P-08 | N/A | N/A | — | platform/internal | D3 |
| R11 AI Platform | P-05/P-06 | — | — | — | — | N/A | N/A | — | platform | D3 |
| R12 Platform Support | P-01/P-03/P-04 | P-14 | P-14 | P-16 | P-17 (J) | N/A | P-15 | P-17 (J) | platform+grant | D2/D3 |
| R13 Audit | P-18 | N/A | N/A | N/A | N/A | N/A | N/A | P-18 | platform | D4 |

### 4.1 ข้อสังเกตจาก Matrix

- **R01–R09** มี tenant keys ครบตาม Permission Baseline แต่ยังไม่มี cross-tenant test ครบ จึงเป็น D2
- **R10 Event/Outbox** ไม่มี tenant-facing key; เป็น internal/platform path จึงเป็น D3
- **R11 AI Platform** มีเพียง platform catalog/health keys; tenant ไม่มีสิทธิ์อ่าน model catalog หรือ routing ที่ใช้กับ Bot ตัวเอง — ต้องตัดสินว่าจะมี tenant-facing view หรือไม่
- **R12 Platform Support** มี P-14..P-17 แต่ entity `support_access_grants` อยู่ใน D13 ที่ยังไม่ approve; lifecycle/revocation ยังไม่ครบ
- **R13 Audit** อยู่ใน D12 ที่ยังไม่ approve; P-18 เป็น platform key แต่ audit entity/retention ยังไม่ baseline

---

## 5. Tenant Isolation Verification

| # | Control layer | ข้อกำหนดใน Blueprint | Contract ที่มี | สถานะ |
|---:|---|---|---|---|
| TI-01 | Request/Auth context | Tenant context มาจาก server หลัง auth/membership ไม่เชื่อ body | หลักการชัด; ไม่มี resolver pseudocode | **D2** |
| TI-02 | Nested resource | Resource ที่ผูก Bot ต้องตรวจ tenant + bot | มีหลักการ; parent chain ต่อ resource ยังไม่ครบ | **D2** |
| TI-03 | Queue/Worker | Job ต้องมี tenant_id และตรวจ relationship ซ้ำ | มีข้อกำหนด; ยังไม่มี test matrix | **D2** |
| TI-04 | Cache | Cache key ต้องมี tenant/resource scope | มีหลักการ; ไม่มี key convention | **D3** |
| TI-05 | Vector Search | Filter tenant/bot ใน query เดียวกับ similarity | มีข้อกำหนด; KB↔Bot ownership ยังไม่ครบ | **D2** |
| TI-06 | Object Storage | Namespace + signed URL ผ่าน backend authorization | มีหลักการ; ไม่มี bucket policy/signed URL test | **D3** |
| TI-07 | Export/Download | Export ต้องผ่าน permission เช่นหน้าจอ | มีหลักการ; ไม่มี field/row scope หรือ download revocation | **D3** |
| TI-08 | AI Context/Prompt | ห้ามส่ง tenant อื่นเข้า context; retrieved content เป็น untrusted | มีหลักการ; ไม่มี prompt-context builder contract | **D2** |
| TI-09 | Logs/Telemetry | Tenant reference แบบ pseudonymous; ไม่มี PII เกินจำเป็น | มีหลักการ; ไม่มี redaction/test matrix | **D3** |
| TI-10 | Platform Support | JIT grant + purpose/ticket/scope/expiry/approval/audit; secret ไม่ plaintext | มีหลักการ; lifecycle/approver/revoke ยังไม่ครบ | **D2/D3** |
| TI-11 | PostgreSQL RLS | RLS เป็น defense-in-depth ไม่แทน Policy | เป็น `[RECOMMENDED]` ไม่ใช่ baseline; ไม่มี compensating control | **D3** |

### 5.1 Tenant Isolation Summary

- **Strong principles:** TI-01, TI-02, TI-03, TI-05, TI-08
- **Weak/missing contracts:** TI-04 cache, TI-06 object storage, TI-07 export, TI-09 logs, TI-11 RLS
- **No layer is D1** because no complete cross-tenant test evidence

---

## 6. Platform Support Access Path

| Path | Actor | Key | Grant required | Content | Status |
|---|---|---|---|---|---|
| ดู tenant metadata | Platform Support/Ops/Finance/Super | P-01 | ไม่ต้อง JIT | metadata | D2 |
| ดู LINE/Bot health | Platform Support/Ops/Super | P-03/P-04 | ไม่ต้อง JIT | operational metadata | D2 |
| สร้าง support grant | Platform Support/Ops/Super | P-14 | purpose/ticket/scope/expiry | grant record | D2 |
| อนุมัติ support grant | Platform Super Admin | P-15 | requester ≠ approver | grant record | D2 |
| เพิกถอน grant | Platform Support/Ops/Super | P-16 | เหตุผล/audit | grant record | D2 |
| ดู customer content | Platform Support/Ops/Super | P-17 | active grant + step-up | customer content | D3 |
| ดู secret plaintext | — | — | ห้าม | secret | **Denied** |
| ดู audit log | Platform Super/Finance | P-18 | ไม่ต้อง JIT | audit metadata | D4 (D12 deferred) |

**ข้อสังเกต:** P-17 เป็น key ที่อนุมัติใน Permission Baseline แต่ entity/lifecycle ของ grant ยังไม่ approve ใน Domain Baseline (D13) จึงต้องปิด D13 ก่อนใช้จริง

---

## 7. Cross-Tenant Test Coverage

| Test area | Blueprint test | Coverage | Gap |
|---|---|---|---|
| Bot read/update/delete | §29.2 item 1 | มี | create/list/other actions ยังไม่ครบ |
| RAG chunk leakage | §29.2 item 2 | มี | KB file/object/vector ยังไม่ครบ |
| Queue context | §29.2 item 3 | มี | cache/object/export ยังไม่ครบ |
| Channel/credential | — | ไม่มี | ต้องเพิ่ม |
| Conversation/message | — | ไม่มี | ต้องเพิ่ม |
| Knowledge document/object | — | บางส่วน | ต้องเพิ่ม signed URL/object path |
| Billing/usage | — | ไม่มี | payment duplicate test ไม่ใช่ cross-tenant |
| KYC/audit | — | ไม่มี | ต้องเพิ่ม |
| Export/download | — | ไม่มี | ต้องเพิ่ม field/row/expiry/revoke |
| Platform support | §50.2 (LATER) | LATER | ต้องย้ายมา Core test plan |
| Cache/vector/object storage | — | ไม่มี | ต้องเพิ่ม |
| AI context/prompt | — | ไม่มี | ต้องเพิ่ม prompt injection/tenant leak |

**สรุป:** §29.2 มี 12 mandatory tests แต่มีเพียง 3 รายการที่เน้น cross-tenant resource โดยตรง; ยังไม่มี matrix ครบทุก resource/action

---

## 8. Findings

### DA-01 — Resource-action matrix ยังไม่ครบ 58 entities
- **Severity:** Critical
- **Source:** Permission Baseline, Domain Baseline, §§8.1, 22
- **Problem:** Matrix ครอบคลุม 11 resource groups แต่หลาย entity/action ยังไม่มี access rule; บาง action ใช้ key เดียวรวมหลาย action
- **Impact:** IDOR/over-permission ใน action ที่ไม่ถูก map
- **Recommendation:** ทำ matrix ระดับ entity/action ให้ครบ 58 identities; แยก publish/execute/approve/inspect
- **Affected:** Data Access, Permission Baseline, Test Plan
- **Tests:** ทุก entity/action มี positive/negative
- **Approval:** PO approval สำหรับ grant/field scope

### DA-02 — Tenant isolation ขาด per-resource parent-chain contract
- **Severity:** Critical
- **Source:** §§8.1–8.4, 22
- **Problem:** หลักการ tenant+bot ชัด แต่ไม่มีตาราง parent chain/constraint ต่อ resource; RLS optional
- **Impact:** nested IDOR, orphan/mismatched parent
- **Recommendation:** กำหนด parent chain + composite FK/policy ต่อ entity
- **Affected:** Data Access, Domain Baseline, Security Gap
- **Tests:** mismatched tenant/bot/KB/session IDs; missing context

### DA-03 — Cross-tenant tests ไม่ครบ
- **Severity:** High
- **Source:** §29.2, §50.2
- **Problem:** มี 3 cross-tenant tests หลัก; ไม่มี channel/conversation/KYC/export/platform tests
- **Impact:** leak ผ่าน path ที่ไม่ทดสอบ
- **Recommendation:** สร้าง cross-tenant regression matrix
- **Affected:** Data Access, Test Plan
- **Tests:** every resource/action; queue/cache/vector/object/export

### DA-04 — Cache/Object/Vector/Export isolation ไม่มี convention
- **Severity:** High
- **Source:** §§8.1, 17.3, 25.5
- **Problem:** cache key/object namespace/signed URL/vector filter เป็นหลักการ แต่ไม่มีรูปแบบ/test
- **Impact:** cross-tenant leakage ผ่าน cache/object/vector
- **Recommendation:** กำหนด key/namespace convention และ test
- **Affected:** Data Access, Security Gap
- **Tests:** cache key collision; signed URL other tenant; vector query mismatch

### DA-05 — Export field/row scope และ revocation ไม่ครบ
- **Severity:** High
- **Source:** §§8.1, 14.3, 25.5
- **Problem:** export permission มี แต่ไม่มี field/row scope, expiry/revoke test
- **Impact:** bulk PII/CSV injection/link reuse
- **Recommendation:** field-level export policy + signed URL expiry/revoke
- **Affected:** Data Access, Permission Baseline, Test Plan
- **Tests:** unauthorized field; expired link; post-revoke access

### DA-06 — Platform support grant lifecycle ยังไม่ครบ
- **Severity:** High
- **Source:** §§25.2, 37.13, 43.14, 49.3
- **Problem:** P-14..P-17 อนุมัติ key แต่ entity/lifecycle D13 ยังไม่ approve
- **Impact:** support content access กว้าง/ค้าง
- **Recommendation:** ปิด D13 grant lifecycle ก่อนใช้ P-17
- **Affected:** Data Access, Domain Baseline, Security Gap
- **Tests:** expired/revoked/wrong-scope grant; self-approval

### DA-07 — AI context/prompt tenant boundary ไม่มี contract
- **Severity:** High
- **Source:** §§11.2, 20.2, 37
- **Problem:** ห้ามส่ง tenant อื่นเข้า context แต่ไม่มี prompt builder contract/test
- **Impact:** cross-tenant leak ผ่าน RAG/prompt
- **Recommendation:** กำหนด context assembly contract + test
- **Affected:** Data Access, Security Gap, Test Plan
- **Tests:** cross-tenant chunk injection; prompt contains other tenant

### DA-08 — RLS เป็น optional ไม่มี compensating control
- **Severity:** Medium
- **Source:** §8.3
- **Problem:** RLS เป็น Recommended; ถ้าไม่ใช้ต้องมี policy/constraint ชดเชย
- **Impact:** defense-in-depth หาย
- **Recommendation:** ตัดสิน RLS หรือระบุ compensating control
- **Affected:** Data Access, Security Gap
- **Tests:** no context deny; pool/worker

### DA-09 — Logs/Telemetry tenant redaction ไม่ชัด
- **Severity:** Medium
- **Source:** §§25.6, 28.1
- **Problem:** tenant reference pseudonymous แต่ไม่มี redaction/test
- **Impact:** PII/tenant leak ใน log
- **Recommendation:** log schema/redaction test
- **Affected:** Data Access, Security Gap
- **Tests:** secret/PII scan

### DA-10 — Deferred domains ไม่มี access matrix
- **Severity:** High
- **Source:** D06/D11/D12/D13/D15–D17
- **Problem:** CRM/KYC/Notifications/Expansion ยังไม่มี matrix
- **Impact:** เปิดใช้โดยไม่มี authorization contract
- **Recommendation:** สร้าง matrix ก่อน approve domain
- **Affected:** Data Access, Domain Baseline
- **Tests:** ตาม domain

### DA-11 — Event/Outbox และ AI Platform ไม่มี tenant-facing rules
- **Severity:** Medium
- **Source:** D14, D08
- **Problem:** R10/R11 ไม่มี tenant keys; tenant อาจต้องดู model/routing/event status
- **Impact:** either over-restrict หรือ unintentional platform access
- **Recommendation:** ตัดสิน tenant-facing read model
- **Affected:** Data Access, Permission Baseline
- **Tests:** tenant view vs platform view

### DA-12 — Matrix-to-key alignment ไม่ครบ
- **Severity:** High
- **Source:** Permission Baseline §6–§7
- **Problem:** บาง action ใช้ key เดียวรวมหลาย action (เช่น T-35 cancel/upgrade; T-31 resolve); ไม่มี key สำหรับ delete/approve บาง resource
- **Impact:** enforcement/test ไม่ตรง
- **Recommendation:** แยก key ตาม action หรือระบุ semantics
- **Affected:** Data Access, Permission Baseline
- **Tests:** action-level matrix

---

## 9. สิ่งที่ยืนยันได้ / ไม่ได้

### 9.1 ยืนยันได้ในระดับตัวบท

- Tenant context มาจาก server (§8.1)
- UUID ไม่ใช่ authorization (§8.4)
- Resource ที่ผูก Bot ต้องตรวจ tenant+bot (§8.1)
- Queue job ต้องมี tenant และตรวจซ้ำ (§8.1)
- RAG ต้อง filter tenant/bot (§17.3)
- Export ต้องผ่าน permission (§8.1)
- Support JIT ต้อง purpose/scope/expiry/audit (§37.13)
- Permission Baseline มี 57 keys สำหรับ Core

### 9.2 ยืนยันได้บางส่วน

- R01–R09 มี tenant keys ครบแต่ยังไม่มี cross-tenant tests ครบ → D2
- R12 platform support มี keys แต่ lifecycle D13 ยังไม่ approve → D2/D3
- Tenant isolation principles หลายข้อมี แต่ contract/test ไม่ครบ

### 9.3 ยังยืนยันไม่ได้

- ไม่มี resource ใดถึง D1
- R10/R11 ไม่มี tenant-facing matrix → D3
- R13–R17 เป็น D4
- ไม่มี complete cross-tenant test matrix
- RLS ยังไม่ baseline
- Export field/row scope ยังไม่ครบ
- Support grant lifecycle ยังไม่ครบ

---

## 10. ข้อเสนอแนะ

### P0 — ก่อนทำ Data Access Baseline

1. ทำ **entity/action matrix ครบ 58 identities** — R/C/U/D/Publish/Execute/Export/Approve/Inspect
2. กำหนด **parent chain + tenant/bot/KB/session constraint** ต่อ entity
3. สร้าง **cross-tenant test matrix** ครอบคลุม API, queue, cache, vector, object, export, AI context, logs
4. กำหนด **field-level export + signed URL expiry/revoke**
5. ปิด **D13 support grant lifecycle** ก่อนใช้ P-17
6. ตัดสิน **RLS หรือ compensating control**

### P1 — ก่อน Stage 1–2

7. Cache key/object namespace/vector filter convention
8. Log/telemetry redaction schema
9. Tenant-facing read model สำหรับ R10/R11
10. Action-level key semantics (delete/approve/inspect)

### P2 — ก่อน Paid Launch

11. Deferred domain matrices (CRM/KYC/Notifications/Expansion)
12. Platform support audit/retention evidence
13. Load/restore/security test evidence

---

## 11. บทสรุป

Data Access Matrix ปัจจุบันยืนยันได้ว่า **Permission Baseline ให้ key ครบสำหรับ 9 Core resource groups** และ **tenant isolation มีหลักการที่ดี** แต่ยังไม่มี **resource-level matrix ครบทุก entity/action** และ **cross-tenant test matrix** ที่พิสูจน์การปฏิเสธได้ทุกเส้นทาง

**สถานะ:** Core resource groups R01–R09 เป็น **D2**; R10–R11 เป็น **D3**; R12 เป็น **D2/D3**; R13–R17 เป็น **D4**; ไม่มี D1

**ข้อสรุปเชิงปฏิบัติ:** ใช้รายงานนี้เป็น checklist ในการทำ Data Access Baseline ฉบับจริง โดยยังไม่ถือว่าอนุมัติ resource access หรือ tenant isolation ใด ๆ

---

## ภาคผนวก A — Tenant Isolation Controls

| Control | Source | ต้องมี |
|---|---|---|
| Tenant context | §8.1 | server-resolved membership |
| Nested resource | §8.1 | tenant + bot/KB/session check |
| Queue | §8.1 | tenant id + recheck |
| Cache | §8.1 | tenant/resource key |
| Vector | §17.3 | tenant/bot filter |
| Object storage | §25.5 | namespace + signed URL |
| Export | §8.1, §14.3 | permission + field/row |
| AI context | §11.2, §20.2 | no cross-tenant |
| Logs | §28.1 | pseudonymous/redaction |
| Support | §37.13, §49.3 | JIT grant/audit |
| RLS | §8.3 | defense-in-depth (optional) |

## ภาคผนวก B — Traceability

- [Permission Baseline v1.0](PERMISSION_BASELINE.md)
- [Permission Catalog Verification](PERMISSION_CATALOG_VERIFICATION.md)
- [Domain Baseline v1.0](DOMAIN_BASELINE.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)
