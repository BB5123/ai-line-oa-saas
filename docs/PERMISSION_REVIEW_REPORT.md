# Permission Review Report — Phase 3

> **สถานะ:** Review artifact เท่านั้น ไม่ใช่ Permission Baseline หรือการอนุมัติ role/grant  
> **Source:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md), §§0, 3, 8, 23–26, 29, 37, 43–50; references below use source section/line ranges.  
> **Scope:** Core AI LINE OA SaaS; Automation/Integration/AI Tools sections are Proposed/LATER and must not be promoted to core permissions.  
> **Verification companion:** [Permission Catalog Verification](PERMISSION_CATALOG_VERIFICATION.md)

## 1. Executive Assessment

Blueprint ระบุ actors และแนวทาง RBAC + Resource Policy + Entitlement + State Guard; ย้ำ backend/object-level authorization และระบุว่า UI hiding ไม่ใช่ security. แต่ยังไม่มี permission keys และ role-to-permission mapping ที่ครบสำหรับ Core, ไม่มี platform actor action matrix, และคำใน §23.4 เช่น `Optional`, `Configurable`, `Scoped`, `Limited`, `Permission-based` และ `Based on policy` ไม่สามารถใช้เป็น enforcement contract ได้. ตารางละเอียดใน §43.14 ใช้กับ Automation/Integration/AI Tools ในอนาคต ไม่ใช่การอนุมัติ permission สำหรับ Core.

ดังนั้นยังยืนยันไม่ได้ว่าผู้กระทำแต่ละประเภทมีสิทธิ์ต่อ resource/action/scope/state ใดบ้าง และ directive ที่กำหนดให้ทุก normative rule ต้อง map ไป test ยังทำไม่ได้ครบ. ทุก recommendation ด้านล่าง **ยังไม่อนุมัติ**.

## 2. Actor Catalog (As Stated; Not a Grant Matrix)

| Actor | Source description | Permission-review note |
|---|---|---|
| Platform Super Admin | Global administration แบบจำกัดและมี Audit (§3.1) | “จำกัด” และ resource/action scope ไม่ระบุ; ห้ามอนุมานว่าเข้าถึง customer content ได้ทั่วถึง |
| Platform Operations | Tenant, Queue, Provider, Incident; ไม่ใช่ Super Admin โดยอัตโนมัติ (§3.1) | ไม่มี operation-specific matrix |
| Platform Finance | Plan, Invoice, Payment, Refund scope (§3.1) | ไม่มีขอบเขตการเห็น tenant details/PII, refund dual control |
| Platform Support | ช่วยลูกค้า; access แบบอนุมัติ/มีเวลา/Audit (§3.1) | grant lifecycle, eligible approver, purpose/resource/action granularity ยังไม่ครบ |
| Tenant Owner | เจ้าของ Workspace; members, LINE OA, Bot, Plan, Billing (§3.1) | Role description ไม่เท่ากับ explicit permission; ไม่ได้สิทธิ์อ่าน Secret แบบ plaintext |
| Tenant Admin | Bot, Knowledge, Members ตามสิทธิ์ (§3.1) | “ตามสิทธิ์” ไม่ระบุ catalog; Manage Members “Restricted” ใน §23.4 |
| Bot Manager | ตั้งค่า Bot/Knowledge เฉพาะ Bot ที่ได้รับมอบหมาย (§3.1) | Assignment source/revocation/transitivity และ action list ไม่ระบุ |
| Agent/Staff | Inbox/Conversation/Lead ตามสิทธิ์ (§3.1) | §23.4 ระบุ Assigned/Team; model/relationship ของทีมและสิทธิ์ Lead ไม่ชัด |
| Analyst/Viewer | ดูรายงาน Read-only ตาม scope (§3.1) | §23.4 ใช้ Viewer; Analyst ปรากฏอีกใน LATER usage permission. ต้องยืนยันว่าเป็น role เดียวกันหรือแยกกัน |
| LINE End User | Channel-scoped LINE User ID; ไม่ใช่ Dashboard User (§3.1–3.2) | External principal; สิทธิ์จำกัดตาม channel/conversation, no dashboard identity |

## 3. Permission Evidence and Scope

- §8.2 defines authorization components: RBAC, resource Policy, plan Entitlement, and state guard (§§8.1–8.2, lines 493–513).
- §23.4 is explicitly “High Level”; role/action cells are not precise grants. It lacks stable permission keys and complete platform roles, and combines distinct operations (e.g. Retry/Resume/Cancel; Create/Publish Bot) (§23.4, lines 1607–1628).
- §43.14 lists granular `automation.*`, `integration.*`, `ai_tools.*` and selected platform keys plus data-access guidance. It is proposed expansion material and not a Core grant catalog (§43.14, lines 2563–2634).
- Backend must enforce; Angular guards are UX-only (§24.4, lines 1650–1659). UUIDv7 is not authorization (§8.4, lines 525–527).

## 4. Findings

### PERM-01 — Core Permission Catalog and role mapping absent
- **Severity:** Critical
- **Source:** §§3.1, 8.2, 23.3–23.4, 24.4, 29.2; lines 143–158, 506–513, 1544–1628, 1650–1659, 1868–1882.
- **Problem:** Core actor descriptions and high-level matrix do not define permission keys, complete role grants/denials, resource scope, or state/entitlement guards. Several cells are ambiguous. LATER keys do not fill core gaps.
- **Impact:** Different API/module implementations may grant different rights; normative access rules cannot all be traced to tests.
- **Recommended resolution (not approved):** Create a versioned Core Permission Catalog separating permissions from roles; resolve every ambiguous matrix cell with PO; map each API action to actor/permission/resource/scope/state/entitlement and allow/deny tests. Keep expansion permissions separately gated.
- **Affected docs:** Permission Review, Data Access Review, Security Gap Analysis, Decision Review, future Test Plan.
- **Required test coverage:** Each approved grant succeeds only for in-scope resource/state; every absent/ungranted/wrong-role/wrong-scope/entitlement-failed request is denied through direct API/object access, not merely hidden UI. Role change/revoke/suspend tests.
- **Approval requirement:** PO approval required for grants, defaults, optional/restricted access and scope. No grant is inferred in this report.

### PERM-02 — Platform actor privileges are not action/resource-scoped
- **Severity:** High
- **Source:** §§3.1, 4.2, 7.3, 23.4, 24.3; lines 145–157, 204–218, 468–489, 1607–1628, 1646–1649.
- **Problem:** Super Admin, Operations, Finance, Support roles are named, but there is no matrix for cross-tenant metadata/content, provider credentials, refunds, KYC, audit, incidents, or tenant impersonation. §23.4 omits platform actors; selective §43.14 platform keys are LATER.
- **Impact:** Broad backoffice bypass, separation-of-duties failure, exposure of customer content or secrets, insufficient negative tests.
- **Recommended resolution (not approved):** Define separate Platform Permission Catalog with explicit resource/action/global-vs-tenant scope, metadata vs content, sensitive inspection and deny rules; do not infer powers from role title. Any break-glass path must be a separate decision.
- **Affected docs:** Permission Review, Data Access Review, Security Gap Analysis, Decision Review.
- **Required test coverage:** Platform actor × resource/action tests; Finance cannot inspect non-billing content, Operations cannot use unassigned admin actions, Super Admin limited to explicit rights, terminated/revoked staff access denied, no tenant role implies platform permission.
- **Approval requirement:** PO approval required for platform scopes, SoD and break-glass policy.

### PERM-03 — Support JIT access has no complete grant authorization/lifecycle contract
- **Severity:** High
- **Source:** §§3.1, 4.2, 22.1, 25.2, 26.5, 31–32, 37, 43.14, 49.3–50.2; lines 152, 214, 1327–1329, 1703, 1787, 1963–2018, 2172, 2627–2634, 3111–3142.
- **Problem:** Purpose/ticket/resource scope/expiry/approval/audit and no plaintext support Secret are stated, but requester/approver/revoker, separation, resource/action precision, tenant consent, step-up, emergency access and propagation of revocation to signed URLs/jobs/caches are not defined. Core Stage 5 support access is paired with detailed tests mainly in LATER workflow review.
- **Impact:** JIT may be implemented as broad or persistent access; sensitive chat/KYC/exports exposed beyond case need.
- **Recommended resolution (not approved):** Specify SupportGrant state machine and separate support access from action approvals; define issuer/approver independence, exact resource/action, purpose, ticket, expiry, revocation, step-up and downstream access invalidation. Retain explicit prohibition on support plaintext secret access.
- **Affected docs:** Permission Review, Data Access Review, Security Gap Analysis, Decision Review, future Test Plan.
- **Required test coverage:** Valid narrow grant permits only scoped action; no/wrong/expired/revoked grant denies; queued job and signed URL after revocation deny; self-approval test per approved SoD; every access audited; secret plaintext always denied.
- **Approval requirement:** PO/security approval required for scope, grant duration, approval/consent and emergency policy; no duration invented.

### PERM-04 — Approval and separation-of-duties rules are incomplete across Core actions
- **Severity:** High
- **Source:** §§1.4, 23.4, 24.4, 25.6, 37, 43.14, 46.2–46.5, 49.2; lines 89–92, 1625, 1665, 1740, 2182, 2592–2593, 2872–2932, 3105–3109.
- **Problem:** §37.23 proposes approval for high-risk or irreversible actions according to policy and §46.5.12 (in the proposed expansion) states AI cannot approve its own pending action; however, the explicit requester self-approval restriction is tied to High/Critical automation approvals in §43.14, not a universal Core rule. Core member/role changes, billing/refunds, LINE credentials, KYC, exports/deletion and support grants lack complete approver eligibility/independence rules. §23.4 says “Based on policy”; detailed automation policy is LATER.
- **Impact:** Self-approval or unauthorized approver may authorize sensitive action; API/test rules vary by module.
- **Recommended resolution (not approved):** PO to establish per-action risk and approval matrix, approver eligibility, requester/approver separation, strong authentication, expiry/revocation and immutable decision audit. Do not import §46 policy as approved Core rule.
- **Affected docs:** Permission Review, Data Access Review, Security Gap Analysis, Decision Review.
- **Required test coverage:** Requester/self and AI/model cannot approve where policy requires separation; wrong/unassigned/expired approver denied; repeated/concurrent approve/reject single-winner; role removed or action context changed before decision forces revalidation; audit decision metadata.
- **Approval requirement:** PO approval required for risk tiers, eligible approvers and SoD.

### PERM-05 — Sensitive-data rights are not mapped by Core resource, field and action
- **Severity:** High
- **Source:** §§22.1, 25.2, 25.4–25.6, 26.1–26.5, 29.2, 43.14; lines 1287–1329, 1690–1742, 1746–1789, 1868–1882, 2614–2634.
- **Problem:** Data classes and controls exist, but actors and permissions are not assigned for messages/attachments, LINE profile, leads, KYC documents, audit records, AI/provider logs, exports or credential metadata. KYC reviewer access and field-level read/download are unspecified. LATER `execution.inspect_sensitive` does not answer Core access.
- **Impact:** Overbroad access to PII/sensitive data/secrets; purpose limitation, least privilege, and audit cannot be tested consistently.
- **Recommended resolution (not approved):** Build resource/field classification × actor × action matrix (read/list/search/update/download/export/approve/delete/inspect); distinguish metadata from content; record purposes and audit needs; have PO/privacy/legal/security review where policy/legal questions arise.
- **Affected docs:** Permission Review, Data Access Review, Security Gap Analysis, Decision Review.
- **Required test coverage:** Authorized minimum-field response; unauthorized KYC/message/attachment/profile/lead detail denied; secret absent from UI/API/log/error/prompt; field-level export and masking; read/download audit.
- **Approval requirement:** PO plus privacy/legal/security review required for access, purpose, KYC reviewer and retention choices.

### PERM-06 — Same-tenant Bot/Team/Assignment scope is not operationalized
- **Severity:** High
- **Source:** §§3.1, 8.1–8.2, 23.4, 43.14; lines 154–157, 493–513, 1613–1623, 2629–2634.
- **Problem:** Bot Manager is assigned-Bot scoped, Agent is Assigned/Team, Viewer read-only by scope; there is no canonical source of assignment/team membership, scope inheritance, resource coverage, or revocation timing. §43.14 detailed scope is LATER.
- **Impact:** Same-tenant IDOR into another Bot/team/conversation/connection; list/search/export may leak records even when direct read is checked.
- **Recommended resolution (not approved):** Define scope resolver for Tenant, Bot, Channel, Team, assigned record and explicit grant; define list/query/export equivalence and reassignment/revocation behavior.
- **Affected docs:** Permission Review, Data Access Review, Domain Architecture, Security Gap Analysis.
- **Required test coverage:** Same tenant but wrong Bot/team/unassigned record denied; reassignment removes prior access and grants new only per approved rule; list/search/count/export match direct object policy; stale assignment rejected.
- **Approval requirement:** PO approval required for meaning of Assigned/Team/Analyst scope.

### PERM-07 — Actor/role naming and assignment model is inconsistent
- **Severity:** High
- **Source:** §§3.1–3.2, 22.1–22.2, 23.4, D-08; lines 143–170, 1289–1293, 1354–1358, 1607–1628, 2035.
- **Problem:** “Analyst/Viewer” combined in actor list while §23.4 uses Viewer; role tables permit `role_id` or `membership_roles` and don't say whether membership has one or many roles. Platform role assignment is not modeled separately from tenant memberships. D-08 is unresolved.
- **Impact:** Role escalation and inconsistent privilege calculation across tenant/platform contexts; test oracle not stable.
- **Recommended resolution (not approved):** Decide one tenant membership-role cardinality and precedence model; define separate platform staff role storage/authorization; normalize actor vocabulary and role lifecycle.
- **Affected docs:** Permission Review, Data Access Review, Domain Architecture, Decision Review.
- **Required test coverage:** One/multiple role assignment rules; user in multiple tenants; tenant role never grants platform access; suspended/removed membership and terminated staff denied; no self-promotion without allowed permission.
- **Approval requirement:** PO approval required (D-08 and role policy).

### PERM-08 — Endpoint/API actions cannot be mapped to permissions end-to-end
- **Severity:** High
- **Source:** §§8.2, 23.1–23.4; lines 506–513, 1516–1628.
- **Problem:** Endpoint catalogue lists compound sub-actions (publish/rollback/pause; reprocess/delete; assign/reply/handover; upgrade/cancel) without per-action permission keys, caller class, scope, state guard or audit. Signed external callbacks and workers also need caller-specific policies.
- **Impact:** Authorization gaps in sub-actions and alternate routes/HTTP verbs; incomplete tests for direct API invocation.
- **Recommended resolution (not approved):** Create route/action-to-permission map covering user, platform, signed callback and worker; map tenant/resource resolution, field class, scope, state/entitlement, audit and negative cases.
- **Affected docs:** Permission Review, Data Access Review, Security Gap Analysis, future Test Plan.
- **Required test coverage:** Table-driven actor×route×resource×state tests; guessed/nested UUIDs, hidden UI/direct API, unsupported verb, callback without signature/state, worker with missing/altered tenant context denied.
- **Approval requirement:** PO required for unresolved product grants; technical endpoint mapping does not itself approve policy.

## 5. Approval Separation and Sensitive Actions

Blueprint states that AI is not the authorization engine and that permissions are re-checked for AI Tool Invocation (§§1.4, 37.22); §20.5 sets action-safety controls for actions affecting users/data. It proposes approval for high-risk/irreversible actions (§37.23) and gives a requester self-approval restriction for High/Critical automation approvals (§43.14); these are not a universal Core approval matrix. Support JIT and secret-plaintext restrictions are stated in their respective scopes (§§25, 37, 49). They do not resolve who may approve Core member, payment/refund, KYC, export/delete, credential or support actions. Until PO decisions are recorded, do not represent any implicit Owner/Admin approval model as approved.

## 6. Cross-Document Consistency Status

No approved standalone Domain Architecture, Permission Catalog, Data Access Matrix or Test Plan existed at review start, so consistency among approved baselines remains **unverified**. We did cross-check the six review artifacts; Core §23.4 and expansion §43.14 remain distinct in scope/status. Domain review identifies unresolved entity/role cardinalities; Security review maps authorization rules to proposed test coverage. These reports are review artifacts only, not approved baselines.

Related reports: [Architecture Review](ARCHITECTURE_REVIEW_REPORT.md), [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md), [Data Access Review](DATA_ACCESS_REVIEW_REPORT.md), [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md), [Decision Review](DECISION_REVIEW_REPORT.md).

**Current outcome:** No permission grant has been approved by this review. Only the Product Owner may approve policy decisions. State vocabulary used: `PROPOSED`, `UNDER_REVIEW`, `APPROVED`, `DEFERRED`, `REJECTED`.
