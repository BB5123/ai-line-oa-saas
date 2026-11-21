# Permission Catalog Verification — AI LINE OA SaaS

> **สถานะเอกสาร:** รายงานตรวจสอบ Permission Catalog — ไม่ใช่ Permission Baseline และไม่ใช่การอนุมัติ Actor/Role/Permission/Scope  
> **แหล่งหลัก:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md) §§3, 8, 23.4, 24.4, 25, 37, 43.14, 49.3, 50.2  
> **อ้างอิง baseline:** [Domain Baseline v1.0](DOMAIN_BASELINE.md) (`DB-1.0`)  
> **Baseline ที่อนุมัติแล้ว:** [Permission Baseline v1.0](PERMISSION_BASELINE.md) — รายงานนี้เป็นผลตรวจก่อนการอนุมัติ  
> **วันที่ตรวจ:** 21 พฤศจิกายน 2026  
> **ข้อจำกัด:** ตรวจจากตัวบท Blueprint เท่านั้น ไม่ได้ตรวจโค้ดหรือรัน authorization tests

---

## 1. ผลการตรวจโดยสรุป

Permission Catalog ใน Blueprint มี **โครงข่ายของ Actors, Roles, Permission Keys และ Scope หลายชั้น** แต่ยังไม่ใช่ Core Permission Catalog ที่ใช้ implement ได้จริง เนื่องจาก:

- Actor และ Role ถูกตั้งชื่อครบในระดับแนวคิด แต่ **ไม่มี role-to-permission mapping** สำหรับ Core
- Permission Keys ที่มีอยู่ **35 keys เป็นของ Expansion ทั้งหมด** (Automation/Integration/AI Tools) และ **ไม่มี Core permission key เลย**
- §23.4 มี 16 operations (Core + Expansion) แต่เป็น high-level matrix ที่มี **30 จาก 80 ช่อง (37.5%) เป็นคำที่ไม่ใช่ Yes/No**
- Scope ถูกกล่าวถึงหลายแบบ แต่ **ไม่มี canonical scope taxonomy หรือ resolver ที่ผูกกับ resource/action**
- Platform roles ทั้ง 4 ไม่มี action matrix; Support JIT ยังไม่มี lifecycle
- ไม่มี per-endpoint permission mapping และไม่มี test traceability

| ตัวชี้วัด | ผลที่ตรวจพบ |
|---|---:|
| Actors | **10** |
| Tenant roles | **5** (Owner, Tenant Admin, Bot Manager, Agent, Viewer/Analyst) |
| Platform roles | **4** (Super Admin, Operations, Finance, Support) |
| Permission keys ที่มีชื่อ | **35** (30 catalog rows + 5 platform-only examples) |
| Core permission keys | **0** |
| Expansion permission keys | **35** |
| Operations ใน §23.4 | **16** (Core + Expansion) |
| Matrix cells | **80** |
| Matrix cells ที่ไม่ใช่ Yes/No | **30 (37.5%)** |
| Core roles ที่มี explicit key mapping | **0** |
| Scope concepts ที่ตรวจ | **8** |
| Core domains ที่ยังไม่มี permission keys | **10/10 approved domains** |

**ข้อสรุป:** ใช้ §43.14 เป็น **Expansion Permission Catalog draft** ได้ แต่ยังใช้เป็น **Core Permission Catalog** ไม่ได้ จนกว่าจะสร้าง Core keys, role mapping, platform matrix, scope resolver และ test matrix

---

## 2. ระดับการยืนยัน

### 2.1 Actor

| ระดับ | ความหมาย |
|---|---|
| **A1 — Defined** | บทบาท/ขอบเขตชัดและไม่ขัดกับส่วนอื่น |
| **A2 — Partial** | มีชื่อและหน้าที่ แต่ action/scope ยังไม่ครบ |
| **A3 — Ambiguous** | มีชื่อซ้ำ/รวม role หรือไม่มี action matrix |

### 2.2 Role

| ระดับ | ความหมาย |
|---|---|
| **R1 — Mapped** | มี permission key/action mapping ครบ |
| **R2 — Named only** | มีชื่อ role และคำอธิบาย แต่ไม่มี mapping |
| **R3 — Missing/conflicting** | role ไม่ชัด ขาด หรือขัดกับ actor อื่น |

### 2.3 Permission

| ระดับ | ความหมาย |
|---|---|
| **P1 — Defined** | มี key, resource/action, scope และ default grant |
| **P2 — Key only** | มี key แต่ scope/default/endpoint ยังไม่ครบ |
| **P3 — Missing** | ต้องมีแต่ไม่มี key |

### 2.4 Scope

| ระดับ | ความหมาย |
|---|---|
| **S1 — Canonical** | มีนิยาม/enum/resolver ชัด |
| **S2 — Described** | มีคำอธิบายแต่ไม่มี resolver |
| **S3 — Missing** | ไม่มีนิยาม |

---

## 3. Actor Verification

| ID | Actor | ประเภท | Source | สถานะ | ช่องว่าง |
|---|---|---|---|---|---|
| ACT-01 | Platform Super Admin | Platform | §3.1 | **A2** | “Global administration แบบจำกัด” ไม่มี action/resource matrix; ไม่มี break-glass policy |
| ACT-02 | Platform Operations | Platform | §3.1 | **A2** | ดูแล Tenant/Queue/Provider/Incident แต่ไม่มี operation matrix หรือ scope |
| ACT-03 | Platform Finance | Platform | §3.1 | **A2** | Billing scope แต่ไม่ระบุว่าเห็น tenant/PII/payment detail ได้แค่ไหน |
| ACT-04 | Platform Support | Platform | §3.1, §49.3 | **A2** | JIT/purpose/scope/expiry/audit มีหลักการ แต่ไม่มี grant lifecycle/approver/revoke |
| ACT-05 | Tenant Owner | Tenant | §3.1 | **A2** | เป็นเจ้าของ Workspace แต่ไม่มีการแบ่ง permission ระดับ action; Owner ไม่ได้แปลว่าอ่าน secret ได้ |
| ACT-06 | Tenant Admin | Tenant | §3.1 | **A2** | “ตามสิทธิ์” และ “Restricted/Configurable” ไม่มี key mapping |
| ACT-07 | Bot Manager | Tenant | §3.1, §23.4 | **A2** | “เฉพาะ Bot ที่ได้รับมอบหมาย” แต่ไม่มี assignment model/revocation |
| ACT-08 | Agent/Staff | Tenant | §3.1, §23.4 | **A3** | “Assigned/Team” แต่ไม่มี team membership/assignment model |
| ACT-09 | Analyst/Viewer | Tenant | §3.1, §23.4 | **A3** | Actor รวม Analyst/Viewer; §23.4 ใช้ Viewer; Analyst ปรากฏเฉพาะ LATER usage |
| ACT-10 | LINE End User | External | §3.1–3.2 | **A1** | Channel-scoped LINE User ID; ไม่ใช่ Dashboard User; สิทธิ์จำกัดตาม conversation |

**สรุป Actor:** 10 actors มีชื่อครบ แต่มีเพียง LINE End User ที่ A1; ที่เหลือ A2/A3 เพราะขาด action/scope mapping

---

## 4. Role Verification

### 4.1 Tenant Roles (5)

| Role | Source | สิทธิ์ที่ถูกกล่าวถึง | Permission keys | Scope | สถานะ |
|---|---|---|---:|---|---|
| Owner | §3.1, §23.4 | members, LINE, Bot, Plan, Billing | 0 | Tenant-wide (โดยปริยาย) | **R2** |
| Tenant Admin | §3.1, §23.4 | Bot, Knowledge, Members ตามสิทธิ์ | 0 | Tenant + restricted | **R2** |
| Bot Manager | §3.1, §23.4 | Bot/Knowledge เฉพาะที่ได้รับมอบหมาย | 0 | Assigned Bot | **R2** |
| Agent | §3.1, §23.4 | Inbox/Conversation/Lead | 0 | Assigned/Team | **R3** |
| Viewer/Analyst | §3.1, §23.4 | Read-only ตาม scope | 0 | Read-only | **R3** |

### 4.2 Platform Roles (4)

| Role | Source | Matrix | JIT | สถานะ |
|---|---|---|---|---|
| Platform Super Admin | §3.1 | ไม่มี | ไม่มี break-glass policy | **R2** |
| Platform Operations | §3.1 | ไม่มี | ไม่มี | **R2** |
| Platform Finance | §3.1 | ไม่มี | ไม่มี | **R2** |
| Platform Support | §3.1, §49.3 | ไม่มี | มีหลักการ แต่ไม่มี lifecycle | **R2/R3** |

### 4.3 Role Model Issues

1. **Role cardinality ไม่ชัด** — `tenant_memberships.role_id` vs `membership_roles` M:N (§22.1–22.2); D-08 ยังไม่ approve
2. **Platform roles ไม่ถูก model แยกจาก tenant roles** — ไม่มี platform membership/role table
3. **ไม่มี role hierarchy/precedence** — Owner > Admin > Manager > Agent > Viewer หรือไม่ ไม่ระบุ
4. **ไม่มี custom role policy** — D-08 กล่าวถึง Custom Scope แต่ไม่มีข้อกำหนด
5. **Analyst/Viewer รวมกัน** — ทำให้ read-only scope และ usage visibility ไม่ชัด
6. **ไม่มี separation of duties** สำหรับ role change/approval

---

## 5. Permission Key Inventory

### 5.1 Expansion Permission Keys (35)

§43.14 มี 35 keys แบ่งเป็น 4 กลุ่ม:

| กลุ่ม | จำนวน | ตัวอย่าง keys | สถานะ |
|---|---:|---|---|
| Workflow | 10 | `automation.workflow.view/create/update/delete_draft/validate/publish/pause/archive/execute`, `automation.trigger.manage` | **P2** — มี key/คำอธิบาย/default grant แต่ scope ยังขึ้นกับ model ที่ยังไม่ approve |
| Execution | 8 | `automation.execution.view/inspect_sensitive/retry/resume/replay/cancel`, `automation.approval.view/decide` | **P2** — มี key และ scope บางส่วน; approval policy ยังไม่ approve |
| Integration & Tool | 12 | `integration.connector.view`, `integration.connection.*`, `integration.webhook.manage`, `integration.delivery.*`, `ai_tools.*`, `usage.automation.view` | **P2** — มี key แต่ connector/connection model ยังไม่ approve |
| Platform-only | 5 | `platform.connector.publish/revoke`, `platform.ai_tool.manage`, `platform.automation.template.publish`, `platform.execution.support.inspect` | **P2** — เป็น examples ไม่ใช่ catalog ครบ; ไม่มี role mapping |

**ข้อสังเกต:** ทั้ง 35 keys เป็น Expansion/LATER; ไม่มี key ใดเป็น Core

### 5.2 Core Permission Keys (0)

§23.4 มี 16 operations (Core + Expansion) แต่ไม่มี permission key:

| # | Operation | Roles ที่เกี่ยวข้อง | ปัญหา |
|---:|---|---|---|
| 1 | Manage Subscription | Owner, Admin | “Optional” ไม่ใช่ grant ที่ enforce ได้ |
| 2 | Connect/Disconnect LINE | Owner, Admin | “Configurable” ไม่มี policy |
| 3 | Create/Publish Bot | Owner, Admin, Bot Manager | Create กับ Publish รวมกัน; scope ไม่ชัด |
| 4 | Manage Knowledge | Owner, Admin, Bot Manager, Viewer | “Scoped/Read-only if allowed” |
| 5 | View Inbox | Owner, Admin, Bot Manager, Agent, Viewer | “Optional/Assigned/Team” |
| 6 | Reply Conversation | Owner, Admin, Agent | “Assigned/Team” |
| 7 | Pause/Resume AI | Owner, Admin, Bot Manager, Agent | “Scoped/Limited” |
| 8 | View Usage | Owner, Admin, Bot Manager, Viewer | “Optional/Read-only” |
| 9 | Export Leads | Owner, Admin, Bot Manager, Agent | “Scoped/Permission-based” |
| 10 | Create/Edit Workflow | Owner, Admin, Bot Manager | Expansion operation ใน Core matrix |
| 11 | Publish Workflow | Owner, Admin, Bot Manager | “Configurable/Explicitly Granted” |
| 12 | View Execution History | Owner, Admin, Bot Manager, Agent, Viewer | “Scoped/Optional” |
| 13 | Retry/Resume/Cancel Run | Owner, Admin, Bot Manager | รวม 3 actions ในแถวเดียว |
| 14 | Manage Integration Connections | Owner, Admin, Bot Manager | “Configurable/No by default” |
| 15 | Approve High-risk Tool Action | Owner, Admin, Agent | “Based on policy/Explicitly Assigned” |
| 16 | Manage Members | Owner, Admin | “Restricted” |

**Operations ที่ขาด keys อย่างน้อย:**
- Tenant/member: view/invite/update/remove/role-change
- LINE channel: view/connect/disconnect/rotate/test/provision
- Bot: view/create/update/delete/publish/rollback/pause
- Knowledge: view/upload/reprocess/delete
- Conversation: view/reply/assign/handover/pause-ai/resume-ai/resolve
- Billing: view/manage/invoice/payment/refund
- Usage: view/export
- Compliance: KYC view/approve, audit view
- Support: grant request/approve/revoke
- Event: view/replay/DLQ

### 5.3 Key Naming Issues

| # | ปัญหา | หลักฐาน | ผลกระทบ |
|---|---|---|---|
| KN-01 | `execution.inspect_sensitive` vs `automation.execution.inspect_sensitive` | §43.14 rule 3 vs catalog row | key ไม่ canonical |
| KN-02 | `automation.workflow.execute` ไม่แยก manual run กับ scheduled run | §43.14 | scope/approval ไม่ชัด |
| KN-03 | `automation.approval.decide` รวม approve/reject | §43.14 | audit/SoD แยกไม่ได้ |
| KN-04 | `integration.delivery.redeliver` ไม่มี rate/idempotency scope ใน key | §43.14 | replay abuse |
| KN-05 | `ai_tools.policy.manage` ไม่แยก tenant policy กับ platform ceiling | §43.14 | ไม่ชัดว่า tenant แก้ risk baseline ได้แค่ไหนภายใน platform ceiling |
| KN-06 | `usage.automation.view` เป็น key เดียวสำหรับ usage ทั้งหมด | §43.14 | ขาด usage view/export แยก |

---

## 6. Scope Verification

### 6.1 Scope Types ที่พบ

| Scope | นิยามใน Blueprint | ระดับ | ช่องว่าง |
|---|---|---|---|
| Platform/global | Platform staff scope | **S2** | ไม่มี platform role matrix |
| Tenant | Server-resolved tenant context | **S1** | ชัดในหลักการ; resolver ต้องผูกกับ membership |
| Bot | Resource ที่ผูก Bot ต้องตรวจ tenant + bot | **S2** | ไม่มี Bot assignment model |
| Channel | LINE Channel ภายใต้ Tenant | **S2** | ไม่มี channel-scoped permission key |
| Team | Agent “Assigned/Team” | **S3** | ไม่มี team entity/model |
| Assignment/resource | Policy ต่อ resource | **S2** | ไม่มี scope enum |
| Support JIT | purpose/ticket/resource/expiry/approval | **S2** | ไม่มี lifecycle/approver/revoke |
| Export field/row | Export ตาม field ที่มีสิทธิ์ | **S2** | ไม่มี field-level policy |

### 6.2 Scope Resolver ที่ต้องมี

ทุก request ต้อง resolve ตามลำดับ:

1. Authentication → User
2. Membership → Tenant + Role
3. Resource Relationship → Tenant/Bot/Channel/Team/Assignment
4. Permission Key → Action
5. Entitlement → Plan/Quota
6. State Guard → Resource State
7. Sensitive Class → Inspect/Export/Approval
8. Audit Context → Request/Correlation ID

Blueprint กล่าวถึงองค์ประกอบเหล่านี้แยกกัน (§§8.1–8.2, 23.1, 37) แต่ไม่มี **single resolver contract** หรือ pseudocode

### 6.3 Scope Gaps

- ไม่มี canonical scope enum (`platform`, `tenant`, `bot`, `channel`, `team`, `assigned`, `grant`)
- ไม่มี team entity ใน Domain Baseline (Agent scope อ้าง Team แต่ไม่มี entity)
- ไม่มี support grant lifecycle (requester/approver/revoke)
- ไม่มี export field/row scope
- ไม่มี platform content vs metadata scope
- ไม่มี scope สำหรับ `inspect_sensitive` ที่แยกจาก view
- ไม่มี scope สำหรับ connector/connection assignment

---

## 7. Resource/Action Coverage

เทียบกับ 10 approved Core domains ใน `DB-1.0`:

| Domain | Actions ที่ต้องมี key | มี Core key? | มี matrix? | สถานะ |
|---|---|---|---|---|
| D01 Identity & Access | member view/invite/update/remove/role-change | ไม่มี | มีเฉพาะ “Manage Members” | **P3** |
| D02 Tenant & Organization | settings view/update; status manage | ไม่มี | ไม่มี | **P3** |
| D03 LINE Integration | channel view/connect/disconnect/rotate/test/provision | ไม่มี | มีเฉพาะ Connect/Disconnect | **P3** |
| D04 Bot Management | bot view/create/update/delete/publish/rollback/pause | ไม่มี | มี Create/Publish รวมกัน | **P3** |
| D05 Conversation & Handover | conversation view/reply/assign/handover/pause/resume/resolve | ไม่มี | มี View/Reply/Pause | **P3** |
| D07 Knowledge Base & RAG | knowledge view/upload/reprocess/delete/export | ไม่มี | มี Manage Knowledge | **P3** |
| D08 AI Platform | provider/model/key/routing view/manage | ไม่มี | ไม่มี | **P3** |
| D09 Subscription & Billing | subscription view/manage; invoice/payment/refund | ไม่มี | มี Manage Subscription | **P3** |
| D10 Usage Metering | usage view/export | ไม่มี | มี View Usage | **P3** |
| D14 Event Platform | event view/replay/DLQ | ไม่มี | ไม่มี | **P3** |

**สรุป:** ทั้ง 10 approved domains ยังไม่มี Core permission key ที่ enforce ได้; §23.4 เป็นเพียง intent matrix

---

## 8. Findings

### PC-01 — Core Permission Catalog ไม่มีอยู่จริง
- **Severity:** Critical
- **Source:** §§3, 8.2, 23.4, 43.14
- **Problem:** ไม่มี Core permission keys; §23.4 เป็น high-level operations ที่ใช้คำกำกวม; §43.14 เป็น Expansion keys
- **Impact:** Backend/object authorization ไม่สามารถ implement หรือทดสอบได้ตรงกัน
- **Recommendation:** สร้าง Core Permission Catalog v0.1 ที่มี key, resource/action, scope และ default grant
- **Affected docs:** Permission Catalog, Data Access, Security Gap, Test Plan
- **Required tests:** ทุก key มี positive/negative test; direct API/object checks
- **Approval:** PO approval required สำหรับ grants/scope

### PC-02 — Role-to-Permission Mapping ไม่มี
- **Severity:** Critical
- **Source:** §§3.1, 22.1–22.2, 23.4, D-08
- **Problem:** 5 tenant roles และ 4 platform roles ไม่มี mapping ไปยัง permission keys; role cardinality ยังไม่ชัด
- **Impact:** สิทธิ์ขึ้นกับ interpretation ของแต่ละทีม; role escalation/least privilege ทดสอบไม่ได้
- **Recommendation:** กำหนด role catalog + mapping matrix; แยก platform role จาก tenant role; ตัดสิน D-08
- **Affected docs:** Permission Catalog, Data Access, Domain Baseline, Decision Review
- **Required tests:** role grant/deny/revoke; multi-tenant; platform vs tenant
- **Approval:** PO approval required (D-08)

### PC-03 — Platform Actor Matrix ไม่มี
- **Severity:** High
- **Source:** §§3.1, 4.2, 24.3, 43.14, 49.3
- **Problem:** Platform Super Admin/Operations/Finance/Support ไม่มี action/resource matrix; §23.4 ไม่มี platform roles; §43.14 มีเพียง platform-only examples
- **Impact:** backoffice bypass, owner ไม่ชัด, support access กว้างเกิน
- **Recommendation:** สร้าง Platform Permission Catalog และ matrix แยกจาก tenant
- **Affected docs:** Permission Catalog, Data Access, Security Gap, Decision Review
- **Required tests:** platform actor × resource/action; support JIT expiry/revoke; finance access; super admin limits

### PC-04 — Scope Taxonomy/Resolver ไม่มี
- **Severity:** High
- **Source:** §§8.1–8.2, 23.1, 37
- **Problem:** ไม่มี canonical scope enum/resolver; Team scope ไม่มี entity; support JIT/export/inspect scope ไม่ครบ
- **Impact:** same-tenant IDOR; list/search/export scope ไม่ตรงกับ object scope
- **Recommendation:** กำหนด scope enum + resolver contract + list/search/export equivalence
- **Affected docs:** Permission Catalog, Data Access, Domain Baseline, Test Plan
- **Required tests:** scope mismatch; team/assignment; export/download; support grant
- **Approval:** PO approval for business scope

### PC-05 — §23.4 ไม่สามารถ enforce ได้
- **Severity:** High
- **Source:** §23.4
- **Problem:** 30/80 cells (37.5%) เป็น Optional/Configurable/Scoped/Limited/Permission-based/Assigned/Team/Restricted/Read-only/Based on policy; 16 operations รวมหลาย action
- **Impact:** ไม่มี test oracle; สิทธิ์เปลี่ยนตาม interpretation
- **Recommendation:** แตก operation เป็น action, เปลี่ยนทุก cell เป็น grant/deny/scope ที่ชัด
- **Affected docs:** Permission Catalog, Data Access, Test Plan
- **Required tests:** table-driven operation×role×scope×state

### PC-06 — Core Identity/Tenant Keys ขาด
- **Severity:** High
- **Source:** §§3.2, 23.3–23.4
- **Problem:** ไม่มี keys สำหรับ member invite/update/remove/role-change, tenant settings, tenant status
- **Impact:** สิทธิ์จัดการสมาชิก/tenant ไม่ชัด; privilege escalation
- **Recommendation:** เพิ่ม keys `tenant.member.*`, `tenant.settings.*`, `tenant.status.*` (proposed)
- **Affected docs:** Permission Catalog, Data Access
- **Required tests:** self-promotion; last-owner protection; role change; tenant closure

### PC-07 — LINE/Bot Keys ขาด
- **Severity:** High
- **Source:** §§9–11, 23.3–23.4
- **Problem:** ไม่มี keys สำหรับ connect/disconnect/rotate/test/provision; bot create/update/delete/publish/rollback/pause
- **Impact:** secret/connection lifecycle และ bot publish ไม่มี authorization contract
- **Recommendation:** เพิ่ม `line.channel.*`, `bot.*` keys; แยก publish/rollback/pause
- **Affected docs:** Permission Catalog, Data Access, Security Gap
- **Required tests:** connect/rotate/revoke; bot publish; secret not exposed

### PC-08 — Conversation/Handover Keys ขาด
- **Severity:** High
- **Source:** §§12–13, 23.4
- **Problem:** มีเพียง View Inbox/Reply/Pause; ไม่มี assign/handover/resume/resolve/internal note
- **Impact:** Agent scope/assignment และ AI/human control ไม่มี authorization contract
- **Recommendation:** เพิ่ม `conversation.view/reply/assign/handover/pause_ai/resume_ai/resolve/note` keys
- **Affected docs:** Permission Catalog, Data Access, Security Gap
- **Required tests:** assigned/team scope; handover; pause/resume; audit

### PC-09 — Knowledge/RAG Keys ขาด
- **Severity:** High
- **Source:** §§15–18, 23.4
- **Problem:** มีเพียง Manage Knowledge; ไม่มี view/upload/reprocess/delete/export หรือ citation inspect
- **Impact:** knowledge access/deletion/export ไม่มี permission contract
- **Recommendation:** เพิ่ม `knowledge.*` keys; ผูกกับ KB/Bot scope
- **Affected docs:** Permission Catalog, Data Access
- **Required tests:** cross-KB/cross-bot; delete/reprocess; export

### PC-10 — Billing/Usage/Export Keys ขาด
- **Severity:** High
- **Source:** §§5, 14.3, 21, 23.4
- **Problem:** ไม่มี keys สำหรับ invoice/payment/refund, usage export, lead export field/row
- **Impact:** การเงินและ export ไม่มี least privilege/audit
- **Recommendation:** เพิ่ม `billing.*`, `usage.export`, `crm.lead.export` keys พร้อม field scope
- **Affected docs:** Permission Catalog, Data Access, Decision Review
- **Required tests:** unauthorized export; refund; invoice access; field-level export

### PC-11 — Compliance/Audit/Support Keys ขาด
- **Severity:** High
- **Source:** §§25–26, 37, 49.3
- **Problem:** ไม่มี KYC/audit/privacy/support grant keys; Support JIT เป็น principle
- **Impact:** sensitive data access และ support access ไม่มี authorization contract
- **Recommendation:** เพิ่ม `compliance.*`, `audit.*`, `support.grant.*` keys และ lifecycle
- **Affected docs:** Permission Catalog, Data Access, Security Gap, Decision Review
- **Required tests:** KYC view/download; audit read; support grant expiry/revoke

### PC-12 — Approval/SoD Keys ขาดสำหรับ Core
- **Severity:** High
- **Source:** §§20.5, 25, 37, 43.14
- **Problem:** มีเพียง `automation.approval.*`; ไม่มี Core approval keys หรือ approver policy
- **Impact:** high-risk action ใน Core ไม่มี SoD
- **Recommendation:** กำหนด Core approval keys/policy; ผูกกับ risk tier
- **Affected docs:** Permission Catalog, Data Access, Security Gap, Decision Review
- **Required tests:** requester≠approver; expired approver; concurrent decision; audit

### PC-13 — Key Naming ไม่ Canonical
- **Severity:** Medium
- **Source:** §43.14
- **Problem:** `execution.view`/`execution.inspect_sensitive` vs `automation.execution.*`; approve/reject รวม; usage key เดียว
- **Impact:** implementation/test สับสน
- **Recommendation:** กำหนด naming convention และ normalize keys
- **Affected docs:** Permission Catalog, API contract
- **Required tests:** key registry lint; duplicate/alias detection

### PC-14 — Test Traceability ไม่มี
- **Severity:** High
- **Source:** §§29.2, 50.2
- **Problem:** ไม่มี mapping permission key → endpoint → positive/negative test
- **Impact:** ไม่สามารถพิสูจน์ coverage ได้
- **Recommendation:** สร้าง traceability matrix
- **Affected docs:** Permission Catalog, Test Plan, Security Gap
- **Required tests:** every key has at least one positive and one negative test

---

### 8.1 Approval Requirements

- การกำหนด/เปลี่ยน Actor, Role, Grant, Scope และ Approval Policy ต้องได้รับอนุมัติจาก Product Owner
- การตั้งชื่อ key, การทำ registry และการ mapping test เป็นข้อเสนอทางเทคนิคได้ แต่ไม่มีผลเป็นการอนุมัติสิทธิ์
- Expansion permission keys ทั้ง 35 รายการยังอยู่ภายใต้ D-16..D-28 และยังไม่ถือว่าอนุมัติ
- การนำ key ไปใช้ใน API ต้องผ่าน Permission Baseline และ Data Access Baseline แยกต่างหาก

## 9. สิ่งที่ยืนยันได้ / ไม่ได้

### 9.1 ยืนยันได้ในระดับตัวบท

- มี 10 actors พร้อมชื่อและหน้าที่
- มี 5 tenant roles และ 4 platform roles
- มี 35 expansion permission keys พร้อมคำอธิบาย/default grant
- มี 16 operations ใน §23.4 (Core + Expansion)
- มีหลักการ Tenant/Platform/Bot/Team/Support JIT/Export scope
- มีหลักการ backend/object authorization และ UI ไม่ใช่ authorization

### 9.2 ยืนยันได้บางส่วน

- Expansion keys (P2) — มี key/scope แต่ยังขึ้นกับ D-16..D-28
- Role names — มีชื่อ แต่ไม่มี mapping
- §23.4 matrix — ใช้เป็น intent ได้ แต่ไม่ใช่ enforcement contract
- Scope concepts — มีคำอธิบาย แต่ไม่มี resolver

### 9.3 ยังยืนยันไม่ได้

- Core Permission Catalog (0 keys)
- Role-to-permission mapping
- Platform actor matrix
- Canonical scope enum/resolver
- Support JIT lifecycle
- Core approval/SoD
- Per-endpoint authorization
- Permission test coverage

---

## 10. ข้อเสนอแนะ

### P0 — ก่อนทำ Permission Baseline

1. **สร้าง Core Permission Catalog v0.1** — ใช้ namespace `tenant.*`, `line.*`, `bot.*`, `knowledge.*`, `conversation.*`, `billing.*`, `usage.*`, `compliance.*`, `audit.*`, `support.*`, `event.*`
2. **กำหนด Role Catalog + mapping** — 5 tenant roles + 4 platform roles; แยก platform/tenant; ตัดสิน D-08
3. **แปลง §23.4 16 operations เป็น action-level grants** — ทยอยเปลี่ยน 30 non-binary cells เป็น grant/deny/scope
4. **กำหนด Scope enum + resolver contract** — platform/tenant/bot/channel/team/assignment/support-grant/export-field
5. **สร้าง Platform Permission Catalog** — Super Admin/Operations/Finance/Support; JIT lifecycle
6. **กำหนด Core approval/SoD policy** — high-risk action, approver eligibility, expiry

### P1 — ก่อน Stage 1–2

7. **ผูก permission key กับ endpoint/route** — caller class, resource selector, scope, state, entitlement
8. **สร้าง permission test matrix** — positive/negative/IDOR/scope/revoke/race
9. **Normalize key naming** — `automation.execution.*`; approve/reject แยก; usage view/export แยก
10. **กำหนด field-level export/sensitive inspect** — data class + audit

### P2 — ก่อน Paid Launch

11. **Support JIT grant lifecycle** — requester/approver/revoke/expiry
12. **KYC/audit permissions** — D-11/D-12
13. **Billing/usage permissions** — D-05/06/07

---

## 11. บทสรุป

Permission Catalog ปัจจุบันเป็น **Expansion Catalog ที่มีคุณภาพในระดับ proposal** แต่ยังไม่มี **Core Catalog** ที่ใช้ enforce ได้จริง จุดที่ต้องปิดมากที่สุดคือ:

1. Core permission keys (0)
2. Role-to-permission mapping (0)
3. Platform actor matrix (0)
4. Scope resolver (0 canonical)
5. การแปลง 30/80 ambiguous matrix cells
6. Test traceability

**ข้อสรุปเชิงปฏิบัติ:** ใช้รายงานนี้เป็น checklist ในการสร้าง Permission Catalog v0.1 และ Permission Baseline ฉบับจริง โดยยังไม่ถือว่าอนุมัติ actor, role, permission หรือ scope ใด ๆ

---

## ภาคผนวก A — Expansion Permission Key List (35)

**Workflow (10):** `automation.workflow.view`, `automation.workflow.create`, `automation.workflow.update`, `automation.workflow.delete_draft`, `automation.workflow.validate`, `automation.workflow.publish`, `automation.workflow.pause`, `automation.workflow.archive`, `automation.workflow.execute`, `automation.trigger.manage`

**Execution (8):** `automation.execution.view`, `automation.execution.inspect_sensitive`, `automation.execution.retry`, `automation.execution.resume`, `automation.execution.replay`, `automation.execution.cancel`, `automation.approval.view`, `automation.approval.decide`

**Integration & Tool (12):** `integration.connector.view`, `integration.connection.view`, `integration.connection.create`, `integration.connection.authorize`, `integration.connection.test`, `integration.connection.revoke`, `integration.webhook.manage`, `integration.delivery.view`, `integration.delivery.redeliver`, `ai_tools.catalog.view`, `ai_tools.policy.manage`, `usage.automation.view`

**Platform-only (5):** `platform.connector.publish`, `platform.connector.revoke`, `platform.ai_tool.manage`, `platform.automation.template.publish`, `platform.execution.support.inspect`

## ภาคผนวก B — Operations (16) และ Role Columns

Columns: Owner, Tenant Admin, Bot Manager, Agent, Viewer

Rows ตาม §23.4; 30/80 cells เป็น non-binary (37.5%) — ดูรายละเอียดใน §5.2

## ภาคผนวก C — Traceability

- [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)
- [Domain Baseline v1.0](DOMAIN_BASELINE.md)
- [Domain Architecture Verification](DOMAIN_ARCHITECTURE_VERIFICATION.md)
- [Permission Review Report](PERMISSION_REVIEW_REPORT.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Decision Review Report](DECISION_REVIEW_REPORT.md)
