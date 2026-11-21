# Domain Architecture Verification — AI LINE OA SaaS

> **สถานะเอกสาร:** รายงานตรวจสอบและยืนยันเชิงสถาปัตยกรรม (Verification Report) — ไม่ใช่ Domain Baseline, ไม่ใช่การอนุมัติ Entity/Relationship และไม่ใช่ผลทดสอบระบบ  
> **แหล่งหลัก:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md) §§0–53 และ Appendices A–C  
> **ขอบเขต:** Domain, Entity, Relationship/Cardinality และ Business Invariants ของ Core §§1–41 และ Expansion §§42–53  
> **วันที่ตรวจ:** 21 พฤศจิกายน 2026  
> **ข้อจำกัด:** ตรวจจากตัวบท Blueprint เท่านั้น ไม่ได้ตรวจโค้ดที่รันจริง และไม่พบ `manual.pdf` ใน workspace จึงยืนยัน source-to-PDF fidelity แบบอิสระไม่ได้

---

## 1. ผลการยืนยันโดยสรุป

การตรวจครั้งนี้ยืนยันได้ว่า Blueprint มี **โครงสร้างโดเมนและรายการ entity ที่กว้างและมีทิศทางชัดเจน** แต่ยังไม่สามารถยืนยันเป็น **Domain Baseline สำหรับ implement** ได้ทั้งหมด เนื่องจากความสัมพันธ์  cardinality และ invariant บางส่วนยังขึ้นกับ decision หรือยังไม่ถูก model

| ตัวชี้วัด | ผลที่ตรวจพบ |
|---|---|
| Domain candidates | **17 domains** (Core 14 + Expansion 3) |
| Domain ที่ยืนยันได้บางส่วน (C2) | **10 domains** — มี boundary/ownership ชัด แต่มี cardinality/state/field gaps |
| Domain ที่ยังยืนยันไม่ได้ | **4 domains (C3)** — CRM-lite, Notifications, Compliance/Privacy/Audit, Platform Operations |
| Domain ที่เป็น Expansion เท่านั้น | **3 domains (C4)** — Automation, Integration, AI Tool Governance |
| Entity ใน §22.1 | **114 unique entities** (มี `automation_triggers` ระบุซ้ำ 2 ครั้ง) |
| Entity ที่ถูกอ้างแต่ไม่มีใน catalogue | **7 entities** |
| Entity ที่มี field/constraint/relationship ชัด | **29 entity groups** |
| Entity ที่ปรากฏใน ERD | **37 จาก 114 entities (32.5%)** |
| Entity ที่ไม่ปรากฏใน ERD | **77 entities** |
| Relationship ใน ERD | **38 relationships** (Core 22 + Expansion 16) |
| Relationship ที่สำคัญแต่ไม่ถูก model | **20 relationships** |
| Business Invariants ที่ตรวจ | **40 invariants** |
| Invariant ที่เป็น explicit normative | **32 invariants** |
| Invariant ที่ขึ้นกับ policy/decision | **6 invariants** |
| Invariant ที่ยังไม่พร้อม enforce | **2 invariants** (I3 1 + I4 1) |

**ข้อสรุป:** ยืนยันได้ว่า Blueprint มี "domain map" และ "invariant set" ที่ใช้งานเป็นกรอบทบทวนได้ แต่ยัง **ยืนยันเป็น baseline ไม่ได้** จนกว่าจะแก้ cardinality/entity conflicts และผ่านการตัดสินใจของ Product Owner ในประเด็นที่ระบุไว้ใน §8

---

## 2. ระดับการยืนยันที่ใช้

### 2.1 Domain

| ระดับ | ความหมาย |
|---|---|
| **C1 — Confirmed** | boundary, ownership, key relationships และ invariants ชัดเจนสอดคล้องกัน |
| **C2 — Conditionally confirmed** | boundary/ownership ชัด แต่มี cardinality, state, field หรือ relationship gaps ที่ต้องแก้ก่อน baseline |
| **C3 — Not confirmed** | entity/relationship/policy ยังไม่ครบพอ จะใช้เป็น domain contract ไม่ได้ |
| **C4 — Expansion-only** | ยืนยันได้ในฐานะ proposed target architecture แต่ไม่ใช่ Core และยังไม่อนุมัติ |

### 2.2 Entity

| ระดับ | ความหมาย |
|---|---|
| **E1 — Modeled** | มี field/constraint/relationship ชัดใน §22.2 หรือ domain section |
| **E2 — Listed with ownership** | มีชื่อและเจ้าของชัด แต่ field/relationship ยังไม่ครบ |
| **E3 — Listed only** | มีชื่อใน catalogue แต่ไม่มี field/relationship/ownership detail |
| **E4 — Conflict** | มีชื่อซ้ำ หรือมีคำจำกัดความแข่งขันกัน |
| **E5 — Missing/implied** | ถูกอ้างใน domain text แต่ไม่มีใน catalogue |
| **E6 — Decision-dependent** | รูปแบบสุดท้ายขึ้นกับ D-01..D-28 |

### 2.3 Relationship

| ระดับ | ความหมาย |
|---|---|
| **R1 — Confirmed** | ERD หรือ field rule ระบุ relationship/cardinality ชัด |
| **R2 — Partial** | มี relationship แต่ cardinality หรือ ownership ไม่ชัด |
| **R3 — Missing** | ควรมีแต่ไม่ถูก model |
| **R4 — Conflict** | มีคำจำกัดความขัดกัน |

### 2.4 Invariant

| ระดับ | ความหมาย |
|---|---|
| **I1 — Explicit** | ข้อความ normative ชัดและไม่ขึ้นกับ decision |
| **I2 — Policy-dependent** | ข้อความชัด แต่ต้องมี policy/decision ก่อน enforce ได้ |
| **I3 — Derived** | สรุปได้จากหลายส่วน แต่ไม่มีข้อความ invariant ตรง ๆ |
| **I4 — Unresolved** | ยังไม่มีข้อกำหนดพอจะยืนยัน |

---

## 3. Domain Verification

### 3.1 ตารางยืนยัน Domain

| ID | Domain | ประเภท | Entity ที่เป็นเจ้าของ | Dependencies หลัก | สถานะ | ช่องว่างสำคัญ |
|---|---|---|---|---|---|---|
| D01 | Identity & Access | Core | users, user_sessions, tenant_memberships, tenant_invitations, roles, permissions, role_permissions, membership_roles | D02 Tenant, D12 Audit | **C2** | membership มี role เดียวหรือหลาย role; platform role ไม่ถูก model แยก |
| D02 | Tenant & Organization | Core | tenants, tenant_business_profiles | D01 Identity | **C2** | ผลของ tenant suspended/closed ต่อ domain อื่นไม่ชัด |
| D03 | LINE Integration | Core | line_channels, line_channel_credentials, line_channel_health_checks | D04 Bot, D05 Conversation, D14 Event | **C2** | Channel↔Bot cardinality; credential entity ซ้ำ; failure transitions |
| D04 | Bot Management | Core | bots, bot_channel_bindings, bot_config_versions, bot_persona_versions, bot_publish_events | D03 LINE, D07 Knowledge, D08 AI | **C2** | config/persona version ทับซ้อน; KB binding ไม่มีใน ERD |
| D05 | Conversation & Human Handover | Core | conversation_sessions, conversation_messages, conversation_message_attachments, conversation_assignments, conversation_handover_events, conversation_internal_notes, outbound_message_attempts | D03, D04, D06, D07, D08 | **C2** | status/mode/handover state ซ้อน; assignment/team model ไม่ชัด |
| D06 | CRM-lite | Core | line_contacts, leads, lead_tags, lead_tag_assignments, lead_notes, lead_activities | D05 Conversation | **C3** | contact_profiles/lead_sources/lead_assignments หาย; consent/identity resolution ไม่ชัด |
| D07 | Knowledge Base & RAG | Core | knowledge_bases, knowledge_sources, knowledge_documents, knowledge_document_versions, knowledge_ingestion_jobs, knowledge_chunks, embedding_profiles, knowledge_chunk_embeddings, retrieval_evaluations | D08 AI, D05 Conversation | **C2** | KB↔Bot ownership; source↔document relationship; evaluation criteria |
| D08 | AI Platform | Core | ai_providers, ai_models, ai_model_prices, ai_provider_credentials, ai_routing_policies, ai_routing_policy_steps, ai_call_logs, ai_prompt_templates, ai_prompt_versions, ai_safety_events | D07 Knowledge, D10 Usage | **C2** | D-04 credential ownership; ai_capabilities/provider_health หาย |
| D09 | Subscription & Billing | Core | plans, plan_versions, plan_entitlements, subscriptions, subscription_events, subscription_snapshots, invoices, invoice_lines, payments, payment_attempts, payment_webhook_events, refunds | D02 Tenant, D10 Usage | **C2** | active subscription cardinality; invoice/payment/refund relationships; D-05/07 |
| D10 | Usage Metering | Core | usage_periods, usage_ledger, usage_aggregates | D08 AI, D09 Billing, D05 Conversation | **C2** | aggregate relationship; event taxonomy; D-06 billable unit |
| D11 | Notifications | Core | notifications, notification_deliveries | D01, D02, D09, D13 | **C3** | template/preference/channel model ไม่ครบ |
| D12 | Compliance, Privacy & Audit | Core | kyc_cases, kyc_documents, kyc_review_events, legal_documents, legal_document_versions, legal_acceptances, privacy_requests, audit_logs | D01, D02, ทุก domain | **C3** | KYC/legal/privacy/audit relationships; retention/legal policy |
| D13 | Platform Operations | Core | system_incidents, support_access_grants, feature_flags | ทุก domain | **C3** | grant lifecycle; incident/resource relationship; feature flag scope |
| D14 | Event Platform | Core foundation | webhook_events, outbox_messages, domain_event_registry, domain_event_deliveries | ทุก producer/consumer, D15 | **C2** | ขอบเขต internal outbox vs customer event registry ไม่ชัด |
| D15 | Automation | Expansion | automation_workflows, automation_workflow_versions, automation_triggers, automation_workflow_nodes, automation_workflow_edges, automation_runs, automation_step_runs, automation_run_checkpoints, automation_run_leases, automation_trigger_deliveries, automation_waits, automation_approvals, automation_schedules, automation_templates, automation_execution_events, automation_idempotency_records | D14, D16, D17, D09/D10 | **C4** | ยังไม่อนุมัติ D-16..D-28; `automation_triggers` ซ้ำ |
| D16 | Integration | Expansion | integration_connectors, integration_connector_versions, integration_actions, integration_triggers, integration_connections, integration_connection_secret_refs, integration_webhook_endpoints, integration_webhook_deliveries, integration_api_call_logs, integration_oauth_states | D15/D17, D08, external | **C4** | connector/version/connection/secret relationships ยังไม่ครบ |
| D17 | AI Tool Governance | Expansion | ai_tools, ai_tool_versions, ai_tool_permissions, ai_tool_approval_policies, ai_tool_invocations, ai_tool_approvals | D08, D15/D16 | **C4** | approval อาจแชร์กับ automation_approvals; contract กลางไม่ชัด |

> หมายเหตุ: การจัด entity เข้า domain และระดับ C1–C4 เป็นการประเมินของรายงานนี้เพื่อการตรวจสอบ ไม่ใช่ ownership ที่ได้รับอนุมัติ; บาง entity อาจถูกถือร่วมกันหรือย้าย domain ได้เมื่อมีข้อตัดสินใจของ Product Owner

### 3.2 ข้อสรุปเชิง Domain

- **ไม่มี domain ใดอยู่ในระดับ C1** — แม้แต่ LINE Integration และ Knowledge/RAG ที่แข็งแรงที่สุดก็ยังมี cardinality/ownership gaps
- **10 domains อยู่ใน C2** — ใช้เป็นกรอบออกแบบได้ แต่ต้องแก้ก่อนทำ baseline
- **4 domains อยู่ใน C3** — CRM-lite, Notifications, Compliance/Audit, Platform Operations ยังไม่พร้อมเป็น domain contract
- **3 domains เป็น C4** — Automation, Integration, AI Tool Governance ต้องคงสถานะ Proposed/LATER

---

## 4. Entity Verification

### 4.1 ภาพรวม Entity

§22.1 ระบุ **114 unique entities** ใน 11 กลุ่ม แต่มีเพียง **29 entity groups** ที่มี field/constraint/relationship ชัด และ ERD แสดงเพียง **37 entities** ทำให้อีก **77 entities** ไม่มี relationship ใน ERD

### 4.2 Entity Catalogue ตาม Domain

| Domain | Entities | จำนวน | สถานะ |
|---|---|---:|---|
| D01 Identity & Access | `users`, `user_sessions`, `tenant_memberships`, `tenant_invitations`, `roles`, `permissions`, `role_permissions`, `membership_roles` | 8 | C2 |
| D02 Tenant & Organization | `tenants`, `tenant_business_profiles` | 2 | C2 |
| D03 LINE Integration | `line_channels`, `line_channel_credentials`, `line_channel_health_checks` | 3 | C2 |
| D04 Bot Management | `bots`, `bot_channel_bindings`, `bot_config_versions`, `bot_persona_versions`, `bot_publish_events` | 5 | C2 |
| D05 Conversation & Human Handover | `conversation_sessions`, `conversation_messages`, `conversation_message_attachments`, `conversation_assignments`, `conversation_handover_events`, `conversation_internal_notes`, `outbound_message_attempts` | 7 | C2 |
| D06 CRM-lite | `line_contacts`, `leads`, `lead_tags`, `lead_tag_assignments`, `lead_notes`, `lead_activities` | 6 | C3 |
| D07 Knowledge Base & RAG | `knowledge_bases`, `knowledge_sources`, `knowledge_documents`, `knowledge_document_versions`, `knowledge_ingestion_jobs`, `knowledge_chunks`, `embedding_profiles`, `knowledge_chunk_embeddings`, `retrieval_evaluations` | 9 | C2 |
| D08 AI Platform | `ai_providers`, `ai_models`, `ai_model_prices`, `ai_provider_credentials`, `ai_routing_policies`, `ai_routing_policy_steps`, `ai_call_logs`, `ai_prompt_templates`, `ai_prompt_versions`, `ai_safety_events` | 10 | C2 |
| D09 Subscription & Billing | `plans`, `plan_versions`, `plan_entitlements`, `subscriptions`, `subscription_events`, `subscription_snapshots`, `invoices`, `invoice_lines`, `payments`, `payment_attempts`, `payment_webhook_events`, `refunds` | 12 | C2 |
| D10 Usage Metering | `usage_periods`, `usage_ledger`, `usage_aggregates` | 3 | C2 |
| D11 Notifications | `notifications`, `notification_deliveries` | 2 | C3 |
| D12 Compliance, Privacy & Audit | `kyc_cases`, `kyc_documents`, `kyc_review_events`, `legal_documents`, `legal_document_versions`, `legal_acceptances`, `privacy_requests`, `audit_logs` | 8 | C3 |
| D13 Platform Operations | `system_incidents`, `support_access_grants`, `feature_flags` | 3 | C3 |
| D14 Event Platform | `webhook_events`, `outbox_messages`, `domain_event_registry`, `domain_event_deliveries` | 4 | C2 |
| D15 Automation | 16 unique entities (ดูรายละเอียด §3.1) | 16 | C4 |
| D16 Integration | `integration_connectors`, `integration_connector_versions`, `integration_actions`, `integration_triggers`, `integration_connections`, `integration_connection_secret_refs`, `integration_webhook_endpoints`, `integration_webhook_deliveries`, `integration_api_call_logs`, `integration_oauth_states` | 10 | C4 |
| D17 AI Tool Governance | `ai_tools`, `ai_tool_versions`, `ai_tool_permissions`, `ai_tool_approval_policies`, `ai_tool_invocations`, `ai_tool_approvals` | 6 | C4 |
| **รวม** | | **114** | |

### 4.3 Entities ที่มี Field/Constraint/Relationship ชัด

| Entity | Domain | Field/Relationship ที่ยืนยันได้ | ระดับ | ช่องว่าง |
|---|---|---|---|---|
| `tenants` | D02 | id, name, slug, status (active/suspended/closed), timezone, locale | E1 | ผลของ status ต่อ domain อื่น |
| `tenant_memberships` | D01 | tenant_id, user_id, role_id/role mapping, status, unique (tenant_id,user_id) | E1 | role เดียวหรือหลาย role |
| `line_channels` | D03 | tenant_id, channel_id unique, basic_id, display_name, secret ref, token_strategy, connection_status, webhook_route_id | E1 | credential entity ซ้ำ |
| `bots` | D04 | tenant_id, name, slug, status, current_published_version_id, default_language | E1 | channel binding cardinality |
| `conversation_sessions` | D05 | tenant_id, bot_id, line_channel_id, line_user_id, status, mode, assigned_to_user_id | E1 | open-session unique rule |
| `conversation_messages` | D05 | tenant_id, session_id, external_message_id, direction, sender_type, content, delivery_status | E1 | attachment/outbound attempt relation |
| `webhook_events` | D14 | tenant_id, line_channel_id, webhook_event_id, event_type, payload, processing_status, attempt_count | E1 | ไม่ปรากฏใน ERD |
| `knowledge_documents` | D07 | logical source, current/last successful version | E1 | source relation |
| `knowledge_document_versions` | D07 | file/object, content hash, parser version, status | E1 | ingestion job relation |
| `knowledge_chunks` | D07 | tenant_id, bot_id หรือ knowledge_base_id, document_version_id, chunk_index, content, token_count | E2 | ownership ไม่ชัด |
| `embedding_profiles` | D07 | provider_id, model_id, model_version, dimensions, distance_metric, preprocessing_version | E1 | — |
| `usage_ledger` | D10 | tenant_id, usage_period_id, event_type, quantity, unit, cost_amount_minor, currency, idempotency_key | E1 | event taxonomy/billable unit |
| `automation_workflows` | D15 | tenant_id, name, status, draft/published version, definition hash, schema version | E1 | expansion only |
| `automation_workflow_versions` | D15 | version number, definition hash, published by/at, immutable | E1 | expansion only |
| `automation_workflow_nodes` | D15 | node_key, node_type, node_version, config_json, position | E1 | expansion only |
| `automation_workflow_edges` | D15 | source/target port, branch condition reference | E1 | expansion only |
| `automation_runs` | D15 | tenant_id, workflow_id/version_id, trigger_event_id, status, idempotency_key, lease, checkpoint ref | E1 | expansion only |
| `automation_step_runs` | D15 | run_id, node_key, status, attempt, input/output snapshot ref, idempotency_key | E1 | expansion only |
| `automation_run_checkpoints` | D15 | run_id, workflow_version_id, last_completed_node, state_ref, checkpoint_version | E1 | expansion only |
| `automation_run_leases` | D15 | owner, lease token hash, expiry, heartbeat | E1 | expansion only |
| `automation_triggers` | D15 | tenant_id, workflow_id, trigger_type, event_name, filter, status | **E4** | ระบุซ้ำ 2 ครั้ง |
| `automation_trigger_deliveries` | D15 | event_id, trigger_id, dedup_key, matched_at, run_id | E1 | expansion only |
| `automation_templates` | D15 | template_scope, owner, version, compatibility, required connectors | E1 | expansion only |
| `integration_connectors` | D16 | manifest/version/authentication/schema/retry/rate limit/deprecation | E1 | expansion only |
| `integration_actions` | D16 | action schema/contract | E1 | expansion only |
| `integration_triggers` | D16 | trigger schema/contract | E1 | expansion only |
| `integration_connections` | D16 | tenant_id, connector_id/version, account ref, status, scopes, secret ref, expiry | E1 | expansion only |
| `ai_tools` | D17 | tool_name, schema, risk, permission, approval policy, timeout, rate limit | E1 | expansion only |
| `ai_tool_versions` | D17 | version, implementation ref, status | E1 | expansion only |

### 4.4 Entities ที่ถูกอ้างแต่ไม่มีใน Catalogue

| Entity | อ้างจาก | เหตุผลที่สำคัญ | ระดับ |
|---|---|---|---|
| `contact_profiles` | §14.1 | ข้อมูลผู้ติดต่อ/โปรไฟล์แยกจาก line_contacts | **E5** |
| `lead_sources` | §14.1 | ที่มาของ Lead ใช้วิเคราะห์/attribution | **E5** |
| `lead_assignments` | §14.1 | การมอบหมาย Lead ให้พนักงาน | **E5** |
| `ai_capabilities` | §19.3 | ความสามารถของ model (text/image/structured output) | **E5** |
| `ai_provider_health` | §19.3 | สถานะสุขภาพ provider สำหรับ routing/circuit breaker | **E5** |
| `credits` | §5.7 (Recommended) | Credit/Adjustment ใน billing | **E5** (แนะนำ) |
| `tax_documents` | §5.7 (Recommended) | เอกสารภาษี/ใบกำกับ | **E5** (แนะนำ) |

### 4.5 Entity Conflicts/Duplicates

| # | ปัญหา | หลักฐาน | ผลกระทบ | ระดับ |
|---|---|---|---|---|
| EC-01 | `automation_triggers` ระบุซ้ำ | §22.1 บรรทัด 1333 และ 1335 | migration/relationship สับสน | E4 |
| EC-02 | role model มีทั้ง `role_id` และ `membership_roles` | §22.1 vs §22.2 | ประเมินสิทธิ์ไม่ตรงกัน | E4 |
| EC-03 | credential ของ LINE มีทั้ง `line_channel_credentials` และ secret fields ใน `line_channels` | §22.1, §9.4, §22.2 | จัดเก็บ/rotate ซ้ำซ้อน | E4 |
| EC-04 | AI credential ใช้ชื่อ `ai_provider_credentials` หรือ `ai_api_keys` | §19.3 vs §22.1 | schema/access ไม่ตรงกัน | E4 |
| EC-05 | `bot_config_versions` กับ `bot_persona_versions` ขอบเขตทับซ้อน | §22.1, §11 | version/publish สับสน | E4 |
| EC-06 | `knowledge_chunks` มี `bot_id` หรือ `knowledge_base_id` | §22.2 | ownership/retrieval scope ไม่ชัด | E4 |
| EC-07 | `knowledge_sources` ไม่อยู่ใน ERD | §22.1 vs §22.3 | source/document traceability ขาด | E4 |
| EC-08 | subscription อาจมีได้หลายรายการต่อ tenant แต่ไม่มี active cardinality | §22.3 | entitlement ซ้ำ/ผิด | E4 |
| EC-09 | invoice/payment/refund ไม่มี relationship ใน ERD | §22.1 vs §22.3 | reconciliation ไม่ชัด | E4 |

---

## 5. Relationship Verification

### 5.1 Core Relationships ที่ยืนยันได้

| ID | Relationship | Cardinality | หลักฐาน | สถานะ |
|---|---|---|---|---|
| R01 | User ↔ Tenant ผ่าน `tenant_memberships` | M:N | ERD, unique (tenant_id,user_id) | R1 |
| R02 | Tenant → `tenant_memberships` | 1:N | ERD | R1 |
| R03 | Tenant → `line_channels` | 1:N | ERD, tenant_id | R1 |
| R04 | Tenant → `bots` | 1:N | ERD, tenant_id | R1 |
| R05 | `line_channels` → `bot_channel_bindings` | 1:N | ERD | R1 |
| R06 | `bots` → `bot_channel_bindings` | 1:N | ERD | R1 |
| R07 | Channel ↔ Bot ผ่าน binding | M:N (อนุญาตหรือไม่ไม่ชัด) | ERD | **R2** |
| R08 | Bot → `bot_config_versions` | 1:N | ERD, current_published_version_id | R1 |
| R09 | Tenant → `knowledge_bases` | 1:N | ERD | R1 |
| R10 | Knowledge Base → `knowledge_documents` | 1:N | ERD | R1 |
| R11 | Document → `knowledge_document_versions` | 1:N | ERD | R1 |
| R12 | Version → `knowledge_chunks` | 1:N | ERD | R1 |
| R13 | Chunk → `knowledge_chunk_embeddings` | 1:N | ERD | R1 |
| R14 | Embedding Profile → embeddings | 1:N | ERD | R1 |
| R15 | `line_channels` → `conversation_sessions` | 1:N | ERD | R1 |
| R16 | `bots` → `conversation_sessions` | 1:N | ERD | R1 |
| R17 | Session → `conversation_messages` | 1:N | ERD | R1 |
| R18 | Tenant → `subscriptions` | 1:N | ERD | **R2** (active cardinality) |
| R19 | Plan → `plan_versions` | 1:N | ERD | R1 |
| R20 | Plan Version → `subscriptions` | 1:N | ERD | R1 |
| R21 | Subscription → `usage_periods` | 1:N | ERD | R1 |
| R22 | Usage Period → `usage_ledger` | 1:N | ERD | R1 |
| R23 | Tenant → `leads` | 1:N | ERD | R1 |

> หมายเหตุ: R01–R23 เป็น 23 รายการ แต่ ERD Core มี 22 relationship lines เพราะ R07 (Channel↔Bot M:N) เป็นข้อสรุปจาก R05/R06 ไม่ใช่ line แยก; ตัวเลข 38 ในภาพรวมคือ relationship lines ไม่ใช่ unique edges

### 5.2 Expansion Relationships ที่ยืนยันได้ (Proposed)

| ID | Relationship | Cardinality | สถานะ |
|---|---|---|---|
| X01 | Tenant → `automation_workflows` | 1:N | R1 (proposed) |
| X02 | Workflow → `automation_workflow_versions` | 1:N | R1 |
| X03 | Version → `automation_workflow_nodes` | 1:N | R1 |
| X04 | Version → `automation_workflow_edges` | 1:N | R1 |
| X05 | Workflow → `automation_triggers` | 1:N | R1 |
| X06 | Workflow → `automation_runs` | 1:N | R1 |
| X07 | Version → `automation_runs` | 1:N | R1 |
| X08 | Run → `automation_step_runs` | 1:N | R1 |
| X09 | Run → `automation_run_checkpoints` | 1:N | R1 |
| X10 | Run → `automation_approvals` | 1:N | R1 |
| X11 | Run → `automation_execution_events` | 1:N | R1 |
| X12 | Tenant → `integration_connections` | 1:N | R1 |
| X13 | Connector → `integration_connections` | 1:N | R1 |
| X14 | Connector → `integration_actions` | 1:N | R1 |
| X15 | Connector → `integration_triggers` | 1:N | R1 |
| X16 | AI Tool → `ai_tool_invocations` | 1:N | R1 |

### 5.3 Relationships ที่สำคัญแต่ไม่ถูก Model

| ID | Relationship ที่ขาด | ทำไมสำคัญ | ระดับ |
|---|---|---|---|
| MR-01 | Bot ↔ Knowledge Base | Bot ต้องรู้ว่าจะค้น corpus ใด; ไม่มี join entity หรือ FK | R3 |
| MR-02 | `line_contacts` ↔ `conversation_sessions` | ผูกผู้ติดต่อกับ session/ประวัติสนทนา | R3 |
| MR-03 | `contact_profiles` ↔ `line_contacts` | โปรไฟล์กับ identity ตาม channel | R3 |
| MR-04 | `leads` ↔ contact/conversation | Source Conversation และผู้ติดต่อของ Lead | R3 |
| MR-05 | Session ↔ assignment/handover event/internal note | สถานะการมอบหมายและประวัติ handover | R3 |
| MR-06 | Message ↔ attachment/outbound attempt | การส่ง/แนบไฟล์และการ retry | R3 |
| MR-07 | Subscription ↔ subscription event/snapshot | การเปลี่ยน plan และ snapshot สิทธิ์ | R3 |
| MR-08 | Invoice ↔ payment/refund; payment ↔ attempt/webhook | การกระทบยอด/คืนเงิน | R3 |
| MR-09 | Tenant ↔ KYC/business profile; KYC ↔ documents/reviews | onboarding และการตรวจสอบ | R3 |
| MR-10 | User/Tenant ↔ audit log/privacy request | accountability และ DSR | R3 |
| MR-11 | Tenant/User ↔ `support_access_grants` | scope/expiry ของ support | R3 |
| MR-12 | Channel ↔ credential; Bot ↔ persona/publish event | secret และ version history | R3 |
| MR-13 | Knowledge source ↔ document; ingestion job ↔ version | traceability ของ ingestion | R3 |
| MR-14 | AI provider ↔ model/price/credential/health/capability | routing/cost/health | R3 |
| MR-15 | `usage_aggregates` ↔ period | reconciliation ของ usage | R3 |
| MR-16 | Notification ↔ delivery/template | การส่งและ preference | R3 |
| MR-17 | Role/permission ↔ membership/role_permission | authorization model | R3 |
| MR-18 | Outbox message ↔ domain event/delivery | event delivery/retry | R3 |
| MR-19 | Integration connection ↔ secret ref/OAuth state | credential lifecycle | R3 |
| MR-20 | AI tool ↔ permission/approval policy/approval | tool governance | R3 |

### 5.4 Cardinality Conflicts

| # | Relationship | Conflict | ผลกระทบ |
|---|---|---|---|
| RC-01 | Tenant ↔ Subscription | ERD 1:N แต่ไม่มีข้อกำหนดว่ามี active subscription ได้กี่รายการ | entitlement/usage อาจผูกผิด |
| RC-02 | Channel ↔ Bot | ERD M:N แต่ product text หนึ่ง OA หนึ่ง channel | routing กำกวม |
| RC-03 | Bot ↔ Knowledge Base | ไม่มี relationship ใน ERD | retrieval ข้าม corpus |
| RC-04 | User ↔ Role | membership มี role เดียวหรือหลาย role | สิทธิ์ไม่ตรงกัน |
| RC-05 | Tenant ↔ Member | unique (tenant_id,user_id) แต่ role mapping ไม่ชัด | duplicate membership/role |
| RC-06 | Lead ↔ Contact | ไม่มี FK ชัด | duplicate/merge ไม่ได้ |
| RC-07 | Subscription ↔ Invoice | ไม่มี relationship ใน ERD | billing reconciliation |
| RC-08 | KYC ↔ Tenant | ไม่มี relationship ใน ERD | scope/retention |

---

## 6. Business Invariants Verification

### 6.1 ตาราง Invariants

| ID | Invariant | Source | Entities/Domains | ระดับ | ช่องว่าง/Test |
|---|---|---|---|---|---|
| INV-01 | ทุก tenant-owned resource ต้อง authorize ด้วย server-resolved tenant context | §8.1, §37.1 | ทุก domain | **I1** | ต้องมี negative test ทุก endpoint/job |
| INV-02 | Tenant scope ต้องครอบคลุม API, queue, cache, vector, object storage และ export | §8.1 | D01–D14 | **I1** | ต้องทดสอบ path ที่ไม่ใช่ API |
| INV-03 | Resource ที่ผูก Bot ต้องตรวจทั้ง tenant และ bot scope | §8.1 | D04, D05, D07 | **I3** | ต้องขยายเป็นทุก nested resource |
| INV-04 | UUID ไม่ใช่ authorization | §8.4 | ทุก domain | **I1** | guessed UUID tests |
| INV-05 | ห้าม process LINE webhook ก่อน signature verification | §10.1, §37.3 | D03, D14 | **I1** | forged signature/no side effect |
| INV-06 | Webhook event ต้อง durable ก่อนตอบ 200 | §10.1 | D03, D14 | **I1** | crash before/after ack |
| INV-07 | Webhook/payment/outbound/usage ต้อง idempotent | §10.2, §37.4 | D03, D05, D09, D10 | **I1** | duplicate event/retry |
| INV-08 | Event ซ้ำต้องไม่ตอบซ้ำและไม่หัก quota ซ้ำ | §29.2 | D03, D05, D10 | **I1** | duplicate webhook/outbound |
| INV-09 | Reply token อาจหมดอายุ; fallback ต้องอยู่ภายใต้ policy/quota | §10.6 | D03, D05 | **I2** | policy ยังไม่ชัด |
| INV-10 | ห้าม AI reply ขณะ conversation อยู่ human mode | §12.1, §37.5 | D05 | **I1** | agent takeover race |
| INV-11 | Conversation status กับ mode ต้องแยกจากกัน | §12.2 | D05 | **I2** | ชื่อ/สถานะซ้อน |
| INV-12 | Handover ต้องมี state/audit และ AI ต้องหยุด | §13.2–13.4 | D05 | **I2** | transition table ไม่ครบ |
| INV-13 | AI output เป็น Lead/Action ได้เมื่อผ่าน schema + authorization | §20.5, §37.6 | D05, D06, D08 | **I1** | model-injected fields |
| INV-14 | Document version active ได้เมื่อ ingestion สำเร็จทั้งหมด; เก็บ last successful version | §15.2, §18.1, §37.7 | D07 | **I1** | atomic promotion/failure |
| INV-15 | RAG query ต้องมี tenant + bot/KB scope และ filter ใน query เดียว | §17.3, §37.2 | D07 | **I1** | cross-tenant/cross-bot |
| INV-16 | ห้าม query embedding ข้าม profile | §17.2, §37.8 | D07 | **I1** | mixed model vectors |
| INV-17 | Retrieved content เป็น untrusted data และ override system policy ไม่ได้ | §20.2 | D07, D08 | **I1** | prompt injection |
| INV-18 | หากหลักฐานไม่พอ ต้อง no-answer/ถามเพิ่ม/handover ไม่แต่งคำตอบ | §20.3 | D05, D07, D08 | **I1** | groundedness eval |
| INV-19 | Customer API ห้ามคืน secret เต็มหลังบันทึก; secret ห้ามอยู่ใน log/UI | §25.4, §37.9 | D03, D08, D16 | **I1** | secret scan/UI/error |
| INV-20 | Quota commit ต้องมี reservation/atomic check; ledger append-only; counter ไม่ใช่ source of truth | §21.2–21.3, §37.10 | D10 | **I1** | concurrent reserve/commit |
| INV-21 | Downgrade ไม่ลบ customer data อัตโนมัติ | §5.6, §37.11 | D09 | **I1** | entitlement over-limit |
| INV-22 | KYC file ต้องไม่อยู่ใน knowledge storage/permission | §25.5, §37.12 | D12 | **I1** | signed URL/permission |
| INV-23 | Support access ต้องมี purpose/scope/expiry/audit | §37.13 | D13 | **I2** | lifecycle/approver ไม่ครบ |
| INV-24 | Payment status ต้อง verify server-side ไม่เชื่อ frontend callback | §37.14 | D09 | **I1** | forged callback |
| INV-25 | Production release ห้ามข้าม tenant isolation/webhook signature tests | §37.15 | CI/release | **I1** | gate evidence |
| INV-26 | Payment webhook ต้อง signed/idempotent/reconciled | §5.7 | D09 | **I1** | duplicate/payment drift |
| INV-27 | Subscription ต้องแยก canceled ออกจาก expired | §5.5 | D09 | **I1** | state transition |
| INV-28 | Audit ต้อง immutable และมี retention แยก | §25.6 | D12 | **I2** | retention policy ขาด |
| INV-29 | KYC access/download ต้องถูก audit และ signed URL อายุสั้น | §26.5 | D12 | **I1** | download trace |
| INV-30 | AI Tool invocation ต้อง re-authorize ตอน execute | §37.22, §46.1 | D17 | **I1** | expansion only |
| INV-31 | High-risk/Irreversible action ต้อง approval ตาม policy และเก็บ approver/reason/expiry/audit | §37.23 | D17/D15 | **I2** | policy ไม่ครบ |
| INV-32 | Workflow/AI Tool ห้าม arbitrary code/raw SQL/shell/direct DB | §37.24 | D15, D17 | **I1** | sandbox/egress test |
| INV-33 | Usage billing ต้องแยก AI reply/automation/API/provider cost; retry ไม่ทำให้ billable unit ซ้ำ | §37.25 | D09, D10, D15 | **I1** | D-06 billable unit |
| INV-34 | Workflow published version ต้อง immutable และ run ต้อง pin version | §37.16 | D15 | **I1** | expansion only |
| INV-35 | Workflow trigger ต้อง dedup และมี tenant/concurrency/depth/time budget | §37.17 | D15 | **I1** | expansion only |
| INV-36 | Node ที่มี side effect ต้องมี idempotency contract หรือห้าม auto retry/replay | §37.18 | D15 | **I1** | expansion only |
| INV-37 | Delay/wait ต้อง persist state และห้าม sleep worker | §37.19 | D15 | **I1** | expansion only |
| INV-38 | Integration outbound ต้องผ่าน egress/SSRF policy | §37.20 | D16 | **I1** | expansion only |
| INV-39 | Connector credential ห้ามอยู่ใน prompt/event/log/step output/customer API | §37.21 | D16 | **I1** | expansion only |
| INV-40 | Workflow pause หยุด run ใหม่; policy สำหรับ run เดิมต้องระบุ | §43.8 | D15 | **I4** | ยังไม่มี policy |

### 6.2 สรุป Invariants

- **I1 จำนวน 32 รายการ** — เป็นข้อความ normative ที่ใช้เป็น test oracle ได้ทันทีในระดับหลักการ
- **I2 จำนวน 6 รายการ** — ต้องมี policy/decision ก่อน enforce (INV-09, INV-11, INV-12, INV-23, INV-28, INV-31)
- **I3 จำนวน 1 รายการ** — INV-03 เป็นการสรุปจาก tenant+bot rule ให้ครอบคลุมทุก nested resource
- **I4 จำนวน 1 รายการ** — INV-40 ยังไม่มี policy สำหรับ run ที่กำลังทำงานเมื่อ pause

---

## 7. Cross-Domain Dependency Verification

| Domain | Depends on | Dependency type | ความเสี่ยง |
|---|---|---|---|
| D01 Identity & Access | D02 Tenant, D12 Audit | synchronous + audit event | membership/role ambiguity |
| D02 Tenant & Organization | D01 Identity | synchronous | tenant status effects |
| D03 LINE Integration | D04 Bot, D05 Conversation, D14 Event | sync + event | channel/bot routing |
| D04 Bot Management | D03, D07, D08 | sync | KB binding missing |
| D05 Conversation | D03, D04, D06, D07, D08 | sync + event | AI/human race; CRM coupling |
| D06 CRM-lite | D05, D04, D12 | sync + event | missing contact/lead relationships |
| D07 Knowledge & RAG | D08 AI, D05 | sync | KB↔Bot ownership |
| D08 AI Platform | D07, D10, D15–D17 | sync + event | credential ownership; tool boundary |
| D09 Subscription & Billing | D10, D02, D12 | sync + event | active subscription cardinality |
| D10 Usage Metering | D08, D09, D05 | event/async | event taxonomy; reconciliation |
| D11 Notifications | D01, D02, D09, D13 | event | template/preference missing |
| D12 Compliance & Audit | D01, D02, ทุก domain | event + read | retention/legal policy |
| D13 Platform Operations | ทุก domain | JIT read/operate | support grant lifecycle |
| D14 Event Platform | ทุก producer/consumer | async | internal vs customer event boundary |
| D15 Automation | D14, D16, D17, D09/D10 | async | expansion only; large scope |
| D16 Integration | D15/D17, D08, external | sync/async | credential/egress |
| D17 AI Tool Governance | D08, D15/D16, D09/D10 | sync | approval contract |

### 7.1 Dependency Cycles ที่ต้องจัดการ

1. **Conversation → AI → Tool → Automation → Event → Conversation** — ต้องใช้ event/outbox และหลีกเลี่ยง synchronous call กลับ
2. **Subscription/Billing ↔ Usage Metering** — entitlement ต้องอ่าน usage และ usage ต้องอัปเดต billing; ต้องมี contract/read model
3. **Conversation ↔ CRM-lite** — AI สร้าง lead และ CRM ถูกใช้ตอน handover; ต้องแยก ownership
4. **Knowledge ↔ AI** — embedding ใช้ AI provider และ retrieval ใช้ AI gateway; ต้องแยก embedding profile/usage

### 7.2 Ownership Violations ที่ต้องระวัง

- Automation ต้องไม่ถือ LINE message, contact, invoice, payment หรือ credential (§43.1) — ข้อความระบุถูกต้อง แต่ entity catalogue ยังไม่แสดง ownership ชัด
- AI Platform ถือ credential แต่ D-04 อาจให้ tenant ถือ BYOK — ownership ยังไม่นิ่ง
- Usage Metering ถือ ledger แต่ Billing อาจมี ledger ของตัวเอง — ต้องกำหนด source of truth
- Compliance/Audit ต้องอ่านข้อมูลจาก domain อื่น แต่ไม่มี read-only contract/retention scope
- Platform Operations ต้องเข้าถึงข้าม tenant ผ่าน Support Grant แต่ grant model ยังไม่ครบ

---

## 8. สิ่งที่ยืนยันได้และยังยืนยันไม่ได้

### 8.1 ยืนยันได้ในระดับตัวบท

- มี **17 domain candidates** พร้อม responsibility และ module boundary
- มี **114 entities** ที่ถูกตั้งชื่อและจัดกลุ่ม
- มี **37 entities** ที่ปรากฏใน ERD
- มี **38 relationships** ที่ระบุใน ERD (Core 22 + Expansion 16)
- มี **32 invariants** ที่เป็น explicit normative และใช้เป็น test oracle ได้
- หลักการ tenant isolation, webhook signature, idempotency, human handover, RAG scoping, secret handling และ quota ledger มีความชัดเจนเพียงพอเป็น architectural direction

### 8.2 ยืนยันได้บางส่วน (Conditional)

- **10 domains C2** — ใช้เป็นกรอบออกแบบได้ แต่ต้องแก้ cardinality/state/field gaps
- **29 entity groups** — มี field/relationship บางส่วน แต่ยังไม่ครบสำหรับ migration
- **6 invariants I2** — ต้องมี policy/decision ก่อน enforce
- **Role model, credential model, subscription cardinality, KB↔Bot ownership** — มีทิศทางแต่ยังไม่ canonical

### 8.3 ยังยืนยันไม่ได้

- **4 domains C3** — CRM-lite, Notifications, Compliance/Audit, Platform Operations
- **77 entities** ที่ไม่อยู่ใน ERD
- **20 relationships** ที่สำคัญแต่ไม่ถูก model
- **7 entities** ที่ถูกอ้างแต่ไม่มีใน catalogue
- **Entity conflicts 9 รายการ** — duplicate/competing definitions
- **INV-40** — ยังไม่มี policy สำหรับ run ที่กำลังทำงานเมื่อ pause
- **D-01..D-28** — ยังไม่มีหลักฐานการอนุมัติ; D-16..D-24 และ D-26..D-28 เป็น Proposed/LATER; D-25 ใช้ `Open` ใน source และยังไม่ normalize

---

## 9. ข้อเสนอแนะเพื่อให้ยืนยันได้ครบ

### P0 — ก่อนใช้เป็น Domain Baseline

1. **จัดทำ Canonical Entity Dictionary v0.1** — หนึ่งชื่อต่อหนึ่งแนวคิด พร้อม owner, tenant scope, PK/FK, lifecycle และ source reference
2. **แก้ Entity Conflicts 9 รายการ** — role model, LINE credential, AI credential, bot config/persona, automation trigger duplicate, knowledge chunk owner, knowledge source ERD, subscription cardinality, invoice/payment relationships
3. **เพิ่ม Entity ที่ขาด 7 รายการ** หรือระบุว่าไม่ใช้ใน MVP
4. **จัดทำ Relationship/Cardinality Matrix v0.1** — ครอบคลุม 114 entities และ 20 missing relationships
5. **แก้ ERD ให้ครอบคลุมอย่างน้อยทุก entity ที่มี tenant ownership** — หรือระบุชัดว่า ERD เป็น subset
6. **แปลง 40 invariants เป็น test IDs** — โดยเฉพาะ I2/I4 ที่ต้องมี policy
7. **ให้ PO ตัดสิน D-08 (roles), D-04 (AI keys), D-09 (embedding), D-11 (retention), D-12 (KYC), D-01/02/03 (LINE)**

### P1 — ก่อนเริ่ม Stage 1–2

8. **State machine specification** สำหรับ Conversation/Handover, Subscription, Channel, Document
9. **Permission/Data Access Matrix** ที่ผูกกับ entity/action
10. **Retention/Deletion Matrix** ต่อ entity
11. **AI evaluation dataset และ acceptance criteria**
12. **Source traceability** — requirement ID → section/page → entity/invariant/test

### P2 — ก่อน Paid Launch

13. **Billing/usage reconciliation contract**
14. **Support Grant/Approval/SoD policy**
15. **Load/restore/security test evidence**
16. **Expansion domain review** (Automation/Integration/AI Tools) หลัง Core เสถียร

---

## 10. บทสรุป

การตรวจนี้ยืนยันว่า Blueprint มี **domain map ที่กว้างและ invariant set ที่มีคุณค่า** แต่ยังไม่สามารถยืนยันเป็น **Domain Architecture Baseline** ได้ เพราะ:

- ไม่มี domain ใดถึงระดับ C1
- 10 domains ยังเป็น C2 — ต้องแก้ cardinality/state/field gaps
- 4 domains ยังเป็น C3 — ยังใช้เป็น domain contract ไม่ได้
- 3 domains เป็น C4 — Automation/Integration/AI Tools ยังเป็น expansion only
- 77 entities ไม่มี relationship ใน ERD
- 20 relationships สำคัญยังไม่ถูก model
- 9 entity conflicts ยังไม่ถูกแก้
- 7 entities ยังขาด
- 2 invariants (I3/I4) ยังไม่พร้อม enforce เป็น test oracle โดยตรง

**ข้อสรุปเชิงปฏิบัติ:** ใช้รายงานนี้เป็น **working verification checklist** สำหรับทีมสถาปัตยกรรมและ Product Owner ในการปิดช่องว่างก่อนออก Domain Baseline ฉบับจริง โดยยังไม่ถือว่ามีการอนุมัติ domain, entity, relationship หรือ invariant ใด ๆ

**รายงานที่เกี่ยวข้อง:**

- [Architecture Review Report](ARCHITECTURE_REVIEW_REPORT.md)
- [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md)
- [Permission Review Report](PERMISSION_REVIEW_REPORT.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Decision Review Report](DECISION_REVIEW_REPORT.md)

---

## ภาคผนวก A — Entity Count Reconciliation

| กลุ่มตาม §22.1 | จำนวน |
|---|---:|
| Identity and Tenant | 9 |
| Organization and Compliance | 9 |
| LINE and Bot | 8 |
| Conversation and CRM | 13 |
| Knowledge and RAG | 9 |
| AI Platform | 10 |
| Subscription, Billing and Usage | 15 |
| Platform Operations and Event Platform | 9 |
| Automation (unique) | 16 |
| Integration | 10 |
| AI Tool Governance | 6 |
| **รวม** | **114** |

> หมายเหตุ: Automation มี 17 บรรทัดใน catalogue เพราะ `automation_triggers` ระบุซ้ำ; นับ unique ได้ 16

## ภาคผนวก B — Source References

- §3.1 Actors, §3.2 Tenant/Workspace
- §7.3 Module Boundary Catalogue
- §8 Tenant Isolation and Authorization
- §9–10 LINE Integration/Webhook
- §11–14 Bot, Conversation, Handover, CRM-lite
- §15–18 Knowledge Base/RAG
- §19–21 AI Platform/Safety/Cost
- §22 Core Data Model
- §25–26 Security/Privacy
- §37 Important Implementation Invariants
- §42–53 Automation/Integration Expansion
- Appendices A–C

---

**สถานะการยืนยัน:** เสร็จสมบูรณ์ในระดับเอกสาร ไม่มีการอนุมัติ Domain/Entity/Relationship/Invariant, ไม่มีการ implement code และไม่มีการ freeze baseline
