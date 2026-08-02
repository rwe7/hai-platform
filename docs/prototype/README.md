# Interactive Scenario Prototype

**Prototype Version 1.0** — user validation (static GitHub Pages).

The Interactive Scenario Prototype is a **user experience validation tool**
for organizers and participants. It comes **after** Version 1 specifications
are complete and **before** (or alongside early) production implementation
on HumHub.

### Start here

| Document | Purpose |
|----------|---------|
| [PROTOTYPE.md](PROTOTYPE.md) | Community Platform Prototype overview (welcome, scope, personas) |
| [DEMO-GUIDE.md](DEMO-GUIDE.md) | Facilitator demo walkthrough *(skeleton — content to follow)* |
| [EXECUTIVE-SUMMARY.md](EXECUTIVE-SUMMARY.md) | Stakeholder summary *(skeleton — content to follow)* |
| [architecture.md](architecture.md) | Scenario repository, layers, facilitator mode |
| [scenarios.md](scenarios.md) | Predefined scenarios and demo data |
| [registration-workflow.md](registration-workflow.md) | Participant registration screen flow |
| **[adaptive-event.md](adaptive-event.md)** | Adaptive Event · relationship + lifecycle |
| [event-lifecycle.md](event-lifecycle.md) | Discover · Prepare · On-site · Afterwards |
| [adaptive-event-storyboard.md](adaptive-event-storyboard.md) | **Primary demo storyboard** · continuous walkthrough |
| [respect-attention-experiment.md](respect-attention-experiment.md) | “Respect attention” UX experiment (Diana) |
| [event-home.md](event-home.md) | Earlier Event Home notes (maps into adaptive Event) |
| [releases/](releases/) | Prototype release notes |
| [../pdr/](../pdr/) | **Product Decision Records** (product philosophy) |
| [../process/ux-regression-review.md](../process/ux-regression-review.md) | **UX Regression Review** (mandatory before iteration complete) |
| [../reviews/product-ux-review-template.md](../reviews/product-ux-review-template.md) | Product & UX Review template |
| [../reviews/chatgpt-review-package-v0.5.md](../reviews/chatgpt-review-package-v0.5.md) | ChatGPT review package (v0.5) |
| [../reviews/chatgpt-review-package-v0.6.md](../reviews/chatgpt-review-package-v0.6.md) | Architecture validation handoff (v0.6, pre-focus) |
| [../reviews/chatgpt-review-package-v0.7.md](../reviews/chatgpt-review-package-v0.7.md) | Focus validation handoff (v0.7) |
| [../reviews/chatgpt-review-package-v0.8.md](../reviews/chatgpt-review-package-v0.8.md) | Consistency polish handoff (v0.8) |
| [../reviews/user-validation-guide.md](../reviews/user-validation-guide.md) | **User validation / observation sessions** |
| [../reviews/chatgpt-review-package-v0.9.md](../reviews/chatgpt-review-package-v0.9.md) | User-validation preparation handoff (v0.9) |
| [../reviews/event-page-information-architecture-review.md](../reviews/event-page-information-architecture-review.md) | One adaptive Event Page? IA matrix |
| [../reviews/prototype-navigation-map.md](../reviews/prototype-navigation-map.md) | Complete navigation map |
| [../reviews/product-principles-validation.md](../reviews/product-principles-validation.md) | PDR experience validation |

Latest release: [../releases/v1.0-user-validation.md](../releases/v1.0-user-validation.md).  
Public URL: https://rwe7.github.io/hai-platform/  
Validation kit: [../user-validation/](../user-validation/)  
Deploy: [../deployment/github-pages.md](../deployment/github-pages.md)

Production context: [releases/v1.md](../releases/v1.md) · Domain: [domain-model.md](../domain-model.md)

Visual baseline: Event Details ([ADR-0005](../adr/0005-event-details-visual-baseline.md)).  
Module layout: [ADR-0004](../adr/0004-prototype-module-layout.md).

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
| **Authentication** | Predefined users / personas (no login) | Real login and sessions |
| **State** | Loaded from scenarios; reset on switch | Stored and auditable |
| **Integrations** | Simulated (delivery, email, payments) | Delivery Framework, mailer, payment lifecycle |
| **Data** | Curated mock data | Live participant data |
| **Hosting** | HumHub-based dev install (no DB for demo data) | Apache + HumHub + database |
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

No database, no server-side persistence for prototype business data.

### Active user / persona

Each scenario defines one or more **predefined users** (participant,
organizer, administrator). Prototype Home and the scenario indicator make
**personas** (Alex, Diana, Morgan, Taylor) the primary labels during demos.

A full one-click **user switch** control in a facilitator toolbar is
planned; today facilitators pick a persona from Prototype Home.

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
| **Facilitator** | Runs the workshop; uses prototype chrome |
| **Active user** | The persona shown in the application (participant, organizer, …) |
| **Observers** | Stakeholders watching or trying flows on a device |

**Facilitator-only controls** (prototype chrome, not production UI):

- **Scenario selection** — Prototype Home (persona cards); later also toolbar
- **User switching** — planned one-click control in the toolbar
- **State** — set registration/payment position (Draft, Submitted,
  Confirmed, Waiting List, Payment Pending, Paid) — planned
- **Reset scenario** — restore current scenario's initial state — planned

See [architecture.md](architecture.md#facilitator-toolbar) and the
practical steps in [PROTOTYPE.md](PROTOTYPE.md).

---

## No production backend

The prototype must **not** require:

- a database for demo business data
- authentication infrastructure for personas
- external integrations (legacy HAI delivery, payment providers)
- email delivery
- background jobs or queues

Behaviour is simulated using mock data and in-memory repositories.

---

## Technology approach

The prototype **uses the production technology stack** (HumHub, PHP
modules, Yii2 views). Implementation lives in `modules/prototype/`
([ADR-0004](../adr/0004-prototype-module-layout.md)).

The prototype exists to validate UX, **not** to introduce a second
frontend technology.

---

## Version 1 coverage

The prototype should demonstrate Version 1 participant, organizer, and
administrator journeys described in [releases/v1.md](../releases/v1.md),
using the functional specifications in [docs/specs/](../specs/) as the
source of screen and workflow requirements.

What is already demoable today is listed in [PROTOTYPE.md](PROTOTYPE.md)
and [releases/v0.4-alpha-1.md](releases/v0.4-alpha-1.md).

Post-v1 features (discovery, recommendations, messaging) remain out of
scope unless added explicitly to a scenario for exploration.

---

## Success criteria

The prototype succeeds when:

- organizers can walk through registration management without explanation
- participants can complete registration and profile tasks on mobile
- facilitators can switch scenarios and users in seconds during a demo
- any demonstration state is reachable within seconds
- feedback from sessions produces actionable changes to specs or design
- conceptual assets (workflows, IA, domain model) carry forward to HumHub modules

### Product Decision Records

Core product principles are recorded as PDRs under
[docs/pdr/](../pdr/). Prefer linking a PDR in reviews and stories instead
of re-explaining rationale.

Start with: [Every Event has a Home](../pdr/0001-every-event-has-a-home.md) ·
[Adaptive Event](../pdr/0002-adaptive-event.md) ·
[Event Lifecycle](../pdr/0003-event-lifecycle.md) ·
[Respect attention](../pdr/0004-respect-the-users-attention.md) ·
[Enter once, reuse everywhere](../pdr/0005-enter-once-reuse-everywhere.md).

### UX Regression Review (mandatory)

Before a major prototype iteration is complete, run a
[UX Regression Review](../process/ux-regression-review.md).

Improving the overall product story must not unintentionally weaken an
individual phase (e.g. Discover’s purpose: help visitors *decide*).

Every [Product & UX Review](../reviews/product-ux-review-template.md)
must include a UX Regression Review section.

---

## Relationship to the repository

| Artifact | Location |
|----------|----------|
| Prototype documentation | `docs/prototype/` |
| Prototype release notes | `docs/prototype/releases/` |
| Production specs | `docs/specs/` |
| Production modules | `modules/` on HumHub |
| Prototype implementation | `modules/prototype/` |

---

## Next steps

Start at Prototype Home → **Walk through one workshop**.

See [PROTOTYPE.md](PROTOTYPE.md), [adaptive-event-storyboard.md](adaptive-event-storyboard.md),
and [releases/v0.4-alpha-1.md](releases/v0.4-alpha-1.md).
