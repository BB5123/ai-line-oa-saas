# การวิเคราะห์ Master Blueprint v1.1 — AI LINE OA SaaS

> **สถานะเอกสาร:** บทวิเคราะห์เชิงสถาปัตยกรรม (Architecture Analysis) — ไม่ใช่ Baseline, ไม่ใช่การอนุมัติ Product Decision และไม่ใช่ผลทดสอบระบบ  
> **แหล่งหลัก:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md) จำนวน 3,359 บรรทัด  
> **ขอบเขต:** §§0–53 และ Appendices A–C ทั้ง Core §§1–41 และ Proposed Expansion §§42–53  
> **วันที่วิเคราะห์:** 21 พฤศจิกายน 2026  
> **ข้อจำกัด:** วิเคราะห์จากเอกสารเท่านั้น ไม่ได้ตรวจโค้ดที่รันจริง ไม่ได้รัน security/performance tests และไม่พบ `manual.pdf` ใน workspace จึงยืนยัน source-to-PDF fidelity แบบอิสระไม่ได้

---

## 1. บทสรุปผู้บริหาร

Master Blueprint v1.1 เป็น **ข้อเสนอสถาปัตยกรรมระดับสูงที่มีคุณภาพสูง** เมื่อเทียบกับเอกสารออกแบบ SaaS ทั่วไป จุดเด่นคือการคิดเรื่องความล้มเหลว (failure modes) ตั้งแต่ต้น ทั้ง tenant isolation, webhook signature, idempotency, quota race, prompt injection, SSRF, secret handling, human handover collision, durable workflow และ cost accounting เอกสารยังกล้าระบุสิ่งที่ยังไม่ตัดสินใจ (Decision Register) และแยก Automation/Integration ออกจาก MVP อย่างชัดเจนในหลักการ

แต่เมื่อประเมินในฐานะ **สัญญาสำหรับการ implement** เอกสารยังไม่พร้อม เนื่องจากมีสามปัญหาหลัก:

1. **ข้อกำหนดกับข้อเสนอปะปนกัน** — แม้มีป้าย `[SOURCE]`, `[BASELINE]`, `[RECOMMENDED]`, `[DECISION]`, `[LATER]` แต่หลายส่วนยังใช้ถ้อยคำแบบ "ควร", "แนะนำ", "ตัวอย่าง" และ "ตามนโยบาย" โดยไม่มีเจ้าของหรือหลักฐานอนุมัติ
2. **โดเมนและสิทธิ์ยังไม่ canonical** — ความเป็นเจ้าของ resource, cardinality, lifecycle และ permission keys โดยเฉพาะ Core ยังไม่ครบ ทำให้ไม่สามารถแปลงเป็น policy, migration และ test ได้โดยไม่ตีความ
3. **MVP boundary ยังไม่นิ่ง** — CRM-lite, Handover/Inbox, Support Grant, internal event/outbox และ AI tool invocation อยู่ในตำแหน่งที่ตีความได้หลายแบบ ส่งผลทั้ง scope, งบประมาณ และลำดับพัฒนา

**ข้อสรุปเชิงตัดสิน:** ใช้ Blueprint นี้เป็น **Strategic Architecture Proposal** ได้ แต่ยังใช้เป็น **Implementation Baseline** ไม่ได้ จนกว่า Product Owner จะตัดสินใจประเด็นที่ค้างและทีมสถาปัตยกรรมจะจัดทำเอกสาร baseline เฉพาะทาง (Domain, Permission, Data Access, Test) ให้สอดคล้องกัน

### 1.1 ภาพรวมจุดแข็ง 5 อันดับ

1. **Security-by-design ที่จับ failure modes สำคัญ** — tenant isolation ครอบคลุม API, queue, cache, vector, object storage และ export; webhook ตรวจ signature บน raw body; UUID ไม่ถูกใช้เป็น authorization (§§8, 10, 37)
2. **คิดเรื่อง idempotency และ recovery อย่างจริงจัง** — webhook event, payment, outbound message, usage ledger, workflow run/step และ outbox (§§10, 21, 43–44)
3. **แยกต้นทุนลูกค้าออกจากต้นทุนผู้ให้บริการ AI** — append-only ledger, quota reservation/commit, provider cost และ billable unit แยกกัน (§21)
4. **Human control และ grounded answers** — handover state, AI pause, no-answer policy, citation จาก chunk จริง และ retrieved content เป็น untrusted data (§§13, 17, 20)
5. **Scope discipline ในหลักการ** — มี Non-Goals, MVP Cut Line, Defer List และ Stage Gates; Automation/Integration ถูกทำเครื่องหมาย Proposed/LATER (§§2, 31–32, 42–53)

### 1.2 ช่องว่าง 5 อันดับที่บล็อกการ implement

1. **ไม่มี Core Permission Catalog** — §23.4 เป็น high-level matrix ที่มีคำว่า Optional/Configurable/Scoped/Limited/Permission-based โดยไม่มี permission keys หรือ object scope (§§3, 8, 23.4)
2. **โดเมนยังไม่ canonical** — Channel↔Bot, Knowledge Base↔Bot, membership-role cardinality, credential ownership และ subscription/usage ownership ยังไม่ชัด (§§9, 11, 15, 19, 22)
3. **Lifecycle/state machines ไม่ครบ** — Conversation/Handover มีสถานะซ้อนกัน; subscription, channel, document และ workflow transition ยังขาด guard/authority (§§5.5, 9.5, 12.2, 13.2, 15.2)
4. **MVP scope กำกวม** — CRM-lite และ usable handover อยู่ในผลิตภัณฑ์แต่ไม่ชัดใน MVP; Live Inbox ถูกจัดเป็น pre-paid launch; internal outbox อยู่ระหว่าง Core กับ Expansion (§§4.3, 13, 31–32)
5. **Governance status ไม่สม่ำเสมอ** — D-01..D-15 ไม่มีสถานะ; D-16..D-24 และ D-26..D-28 เป็น Proposed; D-25 ใช้ `Open`; Appendix C ใช้คำว่า Final Architecture Position ทั้งที่ยังมี decision ค้าง (§§0, 33, 52, Appendix C)

---

## 2. วิธีการวิเคราะห์และขอบเขต

การวิเคราะห์นี้ทำสามชั้น:

1. **Structural review** — อ่านครบทุกส่วน §§0–53 และ Appendices A–C แล้วจัดทำแผนที่ความครอบคลุม
2. **Architecture review** — ประเมินความสอดคล้องของ bounded contexts, ownership, lifecycle, invariants, data model, API, security และ operations
3. **Readiness review** — ประเมินว่าข้อมูลเพียงพอต่อการแตกเป็น backlog, migration, permission policy และ test plan หรือไม่

การวิเคราะห์ไม่ได้ทำสิ่งต่อไปนี้:

- ไม่แก้ไข Master Blueprint
- ไม่อนุมัติหรือเปลี่ยนสถานะ decision ใด ๆ
- ไม่กำหนดราคา โควตา KYC retention หรือ legal policy แทน Product Owner
- ไม่ implement application code
- ไม่ freeze หรือ publish baseline

รายงานประกอบที่ใช้ตรวจทานร่วม:

- [Architecture Review Report](ARCHITECTURE_REVIEW_REPORT.md)
- [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md)
- [Permission Review Report](PERMISSION_REVIEW_REPORT.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)
- [Decision Review Report](DECISION_REVIEW_REPORT.md)

---

## 3. แผนที่ความครอบคลุมของ Blueprint

สัญลักษณ์: **แข็งแรง** = ใช้เป็นทิศทางได้; **เพียงพอ** = ต้องทำให้เป็นทางการ; **ต้องแก้** = ยังไม่พร้อมใช้; **รอตัดสิน** = ขึ้นกับ Product Owner

| ส่วน | เนื้อหา | การประเมิน |
|---|---|---|
| §§0–4 | วิธีอ่าน, ผลิตภัณฑ์, เป้าหมาย, actor, scope, CRM-lite | **แข็งแรง** ด้าน positioning; **ต้องแก้** เรื่อง CRM-lite/MVP boundary |
| §5 | Plan, entitlement, quota unit, trial, proration, payment, notification | **เพียงพอ** เชิงแบบจำลอง; **รอตัดสิน** ด้านราคา/ภาษี/gateway |
| §§6–8 | Technology baseline, modular monolith, module boundaries, tenant isolation, RLS, UUIDv7 | **แข็งแรง** ด้านหลักการ; **ต้องแก้** เรื่อง canonical ownership |
| §§9–10 | LINE connection, token, credential, webhook, event processing, reply/outbound | **แข็งแรงมาก** เชิงเทคนิค; **ต้องแก้** เรื่อง channel↔bot และ failure transitions |
| §§11–14 | Bot/persona, conversation, handover, inbox, CRM-lite | **เพียงพอ** ด้านแนวคิด; **ต้องแก้** เรื่อง state machine และ scope |
| §§15–18 | Knowledge base, SSRF, chunking/embedding, retrieval, citation, ingestion/deletion | **แข็งแรง** ด้าน RAG; **ต้องแก้** เรื่อง KB↔Bot ownership |
| §§19–21 | AI gateway, provider catalog, routing, safety, prompt injection, cost/usage | **แข็งแรง** ด้าน AI platform; **รอตัดสิน** D-04/D-09 |
| §22 | Entity catalogue, fields, ERD, indexes, deletion | **ต้องแก้** เรื่องความสอดคล้องและ cardinality |
| §§23–24 | API standards, endpoints, authorization matrix, Angular architecture | **เพียงพอ**; **ต้องแก้** per-endpoint authorization |
| §§25–26 | Security, threat catalogue, secrets, encryption, audit, PDPA, KYC | **แข็งแรง** ด้าน control; **ต้องแก้** ด้าน policy/approval |
| §§27–30 | Queue, retry, scheduler, observability, testing, deployment, backup, scaling | **แข็งแรง** ด้าน operations; **เพียงพอ** ด้าน testing |
| §§31–34 | Roadmap, MVP cut line, decision register, risk register | **เพียงพอ**; **ต้องแก้** governance/gate clarity |
| §§35–38 | Laravel organization, services, invariants, runtime policy | **เพียงพอ** เป็นแนวทาง; ไม่ใช่ normative baseline |
| §§39–41 | PDF mapping, corrections, external references | **ต้องแก้** ด้าน traceability |
| §§42–53 | Automation, workflow execution, integration, AI tools, usage, UX, security, tests, roadmap, decisions, DoD | **แข็งแรง** ในฐานะ target architecture; **รอตัดสิน** ทั้งชุด |
| Appendices A–C | DoD checklist, glossary, final position | **เพียงพอ**; Appendix C ควรถูกอ่านเป็น target proposal |

---

## 4. การวิเคราะห์รายส่วน

### 4.1 Part I — Product Definition (§§1–4)

**สิ่งที่ทำได้ดี**

- กำหนดปัญหาธุรกิจและคุณค่าของผลิตภัณฑ์ชัด: ธุรกิจมี LINE OA แต่ขาดความสามารถในการสร้าง AI ที่รู้ข้อมูลธุรกิจของตน (§1.1–1.2)
- Positioning เป็น "AI Customer Engagement & Operations Layer" ไม่ใช่ general-purpose automation platform (§1.3) ทำให้ขอบเขตผลิตภัณฑ์ไม่ฟุ้ง
- มี Non-Goals ที่ชัดเจน โดยเฉพาะไม่สร้าง CRM เต็มรูปแบบ ไม่สร้าง Visual Workflow Builder ใน MVP และไม่ให้ลูกค้ารัน code อิสระ (§2.2)
- Actor model แยก Platform Staff, Tenant Staff และ LINE End User อย่างถูกต้องตามหลัก multi-tenant (§3.1–3.2)

**ช่องว่าง**

- Success Metrics ยังไม่มี target/เกณฑ์ผ่าน และตัวชี้วัดอย่าง "Correct Escalation Rate" ต้องมีนิยามก่อนวัด (§2.3)
- CRM-lite ถูกจัดเป็นส่วนหนึ่งของผลิตภัณฑ์และ Stage 3 แต่ไม่ได้อยู่ใน MVP Must Have อย่างชัดเจน (§4.3 vs §32)
- P0/P1 ใน feature catalogue ไม่ได้แปลว่า MVP โดยตรง ทำให้อ่านร่วมกับ §32 แล้วยังมีช่องตีความ

**ข้อสรุป:** Product thesis ชัดและขายได้ แต่ต้องตัดสิน MVP cut line ให้ลงตัวก่อนจัดทำ backlog

### 4.2 Part II — Business Model and Subscription (§5)

**สิ่งที่ทำได้ดี**

- แยก Plan/Plan Version/Entitlement/Subscription/Usage Period/Usage Ledger อย่างถูกต้อง ทำให้ราคาและสิทธิ์ไม่ hardcode (§5.1)
- พยายามนิยาม quota unit อย่างละเอียด: `successful_ai_reply`, human reply ไม่กิน quota, LLM failure ไม่หัก quota แต่เก็บ provider cost, retry ไม่หักซ้ำ (§5.4)
- มี subscription state machine และแยก `canceled` ออกจาก `expired` (§5.5)
- Proration ถูกระบุว่าเป็นการคำนวณ ไม่ใช่การชำระเงิน และต้องออก Invoice/Payment ผ่าน Gateway (§5.6)
- Payment webhook ต้องตรวจ signature, เก็บ event ก่อนประมวลผล, มี idempotency และ reconciliation (§5.7)

**ช่องว่าง**

- ราคา, VAT, billing cycle, overage, refund, credit, coupon และ trial extension ยังเป็น decision ทั้งหมด (§5.3, D-05, D-07, D-14)
- subscription cardinality ต่อ tenant (หนึ่ง active subscription หรือหลายอัน) ไม่ได้ระบุชัด
- การจัดการ `past_due`, `suspended`, `expired` ต่อ entitlement และการใช้งานจริงยังไม่ครบ
- ยังไม่มีรายละเอียด invoice line, tax document, credit note และ revenue recognition
- Trial abuse control ยังกว้าง; ต้องมี rate limit, device/identity signal และ activation criteria ที่วัดได้

**ข้อสรุป:** โมเดลธุรกิจและการแยกโดเมนดี แต่ยังเป็น "โครง" ที่ต้องเติมนโยบายเชิงพาณิชย์และการเงิน

### 4.3 Part III — System Architecture (§§6–8)

**สิ่งที่ทำได้ดี**

- เลือก Modular Monolith อย่างสมเหตุสมผลสำหรับช่วงแรก และเปิดทางแยก service เมื่อมีเหตุผลด้าน scale/team/security (§7.2)
- Module Boundary Catalogue ระบุ "ไม่ควรเป็นเจ้าของ" ไว้ด้วย ซึ่งช่วยป้องกัน domain leakage (§7.3)
- Tenant isolation ครอบคลุม API, queue job, cache key, vector search, object storage และ export (§8.1)
- แยก RBAC, Resource Policy, Entitlement และ State Guard ชัดเจน (§8.2)
- เตือนว่า RLS เป็น defense-in-depth ไม่ใช่สิ่งทดแทน Policy และ UUIDv7 ไม่ใช่ authorization (§8.3–8.4)

**ช่องว่าง**

- Module catalogue รวม Automation/Integration/AI Tool โดยไม่มี phase label ในขณะที่ส่วนอื่นบอกว่า LATER (§7.3)
- Cross-module transaction boundary และ event contract ยังไม่ชัด โดยเฉพาะ Billing ↔ Usage ↔ Subscription
- ยังไม่ระบุ shared database vs schema-per-tenant vs database-per-tenant; สำหรับ MVP การใช้ shared DB + tenant_id + RLS เป็นทางเลือกที่สมเหตุสมผล แต่ต้องยืนยัน
- RLS เป็น `[RECOMMENDED]` ไม่ใช่ baseline; หากไม่ใช้ ต้องมี compensating control ที่ทดสอบแล้ว
- ไม่มี architecture decision record (ADR) สำหรับการเลือก technology หรือ trade-off สำคัญ

**ข้อสรุป:** แนวทางสถาปัตยกรรมเหมาะสมกับผลิตภัณฑ์ แต่ต้องแปลง module boundaries เป็น ownership/cardinality ที่ชัดเจน

### 4.4 Part IV — LINE Integration (§§9–10)

**สิ่งที่ทำได้ดี**

- เข้าใจข้อจำกัดของ LINE จริง: หนึ่ง OA ต่อ Messaging API Channel, หนึ่ง webhook URL ต่อ Channel, การเลือก Provider มีผลระยะยาว (§9.1)
- Wizard 5 ขั้นตอนมี validation, verification, provisioning, testing และ recovery (§9.2)
- ใช้ Stateless Channel Access Token จาก Channel ID + Channel Secret พร้อมข้อควรระวังเรื่องอายุ 15 นาที, cache ฝั่ง server และไม่ส่ง token ไป frontend (§9.3)
- แยก Channel Secret ออกจาก Channel Access Token และเก็บแบบเข้ารหัส/Secret Reference (§9.4)
- Webhook ตรวจ HMAC-SHA256 บน raw body ด้วย `hash_equals`, reject ก่อน decode, บันทึก durable event ก่อนตอบ 200 (§10.1)
- Idempotency ด้วย `webhookEventId` ภายใน channel, unique constraint, inbox/outbox transaction (§10.2)
- จัดการ reply token หมดอายุด้วย Push fallback, `X-Line-Retry-Key`, outbound idempotency (§10.6)

**ช่องว่าง**

- Connection state machine ไม่มี transition สำหรับ failure/rollback/credential replacement อย่างครบถ้วน (§9.5)
- Webhook URL conflict: มีหลักการแจ้งและขออนุมัติก่อนแทนที่ แต่ยังไม่มี UX/consent/audit flow ที่ชัด (§9.6)
- Stateless token ไม่สามารถ revoke ได้เหมือน token บางประเภท จึงต้องมี incident playbook สำหรับ secret leak ที่ชัดกว่านี้
- Channel↔Bot cardinality และ inbound routing ยังไม่ชัด: ERD เปิด many-to-many แต่ยังไม่บอกว่าอนุญาตกี่ bot ต่อ channel หรือกี่ channel ต่อ bot (§22.3)
- ยังไม่ระบุ behavior เมื่อมี event ที่ไม่รองรับ (image/video/file) ใน MVP อย่างเป็นทางการ

**ข้อสรุป:** เป็นส่วนที่แข็งแรงที่สุดของ Blueprint และสามารถใช้เป็นฐานออกแบบ integration layer ได้ แต่ต้องปิด cardinality และ failure transitions

### 4.5 Part V — Bot, Conversation, Human Handover และ CRM (§§11–14)

**สิ่งที่ทำได้ดี**

- Persona ถูกแยกเป็น configuration ที่ versioned ไม่ใช่ prompt ก้อนเดียว (§11.1)
- Prompt composition มีลำดับชั้นที่ถูกต้อง: Platform Policy → Safety → Tenant Policy → Persona → Conversation → Retrieved Knowledge → User Message (§11.2)
- Publish สร้าง immutable version และ runtime อ่านเฉพาะ published version พร้อม rollback (§11.3)
- Orchestration stages ครอบคลุมการ resolve tenant/bot/session, handover check, quota, retrieval, generation, validation, send, persist (§12.1)
- Human handover มี state machine, AI suppression, assignment, internal note, pause/resume และ audit (§13)
- Lead capture ใช้ structured output + schema/permission/consent ก่อนบันทึก ไม่ให้ AI เขียน DB ตรง (§14.2)

**ช่องว่าง**

- Conversation status กับ handover state ซ้อนกัน: `assigned`/`human_active` ใน §12.2 vs `ai_active`/`waiting_for_agent`/`human_active`/`resolved` ใน §13.2
- ไม่มี authoritative transition table ที่ระบุว่าใครเปลี่ยน state, condition, side effect และ concurrent behavior
- "Assigned/Team" scope ของ Agent ยังไม่มีโมเดล team membership/assignment ที่ชัด
- CRM-lite entity catalogue ไม่ครบ: `contact_profiles`, `lead_sources`, `lead_assignments` ถูกอ้างใน §14 แต่ไม่ปรากฏครบใน §22
- Export มี safeguard ที่ดี แต่ยังไม่มี role/field/approval policy ที่ชัด
- Live Inbox ถูกจัดเป็น P1/pre-paid launch แต่ MVP ต้องมี "Usable Escalation Path" — ยังไม่นิยามว่าหมายถึงอะไร

**ข้อสรุป:** แนวคิดถูกต้องและให้ความสำคัญกับ human control แต่ต้องทำ state machine และ scope model ให้เป็นทางการ

### 4.6 Part VI — Knowledge Base และ RAG (§§15–18)

**สิ่งที่ทำได้ดี**

- แยก source/document/version/chunk/embedding profile อย่างถูกต้อง (§15, §22)
- Document lifecycle มี `last_successful_version` และ atomic version promotion ป้องกัน retrieval เห็นข้อมูลครึ่ง ๆ กลาง ๆ (§15.2, §18.1)
- Upload validation ตรวจ MIME จริง, จำกัด size/rate, malware scan, archive bomb protection, private bucket และ signed URL (§15.3)
- SSRF protection ละเอียด: scheme allowlist, block private/loopback/link-local/metadata, DNS/IP check ทุกครั้งรวมหลัง redirect, จำกัด redirect/timeout/size (§16)
- Chunking เป็น token-aware + sentence-aware รองรับภาษาไทย ไม่ใช้ character count เป็นหลัก (§17.1)
- Embedding profile แยก provider/model/version/dimension/metric และห้าม search ข้าม profile (§17.2)
- Retrieval pipeline มี tenant/bot filter ใน query เดียว, hybrid search, rerank, threshold calibration และ citation จาก chunk จริง (§17.4–17.6)

**ช่องว่าง**

- KB↔Bot cardinality ยังไม่ชัด: KB เป็นของ tenant แล้ว bot bind ได้กี่ KB? หลาย bot ใช้ KB เดียวกันได้หรือไม่? (§11, §22)
- `knowledge_chunks` มี `bot_id` หรือ `knowledge_base_id` ทำให้ ownership ไม่ชัด
- Similarity threshold ยังเป็นค่าทดลอง ต้องมี evaluation dataset และ calibration process
- ยังไม่มีนโยบายเรื่อง OCR ว่าเป็น MVP หรือไม่ (D-10)
- การลบ document ไม่ครอบคลุม backup/restore และ legal hold อย่างชัดเจน
- ยังไม่มีตัวชี้วัดคุณภาพ RAG ที่ผูกกับ release gate อย่างเป็นรูปธรรม

**ข้อสรุป:** RAG architecture มีคุณภาพสูงและคำนึงถึงภาษาไทย/SSRF/versioning ดี แต่ต้องปิด ownership และ evaluation criteria

### 4.7 Part VII — AI Platform, Routing และ Safety (§§19–21)

**สิ่งที่ทำได้ดี**

- AI Gateway เป็นจุดกลาง ลดการเรียก provider ตรงจาก business module (§19.1)
- Provider Adapter Contract เป็น normalized DTO เดียว (§19.2)
- Model Catalog แยก provider/model/price/capability/routing/health และไม่ hardcode model ID (§19.3)
- Credential strategy ตระหนักถึง platform-managed/BYOK/hybrid และผลต่อ cost/abuse/margin (§19.4)
- Key rotation, circuit breaker, 429/5xx/401 handling และ fallback policy (§19.5)
- Safety layers ครบ: input validation, intent/risk, tenant policy, retrieval access, prompt injection, output validation, tool authorization, human escalation, audit (§20.1)
- Retrieved content เป็น untrusted data และห้าม override system policy (§20.2)
- No-answer policy ชัด: ไม่แต่งราคา/เงื่อนไข, ถามเพิ่ม, handover, citation เฉพาะแหล่งจริง (§20.3)
- Cost accounting แยก customer quota จาก provider cost และมี reservation/commit (§21)

**ช่องว่าง**

- D-04 (AI key ownership) ยังไม่ตัดสิน ทำให้ schema, access control, cost attribution และ BYOK lifecycle ยังไม่นิ่ง
- ยังไม่มี data residency / provider retention policy ที่ชัด
- Fallback ระหว่าง chat models ต้องมี contract compatibility test; เอกสารบอกหลักการแต่ไม่ให้นิยาม
- Model price versioning มีแนวคิดแต่ยังไม่มี effective-date/change process
- Safety classifier versioning ถูกกล่าวถึงแต่ไม่มีรายละเอียดการประเมิน
- ยังไม่มี AI evaluation dataset จริงหรือเกณฑ์ผ่านที่วัดได้ (§29.3)

**ข้อสรุป:** AI platform design ดีและรอบคอบเรื่องต้นทุน/ความปลอดภัย แต่ยังต้องตัดสิน key ownership และสร้าง evaluation framework

### 4.8 Part VIII — Data Architecture (§22)

**สิ่งที่ทำได้ดี**

- Entity catalogue ครอบคลุมโดเมนหลักและ expansion
- Tenant Ownership Rule ระบุชัดสำหรับ automation/integration entities (§22)
- Key fields/constraints มีแนวคิดเรื่อง unique, partial index, idempotency และ composite index (§22.2, §22.4)
- Deletion/referential integrity ตระหนักถึง invoice/audit/KYC/backup (§22.5)

**ช่องว่าง**

- `automation_triggers` ปรากฏซ้ำสองครั้ง (§22.1)
- `knowledge_sources` อยู่ใน catalogue แต่ ERD ไม่มีความสัมพันธ์
- `line_channel_credentials` กับ `channel_secret_ciphertext` ใน `line_channels` ซ้ำซ้อน/กำกวม
- `ai_provider_credentials` กับ `ai_api_keys` มีชื่อต่างกันใน §19.3 กับ §22.1
- `bot_config_versions` กับ `bot_persona_versions` มีขอบเขตทับซ้อน
- Contact/lead entities ไม่ครบตาม §14
- ERD เป็น overview ที่ละหลาย entity สำคัญ (role, contact, credential, tool approval)
- ยังไม่มี migration plan, data seeding, backfill และ retention matrix

**ข้อสรุป:** เป็น logical model ที่มีประโยชน์ แต่ยังไม่ canonical พอสำหรับสร้าง migration หรือ authorization layer

### 4.9 Part IX — API และ Frontend (§§23–24)

**สิ่งที่ทำได้ดี**

- REST API versioned, error envelope, pagination/filter/sort, tenant context จาก auth, idempotency, rate limit, UTC/ISO-8601, money minor units (§23.1)
- Error envelope ไม่เปิดเผย stack trace/secret/tenant อื่น (§23.2)
- Endpoint catalogue ครอบคลุม auth, LINE, bot, knowledge, inbox, billing, automation, integration (§23.3)
- Authorization matrix ระบุว่า UI hiding ไม่ใช่ authorization (§23.4)
- Angular แยก customer portal/backoffice, ใช้ standalone/signals, typed API client, route guard เป็น UX เท่านั้น, ห้ามเก็บ secret ใน storage (§24.4)
- UX requirements ครอบคลุม wizard, secret field, quota unit, knowledge status, sandbox citation, handover state และ billing preview (§24.5)

**ช่องว่าง**

- Endpoint catalogue ไม่มี KYC, privacy request, audit, support access และ platform backoffice endpoints ครบ
- ไม่มี per-endpoint permission key, caller class, scope, state guard หรือ audit requirement
- Authorization matrix ยังมีคำว่า Optional/Configurable/Scoped/Limited/Permission-based
- ไม่มี pagination cursor/ETag/concurrency contract ที่ละเอียด
- Frontend IA ยังไม่ลงรายละเอียดหน้า/component/state management
- ยังไม่มี API contract tests หรือ OpenAPI spec

**ข้อสรุป:** มาตรฐาน API และ frontend ดี แต่ยังไม่ถึงระดับ implementable contract

### 4.10 Part X — Security, Privacy และ Compliance (§§25–26)

**สิ่งที่ทำได้ดี**

- Threat catalogue ครอบคลุม tenant isolation, credential leak, webhook spoofing, replay, SSRF, malicious file, prompt injection, cross-tenant RAG, quota race, unauthorized support, CSV injection และ insider threat (§25.2)
- Authentication/session security มี HTTPS, password hashing, email verification, reset token, rate limit, session revocation, MFA ตามความเสี่ยง (§25.3)
- Secrets management: KMS/envelope encryption, key rotation, decrypt permission, audit, mask ใน UI/log (§25.4)
- Data encryption: TLS, at rest, field-level, KYC แยก storage, connector credential ใน vault, signed URL อายุสั้น (§25.5)
- Audit logging มี actor/scope/action/resource/time/IP/diff/reason/request id และต้อง immutable (§25.6)
- PDPA design ตระหนักถึง controller/processor, data classification, privacy notice, consent, retention, DSR, breach process และ DPA (§26)

**ช่องว่าง**

- Threat catalogue ไม่ได้ map ไปยัง control/test/release gate
- Approval/SoD สำหรับ Core action ยังไม่ครบ (support grant, KYC, refund, export/delete, credential)
- Support JIT ยังไม่มี lifecycle/approver/revocation ที่สมบูรณ์
- Retention และ deletion ยังเป็น decision (D-11)
- KYC scope/reviewer/legal basis ยังเป็น decision (D-12)
- Legal/PDPA ระบุชัดว่าไม่ใช่คำรับรองทางกฎหมาย แต่ทีมยังต้องมี legal review จริง

**ข้อสรุป:** Security architecture แข็งแรงเชิงหลักการ แต่ยังต้องแปลงเป็น policy และ test ที่ตรวจสอบได้

### 4.11 Part XI — Operations, Quality และ Deployment (§§27–30)

**สิ่งที่ทำได้ดี**

- Queue แยกตาม workload: line-webhook, conversation, ai-generation, knowledge-extract, knowledge-embedding, billing, notifications, exports, maintenance (§27.1)
- Retry policy: retry เฉพาะ transient error, exponential backoff + jitter, max attempts/age, DLQ, idempotent jobs, manual replay with permission (§27.2)
- Scheduler jobs ครอบคลุม trial, renewal, reconciliation, usage rollover, provider health, cleanup, retention, SLA (§27.3)
- Observability: structured logs, metrics, traces, request/correlation id, tenant reference แบบ pseudonymous (§28.1)
- Metrics/alerts/runbooks ครบทั้ง LINE, AI, knowledge, business, platform และ automation (§28.2–28.4)
- Test layers: unit, feature/API, integration, contract, E2E, security, load, AI evaluation (§29.1)
- Mandatory security tests 12 ข้อครอบคลุม tenant isolation, RAG, queue context, signature, duplicate event/payment, SSRF, archive bomb, AI/human collision, output leak, secret log, quota race (§29.2)
- Deployment units, environment separation, backup/PITR, restore drill, scaling strategy (§30)

**ช่องว่าง**

- Test strategy ยังเป็นรายการ ไม่ใช่ traceability matrix จาก requirement → permission → test
- Mandatory security tests ยังไม่ครอบคลุม export/download, KYC, support JIT, approval SoD, audit completeness และ authorization race
- ไม่มี SLO/SLA/RTO/RPO ตัวเลข (เหมาะสมที่จะรอ decision แต่ต้องมี owner)
- Load test targets และ capacity model ยังไม่ระบุ
- Backup/restore ต้องทดสอบจริงก่อนเปิด paid launch

**ข้อสรุป:** Operations design ดีมาก แต่ testing ต้องยกระดับเป็นแผนที่ตรวจสอบได้

### 4.12 Part XII — Delivery Plan และ Governance (§§31–34)

**สิ่งที่ทำได้ดี**

- Roadmap แบ่ง Stage 0–9 พร้อม deliverables และ exit criteria (§31)
- MVP Cut Line แยก Must Have / Should Have / Defer อย่างชัดเจนในหลักการ (§32)
- Decision Register D-01..D-28 ครอบคลุมประเด็นสำคัญ (§33)
- Risk Register มี likelihood/impact/mitigation/owner (§34)
- Stage 6+ สำหรับ Automation/Integration ถูกแยกจาก Core อย่างชัดเจน

**ช่องว่าง**

- Stage 0 มีงาน foundation ที่ต้องเริ่มก่อน แต่ข้อความ "อนุมัติ Decision Register ก่อน Implement" อาจถูกอ่านเป็นการบล็อกทั้งหมด (§31 vs §33/final)
- D-01..D-15 ไม่มี status/owner/date/evidence
- D-16..D-28 เป็น Proposed; D-25 ใช้ `Open` ซึ่งไม่ใช่ state ที่ governance directive อนุญาต
- MVP ยังกำกวมเรื่อง CRM-lite, Handover/Inbox, Support Grant และ internal event/outbox
- Appendix C ใช้คำว่า Final Architecture Position ทั้งที่ decision ยังค้าง
- Risk Register ยังไม่มี trigger/early warning indicator และ owner ที่ชัดเจนในบางรายการ

**ข้อสรุป:** Roadmap มีโครงดี แต่ governance ต้องทำ decision log และ stage gate ให้ชัดก่อนเริ่มงานจริง

### 4.13 Part XIII — Reference Implementation Notes (§§35–38)

**สิ่งที่ทำได้ดี**

- Laravel module structure สอดคล้องกับ bounded contexts (§35)
- Core services list ช่วยให้เห็น responsibility ของแต่ละส่วน (§36)
- Implementation invariants 25 ข้อมีค่ามากและควรแปลงเป็น automated tests (§37)
- Runtime decision policy แสดงลำดับการตัดสินใจใน conversation path (§38)

**ช่องว่าง**

- Code organization เป็น "Suggested" ไม่ใช่ baseline
- Service list บางส่วนทับซ้อน/ยังไม่นิยาม interface
- Invariants ผสม Core และ LATER (workflow/AI tool)
- ยังไม่มีตัวอย่าง transaction boundary, error handling, retry/compensation ในโค้ดจริง

**ข้อสรุป:** เป็นแนวทางที่มีประโยชน์ แต่ต้องไม่ถูกตีความเป็นข้อกำหนดที่อนุมัติแล้ว

### 4.14 Part XIV — Source Traceability และ References (§§39–41)

**สิ่งที่ทำได้ดี**

- พยายาม map หน้า PDF ไปยัง section ของ Blueprint (§39)
- ระบุ correctionสำคัญที่ทำระหว่าง consolidation (§40)
- อ้างอิงเอกสาร LINE/Laravel/Angular อย่างเป็นทางการ (§41)

**ช่องว่าง**

- การ map เป็นช่วงหน้ากว้าง ไม่มี requirement ID หรือ claim-level trace
- หลายช่วงหน้าไม่ถูก map (เช่น 33–40, 69–89, 102–128)
- §§42–53 อ้างอิง Make.com แต่ไม่มี source URL ที่ระบุวันที่ใน §41
- ไม่พบ `manual.pdf` ใน workspace จึงตรวจสอบย้อนกลับไม่ได้
- ไม่มี matrix ว่า requirement ใดเป็น source-derived, recommendation หรือ assumption

**ข้อสรุป:** Traceability ยังไม่พอสำหรับ audit หรือการตรวจสอบ requirement coverage

### 4.15 Part XV — Automation และ Integration Expansion (§§42–53)

**สิ่งที่ทำได้ดี**

- กำหนดหลักการชัด: ไม่ clone Make.com, ไม่ arbitrary code, ไม่ให้ AI เป็น authorization engine, published workflow immutable, run/step durable (§§42, 43)
- Workflow definition เป็น typed graph, JSON Schema, cycle validation และ versioning (§43.3–43.4)
- Event envelope มี event_id, schema_version, tenant_id, correlation/causation, idempotency (§43.6)
- Outbox pattern และ at-least-once delivery พร้อม idempotent consumer (§43.7)
- Run/step state machine, retry/resume/replay/compensation แยกความหมายชัด (§43.8–43.9)
- Delay/wait ไม่ครอง worker; approval มี expiry/reason/audit (§43.10)
- Concurrency/resource limits และ failure semantics (§43.11–43.12)
- Workflow execution design ระบุว่า queue ไม่ใช่ state store, worker ต้อง lease/recover (§44)
- Integration architecture มี connector contract, OAuth lifecycle, egress/SSRF, webhook delivery (§45)
- AI tool governance มี allowlist/schema/runtime auth/risk/approval/audit (§46)
- Automation usage แยก meter จาก AI reply และ provider cost (§47)
- Security/test/roadmap/DoD สำหรับ expansion ครบ (§§49–53)

**ช่องว่าง**

- ขอบเขตใหญ่เกินกว่าจะทำพร้อม Core และยังไม่มี capacity/cost/staffing model
- Permission catalog ใน §43.14 ละเอียดแต่ยังเป็น Proposed ไม่ใช่ approved
- บาง concept ซ้ำกับ Core เช่น approval, event, audit, secret management
- ยังไม่มี migration path จาก Core data model ไปสู่ automation entities
- ยังไม่มี compatibility policy ระหว่าง workflow version กับ connector version อย่างละเอียด
- ยังไม่มี operational ownership model สำหรับ connector marketplace/Workflow runtime
- D-16..D-28 ยังไม่ได้รับการอนุมัติ และบางข้อ (D-25) ยังไม่มีสถานะที่ถูกต้อง

**ข้อสรุป:** เป็น target architecture ที่มีคุณภาพสูงและคิดถึง failure modes ดี แต่ยังไม่ควรเริ่มสร้างก่อน Core เสถียรและมีข้อมูลต้นทุน/ความต้องการลูกค้า

### 4.16 Appendices A–C

**สิ่งที่ทำได้ดี**

- DoD checklist ครอบคลุม product/security/reliability/AI/automation
- Glossary ช่วยลดความกำกวมของคำสำคัญ
- Final Architecture Position สรุป technology/architecture ได้กระชับ

**ช่องว่าง**

- DoD บางข้อยังเป็น binary checkbox ที่ไม่มีหลักฐาน/owner
- Glossary ไม่ได้นิยามคำทางธุรกิจ/กฎหมายทั้งหมด
- Appendix C ใช้คำว่า "Final" ซึ่งอาจทำให้เข้าใจว่าอนุมัติแล้ว ทั้งที่ยังมี decision ค้าง

---

## 5. จุดแข็งเชิงสถาปัตยกรรม

1. **Tenant isolation ถูกออกแบบเป็นชั้น ๆ** — API, policy, queue, cache, vector, storage, export, logs และ AI context (§§8, 37)
2. **Webhook ingress มีความถูกต้องเชิงความปลอดภัย** — raw body signature, constant-time compare, durable inbox, idempotency, fast ack (§10)
3. **Quota และต้นทุนเป็น first-class domain** — reservation/commit, append-only ledger, provider cost แยกจาก billable unit (§21)
4. **Human control ไม่ใช่ afterthought** — handover state, AI pause, agent assignment, internal note, audit (§13)
5. **RAG คำนึงถึงคุณภาพภาษาไทยและความถูกต้องของ citation** — token/sentence-aware chunking, embedding profile isolation, hybrid retrieval, citation จาก chunk จริง (§17)
6. **AI safety หลายชั้น** — input validation, risk classification, untrusted retrieval, output guard, no-answer, escalation (§20)
7. **Operational realism** — queue แยก workload, DLQ, replay, runbook, backup restore drill, release gates (§§27–30)
8. **Automation design คิดถึง durability** — immutable version, durable run/step state, checkpoint, lease, recovery, idempotency (§§43–44)
9. **ไม่หลงไปทำ Make clone** — กำหนด positioning และ non-goals ชัดเจน (§§2.2, 42)
10. **มี Decision/Risk Register** — กล้าเปิดเผยสิ่งที่ยังไม่รู้ แทนการแต่งตัวเลขหรือ policy ขึ้นมาเอง (§§33–34)

---

## 6. ช่องว่างและจุดอ่อนเชิงสถาปัตยกรรม

| # | ช่องว่าง | ความรุนแรง | อ้างอิง |
|---|---|---|---|
| G-01 | Core Permission Catalog ไม่ครบ; role matrix เป็น high-level | วิกฤต | §§3, 8, 23.4 |
| G-02 | Domain ownership/cardinality ไม่ canonical (Channel↔Bot, KB↔Bot, role, credential, subscription/usage) | วิกฤต | §§9, 11, 15, 19, 22 |
| G-03 | Lifecycle/state machine ไม่ครบและซ้อนกัน (conversation/handover, subscription, channel, document) | สูง | §§5.5, 9.5, 12.2, 13.2, 15.2 |
| G-04 | Entity catalogue/ERD ไม่สอดคล้อง (duplicate, missing, ambiguous) | สูง | §22 |
| G-05 | MVP boundary กำกวม (CRM-lite, handover/inbox, support grant, event/outbox, AI tool) | สูง | §§4.3, 13, 31–32, 42–46 |
| G-06 | Governance status ไม่สม่ำเสมอ (D-01..D-15 ไม่มีสถานะ, D-25 Open, Appendix C Final) | สูง | §§0, 33, 52, Appendix C |
| G-07 | Traceability หยาบและต้นฉบับ PDF ไม่มีใน workspace | กลาง-สูง | §§39–41 |
| G-08 | Test strategy ไม่ trace กับ permission/rule; security tests ไม่ครบ Core | สูง | §§29, 50 |
| G-09 | Approval/SoD และ Support JIT ยังไม่ครบสำหรับ Core | สูง | §§25, 37, 43.14, 49.3 |
| G-10 | Retention/KYC/regulated industry ยังเป็น decision | สูง | §§22.5, 26, D-11..D-13 |
| G-11 | Billing/pricing/quota unit ยังไม่ยืนยัน | สูง | §5, D-05..D-07, D-14 |
| G-12 | AI evaluation และ acceptance threshold ยังไม่มี | กลาง | §29.3 |
| G-13 | Frontend/API contract ยังไม่ละเอียดพอสำหรับ implement | กลาง | §§23–24 |
| G-14 | Automation expansion ใหญ่เกินไปเมื่อเทียบกับ capacity และยังไม่มี cost/staffing model | สูง (ถ้าเริ่มเร็ว) | §§42–53 |
| G-15 | Source fidelity และ claim-level classification ยังไม่พอ | กลาง | §§0, 39 |

---

## 7. ความขัดแย้งภายในที่สำคัญ

| # | ความขัดแย้ง | ฝั่ง A | ฝั่ง B | ผลกระทบ | ต้องตัดสิน |
|---|---|---|---|---|---|
| C-01 | สถานะเอกสาร | "Proposed Architecture Baseline" (§0) | "Core Product Baseline" + Appendix C "Final Architecture Position" | อาจถูกอ่านว่าอนุมัติแล้ว | นิยาม baseline/approval ให้ชัด |
| C-02 | Decision gate | "อนุมัติ Decision Register ก่อน Implement" (§33/final) | Stage 0 เริ่ม foundation ได้ (§31) | บล็อกงานทั้งหมดหรือทำให้ข้าม gate | กำหนด decision-specific gate |
| C-03 | Event/outbox | Core reliability ใช้ outbox ได้ (§32) | Event Platform/Event Center เป็น LATER (§4.1, §42–43) | อาจสร้างเกิน scope หรือขาด reliability | แยก internal outbox vs customer event registry |
| C-04 | AI tools | §20.5 กำหนด action safety ใน Core | §46 เป็น expansion; §46.6 ระบุ knowledge.search/handover เป็น Core capability | สับสนว่า Tool Gateway อยู่ MVP หรือ LATER | แยก internal call vs model-invoked tool |
| C-05 | CRM-lite | ผลิตภัณฑ์/Stage 3 มี CRM-lite (§1, §14, §31) | MVP Must Have ไม่มี CRM-lite (§32) | scope บานหรือขาดคุณค่า | กำหนด CRM-lite ขั้นต่ำใน MVP |
| C-06 | Handover | MVP ต้องมี usable escalation path (§32) | Live Inbox/Assignment อยู่ pre-paid launch (§32) | MVP อาจหยุด AI โดยไม่มีคนรับ | กำหนด minimum handover |
| C-07 | Bot ต่อ Plan | G-02 "หลายตัวตาม Plan" (§2.1) | "One Bot per allowed Plan" (§32) | เข้าใจจำนวน bot ผิด | ยืนยัน entitlement |
| C-08 | Channel/Bot | ERD many-to-many (§22.3) | หนึ่ง OA หนึ่ง Messaging API Channel (§9.1) | routing/ownership กำกวม | กำหนด cardinality |
| C-09 | KB/Bot | Bot มี Knowledge Base Binding (§11) | ERD ไม่มี Bot↔KB relation; chunk มี bot_id หรือ kb_id (§22) | cross-bot leakage หรือ deletion ผิด | กำหนด ownership |
| C-10 | Role model | `tenant_memberships.role_id` (§22.2) | `membership_roles` M:N (§22.1) | ประเมินสิทธิ์ไม่ตรงกัน | เลือก cardinality |
| C-11 | Credential entities | `line_channel_credentials` (§22.1) | secret fields ใน `line_channels` (§9.4, §22.2) | จัดเก็บ/rotate ซ้ำซ้อน | เลือกแบบเดียว |
| C-12 | AI credentials | `ai_provider_credentials` (§22.1) | `ai_api_keys` (§19.3) | schema/access สับสน | ยุบเป็น entity เดียว |
| C-13 | D-25 state | `Open` (§52) | Governance vocabulary ไม่มี Open | ติดตามสถานะไม่ได้ | normalize เป็น UNDER_REVIEW/PROPOSED |
| C-14 | Appendix C | "Final" | Decision Register ยังค้าง | เข้าใจผิดว่าอนุมัติแล้ว | ระบุว่าเป็น target position |

---

## 8. การประเมินความพร้อมเชิงสถาปัตยกรรม

การให้คะแนนเป็นการตัดสินเชิงบรรณาธิการ ไม่ใช่การวัดทางวิศวกรรมหรือ SLA

| มิติ | ระดับ | เหตุผล |
|---|---|---|
| Product vision & scope | **A-** | positioning ชัด, non-goals ดี; MVP boundary ยังไม่นิ่ง |
| Business model & billing | **C** | โครงดี แต่ราคา/quota/gateway/tax ยังไม่ตัดสิน |
| Domain model | **C** | entity catalogue กว้าง แต่ ownership/cardinality/lifecycle ไม่ครบ |
| Tenant isolation & authorization | **B-** | หลักการแข็งแรงมาก; permission catalog และ resource scope ยังขาด |
| LINE integration | **A-** | ละเอียดและ realistic; เหลือ failure transitions/cardinality |
| Conversation & handover | **B-** | human control ดี; state model ยังซ้อน |
| Knowledge & RAG | **B+** | versioning/SSRF/citation ดี; ownership/evaluation ยังขาด |
| AI platform & safety | **A-** | gateway/routing/safety/cost ดี; key ownership/eval ยังค้าง |
| Data architecture | **C+** | logical model มีประโยชน์ แต่ยังไม่ canonical |
| API & frontend | **B-** | standards ดี; per-endpoint auth/contract ยังขาด |
| Security & privacy | **B+** | controls รอบด้าน; policy/approval/retention ยังไม่ครบ |
| Operations & observability | **A-** | queue/runbook/metrics/deployment ครบ |
| Testing & quality gates | **C+** | strategy ดี แต่ traceability/coverage ยังไม่พอ |
| Delivery governance | **B-** | roadmap/decision register ดี; status/gate ยังกำกวม |
| Automation & integration expansion | **B** | target architecture แข็งแรง; ยังไม่อนุมัติและใหญ่เกินไป |

**Overall readiness:** ยังไม่พร้อมเป็น Implementation Baseline; พร้อมเป็น Strategic Architecture Proposal สำหรับ PO review

---

## 9. ความเสี่ยงหลักและจุดเฝ้าระวัง

| ความเสี่ยง | ทำไมสำคัญ | สัญญาณเตือน | แนวทางลดความเสี่ยง |
|---|---|---|---|
| Cross-tenant leakage | กระทบความเชื่อมั่นและกฎหมาย | พบ resource ที่ไม่มี tenant filter; test coverage ไม่ครบ | ทำ resource inventory + permission/access matrix + regression tests ทุก endpoint/job |
| MVP scope บาน | งบประมาณและเวลาเบี่ยง | CRM-lite/Inbox/Automation ถูกเพิ่มระหว่างทาง | freeze MVP cut line; change control |
| Billing/quota dispute | รายได้และความน่าเชื่อถือ | นิยาม successful reply ไม่ตรงกับ invoice | ตัดสิน D-06 และทำ ledger reconciliation |
| AI cost overrun | margin ติดลบ | ไม่มี spend limit ต่อ tenant/bot | ใช้ reservation/commit, budget alert, circuit breaker |
| LINE webhook conflict | ลูกค้าระบบเดิมหยุดทำงาน | ไม่มี consent/rollback flow | ทำ preflight + consent + audit + rollback |
| Compliance/KYC overcollection | ความเสี่ยงทางกฎหมาย | เก็บเอกสารมากเกินจำเป็น | risk-based KYC + retention/legal review |
| Automation scope creep | ทีมกระจายและ Core ช้า | เริ่มสร้าง workflow engine ก่อน Core เสถียร | gate ตาม Stage 6+ และ D-16..D-28 |
| Operational complexity | incident/support สูง | queue/connector เยอะก่อนมีลูกค้า | เริ่มจาก Core queues และ generic webhook |
| Source drift | requirement คลาดเคลื่อน | ไม่มี requirement ID/source trace | ทำ traceability matrix และเก็บ manual.pdf |
| Vendor/model change | คำตอบ/ต้นทุนเปลี่ยน | model deprecation/price change | model catalog versioning + evaluation |

---

## 10. สถานะการตัดสินใจและสิ่งที่ยังบล็อก

### 10.1 สถานะตาม Blueprint

- **D-01..D-15**: ไม่มีสถานะ/owner/date/evidence ในตาราง §33.1; ต้องถือเป็น **UNDER_REVIEW** ในเชิง governance จน PO บันทึกผล
- **D-16..D-24 และ D-26..D-28**: ระบุเป็น **PROPOSED** (§52)
- **D-25**: ระบุ `Open` (§52) ซึ่งไม่อยู่ใน state vocabulary; ควร normalize เป็น `UNDER_REVIEW` หรือ `PROPOSED` ตามการตัดสินของ PO
- **ไม่มีรายการใดเป็น APPROVED** ในเอกสารที่ตรวจ

### 10.2 สิ่งที่ถูกบล็อกหากไม่ตัดสิน

| Decision | สิ่งที่ถูกบล็อก |
|---|---|
| D-01/D-02/D-03 | LINE connection UX, token lifecycle, webhook conflict handling |
| D-04 | AI credential schema, cost attribution, BYOK access model |
| D-05/D-06/D-07 | Pricing, quota, invoice, payment, margin |
| D-08 | Core permission catalog, role model, access matrix |
| D-09 | Embedding schema, re-embedding, retrieval compatibility |
| D-10 | Knowledge ingestion scope, OCR, parser limits |
| D-11 | Retention, deletion, backup/restore, audit |
| D-12 | KYC scope, reviewer access, evidence storage |
| D-13 | Regulated industry policy, AI safety limits |
| D-14 | Trial lifecycle and abuse controls |
| D-15 | Paid/public launch gate |
| D-16..D-28 | Automation/Integration implementation and pricing |

### 10.3 สิ่งที่ทำได้ก่อนโดยไม่ต้องอนุมัติ decision

- จัดทำ **canonical entity dictionary + ownership/cardinality draft** เพื่อให้ PO ตรวจ
- จัดทำ **Core permission catalog draft** และ **data access matrix draft** โดยยังไม่ถือเป็น approved
- จัดทำ **state machine specification** สำหรับ conversation/handover/subscription/channel/document
- จัดทำ **test traceability matrix** จาก invariant → test
- จัดทำ **source traceability package** และขอ `manual.pdf` ฉบับอ้างอิง
- จัดทำ **architecture decision record (ADR)** สำหรับ technology choices
- ทำ **prototype/spike** เพื่อวัดความเสี่ยงทางเทคนิค (ไม่ใช่ production implementation)

ข้อควรระวัง: งานเหล่านี้เป็น "draft เพื่อการตัดสินใจ" ไม่ใช่ baseline ที่อนุมัติแล้ว

---

## 11. ข้อเสนอแนะเชิงลำดับความสำคัญ

### P0 — ก่อนประกาศ Baseline หรือเริ่ม Stage 0 อย่างเป็นทางการ

1. **Governance reset**: นิยามคำว่า Baseline, Approved, Proposed, Under Review, Deferred, Rejected ให้ชัด; อัปเดต Decision Log ให้ D-01..D-28 มีสถานะ/owner/evidence
2. **ตัดสิน MVP cut line**: CRM-lite, Handover/Inbox, Support Grant, internal event/outbox, AI tool invocation
3. **ตัดสิน D-01..D-15** หรืออย่างน้อยระบุว่าข้อใดบล็อก stage ใด
4. **จัดทำ Domain Architecture v0.1**: entity ownership, cardinality, lifecycle, invariants
5. **จัดทำ Core Permission Catalog + Data Access Matrix v0.1**
6. **แก้ความไม่สอดคล้องของ Entity Catalogue/ERD** และเลือก credential/role model
7. **ขอ/ระบุ `manual.pdf` ฉบับอ้างอิง** และทำ requirement ID traceability

### P1 — ก่อนเริ่ม Stage 1–2

8. **State machine specification** สำหรับ LINE connection, conversation, handover, subscription, document
9. **API contract + per-endpoint authorization matrix**
10. **Test plan ที่ trace กับ rule/invariant** รวม security tests ที่ขาด
11. **AI evaluation dataset และเกณฑ์ผ่าน**
12. **Retention/KYC/legal review plan**
13. **Data migration/seed/backfill plan**

### P2 — ก่อน Paid Public Launch

14. **Billing/pricing validation** ด้วยต้นทุนจริงและ customer research
15. **Load test, restore drill, incident runbook rehearsal**
16. **Support JIT/SoD policy และ audit completeness test**
17. **Cost/margin dashboard และ reconciliation process**
18. **Stage gate criteria สำหรับ Automation/Integration** (ยังไม่เริ่มสร้าง)

---

## 12. คำถามที่ Product Owner ต้องตอบ

1. LINE OA ownership model เป็น customer-owned เป็นหลัก หรือมี managed setup add-on?
2. Token strategy จะใช้ Stateless Channel Access Token อย่างเดียว หรือมี fallback/rotation policy?
3. หากลูกค้ามี webhook เดิมอยู่ ใครอนุมัติการแทนที่ และ rollback อย่างไร?
4. AI key ownership เป็น platform-managed, BYOK หรือ hybrid?
5. ราคา/รอบบิล/VAT/overage/refund/credit เป็นอย่างไร?
6. "Successful AI reply" นิยามสุดท้ายคืออะไร (API accepted, delivered, หรือ confirmed)?
7. Payment gateway เจ้าใด และ reconciliation เป็นอย่างไร?
8. Tenant role model มีกี่ role, หนึ่ง membership มีได้กี่ role, platform role แยกอย่างไร?
9. Embedding model เริ่มต้นคืออะไร และแผนเปลี่ยน model เป็นอย่างไร?
10. Parser/OCR รองรับไฟล์ประเภทใด ขนาดเท่าใด และมีค่าใช้จ่ายอย่างไร?
11. Retention ของ chat/knowledge/KYC/logs/audit เป็นเท่าใด และ deletion/backup ทำงานอย่างไร?
12. KYC ต้องเก็บอะไร ใครตรวจ ใครเข้าถึง และเก็บนานเท่าใด?
13. อุตสาหกรรมใดอนุญาต/จำกัด และมีข้อจำกัด AI อย่างไร?
14. MVP มี CRM-lite และ Handover แบบใดแน่?
15. Automation/Integration จะเริ่มเมื่อใด และมีเกณฑ์อะไร?

---

## 13. ข้อสรุปสุดท้าย

Master Blueprint v1.1 มีคุณค่าสูงในฐานะ **แผนที่สถาปัตยกรรมและรายการความเสี่ยง** ที่ทีมสามารถใช้สนทนากับ Product Owner, Security, Legal และ Engineering ได้อย่างมีประสิทธิภาพ จุดแข็งที่แท้จริงไม่ใช่จำนวนหัวข้อ แต่เป็นวิธีคิดเรื่อง tenant isolation, failure recovery, idempotency, human control และต้นทุน ซึ่งเป็นสิ่งที่โปรเจกต์ SaaS จำนวนมากมองข้าม

อย่างไรก็ตาม เอกสารนี้ยัง **ไม่ควรถูกใช้เป็นสัญญา implement โดยตรง** เพราะยังมีช่องว่างเชิง normative หลายจุดที่ทำให้ทีมต่างคนต่างตีความได้ โดยเฉพาะ permission catalog, domain ownership, state machines, MVP boundary และ decision status

**คำแนะนำที่ตรงที่สุด:** อย่าเพิ่งเริ่มเขียนโค้ด production จาก Blueprint นี้ทั้งฉบับ ให้ทำสามสิ่งก่อน:

1. ให้ Product Owner ตัดสินใจประเด็น P0 และบันทึกเป็น decision log ที่มีสถานะชัดเจน
2. แปลง Blueprint เป็นเอกสาร baseline เฉพาะทาง (Domain, Permission, Data Access, Test) ที่มี rule ID และ traceability
3. ทำ prototype/spike เฉพาะจุดเสี่ยงสูงเพื่อลดความไม่แน่นอนทางเทคนิค

เมื่อทำสามสิ่งนี้เสร็จ Blueprint v1.1 จะกลายเป็นฐานที่แข็งแรงสำหรับการพัฒนา Stage 0–5 ได้จริง และจะเป็นรากฐานที่ดีสำหรับ Automation/Integration ในอนาคตโดยไม่ต้องรื้อสถาปัตยกรรม

---

## ภาคผนวก — สรุปหนึ่งบรรทัดต่อส่วน

| ส่วน | สรุป |
|---|---|
| §§0–4 | ผลิตภัณฑ์ชัด แต่ MVP/CRM-lite ต้องตัดสิน |
| §5 | โมเดล billing ดี แต่ตัวเลข/นโยบายยังไม่ตัดสิน |
| §§6–8 | Monolith + tenant isolation เหมาะสม; module/ownership ต้อง canonical |
| §§9–10 | LINE integration แข็งแรงที่สุด; เหลือ failure/cardinality |
| §§11–14 | Human control ดี; state/scope ต้องเป็นทางการ |
| §§15–18 | RAG ดี; ownership/evaluation ต้องชัด |
| §§19–21 | AI platform ดี; key ownership/eval ต้องตัดสิน |
| §22 | Logical model กว้าง; ยังไม่ canonical |
| §§23–24 | Standards ดี; per-endpoint auth/contract ยังขาด |
| §§25–26 | Security controls ดี; policy/approval/retention ยังไม่ครบ |
| §§27–30 | Operations แข็งแรง; testing ต้องทำ traceability |
| §§31–34 | Roadmap ดี; governance/gate ต้องชัด |
| §§35–38 | แนวทางมีประโยชน์; ไม่ใช่ baseline |
| §§39–41 | Traceability ยังหยาบ; ต้องมี source จริง |
| §§42–53 | Target architecture ดี; ยังไม่อนุมัติและใหญ่เกินไป |
| A–C | Checklists/glossary ดี; Appendix C ไม่ควรเรียกว่า Final |

---

**สถานะการวิเคราะห์:** เสร็จสมบูรณ์ในระดับเอกสาร ไม่มีการอนุมัติ decision, ไม่มีการ implement code และไม่มีการ freeze baseline
