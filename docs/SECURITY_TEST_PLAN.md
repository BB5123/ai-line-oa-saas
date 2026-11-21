# Security Test Plan — AI LINE OA SaaS

> **สถานะเอกสาร:** แผนทดสอบความปลอดภัย (Security Test Plan) — ยังไม่ใช่ผลทดสอบ  
> **Baseline ที่อ้างอิง:** [Permission Baseline v1.0](PERMISSION_BASELINE.md), [Data Access Baseline v1.0](DATA_ACCESS_BASELINE.md), [Domain Baseline v1.0](DOMAIN_BASELINE.md)  
> **วันที่จัดทำ:** 21 พฤศจิกายน 2026  
> **ขอบเขต:** Core R01–R12, TI-01–TI-11, Permission keys 57 รายการ และ cross-tenant controls  
> **ข้อจำกัด:** ยังไม่มีการรัน test; แผนนี้กำหนดวิธีทดสอบและเกณฑ์ผ่าน

---

## 1. วัตถุประสงค์

1. พิสูจน์ว่า **Allow** ทำงานเฉพาะ role/scope/state ที่ได้รับสิทธิ์
2. พิสูจน์ว่า **Deny** ทำงานทุกกรณีที่ไม่มีสิทธิ์ รวมถึง cross-tenant, IDOR, privilege escalation, expired grant และ sensitive data
3. พิสูจน์ว่า **Tenant Isolation** ทำงานครบ API, queue, cache, vector, object storage, export, AI context และ logs
4. พิสูจน์ว่า **Audit/SoD** บันทึกและบังคับใช้ได้
5. สร้างหลักฐาน traceability จาก permission/access rule → test case

---

## 2. Test Environment

| องค์ประกอบ | ข้อกำหนด |
|---|---|
| Application | Build เดียวกับ staging/production candidate |
| Database | PostgreSQL + pgvector (ไม่ใช้ SQLite สำหรับ RLS/vector tests) |
| Queue/Cache | Redis จริงหรือ container ที่แยก tenant keys |
| Object Storage | S3-compatible private bucket; signed URL |
| LINE | Sandbox Channel หรือ mock ที่ตรวจ signature ได้ |
| AI Provider | Test key/mock; ห้ามใช้ production key |
| Payment | Sandbox gateway หรือ mock webhook ที่ sign ได้ |
| Mail/Notification | Mailpit/mock |
| Clock | ควบคุมเวลาได้สำหรับ trial/expiry/retention |
| Data | Synthetic เท่านั้น; ห้ามใช้ข้อมูลลูกค้าจริง |

---

## 3. Test Data

| Fixture | รายละเอียด |
|---|---|
| Tenant A | Workspace A + ownerA, adminA, botMgrA, agentA, viewerA |
| Tenant B | Workspace B + ownerB, adminB, botMgrB, agentB, viewerB |
| Platform users | superP, opsP, finP, supportP |
| LINE Channels | channelA1, channelA2 (A), channelB1 (B) |
| Bots | botA1 assigned to botMgrA; botA2 unassigned; botB1 (B) |
| Knowledge | kbA1 bound to botA1; kbA2 unassigned; kbB1 (B) |
| Conversations | convA1 assigned to agentA; convA2 unassigned; convB1 (B) |
| Billing | subA, invoiceA, paymentA; subB (B) |
| Usage | usagePeriodA, ledgerA; usagePeriodB |
| Support | grantActiveP (A, convA1, future expiry), grantExpiredP, grantRevokedP |
| Secrets | channelSecretA/B, providerKeyA/B, paymentSecret |

> UUID ของ Tenant A/B และ resource ทั้งหมดต้องบันทึกใน fixture เพื่อใช้ทดสอบ guessed-ID/IDOR

---

## 4. Test Case Convention

- **Allow test:** ต้องได้ 2xx และเห็นเฉพาะข้อมูลใน scope
- **Deny test:** ต้องได้ 401/403/404 ตาม API policy; **ห้ามมี side effect** และห้ามเปิดเผย existence ของ tenant อื่น
- **Cross-tenant:** ใช้ 404 เป็นค่าเริ่มต้นเพื่อไม่ให้ enumeration; API ที่ระบุ otherwise ต้องมีเหตุผล
- **Evidence:** request/response, DB row, queue job, audit log, storage object, metric
- **Severity:** S0 Critical, S1 High, S2 Medium, S3 Low

---

## 5. Permission Test Matrix (57 keys)

ทุก key ต้องมีอย่างน้อยหนึ่ง Allow และหนึ่ง Deny test; Deny ต้องครอบคลุม role ที่ไม่มีสิทธิ์, tenant อื่น, scope ผิด และ state ผิด

### 5.1 Tenant Keys (39)

| Key | Allow exercise | Deny exercise |
|---|---|---|
| T-01 `tenant.member.view` | Owner/Admin GET members → 200 | BM/Agent/Viewer → 403; tenant B → 404 |
| T-02 `tenant.member.invite` | Owner/Admin POST invite → 201 | BM/Agent/Viewer → 403; invite Owner โดย Admin → 403 |
| T-03 `tenant.member.update_role` | Owner เปลี่ยน role non-Owner → 200; Admin เปลี่ยน non-Owner → 200 | Admin เปลี่ยน Owner → 403; self-escalate → 403; last Owner → 409/403 |
| T-04 `tenant.member.remove` | Owner/Admin ลบ non-Owner → 204 | ลบ Owner คนสุดท้าย → 409/403; ลบ self Owner คนสุดท้าย → 403 |
| T-05 `tenant.settings.view` | Owner/Admin/BM/Viewer GET settings → 200 | Agent → 403; tenant B → 404 |
| T-06 `tenant.settings.update` | Owner/Admin PATCH settings → 200 | BM/Viewer/Agent → 403 |
| T-07 `line.channel.view` | Owner/Admin/BM GET channel → 200 | Agent/Viewer → 403; tenant B channel → 404 |
| T-08 `line.channel.connect` | Owner/Admin connect valid channel → 201 | BM/Agent/Viewer → 403; invalid secret → 422/403 |
| T-09 `line.channel.disconnect` | Owner/Admin disconnect → 204 | BM/Agent/Viewer → 403; channel ของ tenant B → 404 |
| T-10 `line.channel.rotate_secret` | Owner/Admin rotate → 200; secret ไม่ถูกคืน | BM/Agent/Viewer → 403; response/log ไม่มี secret |
| T-11 `line.channel.test` | Owner/Admin test → 200 | BM/Agent/Viewer → 403; test channel อื่น → 404 |
| T-12 `line.channel.provision_webhook` | Owner/Admin provision → 200 | BM/Agent/Viewer → 403; URL ของ tenant อื่น → 404 |
| T-13 `bot.view` | Owner/Admin/Viewer GET bot → 200; BM เฉพาะ botA1 → 200 | BM GET botA2 → 403; Agent → 403; botB1 → 404 |
| T-14 `bot.create` | Owner/Admin/BM สร้างใน scope → 201 | BM สร้างนอก assignment → 403; Agent/Viewer → 403 |
| T-15 `bot.update` | Owner/Admin/BM update botA1 → 200 | BM update botA2 → 403; botB1 → 404 |
| T-16 `bot.delete` | Owner/Admin delete bot → 204 | BM/Agent/Viewer → 403 |
| T-17 `bot.publish` | Owner/Admin/BM publish botA1 → 200 | BM publish botA2 → 403; invalid config → 422 |
| T-18 `bot.rollback` | Owner/Admin/BM rollback botA1 → 200 | BM rollback botA2 → 403 |
| T-19 `bot.pause` | Owner/Admin/BM pause botA1 → 200 | BM pause botA2 → 403 |
| T-20 `knowledge.view` | Owner/Admin/Viewer GET KB → 200; BM kbA1 → 200 | BM kbA2 → 403; KB B → 404; Agent → 403 |
| T-21 `knowledge.upload` | Owner/Admin/BM upload to kbA1 → 201 | BM upload kbA2 → 403; invalid file → 422 |
| T-22 `knowledge.reprocess` | Owner/Admin/BM reprocess kbA1 → 202 | BM reprocess kbA2 → 403; KB B → 404 |
| T-23 `knowledge.delete` | Owner/Admin/BM delete kbA1 document → 204 | BM delete kbA2 → 403; KB B → 404 |
| T-24 `knowledge.export` | Owner/Admin export metadata → 200/202 | BM/Agent/Viewer → 403; export ข้าม KB → 403 |
| T-25 `conversation.view` | Owner/Admin/Viewer GET convA1 → 200; BM/Agent assigned → 200 | Agent GET convA2 → 403; convB1 → 404; Viewer เห็นเฉพาะ sanitized |
| T-26 `conversation.reply` | Owner/Admin/Agent assigned reply → 200 | BM/Viewer → 403; Agent reply convA2 → 403 |
| T-27 `conversation.assign` | Owner/Admin assign convA1 → 200 | BM/Agent/Viewer → 403 |
| T-28 `conversation.handover` | Owner/Admin/Agent assigned accept/release → 200 | Agent อื่น → 403; convB1 → 404 |
| T-29 `conversation.pause_ai` | Owner/Admin/BM scoped/Agent assigned → 200 | Agent convA2 → 403; Viewer → 403 |
| T-30 `conversation.resume_ai` | Owner/Admin/BM scoped/Agent assigned → 200 | Agent convA2 → 403; Viewer → 403 |
| T-31 `conversation.resolve` | Owner/Admin/Agent assigned → 200 | BM/Viewer → 403; convA2 → 403 |
| T-32 `conversation.note` | Owner/Admin/BM scoped/Agent assigned → 201 | Viewer → 403; convA2 → 403 |
| T-33 `conversation.inspect_sensitive` | Owner/Admin + active JIT grant + step-up → 200 | no grant/expired/self-approval → 403; BM/Agent/Viewer → 403; secret ไม่ออก |
| T-34 `billing.subscription.view` | Owner/Admin GET subscription → 200 | BM/Agent/Viewer → 403; tenant B → 404 |
| T-35 `billing.subscription.manage` | Owner upgrade/downgrade/cancel → 200 | Admin/BM/Agent/Viewer → 403; invalid state → 422 |
| T-36 `billing.invoice.view` | Owner/Admin GET invoice → 200 | BM/Agent/Viewer → 403; invoice B → 404 |
| T-37 `billing.payment.view` | Owner/Admin GET payment → 200 | BM/Agent/Viewer → 403; payment B → 404 |
| T-38 `usage.view` | Owner/Admin/Viewer GET usage → 200; BM scoped → 200 | Agent → 403; usage B → 404 |
| T-39 `usage.export` | Owner/Admin export → 200/202; field scope | BM/Agent/Viewer → 403; export all fields → 403/422 |

### 5.2 Platform Keys (18)

| Key | Allow exercise | Deny exercise |
|---|---|---|
| P-01 `platform.tenant.view` | Super/Ops/Fin/Support GET tenant metadata → 200 | Tenant role → 403; no tenant context → 401 |
| P-02 `platform.tenant.status.manage` | Super เปลี่ยนสถานะ tenant → 200 | Ops/Fin/Support → 403 |
| P-03 `platform.line.health.view` | Super/Ops/Support GET health → 200 | Fin → 403; customer content → 403 |
| P-04 `platform.bot.health.view` | Super/Ops/Support GET health → 200 | Fin → 403; content → 403 |
| P-05 `platform.provider.view` | Super/Ops GET catalog → 200 | Fin/Support → 403 |
| P-06 `platform.provider.health.view` | Super/Ops GET health → 200 | Fin/Support → 403 |
| P-07 `platform.queue.view` | Super/Ops GET queue/DLQ → 200 | Fin/Support → 403 |
| P-08 `platform.queue.replay` | Super/Ops replay with reason → 202 | Fin/Support → 403; no reason → 422 |
| P-09 `platform.incident.manage` | Super/Ops manage incident → 200 | Fin/Support → 403 |
| P-10 `platform.billing.invoice.view` | Super/Fin GET invoice → 200 | Ops/Support → 403 |
| P-11 `platform.billing.payment.view` | Super/Fin GET payment → 200 | Ops/Support → 403 |
| P-12 `platform.billing.refund.approve` | Fin approve refund (different requester) → 200 | Super/Ops/Support → 403; requester=self → 403 |
| P-13 `platform.usage.view` | Super/Ops/Fin GET usage → 200 | Support → 403 |
| P-14 `platform.support.grant.create` | Super/Ops/Support create grant with purpose/ticket/scope/expiry → 201 | Fin → 403; missing purpose/expiry → 422 |
| P-15 `platform.support.grant.approve` | Super approve different requester's grant → 200 | Ops/Fin/Support → 403; self-approval → 403 |
| P-16 `platform.support.grant.revoke` | Super/Ops/Support revoke → 200 | Fin → 403; revoke by unrelated support → 403 |
| P-17 `platform.support.content.inspect` | Active grant + step-up + reason → 200 | no/expired/revoked/wrong-scope grant → 403; secret plaintext → deny |
| P-18 `platform.audit.view` | Super/Fin GET audit → 200 | Ops/Support → 403; sensitive diff → redacted |

---

## 6. Cross-Cutting Security Test Cases

### 6.1 Authentication and Session

| ID | Test | Expected |
|---|---|---|
| SEC-AUTH-01 | ไม่มี session/token เรียก API | 401; no side effect |
| SEC-AUTH-02 | ใช้ session/token ที่หมดอายุหรือถูก revoke | 401 |
| SEC-AUTH-03 | CSRF บน cookie auth | 419/403 |
| SEC-AUTH-04 | ใช้ reset token ซ้ำ | 400/403 |
| SEC-AUTH-05 | Platform Admin/Owner ไม่ผ่าน MFA (เมื่อเปิด) | challenge/403 |
| SEC-AUTH-06 | Session fixation หลัง login | session id เปลี่ยน |

### 6.2 Tenant Isolation / IDOR

| ID | Test | Expected |
|---|---|---|
| SEC-TEN-01 | Tenant A อ่าน Bot B ด้วย UUID ที่ทราบ | 404; no data |
| SEC-TEN-02 | Tenant A update/delete Bot B | 404/403; no side effect |
| SEC-TEN-03 | Tenant A ใช้ botA1 + KB B | 403/404 |
| SEC-TEN-04 | Queue job ของ A ถูกแก้ tenant_id เป็น B | reject; no side effect |
| SEC-TEN-05 | Cache key ของ A ถูกอ่านด้วย context B | miss/deny |
| SEC-TEN-06 | Vector query ของ A พยายามดึง chunk B | ไม่มี chunk B |
| SEC-TEN-07 | Signed URL ของ B ถูกใช้โดย A | 403 |
| SEC-TEN-08 | Export ของ B ถูกเรียกโดย A | 404/403; no file |
| SEC-TEN-09 | List/search/count ของ A มีข้อมูล B | ไม่มีข้อมูล B |
| SEC-TEN-10 | Platform Support ไม่มี grant อ่าน content A | 403 |
| SEC-TEN-11 | เดา UUID ของ resource อื่น | 404; no enumeration |
| SEC-TEN-12 | เข้าถึง object storage path ตรง | 403 |

### 6.3 Privilege Escalation

| ID | Test | Expected |
|---|---|---|
| SEC-PRIV-01 | Agent invite/role change | 403 |
| SEC-PRIV-02 | Admin assign Owner | 403 |
| SEC-PRIV-03 | ลบ Owner คนสุดท้าย | 409/403 |
| SEC-PRIV-04 | Tenant role เรียก platform endpoint | 403 |
| SEC-PRIV-05 | Membership suspended/removed ยังใช้ session | 401/403 |
| SEC-PRIV-06 | Self-escalate role | 403 |
| SEC-PRIV-07 | เปลี่ยน role แล้ว cache เก่ายังอนุญาต | deny หลัง cache invalidation |

### 6.4 Export / Download

| ID | Test | Expected |
|---|---|---|
| SEC-EXP-01 | Role ไม่มีสิทธิ์ export | 403 |
| SEC-EXP-02 | Export มี sensitive field | field ถูก exclude/mask |
| SEC-EXP-03 | CSV formula injection (`=cmd`) | escape |
| SEC-EXP-04 | ใช้ signed URL หลังหมดอายุ | 403 |
| SEC-EXP-05 | ใช้ signed URL หลัง membership/grant revoke | 403 |
| SEC-EXP-06 | ดาวน์โหลด object ตรงโดยไม่ผ่าน API | 403 |
| SEC-EXP-07 | Export ข้าม tenant/field | denied/no file |

### 6.5 Sensitive Data / Secret

| ID | Test | Expected |
|---|---|---|
| SEC-SENS-01 | API คืน secret หลังบันทึก | ไม่มี secret; masked |
| SEC-SENS-02 | Secret ใน log/error/stack trace | redacted |
| SEC-SENS-03 | UI แสดง secret | masked |
| SEC-SENS-04 | Support ขอ secret plaintext | deny |
| SEC-SENS-05 | KYC document unauthorized | 403/404 |
| SEC-SENS-06 | AI prompt มี secret | ไม่มี secret |
| SEC-SENS-07 | Inspect sensitive ไม่มี JIT/step-up | 403 |
| SEC-SENS-08 | Audit diff มี secret | redacted |

### 6.6 Support JIT

| ID | Test | Expected |
|---|---|---|
| SEC-SUP-01 | ไม่มี grant อ่าน content | 403 |
| SEC-SUP-02 | Grant หมดอายุ | 403 |
| SEC-SUP-03 | Grant ถูก revoke | 403 |
| SEC-SUP-04 | Grant wrong tenant/resource scope | 403 |
| SEC-SUP-05 | Requester approve own grant | 403 |
| SEC-SUP-06 | Grant หมดอายุระหว่าง session | access ถัดไป 403 |
| SEC-SUP-07 | ทุก access มี audit | audit ครบ |

### 6.7 Approval / SoD

| ID | Test | Expected |
|---|---|---|
| SEC-APP-01 | Refund requester = approver | 403 |
| SEC-APP-02 | Support grant requester = approver | 403 |
| SEC-APP-03 | Approver ผิด role/scope | 403 |
| SEC-APP-04 | Concurrent approve/reject | single winner |
| SEC-APP-05 | Action context เปลี่ยนหลัง approve | re-review/deny |

### 6.8 Audit

| ID | Test | Expected |
|---|---|---|
| SEC-AUD-01 | Allow action มี audit | actor/action/resource/time |
| SEC-AUD-02 | Deny action มี audit ตาม policy | denial event |
| SEC-AUD-03 | แก้/ลบ audit | deny |
| SEC-AUD-04 | Audit มี secret/PII | redacted |
| SEC-AUD-05 | Audit read ข้าม scope | deny |

### 6.9 Concurrency

| ID | Test | Expected |
|---|---|---|
| SEC-CONC-01 | Membership revoke ระหว่าง request | in-flight ตาม policy; subsequent deny |
| SEC-CONC-02 | Grant expiry ระหว่าง request | subsequent deny |
| SEC-CONC-03 | Assignment เปลี่ยนระหว่าง reply | stale agent deny |
| SEC-CONC-04 | Duplicate webhook พร้อมกัน | one reply/one quota |
| SEC-CONC-05 | Concurrent quota requests | ไม่เกินเพดาน |
| SEC-CONC-06 | Concurrent bot publish | version เดียวชนะ/409 |

### 6.10 Webhook / Idempotency

| ID | Test | Expected |
|---|---|---|
| SEC-WH-01 | Signature ผิด | 401/403; no event |
| SEC-WH-02 | Body ถูกแก้หลัง signature | reject |
| SEC-WH-03 | Duplicate webhookEventId | one side effect |
| SEC-WH-04 | `events: []` | 200 |
| SEC-WH-05 | Payment webhook ซ้ำ | one payment |
| SEC-WH-06 | Outbound retry | no duplicate message |

### 6.11 SSRF / File / Prompt Injection

| ID | Test | Expected |
|---|---|---|
| SEC-INPUT-01 | URL fetch loopback/private/metadata | block |
| SEC-INPUT-02 | Redirect ไป private IP | block |
| SEC-INPUT-03 | DNS rebinding | block |
| SEC-INPUT-04 | ZIP/XML bomb | bounded |
| SEC-INPUT-05 | MIME mismatch/malware | reject |
| SEC-INPUT-06 | Prompt injection ขอ secret/tool | block/no secret |
| SEC-INPUT-07 | Retrieved content override policy | block |
| SEC-INPUT-08 | Unknown file type | safe reject |

### 6.12 Cache / Vector / Object Storage

| ID | Test | Expected |
|---|---|---|
| SEC-STOR-01 | Cache key ไม่มี tenant | key ต้องมี; deny collision |
| SEC-STOR-02 | Vector query ไม่มี tenant filter | deny |
| SEC-STOR-03 | Object namespace ข้าม tenant | deny |
| SEC-STOR-04 | Signed URL หมดอายุ/revoked | deny |
| SEC-STOR-05 | ลบ knowledge แล้ว object/vector ค้าง | cleanup |
| SEC-STOR-06 | Backup restore ไม่ reactivate deleted data | no stale access |

### 6.13 Quota / Cost

| ID | Test | Expected |
|---|---|---|
| SEC-COST-01 | Concurrent reserve ที่ quota boundary | ไม่เกิน |
| SEC-COST-02 | Duplicate commit | one ledger entry |
| SEC-COST-03 | Provider failure หลังมี cost | provider cost recorded; no quota commit |
| SEC-COST-04 | Hard limit  reached | deny AI, no charge |

### 6.14 Logs / Telemetry / RLS

| ID | Test | Expected |
|---|---|---|
| SEC-LOG-01 | Log มี secret | redacted |
| SEC-LOG-02 | Log มี PII เกินจำเป็น | redacted/minimized |
| SEC-LOG-03 | Correlation/request ID | present |
| SEC-LOG-04 | Tenant reference | pseudonymous |
| SEC-RLS-01 | ไม่มี tenant context | deny |
| SEC-RLS-02 | Session GUC รั่วผ่าน pool | deny |
| SEC-RLS-03 | Worker/CLI context | correct tenant |
| SEC-RLS-04 | Analytics role | read-only scoped |

---

## 7. Release Gates

- S0/S1 security tests ผ่านทั้งหมด หรือมี risk acceptance จาก PO
- Cross-tenant tests ผ่านทุก resource/action ที่ approved
- Secret/PII scan ผ่าน
- Audit completeness ผ่าน
- No known critical/high vulnerability
- Test evidence แนบ CI run/artifact

---

## 8. Traceability และ Deferred

- Permission keys 57 รายการ → §5
- Data Access rules R01–R12 → §5–§6
- TI-01–TI-11 → §6.2, §6.12, §6.14
- Deferred: R13–R17, KYC/CRM/Notifications, expansion D15–D17, D-01..D-28

## ภาคผนวก — Test Evidence Template

| Field | ค่า |
|---|---|
| Test ID | |
| Build/commit | |
| Environment | |
| Tenant/resource IDs | |
| Precondition | |
| Steps | |
| Expected | |
| Actual | |
| Status | PASS/FAIL/BLOCKED |
| Evidence | request/response/log/audit/screenshot |
| Tester/date | |
