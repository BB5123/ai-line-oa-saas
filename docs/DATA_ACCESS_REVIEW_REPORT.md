# Data Access Review Report — Phase 4

> **สถานะ:** Review artifact only — ตารางด้านล่างบันทึก evidence/uncertainty จาก proposal ไม่ได้อนุมัติ grants และไม่ใช่ access baseline.  
> **Source:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md), §§3–4, 8, 14, 22–26, 29, 37, 43.14, 49–50.  
> **Expansion status:** §§42–53 เป็น Proposed/LATER; D-16..D-24 และ D-26..D-28 เป็น Proposed; D-25 แสดง source status เป็น Open และรายงานนี้ track เป็น UNDER_REVIEW pending PO normalization. ห้ามใช้ permission table ของ expansion เป็น Core permission.

## 1. Method and Legend

Access review ครอบคลุม Read, Create, Update, Delete, Publish, Execute, Export, Approve และ Inspect Sensitive Data ตาม directive. แยก tenant actor, platform actor และ LINE End User; พิจารณา nested scope (tenant/Bot/Channel/team/assignment), state, entitlement, sensitive field, support grant และ audit.

**Legend — source evidence, NOT authorization:**
- `Indicated` = role description/high-level matrix แนะนำสิทธิ์ แต่ไม่ใช่ approved grant.
- `Scoped` = source ระบุ scope แต่ resolver/rules ยังขาด.
- `No` = matrix ระบุ No (ยังต้อง PO confirm หากกลายเป็น baseline).
- `JIT` = support principle มี แต่ grant lifecycle ไม่ครบ.
- `?` = ไม่กำหนดชัด/ambiguous.
- `—` = action ไม่ได้ระบุ.
- `LATER/PROPOSED` = §43.14 guidance only, not current Core permission.

Every real request still requires server-resolved tenant/membership, resource relationship check, backend/object policy, entitlement and state guard as applicable (§8.1–8.2, §23.1, §24.4). No user or staff role receives cross-tenant rights by inference. `Inspect Sensitive` is distinct from ordinary view; credentials plaintext remains prohibited to customer UI/support (§25.4, §43.14, §49.3).

## 2. Resource/Action Access Matrix (Evidence Map; no grant decisions)

This matrix has one cell for each of the nine requested actions. `N/A` means the action is not applicable as written for that resource; `?` means unresolved, not denied.

### 2.1 Core resources

| Resource (owner per proposal) | Actors named in source | Read | Create | Update | Delete | Publish | Execute | Export | Approve | Inspect Sensitive | Source / unresolved items |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Tenant/workspace profile/settings (Tenant & Organization) | Owner, Admin; Platform roles | Owner indicated; Admin ?; Platform by separate scope ? | Owner creates tenant (§23.3); others ? | Owner/Admin? | ? | N/A | N/A | ? | ? | ? | §§3.1, 3.2, 23.3. No workspace settings/action matrix. |
| Memberships, invitations, roles (Identity & Access) | Owner, Admin, platform staff | Owner/Admin? | Invite endpoint; who may invite not explicit | Manage Members: Owner Yes; Admin Restricted | ? | N/A | N/A | ? | Approval/SoD ? | Role data ? | §23.4 “Manage Members”; D-08; role cardinality unresolved. |
| LINE Channel metadata/health (LINE Integration) | Owner/Admin, Bot Manager, Platform Ops/Support | Owner/Admin indicated; Ops health metadata; others ? | Connect: Owner Yes/Admin configurable | Configurable; rotate rights ? | Disconnect: Owner Yes/Admin configurable | N/A | Provision/test per grant ? | N/A | N/A | Secret plaintext prohibited | §§3, 9, 23.4, 25.4. Channel transfer, connect/revoke/rotation roles unresolved. |
| LINE credential/token (LINE Integration) | Customer tenant, runtime service, platform staff | No plaintext to UI; runtime scoped service | Submit credential via HTTPS (actor scope needs confirm) | Rotate/revoke roles ?; runtime rotation | Delete/cleanup ? | N/A | Runtime use for Messaging API | N/A | N/A | Plaintext inspect denied to Support/UI | §§9.2–9.4, 19.5, 25.4–25.5, 37.9. Channel credential secret vs token separated. |
| Bot/config/persona/published version (Bot Management) | Owner/Admin/Bot Manager/Viewer/Agent | Owner/Admin indicated; Manager scoped; Viewer ? | Owner/Admin Yes; Manager scoped? | Owner/Admin Yes; Manager scoped? | Full CRUD listed but delete grant ? | Owner/Admin Yes; Manager scoped (§23.4) | Runtime uses published config; manual action ? | N/A | Publish approval ? | Prompt/config details sensitive scope ? | §§11, 23.4; require immutable version/runtime draft isolation. |
| Knowledge Base/source/document/version/chunk (Knowledge Base) | Owner/Admin/Bot Manager/Viewer/Platform Ops | Owner/Admin indicated; Manager scoped; Viewer read-only if allowed | Manage/upload indicated | Manage/reprocess ? | Delete endpoint exists; grant ? | Promote ready version is system action; manual publish ? | Ingest/reprocess is execution action; permission ? | Export/download ? | ? | Raw docs inspect by Support ? | §§15–18, 23.4, 27. No KB↔Bot scope decision; no source content support grant contract. |
| Conversation/session/message/attachment/internal note (Conversation/Handover) | Owner/Admin/Bot Manager/Agent/Viewer/Platform Support/LINE End User | Owner/Admin; Agent Assigned/Team; Viewer optional; Manager optional | End user sends inbound; Agent reply/note by scope ? | Assignment/handover/pause/resume/resolve by role matrix? | Retention/deletion policy unresolved | N/A | Human reply/AI send; Agent assigned/team; AI state guard | Message/conversation export ? | ? | Citation/AI detail by permission; raw PII ? | §§12–14, 23.4, 26. Need separate content vs metadata, conversation scope. |
| Contacts/profiles/leads/tags/notes/activities (CRM-lite) | Owner/Admin/Bot Manager/Agent/Viewer | Role-specific access mostly ? | AI lead extraction/validation is a recommended flow (§14.2), not an approved permission rule; staff create rights ? | Assignment/status/note/tag rights ? | Deletion/retention ? | N/A | AI lead candidate is a recommended server-side flow (§14.2), not an approved grant | Export Owner/Admin Yes; Manager Scoped; Agent Permission-based; Viewer No | Approval for sensitive export ? | PII/sensitive fields ? | §§14, 23.4, 25–26. Export safeguards specified but policy matrix absent. |
| Subscription/plan/entitlement (Subscription) | Owner/Admin, Platform Finance | Owner/Admin?; Usage roles partly specified | Subscription creation via checkout? | Owner manage; Admin optional; Finance scope | Cancel/downgrade per policy | Plan authoring by platform? | Entitlement check (system) | Invoice export/download ? | Payment/refund approval ? | Billing PII/payment data ? | §§5, 23.4; D-05..07, D-14..15 open. |
| Invoice/payment/refund/tax docs (Billing) | Owner, Finance, Platform Finance, Gateway callback | Tenant rights ?; Platform Finance “billing scope” | Payment/checkout; callback system | Payment status server-only; refund rights ? | Financial records retention | N/A | Payment callback/reconciliation | Invoice/customer data export ? | Refund SoD ? | Payment secrets not exposed | §§5.7, 23.3–23.4, 25.2; no full platform matrix. |
| Usage ledger/cost/provider data (Usage Metering/AI) | Owner/Admin/Bot Manager/Viewer/Platform Ops/Finance | Owner/Admin Yes; Manager Optional; Viewer read-only; platform aggregate/detail ? | System append-only | No direct edit (ledger append-only); adjustment rules ? | No edit/delete except policy? | N/A | System usage commit | Usage export ? | Adjustment approval ? | Provider credentials never inspect plaintext | §§19, 21, 23.4; actual costs and customer billable separate. |
| KYC case/documents/reviews (Compliance) | Tenant, Platform Operations/reviewer/Support | Tenant visibility/submission rights ?; authorized reviewer ? | Submit per policy ? | Review/update by authorized staff ? | Retention/deletion per law, unresolved | N/A | KYC verification action | KYC export/download ? | ? | Sensitive inspect/download restricted/audited; roles unknown | §§4.2, 25.5, 26.5. D-11/12 open; no reviewer catalog. |
| Legal acceptance/privacy requests/audit logs (Compliance/Audit) | User/Tenant Owner, Platform Security/Ops | Own acceptance/request ?; audit read roles ? | Acceptance/request creation | Request state update ? | Retention/immutability; deletion exceptions ? | Legal document/version publish role ? | Data export/delete request execution | Data export request vs actual export unclear | Consent/exception approval ? | Sensitive audit/PII access ? | §§22.1, 25.6, 26.3–26.4; ownership/access/retention not complete. |
| Exports/temporary files/signed URLs (originating domain + storage) | Authorized requester, worker, download actor, support | Source permissions should apply; exact policy ? | Create from approved resource/action ? | Cancel/revoke? | TTL cleanup/deletion | N/A | Export worker re-authorizes? | This is itself Export action; resource/field scope ? | Sensitive export approval ? | File may contain PII; inspect role ? | §§8.1, 14.3, 25.5, 27. Require separate generation and download checks. |
| Audit logs/security events (Compliance/Audit) | Platform/tenant roles ? | Read grants not fully mapped; immutable | System write | No tamper (proposed) | retention/exception unresolved | N/A | Search/export action ? | Export permission ? | N/A | Audit detail may contain PII; inspect ? | §§25.6, 26.3, 43.14. Do not allow unscoped log search. |

### 2.2 Expansion resources — not Core authorization grants

| Resource | Source-stated actor model | Scope/actions | Status / guard |
|---|---|---|---|
| Workflow Definition/Published Version | Owner/Admin; Bot Manager scoped; Agent deny/read-only by grant; platform metadata-only | View/create/update/delete draft/validate/publish/pause/archive/trigger manage | §43.14 proposed keys; enforce resource scope; D-16–20 Proposed. |
| Workflow Run/Step/checkpoint/raw payload | Owner/Admin operate; Bot Manager scoped; Agent/Viewer sanitized optional; raw payload JIT; Platform metadata or JIT support | view/retry/resume/replay/cancel/inspect_sensitive | §43.14; retry/replay distinct; never show secrets; D-18/20 Proposed. |
| Approval (automation/tool) | Assigned approver/Owner/Admin per policy; requester cannot approve own High/Critical | view/approve/reject | §43.14 and §§46–50 proposed; no complete Core approval policy. |
| Connector Catalog/Connection/OAuth/Webhook | Owner/Admin; Manager assigned connection view/test; Platform catalog governance | view/create/authorize/test/revoke/manage delivery/redeliver | §43.14; tenant connection; runtime reauth; D-21/22 Proposed. |
| AI Tool Registry/Invocation/Policy | Platform owns catalog; Tenant Owner/Admin can adjust within platform ceiling; runtime authorizes | view/manage tenant policy/invoke/approve | §§46, 49; platform-owned allowlist; D-23 Proposed. |
| Automation usage/Run cost | Owner/Admin/Analyst if granted; platform aggregate; tenant detail support grant | view/export/reconcile/adjust | §43.14 and §47; D-24 is Proposed and D-25 source status is Open (tracked UNDER_REVIEW pending PO normalization); no meter/pricing assumed. |

## 3. Resource Scope and Platform Support Review

1. **Tenant boundary:** Tenant ID comes from authenticated membership/server context, not body/query; resource relationships must be checked. Queue jobs re-check scope; cache/vector/object/export scopes must be maintained (§8.1, §§22.2, 23.1).
2. **Nested resource:** Tenant plus Bot/Channel/KB/Session/Team/Assignment must be validated for every access. UUID is not authorization (§8.4). Blueprint does not enumerate each parent chain/constraint consistently (§22.1–22.3).
3. **Platform access:** `Platform Operations`, `Finance`, `Support`, `Super Admin` must be separate from tenant roles. §23.4 has no platform matrix. Platform Support has no implicit cross-tenant data access; JIT requires purpose/ticket/resource scope/expiry/approval/audit; secrets plaintext remain inaccessible (§3.1, §25.2, §43.14, §49.3).
4. **Sensitive resources:** KYC is separated from Knowledge storage/permission; credential secrets are vault/server only; personal/sensitive/business-confidential classes need action/field access maps (§25–26). Owner status is not permission to read secret plaintext.
5. **Exports:** Lead export must select authorized fields, log access, expire files, check download permission, exclude sensitive data by default and escape CSV formulas (§14.3). Exact role, row/field scope, approval exception, file retrieval and revocation policy remain unresolved.
6. **Approval and SoD:** High/Critical self-approval separation is stated for automation approvals in §43.14; §37.23 separately proposes approval for high-risk or irreversible actions according to policy. Core approvals (support grants, KYC, refund, member/role, export/deletion, credentials) are not specified. No self-approval rule may be broadened beyond source scope without PO.

## 4. Findings

### DATA-01 — Resource ownership and parent/tenant relationship inventory is incomplete
- **Severity:** Critical
- **Source:** §§8.1–8.3, 22.1–22.4, 29.2, 37; lines 493–523, 1281–1499, 1868–1882, 2160–2174.
- **Problem:** Strong tenant isolation principle is not mapped to every core resource/parent chain or API/job/storage path. Some core records and relationships lack explicit tenant/bot/channel/team parent integrity; expansion entities alone get a blanket tenant ownership rule.
- **Impact:** Nested-ID IDOR, inconsistent tenant filters, orphan/mismatched records and leakage across RAG/jobs/storage/exports.
- **Recommended resolution (not approved):** Inventory every resource with owner, tenant provenance, parent chain, scope attributes, allowed actor, actions and integrity constraint; use server-side relationship checks, with optional RLS separately reviewed.
- **Affected docs:** Data Access, Domain Architecture, Permission Review, Security Gap Analysis, future Test Plan.
- **Required tests:** Cross-tenant read/create/update/delete/publish/execute/export/download for all resources; mismatched parent IDs and altered/missing context denied; queue/cache/vector/object/signed URL routes verify same scope; database relationship integrity rejects cross-tenant links.
- **Approval requirement:** PO only if product ownership/access exceptions change; enforcing existing isolation principle needs no policy expansion.

### DATA-02 — Intra-tenant Bot, Channel, Team and Assignment scope unresolved
- **Severity:** High
- **Source:** §§3.1, 8.1, 11, 12–14, 23.4, 43.14; lines 154–157, 495–504, 731–774, 829–913, 1613–1623, 2616–2634.
- **Problem:** Bot Manager “assigned Bot”, Agent “Assigned/Team”, Viewer optional/read-only, but no scope source, inheritance, transition, or list/search/export semantics; KB and channel binding also underdetermined.
- **Impact:** Same-tenant IDOR and list/export leakage; access not revoked correctly after reassignment.
- **Recommended resolution (not approved):** Define per-resource scope selector (tenant/Bot/Channel/team/assigned record/grant), enforcement for collection and direct object access, and behavior on reassignment/revocation.
- **Affected docs:** Data Access, Permission Review, Domain Architecture, Security Gap, Decision Review.
- **Required tests:** Wrong Bot/team/assignment denial; reassignment removes old access; list/search/count/export match object policy; channel/bot/KB mismatch rejected.
- **Approval requirement:** PO approval required for product meaning of Team/Assigned and corpus sharing.

### DATA-03 — Export and download are not specified as separate guarded actions
- **Severity:** High
- **Source:** §§8.1, 14.3, 22.5, 23.4, 25.5, 27, 29.2; lines 501–504, 908–913, 1501–1510, 1619, 1730–1736, 1797–1822, 1868–1882.
- **Problem:** Safeguards are stated but role/field/row scope, async worker authorization, download principal, expiry/revocation, sensitive exceptions and all resource types are incomplete.
- **Impact:** Bulk exfiltration, reusable link, export after grant/membership revoke, CSV formula execution.
- **Recommended resolution (not approved):** Treat generation and download as separate authorization decisions; bind file to scope/principal/expiry and recheck before delivery; apply source permission and field-level filter; audit generation/download and securely clean up.
- **Affected docs:** Data Access, Permission Review, Security Gap, Decision Review, Test Plan.
- **Required tests:** Positive authorized field-scoped export; negative wrong tenant/Bot/team/field; expired/revoked/forwarded URL denial; direct object download denial; no download after membership/support revocation; formula cells escaped; audit generated/downloaded.
- **Approval requirement:** PO approval required for export roles, data class/field exposure and sensitive export approval.

### DATA-04 — Platform staff and Support data paths lack resource-level matrix
- **Severity:** High
- **Source:** §§3.1, 4.2, 22.1, 25.2, 26.5, 31–32, 37, 43.14, 49.3; lines 145–157, 204–218, 1327–1329, 1703, 1787, 1963–2018, 2172, 2627–2634, 3111–3113.
- **Problem:** Platform roles differ by job but no action-specific tenant/content/metadata matrix exists; Support JIT lifecycle/revocation/approval/SoD is not fully defined. Core launch includes Support Grant but detailed tests primarily appear in LATER section.
- **Impact:** Implicit privileged access, stale grant through secondary channels, overexposure of KYC/conversation/export data.
- **Recommended resolution (not approved):** Define independent platform permission matrix and SupportGrant lifecycle, including metadata/content distinction and revocation propagation; do not make Secret plaintext inspectable.
- **Affected docs:** Data Access, Permission Review, Security Gap, Decision Review.
- **Required tests:** Active narrow grant positive; absent/expired/revoked/wrong-resource grants fail; queued job and download fail after revoke; support cannot inspect secret plaintext; Finance/Operations/Super Admin tested against non-granted resources; audit all sensitive actions.
- **Approval requirement:** PO/security approval required for platform scopes, support purposes/approvals/expiry/emergency rules.

### DATA-05 — KYC, PII, messages and audit fields do not have actor × field × action access rules
- **Severity:** High
- **Source:** §§14, 22.1, 25.4–25.6, 26, 29.2; lines 890–913, 1287–1329, 1718–1789, 1868–1882.
- **Problem:** Data classes, KYC separation and privacy principles exist but there is no complete role/field matrix for view/search/download/export/inspect; retention/deletion and reviewer roles remain decisions.
- **Impact:** Excess collection/disclosure, inability to honor data subject requests, unlogged sensitive access.
- **Recommended resolution (not approved):** Define data inventory and resource/field-level access by actor/action/purpose; mark legal interpretation/retention for counsel; separate metadata from sensitive content and record audit requirement.
- **Affected docs:** Data Access, Permission Review, Security Gap, Decision Review.
- **Required tests:** KYC view/download denied to unauthorized roles; PII masking; no sensitive content in logs/prompts/errors; field-level exports; scoped audit read; retention/deletion/backup restoration behavior.
- **Approval requirement:** PO and qualified privacy/legal review required; no durations or legal basis invented.

### DATA-06 — Read/list/search and Export/Inspect equivalence is not explicit
- **Severity:** Medium-High
- **Source:** §§8.1, 14.3, 23.1, 23.4; lines 493–504, 908–913, 1516–1529, 1607–1628.
- **Problem:** Same permission as screen is mentioned for export, but list/search/count/filters, bulk action, download, sensitive inspect and API pagination are not uniformly tied to the same resource scope. A user may infer existence via counts/search even if detail read denies.
- **Impact:** Metadata inference, bulk enumeration, bypass through search or aggregate APIs.
- **Recommended resolution (not approved):** Specify a single resource-scope policy applied to direct reads, collection queries, search, counts, aggregates, exports, downloads and background jobs; explicitly distinguish aggregate-safe fields if desired via PO decision.
- **Affected docs:** Data Access, Permission Review, Security Gap, future Test Plan.
- **Required tests:** Same-tenant unassigned record excluded from list/search/count/export; guessed object IDs denied; filters do not reveal hidden records; pagination cursors cannot cross tenant/scope.
- **Approval requirement:** PO approval for aggregate exceptions or broader analytics visibility.

### DATA-07 — Approval/access review and audit completeness are not traceable for every sensitive action
- **Severity:** High
- **Source:** §§25.6, 29.2, 37, 43.14, 46, 49–50; lines 1738–1742, 1868–1882, 2156–2184, 2592–2634, 2872–2932, 3105–3142.
- **Problem:** Audit fields and several LATER approval rules are stated, but no Core access-operation inventory maps read/inspect/export/KYC/credential/support/permission changes to approver, actor fields, reason, redaction and audit tests.
- **Impact:** Cannot reconstruct who accessed sensitive data or prove approval and denial behavior; secrets may appear in audit diff.
- **Recommended resolution (not approved):** Build auditable-action register from approved permission matrix and require an access decision/event trace with non-secret actor, scope, resource, time, reason/ticket and request IDs per policy.
- **Affected docs:** Data Access, Permission Review, Security Gap, Decision Review, Test Plan.
- **Required tests:** Allowed and denied sensitive operations produce policy-required audit; no secret/overbroad PII in diff; immutable audit; audit reads are scoped; concurrent approve/inspect changes maintain event ordering.
- **Approval requirement:** PO/security/privacy owner approval for audit metadata/retention and approval policy.

### DATA-08 — Approved-baseline consistency remains unverified
- **Severity:** Medium
- **Source:** Directive Phase 6; Blueprint §§0, 23.4, 39, 43.14, 50–53; workspace docs status at review start.
- **Problem:** No approved Domain Architecture, Permission Catalog, Data Access Matrix or Test Plan existed to compare. The six review artifacts have been cross-checked, but Core high-level matrix and LATER detailed matrix use different scope/status and no common rule IDs.
- **Impact:** Conflicting entity names, owners, scopes, lifecycle states and Core/LATER test coverage could reach implementation.
- **Recommended resolution (not approved):** Keep this explicitly as a limitation; after PO decisions, create versioned baseline crosswalk linking each approved rule to domain owner, permission, resource scope and positive/negative test, then perform a final consistency check. This phase's reports are not the final baselines.
- **Affected docs:** All six review reports and future baseline/Test Plan docs.
- **Required tests:** Automated/document review checks reject missing permission→test trace, name/scope mismatch, Core requirement covered only by LATER test, or Proposed decision presented as approved.
- **Approval requirement:** PO approval needed for policy states; producing traceability crosswalk is not itself approval.

## 5. Required Test-Traceability Rule

After and only after PO approves policies, each normative permission rule must receive a stable rule ID and link to:

`actor/principal → permission key → resource owner + parent scope → action → state/entitlement guard → sensitive-data class → audit/approval requirement → positive test → negative test → release gate`.

Negative tests must cover at least: cross-tenant IDs; same-tenant wrong Bot/team/assignment; privilege escalation; unauthorized export/download; sensitive-data/secret disclosure; absent/expired/revoked Support grant; resource scope mismatch; concurrent membership/grant/assignment/approval change; approval self-dealing; audit completeness/tampering. The current Blueprint lists many security tests (§29.2) and LATER automation tests (§50), but does not yet provide a complete Core mapping. No test execution is claimed.

## 6. Cross-Document Status

**Approved-baseline consistency not verified:** At time of review there were no approved standalone Domain, Permission Catalog, Access Matrix or Test Plan to compare. The six review artifacts have been cross-checked, but that does not establish consistency of future approved baselines. This report records conflicts/unknowns against the source; it does not create an approved policy. See [Architecture Review](ARCHITECTURE_REVIEW_REPORT.md), [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md), [Permission Review](PERMISSION_REVIEW_REPORT.md), [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md), [Decision Review](DECISION_REVIEW_REPORT.md).

**Unresolved for PO:** D-08 tenant roles; export data/roles; KYC reviewer scope; Platform Staff separation; Support JIT issuance/approval/expiry; assigned/team scope; privacy/legal retention; any sensitive-action approval. D-16–D-24 and D-26–D-28 remain Proposed; D-25 source status is Open and is tracked as UNDER_REVIEW pending PO normalization. These decisions are unapproved; customer-facing automation/integration remains LATER. D-17's internal reliability outbox may be needed in Core (§32/§33.1), while the full expansion event contract and customer automation require a separate gate.

---

**No grants were approved in this review.** Governance states are limited to `PROPOSED`, `UNDER_REVIEW`, `APPROVED`, `DEFERRED`, `REJECTED`; state changes belong to the Product Owner.
