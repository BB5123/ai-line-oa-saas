# Architecture Review Report — AI LINE OA SaaS

> **สถานะเอกสาร:** รายงานผลการทบทวน (Review Deliverable) — ไม่ใช่ Baseline และไม่ใช่การอนุมัติ Product/Architecture Decision  
> **วันที่ทบทวน:** 21 พฤศจิกายน 2026 (เวลา Asia/Bangkok ตาม runtime snapshot)  
> **แหล่งหลัก:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)  
> **ขอบเขต:** §§0–53 และ Appendices A–C (ทั้ง Core §§1–41 และ Proposed Expansion §§42–53)  
> **ข้อจำกัด:** ไม่แก้ไข Master Blueprint, ไม่ implement code, ไม่ freeze/publish baseline. Automation/Integration ยังคงเป็น LATER; D-16 ถึง D-28 ยังไม่อนุมัติ

## 1. Executive Summary

Blueprint มีหลักการสถาปัตยกรรมและมาตรการความปลอดภัยที่แข็งแรงหลายด้าน โดยเฉพาะ tenant isolation, webhook signature/idempotency, RAG scoping, secret handling, quota ledger, human handover, durable workflow และ egress controls. อย่างไรก็ตาม เอกสารเป็น **ข้อเสนอที่รวม source requirements, baseline recommendations, recommendations และ open decisions ไว้ด้วยกัน** ยังไม่เพียงพอเป็นข้อกำหนด implementation ที่ตัดสินสิทธิ์/ขอบเขตทุกกรณีได้

**ผลทบทวน:** พบประเด็นที่ต้องจัดการก่อนแตกเป็น baseline ขั้นสุดท้าย ได้แก่ (1) ยังไม่มี canonical permission catalog สำหรับ Core; (2) matrix สิทธิ์เป็นค่าแนะนําที่มีคำว่า Optional/Scoped/Configurable แต่ไม่มี mapping ไปยัง resource/action; (3) ความเป็นเจ้าของและ cardinality ของ Channel↔Bot/Knowledge/Conversation ยังไม่ครบ; (4) lifecycle และ transition guards หลายโดเมนยังไม่ normative; (5) sensitive data access/support access/approval separation ยังมีช่องว่าง; (6) data model มีชื่อซ้ำและ relationship ที่ไม่ตรงกับ entity catalogue/ERD; (7) บางข้อกำหนด MVP/LATER และ decision state ต้องยืนยัน

ไม่มีการกำหนดนโยบายที่ยังขาด เช่น ราคา/โควตา/การเก็บรักษา/KYC หรือการให้สิทธิ์ใหม่ในรายงานนี้. ข้อเสนอทั้งหมดต้องผ่าน Product Owner (PO) ก่อนเป็นข้อกำหนด.

## 2. Review Scope and Method

อ่าน Master Blueprint ครบทั้ง 3,359 บรรทัด: §§0–41 (Core Architecture), §§42–53 (Expansion Architecture ที่ทำเครื่องหมาย Proposed/LATER), Appendix A–C. วิเคราะห์ traceability โดยแยก:

- **SOURCE:** สิ่งที่ Blueprint ระบุว่ามาจาก manual/source material.
- **PROPOSED/BASELINE:** แนวทางสถาปัตยกรรมหรือมาตรฐานที่ Blueprint เสนอ แต่ยังต้องผ่าน governance.
- **RECOMMENDED/ASSUMPTION:** ข้อเสนอ/ค่าเริ่มต้นที่ยังไม่มีการตัดสินใจยืนยัน.
- **DECISION / UNRESOLVED:** เรื่องที่ต้องให้ PO เลือก/อนุมัติ; ห้ามอนุมานเป็น approved.
- **LATER:** Automation/Integration/AI Tools ที่อยู่นอก Core MVP.

Severity เป็นการจัดลำดับความเสี่ยงของ review ไม่ใช่สถานะการตัดสินใจ. สถานะ Decision ที่ใช้ในรายงานจำกัดตาม directive: `PROPOSED`, `UNDER_REVIEW`, `APPROVED`, `DEFERRED`, `REJECTED`. การไม่พบหลักฐานอนุมัติใน Blueprint ไม่ได้แปลว่ามีการปฏิเสธ; ใช้ `UNDER_REVIEW` จน PO บันทึกผลอย่างชัดเจน.

## 3. Source Architecture Summary

### 3.1 Product and Scope

ผลิตภัณฑ์หลักคือ multi-tenant AI Chatbot SaaS สำหรับ LINE OA พร้อม Bot/Persona, tenant-scoped Knowledge/RAG, Sandbox/Citation, Conversation/Human Handover, CRM-lite, Usage/Billing และ Platform Operations. LINE OA เป็นของลูกค้าโดยปริยาย. Core MVP และรายการที่ควรมี ก่อน paid public launch ระบุไว้ใน §32. Workflow Engine, Visual Builder, Connector Marketplace, Arbitrary Code, MCP, Full CRM และ Multi-channel ถูก defer (§§2.2, 32). Automation/Integration เป็น expansion หลัง Core เสถียรและผ่าน gate แยก.

### 3.2 Architecture and Main Bounded Contexts

Blueprint เสนอ Laravel Modular Monolith, PostgreSQL + pgvector, Redis queue/cache, private S3-compatible object storage และ Angular portal/backoffice (§§6–8, 22–24). Module catalogue (§7.3) และ entity catalogue (§22) ครอบคลุม Identity/Access, Tenant/Organization, LINE, Bot, Conversation, Handover/Inbox, CRM-lite, Knowledge/RAG, AI Platform, Subscription/Billing, Usage Metering, Notifications, Compliance/Audit, Platform Operations/Event Platform และ LATER Automation/Integration/AI Tool Governance.

### 3.3 Actors and Roles

Actors: Platform Super Admin, Platform Operations, Platform Finance, Platform Support, Tenant Owner, Tenant Admin, Bot Manager, Agent/Staff, Analyst/Viewer และ LINE End User (§3.1). Tenant เป็นขอบเขตข้อมูล; user หนึ่งคนอาจอยู่หลาย tenant; LINE End User ต้องแยกจาก Dashboard User (§3.2). Role/permission catalog ระดับ Core ยังไม่สมบูรณ์; §23.4 เป็น high-level matrix. §§43.14 เป็นต้นไปมี permission keys สำหรับ LATER เท่านั้น.

### 3.4 Core Invariants Captured by Source

อ้าง §§1.4, 8, 10–13, 15–21, 22.5, 23, 25–29, 37:

- ห้ามอ่านหรือส่งข้อมูลข้าม Tenant; Tenant Context ต้อง derive ฝั่ง Server และตรวจ relationship ของ resource.
- Queue/cache/storage/vector/export ต้องคง tenant/bot scope; Background Job ต้องตรวจความสัมพันธ์ใหม่.
- LINE webhook ต้องตรวจ signature บน raw body ก่อน decode/process; durable inbox/outbox และ idempotency ลด duplicate side effects.
- AI หยุดเมื่อ Human Mode ทำงาน; ตรวจ state ล่าสุดก่อนส่ง reply.
- RAG ใช้เฉพาะ tenant/bot corpus และ embedding profile ที่ตรงกัน; retrieved content เป็น untrusted data.
- Secret ไม่คืน plaintext ไป UI/log; credential access ผ่าน service/vault boundary.
- Quota reservation/commit และ usage ledger ป้องกัน overrun/duplicate billing; provider cost แยกจาก customer billable unit.
- Document/Workflow published versions immutable; retry/replay/approval ต้องมี state guard, audit และ side-effect safety.
- ไม่มี arbitrary code/raw SQL/shell; external HTTP ต้องผ่าน egress/SSRF controls.
- Support ไม่มี implicit cross-tenant access; ใช้ scoped, purpose/ticket, expiry, approval/audit; ไม่เปิด secret plaintext.

### 3.5 Decisions and Governance

§33 ระบุ D-01 ถึง D-28 ว่าเป็นรายการที่ต้องอนุมัติก่อน implement; §52 ระบุ D-16..D-24 และ D-26..D-28 เป็น Proposed ขณะที่ D-25 แสดง Open (ซึ่งไม่อยู่ใน state vocabulary ของ directive). §33.1 เป็น “Baseline ที่แนะนําให้อนุมัติ” ไม่ใช่หลักฐานการอนุมัติ. ไม่มี PO decision log/sign-off ในไฟล์ที่ตรวจแล้ว. รายละเอียดอยู่ใน [Decision Review](DECISION_REVIEW_REPORT.md).

## 4. Findings

> Findings รายละเอียดและ test requirements อยู่ในรายงานเฉพาะทาง; การจัด severity เป็นการประเมินความเสี่ยง ไม่ใช่การอนุมัติหรือ risk acceptance.

| ID | Severity | Finding | Trace |
|---|---|---|---|
| AR-01 | Critical | ยังไม่มี Core Permission Catalog ที่เป็นมาตรฐานและ complete; role matrix ไม่พอสำหรับ enforcement ระดับ object/action. | §§3, 8, 23.4, 25, 29 |
| AR-02 | Critical | Tenant/resource relationship และ cardinality บางจุดยังไม่กำหนดชัด โดยเฉพาะ Channel↔Bot binding และ nested resource ownership; เสี่ยง IDOR/cross-tenant. | §§7.3, 8, 11, 22.1–22.3 |
| AR-03 | High | Lifecycle/state transitions มีตัวอย่างและสถานะ แต่ไม่มี authoritative transition table/guard ครบ; สถานะ conversation/handover มี overlap. | §§5.5, 9.5, 12.2, 13.2, 15.2, 43.8 |
| AR-04 | High | Canonical ownership/relationships ไม่สอดคล้องครบระหว่าง Entity Catalogue, field rules และ ERD; มี `automation_triggers` ซ้ำ. | §§22.1–22.3 |
| AR-05 | High | Sensitive-data access, export, data-subject/privacy, KYC และ support paths ยังไม่มี complete resource/action rules และ retention decisions. | §§4, 14, 22.5, 25–26, 43.14 |
| AR-06 | High | Decision register ยังไม่มี approval evidence; ข้อเสนอ/“Baseline ที่แนะนำให้อนุมัติ” อาจถูกเข้าใจเป็น approved baseline. | §§0, 33, 33.1, 52, Appendix C |
| AR-07 | High | MVP vs Later boundary ของ internal event foundation และ features บางรายการมีจุดที่ต้อง reconcile; §4.1 Event Center P2/Later, §32 อนุญาต Event/Outbox ขั้นที่จำเป็น. | §§2.1, 4.1–4.2, 7.3, 32, 42–53 |
| AR-08 | High | Approval/separation-of-duties และ runtime permission re-check ระบุหลักการ แต่ผู้อนุมัติ/วงจรอนุมัติ/exception และ applicable Core action ยังไม่ครบ. | §§20.5, 25, 43.14, 46, 49 |
| AR-09 | Medium | Entity/role/permission terminology แตกต่างระหว่าง Core กับ Expansion (เช่น Tenant Admin/Owner grants, Platform staff scopes); ยังไม่มี glossary/contract กลางเชิง authorization. | §§3.1, 7.3, 22, 23.4, 43.14 |
| AR-10 | Medium | Traceability ระดับ Blueprint→requirement→permission→test ยังไม่เป็น ID-based crosswalk; §39 ผูกหน้า PDF กับ sections แบบกว้าง. | §§29, 39, 50 |
| AR-11 | Medium | Decision state `Open` ใน D-25 ไม่อยู่ใน state vocabulary ที่ directive อนุญาต; ต้อง normalize ใน governance record โดยไม่แก้ source เงียบ ๆ. | §52 |
| AR-12 | High | คำว่า baseline/สถานะเอกสารไม่สอดคล้องกัน และ Appendix C อาจดูเป็นคำตัดสินที่อนุมัติแล้วทั้งที่ไม่มี PO sign-off. | §§0, 33.1, 52, Appendix C |
| AR-13 | High | ข้อกำหนด “อนุมัติ Decision Register ก่อน Implement” กว้าง แต่ Stage 0 ระบุงาน foundation ที่ต้องเริ่มก่อน ทำให้ stage gate ไม่ชัด. | §§31, 33, final status |
| AR-14 | High | MVP/LATER label ใน diagram/entity list ไม่ชัด; event foundation, customer event/workflow, และ AI tool call boundary ต้องแยก. | §§7, 20, 22, 32, 42–53 |
| AR-15 | High | CRM-lite/Handover อยู่ใน product/roadmap แต่ MVP cut line ไม่กำหนด CRM-lite และ handover path ที่ใช้งานได้โดยไม่มี Live Inbox. | §§1, 4.3, 13–14, 31–32 |
| AR-16 | Medium-High | ไม่พบ `manual.pdf` ใน workspace; source fidelity/traceability เป็นข้อจำกัดที่ยังตรวจอิสระไม่ได้. | §§0, 39–41 |
| AR-17 | High | AI Tool “Core capability” ในรายการ tool ขัดกับ Tool Gateway/Automation ที่ระบุเป็น LATER; internal service calls กับ model-invoked action ยังไม่แยกชัด. | §§20.5, 32, 42, 46, 51–53 |
| AR-18 | High | Role cardinality/platform role ownership, Channel↔Bot multiplicity, Knowledge Base↔Bot, และ Subscription/Quota ownership ยังไม่ canonical. | §§3, 5, 9, 19, 22–23, D-04/D-08 |

**Detailed finding cross-reference:** AR-01 → [PERM-01](PERMISSION_REVIEW_REPORT.md); AR-02 → [DOM-01/02](DOMAIN_ARCHITECTURE_REVIEW.md), [DATA-01](DATA_ACCESS_REVIEW_REPORT.md); AR-03 → [DOM-03/06/14](DOMAIN_ARCHITECTURE_REVIEW.md); AR-04 → [DOM-04](DOMAIN_ARCHITECTURE_REVIEW.md); AR-05 → [PERM-03/05](PERMISSION_REVIEW_REPORT.md), [DATA-03–05](DATA_ACCESS_REVIEW_REPORT.md), [SEC-04–06](SECURITY_GAP_ANALYSIS.md); AR-06/12 → [DEC-01](DECISION_REVIEW_REPORT.md); AR-07/14 → [DOM-07](DOMAIN_ARCHITECTURE_REVIEW.md), [DEC-04](DECISION_REVIEW_REPORT.md); AR-08 → [PERM-04](PERMISSION_REVIEW_REPORT.md), [SEC-08/09](SECURITY_GAP_ANALYSIS.md); AR-09 → [DOM-13](DOMAIN_ARCHITECTURE_REVIEW.md), [PERM-07](PERMISSION_REVIEW_REPORT.md); AR-10 → [SEC-11](SECURITY_GAP_ANALYSIS.md), [DEC-03](DECISION_REVIEW_REPORT.md); AR-11 → [DEC-07](DECISION_REVIEW_REPORT.md); AR-13 → [DEC-02](DECISION_REVIEW_REPORT.md); AR-15 → [DEC-05](DECISION_REVIEW_REPORT.md), [DOM-17](DOMAIN_ARCHITECTURE_REVIEW.md); AR-16 → [DEC-03](DECISION_REVIEW_REPORT.md); AR-17 → [DEC-06](DECISION_REVIEW_REPORT.md), [DOM-15](DOMAIN_ARCHITECTURE_REVIEW.md); AR-18 → [DOM-02/05/08/13/16](DOMAIN_ARCHITECTURE_REVIEW.md), Decision Review §3, D-04/D-08.

## 5. Cross-Document Consistency Review

ณ เวลาทบทวนไม่พบ Domain Architecture, Permission Catalog, Data Access Matrix หรือ Test Plan ที่เป็น approved baseline แยกต่างหาก. รายงาน 6 ฉบับที่สร้างในรอบนี้เป็น review artifacts เท่านั้น ไม่ใช่ baseline ดังนั้นยังยืนยันความสอดคล้องของ baseline สี่ชนิดนั้นไม่ได้. ตรวจเทียบรายงาน review ทั้งหกและบันทึกจุดที่ตรงกัน/ยังต้อง reconcile ดังนี้:

| Consistency dimension | Shared treatment in review reports | Unresolved discrepancy/source dependency |
|---|---|---|
| Entity/ownership | ใช้ชื่อโดเมน/เอนทิตีตาม Blueprint; ระบุ owner เป็น candidate ไม่ใช่ approved | Channel↔Bot, KB↔Bot, role assignment, credential entities, usage/payment ownership และ schema/ERD ยังไม่ canonical (AR-02/04/18; DOM-02/04/05/13/16) |
| Actors/permission keys | แยก tenant, platform, LINE End User; ไม่ถือ §43.14 เป็น Core grants | ไม่มี Core permission catalog; actor naming/role cardinality/scopes ไม่ลงตัว (PERM-01/02/07; DATA-02/04) |
| Resource scope | ยึด server-resolved tenant + nested relationship checks เป็น source invariant | Bot/Channel/Team/Assignment, export/download, KYC, Support JIT ยังต้องตัดสิน/แตก action-level rules (PERM-03/05/06; DATA-01–07) |
| Lifecycle/invariants | แยก state examples จาก authoritative contracts; tests เสนอ valid/invalid/race cases | Conversation/Handover, tenant/channel/subscription effects และ support/approval lifecycle ยังไม่ครบ (DOM-03/06/10/14; SEC-06–09) |
| Security/test | ทุก report ระบุ proposed positive/negative test coverage; ไม่มีการอ้างว่ารัน tests แล้ว | Rule-to-test trace ไม่ครบเพราะ Core permission rules ยัง ambiguous; Core and LATER tests ต้องแยก (SEC-01–11; DATA-08) |
| MVP/LATER | ทุก report คง Core §§1–41 แยกจาก Proposed/LATER §§42–53; D-16..D-28 ไม่ถือเป็น approved | Internal outbox vs customer event registry; internal AI service calls vs model-invoked Tool Gateway; CRM-lite/Handover MVP scope ยังต้อง PO reconcile (DEC-04–06; DOM-07/15/17) |
| Decision state | ไม่มี report อ้างว่า PO approved; D-01..D-15 tracked UNDER_REVIEW; D-16..D-24/D-26..D-28 PROPOSED | D-25 source ใช้ `Open`; review tracks UNDER_REVIEW pending PO normalization, without editing source (DEC-07) |

ไม่พบ `manual.pdf` ใน workspace เมื่อค้น path; จึงตรวจ source-to-PDF fidelity ไม่ได้อิสระ. รายละเอียดข้อจำกัดและข้อเสนอ traceability อยู่ใน [Decision Review](DECISION_REVIEW_REPORT.md) DEC-03. No report changes the Master Blueprint or resolves the source discrepancies; PO decisions remain necessary.


## 6. Approval Requirements / Next Governance Step

PO ต้องพิจารณา findings โดยเฉพาะ AR-01–AR-18, ยืนยันขอบเขต Core/Paid Launch, อนุมัติ/เลื่อน/ปฏิเสธ D-01..D-28 เป็นรายข้อ และมอบหมายผู้รับผิดชอบสำหรับ legal/privacy, security, billing และ platform operations. **การทบทวนระยะนี้จบที่รายงาน**; ไม่เริ่มสร้าง baseline/final domain-permission-access-test documents โดยอัตโนมัติ และไม่มีการ freeze.

รายละเอียด:
- [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md)
- [Permission Review](PERMISSION_REVIEW_REPORT.md)
- [Data Access Review](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Decision Review](DECISION_REVIEW_REPORT.md)

## 7. Finding Record Format

แต่ละ finding ในรายงานเฉพาะทางระบุ ID, Severity, Source reference, Problem, Impact, Recommendation (ยังไม่ approved), Affected documents, Required test coverage และ Approval requirement. Test requirements เป็นข้อเสนอเพื่อปิดช่องว่างและไม่อ้างว่าการทดสอบได้รันแล้ว.

---

**สถานะการตัดสินใจทั้งหมดในรายงาน:** ไม่มีการบันทึก `APPROVED`. สถานะต้องเปลี่ยนได้โดย Product Owner เท่านั้น.
