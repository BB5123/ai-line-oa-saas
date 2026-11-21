# Cross-Document Consistency Review — AI LINE OA SaaS

> **สถานะเอกสาร:** รายงานตรวจความสอดคล้องข้ามเอกสาร (Review Artifact) — ไม่ใช่การอนุมัติ Baseline ใหม่  
> **วันที่ตรวจ:** 21 พฤศจิกายน 2026  
> **ขอบเขต:** เอกสาร 18 ฉบับใน `docs/` ตั้งแต่ Master Blueprint, Directive, Review/Verification, Baselines จนถึง Test Plans  
> **ข้อจำกัด:** ตรวจจากตัวบทเอกสารเท่านั้น ไม่ได้รันโค้ดหรือ tests; ไม่แก้ Master Blueprint หรือ Baseline

---

## 1. บทสรุปผู้บริหาร

โดยรวม **ตัวเลขและโครงสร้างหลักของ Baselines สอดคล้องกัน**:

- Domain 17 รายการ → อนุมัติ 10 / defer 7
- Entity 114 รายการ → อนุมัติ 58 / defer 53 / reject 3 representations / missing 7
- Permission 57 Core keys = 39 tenant + 18 platform; Expansion 35 keys แยก deferred
- Data Access 17 resource groups → อนุมัติ 12 / defer 5
- Test Plans: 57 permission tests (Allow/Deny), 95 security cases, 62 functional cases

แต่ยังพบ **17 ประเด็นความไม่สอดคล้อง** โดยมี 2 ประเด็นระดับ Critical (CD-01 ปิดโดย `BM-1.0` แล้ว; CD-02 ยังเปิด):

1. **Governance transition ยังไม่ถูกบันทึกเป็นทางการ** — Directive ห้าม freeze baseline ใน review phase แต่มี baseline 3 ฉบับที่ approved/frozen แล้ว และไม่มี `BASELINE_MANIFEST.md` เชื่อมโยงอำนาจ/วันที่/ขอบเขต
2. **สถานะ D12/D13 ขัดกันระหว่าง Domain Baseline กับ Permission/Data Access/Test** — Domain Baseline defer Platform Operations/Compliance-Audit แต่ Permission Baseline อนุมัติ platform keys และ Data Access Baseline อนุมัติ R12 (conditional) ขณะที่ Test Plan มี Platform Support suite

**ข้อสรุป:** เอกสารชุดนี้ **สอดคล้องกันในระดับตัวเลขหลัก** แต่ยัง **ไม่สอดคล้องเต็มรูปแบบในระดับ governance, approval state และ legacy documents** ต้องแก้ตาม §8 ก่อนถือเป็นชุดเอกสารที่ audit-ready

---

## 2. เอกสารที่ตรวจ

| # | เอกสาร | ประเภท | สถานะที่ใช้ในรายงานนี้ |
|---:|---|---|---|
| 1 | [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md) | Source/Proposal | Proposed Architecture Baseline; ไม่อนุมัติ |
| 2 | [Initial Directive](<ARCHITECTURE_REVIEW&BASELINE_GOVERNANCE — INITIAL_DIRECTIVE.md>) | Governance instruction | Review-phase directive |
| 3 | [Overview](OVERVIEW.md) | Historical narrative | ไม่มีสถานะ baseline; มีข้อมูลเก่า |
| 4 | [Architecture Review Report](ARCHITECTURE_REVIEW_REPORT.md) | Review artifact | Pre-baseline |
| 5 | [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md) | Review artifact | Pre-baseline |
| 6 | [Domain Architecture Verification](DOMAIN_ARCHITECTURE_VERIFICATION.md) | Verification | Pre-baseline |
| 7 | [Domain Baseline v1.0](DOMAIN_BASELINE.md) | Baseline | **APPROVED `DB-1.0`** |
| 8 | [Permission Review Report](PERMISSION_REVIEW_REPORT.md) | Review artifact | Pre-baseline |
| 9 | [Permission Catalog Verification](PERMISSION_CATALOG_VERIFICATION.md) | Verification | Pre-baseline |
| 10 | [Permission Baseline v1.0](PERMISSION_BASELINE.md) | Baseline | **APPROVED `PB-1.0`** |
| 11 | [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md) | Review artifact | Pre-baseline |
| 12 | [Data Access Matrix Verification](DATA_ACCESS_MATRIX_VERIFICATION.md) | Verification | Pre-baseline |
| 13 | [Data Access Baseline v1.0](DATA_ACCESS_BASELINE.md) | Baseline | **APPROVED `DAB-1.0`** |
| 14 | [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md) | Review artifact | Pre-test-plan |
| 15 | [Security Test Plan](SECURITY_TEST_PLAN.md) | Test Plan | Plan only; ยังไม่รัน |
| 16 | [Test Plan](TEST_PLAN.md) | Test Plan | Plan only; ยังไม่รัน |
| 17 | [Master Blueprint Analysis](MASTER_BLUEPRINT_V1.1_ANALYSIS.md) | Analysis | Historical analysis |
| 18 | [Decision Review Report](DECISION_REVIEW_REPORT.md) | Review artifact | Pre-approval tracking |

---

## 3. Consistency Matrix

| มิติ | เอกสารที่เกี่ยวข้อง | สถานะ | Finding |
|---|---|---|---|
| Product scope / MVP | Blueprint, Domain Baseline, Permission Baseline, Test Plan | **สอดคล้องบางส่วน** | Platform Support/CRM/KYC boundary ยังตึง (CD-02, CD-10) |
| Domain IDs/จำนวน | Domain Verification, Domain Baseline, Data Access Baseline | **สอดคล้อง** | 17 = 10 approved + 7 deferred |
| Entity counts | Domain Verification, Domain Baseline, Data Access Baseline | **สอดคล้องเชิงเลข** | 114 = 58 + 53 + 3; missing 7 แยก |
| Relationship counts | Domain Verification, Domain Baseline | **สอดคล้องโดยมี note** | 38 ERD + 20 missing; R07 derived |
| Invariants | Domain Baseline, Security Test Plan, Test Plan | **ไม่ครบ traceability** | 32 approved invariants ไม่มี test ID mapping (CD-14) |
| Actors/Roles | Blueprint, Overview, Permission Baseline, Test Plan | **ขัดกัน** | Overview มี Analyst/Viewer/Platform Admin (CD-06) |
| Permission keys | Permission Catalog Verification, Permission Baseline, Security Test Plan, Test Plan | **สอดคล้อง** | 57 = 39 + 18; expansion 35 แยก |
| Scope rules | Permission Baseline, Data Access Baseline, Security Test Plan | **สอดคล้องบางส่วน** | Team scope deferred แต่ TI-02 กล่าวถึง team (CD-02/CD-10) |
| Resource groups | Data Access Verification, Data Access Baseline, Test Plan | **สอดคล้องบางส่วน** | R12 conditional D13 แต่ถูกนับ approved (CD-03) |
| Decision states | Decision Review, Domain/Permission/Data Access Baselines | **สอดคล้อง** | D-01..D-15 UNDER_REVIEW; D-16..24/D26..28 PROPOSED; D-25 OPEN |
| Decision states ใน legacy docs | Overview, Master Blueprint Analysis | **ขัดกัน** | Overview D-25 ซ้ำ/ต่างความหมาย; Analysis blanket D-16..D-28 (CD-05, CD-08) |
| Test counts | Security Test Plan, Test Plan | **สอดคล้อง** | 57 keys, 95 SEC, 62 functional, 8 AI, 6 load |
| Test ID traceability | Security Test Plan, Test Plan | **ไม่สมบูรณ์** | `PT-T/P` ไม่มีจริง; `SEC-` ชนกัน (CD-07, CD-09) |
| Governance status | Directive, Baselines | **ขัดกันเชิงกระบวนการ** | Directive ห้าม freeze; baseline approved; ไม่มี manifest (CD-01) |

---

## 4. Numeric Reconciliation

| ตัวชี้วัด | ค่าที่พบ | แหล่ง |
|---|---:|---|
| Domain candidates | 17 | Domain Verification |
| Approved domains | 10 | Domain Baseline |
| Deferred domains | 7 | Domain Baseline |
| Entity identities | 114 | Domain Verification/Blueprint §22.1 |
| Approved entities | 58 | Domain Baseline/Data Access Baseline |
| Deferred entities | 53 | Domain Baseline |
| Rejected entity representations | 3 | Domain Baseline |
| Missing/implied entities | 7 | Domain Verification |
| ERD entities | 37 | Domain Verification |
| ERD relationships | 38 | Domain Verification |
| Business invariants | 40 | Domain Verification |
| Approved invariants | 32 | Domain Baseline |
| Deferred invariants | 8 | Domain Baseline |
| Actors | 10 | Permission Catalog Verification |
| Roles | 9 (5 tenant + 4 platform) | Permission Baseline |
| Core permission keys | 57 (39 T + 18 P) | Permission Baseline |
| Expansion keys | 35 | Permission Catalog Verification |
| Resource groups | 17 (12 approved + 5 deferred) | Data Access Baseline/Verification |
| Permission tests | 57 Allow + 57 Deny | Security Test Plan |
| Cross-cutting security cases | 95 | Security Test Plan |
| Functional cases | 62 Core + 4 deferred | Test Plan |
| AI evaluations | 8 | Test Plan |
| Load scenarios | 6 | Test Plan |
| Decisions | 28 (15 UNDER_REVIEW + 9 PROPOSED D16–24 + 3 PROPOSED D26–28 + D25 OPEN) | Decision Review |

---

## 5. Findings

### CD-01 — Governance transition และการ freeze baseline ไม่มีบันทึกทางการ
- **Status:** **CLOSED by `BM-1.0` (2026-11-21)** — Baseline Manifest บันทึก transition/approval แล้ว
- **Severity:** Critical
- **Source:** Directive line 168; Domain/Permission/Data Access Baseline approval records; ไม่มี `BASELINE_MANIFEST.md`
- **Problem:** Directive ระบุ “Do not freeze or publish a Baseline in this phase” แต่มี baseline 3 ฉบับ approved/frozen แล้ว โดยมีเพียง approval record ในแต่ละไฟล์ ไม่มีเอกสารระดับ governance ที่ระบุว่า review phase จบเมื่อใด, PO อนุมัติ baseline ใด, ใครอนุมัติ, และเอกสารใดถูก supersede
- **Impact:** Audit ไม่สามารถพิสูจน์ลำดับ governance ได้; Agent/ทีมอาจอ่าน Directive แล้วสรุปว่าการ freeze ขัดคำสั่ง หรือกลับกันอาจถือว่า baseline ถูกต้องโดยไม่มี manifest
- **Recommendation:** สร้าง `BASELINE_MANIFEST.md` ที่ระบุ DB-1.0/PB-1.0/DAB-1.0, วันที่, ผู้อนุมัติ, ขอบเขต, deferred/rejected, เอกสารที่ supersede และ link ไปยัง approval record; ไม่แก้ Directive ย้อนหลัง
- **Affected:** Directive, DB-1.0, PB-1.0, DAB-1.0, Decision Review
- **Required check:** Documentation checklist ว่า baseline ทุกฉบับมี manifest entry และ approval evidence
- **Approval:** PO ลงนามใน manifest

### CD-02 — สถานะ D12/D13 ขัดกันระหว่าง Domain Baseline กับ Permission/Data Access/Test
- **Severity:** Critical
- **Source:** `DOMAIN_BASELINE.md` §4.1 (D12/D13 deferred); `PERMISSION_BASELINE.md` §7 (P-07/P-08/P-09/P-14..P-18 approved); `DATA_ACCESS_BASELINE.md` R12/R13; `TEST_PLAN.md` §4.7
- **Problem:** Domain Baseline defer Platform Operations (D13) และ Compliance/Audit (D12) แต่ Permission Baseline อนุมัติ platform keys ที่พึ่ง D13/D12, Data Access Baseline อนุมัติ R12 (conditional D13), และ Test Plan มี Platform Support suite เป็น Core
- **Impact:** สถานะ “approved” ของ capability เดียวกันไม่ตรงกัน; อาจ implement/test platform support/audit ก่อน domain/entity พร้อม หรือกลับกันบล็อกทั้งที่ key อนุมัติแล้ว
- **Recommendation:** กำหนดชั้น approval ให้ชัด: “permission key approved” ≠ “domain/entity approved”; mark P-07/P-08/P-09/P-14..P-18 และ R12 เป็น conditional D13/D12; ย้าย FUNC-PLAT เป็น conditional suite; หรืออนุมัติ minimal D13/D12 model
- **Affected:** DB-1.0, PB-1.0, DAB-1.0, Test Plan, Security Test Plan
- **Required test:** Platform support/audit tests ต้องถูก gate ด้วย D13/D12; negative test ว่าใช้งานไม่ได้เมื่อ domain ยังไม่ open
- **Approval:** PO ต้องเลือก conditional approval หรือ minimal domain approval

### CD-03 — R12 ถูกนับเป็น approved resource group แม้เป็น conditional D13
- **Severity:** High
- **Source:** `DATA_ACCESS_BASELINE.md` §4 R12, §11, Appendix A
- **Problem:** Appendix ระบุ “Approved resource groups 12 (R01–R12)” แต่ R12 เป็น “APPROVED — conditional D13” และ entities `support_access_grants`/`system_incidents`/`feature_flags` ไม่อยู่ใน 58 approved entities ของ DB-1.0
- **Impact:** ตัวเลข readiness/scope สูงเกินจริง; R12 อาจถูกนับว่าพร้อมทั้งที่ entity/lifecycle ยัง defer
- **Recommendation:** แยก “11 unconditional + 1 conditional” หรือ exclude R12 จาก approved count; เพิ่มหมายเหตุ dependency D13
- **Affected:** DAB-1.0, DB-1.0, PB-1.0
- **Required check:** Count reconciliation test ว่า approved + conditional + deferred = 17
- **Approval:** PO/Architecture

### CD-04 — Platform permission keys 5 รายการไม่มี resource row ใน Data Access Matrix
- **Severity:** High
- **Source:** `PERMISSION_BASELINE.md` P-02, P-09, P-10, P-11, P-13; `DATA_ACCESS_BASELINE.md` §4 R01–R12
- **Problem:** P-02 (tenant status), P-09 (incident), P-10/P-11 (platform invoice/payment), P-13 (platform usage) ไม่ถูก map ไปยัง resource group ใด; P-18 map ไป R13 ที่ deferred
- **Impact:** ไม่มี resource-level access rule/test สำหรับ action เหล่านี้; traceability ขาด
- **Recommendation:** map P-02→R01, P-09→R12, P-10/P-11→R08, P-13→R09; เพิ่ม row หรือ note ใน DAB; เพิ่ม test ใน Security Test Plan
- **Affected:** PB-1.0, DAB-1.0, Security Test Plan
- **Required test:** table-driven key→resource mapping; deny tests สำหรับ role ที่ไม่มีสิทธิ์
- **Approval:** PO สำหรับ scope; technical mapping ไม่ต้อง

### CD-05 — Overview มี Decision Register คนละชุดกับ Blueprint v1.1
- **Severity:** High
- **Source:** `OVERVIEW.md` lines 794–806 (D-16..D-25) และ 1134–1146
- **Problem:** Overview กำหนด D-16..D-25 คนละความหมายกับ Blueprint; ตัวอย่างที่ชัดคือ D-25 “Workflow Observability” (line 806) vs D-25 “Automation Pricing” (line 1146) และ D-19/D-20/D-21 ฯลฯ ไม่ตรงกับ Blueprint D-16..D-28
- **Impact:** ผู้อ่านอาจอ้าง D-25 ผิด; Decision Review/Baselines ใช้เลข Blueprint แต่ Overview ให้เลขเก่า
- **Recommendation:** ติดป้าย Overview ว่า historical/superseded; ลบหรือ annotate old D numbering; ถ้าต้องเก็บ ให้ทำ mapping table “old → final”
- **Affected:** Overview, Decision Review, Baselines
- **Required check:** Decision ID registry/lint; every D-ID has one meaning
- **Approval:** PO/Architecture เพื่อยืนยันว่า Overview เป็น historical

### CD-06 — Role/Actor terminology ขัดกัน
- **Severity:** High
- **Source:** `OVERVIEW.md` lines 1057–1066; `PERMISSION_BASELINE.md` §3–§4; Blueprint §3.1
- **Problem:** Overview มี Analyst และ Viewer แยกกัน, มี Platform Admin; Permission Baseline รวม Analyst/Viewer เป็น `viewer` และใช้ Platform Super Admin/Operations/Finance/Support
- **Impact:** Role mapping/test ไม่ตรง; อาจสร้าง role เกินหรือขาด
- **Recommendation:** ระบุ Overview เป็น historical; map old roles → final role keys; กำหนด Analyst เป็น future role อย่างชัดเจน
- **Affected:** Overview, PB-1.0, Security Test Plan
- **Required check:** Role matrix reconciliation; test ว่า role ที่ไม่มีใน baseline ถูก deny
- **Approval:** PO สำหรับ role model (D-08)

### CD-07 — `SEC-` ID ชนกันระหว่าง Security Findings กับ Security Tests
- **Severity:** High
- **Source:** `SECURITY_GAP_ANALYSIS.md` SEC-01..SEC-11; `SECURITY_TEST_PLAN.md` SEC-AUTH-01, SEC-TEN-01 ฯลฯ
- **Problem:** ทั้งสองชุดใช้ prefix `SEC-`; `SEC-01` (finding) และ `SEC-AUTH-01` (test) อยู่ namespace เดียวกัน
- **Impact:** Traceability สับสน; การอ้าง “SEC-01” ไม่ชัดว่าเป็น finding หรือ test
- **Recommendation:** เปลี่ยน test IDs เป็น `ST-*` หรือ findings เป็น `SECG-*`; update Test Plan traceability
- **Affected:** Security Gap, Security Test Plan, Test Plan
- **Required check:** ID uniqueness/lint
- **Approval:** ไม่ต้องอนุมัติ policy; เป็น editorial change

### CD-08 — Master Blueprint Analysis ยังใช้ blanket “D-16..D-28 เป็น Proposed”
- **Severity:** High
- **Source:** `MASTER_BLUEPRINT_V1.1_ANALYSIS.md` line 347 (และ line 415)
- **Problem:** ระบุ D-16..D-28 เป็น Proposed พร้อม D-25 ใช้ `Open`; ขัดกับ Blueprint §52 และ Decision Review ที่แยก D-16..24/D26..28 เป็น Proposed และ D-25 เป็น Open/UNDER_REVIEW
- **Impact:** สถานะ decision คลาดเคลื่อนในเอกสารวิเคราะห์
- **Recommendation:** แก้เป็น “D-16..D-24 และ D-26..D-28 เป็น Proposed; D-25 ใช้ Open/UNDER_REVIEW”
- **Affected:** Master Blueprint Analysis, Decision Review
- **Required check:** decision state lint
- **Approval:** ไม่ต้อง; editorial correction

### CD-09 — Test Plan อ้าง `PT-T/P` test IDs ที่ไม่มีอยู่
- **Severity:** High
- **Source:** `TEST_PLAN.md` §9 line 234; `SECURITY_TEST_PLAN.md` §5
- **Problem:** Test Plan ระบุ “Security Test Plan §5 (PT-T/P)” แต่ Security Test Plan ใช้ IDs `T-01..T-39` และ `P-01..P-18` ไม่มี prefix `PT-`
- **Impact:** Traceability link ใช้งานไม่ได้
- **Recommendation:** เปลี่ยนเป็น `T-01..T-39 / P-01..P-18` หรือเพิ่ม `PT-` prefix ใน Security Test Plan อย่างสม่ำเสมอ
- **Affected:** Test Plan, Security Test Plan
- **Required check:** link/ID check
- **Approval:** ไม่ต้อง; editorial

### CD-10 — Test Plan มี Platform Support suite เป็น Core ทั้งที่ D13 deferred
- **Severity:** High
- **Source:** `TEST_PLAN.md` §4.7 FUNC-PLAT-01..08; `DOMAIN_BASELINE.md` D13 deferred
- **Problem:** FUNC-PLAT ถูกจัดใน Core functional suites และอ้าง P-14..P-17; ขณะที่ support grant entity/lifecycle ยัง defer
- **Impact:** Test Plan อาจถูกอ่านว่าพร้อมทดสอบ platform support เต็มรูปแบบก่อน D13
- **Recommendation:** mark FUNC-PLAT เป็น conditional D13 หรือย้ายไป deferred suite; เพิ่ม entry gate
- **Affected:** Test Plan, DAB-1.0, DB-1.0
- **Required test:** gate test ว่า platform support endpoints ถูก feature-disable เมื่อ D13 ยังไม่เปิด
- **Approval:** PO/Architecture

### CD-11 — A-01..A-07 ถูกนิยามซ้ำใน Domain Baseline และ Permission Baseline
- **Severity:** High
- **Source:** `DOMAIN_BASELINE.md` §3.2; `PERMISSION_BASELINE.md` §3.2
- **Problem:** ทั้งสอง baseline ใช้ ID A-01..A-07 สำหรับ normalization decisions ชุดเดียวกัน แต่ Permission Baseline นิยามใหม่แทนที่จะ reference DB-1.0
- **Impact:** ID ซ้ำ; การแก้ไขภายหลังอาจทำให้สองไฟล์ไม่ตรงกัน
- **Recommendation:** Permission Baseline reference “DB-1.0 A-01..A-07” โดยไม่นิยามซ้ำ; หรือ renumber เป็น PB-A-01..
- **Affected:** DB-1.0, PB-1.0
- **Required check:** ID uniqueness; cross-reference integrity
- **Approval:** Baseline change control

### CD-12 — Domain Baseline ยังไม่ปิด Entity Conflict 2 รายการ
- **Severity:** High
- **Source:** `DOMAIN_ARCHITECTURE_VERIFICATION.md` EC-01..EC-09; `DOMAIN_BASELINE.md` §5.1 REJ-01..REJ-07
- **Problem:** EC-07 (`knowledge_sources` ไม่อยู่ใน ERD) และ EC-09 (invoice/payment/refund relationships ไม่มีใน ERD) ไม่ถูก map ไปยัง REJ หรือ A-decision ใด; P0 ของ Domain Baseline ระบุ “แก้ Entity Conflicts 9 รายการ” แต่บันทึกเพียง 7
- **Impact:** Schema/relationship ยังไม่ canonical; migration/authorization อาจพลาด
- **Recommendation:** เพิ่ม resolution/deferred record สำหรับ EC-07/EC-09; อัปเดต Domain Baseline หรือ manifest
- **Affected:** Domain Verification, DB-1.0, DAB-1.0
- **Required test:** ERD/relationship completeness check
- **Approval:** PO/Architecture

### CD-13 — Verification/Review docs ยังมีข้อความ “no baseline/not approved” โดยไม่มี historical banner
- **Severity:** Medium-High
- **Source:** `PERMISSION_CATALOG_VERIFICATION.md` line 463; `DATA_ACCESS_MATRIX_VERIFICATION.md` line 348; `DOMAIN_ARCHITECTURE_VERIFICATION.md` line 515; review artifacts line ~128
- **Problem:** เอกสารเหล่านี้ถูกเขียนก่อน baseline แต่ยังสรุปว่า “ยังไม่ถือว่าอนุมัติ/ไม่มี baseline” ทั้งที่ baseline approved แล้ว; top link มีแต่ bottom statement ไม่มีวันที่/historical label
- **Impact:** ผู้อ่านอาจเข้าใจว่าปัจจุบันยังไม่มี baseline
- **Recommendation:** เพิ่ม banner “Historical — pre-baseline; current baseline = …” ใน verification/review docs; ไม่แก้ findings
- **Affected:** Verification/Review docs, Master Blueprint Analysis
- **Required check:** document status lint
- **Approval:** ไม่ต้อง; editorial

### CD-14 — Invariant-to-test traceability ไม่ครบ
- **Severity:** Medium
- **Source:** `DOMAIN_BASELINE.md` 32 approved invariants; `SECURITY_TEST_PLAN.md`/`TEST_PLAN.md`
- **Problem:** ไม่มี mapping จาก INV-01..INV-40 (approved set) ไปยัง test IDs; Test Plans อ้างเฉพาะหมวด
- **Impact:** ไม่สามารถพิสูจน์ได้ว่าทุก invariant มี test
- **Recommendation:** เพิ่ม traceability matrix INV → test ID ใน Test Plan/Security Test Plan
- **Affected:** DB-1.0, Security Test Plan, Test Plan
- **Required check:** traceability lint: every approved invariant has ≥1 test
- **Approval:** ไม่ต้อง; test plan update

### CD-15 — CT/TI rules ไม่ถูก map ไปยัง SEC test IDs
- **Severity:** Medium
- **Source:** `DATA_ACCESS_BASELINE.md` CT-01..CT-12, TI-01..TI-11; `SECURITY_TEST_PLAN.md` SEC-*
- **Problem:** Test Plan traceability อ้างเฉพาะ section; ไม่มี mapping ตรงจาก CT/TI ไปยัง test case
- **Impact:** Cross-tenant/tenant-isolation coverage ตรวจสอบได้ยาก
- **Recommendation:** เพิ่ม mapping table CT/TI → SEC test IDs
- **Affected:** DAB-1.0, Security Test Plan, Test Plan
- **Required check:** traceability lint
- **Approval:** ไม่ต้อง

### CD-16 — Baseline ใช้ “D-16..D-28” แบบเหมารวม แม้ D-25 เป็น Open
- **Severity:** Medium
- **Source:** `PERMISSION_BASELINE.md` lines 245/305; `DATA_ACCESS_BASELINE.md` line 202
- **Problem:** ใช้ช่วง D-16..D-28 เป็น shorthand; อาจสื่อว่าทั้งช่วงเป็น Proposed/LATER ขณะที่ D-25 เป็น Open
- **Impact:** สถานะ D-25 คลาดเคลื่อนเมื่ออ่านผ่าน ๆ
- **Recommendation:** ใช้ “D-16..D-24 และ D-26..D-28” หรือ “D-16..D-28 (D-25 pending)”
- **Affected:** PB-1.0, DAB-1.0
- **Required check:** decision state lint
- **Approval:** editorial/baseline change control

### CD-17 — Overview ใช้ Data Access Matrix แบบ vague ที่ขัดกับ explicit keys
- **Severity:** Medium
- **Source:** `OVERVIEW.md` lines 1078–1086
- **Problem:** ตัวอย่างใช้ Full/Manage/Scoped/Deny/Limited ซึ่งไม่ตรงกับ explicit T/P keys และ R01–R12
- **Impact:** ผู้อ่านอาจใช้ค่าตัวอย่างเป็นข้อกำหนด
- **Recommendation:** ติดป้าย historical/example; link ไป DAB-1.0; ลบค่าที่อาจตีความเป็น grant
- **Affected:** Overview, DAB-1.0
- **Required check:** doc consistency
- **Approval:** editorial

---

## 6. สิ่งที่สอดคล้องกันแล้ว

- Domain 17 = 10 approved + 7 deferred
- Entity 114 = 58 approved + 53 deferred + 3 rejected representations; missing 7 แยก
- Permission 57 = 39 tenant + 18 platform; expansion 35 แยก deferred
- Data Access 17 = 12 approved + 5 deferred (แต่ R12 conditional — ดู CD-03)
- Test counts: 57 permission keys, 95 SEC cases, 62 functional cases, 8 AI, 6 load
- D-01..D-15 UNDER_REVIEW; D-16..D-24/D26..D-28 PROPOSED; D-25 Open — สอดคล้องใน Decision Review และ baseline ทั้งสาม
- Scope names tenant/bot/conversation/platform/support_grant/sensitive/export_field/entitlement_state ใช้ตรงกันใน PB/DAB/Security Test Plan

---

## 7. สิ่งที่ยังไม่สอดคล้อง

1. Governance transition/freeze และ manifest (CD-01)
2. D12/D13 deferred vs platform keys/R12/Test Plan (CD-02, CD-03, CD-10)
3. Platform key mapping ใน DAB ไม่ครบ (CD-04)
4. Overview Decision Register และ role/matrix เก่า (CD-05, CD-06, CD-17)
5. ID namespace: `SEC-` ชน, `PT-` ไม่มี, A-01..A-07 ซ้ำ (CD-07, CD-09, CD-11)
6. Blanket D status ใน Analysis/PB/DAB (CD-08, CD-16)
7. Entity conflicts EC-07/EC-09 ยังไม่ปิด (CD-12)
8. Stale pre-baseline statements (CD-13)
9. Invariant/CT/TI-to-test traceability ไม่ครบ (CD-14, CD-15)

---

## 8. ลำดับการแก้ไขที่แนะนำ

### P0 — Governance และ Approval State

1. สร้าง `BASELINE_MANIFEST.md` (CD-01, CD-14)
2. ตัดสิน D12/D13 conditional approval หรือ minimal domain approval (CD-02, CD-03, CD-10)
3. แก้ R12 count/status และเพิ่ม P-key mapping (CD-03, CD-04)

### P1 — Legacy/ID Consistency

4. ติดป้าย Overview เป็น historical และทำ D-ID/role mapping (CD-05, CD-06, CD-17)
5. เปลี่ยน `SEC-` test IDs เป็น `ST-*` หรือ findings เป็น `SECG-*` (CD-07)
6. แก้ `PT-T/P` reference และ A-01..A-07 duplication (CD-09, CD-11)
7. แก้ blanket D status ใน Analysis/PB/DAB (CD-08, CD-16)

### P2 — Traceability

8. ปิด EC-07/EC-09 (CD-12)
9. เพิ่ม invariant/CT/TI → test mapping (CD-14, CD-15)
10. เพิ่ม historical banner ใน verification/review docs (CD-13)

---

## 9. Completion Statement

การตรวจนี้ครอบคลุมเอกสาร 18 ฉบับและมิติที่ directive กำหนด: entity names, ownership, actors, permission keys, scope, lifecycle, invariants, security restrictions และ MVP/LATER

**ผลรวม:** ตัวเลขหลักสอดคล้อง; พบ 17 findings (2 Critical, 10 High, 1 Medium-High, 4 Medium) ที่ต้องแก้ก่อนถือชุดเอกสาร audit-ready

ไม่มีการแก้ Master Blueprint หรือ Baseline ในรายงานนี้; การแก้ไข Baseline ต้องผ่าน change control และ PO approval
