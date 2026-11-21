# Domain Baseline v1.0 — AI LINE OA SaaS

> **สถานะเอกสาร:** **APPROVED — Core Domain Baseline**  
> **Baseline ID:** `DB-1.0`  
> **วันที่อนุมัติ:** 21 พฤศจิกายน 2026 (Asia/Bangkok)  
> **อนุมัติโดย:** Product Owner (คำสั่งใน session นี้)  
> **หลักฐานการอนุมัติ:** คำสั่ง "อนุมัติ Domain Baseline (บันทึกสิ่งที่ Approved, Deferred และ Rejected)"  
> **พื้นฐานการตรวจ:** [Domain Architecture Verification](DOMAIN_ARCHITECTURE_VERIFICATION.md) และ [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)  
> **ขอบเขตที่อนุมัติ:** Core Domain Baseline เท่านั้น — Expansion §§42–53 ไม่ได้อนุมัติในเอกสารนี้

---

## 1. Approval Record

| รายการ | รายละเอียด |
|---|---|
| Baseline | Domain Baseline v1.0 (`DB-1.0`) |
| ประเภท | Core Domain Baseline |
| ผู้อนุมัติ | Product Owner |
| วันที่ | 2026-11-21 |
| พื้นฐาน | Domain Architecture Verification + Master Blueprint v1.1 |
| สิ่งที่อนุมัติ | Domain boundaries, entity identities/ownership, Core relationships และ explicit invariants ตามรายการใน §3 |
| สิ่งที่ไม่อนุมัติ | Expansion Domains D15–D17, D-01..D-28, pricing/quota/KYC/retention/legal policy และรายการที่ระบุ Deferred/Rejected |
| ข้อยกเว้น | Baseline normalization A-01..A-07 ใน §3.2 อนุมัติเป็นส่วนหนึ่งของ `DB-1.0`; ไม่ได้แปลว่า D-01..D-28 อนุมัติ |
| ผลก่อนหน้า | ไม่มี Domain Baseline อย่างเป็นทางการ |
| การเปลี่ยนแปลง | ต้องผ่าน change control และ approval ใหม่ |

### 1.1 หลักการของ Baseline นี้

1. **Approve เท่าที่ตรวจสอบได้** — อนุมัติ domain boundary และ entity identity ที่มีหลักฐานใน Blueprint ไม่ถือว่าทุก entity มี schema สมบูรณ์
2. **Defer สิ่งที่ยังไม่ปลอดภัย** — domain/entity/relationship ที่ยังมี cardinality, policy หรือ legal gaps ถูกเลื่อนออกจาก baseline
3. **Reject สิ่งที่ขัดกัน** — representation ที่ซ้ำ/แข่งขันกันถูกปฏิเสธเป็น baseline artifact พร้อมระบุ replacement
4. **ไม่ approve decision แทน PO** — D-01..D-28 ยังอยู่นอก baseline; D-16..D-24 และ D-26..D-28 เป็น Proposed/LATER; D-25 ยังใช้ `Open`
5. **Expansion ไม่ถูก approve** — Automation, Integration และ AI Tool Governance ยังเป็น Proposed/LATER

---

## 2. Status Summary

| ประเภท | Approved | Deferred | Rejected |
|---|---:|---:|---:|
| Domains | 10 | 7 | 0 |
| Entity identities (catalogue) | 58 | 53 | 3 representations |
| Missing/implied entities | 0 | 7 | 0 |
| Core relationships | 21 | 2 (R07 multiplicity, R23 leads) | 0 |
| Missing relationships | 0 | 20 | 0 |
| Expansion relationships | 0 | 16 | 0 |
| Business Invariants | 32 | 8 | 0 |
| Governance claims | 0 | 0 | 4 |

> ตัวเลข Approved/Deferred/Rejected ข้างต้นเป็นสรุปจากรายละเอียดใน §3–§5; ไม่ได้แปลว่า entity ที่ Approved มี schema ครบทุก field

---

## 3. Approved — Core Domain Baseline

### 3.1 Approved Domains (10)

การอนุมัติ domain ในที่นี้คือ approval ของ **boundary/ownership ภายใต้เงื่อนไข** ไม่ใช่ approval ของ schema ทั้งหมด; เงื่อนไขในคอลัมน์ขวาเป็น binding

| ID | Domain | เหตุผลที่อนุมัติ | เงื่อนไขผูกพัน (Binding Conditions) |
|---|---|---|---|
| D01 | Identity & Access | boundary และ entity หลักชัด; tenant membership เป็นแกน | v1.0 ใช้ **role เดียวต่อ membership** ผ่าน `role_id`; platform role แยกจาก tenant role; role change/revoke ต้อง audit |
| D02 | Tenant & Organization | tenant เป็น ownership root ที่ชัด | ต้องมี tenant status effect matrix ก่อน Stage 3 (suspended/closed มีผลต่อ domain ใด) |
| D03 | LINE Integration | ขั้นตอนเชื่อมต่อ/token/webhook มีรายละเอียดดี | Channel↔Bot multiplicity ต้องตัดสินก่อน Stage 1; failure/rollback transitions ต้องครบ; secret ใช้ reference ไม่เก็บ plaintext |
| D04 | Bot Management | bot เป็น aggregate ที่ชัด; publish version เป็น immutable | ต้องมี Bot↔Knowledge Base binding ก่อน Stage 2; `bot_persona_versions` ไม่อยู่ใน v1.0 runtime |
| D05 | Conversation & Human Handover | orchestration/handover/concurrency มีหลักการชัด | ต้องมี state machine + assignment/team model ก่อน Stage 3; AI ต้องหยุดเมื่อ human mode |
| D07 | Knowledge Base & RAG | versioning/embedding profile/citation/SSRF แข็งแรง | chunk ownership ใช้ `knowledge_base_id`; Bot↔KB binding ต้องชัด; evaluation criteria ต้องมีก่อน Stage 2 exit |
| D08 | AI Platform | gateway/routing/safety/cost แยกหน้าที่ดี | D-04 AI key ownership ยังไม่ approve; `ai_provider_credentials` entity อนุมัติแต่ ownership mode defer |
| D09 | Subscription & Billing | plan/version/entitlement/subscription แยกโดเมนถูกต้อง | v1.0 ใช้ **หนึ่ง active subscription ต่อ tenant**; D-05/06/07 ยังไม่ approve; invoice/payment reconciliation ต้องมี |
| D10 | Usage Metering | ledger/reservation/commit เป็น first-class | D-06 billable unit ยังไม่ approve; event taxonomy และ reconciliation ต้องจัดทำ |
| D14 | Event Platform (Core foundation) | webhook event และ outbox เป็น reliability foundation | อนุมัติเฉพาะ `webhook_events` + `outbox_messages`; `domain_event_registry`/`domain_event_deliveries` defer ไป Expansion |

### 3.2 Approved Normalization Decisions

Decisions เหล่านี้ใช้เพื่อขจัดความขัดแย้งของ entity representation และถือเป็นส่วนหนึ่งของ baseline:

| ID | Decision | เหตุผล |
|---|---|---|
| A-01 | v1.0 ใช้ role เดียวต่อ `tenant_membership` ผ่าน `role_id` | ลดความซับซ้อนของ authorization; multi-role ทำได้ภายหลังผ่าน change control |
| A-02 | LINE secret เก็บเป็น `line_channels.channel_secret_ref` + vault; ไม่มีตาราง `line_channel_credentials` แยก | ป้องกัน secret ซ้ำซ้อนและสอดคล้อง §9.4 |
| A-03 | Canonical AI credential entity คือ `ai_provider_credentials`; ไม่ใช้ `ai_api_keys` | §22.1 ใช้ชื่อนี้; ownership mode (D-04) แยกเป็น decision |
| A-04 | Published runtime ของ Bot ใช้ `bot_config_versions`; `bot_persona_versions` เป็น future persona library | §11.3 ระบุ immutable bot config version |
| A-05 | `knowledge_chunks` เป็นของ `knowledge_base_id`; Bot เข้าถึงผ่าน Bot↔KB binding | ป้องกัน cross-bot leakage และทำให้ ownership ชัด |
| A-06 | v1.0 มีหนึ่ง active subscription ต่อ tenant; ประวัติอยู่ใน subscription events/snapshots | ป้องกัน entitlement ซ้ำ; multi-subscription เป็น future |
| A-07 | Core ใช้ `webhook_events` + `outbox_messages`; customer event registry/delivery defer | แยก reliability foundation ออกจาก expansion event platform |

### 3.3 Approved Entity Identities (58)

การอนุมัติระดับนี้คือ **identity + ownership** ของ entity; schema/field จะสมบูรณ์เฉพาะ entity ที่ระบุว่า Modeled ใน Verification §4.3

| Domain | Approved entities | จำนวน | Schema status |
|---|---|---:|---|
| D01 Identity & Access | `users`, `user_sessions`, `tenant_memberships`, `tenant_invitations`, `roles`, `permissions`, `role_permissions` | 7 | `tenant_memberships` modeled; อื่น identity/ownership |
| D02 Tenant & Organization | `tenants`, `tenant_business_profiles` | 2 | `tenants` modeled; business profile identity |
| D03 LINE Integration | `line_channels`, `line_channel_health_checks` | 2 | `line_channels` modeled; health check identity |
| D04 Bot Management | `bots`, `bot_channel_bindings`, `bot_config_versions`, `bot_publish_events` | 4 | `bots` modeled; config/publish semantics defined; binding/event identity |
| D05 Conversation & Human Handover | `conversation_sessions`, `conversation_messages`, `conversation_message_attachments`, `conversation_assignments`, `conversation_handover_events`, `conversation_internal_notes`, `outbound_message_attempts` | 7 | sessions/messages modeled; อื่น identity/ownership |
| D07 Knowledge Base & RAG | `knowledge_bases`, `knowledge_sources`, `knowledge_documents`, `knowledge_document_versions`, `knowledge_ingestion_jobs`, `knowledge_chunks`, `embedding_profiles`, `knowledge_chunk_embeddings`, `retrieval_evaluations` | 9 | documents/versions/chunks/embedding modeled; อื่น identity/ownership |
| D08 AI Platform | `ai_providers`, `ai_models`, `ai_model_prices`, `ai_provider_credentials`, `ai_routing_policies`, `ai_routing_policy_steps`, `ai_call_logs`, `ai_prompt_templates`, `ai_prompt_versions`, `ai_safety_events` | 10 | identity/ownership; field schema defer |
| D09 Subscription & Billing | `plans`, `plan_versions`, `plan_entitlements`, `subscriptions`, `subscription_events`, `subscription_snapshots`, `invoices`, `invoice_lines`, `payments`, `payment_attempts`, `payment_webhook_events`, `refunds` | 12 | identity/ownership; field schema defer |
| D10 Usage Metering | `usage_periods`, `usage_ledger`, `usage_aggregates` | 3 | `usage_ledger` modeled; อื่น identity |
| D14 Event Platform | `webhook_events`, `outbox_messages` | 2 | `webhook_events` modeled; outbox identity |
| **รวม** | | **58** | **12 Core entities มี modeled schema; 46 เป็น identity/ownership** |

> หมายเหตุ: ตัวเลข 12 modeled Core entities คือ `tenants`, `tenant_memberships`, `line_channels`, `bots`, `conversation_sessions`, `conversation_messages`, `webhook_events`, `knowledge_documents`, `knowledge_document_versions`, `knowledge_chunks`, `embedding_profiles`, `usage_ledger`

### 3.4 Approved Core Relationships (21)

อนุมัติ relationship ตาม ERD Core ต่อไปนี้:

| ID | Relationship | Cardinality |
|---|---|---|
| R01 | User ↔ Tenant ผ่าน `tenant_memberships` | M:N |
| R02 | Tenant → `tenant_memberships` | 1:N |
| R03 | Tenant → `line_channels` | 1:N |
| R04 | Tenant → `bots` | 1:N |
| R05 | `line_channels` → `bot_channel_bindings` | 1:N |
| R06 | `bots` → `bot_channel_bindings` | 1:N |
| R08 | Bot → `bot_config_versions` | 1:N |
| R09 | Tenant → `knowledge_bases` | 1:N |
| R10 | Knowledge Base → `knowledge_documents` | 1:N |
| R11 | Document → `knowledge_document_versions` | 1:N |
| R12 | Version → `knowledge_chunks` | 1:N |
| R13 | Chunk → `knowledge_chunk_embeddings` | 1:N |
| R14 | Embedding Profile → embeddings | 1:N |
| R15 | `line_channels` → `conversation_sessions` | 1:N |
| R16 | `bots` → `conversation_sessions` | 1:N |
| R17 | Session → `conversation_messages` | 1:N |
| R18 | Tenant → `subscriptions` | 1:N |
| R19 | Plan → `plan_versions` | 1:N |
| R20 | Plan Version → `subscriptions` | 1:N |
| R21 | Subscription → `usage_periods` | 1:N |
| R22 | Usage Period → `usage_ledger` | 1:N |

> R07 (Channel↔Bot multiplicity) ถูก **Deferred** เพราะยังไม่ตัดสินว่าอนุญาตกี่ Bot ต่อ Channel; R05/R06 ยังอนุมัติในฐานะ join entity  
> R23 (Tenant→leads) ถูก **Deferred** เพราะ `leads` และ D06 CRM-lite ยังไม่ถูกอนุมัติ; จะเปิดเมื่อ D06 ผ่าน baseline

### 3.5 Approved Business Invariants (32)

อนุมัติเฉพาะ invariant ที่เป็น explicit normative (I1) จาก Verification §6.1:

| ID | Invariant (สรุป) |
|---|---|
| INV-01 | ทุก tenant-owned resource ต้อง authorize ด้วย server-resolved tenant context |
| INV-02 | Tenant scope ครอบคลุม API, queue, cache, vector, object storage และ export |
| INV-04 | UUID ไม่ใช่ authorization |
| INV-05 | ห้าม process LINE webhook ก่อน signature verification |
| INV-06 | Webhook event ต้อง durable ก่อนตอบ 200 |
| INV-07 | Webhook/payment/outbound/usage ต้อง idempotent |
| INV-08 | Event ซ้ำต้องไม่ตอบซ้ำ/หัก quota ซ้ำ |
| INV-10 | ห้าม AI reply ขณะ conversation อยู่ human mode |
| INV-13 | AI output เป็น Lead/Action ได้เมื่อผ่าน schema + authorization |
| INV-14 | Document version active เมื่อ ingestion สำเร็จ; เก็บ last successful version |
| INV-15 | RAG query ต้องมี tenant + bot/KB scope และ filter ใน query เดียว |
| INV-16 | ห้าม query embedding ข้าม profile |
| INV-17 | Retrieved content เป็น untrusted และ override system policy ไม่ได้ |
| INV-18 | หลักฐานไม่พอต้อง no-answer/ถามเพิ่ม/handover |
| INV-19 | Customer API ห้ามคืน secret เต็ม; secret ห้ามอยู่ใน log/UI |
| INV-20 | Quota commit ต้องมี reservation/atomic check; ledger append-only |
| INV-21 | Downgrade ไม่ลบ customer data อัตโนมัติ |
| INV-22 | KYC file ต้องไม่อยู่ใน knowledge storage/permission |
| INV-24 | Payment status ต้อง verify server-side |
| INV-25 | Production release ห้ามข้าม tenant isolation/webhook signature tests |
| INV-26 | Payment webhook ต้อง signed/idempotent/reconciled |
| INV-27 | Subscription ต้องแยก canceled ออกจาก expired |
| INV-29 | KYC access/download ต้อง audit และ signed URL อายุสั้น |
| INV-30 | AI Tool invocation ต้อง re-authorize ตอน execute |
| INV-32 | Workflow/AI Tool ห้าม arbitrary code/raw SQL/shell/direct DB |
| INV-33 | Usage billing ต้องแยก AI reply/automation/API/provider cost; retry ไม่ทำให้ billable unit ซ้ำ |
| INV-34 | Workflow published version ต้อง immutable และ run ต้อง pin version |
| INV-35 | Workflow trigger ต้อง dedup และมี tenant/concurrency/depth/time budget |
| INV-36 | Node ที่มี side effect ต้องมี idempotency contract หรือห้าม auto retry/replay |
| INV-37 | Delay/wait ต้อง persist state และห้าม sleep worker |
| INV-38 | Integration outbound ต้องผ่าน egress/SSRF policy |
| INV-39 | Connector credential ห้ามอยู่ใน prompt/event/log/step output/customer API |

> INV-30/32–39 เป็น invariant ของ Expansion ที่อนุมัติในฐานะ **principle** แต่ยังไม่เปิดใช้งาน Expansion implementation จนผ่าน Stage Gate  
> INV-22/29 เป็น principle สำหรับ KYC; การ enforce จริงเริ่มเมื่อ D12 อนุมัติ  
> ส่วน Lead ของ INV-13 มีผลเมื่อ D06 CRM-lite อนุมัติ

---

## 4. Deferred — ยังไม่อนุมัติใน Baseline นี้

### 4.1 Deferred Domains (7)

| ID | Domain | เหตุผล | เป้าหมายก่อนอนุมัติ |
|---|---|---|---|
| D06 | CRM-lite | missing `contact_profiles`/`lead_sources`/`lead_assignments`; consent/identity/export policy ไม่ครบ | หลังปิด entity/relationship และ privacy review |
| D11 | Notifications | template/preference/delivery model ไม่ครบ | ก่อน Paid Launch |
| D12 | Compliance, Privacy & Audit | KYC/legal/privacy/audit relationships และ retention/legal policy ไม่ครบ | หลัง legal/privacy review และ D-11/D-12 |
| D13 | Platform Operations | support grant lifecycle, incident/resource, feature flag scope ไม่ครบ | ก่อน Stage 5 |
| D15 | Automation | Proposed/LATER; D-16..D-24/D-26..D-28 ยังไม่ approve | หลัง Core paid stability + Stage Gate |
| D16 | Integration | Proposed/LATER; D-21/D-22 ยังไม่ approve | หลัง Core paid stability + Stage Gate |
| D17 | AI Tool Governance | Proposed/LATER; D-23 ยังไม่ approve | หลัง Core paid stability + Stage Gate |

### 4.2 Deferred Entities (53 catalogue + 7 missing)

| Domain | Deferred entities | จำนวน |
|---|---|---:|
| D06 CRM-lite | `line_contacts`, `leads`, `lead_tags`, `lead_tag_assignments`, `lead_notes`, `lead_activities` | 6 |
| D11 Notifications | `notifications`, `notification_deliveries` | 2 |
| D12 Compliance/Audit | `kyc_cases`, `kyc_documents`, `kyc_review_events`, `legal_documents`, `legal_document_versions`, `legal_acceptances`, `privacy_requests`, `audit_logs` | 8 |
| D13 Platform Operations | `system_incidents`, `support_access_grants`, `feature_flags` | 3 |
| D14 Event Platform | `domain_event_registry`, `domain_event_deliveries` | 2 |
| D15 Automation | 16 unique entities | 16 |
| D16 Integration | 10 entities | 10 |
| D17 AI Tool Governance | 6 entities | 6 |
| **รวม catalogue** | | **53** |
| Missing/implied | `contact_profiles`, `lead_sources`, `lead_assignments`, `ai_capabilities`, `ai_provider_health`, `credits`, `tax_documents` | **7** |

### 4.3 Deferred Relationships

| ประเภท | รายการ | จำนวน |
|---|---|---:|
| Channel↔Bot multiplicity | R07 | 1 |
| CRM-lite lead relation | R23 (Tenant→leads) | 1 |
| Missing relationships | MR-01..MR-20 | 20 |
| Expansion relationships | X01..X16 | 16 |

### 4.4 Deferred Invariants (8)

| ID | เหตุผล |
|---|---|
| INV-03 | Derived rule; ต้องขยายเป็นทุก nested resource |
| INV-09 | Reply/Push fallback policy ไม่ชัด |
| INV-11 | Conversation status/mode ต้องมี state model ก่อน |
| INV-12 | Handover transition table ไม่ครบ |
| INV-23 | Support grant lifecycle/approver ไม่ครบ |
| INV-28 | Audit retention policy ยังไม่มี |
| INV-31 | High-risk/Irreversible approval policy ยังไม่ approve |
| INV-40 | Workflow pause policy สำหรับ run เดิมยังไม่มี |

### 4.5 Deferred Decisions

- **D-01..D-15** — ยังไม่มีหลักฐานอนุมัติใน Blueprint; ต้องผ่าน PO decision log
- **D-16..D-24 และ D-26..D-28** — Proposed/LATER; ไม่ได้อนุมัติใน baseline นี้
- **D-25** — source ระบุ `Open`; ยังไม่ normalize เป็น state ที่ใช้ใน governance
- **D-05/D-06/D-07** — pricing/quota/payment ยังไม่ approve; Billing domain อนุมัติเพียงโครงสร้าง
- **D-04** — AI key ownership ยังไม่ approve; entity อนุมัติแต่ ownership mode defer
- **D-08** — ยังไม่ approve; baseline ใช้ single-role v1.0 ตาม A-01 และ multi-role/custom scope defer
- **D-11/D-12** — retention/KYC defer
- **D-01/02/03** — LINE ownership/credential/webhook consent ยังต้องยืนยัน

---

## 5. Rejected — ไม่ใช้ใน Baseline v1.0

### 5.1 Rejected Baseline Artifacts

| ID | รายการที่ปฏิเสธ | เหตุผล | Replacement |
|---|---|---|---|
| REJ-01 | `automation_triggers` ที่ระบุซ้ำสองครั้ง | ซ้ำซ้อนและทำให้ relationship สับสน | ใช้รายการเดียว; Expansion defer |
| REJ-02 | `membership_roles` แบบ M:N เป็นโมเดล v1.0 | เกินความจำเป็นของ fixed roles และทำให้ authorization ไม่นิ่ง | A-01: single `role_id`; multi-role defer |
| REJ-03 | `line_channel_credentials` เป็นตารางแยก | ซ้ำกับ secret reference ใน `line_channels` | A-02: `channel_secret_ref` + vault |
| REJ-04 | `ai_api_keys` เป็นชื่อ canonical | ซ้ำกับ `ai_provider_credentials` | A-03: `ai_provider_credentials` |
| REJ-05 | `bot_persona_versions` เป็น published runtime แยก | ซ้ำกับ immutable `bot_config_versions` | A-04: config version เป็น snapshot; persona library defer |
| REJ-06 | `knowledge_chunks.bot_id` เป็น ownership | ทำให้ cross-bot leakage และ deletion ผิด | A-05: chunk เป็นของ `knowledge_base_id` |
| REJ-07 | หลาย active subscription ต่อ tenant ใน v1.0 | entitlement/usage ซ้ำและ reconciliation ยาก | A-06: หนึ่ง active subscription; multi defer |

### 5.2 Rejected Governance Claims

| ID | Claim ที่ปฏิเสธ | เหตุผล |
|---|---|---|
| REJ-08 | Appendix C "Final Architecture Position" ใช้เป็นหลักฐานอนุมัติ | เป็น target position ไม่ใช่ decision record |
| REJ-09 | "Entity ทั้ง 114 รายการมี schema ที่อนุมัติแล้ว" | อนุมัติเพียง 58 identities; 12 มี modeled schema |
| REJ-10 | "D-16..D-28 อนุมัติแล้ว" | D-16..D-24 และ D-26..D-28 ยังเป็น Proposed/LATER; D-25 ยัง `Open` |
| REJ-11 | "ตรวจ manual.pdf fidelity แล้ว" | ไม่พบ `manual.pdf` ใน workspace; ยังตรวจไม่ได้ |

---

## 6. Binding Conditions ก่อน Implementation

| Stage | เงื่อนไขที่ต้องปิด |
|---|---|
| Stage 0 | บังคับใช้ single-role model (A-01); สร้าง tenant context/policy test; ยืนยัน ownership matrix |
| Stage 1 | ปิด Channel↔Bot multiplicity (R07); failure/rollback transitions; secret reference/vault; webhook conflict consent |
| Stage 2 | ปิด Bot↔KB binding; embedding profile migration; RAG evaluation criteria; document deletion/backup |
| Stage 3 | ปิด Conversation/Handover state machine; assignment/team model; CRM-lite entity model (D06) |
| Stage 4 | ปิด D-05/06/07; invoice/payment reconciliation; one-active-subscription enforcement |
| Stage 5 | ปิด D-11/D-12; Support Grant lifecycle; audit retention; KYC policy |
| Expansion | D-16..D-24 และ D-26..D-28 + Stage 6+ gate + cost/security/ops owner; D-25 ต้อง normalize สถานะก่อน |

---

## 7. Change Control

1. การเปลี่ยนแปลง Domain/Entity/Relationship/Invariant ที่อยู่ใน Approved ต้องมี change request และ approval ใหม่
2. การเพิ่ม entity ที่ Deferred ต้องปิดเงื่อนไขของ domain นั้นก่อน
3. การนำ Rejected item กลับมาต้องมี rationale และ approval ใหม่
4. D-01..D-28 ต้องถูกบันทึกใน Decision Log แยก; baseline นี้ไม่ถือเป็นการอนุมัติ decision เหล่านั้น
5. Baseline นี้ไม่ใช่ Permission Baseline, Data Access Baseline หรือ Test Baseline; ต้องจัดทำแยก

---

## 8. Approval Statement

**Domain Baseline v1.0 (`DB-1.0`) ได้รับการอนุมัติจาก Product Owner สำหรับ Core scope ตามรายการใน §3** โดยมีเงื่อนไขผูกพันตาม §6

รายการใน §4 เป็น **DEFERRED** — ยังไม่ถือว่าอนุมัติ  
รายการใน §5 เป็น **REJECTED** — ไม่ใช้ใน baseline นี้  
D-01..D-28 ยังอยู่นอก baseline; D-16..D-24 และ D-26..D-28 เป็น Proposed/LATER; D-25 ยังใช้ `Open`

---

## ภาคผนวก — Traceability

- [Domain Architecture Verification](DOMAIN_ARCHITECTURE_VERIFICATION.md)
- [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md)
- [Architecture Review Report](ARCHITECTURE_REVIEW_REPORT.md)
- [Permission Review Report](PERMISSION_REVIEW_REPORT.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Decision Review Report](DECISION_REVIEW_REPORT.md)
- [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)
