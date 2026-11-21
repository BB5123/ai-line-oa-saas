# Implementation Kickoff — Stage 0 Readiness

> **สถานะเอกสาร:** Implementation Readiness Brief — ไม่ใช่ Baseline และไม่ใช่การอนุมัติ Scope ใหม่  
> **วันที่:** 21 พฤศจิกายน 2026  
> **อ้างอิง:** [Baseline Manifest](BASELINE_MANIFEST.md), [Domain Baseline](DOMAIN_BASELINE.md), [Permission Baseline](PERMISSION_BASELINE.md), [Data Access Baseline](DATA_ACCESS_BASELINE.md)

---

## 1. สรุปความพร้อม

| คำถาม | คำตอบ |
|---|---|
| เอกสารพร้อมสำหรับ Stage 0 หรือยัง? | **พร้อมในระดับใช้งานได้** — มี baseline 3 ฉบับ + manifest + test plans |
| เอกสารพร้อมสำหรับสร้างทั้งระบบหรือยัง? | **ยังไม่พร้อม** — ยังมี 16 open findings และ decision หลายรายการที่ยังไม่ approve |
| เริ่ม Stage 0 ได้หรือยัง? | **ได้** ภายใต้ขอบเขตและเงื่อนไขใน §3–§5 |
| ควรเปิด Session ใหม่หรือไม่? | **แนะนำให้เปิดใหม่** สำหรับ implementation เพื่อแยกบริบท governance ออกจากงานสร้าง |

**ข้อสรุป:** เริ่ม Stage 0 ได้ทันที แต่ต้องไม่เริ่ม LINE/AI/Billing/KYC/Automation จนกว่าจะปิด decision ที่เกี่ยวข้อง

---

## 2. เอกสารที่เป็น Approved Inputs

| ID | เอกสาร | สถานะ |
|---|---|---|
| `BM-1.0` | [Baseline Manifest](BASELINE_MANIFEST.md) | APPROVED |
| `DB-1.0` | [Domain Baseline](DOMAIN_BASELINE.md) | APPROVED |
| `PB-1.0` | [Permission Baseline](PERMISSION_BASELINE.md) | APPROVED |
| `DAB-1.0` | [Data Access Baseline](DATA_ACCESS_BASELINE.md) | APPROVED |

**Plan inputs (ยังไม่อนุมัติ):**

- [Security Test Plan](SECURITY_TEST_PLAN.md) — 57 permission tests + 95 security cases
- [Test Plan](TEST_PLAN.md) — 62 functional + 8 AI + 6 load

---

## 3. Stage 0 Scope ที่เริ่มได้

### In Scope

- Repository skeleton แบบ Modular Monolith
- Docker/dev environment: PostgreSQL + pgvector, Redis, S3-compatible storage
- Auth + Tenant + Membership + single-role model (A-01)
- Permission registry สำหรับ 57 Core keys (โครง registry/kill switch; ยังไม่ต้อง enforce ครบทุก endpoint)
- Tenant context middleware/policy foundation
- Audit log + correlation/request ID foundation
- CI: lint, static analysis, unit/feature test harness
- Health check, structured logging, basic metrics
- Tenant isolation tests ชุดแรก (negative cases)

### Out of Scope จนกว่าจะมี decision

| Capability | เหตุผล |
|---|---|
| LINE connect/webhook | D-01/D-02/D-03 |
| AI provider/key management | D-04 |
| Billing/payment/refund | D-05/D-06/D-07 |
| Embedding/RAG production | D-09/D-10 |
| KYC/retention/legal policy | D-11/D-12 |
| Platform Support/audit backoffice | D-13/CD-02 |
| Automation/Integration/AI Tools | D-16..D-28 |

---

## 4. Open Findings ที่ไม่บล็อก Stage 0 แต่ต้องติดตาม

จาก [Cross-Document Consistency Review](CROSS_DOCUMENT_CONSISTENCY_REVIEW.md):

- **CD-02 (Critical):** D12/D13 vs platform permissions/access — บล็อก Platform Support
- **CD-03/CD-04:** R12 count และ P-key mapping — บล็อก platform backoffice matrix
- **CD-12:** EC-07/EC-09 schema gaps — บล็อก knowledge_sources/invoice migration
- **CD-05/CD-06/CD-17:** Overview legacy D/roles/matrix — ไม่บล็อก Stage 0
- **CD-07/CD-09/CD-14/CD-15:** test IDs/traceability — ต้องแก้ก่อน release gate
- **CD-13/CD-16:** historical/blanket D wording — editorial

---

## 5. Start Gate Checklist

- [ ] ยืนยัน Laravel/PHP และ Angular/Node compatibility ตาม version จริง
- [ ] ตกลงว่าจะใช้ Git repository ใหม่หรือ workspace นี้
- [ ] ยืนยัน PostgreSQL + pgvector version
- [ ] เตรียม `.env.example` และ secret management สำหรับ dev
- [ ] Accept Test Plans เป็น working draft
- [ ] เริ่ม migration เฉพาะ D01/D02 Identity/Tenant
- [ ] เขียน negative test แรก: cross-tenant membership/tenant access
- [ ] ตั้ง CI และ protected branch
- [ ] บันทึก baseline version/hash ที่ใช้ใน README

---

## 6. Environment Check (ณ วันที่จัดทำ)

| Tool | Version | สถานะ |
|---|---|---|
| PHP | 8.4.15 | พร้อม |
| Composer | 2.8.3 | พร้อม |
| Node.js | 26.7.0 | ต้องตรวจ Angular 22 compatibility |
| pnpm | 11.25.0 | พร้อม |
| npm | 11.12.1 | พร้อม |
| Docker | 29.8.2 | พร้อม |
| Git | 2.47.1 | พร้อม |
| psql CLI | ไม่พบ | ใช้ Docker Postgres แทนได้ |

**ข้อควรระวัง:** Angular 22 อาจยังไม่รองรับ Node 26 อย่างเป็นทางการ; ควรใช้ Node LTS ที่ Angular รองรับ หรือตรวจ compatibility ก่อน scaffold frontend

---

## 7. Session ใหม่ — Kickoff Prompt

แนะนำเปิด Session ใหม่ใน workspace เดียวกัน แล้วใช้ prompt นี้:

```text
เริ่ม Stage 0 ของ AI LINE OA SaaS ตาม Baseline Manifest BM-1.0

อ่านก่อนเริ่ม:
- docs/BASELINE_MANIFEST.md
- docs/DOMAIN_BASELINE.md
- docs/PERMISSION_BASELINE.md
- docs/DATA_ACCESS_BASELINE.md
- docs/TEST_PLAN.md
- docs/SECURITY_TEST_PLAN.md
- docs/CROSS_DOCUMENT_CONSISTENCY_REVIEW.md

กฎ:
- ห้ามแก้ Baseline โดยไม่มี CR ตาม BM-1.0
- ห้าม Implement LINE/AI/Billing/KYC/Automation ใน Stage 0
- ใช้ single-role model, 57 Core permission keys และ tenant isolation rules
- เขียน negative tests สำหรับ cross-tenant/IDOR ทุก endpoint
- รายงาน blocker/decision ที่ต้องขอ PO

งาน Stage 0:
1. ตรวจ compatibility ของ PHP/Laravel/Node/Angular/PostgreSQL
2. สร้าง repository skeleton + Docker dev environment
3. Auth/Tenant/Membership + single-role
4. Permission registry + tenant context middleware
5. Audit/correlation foundation
6. CI + test harness + tenant isolation tests ชุดแรก
```

---

## 8. Guardrails

1. ไม่มี production secret ใน repo
2. ไม่มี LINE/AI/Payment live call ใน Stage 0
3. ไม่มี schema สำหรับ deferred domains โดยไม่มีการอนุมัติ
4. ทุก endpoint ใหม่ต้องมี allow/deny test
5. Baseline เปลี่ยนไม่ได้หากไม่มี CR/version ใหม่
6. ถ้าพบ decision ที่ยังไม่ approve ให้หยุดและถาม PO

---

## 9. คำแนะนำสุดท้าย

**เริ่ม Stage 0 ได้** แต่ควรเปิด Session ใหม่เพื่อให้บริบท implementation สะอาด และควรทำ Start Gate Checklist §5 ให้ครบก่อน scaffold จริง

**ยังไม่ควรเริ่ม Stage ถัดไปก่อนปิด dependency ของ Stage นั้น:**

- Stage 1 (LINE): D-01/D-02/D-03
- Stage 2 (Bot/Knowledge/RAG): D-04/D-09/D-10 และ CD-12 (schema)
- Stage 4 (Billing): D-05/D-06/D-07
- Stage 5 (Platform Support/Compliance): D-11/D-12/D-13, CD-02 และ CD-04
