# Security Gap Analysis — AI LINE OA SaaS Architecture Review

> **สถานะ:** Security review artifact; ไม่ใช่ risk acceptance, security baseline หรือผลทดสอบ runtime  
> **Source:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md), §§8–10, 12–14, 16–26, 29, 31–39, 43.14, 44–50, 52–53.  
> **Review basis:** Architecture Governance Directive Phase 5, especially cross-tenant/IDOR/privilege escalation/export/sensitive data/Support JIT/scope/concurrency/SoD/audit requirements.

## 1. Executive Summary

Blueprint มี security controls ที่มีคุณภาพในระดับ proposal: server-resolved tenant context, object relationship checks, optional RLS defense-in-depth, raw-body LINE signature verification, durable inbox/outbox/idempotency, scoped retrieval, SSRF and parser controls, secret redaction, audit, usage reservation, handover state checks, support JIT principles, and LATER workflow egress/approval safeguards.

แต่ control statements ยังไม่เท่ากับ authorization policy ที่ครบหรือ test evidence. Core role/action matrix เป็น high-level; resource inventory/parent scope ไม่ครบ; export/KYC/support/credential rights ขาดรายละเอียด; concurrency tests ส่วนใหญ่เน้น quota หรือ LATER automation, ไม่ใช่ authorization revocation race; approval separation และ audit-completeness ยังไม่มี complete Core test crosswalk. ในเวลา review ไม่มี code/runtime tests run; ข้อสังเกตเป็น specification gaps, ไม่ใช่ข้อพิสูจน์ว่ามี implementation vulnerability.

Core and LATER tests must remain separate. §§43–50 describe expansion security/testing and cannot substitute for Core MVP coverage. D-16..D-24 and D-26..D-28 remain Proposed; D-25 is `Open` in the source and tracked as UNDER_REVIEW pending PO normalization.

## 2. Security Baseline Evidence

| Control area | Source evidence | Review observation |
|---|---|---|
| Tenant isolation | §§8.1–8.4, 29.2, 37 | Strong normative proposal; incomplete resource-by-resource and parent relationship test inventory. RLS is recommended, not a decision. |
| LINE ingress | §§10.1–10.3, 29.2 | Raw body signature, durable event before ack, idempotency; strong test suggestions. |
| RAG/data corpus | §§17, 20, 29.2 | Tenant/Bot filter, embedding profile isolation, retrieved content untrusted; cross-Bot scope and all access paths need explicit tests. |
| Credentials | §§9, 19, 25.4–25.5, 37 | Server-side token/secret, encryption and redaction; permission for rotate/revoke/decrypt metadata and all output surfaces not role-mapped. |
| Export | §§8.1, 14.3, 25.2, 25.5 | Field permission, audit, expiry, no sensitive default, CSV escaping stated; no explicit Core mandatory tests or full lifecycle policy. |
| Support access | §§3.1, 25.2, 31–32, 37, 49.3 | JIT/purpose/scope/expiry/approval/audit stated; core lifecycle and tests under-specified/placed partly in LATER section. |
| Approval / SoD | §§20.5, 23.4, 37, 43.14, 46, 49 | Core policy not complete; detailed action matrix is Proposed/LATER and not approved. |
| Audit | §§25.6, 29.2, 37, 43.14, 49–50 | Audit fields/immutability stated; no complete test map for sensitive read/denied access/export/KYC/support/role change. |
| Concurrency | §§12.3, 21.3, 29.2, 43–50 | Conversation/Quota/workflow race controls described; auth revocation and grant/assignment TOCTOU tests absent from Core list. |
| Workflow/Connector | §§43–50 | Extensive proposed expansion threat model and tests; customer-facing automation/Integration is LATER. D-16..D-24 and D-26..D-28 are Proposed, D-25 source status is Open and tracked UNDER_REVIEW. D-17's minimal internal outbox boundary may support Core reliability (§32). |

## 3. Findings

### SEC-01 — High — Core Permission Catalog and authorization-to-test trace are incomplete
- **Source reference:** §§8.1–8.2 (493–513), §23.4 (1607–1628), §24.4 (1650–1659), §29.2 (1868–1882), §43.14 (2563–2634).
- **Problem:** Core matrix is “High Level”, uses `Optional`, `Configurable`, `Scoped`, `Limited`, `Permission-based`, and `Based on policy` without stable permission keys/scope. Detailed keys in §43.14 are expansion/LATER. Cannot map each approved Core rule to positive and negative tests.
- **Impact:** Inconsistent backend authorization, untestable least privilege, false reliance on UI visibility.
- **Recommended resolution (not approved):** Create Core permission×actor×resource/scope×action/state/entitlement map, with each approved rule linked to tests; keep LATER permissions separate.
- **Affected documents:** Architecture Review, Permission Review, Data Access Review, Security Gap Analysis, future Test Plan.
- **Required test coverage:** Positive: approved in-scope role succeeds in valid state. Negative: absent/ungranted role, wrong state/scope, entitlement failure, direct API/object calls and hidden UI route all deny.
- **Approval requirement:** PO approval required for grants, scope/defaults; tests do not themselves approve policy.

### SEC-02 — High — Tenant isolation/IDOR tests do not cover every Core resource path
- **Source reference:** §§8.1–8.4 (493–527), §22.1–22.2 (1287–1440), §29.2 (1870–1882), §50.2 (3129–3142), directive Phase 5.
- **Problem:** Core mandatory tests explicitly cover cross-tenant Bot read/update/delete, RAG chunks, missing/altered queue context, duplicate events and selected race cases, but not exhaustive channels, messages/attachments, contacts/leads, KB documents/objects, billing/usage, KYC, audit, exports, signed URLs and all platform support paths. Detailed expansion cross-access tests cover Later workflow/run/connection/tool only.
- **Impact:** Nested-resource IDOR or indirect leakage through jobs, cache, vector, storage, search, exports may evade gates.
- **Recommended resolution (not approved):** Build full entity/route/job/storage/vector access inventory and apply same tenant relationship checks to read/write/delete/publish/execute/export/download; separately verify RLS only if adopted.
- **Affected documents:** Architecture Review, Domain Architecture, Permission Review, Data Access, Security Gap, Test Plan.
- **Required test coverage:** Positive same-tenant authorized access; negative all cross-tenant IDs/parent mismatch for API, jobs, caches, vector search, objects/signed URLs, export, and missing context; no side effects on denial.
- **Approval requirement:** Existing isolation principle does not need new policy approval; PO approval required only for any exception.

### SEC-03 — High — Privilege escalation and same-tenant scope rules lack Core operational tests
- **Source reference:** §§3.1–3.2 (143–170), §§8.1–8.2 (493–513), §23.4 (1607–1628), §29.2 (1868–1882), §43.14 (2563–2634).
- **Problem:** No complete Core tests for membership role change, self-escalation, platform-vs-tenant boundaries, Bot Manager assignment, Agent team/assignment, viewer scope, or revoked/suspended membership. Detailed scope guidance is Later/proposed.
- **Impact:** An authenticated user can operate outside Bot/team/assignment scope or retain access after revoke; platform rights may be confused with tenant roles.
- **Recommended resolution (not approved):** Define role/membership lifecycle and source of scopes (active membership, Bot/team/assignment); map grant/revoke/change operations to server-side policies. Do not presume unspecified self-promotion rules; ask PO.
- **Affected documents:** Permission Review, Data Access, Security Gap, Decision Review, Test Plan.
- **Required test coverage:** Positive appropriately scoped Manager/Agent succeeds; negative viewer/agent self-grant, wrong team/Bot, stale assignment, revoked/suspended membership, tenant-role attempting platform action.
- **Approval requirement:** PO approval required for role grants and assigned/team scope.

### SEC-04 — High — Export/download authorization and CSV injection lack direct Core mandatory tests
- **Source reference:** §§8.1 (501–504), §14.3 (908–913), §23.4 (1619), §25.2 (1690–1712), §25.5 (1730–1736), §29.2 (1868–1882).
- **Problem:** Export controls (authorized fields, audit, expiry, download permission, no sensitive default, formula escaping) are specified but matrix terms are ambiguous and §29.2 has no named export, download, signed URL or CSV test.
- **Impact:** Bulk PII exfiltration, exported sensitive fields, link reuse after revoke, formula execution, bypass of on-screen access.
- **Recommended resolution (not approved):** Treat export generation and retrieval as separate actions; apply the same resource and field scope; bind downloads to actor/scope/expiry/revocation; audit both; define data-class exceptions only through PO decision.
- **Affected documents:** Data Access, Permission Review, Security Gap, Decision Review, Test Plan.
- **Required test coverage:** Positive field-limited authorized export/download. Negative unauthorized/wrong tenant or assignment, sensitive field denied per approved policy, expired/revoked/forwarded signed URL rejected, direct object path denied, CSV formulas escaped, async job revalidates grant.
- **Approval requirement:** PO approval required for export roles, data fields and sensitive exceptions.

### SEC-05 — High — Sensitive-data access is classified but not role/field/action mapped
- **Source reference:** §§22.1 (1287–1329), §§25.4–25.6 (1718–1742), §§26.1–26.5 (1746–1789), §29.2 (1868–1882), §43.14 (2614–2634).
- **Problem:** Data classes and controls exist, but Core actor-level access to chats, attachments, LINE profile, leads, KYC, audit, provider logs, exports and credential metadata is incomplete. LATER `execution.inspect_sensitive` does not cover Core. Secret plaintext is prohibited, but rotation/revocation/metadata permissions remain unclear.
- **Impact:** PII/sensitive-data or credential disclosure through UI/API/search/log/error/prompt/object storage; inability to verify purpose limitation and least privilege.
- **Recommended resolution (not approved):** Build field-level resource matrix for read/list/search/download/export/decrypt/inspect/delete by actor, purpose and scope; preserve no-plaintext boundary and have privacy/security review.
- **Affected documents:** Permission Review, Data Access, Security Gap, Decision Review, Test Plan.
- **Required test coverage:** Positive minimum necessary fields only; negative unauthorized KYC/chat/profile/lead/credential reads and cross-tenant file URLs; secret absent from browser/API/log/exception/prompt/AI response; audit access.
- **Approval requirement:** PO and qualified privacy/legal/security review required for data purposes, KYC access, retention and grants.

### SEC-06 — High — Core Support JIT grant lifecycle and test coverage are incomplete
- **Source reference:** §§3.1 (152), §4.2 (214), §25.2 (1703), §26.5 (1787), §§31–32 (1963–2018), §37 (2172), §43.14 (2627–2634), §49.3 (3111–3113), §50.2 (3129–3142).
- **Problem:** Core Stage 5/paid launch includes Support Access Grant; source requires purpose/scope/expiry/approval/audit; yet detailed expiry/scope/revoke tests appear under Later expansion and no core lifecycle defines who requests/approves/revokes or how derived access is invalidated.
- **Impact:** Implicit/persistent support access to customer content/KYC or exports, especially via signed URL/job/cache after grant expiry; secret plaintext remains a risk surface.
- **Recommended resolution (not approved):** Define general Core SupportGrant state lifecycle and roles; scope each action/resource; enforce expiry/revocation at each access and downstream; keep workflow-specific debug policy Later; never allow plaintext secret view.
- **Affected documents:** Permission Review, Data Access, Security Gap, Decision Review, Test Plan.
- **Required test coverage:** Positive active narrow ticketed grant allows only scoped resource/action; negative no/wrong/expired/revoked/replayed grant, cross-tenant, wrong purpose, signed URL/job after revoke; audit all; secret plaintext always denied.
- **Approval requirement:** PO/security approval required for scope, approver model, duration, emergency/consent policy; no values invented.

### SEC-07 — High — Authorization-sensitive concurrency/TOCTOU is not explicitly tested in Core
- **Source reference:** Directive Phase 5; §§8.3 (515–523), 12.3 (835–841), 29.2 (1868–1882), §§43.14 (2627–2634), 50.2 (3129–3142), 50.4 (3156–3163).
- **Problem:** Quota concurrency and later concurrent approval tests exist, but no Core tests for permission check racing with membership revoke, grant expiry/revoke, team reassignment, resource disable, or simultaneous protected mutation.
- **Impact:** Stale permission/grant may authorize a request after revocation or duplicate sensitive effects.
- **Recommended resolution (not approved):** Decide atomicity/recheck/locking semantics for authorization-sensitive operations and add coordinated race tests; no timing policy invented.
- **Affected documents:** Permission Review, Data Access, Security Gap, Decision Review, Test Plan.
- **Required test coverage:** Positive while grant remains active; negative revoke/suspend/unassign/expire concurrent with read/inspect/export/publish/approve/execute; competing approvals/replay cannot cause duplicate effects; exact in-flight semantics need approval.
- **Approval requirement:** PO/security owner approval for intended race semantics; not for test mechanics.

### SEC-08 — Medium-High — Approval and separation-of-duties rules are not fully scoped or directly tested
- **Source reference:** §§1.4 (89–92), §23.4 (1625), §24.4 (1665), §37 (2182), §43.14 (2592–2593), §§46.2–46.5 (2872–2932), §50.2 (3136–3142), §52 (3190–3208).
- **Problem:** Core high-risk actions are “Based on policy”; proposed expansion rules define some High/Critical self-approval and AI self-approval restrictions, but eligible approvers/actions and Core/LATER boundary are incomplete. Tests list SoD generally without explicit self-approval, AI/model, stale approver or changed action tests.
- **Impact:** A requester/AI or unauthorized/expired approver can authorize own or altered sensitive action.
- **Recommended resolution (not approved):** PO define action/risk/approver/SoD/strong-auth/expiry policy by action; do not generalize the LATER `automation.execution.inspect_sensitive` deny-by-default recommendation (§43.14) into a universal Critical-action rule without PO decision; test state revalidation and audit.
- **Affected documents:** Permission Review, Data Access, Security Gap, Decision Review, Test Plan.
- **Required test coverage:** Positive distinct authorized approver; negative requester/self, AI/model, wrong role/scope, expired/revoked approver, duplicate/concurrent approve/reject, changed action/resource/context after approval.
- **Approval requirement:** PO approval required for risk tiers and approver/SoD rules; D-23 remains Proposed for AI tools.

### SEC-09 — Medium-High — Audit completeness is not mapped to all sensitive access decisions
- **Source reference:** §§25.1, 25.6 (1683–1688, 1738–1742), §14.3 (910), §29.2 (1868–1882), §37 (2172), §43.14 (2631–2634), §50.2 (3142).
- **Problem:** Audit fields/immutability are stated, but no Core test inventory confirms allowed/denied read/inspect/export, KYC view/download, support lifecycle, secret change/access, role changes and audit record protection; directive explicitly requires audit completeness.
- **Impact:** Inability to investigate access or prove control operation; secrets/PII may be exposed in diff; incomplete denial audit behavior.
- **Recommended resolution (not approved):** Build auditable-event catalog from approved permissions; define required actor/scope/action/resource/time/reason/ticket/approval/request fields and redact secrets; test immutable, access-scoped events.
- **Affected documents:** Architecture Review, Data Access, Permission Review, Security Gap, Decision Review, Test Plan.
- **Required test coverage:** Every sensitive allowed operation produces required immutable non-secret audit; denials logged according to approved policy; no secret/overbroad PII in diff; audit read/export itself scoped; alteration/deletion denied.
- **Approval requirement:** PO/security/privacy owner approval for retention and metadata; test trace does not approve policy.

### SEC-10 — Medium — Threat-to-control-to-test crosswalk is incomplete and Core/LATER tests are easy to conflate
- **Source reference:** §25.2 (1690–1712), §§29.2–29.4 (1868–1901), §§50.1–50.5 (3115–3175), §32 (1995–2020), §§51–53 (3177–3223).
- **Problem:** Threat catalogue spans Core and Later; there is no row-level map for every threat to test/owner/release gate. CSV formula injection and insider/overprivileged access lack explicit Core mandatory tests; workflow/connector SSRF/secret/approval tests are Later. Controls listed in source are not evidence tests run.
- **Impact:** An architectural safeguard may be mistaken for validated security; Later coverage may mask Core gaps.
- **Recommended resolution (not approved):** Create threat→scope (Core/Later)→control→positive/negative test→release gate/owner crosswalk; no risk accepted by implication.
- **Affected documents:** Architecture Review, Security Gap, Permission Review, Data Access, future Test Plan, Decision Review.
- **Required test coverage:** At minimum per applicable threat: broken tenant isolation, credential leakage, spoof/replay/duplicate, SSRF, malicious file, prompt injection, quota race, unauthorized support, CSV injection, insider privilege and noisy neighbor; expansion-only threats gated separately.
- **Approval requirement:** PO/security approval for residual risk acceptance or policy choices; routine test mapping needs no approval.

### SEC-11 — Medium — Cross-document consistency and rule-to-test proof are not yet possible
- **Source reference:** Directive Phase 6 §§109–123; Blueprint §§0, 23.4, 29, 39, 43.14, 50–53.
- **Problem:** At review start there were no standalone Domain/Permission/Data Access/Test artifacts. Core matrix (§23.4) and detailed Later matrix (§43.14) differ in scope/status and do not share stable rule IDs. Core requirements may be covered only by Later test cases if not tagged.
- **Impact:** Conflicting names/scopes/states or untested Core permissions can be carried into implementation.
- **Recommended resolution (not approved):** Maintain explicit limitation; after source review and PO decisions, cross-reference each approved rule to domain owner, permission, resource scope and test; rerun consistency review before baseline publication.
- **Affected documents:** All six review reports and future Domain/Permission/Data Access/Test baselines.
- **Required test coverage:** Positive consistency check confirms one shared vocabulary and test mapping; negative validation fails for unmapped approved rule, stale entity/key, scope/state mismatch, Core rule linked only to LATER test, or Proposed rule labeled approved.
- **Approval requirement:** PO owns any state change; a traceability review itself is not an approval.

## 4. Core vs Expansion Test Boundary

| Scope | Test evidence in Blueprint | Review disposition |
|---|---|---|
| Core §§1–41 / MVP and paid launch | §29.2 covers cross-tenant Bot read/update/delete, cross-tenant RAG, queue context, signature, duplicate event/payment, SSRF, malformed archive, Agent/AI collision, output leak, secret logs, quota race. §32 and Appendix A add release gates. | Useful but not exhaustive for access directives: add export/download, same-tenant resource scope, role escalation, KYC/sensitive fields, Support JIT lifecycle, approval SoD, authorization races and audit completeness. |
| Expansion §§42–53 / LATER | §50 tests event/outbox, durable run state, connectors/OAuth/SSRF, tool governance, cross-access, concurrent approval, Support JIT for workflow detail, noisy neighbor. | Must remain separate/gated. D-16..D-24 and D-26..D-28 remain Proposed; D-25 source status is Open and tracked as UNDER_REVIEW. Product Owner expansion approval is required; do not count as proof that Core tests pass. |

## 5. Required Permission→Test Coverage Contract

Once policy is approved, each normative permission rule must map to at least one positive and one negative test. Required classes:

1. Cross-tenant access and IDOR on every resource, including child/parent mismatch.
2. Privilege escalation: role assignment, platform-vs-tenant boundary, suspended/revoked membership.
3. Unauthorized export/download and sensitive field disclosure.
4. Expired/revoked/wrong-scope Support access grant and stale downstream access.
5. Resource-scope violation (Bot, Channel, Team, assignment, workflow/connection where LATER).
6. Concurrent authorization changes and duplicate side effects.
7. Approval separation-of-duties and stale/repeated approval.
8. Audit completeness, tamper resistance, redaction and scoped audit access.

Test cases in these reports are **required coverage proposals**, not test runs or proof of implementation security.

## 6. Overall Assessment

Security Architecture is directionally strong, but specification coverage is insufficient to close architecture review or claim release readiness. Critical/High gaps SEC-01–SEC-07 require PO policy decisions where rights/semantics are ambiguous, plus complete resource and test crosswalk. SEC-08–SEC-11 remain important before baseline/release. No implementation code was inspected; no runtime tests were executed; no residual risk is accepted by this report.

Related reports: [Architecture Review](ARCHITECTURE_REVIEW_REPORT.md), [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md), [Permission Review](PERMISSION_REVIEW_REPORT.md), [Data Access Review](DATA_ACCESS_REVIEW_REPORT.md), [Decision Review](DECISION_REVIEW_REPORT.md).

**Decision states used in this review:** `PROPOSED`, `UNDER_REVIEW`, `APPROVED`, `DEFERRED`, `REJECTED`; no item is marked approved by the reviewer.
