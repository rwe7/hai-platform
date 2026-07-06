# Interactive Scenario Prototype

**Prototype Version 0.2** (documentation foundation — not yet implemented)

The Interactive Scenario Prototype is a **user experience validation tool**
for organizers and participants. It comes **after** Version 1 specifications
are complete and **before** production implementation on HumHub.

Related documents:

- [architecture.md](architecture.md) — scenario repository, layers, facilitator mode
- [scenarios.md](scenarios.md) — predefined scenarios and demo data

Production context: [releases/v1.md](../releases/v1.md) · Domain: [domain-model.md](../domain-model.md)

---

## Purpose

The prototype validates **workflows, screens, and interactions** with real
users — not technical infrastructure.

**The prototype intentionally prioritizes UX validation over technical
correctness.** The goal is to learn from users, not to validate
infrastructure.

It is intended for:

- live demonstrations with stakeholders
- facilitator-led workshops
- usability testing sessions
- design review with organizers and participants

The prototype should **feel like a real application**: users navigate
freely, complete end-to-end journeys, and explore states that matter for
Version 1.

---

## Demo philosophy

The prototype is optimized for **demonstrations and collaborative UX
validation**.

- Reducing friction for switching scenarios is more important than
  simulating production behaviour.
- Any demonstration state should be reachable within **seconds**.
- Facilitators lead the session; participants focus on the application
  experience, not setup mechanics.
- It is acceptable to shortcut or simulate backend behaviour when that
  keeps the conversation about UX.

See [Facilitator mode](#facilitator-mode) and [architecture.md](architecture.md).

---

## What the prototype is not

The prototype is **not**:

- a technical spike for HumHub integration
- a proof of database schema or API design
- a staging environment with real data
- a substitute for production security or compliance testing
- a second frontend technology chosen for its own sake

Technical validation happens in the **production application** built on
HumHub with persistent storage and real integrations.

---

## How it differs from the production application

| Aspect | Prototype | Production (Version 1) |
|--------|-----------|------------------------|
| **Goal** | UX validation | Real HAI workshop operations |
| **Priority** | UX over technical correctness | Correctness, security, auditability |
| **Persistence** | In-memory scenario repository | MySQL via HumHub repositories |
| **Authentication** | Predefined users, one-click switch | Real login and sessions |
| **State** | Loaded from scenarios; reset on switch | Stored and auditable |
| **Integrations** | Simulated (delivery, email, payments) | Delivery Framework, mailer, payment lifecycle |
| **Data** | Curated mock data | Live participant data |
| **Hosting** | HumHub-based dev install (no DB required) | Apache + HumHub + database |
| **Conceptual reuse** | Workflows, IA, terminology, domain model | Full module implementation |

### Shared presentation and domain

The prototype should strive to reuse as much **presentation logic** and
**domain concepts** as practical.

Production UI will eventually be constrained by HumHub, Yii2 widgets,
layouts, and navigation. Identical pixel-perfect UI between prototype and
production is **not** a goal.

What matters is **conceptual consistency**:

- same workflows and screen purposes
- same terminology and information architecture
- same domain model
- same user mental models

The **domain model** and **repository abstractions** can be shared
confidently. Presentation code may evolve during HumHub integration.

See [architecture.md](architecture.md) for the repository pattern and
migration path.

---

## Core concepts

### Scenario

A **scenario** is a complete, predefined application state: events,
registrations, profiles, payments, announcements, and available users.

Scenarios are organised primarily around **user roles and workflows**
(participant, organizer, administrator), not isolated technical states.

Switching scenarios **replaces the entire state** — as if opening a fresh
demo with a known starting point.

### Scenario repository

The **scenario repository** is the prototype's persistence layer. It
initializes state from scenario definitions and holds all mutations in
memory until reset or scenario change.

The application uses the same repository interfaces as production; only
the implementation differs:

```
EventRepository
    ↓
ScenarioRepository   (prototype — in-memory)

EventRepository
    ↓
HumHubRepository     (production — database)
```

The application layer does not know where data comes from.

No database, no server-side persistence.

### Active user

Each scenario defines one or more **predefined users** (participant,
organizer, administrator). The UI provides **one-click user switching**
without login flows.

### Facilitator mode

The person leading a demonstration is not the same as the **active user**
inside the scenario.

**Facilitator mode** provides prototype-only controls (scenario selection,
user switching, **State**, reset). These controls do not exist in production.

See [Facilitator mode](#facilitator-mode).

---

## Facilitator mode

Facilitator mode separates **demo leadership** from **in-scenario role
play**.

| Actor | Role |
|-------|------|
| **Facilitator** | Runs the workshop; uses prototype toolbar |
| **Active user** | The persona shown in the application (participant, organizer, …) |
| **Observers** | Stakeholders watching or trying flows on a device |

**Facilitator-only controls** (prototype chrome, not production UI):

- **Scenario selection** — jump to a role/workflow starting point
- **User switching** — change active persona in one click
- **State** — set registration/payment position (Draft, Submitted,
  Confirmed, Waiting List, Payment Pending, Paid)
- **Reset scenario** — restore current scenario's initial state

Controls live in the **facilitator toolbar**, always available during
demonstrations. See [architecture.md](architecture.md#facilitator-toolbar).

---

## No production backend

The prototype must **not** require:

- a database
- authentication infrastructure
- external integrations (legacy HAI delivery, payment providers)
- email delivery
- background jobs or queues

Behaviour is simulated using mock data and in-memory repositories.

---

## Technology approach

The prototype should **prefer the production technology stack** (HumHub,
PHP modules, Yii2 views) whenever this does not significantly slow down
development.

The prototype exists to validate UX, **not** to introduce a second
frontend technology. Avoid committing to a separate SPA or static-only
stack unless an ADR records a compelling reason.

Implementation likely extends the existing HumHub install with prototype
modules and scenario-backed repositories, without enabling MySQL for
business data.

---

## Version 1 coverage

The prototype should demonstrate Version 1 participant, organizer, and
administrator journeys described in [releases/v1.md](../releases/v1.md),
using the functional specifications in [docs/specs/](../specs/) as the
source of screen and workflow requirements.

Post-v1 features (discovery, recommendations, messaging) remain out of
scope unless added explicitly to a scenario for exploration.

---

## Success criteria

The prototype documentation (and later implementation) succeeds when:

- organizers can walk through registration management without explanation
- participants can complete registration and profile tasks on mobile
- facilitators can switch scenarios and users in seconds during a demo
- any demonstration state is reachable within seconds
- feedback from sessions produces actionable changes to specs or design
- conceptual assets (workflows, IA, domain model) carry forward to HumHub modules

---

## Relationship to the repository

| Artifact | Location (planned) |
|----------|-------------------|
| Prototype documentation | `docs/prototype/` (this section) |
| Production specs | `docs/specs/` |
| Production modules | `modules/` on HumHub |
| Prototype implementation | HumHub modules + scenario repository (within or beside `modules/`) |

When implementation begins, add an ADR if the prototype's technical
layout differs materially from this plan.

---

## Next steps (Prototype v0.2)

1. Confirm scenario catalog with stakeholders ([scenarios.md](scenarios.md)).
2. Implement scenario repository and facilitator toolbar per [architecture.md](architecture.md).
3. Build screens against Version 1 specs on the HumHub stack; test on mobile.
4. Run facilitated sessions; capture findings in `docs/todo/` or spec revisions.

**Do not implement until v0.2 implementation is explicitly approved.**
