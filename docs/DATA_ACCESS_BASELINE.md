# Data Access Baseline v1.0 — AI LINE OA SaaS

> **สถานะเอกสาร:** **APPROVED — Core Data Access Baseline (FROZEN)**  
> **Baseline ID:** `DAB-1.0`  
> **วันที่อนุมัติ:** 21 พฤศจิกายน 2026 (Asia/Bangkok)  
> **อนุมัติโดย:** Product Owner (คำสั่งใน session นี้)  
> **หลักฐานการอนุมัติ:** คำสั่ง "อนุมัติ Data Access Baseline (ตรึงกฎการเข้าถึงข้อมูล)"  
> **พื้นฐาน:** [Permission Baseline v1.0](PERMISSION_BASELINE.md), [Domain Baseline v1.0](DOMAIN_BASELINE.md), [Data Access Matrix Verification](DATA_ACCESS_MATRIX_VERIFICATION.md)  
> **ขอบเขต:** Core Data Access Rules สำหรับ R01–R12; Deferred domains/tenant-facing paths ตาม §8

---

## 1. Approval Record

| รายการ | รายละเอียด |
|---|---|
| Baseline | Data Access Baseline v1.0 (`DAB-1.0`) |
| ประเภท | Core Data Access Baseline |
| ผู้อนุมัติ | Product Owner |
| วันที่ | 2026-11-21 |
| พื้นฐาน | Permission Baseline PB-1.0 + Domain Baseline DB-1.0 + Data Access Verification |
| สิ่งที่อนุมัติ | Resource Access Matrix R01–R12, Tenant Isolation Rules TI-01–TI-11, Platform Support Path และ Cross-Tenant Test Requirements |
| สิ่งที่ไม่อนุมัติ | R13–R17, tenant-facing access ของ R10/R11, support grant entity/lifecycle D13, expansion, D-01..D-28 |
| ผลก่อนหน้า | ไม่มี Data Access Baseline อย่างเป็นทางการ |
| การเปลี่ยนแปลง | ต้องผ่าน change control และ approval ใหม่ |

---

## 2. หลักการที่ตรึงไว้

1. **Deny by default** — ไม่มี access ใดถูกให้โดยปริยาย; ไม่มี wildcard
2. **Tenant context จาก Server** — tenant มาจาก authentication/membership ไม่ใช่ request body
3. **Permission key + Scope + Entitlement + State** — ต้องผ่านทุกชั้นก่อน access
4. **Nested resource ต้องตรวจ parent chain** — tenant + bot/channel/KB/conversation/team
5. **Cross-tenant deny เสมอ** — รวม platform staff ที่ไม่มี JIT grant
6. **Platform support ไม่มี implicit access** — ต้องมี active grant + purpose/ticket/scope/expiry/approval/audit
7. **Secret ไม่มี plaintext** — Owner, Admin, Support และ Platform Staff ไม่อ่าน secret plaintext
8. **Export ต้องมี field/row scope + expiry/revoke** — ไม่ใช่ export ทั้ง dataset โดยปริยาย
9. **Logs/Telemetry ต้อง redact** — ไม่มี secret/PII เกินจำเป็น
10. **RLS เป็น defense-in-depth** — ไม่ใช่สิ่งทดแทน Policy; ถ้าไม่ใช้ต้องมี policy tests
11. **AI context ต้อง tenant-scoped** — ห้ามส่งข้อมูล tenant อื่นเข้า prompt/context

---

## 3. Access Decision Flow (FROZEN)

ทุก request ต้องผ่านลำดับนี้:

1. Authentication → User
2. Membership → Tenant + Role
3. Resource relationship → Tenant/Bot/Channel/KB/Conversation/Team
4. Permission key → Action (ตาม PB-1.0)
5. Entitlement → Plan/Quota
6. State Guard → Resource state
7. Sensitive class → Inspect/Export/Approval
8. Audit context → Actor/Reason/Request ID

หากขั้นใดขาดหรือไม่ผ่าน → **Deny** และต้องไม่เกิด side effect

---

## 4. Approved Resource Access Matrix (R01–R12)

Matrix นี้ใช้ key จาก Permission Baseline v1.0 เท่านั้น; ไม่มี key ใหม่

Legend: `T-xx` = tenant key; `P-xx` = platform key; `J` = JIT/step-up; `—` = ไม่มีสิทธิ์; `N/A` = ไม่ใช้ action

| Resource group | Read | Create | Update | Delete | Publish/Execute | Export | Approve | Inspect Sensitive | Tenant boundary | Status |
|---|---|---|---|---|---|---|---|---|---|---|
| R01 Tenant profile | T-05 | N/A | T-06 | N/A | N/A | N/A | N/A | N/A | tenant root | **APPROVED** |
| R02 Membership | T-01 | T-02 | T-03 | T-04 | N/A | N/A | N/A | N/A | tenant | **APPROVED** |
| R03 LINE Channel | T-07 | T-08 | T-10/T-12 | T-09 | T-11 | N/A | N/A | — | tenant | **APPROVED** |
| R04 Bot | T-13 | T-14 | T-15 | T-16 | T-17/T-18/T-19 | N/A | N/A | — | tenant+bot | **APPROVED** |
| R05 Knowledge/RAG | T-20 | T-21 | T-22 | T-23 | T-22 | T-24 | N/A | — | tenant+KB/bot | **APPROVED** |
| R06 Conversation/Handover | T-25 | T-26 | T-27/T-28/T-29/T-30/T-31/T-32 | N/A | T-26 | N/A | N/A | T-33 (J) | tenant+bot+conversation | **APPROVED** |
| R07 Subscription/Plan | T-34 | N/A | T-35 | T-35 | N/A | N/A | N/A | N/A | tenant | **APPROVED** |
| R08 Invoice/Payment/Refund | T-36/T-37 | N/A | N/A | N/A | N/A | T-36 | P-12 | — | tenant | **APPROVED** |
| R09 Usage | T-38 | N/A | N/A | N/A | N/A | T-39 | N/A | N/A | tenant | **APPROVED** |
| R10 Event/Outbox | P-07 | N/A | N/A | N/A | P-08 | N/A | N/A | — | platform/internal | **APPROVED — platform only** |
| R11 AI Platform | P-05/P-06 | — | — | — | — | N/A | N/A | — | platform | **APPROVED — platform only** |
| R12 Platform Support | P-01/P-03/P-04 | P-14 | — | P-16 (revoke) | P-17 (J) | N/A | P-15 | P-17 (J) | platform+grant | **APPROVED — conditional D13** |

### 4.1 Rules ผูกกับ Matrix

- **R01–R09**: tenant-scoped; ทุก action ต้องมี key + scope + entitlement + state
- **R08 Approve P-12**: เป็น platform refund approval ไม่ใช่ tenant approval; requester ≠ approver
- **R10/R11**: ไม่มี tenant-facing access ใน v1.0; tenant-facing view เป็น Deferred
- **R12**: P-14/P-15/P-16/P-17 ใช้ได้ตาม Permission Baseline แต่ entity/lifecycle `support_access_grants` ยังเป็น D13; ต้องปิด D13 ก่อนใช้ P-17 จริง
- **R12 P-17**: active grant + step-up + audit; secret plaintext denied

---

## 5. Tenant Isolation Rules (TI-01–TI-11)

| ID | Rule | สถานะ |
|---|---|---|
| TI-01 | Tenant context ต้อง resolve จาก authentication/membership ฝั่ง server; ห้ามรับ tenant จาก body/query | **FROZEN** |
| TI-02 | Nested resource ต้องตรวจ tenant + bot/channel/KB/conversation/team parent chain ทุกครั้ง | **FROZEN** |
| TI-03 | Queue job ต้องมี tenant_id และ re-check relationship ก่อนทำงาน | **FROZEN** |
| TI-04 | Cache key ต้องมี tenant/resource scope; ห้าม cache ข้าม tenant | **FROZEN** |
| TI-05 | Vector Search ต้อง filter tenant/bot/KB ใน query เดียวกับ similarity | **FROZEN** |
| TI-06 | Object Storage ต้องใช้ tenant namespace + signed URL ผ่าน backend authorization | **FROZEN** |
| TI-07 | Export ต้องผ่าน permission + field/row scope + expiry/revoke | **FROZEN** |
| TI-08 | AI context/prompt ต้อง tenant-scoped; retrieved content เป็น untrusted | **FROZEN** |
| TI-09 | Logs/Telemetry ต้อง redact secret/PII และใช้ tenant reference แบบ pseudonymous | **FROZEN** |
| TI-10 | Platform Support ต้องใช้ JIT grant + purpose/ticket/scope/expiry/approval/audit | **FROZEN** |
| TI-11 | RLS เป็น defense-in-depth; ไม่ใช่สิ่งทดแทน Policy. ถ้าไม่ใช้ RLS ต้องมี policy + regression tests | **FROZEN — optional implementation** |

---

## 6. Platform Support Access Path

| Path | Actor | Key | Grant | Content | Rule |
|---|---|---|---|---|---|
| ดู tenant metadata | Support/Ops/Finance/Super | P-01 | ไม่ต้อง JIT | metadata | tenant metadata only |
| ดู LINE/Bot health | Support/Ops/Super | P-03/P-04 | ไม่ต้อง JIT | operational metadata | ไม่มี content |
| สร้าง grant | Support/Ops/Super | P-14 | purpose/ticket/scope/expiry | grant record | requester ≠ approver |
| อนุมัติ grant | Super Admin | P-15 | requester ≠ approver | grant record | audit |
| เพิกถอน grant | Support/Ops/Super | P-16 | เหตุผล/audit | grant record | มีผลทันที |
| ดู customer content | Support/Ops/Super | P-17 | active grant + step-up | customer content | D13 condition; audit |
| ดู secret plaintext | — | — | ห้าม | secret | **DENIED** |
| ดู audit log | Super/Finance | P-18 | ไม่ต้อง JIT | audit metadata | D12 deferred |

---

## 7. Cross-Tenant Test Requirements (Release Gate)

ทุก approved resource/action ต้องมี positive และ negative test อย่างน้อยหนึ่งรายการ; negative tests ต้องครอบคลุม:

| # | Required negative test | Acceptance |
|---:|---|---|
| CT-01 | Tenant A อ่าน/แก้/ลบ/publish ทรัพยากร Tenant B ด้วย UUID ที่ทราบ | deny และไม่มี side effect |
| CT-02 | Nested parent mismatch (tenant/bot/KB/channel/session) | deny |
| CT-03 | Queue job ที่ tenant context หาย/ถูกแก้ | reject |
| CT-04 | Cache/vector/object storage/signed URL ข้าม tenant | deny |
| CT-05 | Export/download ข้าม tenant หรือ field ที่ไม่ได้รับสิทธิ์ | deny/no file |
| CT-06 | Export หลัง membership/grant ถูก revoke | deny |
| CT-07 | AI context/prompt มีข้อมูล tenant อื่น | block |
| CT-08 | Platform support ไม่มี grant/expired/revoked/wrong scope | deny |
| CT-09 | Support พยายามดู secret plaintext | deny |
| CT-10 | Tenant role พยายามทำ platform action | deny |
| CT-11 | List/search/count/export แสดงข้อมูลข้าม tenant | deny/exclude |
| CT-12 | Logs/errors มี secret/PII | redact/deny |

> Test evidence ยังไม่มีในรอบนี้; การทดสอบเป็น release gate ไม่ใช่ condition ของการอนุมัติ rule

---

## 8. Deferred — ยังไม่อนุมัติใน Baseline

### 8.1 Deferred Resource Groups

| ID | Group | เหตุผล |
|---|---|---|
| R13 | Audit (`audit_logs`) | D12 ยังไม่ approve; P-18 มีแต่ entity/retention ยังไม่ baseline |
| R14 | CRM-lite | D06 ยังไม่ approve |
| R15 | Notifications | D11 ยังไม่ approve |
| R16 | Compliance/KYC | D12/D-11/D-12 |
| R17 | Expansion (`automation_*`, `integration_*`, `ai_tool_*`) | D15–D17 ยังไม่ approve |

### 8.2 Deferred Access Paths

- Tenant-facing access ของ R10 Event/Outbox
- Tenant-facing model/routing view ของ R11 AI Platform
- `support_access_grants` schema/lifecycle (D13) — P-17 ใช้ไม่ได้จนปิด D13
- RLS implementation (ถ้าไม่ใช้ ต้องมี compensating policy tests)
- Field-level export detail (TI-07 ต้องมี policy ก่อน Stage 4)
- D-01..D-28 decisions

---

## 9. Rejected — ไม่ใช้ใน Baseline

| ID | Rejected rule | เหตุผล |
|---|---|---|
| DR-01 | Tenant ใดเข้าถึง resource ของ tenant อื่นได้ | ขัดกับ tenant isolation |
| DR-02 | Platform staff เข้าถึง customer content ได้โดยปริยาย | ต้อง JIT grant |
| DR-03 | UUID ที่รู้แล้วถือเป็น authorization | ขัดกับ §8.4 |
| DR-04 | UI hiding เป็น authorization | ขัดกับ §24.4 |
| DR-05 | Owner/Admin มี wildcard access | เกิน least privilege |
| DR-06 | Support ดู secret plaintext ได้ถ้ามี grant | ขัดกับ §49.3 |
| DR-07 | Export ทั้ง dataset โดยไม่มี field/row/expiry | เกิน data minimization |
| DR-08 | Cache/object key ที่ไม่มี tenant scope | cross-tenant leakage |
| DR-09 | RLS ใช้แทน Policy | RLS เป็น defense-in-depth |
| DR-10 | Tenant role ทำ platform action ได้ | platform/tenant แยกกัน |
| DR-11 | Expansion access อนุมัติแล้ว | D15–D17 ยังไม่ approve |
| DR-12 | "Data Access Matrix ครบทุก entity/action แล้ว" | ยังมี deferred/tenant-facing gaps |

---

## 10. Binding Conditions และ Change Control

### 10.1 Binding Conditions

| Stage | เงื่อนไข |
|---|---|
| Stage 1 | LINE secret/audit; webhook conflict; tenant+bot test |
| Stage 2 | Bot↔KB scope; RAG evaluation; object/signed URL test |
| Stage 3 | Conversation assignment/state; JIT inspect test |
| Stage 4 | Billing reconciliation; export field/row/expiry |
| Stage 5 | Support grant D13; audit D12; retention |
| Expansion | D-16..D-28 + Stage Gate |

### 10.2 Change Control

1. การเปลี่ยน resource/action/scope/tenant boundary ต้องมี change request + approval ใหม่
2. การเปิด Deferred group/path ต้องปิดเงื่อนไข domain/decision ที่เกี่ยวข้องก่อน
3. การนำ Rejected rule กลับต้องมี rationale + approval ใหม่
4. Baseline นี้ไม่ใช่ Test Baseline; test evidence ต้องจัดทำแยก
5. Baseline นี้ไม่ใช่ Permission Baseline; ใช้ PB-1.0 เป็นแหล่ง key

---

## 11. Approval Statement

**Data Access Baseline v1.0 (`DAB-1.0`) ได้รับการอนุมัติจาก Product Owner สำหรับ Core scope ตาม §4–§7** โดยมีเงื่อนไขผูกพันตาม §10

- Approved: R01–R12 resource rules, TI-01–TI-11 isolation rules, platform support path, 12 cross-tenant test categories
- Deferred: R13–R17, tenant-facing R10/R11, support grant D13, RLS implementation, expansion
- Rejected: 12 rules ตาม §9
- D-01..D-28 ยังอยู่นอก baseline; D-16..D-24 และ D-26..D-28 เป็น Proposed/LATER; D-25 ยังใช้ `Open`

---

## ภาคผนวก A — Coverage

| กลุ่ม | จำนวน |
|---|---:|
| Approved resource groups | 12 (R01–R12) |
| Tenant-facing groups | 9 (R01–R09) |
| Platform/internal groups | 3 (R10–R12) |
| Deferred groups | 5 (R13–R17) |
| Tenant isolation rules | 11 |
| Cross-tenant test categories | 12 |

## ภาคผนวก B — Traceability

- [Data Access Matrix Verification](DATA_ACCESS_MATRIX_VERIFICATION.md)
- [Permission Baseline v1.0](PERMISSION_BASELINE.md)
- [Domain Baseline v1.0](DOMAIN_BASELINE.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)
