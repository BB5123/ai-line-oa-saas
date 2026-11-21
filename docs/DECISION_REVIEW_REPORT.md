# Decision Review Report — AI LINE OA SaaS Blueprint v1.1

> **สถานะ:** รายงานทบทวนสำหรับ Product Owner (PO) — ไม่มีการตัดสินใจใดได้รับอนุมัติจากรายงานนี้  
> **Source:** [Master Blueprint v1.1](AI_LINE_OA_SaaS_Master_Blueprint.md.md), §§0, 5, 9, 19, 22, 26, 31–33, 39, 42–53, Appendices A–C.  
> **Governance:** ใช้สถานะ `PROPOSED`, `UNDER_REVIEW`, `APPROVED`, `DEFERRED`, `REJECTED` เท่านั้น. มีเพียง PO ที่เปลี่ยนสถานะเป็น APPROVED ได้.

## 1. Executive Summary

Blueprint ระบุ Decision Register D-01 ถึง D-28 และแนะนำ architecture defaults หลายข้อ แต่ไม่ได้แนบหลักฐานการอนุมัติจาก Product Owner ใน workspace ที่ตรวจ. D-16..D-24 และ D-26..D-28 ถูกระบุเป็น Proposed Expansion; D-25 แสดง `Open` ใน source ซึ่งไม่ใช่ state ที่ directive อนุญาต. D-01..D-15 ไม่มี status/owner/date/evidence ในตาราง §33.1. ดังนั้นรายงานนี้กำหนด **สถานะ review ชั่วคราว** เท่านั้น: D-01..D-15 เป็น `UNDER_REVIEW` (ยังไม่มีหลักฐานอนุมัติ); D-16..D-24 และ D-26..D-28 คง `PROPOSED`; D-25 ถูกบันทึก `UNDER_REVIEW` พร้อมชี้ว่า source status คือ Open และรอ PO normalize. ไม่มีรายการใดเป็น `APPROVED`.

นอกจากรายการ D แล้วพบประเด็น governance ที่ PO ต้องตัดสินใจ: ความหมายของ “baseline” ในเอกสาร, การใช้ decision gate กับ Roadmap Stage 0, MVP scope ของ CRM-lite/Handover, boundary ของ event foundation และ AI Tool, source traceability และการไม่มี `manual.pdf` ให้ตรวจเทียบ. การทบทวนนี้ไม่เปลี่ยน scope, policy, price, quota, retention, KYC, permission หรือ implementation gate.

## 2. Findings

### DEC-01 — Governance status and “baseline” language can be misread as approval
- **Severity:** High
- **Source reference:** §§0, 33–33.1, 52, Appendix C; lines 7–8, 19, 25–31, 2024–2073, 3190–3208, 3338–3359.
- **Problem:** §0 calls document Proposed Architecture Baseline while also describing v1.0 as Core Product Baseline; `[BASELINE]` means “should be set”; §33.1 says “Baseline ที่แนะนำให้อนุมัติ”; Appendix C calls itself “Final Architecture Position” and lists chosen technologies/flow; final line says approve Decision Register before implement. No approval record exists in reviewed files. This allows recommendations to be silently treated as approved or all work to be blocked.
- **Impact:** Agents/teams may implement unapproved product/security/commercial assumptions or interpret recommendations inconsistently.
- **Recommended resolution (not approved):** PO confirm a governance vocabulary and record each decision with state, owner, decision date/evidence, scope and gate; distinguish proposal/recommendation from approved baseline; label Appendix C as target proposal unless PO signs it.
- **Affected documents:** Master Blueprint (not changed in this review), Architecture Review, Decision Review, future baseline manifest and all derived artifacts.
- **Required test coverage:** Documentation/CI consistency check requires each decision to have permitted state/authority/evidence; reject Proposed/Open marked approved; stage gate reads only approved decisions and explicitly allowed provisional scope.
- **Approval requirement:** PO approval required for governance model and adoption of any decision; no approval implied.

### DEC-02 — “Approve Decision Register before implementation” may conflict with Stage 0 foundation roadmap
- **Severity:** High
- **Source reference:** §§31 Stage 0 and 33/final status; lines 1931–1937, 2024–2055, 3359.
- **Problem:** Stage 0 roadmap proposes implementing repository skeleton, Auth, Tenant, RBAC, database, CI/CD and Audit, while §33 calls decisions “สิ่งที่ต้องอนุมัติก่อน Implement” and final line says approve Decision Register before implementing. This could either block foundational work due unrelated pricing/KYC/automation decisions or allow work to start contrary to blanket wording.
- **Impact:** Schedule and architecture gates are ambiguous; teams may either over-block or bypass approval requirements.
- **Recommended resolution (not approved):** PO define decision-specific gates and identify any provisional foundation scope that can proceed under an explicitly approved interim baseline; map each Stage deliverable to its blocking decisions. Do not assume which work is exempt.
- **Affected documents:** Decision Review, Architecture Review, roadmap/backlog/gate checklist (future), Master Blueprint if PO directs later.
- **Required test coverage:** Gate matrix maps every deliverable to required state; test that stage cannot begin if a blocking decision is unresolved and that unrelated decisions do not silently imply blanket approval.
- **Approval requirement:** PO approval required for stage gates and any provisional baseline.

### DEC-03 — Source fidelity and traceability cannot be independently verified from this workspace
- **Severity:** Medium-High
- **Source reference:** §§0, 39–41; lines 33–40, 2208–2279.
- **Problem:** §39 maps broad PDF page ranges to large sections, without requirement IDs or exact claim-level traceability; several page ranges are not mapped and §§42–53 benchmark provenance is not linked to dated Make sources in §41. The referenced `manual.pdf` is not present in this workspace, so this review cannot independently validate PDF-to-Blueprint fidelity. This is a review limitation, not proof the source is inaccurate.
- **Impact:** Source requirements may be conflated with recommendations/assumptions; omissions or source conflicts may go undetected.
- **Recommended resolution (not approved):** Identify an immutable source PDF/version and add claim/requirement IDs linking each normative/source item to exact pages/quotes; classify non-source recommendations; add dated benchmark citations for Make-derived proposals. Do not change product decisions in the traceability pass.
- **Affected documents:** Master Blueprint (future PO-authorized revision), Architecture Review, Domain Architecture, Decision Review, future test/requirement traceability.
- **Required test coverage:** Traceability audit verifies each `[SOURCE]`/normative requirement has a source pointer or explicit non-source classification; report unmatched source ranges and benchmark citations.
- **Approval requirement:** No PO approval required to improve traceability; PO approval is required before changing a derived business decision.

### DEC-04 — MVP/LATER labels in architecture/data model do not consistently expose phase
- **Severity:** High
- **Source reference:** §§1–2, 7, 22, 32, 42–53, Appendices A/C; lines 90–122, 356–489, 1281–1345, 1995–2020, 2283–2287, 3177–3223, 3340–3359.
- **Problem:** Diagram/module catalogue and entity catalogue include Automation, Tool and Integration structures without phase markers; elsewhere customer workflows/connectors/MCP are deferred and expansions require stage gates. Internal reliability outbox is allowed in MVP, while customer-facing Event Center/workflow registry/runtime are Later. Tool list calls `knowledge.search` and `conversation.request_handover` “Core AI capability” inside the Proposed/LATER expansion section; meanwhile Core §20.5 already requires action safety (allowlist, tenant/resource authorization, schema validation, idempotency, risk-based confirmation and audit). The exact mechanism and phase boundary between internal orchestrator calls and model-proposed tool invocation remains ambiguous; the fuller Tool Registry/Gateway and controlled execution are proposed in §§46 and Stage 9.
- **Impact:** MVP scope can expand unintentionally, or core reliability events can be blocked by expansion approval; tests and permissions may be mis-scoped.
- **Recommended resolution (not approved):** PO ratify a capability-level phase matrix that distinguishes MVP, MVP-readiness-only/internal foundation, pre-paid-launch, and LATER; preserve the Core §20.5 action-safety requirement while separately defining internal application-service calls vs customer-visible/model-invoked governed tools and the phase of the fuller Tool Registry/Gateway. Do not enable LATER APIs/entities/UI from this review.
- **Affected documents:** Architecture Review, Domain Architecture, Permission Review, Data Access, Security Gap, Decision Review, future MVP plan.
- **Required test coverage:** Scope trace/lint rejects LATER endpoints/entities/UI/backlog in MVP; Core chatbot works with Automation/Integration disabled; model output cannot invoke external tools unless later approval/gates are satisfied.
- **Approval requirement:** PO approval required if any capability changes phase; editorial phase labeling alone does not approve capability.

### DEC-05 — MVP cut line leaves CRM-lite and usable handover operational shape ambiguous
- **Severity:** High
- **Source reference:** §§1.1–1.3, 4.3, 13–14, 31 Stage 3, 32; lines 50–77, 220–226, 843–913, 1951–1955, 1995–2018.
- **Problem:** CRM-lite is part of product promise/Appendix C and Stage 3, but CRM-lite entities/actions are not in MVP Must Have or clearly listed in Should Have before paid launch. MVP requires a “Handover Switch/Usable Escalation Path” while Live Inbox/Assignment is listed before paid launch; no minimal escalation destination/notification/queue behavior is explicitly chosen.
- **Impact:** Product expectations and implementation acceptance can diverge; “handover” may pause AI with no workable staff workflow, or CRM scope may expand without approval.
- **Recommended resolution (not approved):** PO define minimum MVP escalation path and exact CRM-lite capability/phase (e.g. which contact/lead records/actions, without inferring the example implementation); update cut line and tests only after decision.
- **Affected documents:** Decision Review, Architecture Review, Domain Architecture, MVP backlog/acceptance criteria, future Test Plan.
- **Required test coverage:** E2E handover stops AI and proves agreed delivery/queue/notification path including failure/timeout; acceptance tests for only the approved CRM-lite entities/actions.
- **Approval requirement:** PO approval required because this changes product scope/cut line.

### DEC-06 — Core AI Tool boundary is ambiguous against Later Tool Gateway and workflow deferral
- **Severity:** High
- **Source reference:** §§7, 20.5, 32, 35, 42.3–42.4, 46, 51–53, Appendix C; lines 367–489, 1192–1232, 2016–2020, 2104–2134, 2315–2338, 2864–2945, 3177–3223, 3350–3355.
- **Problem:** Architecture diagram routes AI through Tool Gateway to Automation/Integration. §46 sits in expansion architecture yet identifies Knowledge Search and Handover as Core AI capabilities; Core §20.5 already requires action safety (allowlist, tenant/resource authorization, schema validation, idempotency, risk-based confirmation and audit), while the fuller Tool Registry/Gateway and controlled AI tool execution are proposed in §46/Stage 9. The source does not clearly distinguish internal application calls by the trusted orchestrator from LLM-proposed/model-visible tool calls.
- **Impact:** MVP may gain unapproved workflow/tool execution or omit governance for model-originated side effects; Core can acquire Later dependency.
- **Recommended resolution (not approved):** Explicitly distinguish server-internal Core calls (Knowledge/Conversation contracts) from model-proposed governed tool invocation; mark gateway/registry/approval/API/usage phase and dependency direction. Keep customer automation and external tools LATER unless PO separately approves.
- **Affected documents:** Architecture Review, Domain Architecture, Permission Review, Data Access, Security Gap, Decision Review.
- **Required test coverage:** Core path functions with Automation/Integration disabled; model cannot call arbitrary DB/network; internal handover/search remain tenant/resource-authorized; Later invocation denied without feature/permission/entitlement/approval.
- **Approval requirement:** PO approval required before moving the fuller Tool Registry/Gateway or model-visible tool invocation into MVP beyond the Core safety requirements in §20.5; clarification preserving current scope may be documented as recommendation.

### DEC-07 — D-25 source state “Open” conflicts with allowed governance state vocabulary
- **Severity:** Medium
- **Source reference:** §52 lines 3190–3208; directive governance rules.
- **Problem:** D-25 Approval Status is `Open`; allowed states are only `PROPOSED`, `UNDER_REVIEW`, `APPROVED`, `DEFERRED`, `REJECTED`. It is not clear whether Open means undecided, not yet proposed, or awaiting review.
- **Impact:** State reporting and gate automation become inconsistent; an item may be misclassified.
- **Recommended resolution (not approved):** Ask PO to normalize state using permitted vocabulary and record rationale; until then this report marks it `UNDER_REVIEW` for tracking only, not as source modification.
- **Affected documents:** Decision Review, future baseline manifest/decision register; do not edit Blueprint without authorization.
- **Required test coverage:** Governance state validator rejects values outside the five approved labels and detects source/report mismatch.
- **Approval requirement:** PO must determine final state.

## 3. Decision Register Review — D-01 to D-28

**Status column below is the review’s conservative tracking state, not a decision made for the Product Owner.** `UNDER_REVIEW` means no approval evidence was found, not that a decision has been rejected. Any decision can move to `APPROVED`, `DEFERRED`, or `REJECTED` only by PO record.

| ID | Decision area and source proposal/options | Current review state | Consequence if unresolved / prerequisite | PO action / approval requirement |
|---|---|---|---|---|
| D-01 | LINE ownership: customer-owned OA default; managed setup add-on (§33) | UNDER_REVIEW | Customer account control, handoff, disconnect and service liability | Decide ownership/default/add-on and transfer/exit conditions; PO approval. |
| D-02 | LINE credential/token strategy: Channel ID+Secret→Stateless Token proposed (§9, §33) | UNDER_REVIEW | Token type, storage/rotation/revocation must not be mixed | Confirm exact credential strategy after current LINE technical verification; PO approval. |
| D-03 | Existing Webhook: central hub; inspect/obtain approval before URL replacement (§9.6, §33) | UNDER_REVIEW | Existing customer integration may stop | Decide consent/confirmation and conflict behavior; PO approval. |
| D-04 | AI key ownership: platform-managed/BYOK/hybrid (§19.4, §33) | UNDER_REVIEW | Secret owner, cost allocation, data processing, routing and access model | Select mode(s) and credential lifecycle; PO and security/legal review as appropriate. |
| D-05 | Plan pricing: price/VAT/billing cycle/overage (§5.3, §33) | UNDER_REVIEW | Billing/margin and customer expectation not reproducible | Set commercial rules after business/finance/legal review; no values inferred. |
| D-06 | Reply quota unit: successful AI reply per §5.4 proposal (§33) | UNDER_REVIEW | Quota disputes around send/delivery/retry/push fallback | Define billable terminal event and idempotency/release/refund; PO/Finance approval. |
| D-07 | Payment gateway (§5.7, §33) | UNDER_REVIEW | Checkout, signatures, reconciliation cannot be finalized | Select provider and verified callback/settlement contract; PO/Finance approval. |
| D-08 | Tenant roles: baseline/custom scope (§3, §23.4, §33) | UNDER_REVIEW | Core permission catalog and test oracle unstable | Decide role assignment cardinality, grants, platform separation and scope; PO approval. |
| D-09 | Embedding profile/model and migration strategy (§17, §33) | UNDER_REVIEW | Search compatibility, re-embedding and cost | Select initial profile and safe migration/activation rules after evaluation; PO/AI approval. |
| D-10 | Parser/OCR: file types/limits/language/cost (§15, §18, §33) | UNDER_REVIEW | Supported format, abuse limits, accuracy and cost undefined | Approve supported set/limits and OCR inclusion after tests/cost review; do not assume scanner support. |
| D-11 | Retention for chat/knowledge/KYC/logs (§22.5, §26, §33) | UNDER_REVIEW | Privacy, storage, deletion, backups and audit conflict | Set resource-specific policy with qualified privacy/legal review; no durations invented. |
| D-12 | KYC scope/risk/reviewer (§26.5, §33) | UNDER_REVIEW | Overcollection or abuse/compliance risk | Define risk criteria, required evidence, reviewer access/SoD/retention; PO/legal approval. |
| D-13 | Regulated industries permitted / AI limits (§20.4, §33) | UNDER_REVIEW | Legal and reputational exposure; policy enforcement unclear | Decide allowed/restricted categories and review requirements with counsel; PO approval. |
| D-14 | Trial extension 14+14 days and activation rules (§5.5, §33) | UNDER_REVIEW | Trial UX/abuse and subscription state behavior | Confirm trial duration/eligibility/extension; no presumption from example. |
| D-15 | MVP gate: requirements before Paid/Public (§32–33) | UNDER_REVIEW | Launch acceptance/scope/security gates unresolved | Ratify explicit gate and owners/evidence; PO approval. |
| D-16 | Automation scope after Core paid stability; no MVP expansion (§33, §52) | PROPOSED | Risk of scope creep, dependency and operations load | Keep LATER pending demand/cost/security and separate stage gate; PO approval before scope opening. |
| D-17 | Domain event contract: versioned envelope/outbox/at-least-once/idempotent consumers (§43.6–43.7, §52) | PROPOSED | Event loss/schema drift/consumer duplication | Distinguish minimal Core reliability outbox from expansion registry; approve D-17 before adopting full expansion contract. |
| D-18 | Workflow runtime: durable run/step DB state; queue as transport (§43–44, §52) | PROPOSED | Recovery/retry/history safety | Approve only at expansion gate; no workflow runtime in MVP by inference. |
| D-19 | Typed graph + versioned JSON Schema (§43.3–43.4, §52) | PROPOSED | Definition injection/compatibility | Review graph/model validation and resource budgets before expansion approval. |
| D-20 | Retry/resume/replay distinction, idempotency/compensation (§43.9, §52) | PROPOSED | Duplicate external side effects and unsafe replay | Approve semantics and operator safeguards before workflow operations. |
| D-21 | Integration strategy: webhook/generic HTTP/OAuth before broad native connectors (§45, §52) | PROPOSED | Connector cost, SSRF, vendor support burden | Require product demand/security/egress review; approve sequence before integration feature. |
| D-22 | Credentials: Vault/KMS or envelope encryption, references/OAuth lifecycle (§45, §52) | PROPOSED | Secret leakage/expiry/revocation | Choose platform capability/ownership and runtime access model before connections launch. |
| D-23 | AI Tool Governance: allowlist/schema/runtime auth/risk approval/audit (§46, §52) | PROPOSED | Model may invoke unauthorized actions | Keep model untrusted; approve tool set/risk/approval and test gates before any tool execute capability. |
| D-24 | Automation metering: run/operation/API/tool/provider cost separate (§47, §52) | PROPOSED | Cost attribution, quota and reconciliation | Gather actual usage/cost and define meter semantics before enabling customer billing. |
| D-25 | Pricing: no fixed automation price until cost/usage/customer research (§47, §52) | UNDER_REVIEW | Commercial expectations/margins unknown; source lists state “Open” | PO normalize state; decide pricing only after cost/research. No price or quota values inferred. |
| D-26 | Workflow UX: simple form/template first; visual builder after runtime maturity (§43.13, §52) | PROPOSED | Premature canvas investment and support load | Confirm UX sequence after customer evidence; remains LATER. |
| D-27 | Ecosystem: REST/Webhook first; Make Custom App/MCP later (§45.8, §52) | PROPOSED | API coupling/security and partner readiness | Approve partner/MCP scope only after stable API, scope, rate limits, support and revocation. |
| D-28 | Runtime security limits: tenant/run/step/depth/time/concurrency/egress (§43.11, §49, §52) | PROPOSED | DoS, noisy neighbor, SSRF, runaway cost | Determine enforceable limits from load/cost evidence before expansion; no numeric limits invented here. |

## 4. Baseline Recommendations vs Approval Evidence

§33.1 lists 15 recommended architecture defaults (Laravel Modular Monolith; PostgreSQL+pgvector; customer-owned LINE OA; central webhook; stateless token; tenant-scoped RAG; append-only usage; handover state; versioned plans; audit/security gates; internal events/outbox; immutable workflow versions; vault/egrss controls; AI tool allowlist; separate automation metering). They are recommendations “to approve”, not approval evidence. Some map to D-01..D-28; some are technical design statements; several automation defaults remain subject to expansion decisions. Appendix C is a concise target position, not a PO signature. This review adopts none of them as newly approved baseline.

## 5. PO Decision Agenda (No Decisions Made Here)

For each item, PO may select only one of the permitted states and record decision owner/date/evidence/rationale:

1. **Governance:** define meaning of baseline, approval record and decision-specific implementation gates (DEC-01/02).
2. **Core product scope:** confirm CRM-lite and minimum usable Handover in MVP; mark customer inbox/assignment and paid-launch boundary (DEC-05).
3. **Core ownership/security:** D-01..D-15, including LINE ownership/credentials/webhook consent, AI keys, pricing/quota/payment, roles, embeddings/parser, retention/KYC, regulated industries, trial and launch gate.
4. **Core/Later separation:** internal Outbox vs Event Registry/customer Event Center; internal AI service calls vs model-invoked tools (DEC-04/06).
5. **Expansion:** keep D-16..D-24 and D-26..D-28 Proposed; D-25 remains under review due to source `Open` status. No expansion approval until evidence, cost, security, operational owner, rollback and separate approval gate exist (§51/§53).
6. **Source trace:** locate/reference versioned `manual.pdf` and Make benchmark sources; no claim is independently source-validated in this review (DEC-03).

## 6. Cross-Document Review Status and Next Step

The directive's cross-document consistency dimensions are names, ownership, actor definitions, permission keys, scope, lifecycle, invariants, security and MVP/LATER. Review findings are recorded in:

- [Architecture Review Report](ARCHITECTURE_REVIEW_REPORT.md)
- [Domain Architecture Review](DOMAIN_ARCHITECTURE_REVIEW.md)
- [Permission Review Report](PERMISSION_REVIEW_REPORT.md)
- [Data Access Review Report](DATA_ACCESS_REVIEW_REPORT.md)
- [Security Gap Analysis](SECURITY_GAP_ANALYSIS.md)

The six review deliverables are not themselves approved Domain/Permission/Data Access/Test baselines. A final cross-document consistency pass remains conditional on PO decisions and later baseline artifacts. No test code was implemented or run. Do not begin the next phase automatically; the next action is PO review/decision on open findings and decision IDs.

---

**Current approval result:** No Product Owner approval was present or issued by this review. D-16..D-24 and D-26..D-28 remain Proposed; D-25 is Open in the source and tracked as UNDER_REVIEW pending PO normalization. This report does not modify the Master Blueprint or authorize implementation.
