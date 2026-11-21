# Domain Architecture Review — AI LINE OA SaaS

> **สถานะ:** Architecture Review artifact เท่านั้น — ไม่ใช่ Domain Baseline/ERD approval  
> **Source:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md); section/line references อิงไฟล์ที่ทบทวน  
> **Scope:** §§1–8, 9–22, 25–39, §§42–53 (LATER only), Appendices A–C  
> **Verification companion:** [Domain Architecture Verification](DOMAIN_ARCHITECTURE_VERIFICATION.md)

## 1. Executive Assessment

Blueprint แยก bounded contexts และระบุ invariants สำคัญได้ดีในระดับ proposal; อย่างไรก็ดี การระบุเป็น module/entity list ยังไม่เท่ากับ domain model ที่ implement ได้. Ownership, aggregate boundaries, relationships/cardinalities, command ownership, event contracts, and authoritative state-transition rules ต้องทำให้ชัดก่อนออก baseline. ห้ามนำข้อเสนอ Automation/Integration ไปเป็น Core/MVP requirement.

สถานะข้อเสนอในเอกสารนี้ **PROPOSED** เว้นแต่จะระบุเป็น unresolved; ไม่ได้อนุมัติ module, entity หรือ scope ใหม่.

## 2. Context Map (Review Interpretation; Not Approved)

| Context | Candidate ownership in Blueprint | Primary relationships/dependencies | Scope |
|---|---|---|---|
| Identity & Access | users, sessions, memberships, roles/permissions | Tenant membership; API authorization | Core |
| Tenant & Organization | tenant profile/settings, business profile | Owns customer resources via tenant boundary | Core |
| LINE Integration | channel metadata/credentials, webhook ingress/events, outbound | Bindings to Bot; Conversation events | Core |
| Bot Management | bots, persona/config versions, publish events | Channel binding; Knowledge binding; AI policy | Core |
| Conversation | sessions/messages/attachments/idempotency | LINE channel + bot + channel-scoped end user | Core |
| Human Handover | assignment, state, internal notes | Conversation state + staff/team | Core (inbox detailed capabilities P1) |
| Knowledge Base & RAG | source/document/version/chunk/embedding profile | Tenant/Knowledge Base/Bot corpus | Core |
| AI Platform | provider/model/credential/routing/safety/call records | Called by Conversation/RAG; cost & policy | Core |
| CRM-lite | contacts/leads/tags/notes/activities/export | Tenant, Channel, source Conversation | Core-limited |
| Subscription & Billing | plans, entitlements, subscription, invoice/payment | Tenant; Usage Metering | Core/paid launch gate |
| Usage Metering | append-only ledger/reservation/cost aggregate | Tenant + usage period + source resource | Core |
| Notifications | templates, preferences, deliveries | Tenant/user/subscription events | Core |
| Compliance & Audit | legal documents/acceptance, privacy requests, audit | Actor/resource; retention/deletion | Core/paid launch gate |
| Platform Operations | incidents, support access grants, health | Platform roles; tenant support through grant | Core operations |
| Event Platform | registry, outbox, delivery | Domain events between modules | internal outbox for reliability may be used in MVP where needed; customer-facing event registry/center remains LATER/proposed; exact boundary unresolved |
| Automation | workflow/version/trigger/run/step/checkpoint/approval | Events, subscription, integration, tool governance | LATER; D-16..D-24 and D-26..D-28 are Proposed; D-25 source state is Open and tracked UNDER_REVIEW pending PO normalization |
| Integration | connector catalog/version, tenant connection/OAuth/webhook | Automation/AI tool; credential vault | LATER; D-16..D-24 and D-26..D-28 are Proposed; D-25 source state is Open and tracked UNDER_REVIEW pending PO normalization |
| AI Tool Governance | tool catalog/version/invocation/approval | AI gateway, integration, domain application services | Proposed/LATER governed tool execution; source labels knowledge.search and conversation.request_handover as core capabilities, but internal application-service calls vs model-proposed tool execution need clarification |

**Dependency direction proposed in §§7.2–7.3:** cross-module calls through application services/domain interfaces; reliable asynchronous cross-module propagation by event/outbox. Business facts stay owned by their domain; Automation must not own LINE messages, contacts, invoice/payment, or credentials (§43.1).

## 3. Candidate Resource Ownership / Relationship Review

| Resource / aggregate candidate | Owner indicated by source | Relationships stated | Review status / gap |
|---|---|---|---|
| Tenant / Membership | Tenant & Identity | User↔Tenant via membership; unique `(tenant_id,user_id)` (§22.2) | Role mapping varies (`role_id` or `membership_roles`); multi-role/custom-role semantics unresolved. |
| LINE Channel | LINE Integration; tenant-owned | Tenant has channels; Channel has one webhook URL (§9); `channel_id` is unique within the system (§22.2); Channel↔Bot via binding in ERD | Uniqueness is specified, but ownership transfer/reconnect/reassignment lifecycle and cardinality of bots per channel/binding remain undefined. |
| Bot | Bot Management; tenant-owned | Bot has config/persona versions, binding(s), corpus; conversation uses bot | ERD allows multiple bindings but actual allowed cardinality and effective configuration resolution are not specified. |
| Bot Config/Persona Version | Bot Management | Published version immutable, runtime reads published; rollback to validated version (§11.3) | Draft/config/persona version relationship, status and concurrent publish semantics under-specified. |
| Conversation Session | Conversation | Tenant + bot + channel + channel-scoped line_user_id; messages; assignment; status/mode separated | Open-session uniqueness rule mentioned but key conditions/races and multiple bot/channel cases undefined. Status and handover diagrams use overlapping labels. |
| Message / Outbound Attempt | Conversation/LINE boundary | Session contains messages; sender type/direction; attempt/delivery | Message vs event vs outbound attempt ownership and deletion/retention behavior unclear. |
| Contact/Profile | CRM-lite | Contacts separated by Channel; profile from user input or authorized API | Contact identity across channels intentionally limited but merge/dedupe/cardinality not specified. |
| Lead | CRM-lite | Tenant-owned, source conversation; tags/notes/assignment/activity | Consent and source data ownership are recommendations; create/update/archive/convert lifecycle not defined. |
| Knowledge Base/Source/Document/Version | Knowledge Base | Tenant owns KB; KB contains documents; document versions chunks | KB-to-Bot cardinality and authorization inheritance must be fixed; catalogue says source and document, ERD omits source relationship. |
| Chunk/Embedding | Knowledge Base/RAG | Version contains chunks; profile creates embeddings; tenant/bot filters | `knowledge_chunks` allows `bot_id` OR `knowledge_base_id`; authoritative owner and uniqueness constraints not fully explicit. |
| AI Provider/Model/Credential/Price | AI Platform / Platform-scoped candidates | Routing uses catalog; credentials may be platform or customer BYOK/hybrid | D-04 unresolved; tenant credential ownership/inspect/manage and billing attribution depend on decision. |
| Subscription/Plan/Invoice/Payment | Subscription/Billing | Tenant subscription, versioned plans, usage periods; payment events | Subscription cardinality per tenant, concurrent subscription behavior, state transitions and invoice/payment/refund relationships not fully specified. D-05/07 unresolved. |
| Usage Ledger | Usage Metering | Tenant/period/resource/source/idempotency; append-only | Event taxonomy contains billable and actual provider cost; exact ledger authority/correction/reversal semantics and period rollover need approved rules. |
| KYC Case/Documents/Review | Compliance | Business profile; KYC separated storage, audited access | Reviewer separation, status lifecycle, retention/legal basis and required evidence unresolved (D-11/12). |
| Audit/Privacy Request | Compliance/Audit | Actor/scope/action/resource/time/reason/approval | Immutability, access to audit, deletion linkage, and privacy request states/SLAs unresolved. |
| Support Access Grant | Platform Operations | JIT with purpose/ticket/resource scope/expiry/approval | Grant requester/approver/fulfiller, eligible support roles, self-approval, emergency/break-glass path and revocation semantics not complete. |
| Workflow & Version | Automation (LATER) | Tenant-owned; immutable published version; trigger/run pins version | Entity catalogue duplicates triggers; relationship between graph snapshot and separate nodes/edges plus workflow draft not fully normalized. D-16–20. |
| Run/Step/Checkpoint/Lease | Automation (LATER) | Run references workflow version; steps/checkpoints/leases; durable recovery | State transitions are proposed but exact atomic transition and cancellation semantics/ownership of snapshots need implementation contract. |
| Trigger/Delivery/Event/Outbox | Event Platform/Automation (LATER except core outbox) | Outbox at-least-once; trigger delivery dedup; run dispatch | Core domain events vs customer-editable triggers distinction and MVP boundary require explicit decision. |
| Connector Catalog/Connection/Credential | Integration (LATER) | Platform catalog, tenant connection and vault reference | Connector publisher/admin lifecycle, connection sharing/assignment, OAuth owner and consent scope need review. |
| AI Tool/Invocation/Approval | AI Tool Governance (LATER) | Platform allowlist; invocation re-authorized; approval by policy | Catalog says approval possibly shared with automation approvals; common contract and separation-of-duties unresolved. |

## 4. Lifecycle and Invariant Review

### 4.1 Lifecycle coverage in Blueprint

- Subscription states and sample transitions: §5.5. It says “สถานะ Subscription” but does not define full legal transition matrix, transitions from canceled/expired/suspended to each state, concurrency, who can trigger them, or timing semantics.
- LINE connection: `draft → credentials_submitted → verifying → provisioning → webhook_pending → testing → connected/degraded/disconnected` (§9.5). Failure/retry/removal/revoke states and compensation when provisioning partially fails are incomplete.
- Document: statuses `pending` through `ready/failed/deleting/deleted/cancelled`; last successful version retained on reprocess (§15.2, §18). Cancel/delete races and retry transitions not fully explicit.
- Conversation: statuses `open/waiting_for_agent/assigned/human_active/resolved/closed` + modes `ai/human/hybrid` (§12.2); handover diagram uses `ai_active/waiting_for_agent/human_active/resolved` (§13.2). No authoritative mapping or guards for reassignment, reopen, close, expiry, simultaneous customer/agent action.
- Bot publishing: draft then immutable `bot_config_version`; runtime reads published, rollback to validated version (§11.3). No publish concurrency/authorization lifecycle.
- Workflow (LATER): definition, run, and step states are enumerated (§43.8), with retry/resume/replay semantics (§43.9); exact cross-state guard matrix and transactional invariants still need contract and D-18/D-20 approval.
- OAuth connection (LATER): lifecycle listed (§45.4); details for revoked/expired/error transitions and connector/version migration unresolved.

### 4.2 Domain invariants (source-derived requirements vs proposed rules)

| Invariant | Source trace | Classification |
|---|---|---|
| Tenant scope resolved server-side, relationship checks on every customer resource | §§8.1–8.2, 23.1, 37.1 | Explicit normative proposal / must test |
| LINE webhook raw body signature verification precedes processing; duplicate delivery idempotent | §§10.1–10.3, 37.3–4 | Explicit normative proposal |
| AI cannot send while human mode active; re-check before outbound | §§12.1, 12.3, 13.4, 37.5 | Explicit normative proposal |
| RAG filters tenant and bot in same query; embedding profiles isolated | §§17.2–17.4, 37.2, 37.8 | Explicit normative proposal |
| Secrets are server-side; no plaintext secret to customer UI/log | §§9.3–9.4, 19.5, 24.4, 37.9 | Explicit normative proposal |
| Usage ledger append-only; reserve/commit idempotently; provider cost distinct | §§5.4, 21, 37.10 | Proposed rule; exact billable unit remains D-06 and plan/pricing decisions |
| Downgrade does not automatically delete customer data | §§5.6, 37.11 | Explicit proposal; behavior over entitlement still needs PO decision |
| KYC separated from knowledge storage/permission | §§25.5, 37.12 | Explicit normative proposal; retention and reviewer scope unresolved |
| Support access is scoped, purpose-bound, expiring, audited | §§25.2, 37.13, 43.14, 49.3 | Explicit proposal; grant lifecycle unresolved |
| Published Bot/Workflow version immutable; runs pin version | §§11.3, 22.2, 43.8, 44 | Core bot invariant; Workflow is LATER / D-18 proposed |
| External side effects require idempotency or disallow automatic retry | §§37.18, 43.9, 46 | LATER proposal; D-20 proposed |
| No arbitrary code/raw SQL/shell or direct DB access | §§2.2, 37.24, 43.4, 46 | Core non-goal and LATER guardrail |

## 5. Domain Findings

Each resolution below is a **recommendation only**. Test cases are target requirements, not tests already run.

### DOM-01 — Core domain authorization/resource ownership is not canonical
- **Severity:** Critical
- **Source:** §§3, 7.3, 8.1–8.2, 22.1–22.3, 23.4; lines 143–170, 468–528, 1281–1484, 1607–1628.
- **Problem:** Modules/entities are named but ownership and authoritative relationships are incomplete; channel/bot/knowledge/contact/session nesting allows ambiguous policy scope.
- **Impact:** Cross-tenant access, IDOR, inconsistent aggregate ownership, and inconsistent API/service enforcement.
- **Recommendation:** PO-approved ownership/cardinality table and aggregate boundaries; every resource explicitly tenant-owned or platform-owned; require composite tenant/resource foreign-key/policy contract and canonical relationships. Do not infer permission from opaque UUID.
- **Affected docs:** Architecture Review, Domain Architecture, Permission Review, Data Access Review, Test Plan.
- **Required tests:** Tenant A attempts read/update/delete/export across every nested resource with known IDs; mismatched tenant/bot/channel/KB references rejected; queue/cache/object/vector resolver mismatch rejected.
- **Approval:** PO approval required for business ownership/cardinality/allowed resource sharing; security owner review for enforcement.

### DOM-02 — LINE Channel ↔ Bot Binding cardinality and ownership transfer are unspecified
- **Severity:** High
- **Source:** §§9.1–9.6, 11, 22.1–22.3; lines 535–640, 731–774, 1300–1304, 1360–1372, 1448–1452.
- **Problem:** ERD implies many-to-many through bindings, while product text allows multiple bots and one channel per OA; no rule states if one Bot can bind multiple Channels, if multiple Bots can bind one Channel, or whether a Channel may move between Tenants.
- **Impact:** Wrong bot routing, duplicate replies, accidental reassignment of another customer's OA, authorization ambiguity.
- **Recommendation:** Record explicit cardinality, active/default binding selection, channel-level unique constraints, ownership/transfer/reconnect/revoke process and conflict confirmation; keep this unresolved pending PO decision.
- **Affected docs:** Domain Architecture, Data Access Review, Decision Review, API/Auth catalog.
- **Required tests:** Concurrent create/bind; same channel bound by different tenant; disabled/degraded channel; reassignment/transfer; mismatch tenant-bot-channel rejected.
- **Approval:** PO decision required; LINE technical verification required before implementation.

### DOM-03 — Conversation/Handover state is overlapping and transition guards are incomplete
- **Severity:** High
- **Source:** §§12.2–12.3, 13.2–13.4, 22.2; lines 829–888, 1373–1384.
- **Problem:** Session states include `assigned` and `human_active`, while handover diagram models `waiting_for_agent`, `human_active`, `resolved`; `conversation_mode` is separate but not fully mapped. Transition authority, reopening, simultaneous assignment, agent/team scope and stale AI work are not all specified.
- **Impact:** AI and human can reply simultaneously; wrong agent may reply; duplicate assignment or state corruption.
- **Recommendation:** Define a single state machine with orthogonal mode/assignment fields and explicit commands, actor guards, optimistic concurrency, and policy on reactivation/resolve/close. Treat source examples as non-authoritative until PO approves the chosen semantics.
- **Affected docs:** Domain Architecture, Permission Review, Data Access Review, Security Gap Analysis, Test Plan.
- **Required tests:** Two agents claim same session; agent takes over during LLM generation; stale mode/outbound; resolve/reopen/reassign races; unauthorized agent sends reply.
- **Approval:** PO approval for handover and resume policy; implementation/security review required.

### DOM-04 — Entity catalogue, field model and ERD do not yet form a consistent canonical schema
- **Severity:** High
- **Source:** §22.1–22.3; lines 1287–1484.
- **Problem:** `automation_triggers` appears twice; `knowledge_sources` is listed but absent from ERD; `line_contacts`/contact_profiles/leads are not fully connected in ERD; several resources in catalogue have no explicit tenant or parent ownership; workflow graph in version snapshot and separate nodes/edges has unclear cardinality. These are likely expansion-phase issues, but still create drift if copied as baseline.
- **Impact:** Migration/authorization layers may use inconsistent names, orphan rows, missing tenant filters or irreconcilable lifecycle state.
- **Recommendation:** Reconcile one canonical glossary/entity catalog and ERD with owner, tenant scope, PK/FK/unique rules and lifecycle; mark LATER entities separately; do not silently normalize the Blueprint.
- **Affected docs:** Domain Architecture, Data Access Review, Database Architecture (future), Decision Review.
- **Required tests:** Schema contract checks for unique names/relationships; FK tenant consistency; orphan cleanup and ownership invariants.
- **Approval:** PO approval for canonical domain semantics; technical DBA/domain review.

### DOM-05 — Knowledge Base / Source / Bot corpus ownership is underdetermined
- **Severity:** High
- **Source:** §§4.1, 15–18, 22.1–22.3; lines 187–190, 919–1082, 1311–1315, 1392, 1453–1458.
- **Problem:** KB may be tenant-owned and Bot binds to KB, but chunk rows allow `bot_id` OR `knowledge_base_id`; relationship/cardinality and shared corpus rules are not definitive. Source, document, version states and deletion semantics need a consistent hierarchy.
- **Impact:** Cross-bot exposure, mistaken deletions, inability to isolate retrieval grants and citations, orphan vectors/objects.
- **Recommendation:** Explicitly define tenant→KB→source/document→version→chunk→embedding ownership and whether KB is shared by multiple Bots; use composite references and retrieval policy derived from the chosen model.
- **Affected docs:** Domain Architecture, Data Access Review, Security Gap Analysis, Test Plan.
- **Required tests:** Bot A cannot retrieve Bot B corpus unless explicit approved shared KB grant; deleting/reprocessing one source cannot remove a shared active version; vectors always correspond to active profile/version.
- **Approval:** PO decision required if sharing affects user/product semantics; security/AI review.

### DOM-06 — Lifecycle definitions are examples rather than complete, authoritative state contracts
- **Severity:** High
- **Source:** §§5.5, 9.5, 11.3, 12.2, 13.2, 15.2, 43.8–43.10, 45.4; lines 288–304, 609–627, 768–774, 829–871, 927–931, 2470–2522, 2782–2795.
- **Problem:** Transition tables omit guards, initiators, retries, terminality, concurrent update rules, and side-effect ordering. Some statuses are explicitly called examples. Automation state is proposed LATER.
- **Impact:** Invalid transitions and out-of-sync external side effects; permission/access matrix cannot test state guards reliably.
- **Recommendation:** Per-domain state transition table: current→next, command, actor permission, preconditions, transaction/event, idempotency, terminal/recovery semantics, and audit. Label business choices as decisions and get PO approval.
- **Affected docs:** Domain Architecture, Permission Review, Data Access Review, Security Gap Analysis, Test Plan.
- **Required tests:** Allowed/denied transition table coverage; stale state/concurrent requests; duplicate command; failure between local commit and external effect; recovery/compensation.
- **Approval:** PO approval for customer/business semantics; technical review for consistency.

### DOM-07 — Event ownership and Core/LATER boundary need reconciliation
- **Severity:** High
- **Source:** §§1.4, 7.2–7.3, 22.1, 32, 42–44, 51–53; lines 90–92, 457–489, 1285–1345, 2016–2020, 2283–2340, 2462–2468, 3177–3223.
- **Problem:** Core reliability permits necessary domain events/outbox (§32) and Appendix C lists versioned outbox; Automation/Event Platform and Event Center are LATER elsewhere. The distinction between internal durable integration contract and customer-configurable event/trigger platform is clear in places but not explicitly mapped for each entity/API/feature.
- **Impact:** Scope creep, confusing `domain_event_registry`/`domain_event_deliveries` with workflow event subscriptions, premature automation authorization/data access.
- **Recommendation:** PO-approved boundary table labeling internal event/outbox capabilities vs customer-facing registry/center/trigger/run features; keep D-16–D-24 and D-26–D-28 Proposed, with D-25 under review due to source status `Open`; no customer automation in MVP.
- **Affected docs:** Architecture Review, Domain Architecture, Decision Review, MVP plan, future permission/access artifacts.
- **Required tests:** Feature flags/entitlements deny customer Workflow endpoints before expansion; core outbox dispatch cannot invoke workflow trigger when feature disabled; event version compatibility/dedup.
- **Approval:** PO approval required for scope; D-16/D-17 approval required before expansion.

### DOM-08 — Payment, Subscription, Usage ownership and cross-context transactions need sharper contracts
- **Severity:** High
- **Source:** §§5, 7.3, 21–22, 32–33; lines 232–328, 481–484, 1238–1275, 1321–1325, 1957–1961, 2031–2042.
- **Problem:** Payment domain separation is recommended; Usage and Subscription split owners, but current source of truth, period lifecycle, adjustments/refunds, multiple subscription behavior, entitlement snapshot consistency and event ordering are not fully defined. Quota units/pricing/payment remain decisions.
- **Impact:** double charging, denied/allowed use under wrong entitlement, inaccurate invoice, non-reproducible usage audit.
- **Recommendation:** Agree domain ownership and transactional boundaries; define versioned entitlements snapshot and append-only adjustment/reconciliation contracts after D-05..07 and D-14/15 decisions. No invented numbers or price rules.
- **Affected docs:** Domain Architecture, Data Access Review, Decision Review, Security Gap Analysis.
- **Required tests:** concurrent reservation at quota boundary; duplicate payment callback; refund/credit adjustment; downgrade with existing data; payment status only server-verifiable.
- **Approval:** PO/Finance approval required for commercial semantics; payment/legal review.

### DOM-09 — CRM-lite identity, consent, retention and export domain rules are incomplete
- **Severity:** High
- **Source:** §§4.3, 14, 22.1, 22.5, 26; lines 220–226, 890–913, 1305–1310, 1501–1510, 1744–1789.
- **Problem:** Channel-scoped contact identity and lead source are named, but deduplication/merge, consent provenance, lifecycle, deletion propagation to conversations/exports/backups, and field-level access are not specified. Legal roles depend on actual processing and expert review.
- **Impact:** Privacy misuse, incorrect deletion/export, unauthorized PII disclosure, regulatory exposure.
- **Recommendation:** Define data lineage, consent/purpose rules, identity resolution, retention/deletion and export allowlists with PO + privacy counsel. Keep recommendations distinct from law/policy assertions.
- **Affected docs:** Domain Architecture, Data Access Review, Security Gap Analysis, Decision Review.
- **Required tests:** cross-tenant contact/lead access; unauthorized fields in export; expired export; deletion/anonymization and backup restore behavior; consent withdrawn.
- **Approval:** PO and privacy/legal approval required.

### DOM-10 — Support grant and approval domain model lacks complete lifecycle/SoD
- **Severity:** High
- **Source:** §§3.1, 4.2, 25.2, 37, 43.14, 46.2–46.5, 49.3; lines 145–157, 204–215, 1690–1712, 2156–2184, 2563–2634, 2889–2932, 3111–3113.
- **Problem:** Grant fields/purpose/scope/expiry/audit are named, but eligible requester/approver, separation of duties, self-approval, renewal/revocation, emergency access, maximum scope and enforcement are incomplete. Tool/automation approval is LATER and not interchangeable with platform support approval.
- **Impact:** Insider access, self-approval, support privilege persistence, customer data exposure.
- **Recommendation:** Specify separate SupportGrant and ActionApproval aggregates with distinct permission boundaries, state transitions, approver eligibility and revocation; default deny raw secrets. Do not infer an emergency/break-glass path.
- **Affected docs:** Domain Architecture, Permission Review, Data Access Review, Security Gap Analysis, Decision Review.
- **Required tests:** expired/revoked/narrow/wrong-tenant grant denial; requester cannot self-approve where SoD applies; approval replay/concurrency; every inspect/download audited.
- **Approval:** PO/security owner approval required; legal/privacy review for support access policy.

### DOM-11 — Versioned configuration domains need cross-version compatibility contract
- **Severity:** Medium
- **Source:** §§1.4, 11, 17, 19, 22, 43–46; lines 88–92, 745–774, 992–1006, 1128–1180, 1402–1440, 2390–2405, 2478–2483.
- **Problem:** Bot, embedding, model prices, workflow, connector, tools are versioned but migration/compatibility/retirement and which version a running request pins are not uniformly specified. Some are LATER.
- **Impact:** runtime behavior changes silently; broken citations/replay or old workflow execution after catalog deprecation.
- **Recommendation:** Establish per-config version pinning and compatibility/deprecation policy, clearly distinguishing Core bot/embedding versions from LATER workflow/connector/tool versions.
- **Affected docs:** Domain Architecture, Decision Review, future DB/API contracts.
- **Required tests:** in-flight response pins versions; deprecated version behavior; rollback reproducibility; migration failure leaves active version intact.
- **Approval:** PO approval for customer-visible version behavior; technical approval for compatibility policy.

### DOM-12 — Success/failure semantics for core message and usage domain are not fully aligned
- **Severity:** Medium
- **Source:** §§5.4, 10.6–10.7, 12, 21; lines 268–280, 700–725, 812–841, 1240–1271. §5.4 defines `successful_ai_reply` as the proposed customer quota unit when the AI answer is successfully sent.
- **Problem:** `successful_ai_reply` means final AI answer successfully sent, but LINE Reply vs Push fallback/partial delivery, multi-part outputs, no-answer/handover, duplicate event, provider cost and quota reservation release semantics require a canonical success contract. D-06 remains decision.
- **Impact:** Quota disagreement, duplicated billable unit, customer support dispute and poor reconciliation.
- **Recommendation:** Define a canonical outbound result and billable event contract, then have billing/usage/operations consume that contract. Keep D-06 unresolved until PO sign-off.
- **Affected docs:** Domain Architecture, Decision Review, Data Access Review, Test Plan.
- **Required tests:** retry, Push fallback, multi-message reply, LINE error/timeout/unknown outcome, duplicate event; exactly one ledger commit for the approved success condition.
- **Approval:** PO/Finance approval required.

### DOM-13 — Membership role cardinality and platform-role ownership conflict
- **Severity:** High
- **Source:** §§3.1–3.2, 7.3, 22.1–22.2, 23.4, D-08; lines 143–170, 470–489, 1289–1293, 1354–1358, 1607–1628, 2035.
- **Problem:** Catalogue permits `role_permissions` and `membership_roles`, while `tenant_memberships` shows `role_id`/role mapping and a unique `(tenant_id,user_id)`; it is not clear whether membership has one or multiple roles. Platform roles are named but not modeled as separate assignments.
- **Impact:** Inconsistent role evaluation, accidental platform/tenant privilege mixing, and unstable authorization tests.
- **Recommendation:** Choose one role cardinality/precedence contract; model platform staff authorization separately; define membership and role lifecycle. Do not infer grants from role labels.
- **Affected docs:** Domain Architecture, Permission Review, Data Access Review, Decision Review.
- **Required tests:** User in multiple tenants; role cardinality/duplicate constraints; tenant role never grants platform capability; suspended/removed membership denies; role change/revoke races.
- **Approval:** PO approval required (D-08 and role policy).

### DOM-14 — Tenant, subscription, channel and bot state effects across domains are unspecified
- **Severity:** High
- **Source:** §§5.5, 9.5, 11, 22.2, 25.2, 31–32, 37; lines 288–304, 609–627, 1349–1377, 1690–1709, 1931–2018, 2160–2174.
- **Problem:** Tenant has active/suspended/closed; subscription has trial/active/past_due/suspended/expired; Channel has connected/degraded/disconnected; Bot status is not defined. No cross-domain matrix states which inbound, AI, human reply, publish, export, billing or background job actions continue/stop during each state.
- **Impact:** Modules may apply contradictory guards or continue side effects after suspension/closure; legitimate recovery may be blocked.
- **Recommendation:** Define a state/effect matrix including in-flight work, recovery and data retention for tenant/membership/subscription/channel/bot/conversation; keep policy choices open for PO.
- **Affected docs:** Domain Architecture, Permission Review, Data Access Review, Security Gap Analysis, Decision Review.
- **Required tests:** State matrix across webhook, AI, human reply, publish, export, billing and queued jobs; suspend during in-flight reply; restore/reconnect/close; delayed job after state change.
- **Approval:** PO approval required for suspension/closure, customer-visible behavior and paid/trial policy.

### DOM-15 — Core tool calls versus LATER AI Tool Governance are not clearly separated
- **Severity:** High
- **Source:** §§7, 20.5, 32, 35, 42.3–42.4, 46, 51–53, Appendix C; lines 367–489, 1192–1232, 2016–2020, 2104–2134, 2315–2338, 2864–2945, 3177–3223, 3350–3355.
- **Problem:** Architecture routes AI through Tool Gateway to Automation/Integration; §46 is expansion/LATER but labels `knowledge.search` and `conversation.request_handover` Core AI capabilities; §20.5 states Core action-safety controls (Tool Allowlist, tenant/resource authorization, schema validation, idempotency, risk-based confirmation and audit), while §46/Stage 9 propose the fuller Tool Registry/Gateway and controlled tool-execution mechanisms as expansion capabilities. The exact distinction between internal orchestrator calls and model-proposed tool invocation is not specified.
- **Impact:** Core can acquire unapproved Automation/Integration dependencies or ship an action pathway without a clear authorization boundary.
- **Recommendation:** Document separate Core orchestrator→Knowledge/Conversation Application Contracts and proposed model-initiated Tool Gateway path; no external/arbitrary tool execution in Core without PO-approved scope/gates.
- **Affected docs:** Domain Architecture, Architecture Review, Permission Review, Security Gap Analysis, Decision Review.
- **Required tests:** Core path works with Automation/Integration disabled; model output cannot directly execute database/network actions; core search/handover remains tenant/resource authorized; Later calls fail without feature/permission/entitlement.
- **Approval:** PO approval required to move tool execution into MVP; clarifying internal-call boundary without expansion is a recommendation.

### DOM-16 — Provider credential ownership is undecided and the domain model conflates scopes
- **Severity:** High
- **Source:** §§7.3, 19.3–19.5, 22.1, 25.4–25.5, D-04; lines 472–489, 1128–1165, 1316–1320, 1718–1735, 2031.
- **Problem:** AI Platform owns providers/models/keys in module catalogue, but key ownership can be platform-managed, BYOK or hybrid; entity names/fields do not distinguish tenant vs platform credential ownership. This affects cost, access, retention and runtime decryption.
- **Impact:** Credential and cost data may be scoped incorrectly; permissions and platform/tenant audit cannot be defined.
- **Recommendation:** Keep D-04 unresolved and define credential aggregate owner, scope, service identity, routing eligibility, revocation and cost attribution for each approved mode before schema/API baseline.
- **Affected docs:** Domain Architecture, Permission Review, Data Access, Security Gap Analysis, Decision Review.
- **Required tests:** Tenant cannot read/change another tenant credential; runtime-scoped decrypt only; rotation/revoke; secret redaction; cost attribution per approved owner.
- **Approval:** PO approval required (D-04), with security/legal review as applicable.

### DOM-17 — CRM-lite/Handover MVP cut line and operational lifecycle need a PO decision
- **Severity:** High
- **Source:** §§1.1–1.3, 4.3, 13–14, 31 Stage 3, 32; lines 50–77, 220–226, 843–913, 1951–1955, 1995–2018.
- **Problem:** CRM-lite appears in product positioning and Stage 3 but not in MVP Must Have or clearly in Should Have; MVP requires a usable Handover path while Live Inbox/Assignment is before paid launch. Minimum escalation destination and exact Lead/Contact scope are not specified.
- **Impact:** Product acceptance and domain lifecycle may diverge; handover can pause AI without an operational recipient, or CRM scope may expand silently.
- **Recommendation:** PO decide minimum usable handover and which CRM-lite records/actions are MVP vs pre-paid; define states/events only after scope is set.
- **Affected docs:** Domain Architecture, Architecture Review, Decision Review, future MVP/test plans.
- **Required tests:** E2E for agreed escalation delivery and AI suppression, including failure/timeout; acceptance tests for only approved CRM-lite scope.
- **Approval:** PO approval required because this changes product scope.

## 6. MVP vs LATER Review
| Capability | Blueprint classification | Review note |
|---|---|---|
| Auth/Tenant/basic membership, LINE connect/webhook, one bot per plan, text, persona/publish, PDF/DOCX/TXT RAG, sandbox, handover, quota ledger, minimum backoffice/security | Must Have MVP (§32) | Exact P0/P1/role and launch gate still require decisions; do not infer every feature at P1 is MVP. |
| Live Inbox, full subscription/payment, legal/privacy, KYC, cost dashboard, retention/deletion, Support grant/runbook | Before paid public launch (§32) | Many are nevertheless marked P1/Core; lifecycle and decisions need owner. |
| Event/outbox reliability foundation | May be used where needed in MVP (§32) | Must not be confused with tenant-editable workflows/Event Center. |
| Customer workflow engine, visual builder, connector marketplace, arbitrary code, MCP, full CRM, multichannel, BYOK | Defer (§32) | No implementation/scope expansion without explicit approval. |
| Customer-editable basic automation, run/step center, integrations, OAuth, AI tools, automation billing | LATER §§42–53 | D-16..D-24 and D-26..D-28 remain Proposed; D-25 source status is Open and is tracked UNDER_REVIEW pending PO normalization; each expansion gate separate. |

## 7. Testability and Traceability

For every approved domain rule, future baseline should provide a stable rule ID and map to: owning aggregate/module → command/query/event → permission/data scope → positive/negative test → release gate. Present Blueprint provides broad invariant lists and test suggestions (§§29, 37, 50) but no complete ID-level mapping. Do not claim coverage exists until tests are implemented and executed.

## 8. PO Decisions Needed for This Review

1. Confirm ownership/cardinality for tenant, LINE Channel, Bot, Knowledge Base, Conversation, Contact/Lead and shared resources.
2. Confirm canonical Conversation/Handover state semantics, reopening and AI resumption.
3. Confirm lifecycle/retention/deletion/consent/KYC and legal responsibilities with qualified advisors.
4. Decide Core event/outbox foundation vs customer-facing event/workflow boundary.
5. Resolve D-01..D-15 (Core); keep D-16..D-24 and D-26..D-28 Proposed and D-25 under review pending PO normalization before any expansion approval.

**No domain decision in this report is approved.**

---

## Appendix — Source Classification

- §§1–4, §§9–22 and §§25–41 contain a mixture of source-derived product concepts and proposed architecture; labels `[SOURCE]`, `[BASELINE]`, `[RECOMMENDED]`, `[DECISION]`, `[LATER]` must remain distinct.
- §§42–53 are explicitly supplementary proposals, not requirements from `manual.pdf`, and are not MVP.
- Appendix C summarizes the target architecture but does not supersede open Decision Register items or constitute PO sign-off.
- Initial directive forbids implementing code or freezing a baseline during this review.

**Decision states used:** PROPOSED / UNDER_REVIEW / APPROVED / DEFERRED / REJECTED only; D-16..D-24 and D-26..D-28 remain PROPOSED. D-25 is listed as Open in the source, so this report tracks it as UNDER_REVIEW pending PO normalization; no status change is made to the Blueprint.

**State:** Review report complete; PO review/decision is the next required governance input.
