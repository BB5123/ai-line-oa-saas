# MASTER SYSTEM BLUEPRINT
# Multi-Tenant AI Chatbot SaaS for LINE Official Account (LINE OA)

> **ชื่อเอกสาร:** Master System Blueprint — AI LINE OA SaaS Platform  
> **เวอร์ชัน:** 1.1  
> **วันที่ปรับปรุง:** 21 พฤศจิกายน 2026  
> **แหล่งข้อมูลหลัก:** `manual.pdf` (159 หน้า), การวิเคราะห์เปรียบเทียบ Make.com และข้อเสนอขยาย Product Architecture  
> **สถานะ:** Proposed Architecture Baseline — ส่วน v1.0 คงเป็น Core Product Baseline; ส่วน Automation/Integration ใน v1.1 เป็น Proposed Expansion Baseline ที่ต้องอนุมัติก่อน Implement

### Version History

| Version | วันที่ | สาระสำคัญ |
|---|---|---|
| 1.0 | 21 พฤศจิกายน 2026 | รวมและปรับปรุงแนวคิด AI LINE OA SaaS จาก `manual.pdf` 159 หน้า |
| 1.1 | 21 พฤศจิกายน 2026 | เพิ่ม Event-Driven Automation, Workflow Execution/Recovery, Connector Framework, AI Tool Governance, Automation Metering, Permission/API/Security/Testing/Roadmap และ Make.com benchmark positioning โดยไม่ขยาย MVP เดิม |

## 0. วิธีอ่านเอกสารและระดับความแน่นอน

**ขอบเขต Version 1.1:** ส่วน §§1–41 เป็นการคง/ปรับ Core Blueprint จาก v1.0; ส่วน §42 เป็นต้นไปเป็น Proposed Expansion สำหรับ Automation/Integration; ทั้งสองส่วนใช้ร่วมกันแต่มี Stage Gate แยกกัน

เอกสารนี้สังเคราะห์เนื้อหาจาก PDF ซึ่งมีทั้งแนวคิดผลิตภัณฑ์ ข้อกำหนด หน้าจอตัวอย่าง โค้ดตัวอย่าง และแนวทางพัฒนาที่ปรากฏซ้ำหลายรอบ ไม่ใช่การนำโค้ดทั้งหมดมาเรียงต่อกัน แต่เป็นการรวมให้เป็นแบบจำลองระบบเดียว

Version 1.1 เพิ่มแนวคิด Automation/Integration จากการใช้ Make.com เป็น Reference Benchmark ในระดับรูปแบบสถาปัตยกรรม เช่น Trigger, Filter, Router, Action, Execution History, Recovery, Templates และ Connector Ecosystem โดย **ไม่ถือเป็นข้อกำหนดให้สร้าง Make.com Clone** และไม่เปลี่ยน Core Product หรือ MVP Cut Line เดิม

| ป้ายกำกับ | ความหมาย |
|---|---|
| **[SOURCE]** | ประเด็นที่มีอยู่ในเอกสารต้นฉบับ |
| **[BASELINE]** | ข้อสรุปที่ควรกำหนดเป็นมาตรฐานกลาง |
| **[RECOMMENDED]** | ข้อเสนอเพิ่มเติมเพื่อความปลอดภัย/การดูแลระยะยาว |
| **[DECISION]** | เรื่องที่เจ้าของผลิตภัณฑ์ต้องเลือกหรืออนุมัติ ห้าม AI Agent ตัดสินแทน |
| **[LATER]** | ความสามารถที่ควรเตรียมทางสถาปัตยกรรม แต่ไม่จำเป็นใน MVP |

### ข้อจำกัด

1. โค้ดใน PDF มาจากหลายช่วงการสนทนา ไม่ได้ทดสอบรวมเป็น Repository เดียว ห้ามถือเป็น Production Code พร้อมใช้
2. ราคา โควตา ชื่อโมเดล AI และเพดานการใช้งานใน PDF เป็นตัวอย่าง/ข้อเสนอ ไม่ใช่ค่าที่อนุมัติแล้ว
3. ข้อกำหนด LINE API ในเอกสารนี้ปรับตามเอกสารทางการที่ตรวจสอบ ณ 21 พฤศจิกายน 2026; ต้องตรวจซ้ำก่อน Implement
4. ส่วนกฎหมาย/PDPA เป็นข้อกำหนดเชิงออกแบบ ไม่ใช่คำรับรองการปฏิบัติตามกฎหมาย ต้องให้ผู้เชี่ยวชาญตรวจทาน
5. ความสามารถ Automation/Connector/AI Tools ใน v1.1 เป็น Target Architecture สำหรับการขยายหลัง Core Product; รายละเอียด Connector, Quota, Pricing, Execution Limits และ Approval Policy ยังต้องผ่าน Decision Register ก่อนเปิดใช้
6. Benchmark จาก Make.com ใช้เพื่อศึกษา Pattern และ UX เท่านั้น ห้ามคัดลอก UI, Code, Proprietary Protocol หรือถือว่าความสามารถ/ราคา/ข้อจำกัดของ Make เป็นข้อเท็จจริงถาวร

---

# PART I — PRODUCT DEFINITION

## 1. Executive Summary

### 1.1 แนวคิดผลิตภัณฑ์

**[SOURCE]** ผลิตภัณฑ์คือแพลตฟอร์ม SaaS สำหรับให้ธุรกิจสร้างและบริหาร AI Chatbot ที่เชื่อมต่อกับ LINE Official Account ได้ด้วยตนเอง โดยไม่จำเป็นต้องรู้รายละเอียด Webhook, AI Provider, Vector Database หรือ RAG

ผู้ใช้ควรทำงานหลักได้ดังนี้:

1. สมัครบัญชีและสร้าง Workspace ของธุรกิจ
2. เชื่อมต่อ LINE OA ที่ธุรกิจเป็นเจ้าของ
3. สร้าง Bot และกำหนดบุคลิก น้ำเสียง ขอบเขต และเงื่อนไขการตอบ
4. อัปโหลดเอกสารหรือเพิ่มแหล่งความรู้
5. ทดลองถาม-ตอบผ่าน Sandbox พร้อมเห็นแหล่งอ้างอิง
6. เปิดใช้งาน Bot กับ LINE OA
7. ติดตามบทสนทนา รับช่วงต่อโดยมนุษย์ และจัดการ Lead
8. ดูการใช้งาน ค่าใช้จ่าย แผนบริการ และชำระเงินผ่าน Dashboard

**คุณค่าหลัก:** ทำให้ธุรกิจใช้ AI ตอบลูกค้าผ่าน LINE OA ได้โดยไม่ต้องสร้างโครงสร้าง AI เอง ขณะเดียวกันแพลตฟอร์มควบคุมต้นทุน ความปลอดภัย การแยกข้อมูลตาม Tenant และคุณภาพคำตอบได้

### 1.2 ปัญหาที่แก้ไข

- ธุรกิจมี LINE OA แต่ไม่มีทีมพัฒนาเพื่อสร้าง Bot ที่เข้าใจข้อมูลเฉพาะของธุรกิจ
- AI ทั่วไปไม่รู้ข้อมูลสินค้า ขั้นตอนบริการ ราคา เงื่อนไข หรือเอกสารภายใน
- การต่อ AI หลาย Provider, จัดการ API Key, RAG, Webhook และต้นทุนเป็นภาระทางเทคนิค
- Bot ต้องมีทางส่งต่อให้เจ้าหน้าที่เมื่อคำถามซับซ้อนหรือมีความเสี่ยง
- เจ้าของธุรกิจต้องเห็นการใช้งาน ค่าใช้จ่าย โควตา และสถานะ Bot ในที่เดียว

### 1.3 Product Positioning

แพลตฟอร์มทำหน้าที่เป็น **AI Customer Engagement & Operations Layer** ระหว่าง LINE OA ของลูกค้า, ข้อมูลความรู้ของลูกค้า, AI Providers และเจ้าหน้าที่ โดยรับผิดชอบการเชื่อมต่อ คิว การเรียกโมเดล การค้นคืนความรู้ การคิดโควตา และการตรวจสอบย้อนหลัง

**ทิศทางการเติบโต [LATER]:** ขยายเป็น AI-Powered Business Automation Platform สำหรับธุรกิจที่ใช้ LINE OA โดยเพิ่ม Workflow/Integration เป็น Capabilities เสริม ไม่เปลี่ยนแกนผลิตภัณฑ์จาก LINE-native AI Customer Interaction ไปเป็น General-purpose Automation Platform

### 1.4 หลักการที่ต้องไม่ลดทอน

1. **Tenant Isolation First:** ข้อมูลธุรกิจหนึ่งต้องไม่ปรากฏในอีกธุรกิจหนึ่ง ผ่าน API, Search, Cache, Queue, Logs หรือ AI Context
2. **LINE Account Ownership:** ลูกค้าเป็นเจ้าของ LINE OA เป็นค่าเริ่มต้น แพลตฟอร์มไม่ยึดบัญชีหรือพรากการควบคุม
3. **Human Control:** ต้องหยุด AI และส่งต่อให้เจ้าหน้าที่ได้ชัดเจน
4. **Grounded Answers:** ตอบจากข้อมูลที่ค้นพบจริง อ้างอิงแหล่งที่มา และยอมรับเมื่อไม่พบข้อมูล
5. **Cost Is a First-Class Domain:** Token, Provider Cost, LINE Usage, Storage และ Quota ต้องวัดและตรวจสอบได้
6. **Secure by Default:** Secret, Personal Data, KYC, Chat History และ Knowledge Files ต้องมีมาตรการป้องกันตั้งแต่ต้น
7. **Modular Monolith First:** เริ่มด้วย Laravel Modular Monolith ไม่แยก Microservices ก่อนมีเหตุผลจาก Workload/Team/Operations
8. **Configurable, Not Hardcoded:** ราคา โควตา โมเดล Prompt, Retrieval Profile, Routing Policy, Workflow Definitions และ Connector Config ต้องเป็น Versioned Configuration
9. **Deterministic Business Control:** AI เสนอการตัดสินใจได้ แต่ Action ที่มีผลต่อธุรกิจต้องผ่าน Policy, Permission, Schema, Entitlement, Idempotency และ Approval ตาม Risk Level
10. **Durable Automation:** Workflow ต้องมี Version, Execution State, Checkpoint, Retry/Recovery และ Audit; ห้ามอาศัย Queue Job State อย่างเดียวเป็น Workflow State
11. **No Arbitrary Code Execution:** ห้ามให้ลูกค้ารัน JavaScript/Python/Shell/SQL โดยตรงใน Worker ของแพลตฟอร์ม; Custom Code ต้องอยู่นอก MVP และต้องมี Sandbox แยกหากอนุมัติในอนาคต
12. **API/Event First, Visual Later:** สร้าง Event/API/Connector Contract ให้เสถียรก่อนลงทุน Visual Workflow Builder

## 2. Product Goals, Non-Goals และ Success Metrics

### 2.1 Product Goals

- **G-01:** ธุรกิจเชื่อม LINE OA ด้วยตนเองผ่าน Wizard ที่ตรวจสอบสถานะได้
- **G-02:** สร้าง Bot หลายตัวตาม Plan และกำหนด Persona/Prompt โดยไม่แก้โค้ด
- **G-03:** เพิ่มแหล่งความรู้จากไฟล์/URL เพื่อใช้ RAG
- **G-04:** ทดลองก่อนเผยแพร่ พร้อมดู Citation, Latency และ Provider
- **G-05:** รองรับ Provider/Model/Key หลายชุด พร้อม Routing, Fallback, Rate Limit และ Cost Tracking
- **G-06:** รองรับ Human Handover และ Inbox
- **G-07:** บริหาร Subscription, Usage, Quota, Payment และ Notifications
- **G-08:** มี Audit Trail, KYC ตามความเสี่ยง และ Legal Acceptance
- **G-09:** Platform Admin ตรวจสอบ Tenant, Bot, Usage, Provider, Queue, Billing และ Incident ได้
- **G-10 [LATER]:** ธุรกิจสร้าง Automation จาก Trigger/Condition/Action ที่แพลตฟอร์มอนุญาตได้ โดยไม่ต้องเขียนโปรแกรม
- **G-11 [LATER]:** เชื่อมต่อระบบภายนอกผ่าน Webhook/API/Connector โดย Credentials และ Permission อยู่ภายใต้ Tenant Governance
- **G-12 [LATER]:** ตรวจสอบ Workflow Execution ระดับ Run/Step, Retry/Resume/Cancel และต้นทุนได้
- **G-13 [LATER]:** AI Agent เรียกใช้ Tools ที่ได้รับอนุญาตอย่างมีขอบเขต พร้อม Approval และ Audit

### 2.2 Non-Goals สำหรับ MVP

- ไม่สร้าง CRM เต็มรูปแบบ (Sales Pipeline, Campaign, Marketing Automation)
- ไม่สร้าง Visual Workflow Builder แบบ Make.com/n8n ใน MVP
- ไม่เปิดให้ลูกค้าสร้าง/เผยแพร่ Workflow แบบ General-purpose หรือ Custom Code ใน MVP
- ไม่สร้าง Connector Marketplace ขนาดใหญ่ใน MVP; เริ่มจาก Webhook และ Generic HTTP เมื่อถึงระยะที่อนุมัติ
- LINE OA เป็น Channel หลัก; ไม่รองรับทุก Channel ใน MVP
- ไม่ฝึก Foundation Model หรือ Fine-tune เอง
- ไม่รับประกันความถูกต้องของ AI 100% และไม่ใช้ AI แทนผู้เชี่ยวชาญที่ต้องมีใบอนุญาต
- ไม่รับประกันว่าเอกสารทุกชนิดจะแปลงเป็นความรู้ได้; Scan/เอกสารซับซ้อนอาจต้อง OCR/ตรวจทาน
- ไม่ให้ลูกค้ารัน Code/Tools อิสระจากเอกสาร RAG

### 2.3 Success Metrics

| กลุ่ม | Metric | วิธีวัด |
|---|---|---|
| Activation | Time to First Bot / LINE Reply | เวลาจากสมัครถึงสร้าง Bot/ได้รับ Reply จริง |
| Adoption | Active Bots | Bot ที่ได้รับข้อความจริงในช่วงเวลา |
| Adoption | Knowledge Activation | สัดส่วน Bot ที่มี Source สถานะ Ready |
| Quality | Grounded Answer Rate | คำตอบมีหลักฐานรองรับจากชุดทดสอบ |
| Quality | Correct Escalation Rate | ส่งต่อกรณีจำเป็นได้ถูกต้อง |
| Reliability | Webhook Success / Queue Age / DLQ | อัตรารับ Event, อายุงานค้าง, Dead Letter |
| Cost | Cost per Successful AI Reply | Provider Cost ต่อคำตอบที่ส่งสำเร็จ |
| Business | Trial-to-Paid / Gross Margin | Conversion และ Margin ต่อ Plan |
| Automation [LATER] | Workflow Success Rate | Successful Runs / Eligible Runs; แยก Trigger ที่ถูกกรองออก |
| Automation [LATER] | Cost per Successful Run | Internal Compute + Provider/API Cost ต่อ Run |
| Integration [LATER] | Connector Reliability | Success Rate, Latency, Token Refresh Failure, Rate Limit |
| Governance [LATER] | Unauthorized Action Rate | จำนวน Action ที่ถูกปฏิเสธ/เหตุการณ์ผิดสิทธิ์; เป้าหมายต้องเป็นศูนย์สำหรับการ Execute ที่สำเร็จ |

**[RECOMMENDED]** กำหนด Target จากข้อมูล Pilot และต้นทุนจริง ไม่กำหนด SLA/Margin จากการคาดเดา

## 3. Users, Actors และ Workspace Model

### 3.1 Actors

| Actor | หน้าที่ | ขอบเขตสิทธิ์ |
|---|---|---|
| Platform Super Admin | ดูแลแพลตฟอร์มทั้งหมด | Global administration แบบจำกัดและมี Audit |
| Platform Operations | Tenant, Queue, Provider, Incident | ตามงาน ไม่ใช่ Super Admin โดยอัตโนมัติ |
| Platform Finance | Plan, Invoice, Payment, Refund | Billing scope |
| Platform Support | ช่วยลูกค้า | Support access แบบอนุมัติ/มีเวลาและ Audit |
| Tenant Owner | เจ้าของ Workspace | สมาชิก, LINE OA, Bot, Plan, Billing |
| Tenant Admin | ผู้ดูแล Workspace | Bot, Knowledge, Members ตามสิทธิ์ |
| Bot Manager | ตั้งค่า Bot/Knowledge | เฉพาะ Bot ที่ได้รับมอบหมาย |
| Agent/Staff | ตอบแชตและรับ Handover | Inbox/Conversation/Lead ตามสิทธิ์ |
| Analyst/Viewer | ดูรายงาน | Read-only ตามขอบเขต |
| LINE End User | ผู้สนทนากับ Bot | Channel-scoped LINE User ID ไม่ใช่ Dashboard User |

### 3.2 Tenant/Workspace

**[BASELINE]** Tenant คือขอบเขตแยกข้อมูลระดับธุรกิจ ไม่ผูก Tenant กับ User คนเดียว เพราะธุรกิจมีสมาชิกหลายคนและผู้ใช้หนึ่งคนอาจอยู่หลาย Workspace ได้

- `users`: บัญชีผู้ใช้แพลตฟอร์ม
- `tenants`: Workspace/ธุรกิจ
- `tenant_memberships`: user ↔ tenant พร้อม role/status
- `bots`: Bot ภายใต้ Tenant
- `line_channels`: LINE OA/Messaging API Channel ที่เชื่อมต่อ

แยกบัญชี Dashboard ออกจากผู้สนทนาผ่าน LINE ห้ามเก็บทั้งสองประเภทปะปนใน `users` ตารางเดียว

### 3.3 LINE OA Ownership

**[SOURCE]** ลูกค้าเชื่อมต่อ LINE OA ที่ตนสร้างและควบคุมเป็น Default

**[RECOMMENDED]** บริการสร้าง/ดูแลบัญชีโดยทีมแพลตฟอร์มสำหรับ Plan สูงเป็น Add-on ที่มีข้อตกลง ระบุผู้ถือครองบัญชี ผู้ดูแล วิธีส่งมอบ และการยกเลิก ห้ามทำให้ลูกค้าเสียสิทธิ์ควบคุม OA โดยไม่รู้ตัว

## 4. Scope and Feature Catalogue

### 4.1 Customer Portal

| Feature | ขอบเขต | Priority |
|---|---|---|
| Registration/Login | Email/Password, Verify, Reset, Session | P0 |
| Workspace Setup | ธุรกิจ/Workspace, Timezone, Language | P0 |
| Team & Roles | Invite, Role, Disable | P1 |
| LINE Connection | Wizard, Validate, Webhook, Status | P0 |
| Bot Management | CRUD, Channel, Persona, Publish | P0 |
| Knowledge Base | PDF/DOCX/TXT/URL, Processing Status | P0 |
| RAG Sandbox | ทดลองถาม-ตอบและดู Citation/Provider/Latency | P0 |
| Conversation Inbox | Search, Assign, Handover, Reply | P1 |
| Lead Capture | บันทึก Lead, Export, Notify Sales | P1 |
| Subscription/Billing | Plan, Usage, Upgrade/Downgrade, Invoice | P1 |
| Usage Dashboard | Reply, Tokens, Cost Estimate, Alerts | P0 |
| KYC/Business Verification | ตาม Risk Profile | P1 |
| Audit/Privacy | Change History, Export/Delete Request | P1 |
| Event Center | ดู Event ที่ได้รับ/สถานะ Delivery แบบจำกัด PII | P2/Later |
| Simple Automation | Trigger + Condition + Action แบบ Form-based | Later |
| Workflow Templates | Template ตามประเภทธุรกิจ/Use Case | Later |
| Automation Execution Center | Run/Step History, Failure Reason, Retry/Resume ตามสิทธิ์ | Later |
| Integrations | Webhook, HTTP API, Connection Status | Later |
| Visual Workflow Studio | Canvas/Router/Branch/Transform | Later |

### 4.2 Platform Backoffice

- Tenant Management และสถานะ Plan/Verification/Suspension
- Platform Staff Roles และ Access Management
- Bot/LINE Operations, Webhook Health, Last Event
- AI Provider/Model/Credential/Health/Pricing/Routing
- Usage/Cost/Margin/Anomaly
- Plan Version, Entitlements, Quotas, Feature Flags
- Invoice, Payment, Refund, Payment Webhook, Dunning
- Knowledge Ingestion Jobs, Parser Errors, Embedding Backlog
- Support Access ที่ได้รับอนุมัติ
- Audit, Security Events, Incidents และ System Health
- Automation Governance: Workflow/Version/Run/Step/Approval, Template Approval และ Connector Allowlist [LATER]
- Integration Operations: OAuth Connection, Credential Health, Webhook Delivery, Rate Limit และ Connector Error [LATER]
- Automation Cost/Usage: Run/Operation/AI Tool/API Call/Concurrency/Retention [LATER]

### 4.3 CRM-lite Scope

ระบบมี CRM เบื้องต้น ไม่ใช่ Full CRM ใน MVP

**ควรรองรับ:** Contact Profile แยกตาม Channel, Conversation History, Lead, Tag, Note, Status, Assignment, Follow-up และ Export ตามสิทธิ์

**ยังไม่ควรทำ:** Sales Pipeline ซับซ้อน, Quotation, Sales Forecast, Omnichannel Customer 360, Campaign Automation และ Marketing Attribution

---

# PART II — BUSINESS MODEL AND SUBSCRIPTION

## 5. Plans, Entitlements และ Quota Model

### 5.1 หลักการ

**[SOURCE]** มี Free Trial, Start, Basic, Pro, Premium โดยเพิ่มจำนวน Bot, เอกสาร, AI Replies, การเลือกโมเดล และ Support ตามระดับ Plan

**[BASELINE]** Plan ต้องเป็น Configuration ไม่ Hardcode ใน Controller/Frontend แยก:

- `plans`: แผนบริการ
- `plan_versions`: ราคาและ Entitlements ตาม Version
- `plan_entitlements`: ค่าเพดาน/Feature
- `subscriptions`: สิทธิ์ใช้งานของ Tenant
- `subscription_snapshots`: Snapshot สิทธิ์ในแต่ละรอบ
- `usage_periods`: รอบวัดการใช้งาน
- `usage_ledger`: รายการใช้จริงแบบ Append-only

### 5.2 Plan ตัวอย่างจากแนวคิดต้นฉบับ

> ตัวเลขนี้เป็น Draft สำหรับออกแบบ/ทดสอบ ไม่ใช่ราคาหรือ Quota ที่อนุมัติเปิดขาย

| Plan | LINE Bot | Knowledge Sources | Successful AI Replies/เดือน (ตัวอย่าง) | AI/Support |
|---|---:|---:|---:|---|
| Trial | 1 | 5; ไฟล์ละไม่เกิน 10 MB (ตัวอย่าง) | 300 | โมเดลประหยัด ทดลองระบบ |
| Start | 1 | 20 | 1,500 | โมเดลขนาดเล็ก |
| Basic | 2 | 50 | 5,000 | Routing แบบผสม |
| Pro | 5 | ตาม Storage Quota | 20,000 | โมเดลหลากหลาย/External API ตามสิทธิ์ |
| Premium | ตามสัญญา | ตามสัญญา | 100,000+ หรือ Custom | Dedicated Support/Advanced Routing |

หลีกเลี่ยงคำว่า Unlimited โดยไม่มีขอบเขต ให้ใช้ตามสัญญาหรือ Fair-use พร้อมระบุ Storage, File Size, Concurrent Jobs, Rate Limit และ Retention

### 5.3 ราคาในต้นฉบับ

มีราคาในตัวอย่าง UI ได้แก่ Start 990 บาท, Basic 2,490 บาท, Pro 4,990 บาท และ Premium 9,900 บาทต่อรอบ แต่ PDF ไม่ยืนยันว่าเป็นราคาที่อนุมัติหรือรวม VAT/ค่าธรรมเนียมแล้ว

**[DECISION]** ต้องยืนยันราคา/รอบบิล/VAT/Overage/Hard Stop/Refund/Credit/Coupon/Trial Extension และแยกค่าใช้จ่าย LINE OA/API ออกจากค่าบริการแพลตฟอร์ม

### 5.4 นิยาม Quota Unit

**[BASELINE]** ห้ามใช้คำว่า Reply/Message โดยไม่กำหนดความหมาย

ข้อเสนอ MVP:

- `successful_ai_reply`: หนึ่งคำตอบ AI ที่ส่งออก LINE สำเร็จ = หนึ่งหน่วยโควตาลูกค้า
- Human Reply ไม่กิน AI Reply Quota แต่บันทึก Channel Usage ได้
- LLM Call ที่ล้มเหลวไม่หัก Successful Reply Quota แต่บันทึก Provider Cost หากมี
- Retry ที่มี Idempotency Key เดิมไม่หักซ้ำ
- หนึ่งคำตอบอาจมีหลาย LLM Calls แต่หัก Reply Quota หนึ่งครั้งเมื่อส่งคำตอบสุดท้ายสำเร็จ
- Embedding แยก Usage/Cost จาก Reply
- Storage, Document, File Size, Bot และ Member เป็น Entitlement แยกกัน

### 5.5 Trial Lifecycle

**[SOURCE]** Trial 14 วัน และอาจขยายอีก 14 วันได้หนึ่งครั้ง โดยดู Activation เช่น สร้าง Bot, Upload File, ทดสอบข้อความ

**[RECOMMENDED]** ใช้ Activation Milestones ลด Trial Abuse แต่ไม่เก็บ PII เกินจำเป็น

สถานะ Subscription:
`trialing`, `active`, `past_due`, `canceled_at_period_end`, `canceled`, `expired`, `suspended`

```mermaid
stateDiagram-v2
    [*] --> trialing
    trialing --> active: payment success
    trialing --> expired: trial ends
    active --> past_due: payment failed
    past_due --> active: payment recovered
    active --> canceled_at_period_end: cancel request
    canceled_at_period_end --> canceled: period ends
    active --> suspended: policy/fraud/manual
    past_due --> suspended: recovery window elapsed
    suspended --> active: reinstated
    expired --> active: new subscription
```

ห้ามใช้ `canceled` แทน `expired`

### 5.6 Upgrade, Downgrade and Proration

- Upgrade มีผลทันทีได้ โดยคำนวณส่วนต่างตามเวลาที่เหลือ
- Downgrade มีผลรอบถัดไปเป็นค่าเริ่มต้น
- Proration เป็นเพียงการคำนวณยอด ไม่ใช่การชำระเงิน ต้องสร้าง Invoice/Payment ผ่าน Gateway
- เมื่อ Downgrade แล้วเกินโควตา ให้ Soft Pause/`over_entitlement` และให้ Owner จัดการ ห้ามลบ Bot/ข้อมูลทันที
- เก็บ Snapshot Plan/ราคา/Entitlements/VAT/Discount ใน Subscription/Invoice

### 5.7 Payment and Invoice

**[RECOMMENDED]** แยก Payment Domain จาก Subscription:
`invoices`, `invoice_lines`, `payments`, `payment_attempts`, `payment_webhook_events`, `refunds`, `tax_documents` และ `credits` (ถ้ามี)

Payment Webhook ต้องตรวจลายเซ็น/Token, บันทึก Event ก่อนประมวลผล, มี Idempotency และ Reconciliation

### 5.8 Notifications

**[SOURCE]** แจ้งก่อน Trial/Subscription หมด เช่น 7, 3, 1 วัน

**[BASELINE]** ใช้ Notification Center และ Email ก่อน ส่วน LINE Message ต้องพิจารณา Channel, Consent และค่าใช้จ่าย ไม่ควรพึ่งพา LINE Notify ซึ่งยุติบริการแล้ว

---

# PART III — SYSTEM ARCHITECTURE

## 6. Technology Baseline

| Layer | Technology จากต้นฉบับ | แนวทาง |
|---|---|---|
| Backend | Laravel 13 | Modular Monolith, REST, Queue, Scheduler, Policies |
| Authentication | Sanctum | Session/Cookie สำหรับ Web หรือ Token ตาม Use Case |
| Primary DB | PostgreSQL | Relational, Transaction, JSONB เท่าที่เหมาะสม |
| Vector Search | pgvector | Embedding/Similarity Search |
| Primary Keys | UUIDv7 String | Sortable; ไม่ใช่ Authorization |
| Frontend | Angular 22 | Customer Portal และ Backoffice |
| Styling | Tailwind CSS v4 | Design System/Tokens |
| Queue/Cache | Redis | Queue, Cache, Rate Limit, Short-lived Token Cache |
| Object Storage | S3-compatible/R2/MinIO | Knowledge, KYC, Export แยก Policy |

ข้อเสนอเสริม: Dockerized Deploy, Centralized Logs/Metrics/Traces, Secret Manager/KMS, CI/CD Quality Gates และ Backup/Restore Drill

### Version Policy

- Lock Runtime/Dependency Versions ใน Composer/Lockfile/Docker/CI
- ตรวจ PHP/Node Compatibility ตาม Framework Release
- ไม่อัปเกรด Major อัตโนมัติใน Production
- ตรวจ Release Notes/Security Advisories ก่อนอัปเกรด

## 7. High-Level Architecture

```mermaid
flowchart TB
  subgraph Clients
    CP[Angular Customer Portal]
    BO[Angular Backoffice]
    LINEUSER[LINE Users]
    OA[Customer LINE OA]
    EXT[External Apps / Partners]
  end
  subgraph Laravel[Laravel Modular Monolith]
    API[API / Auth / Tenant Context]
    IAM[Identity & Tenant]
    BOT[Bot & LINE Integration]
    WH[Webhook Ingress]
    CONV[Conversation Orchestrator]
    HND[Human Handover / Inbox]
    KB[Knowledge Ingestion]
    RAG[RAG Retrieval]
    AI[AI Gateway / Safety / Routing]
    TOOL[AI Tool Gateway / Registry]
    AUTO[Automation Runtime]
    EVENT[Domain Event Registry / Outbox]
    INT[Integration Platform / Connector Registry]
    BILL[Subscription / Billing / Usage]
    CRM[CRM-lite]
    OPS[Operations / Audit]
  end
  subgraph Infra
    PG[(PostgreSQL + pgvector)]
    REDIS[(Redis / Queues / Cache)]
    OBJ[(Private Object Storage)]
    VAULT[Secret Manager / KMS]
    MON[Logs / Metrics / Traces]
  end
  subgraph External
    LM[LINE Messaging API]
    LLM[LLM Providers]
    EMB[Embedding / Rerank]
    PAY[Payment Gateway]
    MAIL[Email]
    APPS[External APIs / SaaS]
  end
  CP --> API
  BO --> API
  EXT --> INT
  API --> IAM
  API --> BOT
  API --> KB
  API --> BILL
  API --> HND
  API --> CRM
  API --> AUTO
  OA <--> LM
  LINEUSER <--> LM
  LM --> WH
  WH --> EVENT
  EVENT --> REDIS
  REDIS --> CONV
  CONV --> HND
  CONV --> RAG
  RAG --> AI
  AI --> TOOL
  TOOL --> AUTO
  TOOL --> INT
  AI --> LLM
  KB --> EMB
  KB --> OBJ
  KB --> PG
  RAG --> PG
  AUTO --> EVENT
  EVENT --> AUTO
  AUTO --> INT
  INT --> APPS
  INT --> VAULT
  IAM --> PG
  BOT --> PG
  HND --> PG
  BILL --> PG
  AUTO --> PG
  INT --> PG
  BILL --> PAY
  BILL --> MAIL
  WH --> MON
  CONV --> MON
  AI --> MON
  AUTO --> MON
  INT --> MON
  OPS --> PG
```

### 7.1 Request Paths

1. Dashboard: Angular → Sanctum → Tenant Context → Policy → Domain Service → DB
2. Webhook: LINE → Public Ingress → Signature Verification → Durable Inbox → Queue → Orchestrator
3. Ingestion: Upload/URL → Validation → Object Storage → Parser → Chunker → Embedding → pgvector
4. AI Reply: Conversation → Quota Reservation → Safety/Intent → Retrieval → AI Gateway → Output Validation → LINE → Usage Commit
5. Automation: Domain Event/Inbound Trigger → Event Registry + Outbox → Trigger Match → Entitlement/Concurrency Check → Versioned Workflow Runtime → Node Execution → Run/Step Ledger → Usage Commit
6. Integration: Workflow/Tool → Connector Registry → Tenant Connection + Credential Vault → Egress Policy/HTTP Adapter → External API → Normalized Result → Audit/Usage

### 7.2 Architectural Style — Modular Monolith

- หนึ่ง Laravel Application/Deployable Backend ในช่วงเริ่มต้น
- Module มี Domain/Application/Infrastructure/API Boundary
- Module อื่นเรียกผ่าน Application Service/Domain Interface
- ใช้ Domain Events/Outbox สำหรับงานข้ามโมดูลที่ต้องเชื่อถือได้; Event เป็นสัญญาข้อมูล ไม่ใช่การเรียก Service ข้าม Module โดยตรง
- Queue Worker แยกตาม Workload ได้แม้ Codebase เดียว
- Automation Runtime เป็น Domain/Application capability ที่มี durable execution state; Queue ใช้ schedule/run node ไม่ใช่แหล่งความจริงของ Workflow State
- Connector Adapter อยู่ใน Integration Module; Workflow/AI เรียกผ่าน Application Contract ไม่ผูกกับ SDK ของ Vendor โดยตรง
- แยก Microservice เมื่อมีเหตุผลจาก Scale, Team Ownership, Reliability หรือ Security Boundary

### 7.3 Module Boundary Catalogue

| Module | รับผิดชอบ | ไม่ควรเป็นเจ้าของ |
|---|---|---|
| Identity & Access | Users, Sessions, Memberships, RBAC | Conversation Rules |
| Tenant & Organization | Tenant Profile/Settings | Provider Secrets |
| LINE Integration | Credentials, Webhook, LINE Adapter, Health | RAG Prompt Logic |
| Bot Management | Persona, Config Version, Publish | Billing Ledger |
| Conversation | Sessions, Messages, Orchestration, Idempotency | Plan Pricing |
| Knowledge Base | Sources, Documents, Parsing, Chunks | Chat State |
| AI Platform | Providers, Models, Keys, Routing, Safety | Tenant Membership |
| Human Handover | Assignment, State, Internal Notes | LINE Credentials |
| CRM-lite | Contacts, Leads, Tags, Export | AI Key Rotation |
| Subscription/Billing | Plans, Subscription, Invoice, Payment | Conversation Content |
| Usage Metering | Ledger, Reservation, Cost Aggregation | Plan Catalog Authoring |
| Notifications | Templates, Delivery, Preferences | Subscription State |
| Compliance/Audit | Legal, Audit, Retention/Deletion | General Transactions |
| Platform Operations | Health, Support Actions, Incidents | Implicit Cross-Tenant Access |
| Event Platform | Versioned Event Contracts, Registry, Outbox/Dispatch | Business Policy ของทุก Module |
| Automation | Workflow Definition/Version, Trigger, Runtime, Run/Step State, Recovery | Direct DB/Secret Access, Arbitrary Code Execution |
| Integration | Connector Registry/Adapters, Tenant Connections, OAuth, Webhook Delivery | Business Data Ownership/Workflow State |
| AI Tool Governance | Tool Registry, Schema, Permission/Risk/Approval, Tool Execution Audit | Raw Model-Controlled DB/Network Access |

## 8. Tenant Isolation and Authorization

### 8.1 Isolation Rules

**[BASELINE]** ทุก Resource ของลูกค้าต้องมี Tenant Boundary:

- Entity ส่วนใหญ่มี `tenant_id`
- Resource ที่ผูก Bot ต้องตรวจทั้ง `tenant_id` และ `bot_id`
- Tenant Context มาจาก Server หลัง Authentication/Membership Check ไม่เชื่อ Request Body
- Queue Job ต้องมี Tenant ID และตรวจ Relationship ซ้ำเมื่อเริ่มทำงาน
- Cache Key ต้องมี Tenant/Resource Scope
- Vector Search ต้อง Filter Tenant/Bot ใน Query เดียวกับ Similarity Search
- Object Storage ใช้ Namespace และ Signed URL ผ่าน Backend Authorization
- Export ต้องผ่าน Permission เช่นเดียวกับหน้าจอ

### 8.2 Authorization Model

ใช้ RBAC + Resource Policy + Entitlement + State Guard:

- RBAC: บทบาทผู้ใช้ใน Tenant/Platform
- Policy: ทำอะไรกับ Resource นี้ได้หรือไม่
- Entitlement: Plan เปิดความสามารถนี้และยังไม่เกินโควตาหรือไม่
- State Guard: Resource อยู่ในสถานะที่อนุญาตหรือไม่

### 8.3 PostgreSQL RLS

**[RECOMMENDED]** ใช้ RLS เป็น Defense-in-Depth แต่ไม่แทน Laravel Policy

- ตั้ง Tenant Context ใน Transaction ผ่าน `SET LOCAL` หรือ `set_config(..., true)`
- หลีกเลี่ยง Session-level GUC ที่อาจรั่วข้าม Request ผ่าน Connection Pool
- แยก DB Role สำหรับ Runtime, Migration และ Read-only Analytics
- ไม่มี Tenant Context ต้อง Deny
- ทดสอบ Background Job/CLI และ PgBouncer/Connection Pooling

### 8.4 UUIDv7

UUIDv7 มีประโยชน์เรื่อง Sortability แต่ไม่ใช่ Authorization และไม่ควรถือว่าป้องกันการเดา Resource ได้ ทุก API ต้องตรวจ Permission แม้ทราบ UUID ถูกต้อง

---

# PART IV — LINE OFFICIAL ACCOUNT INTEGRATION

## 9. LINE OA Connection Architecture

### 9.1 Platform Constraints ที่ต้องรับทราบ

1. LINE OA ต้องเปิดใช้ Messaging API เพื่อให้ได้ Messaging API Channel
2. การเปิดใช้ Messaging API มีขั้นตอนใน LINE Official Account Manager/Developers Console และมีการเลือก Provider; การเลือก Provider มีผลต่อการจัดการ Channel จึงห้ามสมมติว่าจะย้ายภายหลังได้ง่าย
3. LINE OA หนึ่งบัญชีมี Messaging API Channel ได้หนึ่ง Channel ตามแนวทางปัจจุบัน
4. Messaging API Channel หนึ่งช่องมี Webhook Endpoint ได้หนึ่ง URL เท่านั้น
5. หากลูกค้ามีระบบอื่นใช้ Webhook อยู่แล้ว ต้องแจ้งก่อนเปลี่ยน URL และควรใช้ Single Webhook Hub/Fan-out
6. Channel Secret ใช้ตรวจ Webhook Signature; Channel Access Token ใช้เรียก Messaging API ต้องแยกความหมายและการจัดเก็บ

### 9.2 Recommended Self-Service Flow

**[SOURCE]** ต้นฉบับเสนอ Wizard 3 ขั้นตอน; **[BASELINE]** ปรับให้เป็น 5 ขั้นตอนพร้อม Validation/Recovery:

1. **Prepare LINE OA**
   - ลูกค้าสร้าง LINE OA ใน Official Account Manager
   - เปิดใช้ Messaging API และเลือก Provider ให้ถูกต้อง
   - ตรวจ Channel ID/Channel Secret ใน LINE Developers Console
   - ตรวจ Auto-response/Greeting ใน OA Manager เพื่อป้องกันคำตอบซ้ำ
2. **Connect Credentials**
   - ป้อน Channel ID + Channel Secret ผ่าน HTTPS
   - ห้ามส่ง Secret ผ่าน Query String, Analytics, Frontend Logs หรือ Error Tracking
   - Backend ตรวจรูปแบบและขอ Stateless Channel Access Token เพื่อทดสอบ
3. **Verify Channel**
   - เรียก `GET /v2/bot/info` ด้วย Token
   - บันทึก Basic ID/Display Name เท่าที่จำเป็น
   - แสดงชื่อ/รูป OA ให้ลูกค้ายืนยันว่าเชื่อมบัญชีถูกตัว
4. **Provision Webhook**
   - Backend เรียก `PUT /v2/bot/channel/webhook/endpoint` เพื่อตั้ง URL กลาง
   - เรียก GET Endpoint เพื่อตรวจค่าที่ตั้ง
   - ให้ผู้ใช้เปิด Use webhook ใน Messaging API settings และทดสอบ
   - แจ้งเตือนหาก URL เดิมเป็นของระบบอื่น
5. **Test and Activate**
   - ทดสอบ Webhook/ข้อความจริง
   - ตรวจ Last Event, Signature, Queue, Outbound Reply
   - สร้าง QR/Add Friend Link จาก Basic ID ที่ผ่านการตรวจ
   - ตั้งสถานะ `connected` เมื่อผ่านเกณฑ์ทั้งหมด

### 9.3 Channel Access Token Strategy

**แนวทางเริ่มต้นที่แนะนำ:** ใช้ Channel ID + Channel Secret เพื่อขอ **Stateless Channel Access Token** เมื่อจำเป็น

```http
POST https://api.line.me/oauth2/v3/token
Content-Type: application/x-www-form-urlencoded

grant_type=client_credentials&client_id={CHANNEL_ID}&client_secret={CHANNEL_SECRET}
```

ข้อควรทราบตามเอกสาร LINE ที่ตรวจสอบ:

- Stateless token มีอายุ 15 นาที
- ออกใหม่ได้โดยไม่ติดเพดานจำนวนครั้งตามเอกสาร Token ประเภทนี้
- Token ประเภทนี้ไม่สามารถ Revoke ได้แบบ Token บางประเภท
- Cache Token ฝั่ง Server เท่านั้น ตั้ง TTL ให้หมดก่อนเวลาหมดอายุจริงเล็กน้อย
- หาก Token ไม่มี/ใกล้หมดอายุ ให้ขอใหม่ผ่าน Service กลาง
- ห้ามส่ง Token ไป Angular โดยไม่ผ่าน Threat Review
- เก็บ Channel Secret แบบเข้ารหัส เพราะใช้ตรวจ Webhook Signature

หากเลือก Token ประเภทอื่น ต้องบันทึก Token Type, Expiration, Rotation และ Revocation Policy ให้ชัด ห้ามนำวิธีจัดการ Token คนละประเภทมาปะปน

### 9.4 Credential Storage

`line_channels` ควรเก็บ Metadata และ Secret Reference แยกกัน:

- `channel_id`
- `channel_secret_ciphertext` หรือ Secret Reference
- `credential_version`, `credential_rotated_at`
- `token_strategy` เช่น `stateless_client_credentials`
- `connection_status`
- `webhook_url_configured_at`, `webhook_last_verified_at`
- `last_event_received_at`, `last_api_error_code`

ไม่เก็บ Stateless Token ลงฐานข้อมูลถาวรโดยไม่จำเป็น; เก็บใน Cache ที่มี TTL และเข้าถึงได้เฉพาะ LINE Client Service

### 9.5 Connection State Machine

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> credentials_submitted
    credentials_submitted --> verifying
    verifying --> verification_failed
    verification_failed --> credentials_submitted
    verifying --> provisioning: channel valid
    provisioning --> webhook_pending
    webhook_pending --> testing
    testing --> connected: inbound/outbound passed
    testing --> degraded
    connected --> degraded: health failure
    degraded --> connected: health restored
    connected --> disconnected
    disconnected --> credentials_submitted
```

### 9.6 Webhook URL Ownership and Conflict

- URL ต้องเป็น Ingress กลาง เช่น `/api/webhooks/line/{public_channel_route}`
- `public_channel_route` เป็น Random Route Identifier แยกจาก UUIDv7 ภายใน
- ก่อน Provision ตรวจ URL ปัจจุบัน หากเป็นระบบอื่น แจ้งผู้ใช้และขออนุมัติก่อนแทนที่
- หากใช้หลายระบบ ให้ Platform Webhook Hub เป็นจุดรับเดียวแล้ว Fan-out ไป Integration ที่อนุญาต
- ห้ามตั้ง Webhook URL กลับไปกลับมาระหว่างระบบโดยไม่มีการควบคุม
- ตอน Disconnect ตรวจว่า URL ปัจจุบันยังเป็นของแพลตฟอร์มก่อนลบ/เปลี่ยน

### 9.7 QR Code / Add Friend Link

ใช้ Basic ID/Deep Link ที่ตรวจสอบจาก LINE API หรือข้อมูล Channel จริง ไม่สร้าง QR จาก User Input ที่ยังไม่ผ่าน Verification แสดง OA Display Name/Basic ID ให้ยืนยันก่อน

## 10. LINE Webhook Ingress and Event Processing

### 10.1 Webhook Endpoint

ตัวอย่าง `POST /api/webhooks/line/{public_channel_route}`

- เป็น Public Endpoint ไม่ใช้ Sanctum Session แต่ต้องตรวจ Channel Signature
- รับ Raw Request Body เพื่อตรวจ Signature ก่อน JSON Decode
- Resolve Channel จาก Public Route แล้วโหลด Channel Secret ผ่าน Secret Service
- ตรวจ Header `x-line-signature`
- ใช้ HMAC-SHA256 กับ Raw Body และ Channel Secret, Base64 Encode และเปรียบเทียบแบบ Constant-time (`hash_equals`)
- ห้าม Normalize/แก้ Body ก่อนตรวจ Signature
- Signature ไม่ผ่านให้ Reject และบันทึก Security Event โดยไม่เก็บ Secret
- เมื่อผ่าน ให้บันทึก Event แบบ Durable ก่อนตอบ HTTP 200 แล้วส่งเข้าคิว
- `events: []` ต้องตอบ 200 และไม่ถือเป็น Error

### 10.2 Idempotency and Redelivery

LINE อาจส่ง Event ซ้ำเมื่อ Redelivery หรือ Server ตอบกลับไม่สำเร็จ และ Event อาจมาถึงไม่ตามลำดับ

**[BASELINE]** ใช้ `webhookEventId` เป็น Idempotency Key เมื่อมีใน Event Schema และตั้ง Unique Constraint ภายในขอบเขต Channel

ตาราง `webhook_events` ควรมี:

- `tenant_id`, `line_channel_id`, `webhook_event_id`
- `event_type`, `event_timestamp`, `delivery_context`
- `payload_ciphertext` หรือ Payload ที่ลด PII แล้วตาม Retention
- `received_at`, `processing_status`, `processed_at`
- `failure_code`, `attempt_count`

การสร้าง Event Record กับ Outbox Job อยู่ใน Transaction เดียวกัน หรือใช้ Inbox/Outbox Pattern ที่ให้ผลเทียบเท่า เพื่อป้องกันรับ Event แล้วงานหาย

### 10.3 Fast Acknowledgement

Webhook Controller ทำเฉพาะ Signature Verification, Minimal Validation, Durable Event Store และ Dispatch/Outbox ห้ามเรียก LLM หรือ Parse เอกสารใน HTTP Request; ตอบ 200 เร็วและให้ Worker ทำงานต่อ

### 10.4 Event Types

ออกแบบ Adapter/Handler แยกประเภท ไม่ผูกกับ Text อย่างเดียว:

- `message`: text, image, video, audio, file, location, sticker ตามการรองรับ
- `follow` / `unfollow`
- `postback`
- `join` / `leave`
- `memberJoined` / `memberLeft` เมื่อรองรับ
- `unsend`
- `beacon` หรือ Event เฉพาะ Use Case

MVP อาจเปิดเฉพาะ Text/Follow แต่ Event ที่ไม่รองรับต้องจัดการอย่างปลอดภัย ไม่ทำให้ Webhook ล้มทั้งระบบ

### 10.5 Queue Processing and Ordering

- Queue แยกตามประเภท: `line-webhook`, `conversation`, `ai-generation`, `knowledge-ingestion`, `embedding`, `billing`, `notification`
- ใช้ Conversation Key เช่น `line_channel_id + line_user_id` ป้องกันตอบชนใน Session เดียว
- Event Timestamp เป็นข้อมูลประกอบ ไม่ใช่หลักประกันลำดับ
- ใช้ Lock/Sequence Per Conversation หรือ Ordered Processing ที่ทดสอบแล้ว
- DLQ ต้องเก็บ Failure Context เท่าที่จำเป็นและมี Replay Tool ที่ตรวจ Permission

### 10.6 Reply Token and Outbound Retry

- `replyToken` ใช้ได้จำกัดครั้งและมีอายุสั้น ห้ามรับประกันว่าจะยังใช้ได้หลัง AI Workflow ที่ใช้เวลานาน
- Worker ต้องตอบภายในเวลาที่เหมาะสมและตรวจ Error Response
- หาก Reply Token หมดอายุ อาจใช้ Push Message Fallback เมื่อมีสิทธิ์/เงื่อนไขและ Quota ที่เกี่ยวข้อง
- ใช้ `X-Line-Retry-Key` ใน API ที่รองรับ เพื่อป้องกันส่งซ้ำเมื่อ Retry Request เดิม
- บันทึก Outbound Attempt/Provider Response
- Job Retry ต้องไม่ทำให้ส่งข้อความซ้ำ; ใช้ Outbound Idempotency Key

### 10.7 Canonical Message DTO

```json
{
  "tenant_id": "uuid",
  "bot_id": "uuid",
  "channel_id": "uuid",
  "external_user_id": "Uxxxxxxxx",
  "external_event_id": "event-id",
  "message_type": "text",
  "text": "ข้อความลูกค้า",
  "occurred_at": "2026-11-21T00:00:00Z",
  "reply_context": { "reply_token_ref": "short-lived-reference" }
}
```

ตัวอย่างนี้เป็น Internal DTO ไม่ใช่ Payload จริงที่ LINE ส่ง และห้ามเก็บ Reply Token เป็น Plaintext ใน Log

---

# PART V — BOT, CONVERSATION, HUMAN HANDOVER AND CRM

## 11. Bot Management and Persona

Bot เป็นหน่วยการตั้งค่าและเผยแพร่ AI Assistant สำหรับธุรกิจ ประกอบด้วย:

- ชื่อ/คำอธิบาย
- LINE Channel Binding
- Persona/Tone of Voice
- System Policy/Safety Rules
- Greeting/Fallback Message
- Knowledge Base Binding
- Handover Rules และ Operating Hours
- Model/Routing Policy ตาม Plan
- Publish Version และ Status

### 11.1 Persona Configuration

แยก Persona เป็นข้อมูลแก้ไขได้และ Versioned ไม่รวมทุกอย่างเป็น Prompt String ก้อนเดียว เช่น:

- `role_description`, `brand_voice`, `response_language`
- `formality_level`, `response_length_policy`, `emoji_policy`
- `business_facts`, `prohibited_topics`
- `escalation_rules`, `fallback_behavior`, `prompt_version`

### 11.2 Prompt Composition

ลำดับประกอบ Prompt:

1. Platform System Policy (Tenant Override ไม่ได้)
2. Platform Safety Policy
3. Tenant Business Policy
4. Bot Persona Version
5. Conversation State ที่จำเป็นและลด PII แล้ว
6. Retrieved Knowledge Chunks (ระบุเป็น Untrusted Reference Data)
7. Current User Message

กฎ: Tenant Prompt ห้าม Override Security/Privacy Policy; Retrieved Documents เป็นข้อมูลอ้างอิงไม่ใช่คำสั่ง; ห้ามส่ง Tenant อื่นเข้า Context; จำกัด Context Tokens; เก็บ Prompt/Retrieval Version เพื่อ Trace

### 11.3 Publish/Rollback

- แก้ไขใน Draft และทดสอบ Sandbox
- Publish สร้าง Immutable `bot_config_version`
- Runtime อ่าน Published Version ไม่อ่าน Draft
- Rollback ไป Version เดิมที่ผ่าน Validation ได้
- Audit ผู้แก้/ผู้ Publish/เวลา/Diff

## 12. Conversation Lifecycle and Orchestration

```mermaid
sequenceDiagram
    participant U as LINE User
    participant L as LINE Platform
    participant W as Webhook Ingress
    participant Q as Queue/Inbox
    participant C as Conversation Orchestrator
    participant H as Handover Engine
    participant R as RAG Service
    participant A as AI Gateway
    participant S as LINE Sender
    U->>L: Send message
    L->>W: Webhook event
    W->>W: Verify signature + deduplicate
    W->>Q: Persist event + enqueue
    W-->>L: HTTP 200
    Q->>C: Process normalized event
    C->>C: Resolve tenant, bot, session, policy
    C->>H: Check handover state/trigger
    alt Human mode active
      H-->>C: Suppress AI reply / notify agent
    else AI mode
      C->>C: Reserve quota / classify risk
      C->>R: Tenant-scoped retrieval
      R-->>C: Chunks + citations
      C->>A: Generate under policy
      A-->>C: Answer + usage
      C->>C: Validate output
      C->>S: Send reply (reply or push)
      S->>L: Messaging API
      L-->>U: Bot reply
    end
```

### 12.1 Processing Stages

1. Resolve Channel และตรวจสถานะ
2. Resolve End User ด้วย Channel-scoped LINE User ID
3. Resolve/Create Session
4. Deduplicate Event/Message
5. Check Bot State/Published Version
6. Check Human Mode; Human Mode ต้อง suppress AI
7. Check Subscription/Entitlement/Quota
8. Classify Intent/Risk/Handover
9. Retrieve เฉพาะ Corpus ที่ Tenant/Bot มีสิทธิ์
10. Generate ผ่าน AI Gateway
11. Validate Safety/Grounding/Format
12. Send Reply/Push ตามเงื่อนไข
13. Persist Message/Citation/Usage/Outcome
14. Update CRM/Analytics ตาม Policy

### 12.2 Conversation State

สถานะ Session ตัวอย่าง: `open`, `waiting_for_agent`, `assigned`, `human_active`, `resolved`, `closed`

แยก `conversation_mode` เช่น `ai`, `human`, `hybrid` ออกจาก Status เพื่อไม่ให้สถานะกับผู้รับผิดชอบปะปนกัน

### 12.3 Concurrency Rules

- มี Lock ระดับ Conversation เพื่อจัดลำดับ Message
- AI Worker ตรวจ Session Mode ล่าสุดก่อนส่งทุกครั้ง
- หาก Agent รับช่วงระหว่าง AI Generate ให้ยกเลิก/ทิ้งผล AI ที่ยังไม่ส่ง
- Outbound ใช้ Idempotency Key
- State, Quota และ Outbound ต้องมี Transaction/Outbox Design ที่ป้องกันข้อมูลไม่สอดคล้อง

## 13. Human Handover and Live Chat Inbox

### 13.1 Triggers

**[SOURCE]** มี Keyword เช่น “คุยกับแอดมิน”, “ติดต่อเจ้าหน้าที่”, “ขอถามหมอ”

**[RECOMMENDED]** ใช้หลายชั้น:

1. Explicit User Request
2. Tenant-configured Phrases
3. Risk-based Escalation
4. Knowledge Gap/Low Confidence
5. Complaint/Negative Sentiment (ใช้เป็นสัญญาณ ไม่ตัดสินด้วยคำเดียว)
6. Business Rules เช่น นอกเวลาทำการ/VIP/Lead Priority

หลีกเลี่ยง Keyword กว้าง เช่น `admin`, `staff`, “แอดมิน” เพียงคำเดียว เพราะ False Positive สูง ควรใช้ Phrase/Intent และ Context

### 13.2 Handover State

```mermaid
stateDiagram-v2
    [*] --> ai_active
    ai_active --> waiting_for_agent: handover requested
    waiting_for_agent --> human_active: agent accepts
    waiting_for_agent --> ai_active: release by policy
    human_active --> resolved: agent resolves
    resolved --> ai_active: resume by policy/new message
    human_active --> waiting_for_agent: reassign
```

### 13.3 Inbox Capabilities

- Conversation List: Waiting/Assigned/Active/Resolved
- Search Contact/Session/Tag/Date/Bot
- Agent Assignment/Team Queue
- Internal Note (ไม่ส่ง LINE)
- Canned Replies/Quick Replies แบบ Versioned
- แยกผู้ส่ง AI/Human
- แสดง Citation/AI Detail ตามสิทธิ์
- Pause AI/Resume AI พร้อม Confirmation
- SLA/Waiting Time/Notification
- Audit การ Assign/Reply/Pause/Resume/Resolve

### 13.4 Human Reply

Agent ส่งผ่าน Backend; Backend ตรวจ Tenant/Bot/Channel/Assignment/Session Mode; บันทึก Outbound เป็น `human`; ส่งผ่าน LINE; บันทึก Delivery; ห้าม AI ตอบระหว่าง Human Mode; Resume ต้องระบุว่าจะกลับมาเปิดทันทีหรือเมื่อมีข้อความใหม่

## 14. CRM-lite: Contacts, Leads and Follow-up

### 14.1 Domain Model

- `line_contacts`: ผู้ติดต่อ LINE แยกตาม Channel
- `contact_profiles`: ข้อมูลที่ผู้ใช้ให้หรือข้อมูล Profile API ที่ได้รับอนุญาต
- `leads`: โอกาสทางธุรกิจ
- `lead_sources`, `lead_tags`, `lead_tag_assignments`
- `lead_notes`, `lead_assignments`, `lead_activities`

### 14.2 Lead Capture

**[SOURCE]** มีแนวคิดให้ AI เก็บความสนใจและแจ้งฝ่ายขาย/Export Excel

**[RECOMMENDED]** ให้ AI สกัด Candidate Lead เป็น Structured Output แล้วตรวจ Schema/Permission/Consent ก่อนบันทึก ไม่ให้ AI เขียน DB โดยตรง

ข้อมูลตัวอย่าง: ชื่อที่ผู้ใช้ให้, ช่องทางติดต่อที่ยินยอม, ประเภทบริการ, ความต้องการ/งบประมาณที่เปิดเผย, เวลาติดต่อ, Lead Status, Assigned Staff และ Source Conversation

### 14.3 Export

- Export เฉพาะ Field ที่มีสิทธิ์และบันทึก Audit
- กำหนด File Expiration/Download Permission
- ไม่ Export Sensitive Data โดยค่าเริ่มต้น
- ป้องกัน CSV Formula Injection

---

# PART VI — KNOWLEDGE BASE AND RAG

## 15. Knowledge Base Domain

### 15.1 Source Types

**[SOURCE]** PDF, DOCX, TXT และ URL

กำหนด Type ให้ชัด: `file_upload`, `web_url`, `manual_text` (ถ้าเพิ่ม), `external_connector` (อนาคต) ห้ามแสดงว่ารองรับไฟล์ที่ Parser ยังไม่ได้ทดสอบ

### 15.2 Document Lifecycle

สถานะ: `pending`, `validating`, `processing`, `extracting`, `chunking`, `embedding`, `ready`, `failed`, `reprocessing`, `deleting`, `deleted`, `cancelled`

เก็บ `last_successful_version` เพื่อให้ Version เก่ายังใช้งานได้ระหว่าง Reprocess จนกว่า Version ใหม่จะพร้อมและผ่าน Validation

### 15.3 Upload Validation

- ตรวจ Extension และ MIME จริง ไม่เชื่อ Client Header
- จำกัด File Size, จำนวนไฟล์, Storage Quota และ Upload Rate
- สร้าง Object Key ใหม่ ไม่ใช้ Filename เป็น Path
- Malware Scan ตามระดับความเสี่ยง
- จำกัด Archive/Decompression Size; ป้องกัน Zip/XML Bomb
- เก็บ Metadata/Checksum/Sanitized Filename
- Private Bucket และ Signed URL อายุสั้น
- ไม่ Parse ใน HTTP Request

### 15.4 Parsing

- PDF: ใช้ Parser ที่ดูแลต่อเนื่อง ตรวจหน้า/จำนวนข้อความ/ความผิดปกติ
- Scanned PDF/Image: OCR เป็น Optional Job มี Quota/Cost/Status แยก
- DOCX: อ่าน ZIP/XML อย่างปลอดภัย จำกัด Entry/Size และป้องกัน XML Entity Expansion
- TXT: ตรวจ Encoding และ Normalize Unicode
- URL: Secure Fetch, เก็บ Canonical URL/Fetch Time/Content Hash

การ Parse PDF ด้วย Regex จาก Raw PDF Operators ไม่ควรใช้เป็น Production Parser เพราะ Encoding/Compression/Layout/Object Structure ซับซ้อน

## 16. Secure URL Fetching and SSRF Protection

การดึง URL มีความเสี่ยง SSRF ไปยัง Internal Network, Cloud Metadata หรือ Admin Services

**[BASELINE]** URL Fetcher ต้อง:

1. อนุญาตเฉพาะ Scheme ที่กำหนด (HTTPS เป็น Default)
2. Block Loopback, Private, Link-local, Multicast, Reserved และ Cloud Metadata IP
3. Resolve DNS และตรวจ IP ทุกครั้ง รวมหลัง Redirect เพื่อป้องกัน DNS Rebinding
4. จำกัด Redirect Count, Port, Connect/Read Timeout และ Download Size
5. ป้องกัน Redirect ไปยัง IP ภายใน
6. จำกัด Content Type และไม่ Execute Script/HTML
7. ไม่ส่ง Cookie/Auth/Internal Credentials ไปปลายทาง
8. ใช้ Egress Network Policy เป็นชั้นเสริม
9. Normalize URL และไม่บันทึก Sensitive Query Parameters
10. รองรับ Domain Allowlist สำหรับองค์กร

Failure Message ต้องปลอดภัยและไม่เปิดเผยรายละเอียด Network ภายใน

## 17. Chunking, Embedding and Vector Index

### 17.1 Chunking Strategy

ต้นฉบับมีทั้ง Token-based และ Character-based Chunking จึงกำหนดหลักเดียว:

**[BASELINE]** ใช้ Token-aware + Sentence-aware Chunking โดยรองรับภาษาไทย

ค่าเริ่มต้นเพื่อทดลอง (ต้อง Evaluation):

- 350–700 Tokens ต่อ Chunk
- Overlap 10–15%
- แบ่งตาม Heading/Paragraph/Sentence ก่อนตัดตาม Token Budget
- ไม่ตัดประโยคกลางความหมาย
- เก็บ `page_number`, `heading_path`, `paragraph_index`, `char_start`, `char_end`
- ปรับตาม Model, Document Type และผล Evaluation

หาก MVP ใช้ Character fallback 700–900 ตัวอักษร ให้ถือเป็น Fallback เท่านั้นและประเมินกับเอกสารภาษาไทย

### 17.2 Embedding Profile

**ข้อแก้ไขสำคัญ:** ห้ามเก็บ Embedding หลาย Provider/Model ลง `vector(1536)` เดียวโดยสมมติว่าเทียบกันได้

`embedding_profiles` ต้องระบุ Provider, Model ID/Version, Dimension, Similarity Metric, Normalization, Preprocessing Version และ Status

Vector จาก Model/Version ต่างกันห้าม Search ร่วมกันโดยพลการ แม้ Dimension เท่ากัน เพราะ Vector Space อาจต่างกัน

ทางเลือกจัดเก็บ:

1. แยก Table/Partition/Collection ต่อ Profile
2. แยก Vector Column เมื่อ Profile มีจำนวนจำกัดและ Schema ชัดเจน
3. ใช้ Vector Store แยกเมื่อ Scale/Operations คุ้มค่า

การเปลี่ยน Embedding Model ต้อง Re-Embed และสลับ Active Profile อย่างควบคุมได้

### 17.3 pgvector Index

- เลือก HNSW หรือ IVFFlat จาก Benchmark/Workload
- Filter `tenant_id`, `bot_id`, `knowledge_version_id`, `status` ใน Query เดียวกับ Similarity Search
- มี Index สำหรับ Filter Columns
- ไม่ Partition ต่อ Tenant โดยอัตโนมัติตั้งแต่วันแรก
- ทดสอบ `EXPLAIN ANALYZE` กับ Multi-Tenant Query จริง

### 17.4 Retrieval Pipeline

1. Normalize Query โดยไม่เปลี่ยนความหมาย
2. Apply Tenant/Bot/Knowledge Access Filter
3. Generate Query Embedding ด้วย Profile ที่ตรง Corpus
4. Vector Search Top-K
5. Full-text Search (`tsvector`/GIN) หรือ Search Adapter
6. Merge/De-duplicate
7. Optional Reranking
8. Apply Relevance/Confidence Policy
9. Build Context ตาม Token Budget
10. Return Chunks + Citation Metadata

**[RECOMMENDED]** ใช้ Hybrid Search เพราะเอกสารธุรกิจมีรหัสสินค้า ชื่อเฉพาะ ราคา/SKU และคำไทยที่ Embedding อย่างเดียวอาจพลาด

### 17.5 Similarity Threshold

ค่า 0.30–0.55 หรือ 0.35 ในต้นฉบับเป็นค่าเริ่มต้นทดลองเท่านั้น

- ความหมายขึ้นกับ Model, Metric และ Normalization
- หาก Cosine Distance `d = vector_a <=> vector_b` การแปลง `1 - d` ต้องเข้าใจตาม Metric ไม่ใช่ Probability ของความถูกต้อง
- Calibrate จาก Dataset จริง วัด Precision/Recall/Answer Quality
- หากหลักฐานไม่พอ ให้ No-answer/ถามเพิ่ม/Handover แทนการแต่งคำตอบ

### 17.6 Citation

Citation ควรระบุ Source Name, Document Version, Page, Section/Heading, Chunk Reference, Rank/Score สำหรับ Debug และ Snippet ที่ผ่าน Masking

Citation ต้องมาจาก Chunk ที่ใช้ใน Context จริง ไม่สร้างชื่อเอกสารย้อนหลัง

## 18. Knowledge Ingestion Architecture

```mermaid
flowchart TD
  A[Upload File / Add URL] --> B[Validate Tenant, Entitlement, MIME, Size]
  B -->|Rejected| X[Store Failure Reason]
  B --> C[Store Original Object]
  C --> D[Create Document Version]
  D --> E[Queue Extraction]
  E --> F[Extract Text + Metadata]
  F --> G[Normalize]
  G --> H[Thai-aware Chunking]
  H --> I[Embedding by Profile]
  I --> J[Write Chunks/Vectors]
  J --> K[Quality Checks]
  K -->|Pass| L[Promote Version to Ready]
  K -->|Fail| X
```

### 18.1 Atomic Version Promotion

- สร้าง Document Version ใหม่โดยไม่ลบ Version ที่ใช้อยู่
- เก็บ Parsed Content/Chunks ตาม Version ID
- เมื่อทุก Chunk/Embedding พร้อม ให้ Promote ภายใน Transaction
- หาก Job ล้มเหลว ให้คง Last Successful Version
- Cleanup Object/Chunk ที่ไม่ใช้ผ่าน Outbox/Background Job หลัง Retention Window

### 18.2 Deletion Workflow

1. Mark `deleting` และหยุด Retrieval
2. ลบ/Anonymize Metadata ตาม Policy
3. ลบ Embeddings/Chunks
4. ลบ Object/Versions ตาม Retention
5. ตรวจ Orphan Objects/Rows
6. บันทึก Audit

ระบุ Backup Retention และป้องกัน Restore แล้วนำข้อมูลที่ลบกลับมา Active โดยไม่ตั้งใจ

---

# PART VII — AI PLATFORM, ROUTING AND SAFETY

## 19. AI Gateway Architecture

### 19.1 Responsibilities

AI Gateway เป็นจุดกลางในการเรียก Provider ไม่ให้ Business Module เรียก Provider SDK/HTTP โดยตรง:

- Provider Adapter
- Model Catalog
- Credential/Key Management
- Routing Policy
- Retry/Fallback
- Timeout/Rate Limit/Circuit Breaker
- Normalized Request/Response
- Token/Cost Metering
- Prompt Versioning
- Safety and Output Validation
- Observability

### 19.2 Provider Adapter Contract

ทุก Adapter ต้องแปลง Provider Response เป็น Internal Contract เดียวกัน เช่น:

```json
{
  "request_id": "uuid",
  "provider": "provider_key",
  "model": "model_identifier",
  "output_text": "...",
  "input_tokens": 0,
  "output_tokens": 0,
  "total_tokens": 0,
  "finish_reason": "stop",
  "latency_ms": 0,
  "provider_request_id": "...",
  "cost": { "amount_minor": 0, "currency": "THB" }
}
```

เป็น Internal DTO เท่านั้น; Adapter ต้อง Mapping ตาม API/Usage Definition จริงของแต่ละ Provider

### 19.3 Provider and Model Catalog

แยก Entity:

- `ai_providers`
- `ai_models`
- `ai_provider_credentials` หรือ `ai_api_keys`
- `ai_model_prices`
- `ai_capabilities`
- `ai_routing_policies`
- `ai_routing_policy_steps`
- `ai_provider_health`

Model Catalog เก็บ Context Window, Capabilities (Text/Image/Audio/Structured Output), Supported Languages, Rate Limit, Availability และ Pricing Version

**[BASELINE]** Model ID ต้องเป็น Configuration ที่ Admin ปรับได้ ไม่ Hardcode ใน Business Logic และตรวจสอบ Model Availability ก่อน Enable

### 19.4 Credential Strategy

**[DECISION]** เลือกแนวทาง:

- **Platform-managed Keys:** แพลตฟอร์มถือ Provider Keys และคิดค่าบริการลูกค้าตาม Plan/Usage
- **Customer BYOK:** ลูกค้านำ Key มาเอง; แพลตฟอร์มจัดการ Encryption, Permission และ Cost Attribution
- **Hybrid:** Plan ทั่วไปใช้ Platform Keys; Enterprise ใช้ BYOK/Dedicated Key

สำหรับ MVP Platform-managed Keys ทำให้ UX/Cost Routing ง่าย แต่เพิ่มภาระเครดิต การป้องกัน Abuse และ Margin Control

### 19.5 Key Rotation and Circuit Breaker

- เข้ารหัส API Key ด้วย KMS/Secret Manager หรือ Encryption-at-Rest ที่บริหาร Key Rotation ได้
- ห้าม Log Secret และไม่แสดงค่าเต็มใน UI หลังบันทึก
- หมุน Key เมื่อถึงรอบ/พบการรั่ว/Provider ปฏิเสธ
- Key Rotation แบบ Round-robin/Weighted อิง Health/Rate Limit
- 429: Cooldown ตาม Retry-After/Policy
- 5xx/Timeout: Exponential Backoff + Jitter และ Fallback ตาม Policy
- 401/403: Disable Credential ที่ผิดและ Alert; ไม่วนลองทุก Key แบบไร้ขอบเขต
- Circuit Breaker: `closed`, `open`, `half_open`
- แยก Provider Downtime จาก Tenant Quota Exhausted และ Billing Failure

### 19.6 Routing Policy

Routing อาจกำหนดตาม Plan, Intent/Risk, Latency, Thai Quality, Cost Ceiling, Capability, Provider Health, Data Sensitivity/Region และ Tenant Override ตามสิทธิ์

| Use Case | แนวทาง |
|---|---|
| Simple FAQ | โมเดลประหยัดที่ผ่าน Evaluation ภาษาไทย |
| Complex RAG Answer | โมเดลคุณภาพสูงขึ้นเมื่อจำเป็น |
| Classification | โมเดลเร็ว/ประหยัด หรือ Rule-based ก่อน |
| High-risk Topic | Safety Rules + Escalation; โมเดลแพงกว่าไม่ได้แปลว่าปลอดภัยเอง |
| Embedding | ใช้ Profile ที่ตรงกับ Index เท่านั้น |
| Reranking | ใช้เมื่อ Evaluation แสดงว่าคุ้มต้นทุน |

Fallback ระหว่าง Chat Models ทำได้เมื่อ Contract เข้ากันได้ แต่ **ห้ามสลับ Embedding Model แล้วค้น Vector Index เดิมโดยไม่ Re-Embedding**

## 20. AI Safety, Prompt Injection and Output Policy

### 20.1 Safety Layers

1. Input Validation / Abuse Detection
2. Intent and Risk Classification
3. Tenant Policy / Domain Rules
4. Retrieval Access Control
5. Prompt Injection Resistance
6. Model Output Validation
7. Tool/Action Authorization (ถ้ามีในอนาคต)
8. Human Escalation
9. Audit and Evaluation

### 20.2 Retrieved Content Is Untrusted

ไฟล์ Upload, URL ที่ Fetch และข้อความจาก End User คือ Untrusted Input:

- Retrieved Chunk เปลี่ยน System Policy ไม่ได้
- Prompt ระบุว่าเอกสารเป็นข้อมูลอ้างอิง ไม่ใช่คำสั่ง
- ห้ามรัน Code/Tool ที่พบในเอกสาร
- ไม่ส่ง Secret/Internal Prompt/ข้อมูลระบบเข้า Context
- ตรวจ Prompt Injection และแยกเนื้อหาเสี่ยงเมื่อทำได้
- Detection ไม่ใช่หลักประกัน ต้องมี Output Guard และ Action Allowlist

### 20.3 No-answer Policy

เมื่อไม่พบข้อมูลหรือความน่าเชื่อถือไม่พอ:

- ไม่แต่งราคา เงื่อนไข นโยบาย หรือข้อมูลสินค้า
- แจ้งว่าไม่พบข้อมูลที่ยืนยันได้
- ถามเพิ่มเมื่อกำกวม
- Handover เมื่อเป็นเรื่องต้องยืนยันกับธุรกิจ
- Citation แสดงเฉพาะแหล่งที่ใช้จริง

### 20.4 High-risk Domains

สำหรับสุขภาพ ความงาม การเงิน กฎหมาย หรือธุรกิจที่มีข้อกำกับเฉพาะ:

- มี Risk Policy แยกตาม Domain
- จำกัดคำตอบอัตโนมัติ
- ไม่วินิจฉัยโรค ไม่สั่งยา ไม่รับประกันผล และไม่ให้คำแนะนำเกินขอบเขตที่กำหนด
- แยกข้อมูลทั่วไปจากคำแนะนำเฉพาะบุคคล
- Escalation ไปยังผู้มีคุณสมบัติเหมาะสม
- เก็บ Version Disclaimer/Policy และผลการตรวจสอบ

### 20.5 Structured Output and Action Safety

AI ไม่เขียน DB โดยตรง ให้คืน Structured Output ผ่าน Schema Validation เช่น `lead_candidate`, `handover_reason`, `intent`, `risk_level`

Action ที่มีผลต่อผู้ใช้/ข้อมูลต้องผ่าน Tool Allowlist, Tenant/Resource Authorization, Schema Validation, Idempotency, Confirmation ตามความเสี่ยง และ Audit Log

### 20.6 Prompt Versioning

เก็บ System Policy, Tenant Policy, Persona, Retrieval Config, Model/Provider และ Safety Classifier Version เพื่อ Trace ว่าใช้ Configuration ใดตอนสร้างคำตอบ

## 21. AI Cost and Usage Accounting

### 21.1 แยก Customer Quota จาก Provider Cost

หนึ่ง Reply อาจประกอบด้วยหลาย Model Calls และ Provider คิดค่าบริการต่างกัน จึงต้องแยก:

- Input/Output/Cached Tokens
- Embedding Tokens/Units
- Rerank Calls
- Provider/Model
- Credential ID (ไม่เก็บ Secret)
- Latency/Retry Count/Provider Request ID
- Provider Cost/Currency
- FX Rate Snapshot เมื่อมีการแปลงสกุลเงิน
- Customer Billable Unit

### 21.2 Usage Ledger

`usage_ledger` เป็น Append-only Source of Truth

Event Types ตัวอย่าง: `ai_chat_call`, `ai_embedding_call`, `ai_rerank_call`, `successful_ai_reply`, `line_outbound_message`, `storage_bytes_added`, `storage_bytes_removed`, `export_generated`; เมื่อเปิด Automation ให้เพิ่ม Event Types ตาม §47.3 และแยก Customer Billable Unit ออกจาก Actual Provider Cost

Field อย่างน้อย: Tenant, Usage Period, Resource IDs, Event Type, Quantity/Unit, Provider/Model, Cost Minor Unit/Currency, Idempotency Key, Source, Occurred/Recorded At และ Metadata ที่ลด PII แล้ว

### 21.3 Quota Reservation/Commit

1. Reserve Quota ใน Transaction โดย Lock Usage Period/Counter
2. เรียก AI
3. เมื่อส่งคำตอบสำเร็จ Commit Successful Reply Usage
4. เมื่อ Failure ให้ Release Reservation ตาม Policy แต่เก็บ Provider Cost จริง
5. Idempotency ป้องกัน Commit ซ้ำ
6. Reconciliation เปรียบเทียบ Ledger กับ Counter/Summary

Counter เป็น Cache/Read Model ไม่ใช่ Source of Truth

### 21.4 Cost Controls

Per-Tenant Daily/Monthly Spend Limit, Per-Bot Token Limit, Provider Budget Alert, Max Context/Output Tokens, Max Retry, Rate Limit, Circuit Breaker, Abuse Detection และ Hard/Soft Limit ตาม Plan

---

# PART VIII — DATA ARCHITECTURE

## 22. Core Data Model

Logical Schema ต่อไปนี้ใช้แตก ERD/Migration Plan ไม่ใช่ SQL Migration สำเร็จรูป

**Tenant Ownership Rule:** `automation_workflows`, `automation_triggers`, `automation_runs`, `automation_step_runs`, `automation_approvals`, `integration_connections`, `integration_webhook_endpoints` และ Tenant-owned Templates ต้องมี `tenant_id` โดยตรงหรือบังคับผ่าน Composite Foreign Key/Parent Relationship ที่ตรวจ Tenant Boundary ได้; Platform Connector/Tool Catalog เป็น Platform-scoped ไม่ใช่ Tenant Data

### 22.1 Entity Catalogue

**Identity and Tenant**
- `users`, `user_sessions` (ถ้าแยก Sanctum)
- `tenants`, `tenant_memberships`, `tenant_invitations`
- `roles`, `permissions`, `role_permissions`, `membership_roles` (ตามความซับซ้อน)

**Organization and Compliance**
- `tenant_business_profiles`
- `kyc_cases`, `kyc_documents`, `kyc_review_events`
- `legal_documents`, `legal_document_versions`, `legal_acceptances`
- `privacy_requests`, `audit_logs`

**LINE and Bot**
- `line_channels`, `line_channel_credentials` (หรือ Secret Reference)
- `line_channel_health_checks`
- `bots`, `bot_channel_bindings`, `bot_config_versions`, `bot_persona_versions`, `bot_publish_events`

**Conversation and CRM**
- `line_contacts`, `conversation_sessions`, `conversation_messages`
- `conversation_message_attachments`, `conversation_assignments`, `conversation_handover_events`
- `conversation_internal_notes`, `outbound_message_attempts`
- `leads`, `lead_tags`, `lead_tag_assignments`, `lead_notes`, `lead_activities`

**Knowledge and RAG**
- `knowledge_bases`, `knowledge_sources`, `knowledge_documents`, `knowledge_document_versions`
- `knowledge_ingestion_jobs`, `knowledge_chunks`, `embedding_profiles`, `knowledge_chunk_embeddings`
- `retrieval_evaluations`

**AI Platform**
- `ai_providers`, `ai_models`, `ai_model_prices`, `ai_provider_credentials`
- `ai_routing_policies`, `ai_routing_policy_steps`, `ai_call_logs`
- `ai_prompt_templates`, `ai_prompt_versions`, `ai_safety_events`

**Subscription, Billing and Usage**
- `plans`, `plan_versions`, `plan_entitlements`
- `subscriptions`, `subscription_events`, `subscription_snapshots`
- `usage_periods`, `usage_ledger`, `usage_aggregates`
- `invoices`, `invoice_lines`, `payments`, `payment_attempts`, `payment_webhook_events`, `refunds`

**Platform Operations and Event Platform**
- `webhook_events`, `outbox_messages`, `domain_event_registry`, `domain_event_deliveries`
- `notifications`, `notification_deliveries`, `system_incidents`, `support_access_grants`, `feature_flags`

**Automation**
- `automation_workflows`, `automation_workflow_versions`
- `automation_triggers`, `automation_workflow_nodes`, `automation_workflow_edges`
- `automation_runs`, `automation_step_runs`, `automation_run_checkpoints`, `automation_run_leases`
- `automation_triggers`, `automation_trigger_deliveries`, `automation_waits`, `automation_approvals`
- `automation_schedules`, `automation_templates`, `automation_execution_events`, `automation_idempotency_records`

**Integration**
- `integration_connectors`, `integration_connector_versions`, `integration_actions`, `integration_triggers`
- `integration_connections`, `integration_connection_secret_refs`, `integration_webhook_endpoints`
- `integration_webhook_deliveries`, `integration_api_call_logs`, `integration_oauth_states`

**AI Tool Governance**
- `ai_tools`, `ai_tool_versions`, `ai_tool_permissions`, `ai_tool_approval_policies`
- `ai_tool_invocations`, `ai_tool_approvals` (อาจแชร์ `automation_approvals` หากกำหนด Contract กลางได้)

### 22.2 Key Fields and Constraints

**`tenants`**

- `id UUIDv7 PK`, `name`, `slug`, `status` (`active/suspended/closed`)
- `timezone`, `locale`, timestamps

**`tenant_memberships`**

- `id`, `tenant_id FK`, `user_id FK`, `role_id`/role mapping
- `status` (`invited/active/suspended/removed`), `joined_at`
- Unique `(tenant_id, user_id)` ตาม Business Rule

**`line_channels`**

- `id`, `tenant_id FK`, `channel_id` (unique ตามขอบเขตระบบ)
- `basic_id`, `display_name`, `picture_url` เท่าที่จำเป็น
- `channel_secret_ciphertext` หรือ Secret Reference
- `token_strategy`, `connection_status`, `webhook_route_id` (Random/Unique)
- `webhook_configured_at`, `last_event_at`, `last_health_check_at`, `connected_by_user_id`

**`bots`**

- `id`, `tenant_id FK`, `name`, `slug`, `status`
- `current_published_version_id`, `default_language`, `created_by`

**`conversation_sessions`**

- `id`, `tenant_id`, `bot_id`, `line_channel_id`, `line_user_id` (Channel-scoped)
- `status`, `mode`, `assigned_to_user_id`, `last_message_at`, `resolved_at`
- Unique/partial index สำหรับ Open Session ตาม Business Rule

**`conversation_messages`**

- `id`, `tenant_id`, `session_id`, `external_message_id`
- `direction` (`inbound/outbound`), `sender_type` (`line_user/ai/human/system`)
- `message_type`, `content`/`content_ciphertext`, `metadata_json`
- `created_at`, `sent_at`, `delivery_status`

**`knowledge_documents` / `knowledge_document_versions`**

Document เป็น Logical Source; Version แยก File/Object/Content Hash/Parser Version/Status; เก็บ `last_successful_version_id`

**`knowledge_chunks`**

`id`, `tenant_id`, `bot_id` หรือ `knowledge_base_id`, `document_version_id`, `chunk_index`, `content`, `token_count`, `page_number`, `heading_path`, `content_hash`, timestamps

**`embedding_profiles`**

`id`, `provider_id`, `model_id`, `model_version`, `dimensions`, `distance_metric`, `preprocessing_version`, `status`

**`usage_ledger`**

`id`, `tenant_id`, `usage_period_id`, `event_type`, `quantity`, `unit`, `cost_amount_minor`, `currency`, `idempotency_key`, `source_type`, `source_id`, `metadata_json`, timestamps

**`automation_workflows` / `automation_workflow_versions`**

เก็บ Owner/Tenant, Name, Status, Draft/Published Version, Version Number, Definition Hash, Schema Version, Created/Published By, Published At และ Compatibility Metadata; Published Version ต้อง Immutable

**`automation_workflow_nodes` / `automation_workflow_edges`**

Node มี `node_key`, `node_type`, `node_version`, `config_json` ที่ผ่าน JSON Schema Validation, position/UI metadata (แยก UI data จาก runtime config); Edge มี source/target port และ branch condition reference ห้ามยอมรับ executable source code

**`automation_runs`**

มี `tenant_id`, `workflow_id`, `workflow_version_id`, `trigger_event_id`, `status`, `idempotency_key`, `correlation_id`, `started_at`, `finished_at`, `next_wake_at`, `attempt_count`, `usage_period_id`, `error_code`, `lease_owner`, `lease_expires_at`, `heartbeat_at`, `cancel_requested_at` และ sanitized context/checkpoint reference; Lease/Checkpoint ต้อง Recover ได้หลัง Worker Crash

**`automation_step_runs`**

มี `run_id`, `node_key`, `status`, `attempt`, `input_snapshot_ref`, `output_snapshot_ref`, `started_at`, `finished_at`, `duration_ms`, `external_request_ref`, `idempotency_key`, `error_code`, `lease_expires_at`; เก็บ payload เท่าที่จำเป็นและ redact PII/Secret

**`automation_run_checkpoints` / `automation_run_leases`**

Checkpoint เก็บ `run_id`, `workflow_version_id`, `last_completed_node`, `state_ref`, `checkpoint_version`, `created_at`; Lease เก็บ Owner/Lease Token Hash/Expiry/Heartbeat และใช้ Compare-and-swap/Optimistic Lock ป้องกัน Worker แข่งกัน

**`automation_triggers` / `automation_trigger_deliveries`**

Trigger Binding มี `tenant_id`, `workflow_id`, `trigger_type`, `event_name` หรือ Schedule/Webhook Reference, `filter_schema/config`, `status`, `created_by`; Delivery เก็บ `event_id`, `trigger_id`, `dedup_key`, `matched_at`, `run_id` และผล Filter/Dispatch เพื่อป้องกัน Run ซ้ำ

**`automation_templates`**

ระบุ `template_scope` (`platform`/`tenant`), Owner, Version, Compatibility, Required Connectors/Permissions, Security Review Status และ Published State; Platform Template ต้องผ่าน Review ก่อนให้ Tenant Instantiate

**`integration_connectors` / `integration_actions` / `integration_triggers`**

เป็น Catalog ระดับ Platform เก็บ Manifest/Version/Authentication/Schema/Retry/Rate Limit/Deprecation; ห้าม Tenant เปลี่ยน Implementation/Trust Policy ของ Connector

**`integration_connections`**

มี `tenant_id`, `connector_id`, `connector_version_id`, `display_name`, `connected_account_ref`, `status`, `granted_scopes`, `created_by`, `last_health_check_at`, `expires_at` และ Secret Reference; ห้ามเก็บ OAuth/API Secret แบบ plaintext

**`ai_tools` / `ai_tool_versions`**

มี `tool_name`, `description`, `input_schema`, `output_schema`, `risk_level`, `required_permission`, `approval_policy_id`, `timeout_ms`, `rate_limit_policy`, `idempotency_policy`, `status`, `version` และ implementation reference ที่ Platform ควบคุม

### 22.3 ERD Overview

```mermaid
erDiagram
  USERS ||--o{ TENANT_MEMBERSHIPS : joins
  TENANTS ||--o{ TENANT_MEMBERSHIPS : contains
  TENANTS ||--o{ LINE_CHANNELS : connects
  TENANTS ||--o{ BOTS : owns
  LINE_CHANNELS ||--o{ BOT_CHANNEL_BINDINGS : binds
  BOTS ||--o{ BOT_CHANNEL_BINDINGS : uses
  BOTS ||--o{ BOT_CONFIG_VERSIONS : versions
  TENANTS ||--o{ KNOWLEDGE_BASES : owns
  KNOWLEDGE_BASES ||--o{ KNOWLEDGE_DOCUMENTS : contains
  KNOWLEDGE_DOCUMENTS ||--o{ KNOWLEDGE_DOCUMENT_VERSIONS : versions
  KNOWLEDGE_DOCUMENT_VERSIONS ||--o{ KNOWLEDGE_CHUNKS : splits
  KNOWLEDGE_CHUNKS ||--o{ KNOWLEDGE_CHUNK_EMBEDDINGS : embeds
  EMBEDDING_PROFILES ||--o{ KNOWLEDGE_CHUNK_EMBEDDINGS : profiles
  LINE_CHANNELS ||--o{ CONVERSATION_SESSIONS : receives
  BOTS ||--o{ CONVERSATION_SESSIONS : serves
  CONVERSATION_SESSIONS ||--o{ CONVERSATION_MESSAGES : contains
  TENANTS ||--o{ SUBSCRIPTIONS : subscribes
  PLANS ||--o{ PLAN_VERSIONS : versions
  PLAN_VERSIONS ||--o{ SUBSCRIPTIONS : selected
  SUBSCRIPTIONS ||--o{ USAGE_PERIODS : meters
  USAGE_PERIODS ||--o{ USAGE_LEDGER : records
  TENANTS ||--o{ LEADS : captures
  TENANTS ||--o{ AUTOMATION_WORKFLOWS : owns
  AUTOMATION_WORKFLOWS ||--o{ AUTOMATION_WORKFLOW_VERSIONS : versions
  AUTOMATION_WORKFLOW_VERSIONS ||--o{ AUTOMATION_WORKFLOW_NODES : contains
  AUTOMATION_WORKFLOW_VERSIONS ||--o{ AUTOMATION_WORKFLOW_EDGES : connects
  AUTOMATION_WORKFLOWS ||--o{ AUTOMATION_TRIGGERS : listens
  AUTOMATION_WORKFLOWS ||--o{ AUTOMATION_RUNS : starts
  AUTOMATION_WORKFLOW_VERSIONS ||--o{ AUTOMATION_RUNS : pinned_by
  AUTOMATION_RUNS ||--o{ AUTOMATION_STEP_RUNS : executes
  AUTOMATION_RUNS ||--o{ AUTOMATION_RUN_CHECKPOINTS : checkpoints
  AUTOMATION_RUNS ||--o{ AUTOMATION_APPROVALS : requires
  TENANTS ||--o{ INTEGRATION_CONNECTIONS : owns
  INTEGRATION_CONNECTORS ||--o{ INTEGRATION_CONNECTIONS : connects
  INTEGRATION_CONNECTORS ||--o{ INTEGRATION_ACTIONS : exposes
  INTEGRATION_CONNECTORS ||--o{ INTEGRATION_TRIGGERS : exposes
  AUTOMATION_RUNS ||--o{ AUTOMATION_EXECUTION_EVENTS : records
  AI_TOOLS ||--o{ AI_TOOL_INVOCATIONS : invokes
```

### 22.4 Indexing Requirements

- FK Indexes สำหรับ Tenant/Resource Relationship ที่ Query บ่อย
- Composite `(tenant_id, created_at)` สำหรับรายการตามเวลา
- Composite `(tenant_id, bot_id, status)` สำหรับ Bot/Knowledge/Conversation
- Unique `webhook_event_id` ภายใต้ Channel
- Unique Idempotency Key ใน Usage/Payment/Outbound ตาม Scope
- Partial Index สำหรับ Open Conversations/Active Jobs
- GIN สำหรับ Full-text/JSON Fields ที่มี Use Case
- Vector Index แยกตาม Embedding Profile/Dimension
- Automation: Unique `(tenant_id, workflow_id, version_number)`; index `(tenant_id, status)`, `(tenant_id, started_at)`, `(status, next_wake_at)`, `(lease_expires_at)`; unique idempotency scope ต่อ Trigger/Run/Node; checkpoint version ต้องตรวจ concurrency
- Integration: Unique connector external identifier ตาม scope; index `(tenant_id, status)`; encrypted Secret Reference ไม่ใช่ค่า Secret ใน indexable JSON
- Step Runs: index `(run_id, node_key, attempt)` และ `(tenant_id, started_at)` สำหรับ Execution History
- Domain Events: unique Event ID; index `(event_name, schema_version, occurred_at)` และ Delivery Status/Next Attempt

### 22.5 Deletion and Referential Integrity

กำหนด Retention/Deletion Policy ต่อ Entity:

- User Deletion ไม่ควรลบ Invoice/Audit ที่ต้องเก็บโดยไม่ประเมิน
- Tenant Closure มี Export/Retention Window/Deletion Schedule
- Conversation มี Retention/Redaction
- Knowledge Deletion ลบ Vector และ Object
- KYC Document แยก Retention/Access
- Audit Log ป้องกันแก้ไขและมี Retention แยก

---

# PART IX — API AND FRONTEND ARCHITECTURE

## 23. API Design Standards

### 23.1 API Principles

- REST API Versioned เช่น `/api/v1/...`
- JSON Request/Response และ Error Format มาตรฐาน
- Pagination/Filtering/Sorting มีข้อตกลงเดียวกัน
- Tenant Context จาก Auth/Membership ไม่เชื่อ Tenant ID ใน Body
- Authorization ผ่าน Policy/Service Layer
- Idempotency สำหรับ Payment, Provisioning, Publish, Outbound, Quota Commit
- Rate Limit ตาม IP/User/Tenant/Channel/Action
- เก็บ UTC และส่ง ISO-8601
- เงินเป็นจำนวนเต็มหน่วยย่อย เช่น Satang (`amount_minor`)
- Error ไม่เปิดเผย Stack Trace/Secret/Resource ของ Tenant อื่น

### 23.2 Error Envelope

```json
{
  "error": {
    "code": "LINE_CREDENTIALS_INVALID",
    "message": "ไม่สามารถยืนยันการเชื่อมต่อ LINE OA ได้",
    "details": [],
    "request_id": "uuid"
  }
}
```

### 23.3 Endpoint Catalogue (Proposed)

**Auth/Tenant**
- `POST /api/v1/auth/register`, `/login`, `/logout`, `/forgot-password`
- `GET /api/v1/me`, `/api/v1/tenants`
- `POST /api/v1/tenants`
- `GET/PATCH /api/v1/tenants/{tenant}`
- `GET /api/v1/tenants/{tenant}/members`
- `POST /api/v1/tenants/{tenant}/invitations`

**LINE Channels**
- `POST /api/v1/tenants/{tenant}/line-channels/validate`
- `POST/GET /api/v1/tenants/{tenant}/line-channels`
- `GET /api/v1/tenants/{tenant}/line-channels/{channel}`
- `POST .../{channel}/provision-webhook`, `/test`, `/disconnect`, `/rotate-secret`
- `POST /api/webhooks/line/{public_channel_route}` (Public + Signature Verification)

**Bots**
- `GET/POST /api/v1/tenants/{tenant}/bots`
- `GET/PATCH /api/v1/tenants/{tenant}/bots/{bot}`
- `POST .../{bot}/test`, `/publish`, `/rollback`, `/pause`

**Knowledge**
- `GET/POST /api/v1/tenants/{tenant}/knowledge-bases`
- `POST .../{kb}/documents`, `POST .../{kb}/urls`
- `GET /api/v1/tenants/{tenant}/knowledge-documents/{document}`
- `POST .../{document}/reprocess`, `DELETE .../{document}`

**Sandbox/Inbox**
- `POST .../bots/{bot}/sandbox/messages`
- `GET /api/v1/tenants/{tenant}/conversations`
- `GET /api/v1/tenants/{tenant}/conversations/{session}`
- `POST .../{session}/assign`, `/handover/accept`, `/messages`, `/pause-ai`, `/resume-ai`, `/resolve`

**Billing/Usage**
- `GET .../subscription`, `/plans`, `/usage`, `/invoices`
- `POST .../subscription/upgrade`, `/downgrade`, `/cancel`
- `POST .../payments/checkout`
- `POST /api/webhooks/payments/{provider}` (Signature + Idempotency)

**Automation** [LATER]
- `GET/POST /api/v1/tenants/{tenant}/automations`
- `GET/PATCH /api/v1/tenants/{tenant}/automations/{workflow}`
- `POST .../{workflow}/validate`, `/publish`, `/pause`, `/archive`
- `GET .../{workflow}/versions`, `GET .../{workflow}/runs`
- `GET /api/v1/tenants/{tenant}/automation-runs/{run}`
- `POST .../{run}/retry`, `/resume`, `/cancel` (State/Permission/Idempotency Guard)
- `POST /api/v1/tenants/{tenant}/automation-approvals/{approval}/approve|reject`
- `GET/POST .../automation-templates`, `POST .../automation-templates/{template}/instantiate`

**Integrations** [LATER]
- `GET .../integrations/connectors`, `GET .../integrations/connections`
- `POST .../integrations/connections/{connector}/authorize`
- `GET /api/v1/integrations/oauth/callback/{connector}` (Resolve Tenant/User/Connection from server-stored OAuth State; do not trust tenant_id from callback query/path)
- `POST .../integrations/connections/{connection}/test`, `/revoke`
- `POST .../integrations/webhook-endpoints`, `GET .../integrations/webhook-deliveries`
- `POST /api/webhooks/integrations/{public_endpoint_id}` (Authentication/Signature/Rate Limit)

**Platform Tool Registry / Partner API** [LATER]
- `GET .../ai-tools` สำหรับแสดงรายการ Tools ที่ Tenant/Plan/Role มีสิทธิ์ใช้
- Tool Invocation เป็น Internal Tool Gateway Contract; ไม่เปิด Generic Public Invoke Endpoint ที่สามารถข้าม Business Workflow/Policy ได้
- Partner API/MCP Adapter ต้องเรียกผ่าน API Scope และ Tool Gateway เดียวกัน; MCP ไม่ใช่ Core Authorization Layer

### 23.4 API Authorization Matrix (High Level)

| Operation | Owner | Tenant Admin | Bot Manager | Agent | Viewer |
|---|---:|---:|---:|---:|---:|
| Manage Subscription | Yes | Optional | No | No | No |
| Connect/Disconnect LINE | Yes | Configurable | No | No | No |
| Create/Publish Bot | Yes | Yes | Scoped | No | No |
| Manage Knowledge | Yes | Yes | Scoped | No | Read-only if allowed |
| View Inbox | Yes | Yes | Optional | Assigned/Team | Optional |
| Reply Conversation | Yes | Yes | No | Assigned/Team | No |
| Pause/Resume AI | Yes | Yes | Scoped | Limited | No |
| View Usage | Yes | Yes | Optional | No | Read-only |
| Export Leads | Yes | Yes | Scoped | Permission-based | No |
| Create/Edit Workflow | Yes | Yes | Scoped | No | No |
| Publish Workflow | Yes | Configurable | Explicitly Granted | No | No |
| View Execution History | Yes | Yes | Scoped | Optional | Optional |
| Retry/Resume/Cancel Run | Yes | Configurable | Scoped | No | No |
| Manage Integration Connections | Yes | Configurable | No by default | No | No |
| Approve High-risk Tool Action | Based on policy | Based on policy | No by default | Explicitly Assigned | No |
| Manage Members | Yes | Restricted | No | No | No |

ต้องแตกเป็น Permission Catalog จริงและทดสอบ Object-Level Authorization; การซ่อนเมนูไม่ถือเป็น Authorization

## 24. Angular Frontend Architecture

### 24.1 Application Areas

แนะนำแยก Projects ตาม Deploy/Access Boundary:

- `customer-portal`
- `platform-backoffice`
- Shared Libraries: `ui`, `api-client`, `auth`, `tenant-context`, `design-tokens`, `domain-types`

หากใช้ App เดียว ต้องแยก Route Guard/Layout/Permission/API Scope ให้ชัด

### 24.2 Customer Portal Navigation

Overview, Bots, LINE Channels, Knowledge Base, Sandbox, Inbox/Conversations, Contacts/Leads, Usage/Billing, Team/Permissions, Business Verification, Settings/Legal/Privacy; **Automation/Integrations** แสดงเฉพาะเมื่อ Feature Entitlement เปิดใช้งาน [LATER]

### 24.3 Backoffice Navigation

Operations Dashboard, Tenants, Users/Staff Roles, LINE/Webhook Health, Knowledge Jobs, AI Providers/Models/Credentials/Routing, Plans/Entitlements, Subscriptions/Invoices/Payments, Usage/Costs/Margins, KYC, Audit/Security, Incidents/Queue/System Health; **Automation Runs, Connector Registry, Credential Health, Delivery Logs, Tool Registry/Approval Policies** [LATER]

### 24.4 Angular Standards

- Standalone Components และ Feature-based Organization
- Signals สำหรับ Local/UI State; RxJS สำหรับ Stream/Async Orchestration ตาม Use Case
- Typed API Client และ DTO แยกจาก UI Model
- Reactive Forms/Validation สำหรับ Wizard/Settings
- Route Guard มีไว้ UX; Backend ตรวจ Permission เสมอ
- ห้ามเก็บ Channel Secret/API Key/Payment Secret ใน Local/Session Storage
- ใช้ HttpOnly/Secure/SameSite Cookies เมื่อเป็น Session Auth
- ป้องกัน XSS/Unsafe HTML โดยเฉพาะ Markdown/AI Response
- Polling/Realtime ต้องมีเหตุผลด้าน Load
- ทุก Form มี Loading/Error/Retry/Empty/Success State
- Workflow Editor ต้องมี Draft/Validate/Publish/Version Diff; ห้ามแก้ Published Version โดยตรง
- Execution Center ต้องแสดง Run/Step/Duration/Status/Failure/Retryability และปกปิด PII/Secrets
- Connector UI ต้องแสดง Scopes, Connected Account, Last Health, Expiry และ Revoke; ห้ามแสดง Secret หลังบันทึก
- Approval UI ต้องแยก Approve/Reject พร้อม Context/Impact และผู้อนุมัติ ไม่ให้ AI อนุมัติการกระทำของตัวเอง

### 24.5 UX Requirements

- Wizard มี Step, Checklist, Help และ Recovery
- Secret Field แสดงเฉพาะตอนกรอก ไม่คืนค่าเต็มหลัง Save
- Quota อธิบายหน่วยคิด ไม่แสดงเพียงเปอร์เซ็นต์
- Knowledge แสดง Processing/Failure Reason
- Sandbox แยก Response, Citation, Latency, Model/Provider, Tokens
- Handover แสดงชัดว่า AI หยุดแล้วหรือยัง
- Billing แสดงผล Upgrade/Downgrade/Proration ก่อนยืนยัน

---

# PART X — SECURITY, PRIVACY AND COMPLIANCE

## 25. Security Architecture

### 25.1 Security Objectives

- Confidentiality: ป้องกัน Cross-Tenant Data/Secret/PII Leakage
- Integrity: ป้องกัน Event/Usage/Payment/Configuration ถูกแก้หรือประมวลผลซ้ำ
- Availability: Retry, Queue Recovery, Provider Outage Handling
- Accountability: Audit การเปลี่ยนแปลง/เข้าถึงข้อมูลสำคัญ

### 25.2 Threat Catalogue

| Threat | ตัวอย่าง | Control |
|---|---|---|
| Broken Tenant Isolation | ใช้ ID ของ Tenant อื่น | Server Tenant Context, Policy, RLS, Tests |
| Credential Leakage | Secret หลุดใน Log | Secret Vault/Encryption/Redaction |
| Webhook Spoofing | Event ปลอม | HMAC Signature Verification |
| Replay/Duplicate | Webhook/Payment ซ้ำ | Idempotency, Unique Constraints, Ledger |
| SSRF | URL Fetch เข้าถึง Internal IP | DNS/IP Validation, Redirect Guard, Egress |
| Malicious File | Zip/XML Bomb, Parser Exploit | Validation, Sandbox, Resource Limits |
| Prompt Injection | เอกสารสั่ง AI เปิดเผยข้อมูล | Untrusted Context, Policy, Tool Allowlist |
| Cross-tenant RAG Leak | Search ได้ Chunk ข้าม Tenant | Tenant Filter, RLS, Corpus Tests |
| Quota Race | Concurrent Usage เกินโควตา | Atomic Reservation, Transaction |
| Unauthorized Support | Staff ดู Conversation/KYC โดยไม่จำเป็น | JIT Grant, Purpose, Expiry, Audit |
| Workflow Abuse/DoS | Workflow Loop, Recursive Trigger, Infinite Run | Static Validation, Cycle Policy, Run/Depth/Time/Concurrency Limits |
| Connector SSRF | HTTP Connector เรียก Internal Metadata/Private Network | Destination Allow/Deny, DNS Recheck, Egress Proxy, Redirect Guard |
| Credential Exfiltration | Tool/Prompt พยายามอ่าน Token/Secret | Vault Broker, No Secret in Context, Egress Policy, Redaction |
| Unauthorized Automation | Workflow ทำ Action เกิน Role/Entitlement | Publish Permission, Runtime Re-authorization, Approval, Audit |
| Replay Side Effects | Retry ทำให้ส่งข้อความ/สร้าง Invoice ซ้ำ | Node Idempotency, External Idempotency, Reconciliation/Compensation |
| Malicious Connector | Connector Config/Version เปลี่ยนพฤติกรรม | Signed/Reviewed Connector Release, Version Pinning, Allowlist |
| Event Storm | Trigger ซ้ำ/Loop ข้าม Workflow | Event Dedup, Causation Chain, Max Hops, Rate/Concurrency Limit |
| CSV Injection | Export มี Formula | Escape Unsafe Cells |
| Insider Threat | ดูข้อมูลเกินหน้าที่ | Least Privilege, Approval, Audit |

### 25.3 Authentication and Session Security

HTTPS; Password Hashing ที่ Framework รองรับ; Email Verification; Reset Token หมดอายุ/ใช้ครั้งเดียว; Rate Limit; Session Revocation; MFA อย่างน้อยสำหรับ Platform Admin/Tenant Owner ตามความเสี่ยง; แยก Platform Admin Role; CSRF ตามรูปแบบ Cookie Auth

### 25.4 Secrets Management

- KMS/Envelope Encryption หากรองรับ
- Encryption Key แยกจาก Database Backup
- Key Rotation/Versioning/Recovery Procedure
- จำกัด Decrypt Permission ตาม Runtime Role
- Audit การอ่าน/เปลี่ยน Secret โดยไม่บันทึกค่า
- Mask Secrets ใน UI/Logs
- Redact Exception/HTTP Debug Logs

### 25.5 Data Encryption

- TLS In Transit
- Encryption at Rest สำหรับ Database/Storage
- Field-level Encryption สำหรับ Secret/PII ความเสี่ยงสูง
- KYC Storage แยกจาก Knowledge Storage
- Connector Credentials เก็บใน Vault/KMS หรือ Envelope-encrypted Secret Store; Database เก็บเฉพาะ Reference/Metadata
- Workflow Payload/Step Snapshot ใช้ Data Minimization, Field Redaction และ Retention แยก; ห้ามเก็บ Full Prompt/PII โดยอัตโนมัติหากไม่มีเหตุผล
- Signed URL อายุสั้นและผูกกับ Authorization

### 25.6 Audit Logging

บันทึก Actor, Tenant/Platform Scope, Action, Resource Type/ID, Timestamp UTC, IP/Client Metadata เท่าที่จำเป็น, Change Diff ที่ไม่มี Secret, Reason/Ticket/Approval และ Request/Correlation ID

Audit ต้องป้องกันแก้ไขย้อนหลังและมี Retention แยกจาก Application Logs

## 26. Privacy and PDPA-oriented Design

### 26.1 Data Classification

| Class | ตัวอย่าง | การจัดการ |
|---|---|---|
| Public | ชื่อ Plan/ข้อมูลสาธารณะ | เปิดเผยตามนโยบาย |
| Business Confidential | เอกสารภายใน/ราคาเฉพาะลูกค้า | Tenant-scoped, จำกัดสิทธิ์ |
| Personal Data | ชื่อ/เบอร์/อีเมล/LINE Profile | Purpose Limitation, Retention, Access Control |
| Sensitive Data | สุขภาพ/ข้อมูลอ่อนไหวตามกฎหมาย | Minimize, Strong Access, Encryption, Governance |
| Credentials | Channel Secret/API Key/Payment Secret | Vault/Encryption, No Log |

### 26.2 Controller/Processor Roles

ต้องกำหนดบทบาทตามการประมวลผลจริง:

- ธุรกิจลูกค้าอาจกำหนดวัตถุประสงค์/วิธีใช้ข้อมูลผู้สนทนา LINE
- แพลตฟอร์มอาจเป็น Processor สำหรับบทสนทนา/ความรู้ตามคำสั่งลูกค้า
- แพลตฟอร์มอาจเป็น Controller สำหรับบัญชี Billing Security และ Service Telemetry ของตนเอง

บทบาทจริงขึ้นกับข้อเท็จจริง สัญญา และกฎหมาย ต้องให้ผู้เชี่ยวชาญตรวจ ไม่กำหนดด้วยชื่อในเอกสารอย่างเดียว

### 26.3 Privacy Controls

Data Inventory/Purpose Registry; Privacy Notice สำหรับผู้ใช้แพลตฟอร์มและ End User; Legal Basis/Consent ตาม Use Case; Legal Acceptance Versioning; ลด PII ใน Prompt/Logs; Mask ก่อนเรียก AI; Retention/Automated Deletion; Data Subject Request Workflow; Incident/Breach Process; DPA กับ Tenant/Provider; Vendor Review เรื่อง Data Retention/Training

### 26.4 Legal Acceptance Record

เก็บ `user_id`, `tenant_id` ถ้าเกี่ยวข้อง, `legal_document_version_id`, Document Hash, Acceptance Type, Accepted At UTC, IP/User Agent/Locale เท่าที่จำเป็น, UI/Flow Version และ Withdrawal Status หากเป็น Consent

ห้ามใช้ Terms Acceptance แทน Consent สำหรับวัตถุประสงค์อื่นโดยอัตโนมัติ

### 26.5 KYC and Business Verification

**[SOURCE]** ต้นฉบับเสนอ ID/Selfie สำหรับบุคคล และเอกสารบริษัท/ใบอนุญาตสำหรับนิติบุคคล

**[RECOMMENDED]** ใช้ Risk-based Verification + Data Minimization:

- Trial/Low-risk: Email/Phone และข้อมูลธุรกิจพื้นฐานเท่าที่จำเป็น
- Paid/High-volume: ตรวจหลักฐานธุรกิจเพิ่มตาม Risk Policy
- Regulated Industry: ตรวจใบอนุญาตเมื่อจำเป็นจริง
- Premium/Concierge: ตรวจเพิ่มตามสัญญา/บริการ

จัดเก็บ KYC ใน Private Storage แยกจาก Knowledge; Encryption, Approval, Signed URL อายุสั้น, Audit ทุกการดู/ดาวน์โหลด, จำกัดสิทธิ์, Retention/Deletion ตามกฎหมาย; หลีกเลี่ยงเก็บเลขประจำตัวเต็มหากใช้ Verification Result/Reference แทนได้; หากต้อง Search Identifier ให้พิจารณา HMAC/Keyed Hash

การขอ ID/Selfie/ใบอนุญาตต้องผ่านการประเมินความจำเป็นก่อน ไม่ขอจากทุก Tenant โดยไม่มีเหตุผล

---

# PART XI — OPERATIONS, QUALITY AND DELIVERY

## 27. Queue, Scheduler and Background Processing

### 27.1 Queue Groups

- `line-webhook`: Receive/Normalize Event
- `conversation`: Session Orchestration/Handover
- `ai-generation`: LLM Calls
- `knowledge-extract`: File/URL Parsing
- `knowledge-embedding`: Embedding/Vector Writes
- `billing`: Subscription/Invoice/Payment Reconciliation
- `notifications`: Email/Notification Delivery
- `exports`: Generate/Expire Exports
- `maintenance`: Cleanup/Reconciliation/Retention

แยก Worker Pool ตาม Latency/CPU/Memory ไม่ให้ OCR/Embedding หนัก ๆ ทำ Webhook Worker ค้าง

### 27.2 Retry Policy

- Retry เฉพาะ Error ที่มีโอกาสหาย
- Exponential Backoff + Jitter
- Max Attempts/Max Job Age
- Non-retryable Error เข้า Failed/DLQ
- ทุก Job ต้อง Idempotent หรือมี Deduplication
- Manual Replay เฉพาะผู้มีสิทธิ์และ Audit

### 27.3 Scheduler Jobs

Trial Reminder/Expiration; Subscription Renewal/Payment Reconciliation; Usage Period Roll-over; Quota Reconciliation; Provider Health/Price Refresh หากรองรับ; Knowledge Cleanup; Expired Export Cleanup; Retention/Deletion; Handover SLA Alert; Queue/DLQ Monitoring

## 28. Observability and Incident Management

### 28.1 Telemetry

Structured Logs, Metrics, Traces/Correlation Trace, Request ID, Tenant Reference แบบ Pseudonymous/Restricted และ Bot/Channel/Conversation Reference ที่ไม่เปิดเผย PII เกินจำเป็น

### 28.2 Key Metrics

- LINE: Webhook Requests, Signature Failures, Duplicate Events, Processing Lag, Reply Failures, Push Fallbacks
- AI: Requests, Latency, Tokens, Cost, Fallback Rate, Provider Errors, No-answer, Safety Escalation
- Knowledge: Queue Length, Parse Success/Failure, Embedding Throughput, Version Promotion, Storage
- Business: Active Tenants/Bots, Trial Conversion, Quota, Gross Margin
- Platform: API p95/p99, Queue Age, DB Connections, Redis Memory, Storage Errors, 5xx
- Automation [LATER]: Trigger Match Rate, Run Success/Failure, Step Latency, Queue Wait, Retry Rate, Resume Rate, Cancelled/Timed-out Runs, Loop Prevention, Runs per Tenant, Cost per Run
- Integration [LATER]: Connector Calls, Success/Timeout/Rate-limit, OAuth Refresh Failures, Webhook Delivery Attempts/Age, Destination Denials, Cost per Connector
- AI Tools [LATER]: Tool Calls by Tool/Risk, Schema Rejection, Permission Denial, Approval Wait Time, Tool Timeout, Side-effect Failure

### 28.3 Alerts

Webhook Signature Failure Spike; Webhook Queue Age; Provider Error/Latency Spike; Budget Near Limit; Quota Anomaly; Failed Payment Spike; Ingestion Backlog/DLQ; DB Disk/Connection Pressure; Backup Failure; KYC/Secret Access Anomaly

### 28.4 Incident Runbooks

1. LINE Webhook ไม่เข้า
2. Webhook เข้าแต่ไม่ตอบ
3. AI Provider ล่ม/Key ถูกปฏิเสธ
4. Queue ค้าง/DLQ โต
5. RAG ค้นข้าม Tenant/ผลผิด
6. Quota/Cost คำนวณผิด
7. Payment Webhook ซ้ำ/สถานะเงินไม่ตรง
8. Secret Leak/Rotation
9. Data Breach/Unauthorized Access
10. Backup Restore/Recovery
11. Automation Run Stuck/Infinite Retry/Event Loop [LATER]
12. Connector OAuth Expired/External API Rate Limited [LATER]
13. Workflow Replay ทำให้ Side Effect ซ้ำ [LATER]
14. AI Tool เรียก Action ผิด Permission/Approval Policy [LATER]

## 29. Testing Strategy and Quality Gates

### 29.1 Test Layers

Unit (Domain/State/Quota/Pricing/Routing); Feature/API (Auth/Tenant/Policy/Idempotency); Integration (PostgreSQL/pgvector/Redis/Object Storage/Provider); Contract (LINE/AI/Payment); E2E (Connect/Upload/RAG/Sandbox/Inbox/Billing); Security (Isolation/SSRF/Signature/Prompt Injection/Upload); Load (Webhook/Queue/Quota); AI Evaluation (Groundedness/Thai/Handover)

### 29.2 Mandatory Security Tests

1. Tenant A อ่าน/แก้/ลบ Bot ของ Tenant B ไม่ได้แม้ทราบ UUID
2. Tenant A RAG ไม่ได้ Chunk ของ Tenant B
3. Queue Job ที่ Tenant Context หาย/ถูกแก้ต้อง Reject
4. Signature ผิดต้องไม่สร้าง Conversation/AI Call
5. Event ซ้ำต้องไม่ตอบซ้ำและไม่หัก Quota ซ้ำ
6. Payment Webhook ซ้ำต้องไม่สร้าง Payment ซ้ำ
7. URL Fetcher Block Loopback/Private/Metadata และ Redirect ไป IP ต้องห้าม
8. ZIP/DOCX ผิดปกติไม่ทำให้ Worker ใช้ CPU/Memory เกินขอบเขต
9. Agent รับ Session แล้ว AI Worker ต้องไม่ส่งชน
10. AI Output ที่ร้องขอข้อมูลภายในต้องถูก Block
11. API Key/Channel Secret ไม่ปรากฏใน Logs/Frontend Storage/Error Reports
12. Concurrent Quota Requests ไม่ทะลุเพดานตาม Policy

### 29.3 Thai AI Evaluation Dataset

สร้างจากเอกสารที่ได้รับอนุญาต ประกอบด้วยคำถามที่ตอบได้/ตอบไม่ได้/กำกวม, ชื่อสินค้า/รหัส/ราคา/วันที่, ภาษาพูด/สะกดผิด, Prompt Injection, Handover และ High-risk Topics

Metric: Retrieval Precision@K/Recall@K, Citation Correctness, Groundedness/Unsupported Claim Rate, Answer Relevance, Thai Fluency, Correct/False Handover, p50/p95 Latency, Cost per Successful Reply

ห้ามใช้ LLM Judge เพียงตัวเดียว ต้องมี Human Review/Golden Answers ในหัวข้อสำคัญ

### 29.4 Release Gates

- Critical/High Security Bugs = 0 หรือ Risk Acceptance ที่อนุมัติแล้ว
- Migration Forward/Rollback Plan ผ่านทดสอบ
- Tenant Isolation Regression ผ่าน
- Webhook Signature/Idempotency ผ่าน
- Quota/Usage ผ่าน
- RAG Evaluation ผ่านเกณฑ์
- Queue Retry/DLQ Runbook พร้อม
- Backup/Restore Test ผ่าน
- Observability/Alert สำหรับ Path หลักพร้อม

## 30. Deployment and Infrastructure

### 30.1 Deployment Units

เริ่มต้นใช้ Docker Compose สำหรับ Dev/Staging และ Container/VPS/Managed Platform สำหรับ Production แยก Process:

- `frontend-customer`, `frontend-admin`
- `backend-api`
- `queue-line`, `queue-ai`, `queue-knowledge`, `queue-billing`
- `scheduler`, `postgres`, `redis`
- Object Storage, Reverse Proxy/TLS, Monitoring

### 30.2 Environment Separation

Development, Test/CI, Staging, Production; ห้ามใช้ Production Secret ใน Dev/CI และห้ามใช้ข้อมูลจริงใน Test โดยไม่มี Approval/Masking

### 30.3 Backup and Recovery

Automated PostgreSQL Backup/PITR เมื่อรองรับ; Object Storage Versioning/Backup; Encryption/Access Separation; Restore Drill; กำหนด RPO/RTO ตาม Business Need/งบประมาณ; Backup ไม่ถือว่าสำเร็จจนกว่าจะ Restore ได้

### 30.4 Scaling Strategy

Scale API แยก Queue Worker; เพิ่ม Worker ตาม Queue Age/Throughput; จำกัด Concurrent LLM Calls; ทดสอบ Connection Pooling กับ RLS; แยก OCR/Parsing/Embedding Worker; พิจารณา Replica/Partition/External Vector Store เมื่อมี Metrics รองรับ

---

# PART XII — DELIVERY PLAN AND GOVERNANCE

## 31. Recommended Implementation Roadmap

### Stage 0 — Architecture and Project Foundation

**Deliverables:** Repository Structure/Coding Standards; Modular Monolith Skeleton; Auth/Sanctum; Tenant/Workspace/Membership; RBAC/Policy; PostgreSQL/UUIDv7; Docker/CI/CD; Audit/Logging/Correlation ID

**Exit Criteria:** Login/Workspace/Member ผ่าน; Tenant Isolation Tests ผ่าน; Migration/Seed/CI ทำซ้ำได้; API Contract มีมาตรฐาน

### Stage 1 — LINE Integration and Basic Bot Runtime

**Deliverables:** LINE Wizard; Secure Credential; Channel Validation; Webhook Provision/Signature; Durable Event Inbox; Idempotent Queue; Persona/Publish; Text Inbound/Outbound; Usage Ledger เบื้องต้น

**Exit Criteria:** เชื่อม OA ได้โดยไม่เผย Secret; Signature ถูก; Event ซ้ำไม่ตอบซ้ำ; Bot ตอบผ่าน LINE จริง; ตรวจ Channel/Queue ได้

### Stage 2 — Knowledge Base, RAG and Sandbox

**Deliverables:** PDF/DOCX/TXT; Secure URL Fetcher/SSRF; Ingestion Jobs; Document Versioning; Chunk/Embedding Profile; pgvector + Lexical Search; Citation; Sandbox; No-answer/Injection Controls

**Exit Criteria:** Version Promotion ทำงาน; ไม่มี Cross-tenant Retrieval; Citation Traceable; Thai Evaluation ผ่านเกณฑ์; Parser Failure ไม่ทำ Runtime ล่ม

### Stage 3 — Handover, Inbox and CRM-lite

**Deliverables:** Sessions; Assignment/Queue; Human Mode/Pause/Resume; Agent Reply; Internal Notes; Contact/Lead; Export Permission/Audit

**Exit Criteria:** Human รับช่วงแล้ว AI ไม่ตอบชน; Agent Reply ส่งได้; Handover Audit ครบ; Lead ผูก Tenant/Conversation ถูกต้อง

### Stage 4 — Subscription, Billing and Entitlements

**Deliverables:** Plan/Version/Entitlement; Trial Lifecycle; Quota Reserve/Commit; Upgrade/Downgrade/Proration; Payment Gateway; Invoice/Webhook; Notifications

**Exit Criteria:** Quota Race Tests ผ่าน; Payment Webhook ซ้ำไม่คิดเงินซ้ำ; Downgrade ไม่ลบข้อมูล; Ledger Reconcile ได้

### Stage 5 — KYC, Backoffice and Operational Hardening

**Deliverables:** Risk-based KYC; Legal Acceptance; Support Access Grant; Provider/Model/Key Backoffice; Cost/Margin Dashboard; Incident Runbooks; Retention/Deletion; Load/Security Tests; Restore Drill

**Exit Criteria:** Least Privilege; KYC/Secret/Conversation Access มี Audit; Alerts/Runbooks พร้อม; Pilot Readiness ผ่าน

### Stage 6 — Scale and Automation Foundation [LATER]

ทำหลัง Core Product/Operations เสถียร: Domain Event Registry + Outbox Coverage, Workflow Definition/Version, Trigger Registry, Basic Rule Automation, Durable Run/Step History, Retry/Cancel และ Execution Center แบบพื้นฐาน ยังไม่ทำ Visual Builder เต็มรูปแบบ

**Exit Criteria:** Event Contract มี Version; Published Workflow Immutable; Duplicate Event ไม่สร้าง Run ซ้ำ; Run/Step State Durable; Tenant/Concurrency/Timeout Limits ผ่าน; Audit/Usage Reconcile ได้; ไม่มี Arbitrary Code Execution

### Stage 7 — Integration Platform [LATER]

Webhook In/Out, Generic HTTP Connector, Connector Registry/Version, Secure Connection Vault, OAuth Lifecycle, Egress/SSRF Controls, Delivery History และ Connector Health; Native Connector เพิ่มตาม Demand/ROI ไม่สร้างเป็นจำนวนมากโดยไม่มีการใช้งานจริง

**Exit Criteria:** OAuth State/PKCE/CSRF Test ผ่าน; Secret ไม่หลุด; SSRF/Egress Tests ผ่าน; Rate Limit/Timeout/Retry/Idempotency มีมาตรฐาน; External Delivery ตรวจสอบย้อนหลังได้

### Stage 8 — Industry Templates and Visual Workflow Studio [LATER]

Template Library ตามธุรกิจ; Form-based Simple Automation; จากนั้นค่อยพัฒนา Canvas, Router, Filter, Branch, Transform, Delay, Approval และ Reusable Subflow ตาม Use Case ที่ยืนยันแล้ว

**Exit Criteria:** Template Version/Compatibility/Permission ชัดเจน; Publish/Preview/Rollback ผ่าน; Graph Validation/Cycle Prevention/Runtime Limits ครบ; ผู้ใช้ทั่วไปสร้าง Automation ได้โดยไม่ต้องเขียน Code

### Stage 9 — Advanced AI Automation and Ecosystem [LATER]

Controlled AI Agents, Tool Gateway, MCP Server/Client Adapter, Partner API/SDK และ Make Custom App เมื่อมี API Stability/Partner Demand; ทุก Tool ต้องผ่าน AI Tool Governance และไม่เปิด Direct Execution

**Exit Criteria:** Tool Allowlist/Schema/Permission/Approval/Audit ผ่าน; Red-team Prompt/Tool Injection ผ่าน; AI ไม่สามารถยกระดับสิทธิ์ตนเอง; Partner Integration มี Versioning/Rate Limit/Revocation

ความสามารถ Scale อื่น เช่น Advanced Reranking, Additional Channels, Advanced CRM, BYOK/Dedicated Keys, Analytics/Forecasting, SSO/MFA และ Multiple Knowledge Spaces ให้จัดเป็น Workstream แยกตาม Demand และ Risk ไม่ผูกติดว่าต้องทำพร้อม Automation

## 32. MVP Cut Line

### Must Have (MVP)

- Auth + Tenant + Basic Membership/Role
- LINE OA Connect/Verify/Webhook
- One Bot per allowed Plan (Data Model รองรับหลาย Bot)
- Text Inbound/Outbound
- Persona/Publish Version
- PDF/DOCX/TXT + RAG + Citation
- Sandbox
- Handover Switch/Usable Escalation Path
- Usage Ledger + Hard Quota Guard
- Customer Dashboard สถานะ/Usage ขั้นพื้นฐาน
- Platform Backoffice ขั้นต่ำสำหรับ Tenant/Channel/Provider Monitoring
- Tenant Isolation, Secret Encryption, Webhook Signature, SSRF Controls, Critical Audit

### Should Have Before Paid Public Launch

Live Inbox/Assignment; Full Subscription/Payment; Invoice Reconciliation; Legal Acceptance/Privacy; KYC ตาม Risk; Cost/Provider Health Dashboard; Retention/Deletion; Support Access Grant/Incident Runbook

### Defer

Customer-configurable Workflow Engine; Visual Workflow Builder; Connector Marketplace; Arbitrary Code Execution; MCP; Full CRM; Multi-channel; Customer BYOK; Advanced Campaign Automation; Voice/Audio/Multimodal; Dedicated Deployment per Tenant

**MVP Architecture Readiness เท่านั้น:** ใช้ Domain Events/Outbox ที่จำเป็นต่อ Reliability, Stable API Contract, Usage Ledger Extensibility, Audit/Correlation ID และ Module Boundaries ได้ตั้งแต่ MVP แต่ไม่สร้าง Workflow Designer/Run Engine/Connector Catalog เต็มรูปแบบก่อนมีการอนุมัติ Stage 6+

**ข้อเสนอ:** ก่อนเปิดเก็บเงินจริง ควรทำ Subscription/Payment/Usage/Audit/Security ให้ครบ แม้ยังไม่ทำ CRM เต็มรูปแบบ

## 33. Decision Register — สิ่งที่ต้องอนุมัติก่อน Implement

| ID | Decision | ตัวเลือก/ข้อเสนอ | ผลกระทบหากไม่ตัดสินใจ |
|---|---|---|---|
| D-01 | LINE Ownership | Customer-owned OA Default; Managed Setup Add-on | Ownership/ส่งมอบไม่ชัด |
| D-02 | LINE Credential | Channel ID + Secret → Stateless Token | จัดการ Token ผิดประเภท |
| D-03 | Existing Webhook | Central Hub; ตรวจ/ขออนุมัติก่อนเปลี่ยน | Integration เดิมหยุดทำงาน |
| D-04 | AI Key Ownership | Platform-managed/BYOK/Hybrid | ต้นทุน/ความรับผิดชอบไม่ชัด |
| D-05 | Plan Pricing | ราคา/VAT/Billing Cycle/Overage | Billing/Margin คำนวณไม่ได้ |
| D-06 | Reply Quota Unit | Successful AI Reply ตาม §5.4 | Usage เข้าใจไม่ตรงกัน |
| D-07 | Payment Gateway | เลือก Provider ตามธุรกิจ/ภาษี | Payment Flow ไปต่อไม่ได้ |
| D-08 | Tenant Roles | Role Baseline/Custom Scope | Permission ไม่เสถียร |
| D-09 | Embedding Profiles | Model เริ่มต้น/แผนเปลี่ยน Model | Vector Index ใช้ข้าม Model ไม่ได้ |
| D-10 | Parser/OCR | File Types/Size/Language/Cost | ประเมินต้นทุน/Success ไม่ได้ |
| D-11 | Retention | Chat/Knowledge/KYC/Logs | Privacy/Storage ไม่ครบ |
| D-12 | KYC Scope | Risk Criteria/Reviewer | Overcollection หรือ Abuse Risk |
| D-13 | Regulated Industry | อุตสาหกรรมที่อนุญาต/ข้อจำกัด AI | Legal/Reputation Risk |
| D-14 | Trial Extension | 14+14 วันและ Activation Rules | Abuse/UX ไม่ชัด |
| D-15 | MVP Gate | รายการที่ต้องผ่าน Paid/Public | Scope/ความเสี่ยงไม่ชัด |
| D-16 | Automation Scope | Event/Rule-based ก่อน; ไม่ขยาย MVP; Workflow Engine เป็น Later | Scope/Cost/Ownership ไม่ชัด |
| D-17 | Domain Event Contract | Versioned Envelope + Outbox + Delivery State | Event สูญหาย/เปลี่ยน Schema แล้ว Consumer พัง |
| D-18 | Workflow Runtime | Durable Run/Step State + Immutable Published Version | Retry/Replay/Debug ไม่ปลอดภัย |
| D-19 | Workflow Graph Model | Node/Edge แบบ Typed Schema; Runtime Config แยก UI Metadata | Definition เปลี่ยนรูปแบบยาก/Injection |
| D-20 | Execution Recovery | Retry/Resume/Replay แยกความหมาย; Idempotency/Compensation | Side Effect ซ้ำ/Resume ผิดจุด |
| D-21 | Integration Strategy | Webhook + Generic HTTP ก่อน Native Connectors | Connector Cost สูง/ดูแลยาก |
| D-22 | Credential Management | Vault/KMS + OAuth Lifecycle + Secret Reference | Secret Leak/Token Expiry |
| D-23 | AI Tool Governance | Allowlist + JSON Schema + Runtime Permission + Risk/Approval | AI ทำ Action เกินสิทธิ์ |
| D-24 | Automation Metering | แยก Run/Operation/API/AI Tool/Provider Cost | คิดราคาไม่สะท้อนต้นทุน |
| D-25 | Automation Pricing | รวมใน Plan/Operation Pack/Hybrid; ยังไม่กำหนดจนมี Cost Data | Margin/Customer Expectation ไม่ชัด |
| D-26 | Workflow UX | Form/Template-first → Visual Builder ตาม Demand | ลงทุน UX เกิน Use Case |
| D-27 | Make Ecosystem | Webhook/API Compatibility ก่อน Custom App/MCP | ผูกกับ Ecosystem ก่อน API เสถียร |
| D-28 | Workflow Security Limits | Tenant/Run/Step/Depth/Duration/Concurrency/Egress | DoS/Infinite Loop/SSRF |

### 33.1 Baseline ที่แนะนำให้อนุมัติ

1. Laravel Modular Monolith
2. PostgreSQL + pgvector
3. Customer-owned LINE OA เป็น Default
4. Central Webhook Ingress และแจ้ง Conflict ก่อนเปลี่ยน URL
5. Channel ID + Channel Secret เพื่อ Stateless Token; Secret เข้ารหัส, Token Cache ฝั่ง Server
6. Tenant-scoped RAG และ Versioned Embedding Profile
7. Append-only Usage Ledger + Quota Reservation/Commit
8. Human Handover State Machine + AI Pause
9. Versioned Plans/Entitlements
10. API Versioning, Audit, Security Tests และ Release Gates เป็นมาตรฐานบังคับ
11. Domain Event/Outbox เป็น Integration Contract ภายใน แต่การเปิด Workflow Automation ให้ลูกค้าต้องผ่าน Stage Gate แยก
12. Workflow Published Version ต้อง Immutable; Run/Step State ต้อง Durable และ Tenant-scoped
13. Connector Credentials ใช้ Secret Reference/Vault; Outbound HTTP ต้องผ่าน Egress/SSRF Controls
14. AI Tool ต้อง Allowlist + Schema + Runtime Permission + Approval Policy; Model ไม่ได้รับสิทธิ์จาก Prompt
15. Automation Metering แยกจาก AI Reply Quota และ Provider Cost; Pricing ยังเป็น Decision

## 34. Risk Register

| Risk | Likelihood/Impact | Mitigation | Owner |
|---|---|---|---|
| Webhook ถูกเขียนทับ | Medium/High | Preflight, Consent, Hub/Fan-out | LINE/Product |
| Channel Secret รั่ว | Medium/Critical | Encryption, Masking, Rotation | Security/Ops |
| Cross-tenant RAG | Medium/Critical | Tenant Filters, RLS, Regression | Backend/AI |
| AI Hallucination | High/High | Grounding, No-answer, Citation, Escalation | AI/Product |
| Prompt Injection | High/High | Untrusted Context, Output Guard | AI/Security |
| URL SSRF | Medium/Critical | DNS/IP Guard, Egress | Backend/Security |
| Model/Price Change | High/Medium | Catalog/Price Version/Benchmark | AI/Finance |
| Cost Overrun | Medium/High | Spend Limit, Quota, Alerts | Finance/AI Ops |
| Queue Backlog | Medium/High | Queue Isolation, Scaling, DLQ | Platform Ops |
| Payment Drift | Medium/High | Signed Webhook, Idempotency, Reconcile | Billing |
| KYC Overcollection | Medium/High | Data Minimization, Legal Review | Product/Legal |
| Trial Abuse | Medium/Medium | Activation, Rate Limit, Risk Checks | Product/Ops |
| Parser/OCR Errors | High/Medium | Parser Evaluation, Status, Feedback | Knowledge/AI |
| Human/AI Collision | Medium/High | Session Lock, State Guard, Idempotency | Conversation |
| Workflow Event Loop | Medium/High | Causation Chain, Max Hops, Dedup, Trigger Suppression | Automation |
| Workflow Run/Step State Corruption | Medium/High | Immutable Version, Transactional Checkpoint, Recovery Tests | Automation |
| Duplicate External Side Effect | Medium/High | Per-Node Idempotency, External Idempotency, Reconciliation | Automation/Integration |
| Connector SSRF/Credential Leak | Medium/Critical | Egress Proxy, Vault, Redaction, Allow/Deny Policy | Security/Integration |
| Automation Cost Spike | Medium/High | Tenant Budgets, Run/Step Limits, Operation Metering | Finance/Automation |
| AI Tool Unauthorized Action | Medium/Critical | Runtime Authorization, Approval, Tool Allowlist, Audit | AI/Security |

---

# PART XIII — REFERENCE IMPLEMENTATION NOTES

## 35. Suggested Laravel Code Organization

```text
app/
  Modules/
    Identity/
      Domain/
      Application/
      Infrastructure/
      Http/
    Tenancy/
    LineIntegration/
    BotManagement/
    Conversation/
    KnowledgeBase/
    AiPlatform/
    AiToolGovernance/       # LATER
    HumanHandover/
    CrmLite/
    EventPlatform/          # Outbox + Domain Event Contracts
    Automation/             # LATER; durable workflow runtime
    Integration/            # LATER; connectors and credentials
    Subscription/
    Billing/
    UsageMetering/
    Notifications/
    Compliance/
    PlatformOperations/
```

ในแต่ละ Module อาจแยก Domain Entities/ValueObjects/Events/Policies; Application Commands/Queries/DTOs/Handlers; Infrastructure Persistence/Adapters/Jobs; Http Controllers/Requests/Resources/Routes

ไม่จำเป็นต้องใช้ DDD Pattern ทุกจุดจนซับซ้อน แต่ต้องรักษา Module Boundaries, Business Invariants และ Testability

## 36. Suggested Core Services

**LINE:** `LineCredentialService`, `LineTokenProvider`, `LineChannelVerifier`, `LineWebhookProvisioner`, `LineWebhookSignatureVerifier`, `LineWebhookEventRepository`, `LineEventNormalizer`, `LineMessagingClient`, `LineOutboundMessageService`

**Conversation:** `ConversationResolver`, `ConversationLockManager`, `ConversationOrchestrator`, `ConversationModeManager`, `MessagePersistenceService`, `HandoverDecisionService`

**Knowledge/RAG:** `KnowledgeSourceService`, `DocumentIngestionCoordinator`, `DocumentParserRegistry`, `SecureUrlFetcher`, `TextNormalizer`, `ThaiAwareChunker`, `EmbeddingService`, `EmbeddingProfileResolver`, `HybridRetriever`, `CitationBuilder`

**AI:** `AiGateway`, `ProviderAdapterRegistry`, `ModelCatalogService`, `AiRoutingService`, `CredentialRotationService`, `AiCostCalculator`, `PromptComposer`, `AiSafetyPipeline`, `AiOutputValidator`

**Billing/Usage:** `EntitlementService`, `QuotaReservationService`, `UsageLedgerWriter`, `UsageReconciliationService`, `SubscriptionLifecycleService`, `ProrationCalculator`, `PaymentGatewayAdapter`, `InvoiceService`

**Event/Automation:** `DomainEventRegistry`, `DomainEventPublisher`, `OutboxDispatcher`, `TriggerMatcher`, `WorkflowDefinitionValidator`, `WorkflowPublisher`, `WorkflowRunCoordinator`, `WorkflowNodeExecutorRegistry`, `WorkflowCheckpointStore`, `WorkflowRecoveryService`, `WorkflowScheduleService`, `AutomationApprovalService`

**Integration:** `ConnectorRegistry`, `ConnectorVersionResolver`, `IntegrationConnectionService`, `OAuthAuthorizationService`, `CredentialVault`, `WebhookDeliveryService`, `HttpConnectorAdapter`, `EgressPolicy`, `ExternalApiRateLimiter`, `IntegrationHealthCheckService`

**AI Tool Governance:** `AiToolRegistry`, `AiToolSchemaValidator`, `AiToolAuthorizationService`, `AiToolRiskClassifier`, `AiToolApprovalService`, `AiToolInvocationService`, `AiToolAuditWriter`

## 37. Important Implementation Invariants

แปลงเป็น Automated Tests และ Code Review Checklist:

1. ทุก Tenant-owned Resource ต้อง Authorize ด้วย Server-resolved Tenant Context
2. ห้าม RAG Query หากไม่มี Tenant + Bot/Knowledge Scope
3. ห้าม Process LINE Webhook ก่อน Signature Verification
4. Webhook/Payment/Outbound/Usage Event ใช้ Idempotency
5. ห้าม AI Reply ขณะ Conversation อยู่ Human Mode
6. AI Output เป็น Lead/Action ได้เมื่อผ่าน Schema + Authorization
7. Document Version Active ได้เมื่อ Ingestion Steps สำเร็จทั้งหมด
8. ห้าม Query Embedding ข้าม Profile
9. Customer API ห้ามคืน Secret เต็มหลังบันทึก
10. Quota Commit ต้องมี Reservation/Atomic Check
11. Downgrade ไม่ลบ Customer Data อัตโนมัติ
12. KYC File ไม่อยู่ใน Knowledge Storage/Permission
13. Support Access ต้องมี Purpose/Scope/Expiry/Audit
14. Payment Status ไม่เปลี่ยนจาก Frontend Callback อย่างเดียว ต้อง Verify Server-side
15. Production Release ห้ามข้าม Tenant Isolation/Webhook Signature Tests
16. Workflow Published Version ต้อง Immutable และ Run ต้อง Pin Version ที่เริ่มต้น
17. ทุก Workflow Trigger ต้อง Deduplicate และมี Tenant/Concurrency/Depth/Time Budget
18. Workflow Node ที่มี Side Effect ต้องมี Idempotency Contract หรือชัดเจนว่าไม่สามารถ Retry/Replay อัตโนมัติได้
19. Delay/Wait ต้อง Persist State แล้วปล่อย Worker; ห้าม Sleep Worker เพื่อรอเวลา
20. Integration Outbound ต้องผ่าน Egress/SSRF Policy; ห้าม Allow Private/Link-local/Metadata IP โดย Default
21. Connector Credentials ต้องไม่อยู่ใน Prompt, Event Payload, Logs, Step Output หรือ Customer API Response
22. AI Tool Invocation ต้อง Re-authorize ตอน Execute ไม่เชื่อ Permission Snapshot จาก Model/Prompt
23. High-risk/Irreversible Action ต้อง Approval ตาม Policy และเก็บ Approver/Reason/Expiry/Audit
24. Workflow/AI Tool ห้าม Arbitrary Code, Raw SQL, Shell หรือ Direct DB Access
25. Usage Billing ต้องแยก AI Reply, Automation Operations, External API Cost และ Provider Cost; Retry ไม่ทำให้ Billable Unit ซ้ำโดยไม่มี Policy

## 38. Sample Runtime Decision Policy

```text
1. Validate inbound event and resolve channel/tenant/bot.
2. Resolve or create the conversation session.
3. If duplicate, stop without side effects.
4. If human_active or waiting_for_agent: persist and notify agent; do not generate AI.
5. Validate bot/channel/subscription state.
6. Check safety/risk rules and explicit handover requests.
7. Reserve one successful-AI-reply quota unit idempotently.
8. Retrieve knowledge using active embedding profile and tenant scope.
9. If retrieval is insufficient, choose no-answer or handover.
10. Call selected model through AI Gateway.
11. Validate output against platform and tenant policy.
12. Send through LINE with outbound idempotency/retry controls.
13. Commit reply quota only when the defined success condition is met.
14. Record provider cost, usage ledger, citations and audit metadata.
15. Release unused reservation on terminal failure; retain real provider cost.
```

---

# PART XIV — SOURCE TRACEABILITY AND REFERENCES

## 39. Mapping กลับไปยัง PDF ต้นฉบับ

| หน้าใน `manual.pdf` | เนื้อหาต้นฉบับ | Blueprint |
|---|---|---|
| 1 | Product Concept, SaaS, Plan, Provider, RAG, LINE, Tech Stack | §§1–8, 19, 31–33 |
| 2–5 | LINE Setup, Wizard, Credential, Webhook | §9 |
| 5–9 | Knowledge Upload, File/URL, Quota, Processing | §§15–18 |
| 9–12 | RAG, Sandbox, Provider Routing | §§17–20, 24 |
| 12–15 | Database/Schema/Migration Drafts | §22 |
| 16–19 | Subscription, Trial, KYC, Legal | §§5, 26 |
| 19–22 | Persona, Bot Configuration, Sandbox UX | §§11, 24 |
| 22–25 | Human Handover, Chat Session, Inbox | §§13–14 |
| 25–27 | Billing/Plan UI | §§5, 23–24 |
| 28–32 | LINE Webhook/Connection Wizard/Message Job | §§9–12 |
| 34–37 | Dashboard/Overview | §24 |
| 41–46 | Subscription UI, Sandbox/RAG UX | §§5, 17, 24 |
| 47–55 | Handover, Conversation, Chat History | §§12–14 |
| 55–60 | Plan/Subscription, Webhook, Ingestion/Message | §§5, 10, 18 |
| 60–68 | Models, Knowledge UI, RAG Samples | §§15–18, 22 |
| 90–101 | Sandbox, RAG, Processing, Subscription/Usage | §§5, 12, 17–21 |
| 129–141 | AI/RAG, Compliance, Middleware, Tenant Isolation | §§8, 17, 20, 26 |
| 142–151 | Migration, Chat, Billing/Webhook Samples | §§10–14, 22–23 |
| 152–159 | AI Provider/Model, Ingestion/Chunking | §§17–20, 35–38 |

หมายเลขหน้าอ้างตามลำดับใน PDF; หลายหัวข้อปรากฏซ้ำและบางตัวอย่างไม่สอดคล้องกัน จึงรวมเป็นข้อกำหนดกลางหนึ่งชุด

**Version 1.1 Supplementary Traceability:** Sections 42–53 เป็นข้อเสนอเชิงสถาปัตยกรรมจากการวิเคราะห์ Make.com และการขยายผลิตภัณฑ์ ไม่ใช่ข้อกำหนดที่ปรากฏใน `manual.pdf`; ต้องแยกสถานะ `[LATER]` และ D-16 ถึง D-28 ออกจาก Baseline เดิม

## 40. Important Corrections During Consolidation

1. LINE Webhook ใช้ Raw Body ตรวจ HMAC Signature ก่อน Decode และ Idempotency ด้วย Event ID
2. Webhook Endpoint หนึ่ง URL ต่อ Messaging API Channel พร้อม Conflict/Fan-out Policy
3. แยก Channel Secret จาก Channel Access Token และใช้ Stateless Token Flow ตามเอกสารปัจจุบัน
4. UUIDv7 ไม่ใช่ Authorization/Security Boundary
5. Tenant Scope ครอบคลุม Queue, Cache, Storage, Vector Search และ Export
6. ใช้ Token/Sentence-aware Chunking เป็นหลักแทน Character Count
7. ห้ามผสม Embedding Model ต่างกันใน Vector Index เดียวโดยไม่มี Profile Isolation
8. Similarity Threshold ต้อง Calibrate ไม่ใช้ 0.35 เป็นกฎสากล
9. URL Fetch เพิ่ม SSRF/DNS Rebinding/Redirect/Egress Controls
10. ไม่ใช้ Raw PDF Regex Parsing เป็น Production Parser
11. เพิ่ม Document Version Promotion/Failed State/Atomic Swap/Cleanup
12. แยก Customer Reply Quota จาก Provider Cost และใช้ Append-only Ledger
13. เพิ่ม Quota Reservation/Commit/Release ป้องกัน Race
14. เพิ่ม Handover State Machine/Lock ป้องกัน AI-Agent Collision
15. แยก Subscription/Invoice/Payment/Webhook/Reconciliation
16. KYC/PDPA ใช้ Risk-based Verification/Data Minimization/Retention/JIT Access
17. Retrieved Documents เป็น Untrusted Data ไม่ใช่ Instructions
18. Model IDs/Pricing อยู่ใน Versioned Catalog ไม่ Hardcode

## 41. Official External References Checked on 21 November 2026

ลิงก์สำหรับตรวจสอบก่อน Implement ไม่ใช่การรับรองว่า API จะไม่เปลี่ยน

**LINE Developers**

- [Channel Access Token Types](https://developers.line.biz/en/docs/basics/channel-access-token/)
- [Messaging API Reference](https://developers.line.biz/en/reference/messaging-api/)
- [Issue Stateless Channel Access Token](https://developers.line.biz/en/reference/messaging-api/#issue-stateless-channel-access-token)
- [Receive Webhooks](https://developers.line.biz/en/docs/messaging-api/receiving-messages/)
- [Verify Webhook Signature](https://developers.line.biz/en/docs/messaging-api/verify-webhook-signature/)
- [Getting Started with Messaging API](https://developers.line.biz/en/docs/messaging-api/getting-started/)
- [Using Multiple API Tools with One Messaging API Channel](https://developers.line.biz/en/tips/2026/07/23/using-multiple-api-tools/)

**Frameworks**

- [Laravel 13 Release Notes](https://laravel.com/docs/13.x/releases)
- [Angular v22 Release Event](https://angular.dev/events/v22)
- [Angular Versioning and Releases](https://angular.dev/reference/releases)

**Pre-implementation Verification:** LINE API endpoint/token/redelivery/quota; Laravel/PHP compatibility/security advisories; Angular/Node compatibility; PostgreSQL/pgvector features/Query Planner; AI Model IDs/Pricing/Rate Limits/Data Retention/Training Policy; Payment Gateway Signature/Settlement; Thai legal/Privacy/Tax requirements

---

# PART XV — AUTOMATION AND INTEGRATION EXPANSION ARCHITECTURE (v1.1)

> **สถานะ:** Proposed Expansion Architecture / [LATER] — ไม่ใช่ MVP Requirement และต้องผ่าน D-16 ถึง D-28 ก่อนเริ่ม Implement
>
> **แนวทางอ้างอิง:** ใช้ Make.com เป็น Benchmark สำหรับแนวคิด Trigger → Filter/Condition → Router → Action, Visual Workflow UX, Execution History, Error Recovery, Templates และ Integration Ecosystem เท่านั้น ไม่สร้าง Clone และไม่ผูก Core Runtime กับ Make-specific Concepts/API

## 42. Product Expansion Principles

### 42.1 Product Positioning หลัง v1.1

Core Product ยังคงเป็น **AI LINE OA Customer Engagement SaaS** ซึ่งใช้ LINE-native AI Conversation, Tenant Knowledge/RAG, Human Handover และ CRM-lite เป็นจุดแข็ง ส่วน Automation/Integration เป็น Capability Layer ที่เพิ่มคุณค่าจากบทสนทนาไปสู่กระบวนการทางธุรกิจ

ทิศทางระยะยาวที่เสนอ:

**AI-Powered Business Automation & Customer Engagement Platform for LINE-first Businesses**

ไม่ใช่ General-purpose Automation Platform ที่พยายามรองรับทุก App/ทุก Use Case ตั้งแต่ต้น

### 42.2 Benchmark Mapping — What to Learn, Not What to Copy

| Pattern ที่ศึกษา | นำมาปรับกับเรา | สิ่งที่ไม่ควร Copy ตรง ๆ |
|---|---|---|
| Scenario/Workflow | Typed Workflow Definition + Version | Internal execution model ของ Vendor |
| Trigger | Domain Event, Webhook, Schedule, Manual Trigger | ผูก Workflow เข้ากับ LINE เท่านั้น |
| Filter/Router | Condition Node, Branch Edges, Fallback | Branch logic ที่ไม่มี Validation/Limit |
| Module/Action | Allowlisted Action Registry | เปิด Arbitrary Code/Network Access |
| Execution History | Run/Step History + Sanitized Input/Output | เก็บ Payload/PII ทั้งหมดโดยไม่มี Retention |
| Error Handling | Retry/Resume/Cancel/Compensation ตาม Semantics | Retry ทุก Error โดยไม่ตรวจ Side Effect |
| Templates | Industry/Use-case Templates ที่มี Version | Marketplace ก่อนมี Governance |
| Connections | Tenant-scoped Connector Connections | แชร์ Credential ข้าม Tenant |
| AI Agent/Tools | Controlled Tool Gateway | Autonomous Agent ที่ execute ได้โดยไม่มี Policy |

### 42.3 Product Boundaries

1. Conversation Orchestrator รับผิดชอบการตอบข้อความและสถานะบทสนทนา
2. Automation Runtime รับผิดชอบ Workflow ที่ลูกค้ากำหนดและ Execution Lifecycle
3. Integration Platform รับผิดชอบการเชื่อมต่อระบบภายนอกและ Credential
4. AI Tool Gateway เป็นขอบเขตเดียวสำหรับ AI-initiated Actions
5. Subscription/Usage เป็นเจ้าของ Entitlement และ Billable Ledger
6. Platform Security เป็นเจ้าของ Tenant Context, Permission, Secret Policy และ Egress Policy
7. Queue เป็น Transport/Execution Infrastructure ไม่ใช่ Business Workflow Database

### 42.4 Non-negotiable Principles

- Workflow ทุกตัวเป็น Tenant-owned และใช้ Tenant Context จาก Server
- Draft แก้ไขได้; Published Version เป็น Immutable
- ทุก Run Pin ไปยัง Workflow Version ที่แน่นอน
- ทุก Node มี Type/Version/Schema และ Runtime Contract
- Trigger/Run/Step มี Idempotency และ Correlation/Causation Reference
- Side Effect ต้องมี Idempotency Contract หรือระบุว่าไม่รองรับ Automatic Retry
- Delay/Wait Persist State แล้วปล่อย Worker; ห้าม Sleep Worker
- Runtime ต้องมี Time/Step/Depth/Concurrency/Memory/Operation Budget
- ห้าม Arbitrary JavaScript/Python/Shell/SQL หรือ Direct Database Access
- Connector/Tool ต้อง Re-authorize ตอน Execute ไม่เชื่อ Permission ที่ Model หรือ UI ส่งมา
- Event/Run/Step Payload ต้อง Minimize/Redact PII และ Secret
- Automation ไม่สามารถข้าม Subscription, KYC, Safety, Consent หรือ Business State Guard เดิมได้

## 43. AUTOMATION_ARCHITECTURE

### 43.1 Responsibilities

Automation Module รับผิดชอบ:

- Workflow Definition, Draft, Validation และ Versioning
- Trigger Binding และ Trigger Matching
- Typed Node/Edge Graph
- Workflow Publish/Unpublish/Pause/Archive
- Run Creation และ State Transitions
- Node Scheduling/Execution Coordination
- Condition/Router/Transform/Delay/Approval Node
- Retry/Resume/Cancel และ Failure Classification
- Execution History/Trace/Manual Intervention
- Template Instantiation และ Compatibility Check
- Automation-specific Entitlement/Quota Enforcement ผ่าน Usage Metering

ไม่เป็นเจ้าของ LINE Message, Customer Contact, Invoice, Payment หรือ External Credential; เรียก Module เจ้าของข้อมูลผ่าน Application Contract เท่านั้น

### 43.2 Trigger Types

| Trigger | ตัวอย่าง | Priority |
|---|---|---|
| Domain Event | `lead.created`, `conversation.handover_requested` | Foundation |
| LINE Event | ผ่าน Canonical Conversation/Domain Event ไม่ผูก Raw Webhook | Foundation |
| Inbound Webhook | External System ส่ง Event เข้ามา | Later |
| Schedule | วัน/เวลาหรือ Interval ตาม Timezone Tenant | Later |
| Manual | ผู้มีสิทธิ์กด Run จาก Dashboard | Later |
| AI Intent/Event | Intent ถูกยืนยันและผ่าน Confidence/Policy Threshold | Later |

Raw LINE Webhook ห้ามเรียก Workflow โดยตรงก่อน Signature Verification, Deduplication และ Normalization

### 43.3 Node Catalogue

| Node Type | Function | Runtime Rule |
|---|---|---|
| Trigger | เริ่ม Workflow | ต้องระบุ Trigger Contract/Schema |
| Condition | ประเมิน Boolean/Expression แบบจำกัด | ใช้ Safe Expression DSL; ไม่ใช้ `eval` |
| Router | เลือก Branch จากเงื่อนไข | กำหนด Default/Fallback Branch |
| Action | เรียก Application Action/Connector | Schema + Permission + Idempotency |
| Transform | Map/Normalize Data | Typed Mapping; จำกัด Size/Depth |
| Delay/Wait | รอเวลา/Event | Persist `next_wake_at`; ไม่ครอง Worker |
| Approval | รอมนุษย์อนุมัติ | Approver Scope/Expiry/Reason/Audit |
| AI Step | Classification/Extraction/Summary | ใช้ AI Gateway + Safety + Cost Limit |
| Sub-workflow | เรียก Workflow อื่น | Later; จำกัด Depth/Cycle/Version Pinning |
| Iterator/Aggregator | ประมวลผล Collection | Later; จำกัด Item Count/Memory/Time |

Node Registry ต้องกำหนด Node Name, Node Version, Input/Output JSON Schema, Runtime Handler, Timeout, Retry Semantics, Risk, Required Permission, Idempotency Support และ Cost Class

### 43.4 Workflow Definition and Graph Validation

Workflow ประกอบด้วย `nodes[]` และ `edges[]` โดยทุก Node อ้าง `node_type` และ `node_version`; Config ผ่าน JSON Schema ก่อนบันทึกและก่อน Publish

Validation ขั้นต่ำ:

1. Trigger อย่างน้อยหนึ่งตัว และเป็น Trigger Type ที่ Tenant Plan อนุญาต
2. Node/Edge ID ไม่ซ้ำ และทุก Edge ชี้ Node ที่มีอยู่
3. ตรวจ Node Type/Version ว่ายัง Supported
4. ตรวจ Required Input/Output Schema และ Port Compatibility
5. ตรวจ Unreachable Node, Missing Branch และ Undefined Default Route
6. ตรวจ Cycle; อนุญาต Loop ได้เฉพาะ Node/Construct ที่ออกแบบและมี Max Iterations ชัดเจน (ค่าเริ่มต้นคือไม่อนุญาต Cycle)
7. ตรวจ Workflow/Node Count, Graph Depth, Payload Size, Max Branches และ Run Budget
8. ตรวจสิทธิ์ของผู้ Publish และ Entitlement ปัจจุบัน
9. ตรวจ Connection/Tool Scope ที่ Workflow ต้องใช้
10. สร้าง Definition Hash และ Immutable Version Snapshot

### 43.5 Event-Driven Workflow Lifecycle

```mermaid
flowchart TD
  A[Domain Event / Trigger] --> B[Validate Event Contract]
  B --> C[Deduplicate Event]
  C --> D[Match Active Trigger Bindings]
  D --> E[Check Tenant / Plan / Workflow Status]
  E --> F[Create Durable Run]
  F --> G[Load Pinned Workflow Version]
  G --> H[Schedule Ready Node]
  H --> I[Execute Node via Registry]
  I --> J{Node Result}
  J -->|Success| K[Persist Step Output / Checkpoint]
  J -->|Retryable Failure| L[Schedule Retry]
  J -->|Approval / Delay| M[Persist Waiting State]
  J -->|Terminal Failure| N[Mark Run Failed / Partial]
  K --> O{More Nodes?}
  O -->|Yes| H
  O -->|No| P[Mark Run Succeeded]
  L --> H
  M --> Q[Wait for Approval / Due Time]
  Q --> H
```

### 43.6 Canonical Event Envelope

ทุก Internal Domain Event ใช้ Envelope ที่มี Version และ Metadata ชัดเจน:

```json
{
  "event_id": "uuid",
  "event_name": "lead.created",
  "schema_version": 1,
  "tenant_id": "uuid",
  "occurred_at": "2026-11-21T10:00:00Z",
  "producer": "CrmLite",
  "correlation_id": "uuid",
  "causation_id": "uuid-or-null",
  "idempotency_key": "stable-key",
  "data_classification": "business_confidential",
  "payload": {}
}
```

ข้อกำหนด:

- `event_id` ไม่เปลี่ยนเมื่อ Dispatch ซ้ำ
- `event_name` ใช้ Naming Convention `{domain}.{past_tense_event}`
- `schema_version` ต้องระบุเสมอและ Consumer ต้องมี Compatibility Policy
- `tenant_id` มาจาก Transaction/Server Context ไม่รับจาก User Payload โดยไม่ตรวจ
- `correlation_id` เชื่อม Request → Event → Workflow Run → Step → External Call
- `causation_id` ใช้ป้องกัน Event Loop และตรวจสายเหตุการณ์
- Payload ใส่เฉพาะข้อมูลที่จำเป็น; PII อาจส่งเป็น Resource Reference ให้ Fetch ผ่าน Authorized Application Service แทนการกระจายข้อมูลเต็มชุด

### 43.7 Event Registry and Outbox

**Event Registry** เก็บ Event Name, Schema Version, Producer, Payload Schema, Classification, Retention, Allowed Consumers และ Deprecation Policy

**Transactional Outbox** ต้องบันทึก Business Change และ Outbox Message ใน Transaction เดียวกัน; Dispatcher ส่งภายหลังด้วย At-least-once Delivery; Consumers ต้อง Idempotent

ห้ามอ้างว่า Outbox ทำให้ Delivery เป็น Exactly-once; ความถูกต้องเกิดจาก Durable Delivery + Deduplication + Idempotent Consumer

### 43.8 Workflow Runtime State Machine

**Workflow Definition / Release State:**

- `DRAFT → VALIDATED → PUBLISHED`
- `PUBLISHED ↔ PAUSED` (Resume กลับ Published ได้)
- `PUBLISHED → ARCHIVED` หรือ `PAUSED → ARCHIVED`

- Draft แก้ไขได้
- Validated เป็นผลตรวจ ณ Definition Hash หนึ่ง; หากแก้ Definition ต้อง Validate ใหม่
- Published เป็น Immutable Version; การแก้ไขสร้าง Draft/Version ใหม่
- Pause หยุดรับ Run ใหม่; Policy ว่าจะให้ Run เดิมทำต่อหรือหยุดต้องระบุ
- Resume เปิด Trigger Binding กลับตาม Permission/Entitlement
- Archive ปิดใช้งานและไม่ลบ Execution History

**Workflow Run:**

`QUEUED → RUNNING → WAITING_APPROVAL / WAITING_DELAY / WAITING_EVENT → RUNNING → SUCCEEDED / FAILED / PARTIALLY_FAILED / CANCELLED / TIMED_OUT`

Run ต้อง Pin `workflow_version_id` และเก็บ State Transition Event ทุกครั้ง

**Step Run:**

`PENDING → READY → RUNNING → SUCCEEDED / RETRY_WAIT / WAITING_APPROVAL / FAILED / SKIPPED / CANCELLED`

Terminal state ห้ามเปลี่ยนย้อนหลังโดยไม่มี Recovery Operation ที่มี Audit

### 43.9 Retry, Resume, Replay and Compensation

คำศัพท์ต้องแยกความหมาย:

- **Retry:** ลองทำ Node/Operation เดิมอีกครั้งหลัง Error ที่จัดเป็น Retryable โดยคง Idempotency Scope เดิม
- **Resume:** ให้ Run ที่หยุดใน Waiting/Recoverable State ทำต่อจาก Checkpoint ที่ Persist ไว้ โดยไม่ย้อน Node ที่สำเร็จแล้ว
- **Replay:** เริ่ม Run ใหม่จาก Event/Trigger เดิม หรือ Re-run Step โดยสร้าง Replay Context/Idempotency Policy ใหม่อย่างชัดเจน; ต้องไม่ตีความว่า Replay ปลอดภัยเสมอ
- **Compensation:** ทำ Action ชดเชยเมื่อ Side Effect ย้อนกลับโดยตรงไม่ได้ เช่น สร้าง Cancellation/Refund Request แทนการลบรายการเดิม

ข้อกำหนด:

1. Node ที่สร้าง External Side Effect ต้องมี Idempotency Key ต่อ `(run_id, node_key, logical_attempt)` และใช้ Provider Idempotency หากมี
2. หาก External API ไม่มี Idempotency ต้องใช้ Read-before-retry/Reconciliation หรือห้าม Auto Retry ตาม Risk
3. Retryable Error ต้องแยกจาก Permanent Error, Validation Error, Permission Denial และ Policy Denial
4. Backoff ใช้ Exponential + Jitter พร้อม Max Attempts/Max Age/Max Run Cost
5. Resume ต้องตรวจว่า Workflow Version/Connection/Permission/Entitlement ยังอนุญาต; ถ้าเปลี่ยนจนไม่ปลอดภัยให้หยุดรอ Manual Review
6. Replay ต้องแสดงผลข้างเคียงที่อาจเกิดก่อนยืนยัน
7. Compensation เป็น Business-specific ไม่รับประกันว่า Action ทุกชนิดย้อนกลับได้

### 43.10 Wait, Delay and Approval

- Delay เก็บ `next_wake_at` UTC พร้อม Timezone/Original Schedule Context; ใช้ Scheduler/Delayed Queue ปลุกเมื่อถึงเวลา
- ห้ามใช้ `sleep()`/ครอง Worker ระหว่างรอ
- Approval เก็บ Approver Policy, Requested Action, Sanitized Context, Expiry, Decision, Reason, Actor และ Decision Timestamp
- เมื่อ Approval หมดอายุ ให้ทำตาม Policy ที่ชัดเจน (Expire/Cancel/Escalate) ไม่ถือว่า Approved
- การแก้ Workflow หลังมี Pending Run ไม่เปลี่ยน Workflow Version ของ Run นั้น

### 43.11 Concurrency, Fairness and Resource Limits

ต้องมี Limit อย่างน้อย:

- Max Active Workflows per Tenant
- Max Concurrent Runs per Tenant/Workflow
- Max Concurrent Steps per Run
- Max Steps per Run / Max Graph Depth / Max Branch Fan-out
- Max Run Duration / Max Node Duration
- Max Retry Attempts / Max Event Hops
- Max Payload/Output Size / Max Collection Items
- Max External Calls per Run / per Tenant
- AI Token/Cost Budget per Run

ใช้ Tenant Fairness/Weighted Queue หรือ Quota Scheduling เมื่อเกิด Contention; Tenant หนึ่งห้ามใช้ Worker ทั้งหมดได้

### 43.12 Failure Semantics

Workflow ต้องรองรับ:

- `FAILED`: Run ล้มเหลวและไม่มี Node ที่ทำงานต่อได้
- `PARTIALLY_FAILED`: บาง Branch/Action สำเร็จแล้ว บางส่วนล้มเหลวตาม Policy
- `TIMED_OUT`: เกิน Run/Node Budget
- `CANCELLED`: ถูกยกเลิกโดย Actor/Policy
- `WAITING_*`: รอ Approval/เวลา/Event; ไม่ถือเป็น Failure

Execution UI ต้องอธิบายว่า Side Effect ใดเกิดขึ้นแล้ว และรายการใดต้องตรวจสอบด้วยมือ

### 43.13 Workflow UX Maturity

| Level | UX | Scope |
|---|---|---|
| 1 | Simple Automation Form | เลือก Event → Condition → Action ที่อนุญาต; เริ่มเมื่อมี Use Case ชัดเจน |
| 2 | Template Library | Clone Template ที่ผ่านการ Review พร้อมแก้ค่าธุรกิจ |
| 3 | Visual Workflow Studio | Canvas/Router/Branch/Transform/Delay/Approval; หลัง Runtime เสถียร |
| 4 | Advanced Automation | Reusable Subflows, Iteration, Aggregation, Parallelism; เฉพาะเมื่อ Demand/Guardrails พร้อม |

**Recommendation:** Form/Template-first; Visual Builder ไม่ใช่ MVP และไม่ควรเริ่มก่อนมี Workflow Runtime/Versioning/Recovery ที่ทดสอบแล้ว

### 43.14 Permission Catalog and Data Access Matrix

Permission เป็น Permission Keys ไม่ผูกกับ Role ชื่อใดชื่อหนึ่งโดยตายตัว; Role เป็นชุด Permission ที่ Product Owner อนุมัติ และทุก Permission ต้อง enforce ที่ Backend/Object Level

**Workflow Permissions**

| Permission Key | ความหมาย | Default Grant Recommendation |
|---|---|---|
| `automation.workflow.view` | ดู Workflow/Version/Config ที่ไม่เป็น Secret | Owner, Tenant Admin; Bot Manager เฉพาะ Scope |
| `automation.workflow.create` | สร้าง Draft | Owner, Tenant Admin; Bot Manager เฉพาะ Scope |
| `automation.workflow.update` | แก้ Draft | Owner, Tenant Admin; Bot Manager เฉพาะ Scope |
| `automation.workflow.delete_draft` | ลบ Draft ที่ยังไม่ Publish | Owner, Tenant Admin ที่ได้รับสิทธิ์ |
| `automation.workflow.validate` | Validate Definition | ผู้แก้ไข Workflow ตาม Scope |
| `automation.workflow.publish` | Publish Version ใหม่ | Owner; Tenant Admin เฉพาะเมื่อ Grant แยก |
| `automation.workflow.pause` | Pause Trigger/Workflow | Owner, Tenant Admin ที่ได้รับสิทธิ์ |
| `automation.workflow.archive` | Archive Workflow | Owner, Tenant Admin ที่ได้รับสิทธิ์ |
| `automation.workflow.execute` | Manual Run | Owner/Admin; Bot Manager เฉพาะ Scope; Agent ไม่ได้โดย Default |
| `automation.trigger.manage` | เพิ่ม/แก้/ปิด Trigger Binding | Owner/Admin; Bot Manager ตาม Scope |

**Execution Permissions**

| Permission Key | ความหมาย | Default Grant Recommendation |
|---|---|---|
| `automation.execution.view` | ดู Run/Step Status และ Sanitized Summary | Owner, Tenant Admin, Scoped Bot Manager; Agent/Viewer ตามนโยบาย |
| `automation.execution.inspect_sensitive` | ดู Raw/Sensitive Input/Output ที่ผ่าน Redaction Policy | Deny by Default; JIT + Purpose + Step-up Auth + Audit |
| `automation.execution.retry` | Retry Operation ที่ Retryable | Owner/Admin; Bot Manager เมื่อ Scope Grant |
| `automation.execution.resume` | Resume จาก Checkpoint | Owner/Admin; Bot Manager เมื่อ Scope Grant |
| `automation.execution.replay` | Replay Event/Run/Step ใหม่ | Owner only หรือ Explicitly Granted; ต้อง Preview Side Effects |
| `automation.execution.cancel` | Cancel Run | Owner/Admin; Bot Manager เมื่อ Scope Grant |
| `automation.approval.view` | ดู Approval ที่เกี่ยวข้อง | Assigned Approver/Owner/Admin ตาม Policy |
| `automation.approval.decide` | Approve/Reject Action | เฉพาะ Actor ที่อยู่ใน Approver Policy; ผู้ร้องขอห้ามอนุมัติตนเองใน High/Critical |

**Integration and Tool Permissions**

| Permission Key | ความหมาย | Default Grant Recommendation |
|---|---|---|
| `integration.connector.view` | ดู Connector Catalog/Scope | Tenant Members ตาม Plan/Feature |
| `integration.connection.view` | ดู Connection Metadata/Health | Owner/Admin; Bot Manager เห็นเฉพาะ Connection ที่ Assign |
| `integration.connection.create` | สร้าง Connection | Owner/Admin |
| `integration.connection.authorize` | เริ่ม OAuth/Grant Scope | Owner/Admin หรือ Authorized Integration Manager |
| `integration.connection.test` | ทดสอบ Connection | Owner/Admin/Scoped Manager; ไม่เปิดเผย Secret |
| `integration.connection.revoke` | Disconnect/Revoke | Owner/Admin |
| `integration.webhook.manage` | จัดการ Inbound/Outbound Webhook | Owner/Admin |
| `integration.delivery.view` | ดู Delivery History | Owner/Admin/Scoped Manager |
| `integration.delivery.redeliver` | ส่ง Webhook ซ้ำ | Owner/Admin; Idempotency/Preview/Rate Guard |
| `ai_tools.catalog.view` | ดู Tools ที่ Platform Allowlist ให้ Tenant | Owner/Admin/Scoped Manager |
| `ai_tools.policy.manage` | เปิด/ปิด Tool หรือปรับ Tenant Policy ภายใน Platform Ceiling | Owner/Admin; ไม่แก้ Platform Risk Baseline |
| `usage.automation.view` | ดู Automation/Integration Usage ของ Tenant | Owner/Admin/Analyst ที่ได้รับสิทธิ์ |

**Platform-only Permissions** เช่น `platform.connector.publish`, `platform.connector.revoke`, `platform.ai_tool.manage`, `platform.automation.template.publish`, `platform.execution.support.inspect` ต้องแยกจาก Tenant Permission และใช้ JIT/Approval/Audit สำหรับ Customer Data Access

**Data Access Matrix**

| Resource | Tenant Owner/Admin | Scoped Bot Manager | Agent/Viewer | Platform Staff |
|---|---|---|---|---|
| Workflow Definition | ตาม Permission | เฉพาะ Scope | Deny/Read-only ตาม Grant | Metadata Only; Support JIT สำหรับเนื้อหา |
| Published Version | Read; Publish ตาม Grant | Read; Publish เฉพาะ Grant | Read-only ถ้ามีสิทธิ์ | Platform Governance |
| Run/Step Metadata | Read/Operate ตาม Permission | Read/Operate เฉพาะ Scope | Sanitized Read-only ตาม Grant | Operational Metadata |
| Raw Step Payload | JIT/Sensitive Inspect | Deny by Default | Deny | JIT + Ticket + Purpose; ไม่เปิด Secret |
| Connection Metadata | Read/Manage | Assigned Connection Status/Scope เท่านั้น | Deny | Connector Health; Customer Content ต้อง JIT |
| OAuth/API Secret | ห้ามอ่าน Plaintext จาก UI | Deny | Deny | ห้าม Support อ่าน Plaintext; Runtime Vault Broker เท่านั้น |
| Approval | Read/Decide ตาม Approver Policy | ตาม Assignment | เฉพาะ Assigned Approver | Platform Review เฉพาะ Critical Policy |
| Usage/Cost | Tenant Aggregate/Details ตาม Permission | Scoped Usage ถ้า Grant | Read-only ถ้า Grant | Platform Aggregate; Tenant Detail ตาม Support Grant |

กฎบังคับ:

1. Tenant Scope ต้อง resolve จาก Authentication + Membership และตรวจ Resource Relationship ทุกครั้ง
2. Permission ที่มี Scope ต้องตรวจ Bot/Workflow/Connection/Team Assignment ไม่ใช่แค่ Tenant Role
3. `execution.inspect_sensitive` เป็นสิทธิ์แยกจาก `execution.view`; การเป็น Owner ไม่ได้หมายความว่าดู Secret ได้
4. Credential Vault ไม่เปิด Decrypt API ให้ Browser/Customer Portal; Backend ใช้ Service Identity/Scoped Secret Handle
5. Platform Support ไม่ได้สิทธิ์ข้าม Tenant โดยปริยาย; ต้องมี Support Access Grant พร้อม Ticket/Purpose/Expiry
6. การ Publish, Replay, Revoke, Approve และ Redeliver ต้องมี Audit Event พร้อม Actor/Reason/Request ID

## 44. WORKFLOW_EXECUTION_ARCHITECTURE

### 44.1 Execution Engine Responsibilities

- รับ Workflow Run ที่ผ่าน Trigger Matching/Entitlement
- โหลด Published Version Snapshot ที่ Pin ไว้
- Validate Execution Context และ Required Connections/Permissions
- คำนวณ Node ที่ Ready ตาม Graph
- Schedule Node เป็น Queue Job ด้วย Execution Envelope
- เรียก Node Handler ผ่าน Registry
- Persist Step State/Input/Output Reference/Checkpoint
- ประเมิน Branch/Next Nodes และจัดการ Wait/Approval
- จัดการ Retry/Resume/Cancel/Timeout
- Finalize Run, Publish Result Event, Write Usage/Audit

### 44.2 Queue Is Not the Workflow State Store

- Queue Message เป็นคำสั่งให้ทำงานและมี Reference ไปยัง Run/Step
- Database/Execution Store เป็น Source of Truth สำหรับ Workflow State
- Worker ต้องโหลด Run/Step ล่าสุดก่อน Execute และ Acquire Lease/Lock
- Job ซ้ำต้องไม่ Execute Side Effect ซ้ำ
- Worker Crash ต้องทำให้ Lease Expire/Recovery ได้
- Worker Restart ห้ามทำให้ Run State หาย

### 44.3 Execution Envelope

Execution Job ควรส่งเฉพาะ Reference/Metadata ไม่ส่ง Secret หรือ Full PII:

```json
{
  "run_id": "uuid",
  "step_run_id": "uuid",
  "tenant_id": "uuid",
  "workflow_version_id": "uuid",
  "node_key": "send_notification",
  "node_version": 1,
  "correlation_id": "uuid",
  "idempotency_key": "stable-key"
}
```

Worker ต้องตรวจ Tenant/Workflow Version/Step State/Lease/Permission/Entitlement ตาม Execution Policy ก่อนทำงาน

### 44.4 Input/Output and Checkpoint Storage

- เก็บ Payload แบบ Minimized; Sensitive Fields ใช้ Encryption/Tokenization/Reference
- Output ของ Node เก็บเป็น Typed Result ตาม Schema
- Snapshot ที่ใช้ Debug ต้อง Redact Secrets, Access Tokens, Personal Data ที่ไม่จำเป็น
- Large Payload/Object เก็บ Private Storage พร้อม TTL และ Authorization
- Checkpoint ต้อง Atomic กับ Step State Transition
- ห้ามใช้ Model-generated Free-form Text เป็น Trusted Execution Context

### 44.5 Scheduling and Run Recovery

Recovery Worker/Scheduler ตรวจหา:

- `QUEUED` เกิน SLA
- `RUNNING` ที่ Lease หมดอายุ
- `RETRY_WAIT` ถึงเวลา
- `WAITING_DELAY` ถึงเวลา
- `WAITING_APPROVAL` ใกล้/เกิน Expiry
- Run ที่เกิน Max Duration
- Orphan Step/Outbox/Delivery ที่ไม่มี Progress

ทุก Recovery Action ต้อง Idempotent และมี Metrics/Audit

### 44.6 Run History and Operator Experience

Execution Center แสดง:

- Workflow Name + Published Version
- Run ID, Trigger, Started/Finished/Duration, Status
- Step Timeline, Branch Taken, Attempts, Sanitized Error
- Input/Output Summary ตาม Permission
- External Connector/Request Reference โดย Mask Secret
- Retryability และเหตุผลที่ Retry ไม่ได้
- Side Effects ที่ทำสำเร็จแล้ว
- Usage/Estimated Cost/Provider Cost เท่าที่มีข้อมูล
- Correlation/Trace ID สำหรับ Support

การแสดง Execution Detail ต้องผ่าน Permission แยกจาก `execution.view`; การดู PII/Raw Payload ต้องใช้ `execution.inspect_sensitive` แบบ JIT และ Audit

### 44.7 Operator Actions

| Action | Semantics | Guard |
|---|---|---|
| Retry | Retry Step/Run ตาม Retry Policy | Retryable, Idempotency, Permission |
| Resume | Continue จาก Durable Checkpoint | Waiting/Recoverable State + Revalidate Policy |
| Replay | สร้าง Run ใหม่จาก Source Event/Selected Step | Preview Side Effects + New Replay Authorization |
| Cancel | หยุด Node ที่ยังไม่เริ่ม; Mark Running Node ตาม Cancellation Contract | Permission + State Guard |
| Approve/Reject | ตัดสินใจ Pending Approval | Assigned Approver + Expiry + Reason |

### 44.8 Workflow Execution Acceptance Criteria

- Duplicate Trigger ไม่สร้าง Run ซ้ำ
- Duplicate Queue Job ไม่ทำ Side Effect ซ้ำ
- Worker Crash/Restart Recover ได้
- Published Workflow Version ไม่เปลี่ยนหลัง Run เริ่ม
- Retry/Resume/Replay มี Semantics และ Audit ต่างกัน
- Delay/Approval ไม่ครอง Worker
- Tenant Quota/Concurrency/Rate Limit บังคับจริงใน Backend
- Run/Step Error ไม่มี Secret/PII Leakage

## 45. INTEGRATION_ARCHITECTURE

### 45.1 Objectives and Scope

Integration Platform เป็นชั้นเชื่อมระบบภายนอกด้วย Contract เดียวกัน โดยเน้น Interoperability มากกว่าจำนวน Connector

ลำดับพัฒนาเสนอ:

1. Outbound Webhook
2. Inbound Webhook Endpoint
3. Generic HTTP/REST Connector แบบ Allowlisted และ Guarded
4. OAuth 2.0 Connections สำหรับ Provider ที่มี Demand
5. Native Connectors แบบ Selective เช่น Google Workspace/CRM/E-commerce ตามข้อมูลลูกค้า
6. Make Custom App/Partner API เมื่อ API Contract ของเรา Stable

### 45.2 Connector Contract

Connector แต่ละตัวต้องมี Manifest ที่กำหนด:

- `connector_id`, `name`, `version`, `publisher`, `status`
- Authentication Type: OAuth2/API Key/No Auth/Signed Webhook ตาม Use Case
- Required Scopes/Permissions และ Data Classification
- Supported Triggers/Actions/Resources
- Input/Output JSON Schema ต่อ Action
- Timeout/Rate Limit/Retry/Idempotency Semantics
- Pagination/Batching/Async Polling Capability
- Error Mapping และ Retryable Error Classification
- Token Refresh/Revocation/Health Check
- Data Retention/Logging/PII Redaction Policy
- Version Compatibility/Deprecation Policy

Connector Manifest เป็น Platform-owned Configuration; Tenant ปรับได้เฉพาะค่าที่ Allowlist และ Schema อนุญาต

### 45.3 Connector Runtime Boundaries

- Connector Adapter ทำงานใน Integration Module/Worker Pool ที่มี Egress Policy
- ห้าม Connector รับ Raw Secret จาก Workflow Node; รับ Credential Handle/Connection ID แล้ว Vault Broker จัดการ
- ห้ามส่ง Secret ไปยัง AI Model/Prompt/Customer-visible Error
- การ Execute Action ต้องรับ Tenant/Actor/Connection/Action Scope จาก Trusted Server Context
- Connector ต้องมี Timeout, Response Size Limit, Rate Limit, Circuit Breaker และ Retry Policy
- Webhook Delivery ต้องบันทึก Attempt/Response Class/Next Retry/Signature Metadata
- Inbound Webhook ต้องตรวจ Signature/Shared Secret/Timestamp/Replay Window/Rate Limit

### 45.4 OAuth Connection Lifecycle

`CREATED → AUTHORIZATION_PENDING → CONNECTED → TOKEN_EXPIRING → REAUTH_REQUIRED / REVOKED / ERROR`

ข้อกำหนด:

1. ใช้ Authorization Code Flow + PKCE เมื่อ Provider/Client Type รองรับ
2. ตรวจ OAuth `state`, Redirect URI แบบ Exact Match, CSRF และ Callback Binding กับ Tenant/User Session
3. เก็บ Access/Refresh Token ใน Vault/Envelope Encryption; Database เก็บ Reference/Expiry/Scope
4. Token Refresh ต้องมี Lock/Single-flight ป้องกัน Concurrent Refresh
5. เปลี่ยน Scope ต้องขอ Consent ใหม่ตาม Provider Requirement
6. Disconnect ต้อง Revoke Token ถ้า Provider รองรับ และทำ Secret Cleanup/Status Update
7. แสดง Connected Account/Scopes/Last Health/Expiry ไม่แสดง Token
8. Support Access/Token Rotation ต้อง Audit

### 45.5 Generic HTTP Connector and SSRF Defense

Generic HTTP Connector มีประโยชน์สูงแต่เสี่ยงสูง ต้องมี Egress Proxy/Policy ไม่ใช้ HTTP Client แบบเปิดปลายทางอิสระ

**Default Deny** สำหรับ:

- Loopback, Private, Link-local, Multicast, Reserved, IPv6 Local/Link-local
- Cloud Metadata Endpoints
- Internal Service Names, Docker Hostnames, RFC1918/ULA ranges
- Non-HTTP(S) Schemes, Unapproved Ports, Redirects ไป Destination ที่ไม่อนุญาต

ทุก Request ต้อง:

1. Parse URL อย่างเข้มงวดและ Normalize Host
2. Resolve DNS และตรวจทุก A/AAAA Record; ป้องกัน DNS Rebinding โดย Re-resolve/Pin Destination ตาม Policy
3. ตรวจปลายทางก่อน Connect และหลัง Redirect ทุก Hop
4. Block Redirect Cross-origin โดย Default; ต้อง Re-validate หากอนุญาต
5. จำกัด Port, Method, Header, Body Size, Response Size, Timeout และ Redirect Count
6. Strip Hop-by-hop/unsafe headers และไม่ forward Internal Authorization Header
7. ใช้ Egress Proxy/Network Firewall เป็น Defense-in-Depth
8. Log Destination Host/Policy Decision โดยไม่เก็บ Sensitive Query/Authorization Header

Allowlist สำหรับปลายทางเฉพาะ Tenant อาจมีใน Enterprise ระยะหลัง แต่ต้อง Verify Ownership/Domain และยังใช้ IP/Network Guard

### 45.6 Webhook Delivery Architecture

Outbound Webhook:

- ลงทะเบียน Endpoint/Secret/Events ที่ Subscribe ผ่าน UI/API
- ลงนาม Payload ด้วย HMAC พร้อม Timestamp/Delivery ID
- มี Delivery ID คงที่ต่อ Event; Retry Attempt ใช้ ID เดิม
- ใช้ Exponential Backoff/Jitter, Max Attempts, Dead Letter และ Manual Redelivery
- รองรับ Secret Rotation/Multiple Active Secrets ช่วงเปลี่ยนผ่าน
- แสดง Delivery History, Status Code, Latency และ Redacted Error
- Consumer ต้อง Deduplicate ด้วย Delivery ID

Inbound Webhook:

- Endpoint มี Random Public ID ไม่ใช่ Sequential ID
- จำกัด Event Types/Schema/Rate/Body Size
- Validate Signature/Timestamp/Replay Window
- Resolve Tenant จาก Endpoint Registration ฝั่ง Server ไม่เชื่อ `tenant_id` ใน Body
- Normalize เป็น Canonical Event แล้วค่อยส่งเข้า Event Registry

### 45.7 Native Connector Strategy

อย่าสร้าง Native Connector ตามจำนวนที่เห็นใน Marketplace ของคู่แข่ง ให้ใช้เกณฑ์:

- ลูกค้าหลายรายร้องขอ Use Case เดียวกัน
- มี API Stability/Rate Limit/Commercial Terms ที่รับได้
- มี Security/Data Processing Review
- ต้นทุนดูแล Connector ต่ำกว่าคุณค่าทางธุรกิจ
- มี Contract Tests/Sandbox/Monitoring/Owner

ให้เริ่มจาก Generic Webhook/HTTP เป็น Bridge แต่ Native Connector ที่สำคัญต้องมี typed Action/Schema/UX ที่ดีกว่า Generic HTTP

### 45.8 Make.com Compatibility Strategy

**Strategy: Integrate first, compete selectively.**

- เปิด Public REST API/Webhook Contract ที่ Stable ก่อน
- ให้ Outbound Webhook ส่ง Event ของเราไป Make ได้
- ให้ Make หรือระบบ Automation อื่นเรียก Public API ของเราได้ด้วย Scoped API Credential
- พิจารณา Make Custom App หลัง API Rate Limit, Versioning, OAuth/Token Lifecycle, Docs และ Support Process พร้อม
- พิจารณา MCP Server/Client Adapter เป็น Optional Integration ไม่ใช้ MCP แทน Authorization/Tool Policy
- ห้ามพึ่ง Make เป็น Critical Runtime Dependency; Platform ต้องทำ Core Chatbot/CRM/AI ได้แม้ Make ไม่พร้อม

## 46. AI_TOOL_GOVERNANCE

### 46.1 Core Rule

AI/LLM ไม่ใช่ Trust Boundary และไม่ใช่ Authorization Engine

Model อาจเสนอ Tool Call แต่ Server ต้องตรวจและตัดสินใจใหม่ทุกครั้ง การมี Tool ใน Prompt ไม่ได้หมายความว่า Model หรือ User มีสิทธิ์ใช้ Tool นั้น

### 46.2 Tool Registry Contract

Tool Definition ต้องมี:

- `tool_name`, `tool_version`, `description`
- `input_schema`, `output_schema` (JSON Schema ที่จำกัด)
- `required_permissions`, `tenant_scope`, `resource_scope`
- `risk_level`: `low`, `medium`, `high`, `critical`
- `approval_policy`: none/owner/assigned_role/platform_review ตาม Risk
- `timeout_ms`, `rate_limit`, `max_payload_size`
- `idempotency_policy`, `side_effect_class`, `compensation_strategy`
- `data_classification`, `pii_fields`, `secret_access_policy`
- `implementation_ref` ที่ Platform Deploy/Review เท่านั้น
- `enabled`, `version`, `deprecation_at`

ห้ามให้ Tenant สร้าง Executable Tool Code ใน MVP; Tenant เลือกเฉพาะ Tool/Connector ที่ Platform Allowlist และปรับ Parameter ที่ Schema อนุญาต

### 46.3 Risk Tier and Approval Matrix

| Risk | ตัวอย่าง | Execution Policy |
|---|---|---|
| Low | Search Knowledge, Read Allowed Contact Fields | Execute เมื่อ Permission/Schema/Scope ผ่าน |
| Medium | Create Lead, Add Note, Create Appointment Request | ตรวจ Tenant/Resource/Consent/Idempotency; อาจใช้ Confirmation ตาม Tenant Policy |
| High | Send External Message, Change Booking, Update Customer Record ที่สำคัญ | Require Explicit User/Staff Confirmation หรือ Assigned Approver |
| Critical | Payment/Refund, Delete/Export Sensitive Data, Change Credentials, Privilege Changes | Deny by default; ต้อง Human Approval/Strong Auth/Platform Policy; บาง Action อาจไม่เปิดให้ AI เรียกเลย |

Risk Level เป็น Minimum Policy; Tenant/Plan อาจเข้มขึ้นแต่ห้ามลดต่ำกว่าระดับ Platform

### 46.4 Invocation Pipeline

```mermaid
flowchart TD
  A[Model proposes Tool Call] --> B[Resolve Tool Registry Version]
  B --> C[Validate JSON Schema]
  C --> D[Resolve Tenant / Actor / Resource]
  D --> E[Re-authorize Permission + Entitlement]
  E --> F[Classify Risk + Check Consent]
  F --> G{Approval Required?}
  G -->|Yes| H[Persist Pending Approval]
  H --> I[Authorized Human Decision]
  G -->|No| J[Apply Rate / Idempotency / Budget]
  I --> J
  J --> K[Execute via Tool Gateway]
  K --> L[Validate Output + Side Effect Result]
  L --> M[Audit + Usage + Event]
```

### 46.5 Tool Execution Rules

1. Server derives Tenant/Actor/Resource from authenticated Context; never trust Model arguments for these fields
2. Strictly validate JSON Schema, field bounds, enum, length, nesting and payload size
3. Reject unknown fields or use explicit allowlist mapping; do not mass-assign model output
4. Re-check Permission, Subscription Entitlement, Resource State, Consent and Rate Limit immediately before execute
5. Apply Idempotency and External Idempotency where available
6. Require confirmation/approval for irreversible or externally visible actions according to Risk Matrix
7. Return Minimal Typed Result; never return Secret, internal DB fields or cross-tenant data
8. Store Tool Invocation/Audit/Cost/Approval References; redact raw sensitive input/output
9. Limit Tool Call Count/Depth/Duration/Token Budget per Conversation/Run
10. Treat Connector/API Response as untrusted input for later Model calls
11. Tool Errors must be Classified; no blind retry for non-idempotent side effects
12. AI cannot approve its own pending action or modify its Tool Permission

### 46.6 Safe Initial Tool Catalogue

| Tool | Phase | Scope |
|---|---|---|
| `knowledge.search` | Core AI capability | Search published Knowledge within Bot/Tenant |
| `conversation.request_handover` | Core AI capability | Request human handover; Conversation module validates state |
| `lead.propose` | Later | AI proposes Lead payload; server validates/creates per policy |
| `appointment.check_availability` | Later | Read availability; no booking side effect |
| `appointment.create_request` | Later | Create request pending confirmation/approval |
| `notification.send` | Later | Send approved template/message under rate/consent policy |
| `automation.start_approved_workflow` | Later | Start only a Published Workflow explicitly allowlisted for this Bot/Intent; no arbitrary workflow selection |
| `integration.http_request` | Later/Restricted | Only via allowlisted Connector/Egress Gateway; no arbitrary URL by default |

## 47. AUTOMATION_USAGE_ARCHITECTURE

### 47.1 Separate Meters

ห้ามรวมทุกงานเป็น AI Reply เพราะต้นทุนและประโยชน์คนละประเภท

| Meter | Measure | Customer Billing Candidate | Internal Cost |
|---|---|---|---|
| AI Reply | Successfully delivered AI answer | Yes; existing §5.4 | LLM/Embedding/Rerank/LINE |
| Workflow Run | Run started/completed ตามนิยามที่อนุมัติ | Maybe | Queue/DB/Compute |
| Automation Operation | Successful billable Node Action | Candidate | Compute/Connector |
| External API Call | Request/Operation to Provider | Candidate or included quota | Provider/API fee + Egress |
| AI Tool Invocation | Tool Execute; split read/write/risk | Candidate or included | LLM orchestration + API/compute |
| Storage/Transfer | Bytes, retention, export | Candidate | Object Storage/Network |
| Concurrency | Peak active Runs/Steps | Entitlement/limit | Worker Capacity |

Meter Definition ต้องระบุ Event, Unit, Billable Condition, Dedup Scope, Retry Treatment, Refund/Credit Rule, Cost Source และ Effective Date

### 47.2 Recommended Metering Semantics

**Proposed default for design (not approved pricing):**

- Trigger ที่ถูก Reject/Deduplicate/Filter แล้วไม่เกิด Run ไม่ควรคิด Customer Billable Operation; เก็บ Internal Metric ได้
- Run ที่สร้างแต่ถูกยกเลิกก่อน Execute Node ให้บันทึก Run Event แต่ไม่คิด Operation เว้นแต่ Plan กำหนด Run Fee อย่างชัดเจน
- Billable Operation ให้คิดจาก Node ที่ Execute และผ่าน Success Contract เท่านั้น; Failed Attempt/Retry บันทึก Internal Cost แต่ไม่หัก Customer Operation ซ้ำโดย Default
- External Provider ที่คิดเงินจริงทุก API Attempt ต้องลง Actual Cost แม้ Request ล้มเหลวหลังส่งออกไปแล้ว
- AI Token/Tool Call คิดตาม Provider Actual Cost แยกจาก Customer Billable Unit
- Replay เป็น Run ใหม่และอาจคิด Billable Unit ใหม่เมื่อได้รับอนุมัติ; ต้องแสดงก่อน Execute
- Refund/Credit เป็น Ledger Adjustment แบบ Append-only ห้ามแก้ Ledger เก่า

### 47.3 Ledger Event Types

เพิ่ม Event Types ใน `usage_ledger` โดยแยก Unit/Cost/Customer Billable:

- `automation_run_started`
- `automation_run_succeeded`
- `automation_run_failed`
- `automation_operation_succeeded`
- `automation_operation_failed` (Internal Cost/Metric; Billable ตาม Policy)
- `integration_api_call`
- `integration_webhook_delivery`
- `ai_tool_invocation`
- `ai_tool_provider_cost`
- `automation_concurrency_peak`
- `automation_credit_adjustment`

ทุก Event มี `tenant_id`, `usage_period_id`, `workflow_id`, `workflow_version_id`, `run_id`, `step_run_id` ตามเกี่ยวข้อง, `event_type`, `quantity`, `unit`, `provider_cost_minor`, `customer_billable_units`, `currency`, `idempotency_key`, `source`, `occurred_at` และ Cost/Price Version Reference

### 47.4 Reservation and Commit

1. ตรวจ Entitlement และ Reserve Budget/Operation ตาม Policy ใน Transaction
2. Create Run/Step พร้อม Idempotency Key
3. ก่อน External Side Effect ตรวจ Budget/Rate/Permission อีกครั้ง
4. เมื่อ Node สำเร็จ Commit Customer Billable Unit ตามนิยาม; บันทึก Actual Provider/API Cost แยกต่างหาก
5. เมื่อ Failure Release Reservation ตาม Policy แต่ Actual Cost ที่เกิดขึ้นจริงต้องอยู่ใน Cost Ledger
6. Retry ใช้ Logical Operation Key เดิม; ห้าม Commit Customer Unit ซ้ำสำหรับ Operation เดิมโดยไม่ตั้งใจ
7. มี Reconciliation ระหว่าง Usage Ledger, Run/Step, Provider Invoice/Usage และ Customer Invoice

### 47.5 Plan Entitlements for Automation

Entitlement Key ที่ควรเตรียม:

- `automation.enabled`
- `automation.max_active_workflows`
- `automation.max_runs_per_period`
- `automation.max_operations_per_period`
- `automation.max_concurrent_runs`
- `automation.max_steps_per_run`
- `automation.max_run_duration_seconds`
- `automation.max_retry_attempts`
- `automation.max_external_calls_per_run`
- `integration.max_connections`
- `integration.allowed_connector_ids`
- `integration.oauth_enabled`
- `ai_tools.allowed_tool_ids`
- `ai_tools.max_invocations_per_period`
- `automation.execution_history_retention_days`

ค่าและ Plan Mapping เป็น Decision ภายหลัง ห้ามเติมตัวเลขเองใน MVP

### 47.6 Cost and Margin

ต้นทุน Automation ประกอบด้วย:

- Worker Compute/Queue/DB Storage/Execution History
- External API/Connector Provider Charges
- AI Token/Embedding/Rerank/Tool Calls
- Webhook Delivery/Notification/Network Egress
- Support/Operational Cost ที่อาจต้องจัดสรรภายหลัง

Dashboard ต้องแยก:

1. Customer Billable Usage
2. Estimated Internal Cost
3. Actual Provider/Connector Cost
4. Credits/Refund/Adjustment
5. Gross Contribution/Margin ตาม Allocation Policy

ห้ามถือว่า `automation_operation_succeeded` เท่ากับกำไรหรือเป็นต้นทุนคงที่; ต้องใช้ Provider Billing/Worker Metrics จริงประกอบ

## 48. Integration UX, Templates and Customer Experience

### 48.1 Connection Center

แสดง Connector Catalog ที่ Plan อนุญาต, Account/Workspace ที่เชื่อมต่อ, Scopes, Connected By, Connected At, Expiry, Last Successful Call, Health Status, Reauthorization และ Disconnect/Revoke

### 48.2 Template Governance

Template เป็น Versioned Artifact ที่มี:

- Name/Industry/Description/Prerequisites
- Required Connectors/Permissions/Plan Entitlements
- Workflow Definition Version/Schema Compatibility
- Default Data Mapping/Timezone/Language
- Security Classification/Approval Requirement
- Template Owner/Reviewer/Published Version/Deprecation
- Test Fixture/Expected Outcome/Failure Handling

ผู้ใช้ต้อง Preview ว่า Template จะอ่าน/เขียนข้อมูลอะไรและส่งข้อความ/ข้อมูลออกที่ไหนก่อน Instantiate

### 48.3 Industry Template Candidates

| Industry | Template | Guardrail |
|---|---|---|
| Health/Beauty | Lead Qualification, Appointment Request, Reminder | ไม่ให้ AI วินิจฉัย/ยืนยันผลการรักษา; ข้อมูลสุขภาพต้องจำกัดสิทธิ์ |
| Real Estate | Lead Capture, Budget/Location Qualification, Site Visit Request | ราคา/Availability ต้องมาจาก Source จริงและมี Timestamp |
| Retail/E-commerce | Product FAQ, Order Status Lookup, Delivery Notification | Order Lookup ต้องยืนยันผู้ใช้/Order Ownership |
| Professional Services | Inquiry Intake, Consultation Request, Document Checklist | ห้ามให้ AI ยืนยันผลทางกฎหมาย/ภาษีแทนผู้เชี่ยวชาญ |

Template เหล่านี้เป็น Candidate; ให้ Pilot/Customer Research ยืนยันก่อนจัดเป็น Built-in Product Feature

## 49. Automation and Integration Security Architecture

### 49.1 Threat Boundaries

Threat Model เพิ่มเติม:

- Workflow Definition Injection/Graph Abuse
- Event Replay/Poisoned Event/Schema Confusion
- Infinite Loop/Recursive Workflow/Runaway Fan-out
- Connector SSRF/DNS Rebinding/Redirect Abuse
- OAuth CSRF/Code Interception/Refresh Token Race
- Secret Exfiltration Through Prompt/Logs/Step Outputs
- Unauthorized Tool Invocation/Privilege Escalation
- Duplicate External Side Effect During Retry/Replay
- Tenant Resource Exhaustion/Noisy Neighbor
- Malicious Connector Version/Supply-chain Compromise

### 49.2 Required Controls

- Tenant Context + RLS/Policy ทุก Workflow/Run/Connection/Tool
- Event Schema Validation + Signature/Authentication + Replay Protection
- Workflow Static Validation + Version Pinning + Graph Limits
- Safe Expression DSL; No `eval`/Shell/Raw SQL/Arbitrary Code
- Queue/Run/Step/Concurrency/Duration/Cost Limits per Tenant
- Vault/KMS + Secret Reference + Just-in-time Decrypt + Rotation
- Outbound Egress Proxy/Allow-Deny Policy + DNS/IP/Redirect Controls
- Connector/Tool Allowlist + Reviewed Version + Contract Tests
- Runtime Permission/Entitlement Re-check Before Each Side Effect
- Approval/Strong Auth for High/Critical Actions
- Step Payload Redaction/Encryption/Retention/Access Logging
- Idempotency/External Idempotency/Reconciliation/Compensation
- Audit of Create/Edit/Validate/Publish/Pause/Run/Retry/Resume/Replay/Approve/Disconnect

### 49.3 Support and Debug Access

Platform Support ไม่ได้รับสิทธิ์ดู Raw Workflow Payload/Customer Connection Secret โดยอัตโนมัติ ต้องใช้ Support Access Grant ที่มี Purpose/Ticket/Resource Scope/Expiry/Approval และ Audit; Secret Decrypt ไม่ควรเปิดให้ Support ดูเป็น Plaintext แม้มี Grant

## 50. Automation and Integration Test Strategy

### 50.1 Domain/Unit Tests

- Workflow Definition Validation/Node Schema/Branch/Graph Cycle
- Event Contract Version Compatibility
- Trigger Matching/Filter/Fallback
- State Machine/Retry Classification/Checkpoint/Wait/Approval
- Idempotency Key Generation/Scope
- Tool Risk/Permission/Approval Policy
- Entitlement/Quota Reservation/Commit/Release
- Connector OAuth State/Token Refresh/Revocation
- URL/DNS/IP/Redirect/Port Egress Rules

### 50.2 Integration Tests

- Outbox Commit/Dispatch/Retry/Dead Letter
- Duplicate Event/Queue Job/External Webhook Delivery
- Worker Crash/Lease Expiry/Restart/Recovery
- Published Workflow Version Pinning
- Side Effect Retry with/without External Idempotency
- Approval Expiry/Reject/Approve/Concurrent Decision
- OAuth Callback CSRF/PKCE/State/Redirect Validation
- Secret Vault Read/Rotation/Failure Behavior
- Connector Timeout/Rate Limit/5xx/Pagination/Response Size
- Tenant Cross-Access on Workflow/Run/Connection/Tool
- Permission Matrix: Publish vs Update, Retry vs Replay, Connection Revoke, Sensitive Inspect, Approval Separation-of-Duties
- Platform Support JIT Grant Expiry/Scope/Revocation and Audit

### 50.3 Security/Abuse Tests

- Infinite Cycle/Recursive Trigger/Event Storm
- Payload Bomb/Deep JSON/Excessive Collection/Long Duration
- SSRF to Loopback/Private/Link-local/Metadata/IPv6/DNS Rebind
- Redirect to Disallowed Host/IP
- Prompt Injection Asking for Secret/Unauthorized Tool
- Model Injected `tenant_id`/`actor_id`/`resource_id` Overrides
- Replay of Sensitive Action/Repeated Approval Submission
- Connector Error Contains Secret/PII
- Noisy Tenant Exhausts Queue/Worker/DB

### 50.4 Load/Cost Tests

- Bursty Trigger Ingress and Outbox Backlog
- Tenant Fairness/Weighted Queue/Concurrency Cap
- Workflow Fan-out/Branch Volume/Long Delay Scheduling
- High-volume Step History/Retention/Archive
- Per-Tenant Operation Budget and Hard Stop
- Worker Scaling and Database Connection Pool Limits

### 50.5 Release Gates

เปิด Automation ให้ Tenant ใช้ได้เมื่อ:

- Core Tenant/Permission/Security Release Gates ผ่าน
- Published Version Immutable และ Run State Durable
- Idempotency/Retry/Recovery/Cancel มี Regression Tests
- Egress/SSRF/Credential Security Tests ผ่าน
- Usage Ledger/Reconciliation ผ่าน
- Execution History Redact/Retention/Audit ผ่าน
- Support Runbook/Customer Error Documentation พร้อม

## 51. Product Roadmap and Rollout Gates for v1.1 Expansion

| Stage | Target | Include | Explicitly Exclude | Exit Gate |
|---|---|---|---|---|
| Core MVP | AI LINE OA SaaS | Existing §§1–41 MVP Cut Line | Customer Workflow Engine/Visual Builder | Original MVP gates |
| Expansion A | Event Foundation | Versioned Domain Events/Outbox/Dispatch Coverage | Customer-editable Workflow | Durable Event Tests |
| Expansion B | Basic Automation | Trigger/Condition/Action, Versioning, Run/Step Center, Recovery | Arbitrary Code/Complex Canvas | Workflow Execution Acceptance |
| Expansion C | Integration Platform | Webhook/Generic HTTP/OAuth/Vault/Egress | Huge Native Connector Marketplace | Integration Security Gates |
| Expansion D | Templates/Visual UX | Industry Templates, Form Builder, then Canvas | Unlimited Runtime/Unbounded Loops | Template + Graph Governance |
| Expansion E | AI Agents/Ecosystem | Tool Gateway/MCP/Make Custom App/Partner API | Autonomous Critical Actions | AI Governance + Partner Gates |

Gate แต่ละ Expansion ต้องมี Product Evidence/Customer Demand, Cost Estimate, Security Review, Operational Owner, Rollback Plan และ Decision Approval แยกต่างหาก

## 52. Proposed v1.1 Decisions — Approval Required

| ID | Proposed Decision | Recommended Default | Approval Status |
|---|---|---|---|
| D-16 | Automation Scope | After Core Paid Stability; do not expand MVP | Proposed |
| D-17 | Event Contract | Versioned Envelope + Transactional Outbox + At-least-once Delivery + Idempotent Consumers | Proposed |
| D-18 | Workflow Runtime | Durable Run/Step State in DB; Queue as Worker Transport | Proposed |
| D-19 | Workflow Definition | Typed Node/Edge Graph + Versioned JSON Schema | Proposed |
| D-20 | Recovery Semantics | Retry/Resume/Replay distinct; Side Effect Idempotency/Compensation | Proposed |
| D-21 | Integration Sequence | Webhook + Generic HTTP + OAuth before Native Connector breadth | Proposed |
| D-22 | Credential Security | Vault/KMS or Envelope Encryption + Secret References | Proposed |
| D-23 | AI Tool Governance | Allowlist + Schema + Runtime Authorization + Risk Approval + Audit | Proposed |
| D-24 | Automation Metering | Separate Run/Operation/API/AI Tool/Actual Provider Cost | Proposed |
| D-25 | Pricing | No fixed Automation pricing until Cost/Usage data and Customer Research | Open |
| D-26 | Workflow UX | Simple Form/Template-first; Visual Builder after Runtime maturity | Proposed |
| D-27 | External Ecosystem | REST/Webhook first; Make Custom App/MCP later | Proposed |
| D-28 | Runtime Security Limits | Strict Tenant/Run/Step/Depth/Time/Concurrency/Egress budgets | Proposed |

ข้อกำหนด: D-16 ถึง D-28 ยังไม่ใช่ Approved Baseline; Agent ห้ามเปลี่ยนสถานะเป็น Approved หรือกำหนดตัวเลข Plan/Pricing เอง

## 53. v1.1 Definition of Done — Expansion Readiness

- [ ] Event Envelope/Schema Registry/Version Policy มีเอกสารและ Contract Tests
- [ ] Outbox/Dispatcher/Consumer Idempotency ผ่าน Failure Injection
- [ ] Workflow Graph/Node Schema/Versioning/Publish Validation ผ่าน
- [ ] Run/Step State Machine และ Durable Checkpoint ผ่าน Worker Crash Tests
- [ ] Retry/Resume/Replay/Cancel/Compensation Semantics มีเอกสารและ Tests
- [ ] Tenant/Concurrency/Duration/Step/Cost Limits มี Enforcement
- [ ] Connector Vault/OAuth/Egress/SSRF Controls ผ่าน Red-team Tests
- [ ] AI Tool Registry/Runtime Authorization/Approval/Audit ผ่าน
- [ ] Automation Metering/Provider Cost/Reconciliation ผ่าน
- [ ] Execution UI Redaction/Retention/Support JIT Access ผ่าน
- [ ] Operational Runbooks/Alerts/Incident Owner พร้อม
- [ ] Product Owner อนุมัติ Expansion Scope/Plan Entitlements/Pricing ก่อนเปิดใช้งานจริง

---

# APPENDIX A — Definition of Done Checklist

## A1. Product/UX

- [ ] ผู้ใช้เข้าใจ Workspace และ Owner
- [ ] เชื่อม LINE OA ผ่าน Wizard พร้อม Recovery
- [ ] เห็น Bot/Channel Status
- [ ] เห็น Knowledge Status/Failure Reason
- [ ] Sandbox แสดง Citation
- [ ] เห็นสถานะ AI/Human Handover
- [ ] Usage/Quota มีหน่วยชัดเจน
- [ ] Upgrade/Downgrade แสดงผลก่อนยืนยัน

## A2. Security/Data

- [ ] Tenant Isolation Tests ผ่านทุก Module
- [ ] Secret เข้ารหัสและไม่ปรากฏใน Logs
- [ ] Webhook Signature ผ่าน
- [ ] SSRF Test Suite ผ่าน
- [ ] Upload/Parser Limits ผ่าน
- [ ] RAG กรอง Tenant/Bot ถูกต้อง
- [ ] KYC/Chat/Knowledge มี Retention Policy
- [ ] Support Access มี Approval/Expiry/Audit

## A3. Reliability

- [ ] Webhook Event Durable
- [ ] Event/Payment/Outbound Idempotency ทำงาน
- [ ] Queue Retry/DLQ/Replay Runbook พร้อม
- [ ] Conversation Lock ผ่าน Load Test
- [ ] Provider Fallback/Circuit Breaker ผ่าน
- [ ] Backup Restore ผ่าน

## A4. AI Quality/Cost

- [ ] Thai Evaluation Dataset ผ่านเกณฑ์
- [ ] No-answer/Handover ทำงาน
- [ ] Citation Traceable ถึง Source Version
- [ ] Prompt Injection Test ผ่าน
- [ ] Usage Ledger เก็บ Provider Cost ได้ตามข้อมูล Provider
- [ ] Quota Reservation ป้องกัน Concurrent Overrun
- [ ] Dashboard ระบุ Estimated/Actual Cost ถูกต้อง

## A5. Automation/Integration Expansion (ใช้เมื่อเปิด Stage 6+)

- [ ] Event Contract/Outbox/Idempotent Consumer ผ่าน
- [ ] Workflow Version/Run/Step/Checkpoint Durable
- [ ] Retry/Resume/Replay/Cancel Semantics ชัดเจน
- [ ] Connector OAuth/Vault/Egress/SSRF Controls ผ่าน
- [ ] AI Tool Governance/Approval/Runtime Permission ผ่าน
- [ ] Automation Usage/Provider Cost/Reconciliation ผ่าน
- [ ] Run History Redaction/Retention/Access Audit ผ่าน
- [ ] Expansion Decision/Plan Entitlement ได้รับอนุมัติ

---

# APPENDIX B — Glossary

| Term | ความหมาย |
|---|---|
| Tenant | Workspace/ธุรกิจที่เป็นขอบเขตข้อมูล |
| Tenant Isolation | การแยกข้อมูลและสิทธิ์ระหว่าง Tenant |
| LINE OA | LINE Official Account ของธุรกิจ |
| Messaging API Channel | Channel ที่เชื่อม LINE OA กับ Messaging API |
| Channel ID | Identifier ของ Messaging API Channel |
| Channel Secret | Secret สำหรับตรวจ Webhook Signature |
| Channel Access Token | Token สำหรับเรียก LINE Messaging API |
| Stateless Token | Token ที่ออกด้วย Client Credentials และมีอายุสั้นตาม LINE Docs |
| Webhook | HTTP Event จาก LINE |
| Webhook Event ID | Identifier สำหรับ Deduplicate Event |
| Reply Token | Token สำหรับตอบ Event ผ่าน Reply API |
| Push Message | ข้อความผ่าน Push API ตามสิทธิ์/เงื่อนไข LINE |
| Bot | AI Assistant ที่ Tenant กำหนด Persona/Knowledge/Policy |
| Persona | บุคลิก น้ำเสียง และแนวทางสื่อสาร |
| RAG | Retrieval-Augmented Generation |
| Chunk | หน่วยข้อความย่อยเพื่อค้นคืน |
| Embedding | Vector Representation ของข้อความ |
| Embedding Profile | Model/Version/Dimension/Metric ที่กำหนด Vector Space |
| Hybrid Search | Vector Search + Lexical/Full-text Search |
| Citation | ข้อมูลอ้างอิงกลับ Source/Document/Chunk |
| Handover | ส่งบทสนทนาจาก AI ให้เจ้าหน้าที่ |
| CRM-lite | Contact/Lead/Follow-up ขั้นพื้นฐาน |
| Entitlement | สิทธิ์ตาม Plan |
| Quota | ปริมาณใช้งานที่กำหนดเพดาน |
| Usage Ledger | บันทึกการใช้งานแบบ Append-only |
| Proration | คำนวณค่าบริการตามเวลาที่เหลือในรอบ |
| KYC | การตรวจสอบตัวตน/ธุรกิจตามความจำเป็นและความเสี่ยง |
| RLS | PostgreSQL Row-Level Security |
| Outbox Pattern | บันทึก Event/งานส่งต่ออย่างทนทาน |
| Idempotency | การส่งซ้ำแล้วไม่เกิดผลข้างเคียงซ้ำ |
| DLQ | Dead Letter Queue |
| Domain Event | เหตุการณ์ทางธุรกิจที่เผยแพร่ผ่าน Contract ที่มีชื่อและ Version |
| Outbox | ตาราง/กลไกเก็บ Event ใน Transaction เดียวกับ Business Change ก่อน Dispatch |
| Workflow | กระบวนการหลายขั้นตอนที่กำหนด Trigger, Node, Edge และ Execution Policy |
| Workflow Version | Snapshot ที่ Publish แล้วและห้ามแก้ไขย้อนหลัง |
| Workflow Run | การทำงานหนึ่งครั้งของ Workflow Version ใด Version หนึ่ง |
| Step Run | การประมวลผล Node หนึ่งครั้งภายใน Run |
| Checkpoint | สถานะที่ Persist เพื่อให้ Workflow หยุด/Resume ได้ |
| Replay | เริ่ม Run ใหม่หรือทำซ้ำบาง Step ภายใต้ Safety/Idempotency Guard; ไม่เท่ากับ Retry |
| Compensation | การทำธุรกรรมชดเชยเมื่อย้อน Side Effect โดยตรงไม่ได้ |
| Connector | Adapter ที่มี Contract สำหรับเชื่อมระบบภายนอก |
| Integration Connection | การเชื่อมต่อเฉพาะ Tenant/บัญชีภายนอก พร้อม Credential Reference/Scopes |
| Credential Vault | ระบบจัดเก็บ/ปลดรหัส Secret ภายใต้ Policy |
| Egress Policy | กฎควบคุมปลายทาง Network ที่ Application/Connector อนุญาตให้เรียก |
| AI Tool | Action ที่ AI อาจเสนอให้เรียกผ่าน Allowlist และ Governance |
| Tool Gateway | จุดกลางตรวจ Schema, Permission, Risk, Approval, Rate และ Audit ก่อน Execute Tool |
| Automation Operation | หน่วยการทำงานที่อาจใช้วัดต้นทุน/Quota แยกจาก AI Reply |
| Idempotency Scope | ขอบเขตที่กำหนดว่า Request/Action ซ้ำถือเป็นรายการเดียวกัน |

---

# APPENDIX C — Final Architecture Position

- **Product:** Multi-tenant AI Chatbot SaaS for LINE OA พร้อม CRM-lite และ Human Handover
- **Backend:** Laravel 13 Modular Monolith
- **Frontend:** Angular 22 Customer Portal + Platform Backoffice
- **Database:** PostgreSQL + pgvector
- **Queue/Cache:** Redis
- **Storage:** Private S3-compatible Object Storage
- **LINE:** Customer-owned OA, Server-side Stateless Token, Central Webhook Ingress, Signature Verification, Idempotent Queue
- **AI:** Provider Adapter + Model Catalog + Routing + Safety + Usage/Cost Metering
- **RAG:** Versioned Knowledge Pipeline, Thai-aware Chunking, Embedding Profile Isolation, Hybrid Retrieval, Citation
- **Conversation:** Stateful Session, Human Handover, Per-conversation Concurrency Control
- **Events:** Versioned Domain Event Contract + Transactional Outbox + Durable Delivery
- **Automation [LATER]:** Typed Workflow Graph, Immutable Versions, Durable Run/Step State, Checkpoint/Retry/Resume/Cancel, Approval, Execution History
- **Integration [LATER]:** Connector Registry/Version, Webhook/API-first, OAuth/Secret Vault, Egress/SSRF Policy, Delivery Logs/Health
- **AI Tools [LATER]:** Tool Allowlist, JSON Schema, Runtime Authorization, Risk-based Approval, Idempotency, Audit; no arbitrary code/DB access
- **Automation Billing [LATER]:** Distinct Run/Operation/API/Tool/Concurrency Metering; plan pricing remains a decision pending cost evidence
- **Billing:** Versioned Plan/Entitlements, Subscription Lifecycle, Payment/Invoice, Append-only Usage Ledger
- **Security:** Tenant Isolation, Least Privilege, Secret Encryption, SSRF Defense, Prompt Injection Controls, Audit
- **Delivery:** Stage-gated MVP, Automated Tests, AI Evaluation, Observability, Backup/Restore, Incident Runbooks

**สถานะสุดท้าย:** เอกสารนี้เป็น Master Blueprint สำหรับแตกเป็นเอกสารเฉพาะทางและ Implementation Backlog ต้องอนุมัติ Decision Register (§33) ก่อน Implement โดยเฉพาะราคา/Quota, AI Key Ownership, Payment Gateway, KYC Scope, Data Retention, LINE OA Connection และ Proposed Automation/Integration Decisions (D-16 ถึง D-28)
