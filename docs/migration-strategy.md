# Legacy HAI transition strategy

Status: Analysis plan; transition decision open — 2026-12-28.

## Baseline and boundary

The existing HAI registration application is understood to use Ruby on Rails;
the exact current version, database engine, schema and operational dependencies
are unverified. Historical workflow notes are a starting point, not proof of
current functionality. [Version 1](releases/v1.md) remains a single workshop
pilot with the new platform authoritative for its registrations and controlled,
organizer-triggered delivery under the [Delivery Framework](specs/integration/001-delivery-framework.md).
No automatic synchronization or production cutover is approved.

## Phase 1 — authorization and low-effort evidence acquisition

Ask the accountable HAI decision-makers to identify the authorized owner and
approve sharing and AI-assisted analysis before requesting materials from the
technical maintainer. Seek an existing current snapshot of application source,
dependency/version information and schema-only DDL or Rails schema/migrations;
optional existing documentation is welcome. No new documentation or running
instance is needed initially. Remove credentials, tokens, private keys, live
configuration, logs, backups and production/customer records. Confirm permitted
recipients, storage, AI tools, handling and disposal; keep materials in an
access-controlled location, never this public repository or feedback portal.
If permission is denied or unclear, pause and agree an alternative.

## Phase 2 — static code and schema analysis

Inspect routes, controllers, models, views, jobs, authorization, mailers,
exports, integrations, validations, database constraints, audit and data
dependencies. Identify each functional workflow with evidence (file/symbol),
actor, inputs, outputs, side effects, dependencies and unknowns. Distinguish
implemented behavior from inferred intent and actual usage. Historical notes
are hypotheses; undocumented manual steps and inactive code need validation.

## Phase 3 — operator validation

Present a short checklist to current operators, grouped by role and workflow.
Record current use (yes/no/unknown), frequency, future need (retain/change/
retire/unknown), launch criticality, owner, exceptions and missing manual
steps. Use this evidence to prioritize equivalence of outcomes, not a
line-by-line recreation. Reconcile conflicting responses before scope changes.

## Phase 4 — targeted runtime verification only where needed

If static analysis cannot establish dynamic behavior or visual workflow,
request permission for an isolated test instance using synthetic data and
scrubbed settings; disable real emails, payment calls, external integrations
and production network access. No real registration records. Verify only
remaining uncertainties and document results; no legacy deployment is required
for the initial inventory.

## Phase 5 — compare transition options

| Option | Approach | Main risk / condition |
|---|---|---|
| A: Coexistence | New pilot handles registration; controlled delivery to legacy organizer workflows; prefer supported interface or reviewed export over fragile UI automation. | Operational complexity and reconciliation; verify interface and failures. |
| B: Staged migration | Move complete workshop cohorts or organizer workflows gradually, retaining legacy for remaining cohorts and historical needs. | Boundary and routing errors; define a single authority per workshop/workflow. |
| C: Verified cutover | Transfer required data and functionality by a planned date; cease legacy writes and retire only after verification. | Missing requirements, data loss and rollback complexity; requires readiness and business approval. |

Compare effort, reliability, accessibility, privacy, operational continuity,
data completeness, user training, maintainability and lifecycle cost. Avoid
dual writes and unreviewed browser form automation. Assign one authoritative
system per operation/workshop and explicit reconciliation ownership.

## Phase 6 — readiness and release gates

- Validate source-to-target mapping, identifiers, relationships, historical
  obligations, retention/deletion policy and access rights; migrate only
  necessary data under approval.
- Test repeatable/idempotent delivery/import with synthetic data; confirm
  counts, referential integrity, registration status, payment/accounting
  reconciliation, exceptions and audit evidence.
- Agree pilot acceptance criteria, monitoring, support and a rollback plan,
  including handling changes entered after a cutoff and reconciliation of
  authoritative records. Trial restore and rollback before any cutoff.
- Compare alternatives with operators and decision-makers; record the
  approved option in a separate ADR, including release scope and data
  responsibilities. No cutover, parallel production integration or
  decommissioning without explicit authorization.

See [legacy integration or replacement discussion](https://hai-platform-feedback.userjot.com/feedback/p/legacy-hai-integration-or-replacement)
and [ADR-0011](adr/0011-analysis-first-legacy-transition.md).
