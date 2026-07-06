# Prototype Architecture

How the Interactive Scenario Prototype is structured, how state flows,
and how this design supports migration to the production HumHub
application.

Overview: [README.md](README.md) · Scenarios: [scenarios.md](scenarios.md)

---

## Design intent

The prototype validates **user experience**, not infrastructure.

**The prototype intentionally prioritizes UX validation over technical
correctness.**

Architecture priorities:

1. **Believable application behaviour** — complete workflows, realistic copy and data.
2. **Deterministic demonstrations** — any scenario can be restored instantly.
3. **Shared domain language** — same concepts as [domain-model.md](../domain-model.md).
4. **Minimize conceptual throw-away** — preserve workflows, navigation, terminology, information architecture, and domain model.
5. **Production stack first** — HumHub / PHP modules unless an ADR says otherwise.
6. **Repository abstraction** — application code independent of data source.

---

## Demo philosophy

The prototype is optimized for demonstrations and collaborative UX
validation.

- Switching scenarios quickly matters more than simulating production behaviour.
- Any demonstration state should be reachable within seconds.
- Facilitator controls are first-class, not an afterthought.

---

## Layer model

The prototype mirrors the production layering described in
[architecture.md](../architecture.md), with the persistence layer
implemented as a scenario repository:

```
┌─────────────────────────────────────────────────────────┐
│  Presentation (UI)                                      │
│  HumHub views/widgets where practical; mobile-first     │
│  + Facilitator toolbar (prototype-only)                 │
├─────────────────────────────────────────────────────────┤
│  Application / workflows                                │
│  Registration flow, organizer actions, status display   │
│  Uses repository interfaces — no data-source knowledge  │
├─────────────────────────────────────────────────────────┤
│  Domain model                                           │
│  Person, Event, Registration, Agreement, Payment, …     │
├─────────────────────────────────────────────────────────┤
│  Repositories                                           │
│  EventRepository, RegistrationRepository, …             │
│       ↓ prototype          ↓ production (later)         │
│  ScenarioRepository        HumHubRepository             │
└─────────────────────────────────────────────────────────┘
```

### Presentation layer

- Implements Version 1 screens per functional specifications.
- **Prefers HumHub/Yii2 views and widgets** so layout and navigation
  constraints appear early.
- Mobile-first; desktop acceptable for organizer views.
- **Prototype-only chrome:** facilitator toolbar (see below).
- Strives for conceptual consistency with production; identical UI is not required.

### Application layer

- Coordinates multi-step workflows (registration draft → submit, organizer
  confirm → mock delivery).
- Depends on **repository interfaces**, not concrete storage.
- Simulates integrations at repository or service boundary.
- Validation mirrors production **where UX depends on it**; security
  rules are omitted.

### Domain model

- Same **business concepts** as production: Person, Event, Registration,
  Requirement, Agreement, Payment status, etc.
- Shared confidently between prototype and production.
- Expressed in PHP types suitable for HumHub modules; keep domain rules
  free of prototype-only APIs.

### Scenario repository (prototype persistence)

The scenario repository **implements the same interfaces** as future
HumHub-backed repositories.

**Today:**

```
EventRepository
    ↓
ScenarioRepository   (loads from scenario fixtures, holds in-memory state)
```

**Later:**

```
EventRepository
    ↓
HumHubRepository     (ActiveRecord / MySQL)
```

The application layer does not know which implementation is active.

**Replaces (at the infrastructure boundary):**

- database access for business entities
- authentication/session store for demo users
- email, payment, and delivery gateways (simulated responses)

**Typical operations:**

- `loadScenario(id)` — replace entire application state from fixture
- `get*` / `save*` via domain repositories backed by in-memory store
- `resetScenario()` — restore current scenario's initial snapshot
- `setActiveUser(userId)` — switch acting person without login
- `listScenarios()` / `listUsersInScenario()` / `setState(state)` — facilitator toolbar

---

## Scenario repository behaviour

### Initialization

1. Application starts with a **default scenario** (e.g. first-time participant).
2. Scenario repository deep-clones the scenario's **initial state**.
3. Domain repositories read/write against that store.
4. UI renders from repositories + active user context.

### User interactions

- Actions mutate **only the in-memory store** behind repositories.
- No HTTP APIs for business data in the prototype.

### Reset

- **Reset scenario** — restore initial snapshot of the *current* scenario.
- **Switch scenario** — discard all mutations; load another scenario entirely.
- **Browser refresh** — default full reset to scenario initial state.
  Short-lived session tolerance may be added in v0.2 if workshops need
  it; must not persist across days or users.

### Active user switching

- One-click switch updates navigation, permissions, and displayed identity.
- No password, no token, no server round-trip.
- Distinct from facilitator mode (see below).

---

## Facilitator mode

Facilitator mode is for the **person leading the demonstration**, not for
in-app personas.

| Control | Purpose |
|---------|---------|
| Scenario selection | Jump to a role/workflow starting point |
| User switching | Change active participant/organizer/admin persona |
| State | Set registration/payment position (Draft, Submitted, Confirmed, Waiting List, Payment Pending, Paid) |
| Reset scenario | Undo exploratory clicks; restore known state |

These controls are **prototype-only** and will not ship in production.

Facilitators may run workshops while observers interact with the same
device or follow on screen. Facilitator toolbar remains accessible
without logging out or reloading.

---

## Facilitator toolbar

A persistent **facilitator toolbar** makes workshops smoother than
login/logout sequences.

Example layout:

```
─────────────────────────────────────────────────
 Prototype

 Scenario:  ▼ Returning participant

 User:       ▼ Diana

 State:      ▼ Submitted

 [ Reset scenario ]

─────────────────────────────────────────────────
```

**State** values: Draft, Submitted, Confirmed, Waiting List, Payment
Pending, Paid. See [scenarios.md](scenarios.md#scenario-state-values).

**Requirements:**

- Always visible in facilitator mode (or one tap to reveal on mobile).
- Scenario and user changes take **one action** each.
- Current scenario and user labels are human-readable.
- Safe mid-demo — switching always yields a known good state.
- Visually distinct from production UI so users know they are in a demo.

Production application will **not** include this toolbar.

---

## Technical states inside scenarios

States such as **Waiting List**, **Payment Pending**, or **Paid** are
not top-level scenarios. They are selected via the facilitator **State**
control, set in scenario fixture data, or reached through in-session
interaction (e.g. submit registration).

See [scenarios.md](scenarios.md) for the role-based catalog.

---

## Mock data and integrations

### Mock data

- Realistic names, dates, amounts, and German/English copy for HAI pilot.
- Consistent cross-entity references.
- Defined in scenario fixtures consumed by scenario repository.

Suggested layout (illustrative):

```
modules/<prototype>/scenarios/
  participant-first-time.php
  participant-returning.php
  organizer-registration-management.php
  ...
```

### Simulated integrations

| Production capability | Prototype behaviour |
|----------------------|---------------------|
| Email / announcements | In-app notification list; optional “email simulated” indicator |
| Payment provider | Status on registration; facilitator sets **State** (e.g. Payment Pending, Paid) |
| Delivery Framework | Success dialog with mock export summary |
| Legacy HAI sync | Not connected; copy explains delivery is simulated |

---

## What is explicitly out of scope

- Real authentication (OAuth, passwords, DB sessions)
- Multi-tenant data isolation
- Concurrent users or collaborative editing
- Production-grade export integrity
- GDPR retention, audit logs, backup
- MySQL for prototype business data

---

## Migration path to production

The prototype is designed to **minimize conceptual throw-away**, not to
promise zero code churn.

**Important reusable assets:**

- workflows
- navigation patterns
- terminology
- information architecture
- domain model
- repository interfaces

**May evolve during HumHub integration:**

- specific Yii2 widget usage
- layout markup
- asset bundling
- some view templates

| Prototype artifact | Production target |
|-------------------|-------------------|
| Domain model | PHP models / value objects in `modules/` |
| Repository interfaces | Same interfaces, `HumHubRepository` implementations |
| Workflow / application services | Module services + controllers |
| Views (where aligned) | HumHub views + assets |
| Scenario fixtures | Test fixtures or seed scripts |
| Scenario repository | Replaced by HumHub + MySQL repositories |
| Facilitator toolbar | Removed |

**Recommended discipline:**

- Application code depends on repository interfaces only.
- Keep facilitator logic out of domain and application layers.
- Track screen-to-spec mapping in module or scenario metadata.
- Record stack choices in [docs/adr/](../adr/).

---

## Technology approach

**Prefer the production stack:** HumHub modules, PHP, Yii2 views.

Do **not** default to a separate SPA or static-only frontend. The
prototype validates UX in the same technical context as Version 1
where practical.

A thin prototype module (or modules) can register scenario repositories
via HumHub configuration without a database connection for domain data.

---

## Non-functional notes

- **Performance** — in-memory; instant scenario switches.
- **Privacy** — mock data only; no real participant information.
- **Accessibility** — follow mobile-first spec goals.
- **Testing** — repository and workflow tests without a database.

---

## Open decisions (for v0.2 implementation)

To be resolved when implementation starts:

- Exact module layout (`modules/prototype/` vs feature modules with scenario backend)
- sessionStorage policy on browser refresh
- Whether facilitator toolbar is fixed header vs collapsible drawer on mobile

Document resolutions in an ADR when decided.
