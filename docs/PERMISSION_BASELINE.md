# Permission Baseline v1.0 — AI LINE OA SaaS

> **สถานะเอกสาร:** **APPROVED — Core Permission Baseline**  
> **Baseline ID:** `PB-1.0`  
> **วันที่อนุมัติ:** 21 พฤศจิกายน 2026 (Asia/Bangkok)  
> **อนุมัติโดย:** Product Owner (คำสั่งใน session นี้)  
> **หลักฐานการอนุมัติ:** คำสั่ง "อนุมัติ Permission Baseline (กำหนดสิทธิ์ที่เป็นมาตรฐานกลาง)"  
> **พื้นฐาน:** [Permission Catalog Verification](PERMISSION_CATALOG_VERIFICATION.md), [Domain Baseline v1.0](DOMAIN_BASELINE.md), [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)  
> **ขอบเขต:** Core Permission Baseline สำหรับ 10 approved Core domains; Expansion/Deferred domains ไม่อนุมัติในเอกสารนี้

---

## 1. Approval Record

| รายการ | รายละเอียด |
|---|---|
| Baseline | Permission Baseline v1.0 (`PB-1.0`) |
| ประเภท | Core Permission Baseline |
| ผู้อนุมัติ | Product Owner |
| วันที่ | 2026-11-21 |
| พื้นฐาน | Permission Catalog Verification + Domain Baseline DB-1.0 |
| สิ่งที่อนุมัติ | 57 Core permission keys, 9 roles, 8 scope types, role matrix และ approval/SoD ตาม §6–§8 |
| สิ่งที่ไม่อนุมัติ | Expansion 35 keys, CRM-lite, Notifications, Compliance/KYC, Platform Operations full backoffice, Event Center, custom roles และ D-01..D-28 |
| ผลก่อนหน้า | ไม่มี Permission Baseline อย่างเป็นทางการ |
| การเปลี่ยนแปลง | ต้องผ่าน change control และ approval ใหม่ |

---

## 2. หลักการของ Permission Baseline

1. **Deny by default** — ไม่มีสิทธิ์ใดถูกให้โดยปริยาย; ไม่มี wildcard grant
2. **Backend/Object Authorization** — ทุก request ต้องตรวจที่ backend/object level; UI hiding ไม่ใช่ authorization
3. **Tenant context จาก Server** — tenant มาจาก authentication/membership ไม่ใช่ request body
4. **Scope ต้อง resolve ทุกครั้ง** — tenant/bot/conversation/team/assignment/support grant
5. **Least privilege** — Owner ไม่ได้แปลว่าอ่าน secret หรือ sensitive data ได้
6. **Separation of Duties** — requester ไม่อนุมัติ own high-risk action
7. **Audit** — action ที่กระทบสิทธิ์ ข้อมูล หรือเงิน ต้องมี audit event
8. **Entitlement/State Guard แยกจาก Permission** — plan quota และ resource state ต้องตรวจเพิ่ม
9. **Role เดียวต่อ membership ใน v1.0** — ตาม Domain Baseline A-01
10. **Expansion ไม่ถูกอนุมัติ** — 35 expansion keys ยังเป็น Proposed/LATER

---

## 3. Actor → Role Mapping

| Actor | Role key | ประเภท | Scope หลัก |
|---|---|---|---|
| Platform Super Admin | `platform_super_admin` | Platform | Platform-wide; customer content ต้อง JIT |
| Platform Operations | `platform_operations` | Platform | Operational metadata; queue/provider/incident |
| Platform Finance | `platform_finance` | Platform | Billing/invoice/payment/refund |
| Platform Support | `platform_support` | Platform | Tenant metadata + JIT content inspect |
| Tenant Owner | `owner` | Tenant | Tenant-wide |
| Tenant Admin | `tenant_admin` | Tenant | Tenant-wide ที่ไม่ใช่ Owner-only |
| Bot Manager | `bot_manager` | Tenant | Assigned Bots เท่านั้น |
| Agent/Staff | `agent` | Tenant | Assigned conversations เท่านั้น |
| Analyst/Viewer | `viewer` | Tenant | Read-only ตามที่กำหนด |
| LINE End User | — | External | Channel-scoped; ไม่ใช่ Dashboard User |

> `viewer` รวม Analyst/Viewer ใน v1.0; Analyst แยกเป็น future role  
> Platform roles แยกจาก tenant roles โดยสิ้นเชิง; tenant role ไม่ให้สิทธิ์ platform

---

## 4. Role Catalog

### 4.1 Tenant Roles (5)

| Role | คำอธิบาย | หลักการ |
|---|---|---|
| `owner` | เจ้าของ Workspace | Tenant-wide; จัดการสมาชิก/LINE/Bot/Knowledge/Billing; ไม่มี sensitive inspect โดยปริยาย |
| `tenant_admin` | ผู้ดูแล Workspace | Tenant-wide ยกเว้น Owner-only actions; ไม่สามารถเปลี่ยน/ลบ Owner คนสุดท้าย |
| `bot_manager` | ผู้จัดการ Bot | เฉพาะ Bot ที่ได้รับมอบหมายและ Knowledge/Conversation ที่ผูกกับ Bot นั้น |
| `agent` | เจ้าหน้าที่ตอบแชต | เฉพาะ conversation ที่ assigned; ไม่มี assign/billing/member |
| `viewer` | ผู้ดูรายงาน | Read-only ตาม key ที่อนุญาต; conversation content แบบ sanitized |

### 4.2 Platform Roles (4)

| Role | คำอธิบาย | หลักการ |
|---|---|---|
| `platform_super_admin` | ผู้ดูแลแพลตฟอร์ม | Platform-wide ตาม key; ไม่มี customer content/secret โดยปริยาย |
| `platform_operations` | ดูแล operations | tenant metadata, health, queue, incident; ไม่มี billing |
| `platform_finance` | ดูแลการเงิน | invoice/payment/refund/usage; ไม่มี content |
| `platform_support` | ช่วยลูกค้า | tenant metadata + support grant; content ต้อง JIT |

---

## 5. Scope Model

| Scope | ความหมาย | ใช้กับ |
|---|---|---|
| `tenant` | ทั้ง Workspace | Owner/Admin/Viewer keys |
| `bot` | เฉพาะ Bot ที่ assigned | Bot Manager |
| `conversation` | เฉพาะ conversation ที่ assigned | Agent; Bot Manager ตาม Bot |
| `platform` | Platform-wide | Platform roles |
| `support_grant` | JIT ตาม grant | Platform Support/Operations/Super Admin |
| `sensitive` | ต้อง step-up + reason + audit | `conversation.inspect_sensitive` |
| `export_field` | ต้องกรอง field/row ตามสิทธิ์ | export keys |
| `entitlement_state` | ต้องผ่าน plan/quota/state guard | ทุก mutating action |

**Scope resolver:** Authentication → Membership → Tenant → Resource relationship → Permission key → Entitlement → State → Sensitive class → Audit

---

## 6. Tenant Permission Catalog (39 keys)

### 6.1 ตารางสิทธิ์ Tenant

Legend: `Y` = granted tenant-wide; `S` = scoped (assigned Bot/Conversation); `C` = conditional; `J` = JIT/step-up only; `—` = denied

| ID | Permission key | ความหมาย | Scope | Owner | Admin | Bot Mgr | Agent | Viewer |
|:---|:---|:---|:---|:---:|:---:|:---:|:---:|:---:|
| T-01 | `tenant.member.view` | ดูรายชื่อสมาชิก | tenant | Y | Y | — | — | — |
| T-02 | `tenant.member.invite` | เชิญสมาชิก | tenant | Y | Y | — | — | — |
| T-03 | `tenant.member.update_role` | เปลี่ยน role สมาชิก | tenant | Y | C | — | — | — |
| T-04 | `tenant.member.remove` | ลบสมาชิก | tenant | Y | C | — | — | — |
| T-05 | `tenant.settings.view` | ดูตั้งค่า Workspace | tenant | Y | Y | Y | — | Y |
| T-06 | `tenant.settings.update` | แก้ตั้งค่า Workspace | tenant | Y | Y | — | — | — |
| T-07 | `line.channel.view` | ดูสถานะ LINE Channel | tenant | Y | Y | Y | — | — |
| T-08 | `line.channel.connect` | เชื่อม LINE OA | tenant | Y | Y | — | — | — |
| T-09 | `line.channel.disconnect` | ตัดการเชื่อมต่อ | tenant | Y | Y | — | — | — |
| T-10 | `line.channel.rotate_secret` | หมุน secret | tenant | Y | Y | — | — | — |
| T-11 | `line.channel.test` | ทดสอบ channel/webhook | tenant | Y | Y | — | — | — |
| T-12 | `line.channel.provision_webhook` | ตั้ง/แก้ webhook URL | tenant | Y | Y | — | — | — |
| T-13 | `bot.view` | ดู Bot/Config | tenant/bot | Y | Y | S | — | Y |
| T-14 | `bot.create` | สร้าง Bot | tenant/bot | Y | Y | S | — | — |
| T-15 | `bot.update` | แก้ Bot/Persona draft | tenant/bot | Y | Y | S | — | — |
| T-16 | `bot.delete` | ลบ Bot | tenant/bot | Y | Y | — | — | — |
| T-17 | `bot.publish` | Publish Bot version | tenant/bot | Y | Y | S | — | — |
| T-18 | `bot.rollback` | Rollback Bot version | tenant/bot | Y | Y | S | — | — |
| T-19 | `bot.pause` | Pause Bot | tenant/bot | Y | Y | S | — | — |
| T-20 | `knowledge.view` | ดู Knowledge/Document | tenant/bot | Y | Y | S | — | Y |
| T-21 | `knowledge.upload` | อัปโหลด/เพิ่ม source | tenant/bot | Y | Y | S | — | — |
| T-22 | `knowledge.reprocess` | Reprocess document | tenant/bot | Y | Y | S | — | — |
| T-23 | `knowledge.delete` | ลบ document/source | tenant/bot | Y | Y | S | — | — |
| T-24 | `knowledge.export` | Export knowledge metadata | tenant/bot | Y | Y | — | — | — |
| T-25 | `conversation.view` | ดู conversation/inbox | tenant/conversation | Y | Y | S | S | Y |
| T-26 | `conversation.reply` | ตอบ conversation | tenant/conversation | Y | Y | — | S | — |
| T-27 | `conversation.assign` | Assign conversation | tenant | Y | Y | — | — | — |
| T-28 | `conversation.handover` | รับ/ส่ง handover | tenant/conversation | Y | Y | — | S | — |
| T-29 | `conversation.pause_ai` | Pause AI | tenant/conversation | Y | Y | S | S | — |
| T-30 | `conversation.resume_ai` | Resume AI | tenant/conversation | Y | Y | S | S | — |
| T-31 | `conversation.resolve` | Resolve conversation | tenant/conversation | Y | Y | — | S | — |
| T-32 | `conversation.note` | Internal note | tenant/conversation | Y | Y | S | S | — |
| T-33 | `conversation.inspect_sensitive` | ดู raw/PII/attachment | sensitive | J | J | — | — | — |
| T-34 | `billing.subscription.view` | ดู subscription/plan | tenant | Y | Y | — | — | — |
| T-35 | `billing.subscription.manage` | Upgrade/downgrade/cancel | tenant | Y | — | — | — | — |
| T-36 | `billing.invoice.view` | ดู invoice | tenant | Y | Y | — | — | — |
| T-37 | `billing.payment.view` | ดู payment/refund status | tenant | Y | Y | — | — | — |
| T-38 | `usage.view` | ดู usage/quota | tenant/bot | Y | Y | S | — | Y |
| T-39 | `usage.export` | Export usage report | export_field | Y | Y | — | — | — |

### 6.2 Tenant Grant Conditions

- `T-03/T-04` (Admin): ห้ามเปลี่ยน/ลบ Owner; ห้ามลบ Owner คนสุดท้าย; ห้าม self-escalate; ต้อง audit
- `T-08/T-09/T-10/T-12`: secret ต้องไม่ถูกแสดงเป็น plaintext; ต้อง audit; ต้องมี webhook conflict confirmation
- `T-13–T-15, T-17–T-19` (Bot Manager): ต้องมี Bot assignment; ไม่มี assignment = deny
- `T-20–T-23` (Bot Manager): ต้องผูกกับ Bot ที่ assigned; KB ต้อง bind กับ Bot นั้น
- `T-25, T-26, T-28–T-32` (Agent): ต้องเป็น conversation ที่ assigned; team queue เป็น future (D05 condition)
- `T-33`: ไม่มี default grant; ต้องมี explicit approval จาก Owner/Admin คนอื่น, reason/ticket, step-up, expiry, audit
- `T-35`: Owner เท่านั้น; ต้องมี billing confirmation และ audit
- `T-39`: field-level scope; ไม่มี sensitive data โดย default; audit

---

## 7. Platform Permission Catalog (18 keys)

| ID | Permission key | ความหมาย | Scope | Super | Ops | Finance | Support |
|:---|:---|:---|:---|:---:|:---:|:---:|:---:|
| P-01 | `platform.tenant.view` | ดู tenant metadata | platform | Y | Y | Y | Y |
| P-02 | `platform.tenant.status.manage` | เปลี่ยนสถานะ tenant | platform | Y | — | — | — |
| P-03 | `platform.line.health.view` | ดู LINE health | platform | Y | Y | — | Y |
| P-04 | `platform.bot.health.view` | ดู Bot health | platform | Y | Y | — | Y |
| P-05 | `platform.provider.view` | ดู provider/model catalog | platform | Y | Y | — | — |
| P-06 | `platform.provider.health.view` | ดู provider health | platform | Y | Y | — | — |
| P-07 | `platform.queue.view` | ดู queue/DLQ status | platform | Y | Y | — | — |
| P-08 | `platform.queue.replay` | Replay queue/DLQ | platform | Y | Y | — | — |
| P-09 | `platform.incident.manage` | จัดการ incident | platform | Y | Y | — | — |
| P-10 | `platform.billing.invoice.view` | ดู invoice ทั้งระบบ | platform | Y | — | Y | — |
| P-11 | `platform.billing.payment.view` | ดู payment ทั้งระบบ | platform | Y | — | Y | — |
| P-12 | `platform.billing.refund.approve` | อนุมัติ refund | platform | — | — | Y | — |
| P-13 | `platform.usage.view` | ดู usage/cost | platform | Y | Y | Y | — |
| P-14 | `platform.support.grant.create` | สร้าง support grant | platform | Y | Y | — | Y |
| P-15 | `platform.support.grant.approve` | อนุมัติ support grant | platform | Y | — | — | — |
| P-16 | `platform.support.grant.revoke` | เพิกถอน grant | platform | Y | Y | — | Y |
| P-17 | `platform.support.content.inspect` | ดู customer content ตาม grant | support_grant | J | J | — | J |
| P-18 | `platform.audit.view` | ดู audit/security log | platform | Y | — | Y | — |

### 7.1 Platform Conditions

- `P-02`: Super Admin เท่านั้น; audit ทุกครั้ง
- `P-08`: ต้องมี replay reason/request ID; audit; idempotency guard
- `P-09`: incident ต้องมี owner/severity/timeline
- `P-12`: Finance เท่านั้น; requester ≠ approver; audit; ไม่มี self-approval
- `P-14/P-15/P-16`: grant ต้องมี purpose/ticket/resource scope/expiry; requester ≠ approver; revoke ทันทีเมื่อหมดเหตุ
- `P-17`: ต้องมี active grant + step-up + audit; ไม่เห็น secret plaintext; content ต้อง redact ตาม policy
- `P-18`: audit metadata; sensitive diff redacted; ไม่ใช่ช่องทางดู customer content

---

## 8. Approval and Separation of Duties

| Action | ผู้อนุมัติ | กฎ |
|---|---|---|
| Support content inspect | Grant approver | Requester ≠ approver; active grant; expiry; step-up; audit |
| Refund approve | Platform Finance | Requester ≠ approver; audit; ไม่มี self-approval |
| Tenant role change | Owner (Admin conditional) | ห้าม self-escalate; ห้ามลบ Owner คนสุดท้าย; audit |
| Sensitive conversation inspect | Owner/Admin คนอื่น | Requester ≠ approver; reason/ticket; step-up; expiry; audit |
| Secret rotation | Owner/Admin | Audit; ไม่แสดง plaintext |
| Bot publish/rollback | Owner/Admin/Bot Manager | Audit; version pin |
| Knowledge delete | Owner/Admin/Bot Manager | Confirmation; audit |
| Usage/Knowledge export | Owner/Admin | Field-level; audit; expiry |

**ห้ามเด็ดขาด:** AI อนุมัติ action ของตัวเอง; requester อนุมัติ own high-risk action; Support ดู secret plaintext; platform role ทำงานแทน tenant role โดยไม่มี grant

---

## 9. Coverage เทียบ §23.4

| §23.4 Operation | Baseline key | สถานะ |
|---|---|---|
| Manage Subscription | T-34/T-35 | Approved (T-35 Owner only) |
| Connect/Disconnect LINE | T-08/T-09 | Approved |
| Create/Publish Bot | T-14/T-17 | Approved |
| Manage Knowledge | T-20..T-24 | Approved |
| View Inbox | T-25 | Approved |
| Reply Conversation | T-26 | Approved |
| Pause/Resume AI | T-29/T-30 | Approved |
| View Usage | T-38 | Approved |
| Export Leads | — | Deferred (D06 CRM-lite) |
| Create/Edit Workflow | — | Deferred (D15) |
| Publish Workflow | — | Deferred (D15) |
| View Execution History | — | Deferred (D15) |
| Retry/Resume/Cancel Run | — | Deferred (D15) |
| Manage Integration Connections | — | Deferred (D16) |
| Approve High-risk Tool Action | — | Deferred (D17) |
| Manage Members | T-01..T-04 | Approved |

---

## 10. Deferred — ยังไม่อนุมัติ

### 10.1 Expansion Permission Keys (35)

- Workflow 10 keys, Execution 8 keys, Integration/Tool 12 keys, Platform-only 5 keys ตาม §43.14
- ยังอยู่ภายใต้ D-16..D-28; ไม่ใช่ส่วนของ `PB-1.0`

### 10.2 Deferred Core Permission Keys

| กลุ่ม | รายการ | เหตุผล |
|---|---|---|
| CRM-lite | `crm.lead.view`, `crm.lead.update`, `crm.lead.export` | D06 ยังไม่ approve |
| Notifications | `notification.view`, `notification.manage` | D11 ยังไม่ approve |
| Compliance/KYC | `kyc.view`, `kyc.review`, `audit.tenant.view`, `privacy.request.*` | D12/D-11/D-12 |
| Platform Operations | `platform.feature_flag.manage`, `platform.staff.role.manage`, `platform.incident.close` | D13 ยังไม่ approve |
| Event Center | `event.view`, `event.replay` | Event Center P2/Later |
| Custom roles | `tenant.role.manage` | D-08 multi-role/custom |
| Billing refund request | `billing.refund.request` | D-05/D-07 |

### 10.3 Deferred Decisions

- D-04 AI key ownership
- D-08 role model (multi-role/custom)
- D-11 retention/KYC
- D-12 KYC scope
- D-16..D-28 expansion

---

## 11. Rejected — ไม่ใช้ใน Baseline

| ID | Rejected item | เหตุผล | Replacement |
|---|---|---|---|
| PR-01 | Vague matrix cells (`Optional`, `Configurable`, `Scoped`, etc.) เป็น enforceable grant | ไม่มี test oracle | ใช้ explicit keys ใน §6–§7 |
| PR-02 | Owner = all permissions / wildcard | เกิน least privilege; Owner ไม่ควรอ่าน secret | explicit Owner matrix; sensitive ต้อง JIT |
| PR-03 | `membership_roles` M:N ใน v1.0 | ขัดกับ Domain Baseline A-01 | single `role_id` |
| PR-04 | Platform role อนุมานจากชื่อตำแหน่ง | ไม่มี action matrix | platform role matrix §7 |
| PR-05 | `execution.inspect_sensitive`/`execution.view` เป็น canonical key | ซ้ำกับ `automation.execution.*` | ใช้ `automation.execution.*` ใน Expansion |
| PR-06 | UI hiding เป็น authorization | ขัดกับ §24.4 | backend/object authorization |
| PR-07 | UUID knowledge เป็น authorization | ขัดกับ §8.4 | policy check ทุก request |
| PR-08 | Support ดู secret plaintext ได้ถ้ามี grant | ขัดกับ §49.3 | secret reference/vault เท่านั้น |
| PR-09 | Requester อนุมัติ own high-risk action | ขัดกับ SoD | requester ≠ approver |
| PR-10 | Platform staff ทุกคนดู customer content ได้ | เกิน least privilege | JIT support grant + `P-17` |
| PR-11 | Expansion 35 keys อนุมัติแล้ว | ยัง Proposed/LATER | defer จนผ่าน D-16..D-28 |

---

## 12. Binding Conditions และ Change Control

### 12.1 Binding Conditions

| Stage | เงื่อนไข |
|---|---|
| Stage 0 | ใช้ single-role model; tenant context/policy test; permission registry + key lint |
| Stage 1 | LINE keys ต้องมี secret reference/audit; webhook conflict consent |
| Stage 2 | Bot/Knowledge keys ต้องผูก Bot/KB scope; RAG evaluation |
| Stage 3 | Conversation keys ต้องมี assignment/state guard; JIT inspect |
| Stage 4 | Billing keys ต้องมี invoice/payment reconciliation; T-35 Owner only |
| Stage 5 | Platform support grant/refund SoD; audit retention |

### 12.2 Change Control

1. การเพิ่ม/ลด key หรือเปลี่ยน grant ต้องมี change request + approval ใหม่
2. การเปิด Deferred key ต้องปิดเงื่อนไข domain/decision ที่เกี่ยวข้องก่อน
3. การนำ Rejected item กลับต้องมี rationale + approval ใหม่
4. Expansion keys ต้องผ่าน D-16..D-28 และ Stage Gate
5. Baseline นี้ไม่ใช่ Data Access Baseline หรือ Test Baseline; ต้องจัดทำแยก

---

## 13. Approval Statement

**Permission Baseline v1.0 (`PB-1.0`) ได้รับการอนุมัติจาก Product Owner สำหรับ Core scope ตาม §6–§8** โดยมีเงื่อนไขผูกพันตาม §12

- Approved: **39 tenant keys + 18 platform keys = 57 keys**, 9 roles, 8 scope types
- Deferred: 35 expansion keys + deferred Core domains/keys
- Rejected: 11 รายการตาม §11
- D-01..D-28 ยังอยู่นอก baseline; D-16..D-24 และ D-26..D-28 เป็น Proposed/LATER; D-25 ยังใช้ `Open`

---

## ภาคผนวก A — Key Count

| กลุ่ม | จำนวน |
|---|---:|
| Tenant keys | 39 |
| Platform keys | 18 |
| **รวม Core** | **57** |
| Expansion keys (deferred) | 35 |

## ภาคผนวก B — Traceability

- [Permission Catalog Verification](PERMISSION_CATALOG_VERIFICATION.md)
- [Domain Baseline v1.0](DOMAIN_BASELINE.md)
- [Permission Review Report](PERMISSION_REVIEW_REPORT.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Decision Review Report](DECISION_REVIEW_REPORT.md)
- [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)
