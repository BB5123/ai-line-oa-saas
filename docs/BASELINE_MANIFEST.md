# Baseline Manifest v1.0 — AI LINE OA SaaS

> **สถานะเอกสาร:** **APPROVED — Baseline Manifest (Version & Change Control)**  
> **Manifest ID:** `BM-1.0`  
> **วันที่อนุมัติ:** 21 พฤศจิกายน 2026 (Asia/Bangkok)  
> **อนุมัติโดย:** Product Owner (คำสั่งใน session นี้)  
> **หลักฐานการอนุมัติ:** คำสั่ง "อนุมัติและสร้าง Baseline Manifest (กำหนด Version และ Change Control)"  
> **ขอบเขต:** บันทึก Baseline ที่อนุมัติแล้ว, Version Scheme, Change Control และสถานะเอกสารที่เกี่ยวข้อง

---

## 1. Approval Record

| รายการ | รายละเอียด |
|---|---|
| Manifest | Baseline Manifest v1.0 (`BM-1.0`) |
| ประเภท | Governance Manifest |
| ผู้อนุมัติ | Product Owner |
| วันที่ | 2026-11-21 |
| พื้นฐาน | [Domain Baseline](DOMAIN_BASELINE.md), [Permission Baseline](PERMISSION_BASELINE.md), [Data Access Baseline](DATA_ACCESS_BASELINE.md) |
| สิ่งที่อนุมัติ | Baseline Registry, Version Scheme, Change Control Policy, สถานะเอกสาร และ Integrity Hash |
| สิ่งที่ไม่อนุมัติ | D-01..D-28, Deferred domains, Expansion, Test Plans (เป็นแผน ไม่ใช่ baseline) |
| ผลก่อนหน้า | ไม่มี Baseline Manifest |
| การเปลี่ยนแปลง | ต้องผ่าน Change Control ตาม §5 |

---

## 2. Baseline Registry

| Baseline ID | ชื่อ | Version | สถานะ | วันที่อนุมัติ | ขอบเขต |
|---|---|---|---:|---|---|
| `DB-1.0` | Domain Baseline | 1.0 | **ACTIVE** | 2026-11-21 | 10 domains, 58 entities, 21 relationships, 32 invariants |
| `PB-1.0` | Permission Baseline | 1.0 | **ACTIVE** | 2026-11-21 | 57 keys, 9 roles, 8 scopes |
| `DAB-1.0` | Data Access Baseline | 1.0 | **ACTIVE** | 2026-11-21 | 12 resource rules, 11 isolation rules, 12 cross-tenant test categories |
| `BM-1.0` | Baseline Manifest | 1.0 | **ACTIVE** | 2026-11-21 | Registry + version + change control |

**Effective date:** 2026-11-21  
**Supersedes:** none (initial baseline set)  
**Future versions:** supersede the immediately preceding version of the same baseline

### 2.1 Baseline Files และ Integrity Hash

SHA-256 ณ วันที่ manifest นี้มีผล:

| ไฟล์ | Bytes | SHA-256 |
|---|---:|---|
| [DOMAIN_BASELINE.md](DOMAIN_BASELINE.md) | 26,649 | `85701D265E00EAB8A7A2DF93C2D44B7F73978D40978FA085ACA8644518326AF6` |
| [PERMISSION_BASELINE.md](PERMISSION_BASELINE.md) | 22,606 | `0685AF01373E3D2CA258C8AB3FAF5EF39043C43F739C5E90A535B43E2CD5F079` |
| [DATA_ACCESS_BASELINE.md](DATA_ACCESS_BASELINE.md) | 15,553 | `60F7A69B9834A642D88BC5B49EC00EB399B5285492E8C566875291614896D7FF` |

> Hash ใช้ตรวจการแก้ไขโดยไม่ผ่าน Change Control; หากไฟล์เปลี่ยน ต้องมี CR และ version ใหม่

### 2.2 Associated Plans (ไม่ใช่ Baseline)

| ไฟล์ | สถานะ | หมายเหตุ |
|---|---|---|
| [SECURITY_TEST_PLAN.md](SECURITY_TEST_PLAN.md) | **PLAN / NOT APPROVED** | 57 permission tests + 95 security cases; ยังไม่รัน |
| [TEST_PLAN.md](TEST_PLAN.md) | **PLAN / NOT APPROVED** | 62 functional + 4 deferred + 8 AI + 6 load; ยังไม่รัน |

> Test Plans ไม่ใช่ Baseline และไม่ผูก version ของ baseline; ต้องได้รับ approval แยกก่อนใช้เป็น release evidence

---

## 3. Document Authority

| ประเภท | เอกสาร | สถานะ |
|---|---|---|
| **Authoritative Baselines** | DB-1.0, PB-1.0, DAB-1.0, BM-1.0 | ใช้เป็นมาตรฐานกลาง |
| **Source Proposal** | Master Blueprint v1.1 | Proposed; ไม่ใช่ approved baseline |
| **Associated Plans** | Security Test Plan, Test Plan | Plans; ยังไม่อนุมัติ/ยังไม่รัน |
| **Historical Review/Verification** | Architecture Review, Domain Review, Domain Verification, Permission Review, Permission Catalog Verification, Data Access Review, Data Access Verification, Security Gap Analysis, Decision Review | ใช้เป็นหลักฐานประวัติ; ไม่ใช่ baseline ปัจจุบัน |
| **Historical Narrative** | Overview, Master Blueprint Analysis | ใช้เป็นบริบท; มีข้อมูลเก่า/Decision numbering เก่า |
| **Governance Instruction** | Initial Directive | ใช้กับ review phase; ไม่ได้ถูกแก้ไข |

> หากเอกสาร Historical ขัดกับ Baseline ให้ยึด Baseline และบันทึก finding ใน [Cross-Document Consistency Review](CROSS_DOCUMENT_CONSISTENCY_REVIEW.md)

---

## 4. Version Scheme

### 4.1 รูปแบบ Version

Baseline ใช้รูปแบบ:

`<AREA>-<MAJOR>.<MINOR>` สำหรับ Baseline ที่อนุมัติ  
`<AREA>-<MAJOR>.<MINOR>.<PATCH>` สำหรับ Patch/Editorial record

`AREA` = `DB` (Domain), `PB` (Permission), `DAB` (Data Access), `BM` (Manifest)

ตัวอย่าง: `DB-1.0`, `DB-1.1`, `DB-1.0.1`

| ระดับ | เงื่อนไข | ตัวอย่าง |
|---|---|---|
| **MAJOR** | Breaking change: ลบ/เปลี่ยนชื่อ domain, entity, permission key, scope, tenant boundary หรือ access rule; เปลี่ยนความหมายของ invariant | `DB-2.0` |
| **MINOR** | Additive/compatible: เพิ่ม domain/entity/key/resource/rule ที่ไม่ทำให้ของเดิมเสีย; เปิด Deferred item ที่ผ่านเงื่อนไข | `DB-1.1` |
| **PATCH** | Editorial/no semantic change: typo, link, formatting, wording ที่ไม่เปลี่ยนความหมาย | `DB-1.0.1` |

### 4.2 กฎ Version

1. Baseline ที่อนุมัติแล้ว **immutable**; ห้ามแก้เนื้อหาเดิมโดยไม่สร้าง version ใหม่
2. ทุกการเปลี่ยนต้องมี Change Request (CR) และบันทึกใน Change Log
3. MAJOR/MINOR ต้องได้รับ PO approval; PATCH ต้องได้รับ Baseline Maintainer approval และบันทึก reason
4. การเปลี่ยน version ต้องอัปเดต manifest, hash, effective date และเอกสารที่อ้างอิง
5. การเปลี่ยน version ไม่ได้อนุมัติ decision D-01..D-28 โดยอัตโนมัติ
6. การเปิด Deferred item ต้องปิด dependency/decision ที่ระบุไว้ก่อน
7. Rejected item ต้องมี CR ใหม่และ rationale จึงนำกลับได้
8. Test Plans ต้องอัปเดตเมื่อ permission/access rule เปลี่ยน

---

## 5. Change Control Policy

### 5.1 บทบาท

| บทบาท | หน้าที่ |
|---|---|
| Product Owner | อนุมัติ MAJOR/MINOR, scope, policy, exception |
| Baseline Maintainer (Architecture Governance) | รับ CR, ตรวจ impact, อัปเดต manifest/hash, ประสาน reviewer |
| Security Lead | ตรวจ security impact, auth/data access, secret, threat |
| Privacy/Legal | ตรวจ KYC/retention/PDPA เมื่อเกี่ยวข้อง |
| Engineering Lead | ประเมิน feasibility/migration/test |
| Document Owners | อัปเดตเอกสารเฉพาะทางและ traceability |

### 5.2 ประเภท Change Request

| Type | ใช้เมื่อ | ผู้อนุมัติ | Version |
|---|---|---|---|
| `CR-EDIT` | editorial/no semantic change | Baseline Maintainer | PATCH |
| `CR-ADD` | additive/compatible | PO + reviewer ที่เกี่ยวข้อง | MINOR |
| `CR-BREAK` | breaking/incompatible | PO + Security + Privacy/Legal (ถ้าเกี่ยวข้อง) | MAJOR |
| `CR-SEC` | security emergency | PO + Security; retrospective ภายใน 5 business days | PATCH/MINOR ตาม impact |

### 5.3 กระบวนการ

1. **Request** — ส่ง CR ด้วย template §5.5
2. **Triage** — Maintainer จำแนก type/severity/affected baselines
3. **Impact Analysis** — วิเคราะห์ domain/entity/permission/access/test/security/privacy/migration
4. **Review** — reviewer ที่เกี่ยวข้อง; MAJOR ต้องมี Security + Privacy/Legal ถ้ามีข้อมูล
5. **Approval** — PO อนุมัติ (หรือ Maintainer สำหรับ EDIT)
6. **Implement** — อัปเดต baseline, version, effective date, manifest, hash
7. **Verify** — ตรวจ counts/links/test traceability; regression tests ตาม scope
8. **Publish** — ประกาศ version ใหม่, supersede version เก่า, แจ้ง owner
9. **Record** — Change Log + CR archive

### 5.4 หลักการ Change Control

- ไม่มี silent edit; ทุกการเปลี่ยนมี CR
- ไม่มี versionless change; เนื้อหาเปลี่ยน = version เปลี่ยน
- ไม่อนุมัติ decision แทน PO
- ไม่ขยาย MVP/scope โดยไม่มี approval
- การเปลี่ยน tenant boundary/access rule ต้องมี security test
- การเปลี่ยน entity/permission ต้องอัปเดต Test Plans และ traceability
- การเปลี่ยนที่กระทบลูกค้า/ข้อมูลต้องมี migration/rollback plan

### 5.5 Change Request Template

```text
CR-ID:
Title:
Type: CR-EDIT | CR-ADD | CR-BREAK | CR-SEC
Affected baseline/version:
Affected domains/entities/keys/rules:
Description:
Reason:
Impact:
- Security:
- Privacy/Legal:
- Tenant isolation:
- Backward compatibility:
- Test impact:
Migration/Rollback:
Approval requested from:
Evidence:
```

---

## 6. Baseline Scope Summary

### 6.1 DB-1.0

- Approved domains: D01–D05, D07–D10, D14
- Deferred domains: D06, D11, D12, D13, D15–D17
- Entities: 58 approved identities; 12 modeled schemas
- Relationships: 21 approved; R07/R23 deferred
- Invariants: 32 approved; 8 deferred

### 6.2 PB-1.0

- 57 Core keys: 39 tenant + 18 platform
- Roles: 9 (5 tenant + 4 platform)
- Scopes: 8
- Sensitive: JIT/step-up only
- Expansion keys: 35 deferred

### 6.3 DAB-1.0

- Resource rules: R01–R12 (R12 conditional D13)
- Tenant isolation: TI-01–TI-11
- Cross-tenant tests: CT-01–CT-12
- Deferred: R13–R17
- Rejected: DR-01–DR-12

### 6.4 Known Conditional Items

| Item | Condition | Owner |
|---|---|---|
| R12 Platform Support | D13 support grant lifecycle | PO/Architecture |
| P-17 Support content inspect | D13 grant lifecycle | Security/PO |
| P-18 Audit view | D12 audit entity/retention | Privacy/Legal/PO |
| RLS | optional; compensating policy tests required | Engineering/Security |
| Field-level export | policy detail before Stage 4 | Product/Security |

---

## 7. Deferred และ Rejected Registry

### 7.1 Deferred

- Domains: D06 CRM-lite, D11 Notifications, D12 Compliance/Audit, D13 Platform Operations, D15 Automation, D16 Integration, D17 AI Tool Governance
- Permission keys: 35 expansion keys + deferred Core keys (`crm.*`, `notification.*`, `kyc.*`, `audit.tenant.view`, `event.*`, `tenant.role.manage`)
- Data Access: R13–R17; tenant-facing R10/R11; support grant D13
- Decisions: D-01..D-28 (D-16..D-24/D26..D-28 Proposed; D-25 Open)

### 7.2 Rejected

- Domain: REJ-01..REJ-11
- Permission: PR-01..PR-11
- Data Access: DR-01..DR-12
- Test/planning: ไม่มี rejected plan

---

## 8. Decision State Registry

| กลุ่ม | จำนวน | สถานะ |
|---|---:|---|
| D-01..D-15 | 15 | UNDER_REVIEW |
| D-16..D-24 | 9 | PROPOSED |
| D-25 | 1 | OPEN (source) / UNDER_REVIEW (tracking) |
| D-26..D-28 | 3 | PROPOSED |

> Baseline นี้ไม่ถือเป็นการอนุมัติ D-01..D-28; การอนุมัติ decision ต้องบันทึกแยกและอาจต้องมี CR หากกระทบ baseline

---

## 9. Change Log

| Version | วันที่ | การเปลี่ยน | ผู้อนุมัติ | CR |
|---|---|---|---|---|
| `BM-1.0` | 2026-11-21 | สร้าง Baseline Manifest; รับรอง DB-1.0/PB-1.0/DAB-1.0 เป็น ACTIVE | Product Owner | `CR-0001` |
| `DB-1.0` | 2026-11-21 | Domain Baseline initial approval | Product Owner | `CR-0001` |
| `PB-1.0` | 2026-11-21 | Permission Baseline initial approval | Product Owner | `CR-0001` |
| `DAB-1.0` | 2026-11-21 | Data Access Baseline initial approval | Product Owner | `CR-0001` |

---

## 10. Validation Checklist

- [x] Baseline ทั้งสามมี ID/version/วันที่/approval record
- [x] Manifest มี version scheme และ change control
- [x] มี hash สำหรับ integrity
- [x] Deferred/Rejected registry ครบ
- [x] Decision state registry ตรงกับ Decision Review
- [x] Test Plans ถูกระบุว่าเป็น Plan ไม่ใช่ Baseline
- [x] Historical docs ถูกแยกจาก authoritative baselines
- [ ] Cross-Document findings ทั้ง 17 รายการปิดหรือมี disposition (ดู §11)
- [ ] Test Plans ได้รับ approval แยก
- [ ] CI/doc lint ตรวจ hash/links/counts อัตโนมัติ

---

## 11. Known Cross-Document Findings

อ้างอิง [Cross-Document Consistency Review](CROSS_DOCUMENT_CONSISTENCY_REVIEW.md) 17 findings:

| Finding | สถานะหลัง Manifest | หมายเหตุ |
|---|---|---|
| CD-01 Governance transition | **ปิดโดย BM-1.0** | Manifest บันทึก transition/approval |
| CD-02 D12/D13 conditional | **เปิด — conditional** | R12/P-17/P-18 ต้อง gate ด้วย D13/D12 |
| CD-03 R12 count | **เปิด — conditional** | Manifest ระบุ R12 conditional |
| CD-04 P-key mapping | **เปิด** | ต้องเพิ่ม mapping ใน DAB |
| CD-05 Overview D numbering | **เปิด** | ต้อง mark historical |
| CD-06 Role terminology | **เปิด** | ต้อง mark historical |
| CD-07 SEC- ID collision | **เปิด** | ต้อง rename |
| CD-08 Analysis blanket D | **เปิด** | ต้องแก้ข้อความ |
| CD-09 PT-T/P link | **เปิด** | ต้องแก้ reference |
| CD-10 Test Plan platform suite | **เปิด — conditional** | ต้อง mark conditional D13 |
| CD-11 A-01..A-07 duplicate | **เปิด** | ต้อง reference DB-1.0 |
| CD-12 EC-07/EC-09 | **เปิด** | ต้องเพิ่ม resolution/deferred |
| CD-13 Stale pre-baseline docs | **เปิด** | ต้องเพิ่ม historical banner |
| CD-14 Invariant traceability | **เปิด** | ต้องเพิ่ม mapping |
| CD-15 CT/TI traceability | **เปิด** | ต้องเพิ่ม mapping |
| CD-16 D-16..D-28 blanket | **เปิด** | ต้องแก้เป็นช่วงที่แม่นยำ |
| CD-17 Overview matrix | **เปิด** | ต้อง mark historical |

> การเปิด/ปิด finding ต้องมี CR และหลักฐาน; Manifest ไม่แก้เอกสารเหล่านี้อัตโนมัติ

---

## 12. Approval Statement

**Baseline Manifest v1.0 (`BM-1.0`) ได้รับการอนุมัติจาก Product Owner** และรับรอง Baseline ต่อไปนี้เป็น **ACTIVE**:

- `DB-1.0` Domain Baseline
- `PB-1.0` Permission Baseline
- `DAB-1.0` Data Access Baseline

Version Scheme และ Change Control ใน §4–§5 มีผลตั้งแต่วันที่ 2026-11-21  
Test Plans ไม่ใช่ Baseline และยังไม่ได้รับ approval  
D-01..D-28 ยังอยู่นอก Baseline; D-16..D-24/D26..D-28 เป็น Proposed; D-25 เป็น Open/UNDER_REVIEW

---

## ภาคผนวก — Traceability

- [Domain Baseline](DOMAIN_BASELINE.md)
- [Permission Baseline](PERMISSION_BASELINE.md)
- [Data Access Baseline](DATA_ACCESS_BASELINE.md)
- [Cross-Document Consistency Review](CROSS_DOCUMENT_CONSISTENCY_REVIEW.md)
- [Security Test Plan](SECURITY_TEST_PLAN.md)
- [Test Plan](TEST_PLAN.md)
- [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md)
