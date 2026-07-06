# Prototype Scenarios

Predefined scenarios for the Interactive Scenario Prototype.

Scenarios are organised around **user roles and workflows**, not isolated
technical states. Registration and payment states (Draft, Submitted, Paid,
etc.) are selected via the facilitator **State** control — not as separate
scenarios.

Architecture: [architecture.md](architecture.md) · Overview: [README.md](README.md)

---

## Scenario design principles

1. **Role and workflow first** — facilitators choose a workflow, not a technical state.
2. **One scenario = one starting story** — complete initial application state.
3. **Self-contained** — all entities needed for the workflow are present.
4. **Realistic** — believable HAI workshop pilot data.
5. **Spec-aligned** — every scenario references Version 1 specifications.
6. **Independent** — switching scenarios never merges state from the previous one.

The **five role-based scenarios** below are complete for Prototype v0.2
until the first usability workshop.

---

## Scenario template

Use this structure for every scenario in the catalog.

```markdown
### <Scenario title>

| | |
|---|---|
| **ID** | `<scenario-id>` |
| **Toolbar label** | <Human-readable label> |

**Purpose**
<Why this scenario exists; what UX question it answers.>

**Primary persona**
<Default active user: name, role, user key.>

**Switchable users**
<Other personas available in this scenario, if any.>

**Starting state**
<Default Scenario State when the scenario loads (see State values).>

**Primary workflow**
<Step-by-step journey the facilitator typically demonstrates.>

**Expected outcome**
<What the user should understand or confirm after the demo.>

**Related Version 1 specifications**
- [spec-id](path) — <what this scenario validates>
```

---

## Scenario State values

The facilitator toolbar **State** control sets the registration/payment
position for the active user's primary registration (where applicable).

| State | Meaning |
|-------|---------|
| Draft | Registration started, not submitted |
| Submitted | Registration submitted, awaiting organizer action |
| Confirmed | Registration confirmed by organizer |
| Waiting List | Event full; participant on waiting list |
| Payment Pending | Registration accepted; payment not yet received |
| Paid | Payment received |

Changing **State** updates in-memory data instantly so facilitators can
demo any position without navigating the full workflow.

States not applicable to a scenario (e.g. event preparation) disable or
hide the State control.

---

## Core scenario catalog

### First-time participant

| | |
|---|---|
| **ID** | `participant-first-time` |
| **Toolbar label** | First-time participant |

**Purpose**

Validate how a new person discovers an event, understands requirements,
and begins registration with a minimal profile.

**Primary persona**

Alex (`alex`) — participant, no prior registrations.

**Switchable users**

None (single-persona scenario).

**Starting state**

No active registration. **State** control defaults to *Draft* when the
facilitator begins the registration workflow, or can be preset to any
state for mid-flow demos.

**Primary workflow**

1. Browse event details for an upcoming HAI workshop.
2. Review participation requirements and agreements.
3. Start registration and complete profile fields.
4. Accept agreements and submit (or save draft).

**Expected outcome**

Participants and stakeholders agree that a first-time user can understand
the event and start registration on mobile without guidance.

**Related Version 1 specifications**

- [001-event-details](../specs/events/001-event-details.md) — event information screen
- [001-registration-workflow](../specs/registration/001-registration-workflow.md) — registration start, draft, submit
- [002-registration-data](../specs/registration/002-registration-data.md) — data collected during registration
- [001-profile-management](../specs/profiles/001-profile-management.md) — profile fields during registration
- [001-participation-requirements](../specs/requirements/001-participation-requirements.md) — requirements presentation
- [001-agreements](../specs/agreements/001-agreements.md) — agreement acceptance
- [002-event-pricing](../specs/events/002-event-pricing.md) — pricing visible on event details

---

### Returning participant

| | |
|---|---|
| **ID** | `participant-returning` |
| **Toolbar label** | Returning participant |

**Purpose**

Validate profile reuse and faster registration for someone who already
participated in a prior event.

**Primary persona**

Diana (`diana`) — participant with completed profile and registration history.

**Switchable users**

None.

**Starting state**

**State:** *Submitted* (registration in progress for a new event; profile
pre-filled). Facilitator may switch to *Paid*, *Payment Pending*,
*Waiting List*, or *Confirmed* via the State control.

**Primary workflow**

1. Open profile — review pre-filled information.
2. Start or continue registration for a new workshop.
3. Submit with minimal additional input.
4. View registration and payment status.

**Expected outcome**

Stakeholders confirm that returning participants save time and see clear
status after registering.

**Related Version 1 specifications**

- [001-profile-management](../specs/profiles/001-profile-management.md) — profile review and update
- [001-registration-workflow](../specs/registration/001-registration-workflow.md) — registration and status
- [002-registration-data](../specs/registration/002-registration-data.md) — pre-filled registration data
- [001-payment-lifecycle](../specs/payments/001-payment-lifecycle.md) — payment status display
- [001-event-details](../specs/events/001-event-details.md) — event context for new registration
- [002-event-pricing](../specs/events/002-event-pricing.md) — pricing on event details

---

### Registration management

| | |
|---|---|
| **ID** | `organizer-registration-management` |
| **Toolbar label** | Registration management |

**Purpose**

Validate how organizers review, filter, confirm, and deliver registrations
for an upcoming workshop.

**Primary persona**

Morgan (`morgan`) — organizer.

**Switchable users**

Diana (`diana`) — participant (switch to see participant view of the same event).

**Starting state**

Fixture contains registrations in multiple states. **State** control sets
the highlighted registration row or filters the list when useful.
Default list view shows *Draft*, *Submitted*, *Confirmed*, and *Waiting
List* examples.

**Primary workflow**

1. Open registration list; filter and sort.
2. Review participant details for a submitted registration.
3. Confirm registration.
4. Run simulated delivery to legacy system.
5. Send an organizer announcement (in-app).

**Expected outcome**

Organizers confirm they can manage a workshop's registrations efficiently
on desktop or mobile.

**Related Version 1 specifications**

- [001-registration-management](../specs/organizers/001-registration-management.md) — list, filters, actions
- [002-registration-data](../specs/registration/002-registration-data.md) — participant detail review
- [001-registration-workflow](../specs/registration/001-registration-workflow.md) — registration statuses
- [001-delivery-framework](../specs/integration/001-delivery-framework.md) — simulated delivery
- [002-organizer-announcements](../specs/communication/002-organizer-announcements.md) — announcements
- [001-event-details](../specs/events/001-event-details.md) — event context

---

### Payment management

| | |
|---|---|
| **ID** | `organizer-payment-management` |
| **Toolbar label** | Payment management |

**Purpose**

Validate how organizers and participants understand payment status and
follow up on outstanding payments.

**Primary persona**

Morgan (`morgan`) — organizer.

**Switchable users**

Casey (`casey`) — participant (switch to participant payment view).

**Starting state**

**State:** *Payment Pending* for Casey's registration; fixture includes
at least one *Paid* registration for comparison.

**Primary workflow**

1. Organizer opens payment overview for the event.
2. Identifies pending and completed payments.
3. Switch to Casey — participant sees payment status and next steps.
4. Facilitator sets **State** to *Paid* to demo confirmation transition.

**Expected outcome**

Organizers and participants agree that payment status is clear and
actionable without a live payment provider.

**Related Version 1 specifications**

- [001-payment-lifecycle](../specs/payments/001-payment-lifecycle.md) — payment states and display
- [002-event-pricing](../specs/events/002-event-pricing.md) — pricing context
- [001-registration-management](../specs/organizers/001-registration-management.md) — organizer access to registrations
- [001-registration-workflow](../specs/registration/001-registration-workflow.md) — registration linkage
- [002-registration-data](../specs/registration/002-registration-data.md) — participant detail context

---

### Event preparation

| | |
|---|---|
| **ID** | `admin-event-preparation` |
| **Toolbar label** | Event preparation |

**Purpose**

Validate how an administrator or lead organizer prepares event details,
capacity, requirements, agreements, and pricing before registration opens.

**Primary persona**

Taylor (`taylor`) — administrator / lead organizer.

**Switchable users**

None.

**Starting state**

Event in preparation; no or minimal registrations. **State** control not
applicable (no registration to position).

**Primary workflow**

1. Configure event details (title, dates, location, description).
2. Set capacity and pricing.
3. Define participation requirements.
4. Configure agreements for the event.
5. Open registration (or preview participant view).

**Expected outcome**

Organizers confirm that event setup is understandable and complete before
participants register.

**Related Version 1 specifications**

- [001-event-details](../specs/events/001-event-details.md) — event configuration and display
- [002-event-pricing](../specs/events/002-event-pricing.md) — pricing setup
- [001-participation-requirements](../specs/requirements/001-participation-requirements.md) — requirements setup
- [001-agreements](../specs/agreements/001-agreements.md) — agreements setup
- [001-registration-workflow](../specs/registration/001-registration-workflow.md) — registration open/closed behaviour

---

## Scenario selector labels

| ID | Toolbar label |
|----|----------------|
| `participant-first-time` | First-time participant |
| `participant-returning` | Returning participant |
| `organizer-registration-management` | Registration management |
| `organizer-payment-management` | Payment management |
| `admin-event-preparation` | Event preparation |

---

## User switching matrix

| Scenario | Switchable users | Typical demo pattern |
|----------|------------------|----------------------|
| participant-first-time | alex | Single-user walkthrough |
| participant-returning | diana | Profile reuse; change **State** for status screens |
| organizer-registration-management | morgan, diana | Organizer acts, then view as Diana |
| organizer-payment-management | morgan, casey | Organizer payment view, then Casey |
| admin-event-preparation | taylor | Preparation workflow |

**Requirement:** one tap from facilitator toolbar; display name and role badge.

---

## Version 1 specification coverage

Every in-scope Version 1 spec is exercised by at least one scenario:

| Specification | Scenario(s) |
|---------------|-------------|
| [001-event-details](../specs/events/001-event-details.md) | First-time participant, Returning participant, Registration management, Event preparation |
| [002-event-pricing](../specs/events/002-event-pricing.md) | First-time participant, Returning participant, Payment management, Event preparation |
| [001-registration-workflow](../specs/registration/001-registration-workflow.md) | All except Event preparation (reference only) |
| [002-registration-data](../specs/registration/002-registration-data.md) | First-time participant, Returning participant, Registration management, Payment management |
| [001-profile-management](../specs/profiles/001-profile-management.md) | First-time participant, Returning participant |
| [001-participation-requirements](../specs/requirements/001-participation-requirements.md) | First-time participant, Event preparation |
| [001-agreements](../specs/agreements/001-agreements.md) | First-time participant, Event preparation |
| [001-registration-management](../specs/organizers/001-registration-management.md) | Registration management, Payment management |
| [001-payment-lifecycle](../specs/payments/001-payment-lifecycle.md) | Returning participant, Payment management |
| [001-delivery-framework](../specs/integration/001-delivery-framework.md) | Registration management |
| [002-organizer-announcements](../specs/communication/002-organizer-announcements.md) | Registration management |

Post-v1 specs (e.g. [001-event-discovery](../specs/discovery/001-event-discovery.md),
[001-contextual-communication](../specs/communication/001-contextual-communication.md))
are out of prototype scope unless explicitly added after the first workshop.

---

## Mock data guidelines

### Events

- Primary **HAI Workshop** event shared across scenarios where possible.
- Consistent title and series; vary capacity and dates per scenario.
- Align with [001-event-details](../specs/events/001-event-details.md).

### People

- Fictional names; diverse, respectful examples.
- Profiles match [001-profile-management](../specs/profiles/001-profile-management.md) and [002-registration-data](../specs/registration/002-registration-data.md).

### Registrations

- Explicit links: person ↔ event ↔ **State** ↔ payment.
- Terminology matches registration and payment specs.

---

## Validation checklist (per scenario)

- [ ] Loads without errors; initial screen is obvious
- [ ] Facilitator toolbar: scenario, user, state, reset work correctly
- [ ] All predefined users switch correctly
- [ ] Primary workflow completable without dead ends
- [ ] **State** control updates UI as expected
- [ ] Reset restores exact starting state
- [ ] Mobile layout usable on phone-sized viewport
- [ ] No real PII; no production integrations
- [ ] All related Version 1 specifications listed in scenario template

---

## Feedback capture

After facilitated sessions:

- [docs/todo/inbox.md](../todo/inbox.md) — quick notes
- [docs/specs/](../specs/) — behaviour changes after review
- [docs/adr/](../adr/) — architecture changes only

Prototype shortcuts are not spec changes without explicit review.
