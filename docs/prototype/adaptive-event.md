# Adaptive Event

**Prototype information architecture** — concept and visibility rules.

The Event is the central object of Community Platform. Users experience
**one Event** that adapts to their relationship with it — not separate
“public”, “personal”, or “organizer” products.

Related: [PDR-0002 Adaptive Event](../pdr/0002-adaptive-event.md) ·
[event-lifecycle.md](event-lifecycle.md) ·
[event-home.md](event-home.md) · [PROTOTYPE.md](PROTOTYPE.md) ·
[scenarios.md](scenarios.md) ·
[001-event-details](../specs/events/001-event-details.md) ·
[domain-model.md](../domain-model.md)

**Status:** Architecture + runnable demos (Prototype v1.1).  
**PDR:** [PDR-0009 Event remembers participation](../pdr/0009-event-remembers-participation.md) ·
[PDR-0007 Recognize, don't relearn](../pdr/0007-recognize-dont-relearn.md) ·
[PDR-0006 One Event Page](../pdr/0006-one-event-page.md) ·
[PDR-0002](../pdr/0002-adaptive-event.md).

**Primary demo:** guided walkthrough `/prototype/walkthrough`
(complete product story).  
**Secondary:** Adaptive Event lenses `/prototype/adaptive-event` —
**one Event Page** that enriches for Visitor / Alex / Morgan (same hero,
section names, section order; relationship adds status, in-place ●
enrichments, or Organize).  
Storyboard: [adaptive-event-storyboard.md](adaptive-event-storyboard.md).  
Lifecycle: [event-lifecycle.md](event-lifecycle.md).

---

## Two dimensions

The Adaptive Event adapts along **two independent axes**. Neither creates
a second product.

```
                    LIFECYCLE PHASE
                 Discover · Prepare · On-site · Afterwards
                              │
         ┌────────────────────┼────────────────────┐
         │                    │                    │
R    Visitor              (matrix of             …
E    Participant           presentations)
L    Organizer
.    Administrator
```

| Dimension | Values | Answers |
|-----------|--------|---------|
| **Relationship** | Visitor · Participant · Organizer · Administrator | *Who am I to this Event?* |
| **Lifecycle** | Discover · Prepare · On-site · Afterwards | *Where is the workshop in time?* |

Examples:

- Visitor × Discover → Register-focused surface  
- Participant × Prepare → Same sections as Discover, enriched (Date & location ●, Downloads ●, …)  
- Participant × On-site → Same Event Page · focus on today’s schedule (quiet sections collapsed)  
- Organizer × Prepare → Same Event Page + Organize tools  
- Participant × Afterwards → Same Event Page · thank-you / photos / feedback focus

Relationship does not imply lifecycle. An organizer On-site still sees the
**same Event**, with ops tools quieted so the room stays primary.

---

## Why this change

The prototype currently presents (and stakeholders may describe) three
distinct destinations:

| Legacy framing | What it suggested |
|----------------|-------------------|
| **Event Details** | Public / marketing page |
| **My Event** / Event Home | Personal participant workspace |
| **Organizer Event** | Separate organizer surface |

That framing encourages the wrong mental model: multiple “versions” of
the same workshop, and navigation between them.

**Target framing:** there is one **Event**. What you see is determined by
your **relationship** to that Event (and your role). Sections appear,
emphasize, or stay quiet accordingly.

---

## Adaptive Event concept

```
                         ┌─────────────────────┐
                         │       Event         │
                         │  (one workspace)    │
                         └──────────┬──────────┘
                                    │
              adapts by relationship + role
                                    │
     ┌──────────┬──────────┬────────┴────┬──────────┬──────────┐
     ▼          ▼          ▼             ▼          ▼          ▼
  Visitor   Logged-in   Registered    Organizer  Admin     (…future)
            (not reg.)  participant
```

### Principles

1. **One Event identity** — same title, dates, location, series; same URL
   family in the long run (`/event/<id>` or equivalent).
2. **Relationship drives chrome** — primary call-to-action, What’s New,
   and management tools depend on who you are *to this Event*.
3. **Information lives with the Event** — date & location, downloads,
   organizer notes, registration status are sections of the Event, not
   parallel apps.
4. **Recognize, don't relearn** — section names, order, and layout stay
   stable across the lifecycle; registration enriches, it does not redesign.
5. **Not an inbox** — updates are changes *about the Event*, aggregated
   (e.g. What’s New) and marked on sections.
6. **Lists are indexes, not homes** — “My Events” (and future organizer
   lists) are ways to *find* an Event; opening an item opens **the Event**,
   adapted — not a different product called “My Event”.

### What is not a separate Event

| Term to retire (as a product) | Replacement |
|-------------------------------|-------------|
| Event Details (as a distinct app) | Event in **Visitor** / pre-registration presentation |
| My Event / Event Home (as a distinct app) | Event in **Registered participant** presentation |
| Organizer Event (as a distinct app) | Event in **Organizer** presentation |

The production spec [001-event-details](../specs/events/001-event-details.md)
remains valid as the **content requirements** for deciding whether to
attend; it becomes the visitor-facing *layer* of the adaptive Event, not
a forever-separate page type.

---

## User relationships to an Event

| Relationship | Meaning |
|--------------|---------|
| **Visitor** | Not authenticated (or treated as anonymous). Can browse what the series makes public. |
| **Logged-in user (not registered)** | Authenticated, no Registration (or only abandoned draft not treated as “in”). May start or resume registration when open. |
| **Registered participant** | Has a Registration in a meaningful state (draft in progress, submitted, confirmed, waiting list, etc.). The Event is “theirs” for ongoing prep. |
| **Organizer** | Organizes this Event or its Series; sees participant-facing truth plus management affordances. |
| **Administrator** | Platform / series admin; configuration and oversight beyond a single Event’s day-to-day run. |

A person may hold more than one relationship (e.g. organizer who is also
registered). **Presentation priority** (prototype recommendation):

1. Administrator tools (when acting in admin context)
2. Organizer tools (when acting in organizer context)
3. Registered participant experience
4. Logged-in, not registered
5. Visitor

Facilitator demos pick one primary lens via persona/scenario.

---

## Updated information architecture

```
Prototype Home (facilitator) — not part of the product
        │
        ▼
 My Events / lists (indexes only)
        │  select workshop
        ▼
 ┌──────────────────────────────────────┐
 │           Adaptive Event             │
 │                                      │
 │  Always-core sections (when present) │
 │  + relationship-specific sections    │
 │  + role tools (organizer / admin)    │
 └──────────────────────────────────────┘
        │
        ├── Registration journey (wizard) when starting / continuing
        └── In-section enrichments (same names as Discover)
```

### Entry paths (conceptual)

| Persona today | Entry | Opens |
|---------------|--------|--------|
| Alex | Discover Event | Adaptive Event · **Visitor / not registered** |
| Diana | My Events → Event | Adaptive Event · **Registered participant** |
| Morgan (planned) | Organizer list → Event | Adaptive Event · **Organizer** |
| Taylor (planned) | Admin prep → Event | Adaptive Event · **Administrator** |

### Stable section skeleton (Discover → Prepare)

Order stays fixed for recognition:

| Section | Purpose |
|---------|---------|
| **Organizers** | Who runs the workshop |
| **Description** | What to expect |
| **Requirements** | Who it is for — plus agreements / open items when registered |
| **Date & location** | When / where — plus travel choices when registered |
| **Accommodation** | Options — plus room / roommate / confirmation when registered |
| **Meals** | Kitchen offer — plus meal preference when registered |
| **Downloads** | Maps and packing — plus update notes when revised |
| **Price** | Transparent pricing — plus selected options / payment when registered |
| **Registration** | Register CTA (visitor) or status (participant) |

Personal summaries use a subordinate **Your participation** card inside
the same section ([PDR-0009](../pdr/0009-event-remembers-participation.md)).
They never replace the shared workshop content.

Optional: **What’s New** (collapsed overview). Organizer lens may add
**Organize** tools without renaming the skeleton above.

### Section model (extended / future)

| Section | Purpose |
|---------|---------|
| **What’s New** | Aggregated changes since last visit (relationship-aware) |
| **Agreements** | Required accepts (esp. during / around registration) |
| **Schedule** | Programme (future) |
| **Participants** | Connections / co-participants (future; privacy-bound) |
| **Feedback** | After the Event (future) |
| **Manage registrations** | Organizer workbench (future in prototype) |
| **Payments (ops)** | Organizer/admin payment overview (future) |
| **Configure Event** | Admin / lead-organizer setup (future) |

---

## Visibility matrix

Legend:

| Symbol | Meaning |
|--------|---------|
| **A** | Always shown when the Event has this content |
| **C** | Contextual — shown when relevant to relationship / state |
| **R** | Registered participant (and above, unless noted) |
| **O** | Organizer (and admin when in ops context) |
| **M** | Administrator / configuration context |
| **—** | Hidden / not in this relationship’s primary chrome |
| **\*** | See notes below the table |

### Core Event sections

| Section | Visitor | Logged-in (not reg.) | Registered | Organizer | Admin |
|---------|---------|----------------------|------------|-----------|-------|
| Overview (title, dates, place, description) | A | A | A | A | A |
| Organizers (who runs it) | A | A | A | A | A |
| Participation status / availability | A | A | C\* | A | A |
| Pricing | A\* | A\* | A\* | A | A |
| Requirements | A | A | C | A | A |
| Agreements (read) | A | A | C | A | A |
| What’s New | — | C\*\* | **C** (optional) | C\*\*\* | C |
| Registration (own status / actions) | **A** (Register) | C (start / resume) | **A** | C (as participant if also registered) | C |
| Date & location (public facts) | A | A | A | A | A |
| Date & location (arrival / pickup) | — | — | **C** (enrich in place) | A | A |
| Downloads | A | A | **A** (+ updates in place) | A | A |
| Accommodation (info) | C | C | **A** | A | A |
| Accommodation (allocation) | — | — | **C** (enrich in place) | A | A |
| Organizer notes (participant-facing) | —\* | —\* | **C** | A (incl. compose later) | A |
| Schedule | C | C | C | A | A |
| Participants | — | — | C | A | A |
| Feedback | — | — | C (after) | C (after) | C |

### Operations sections (same Event)

| Section | Visitor | Logged-in (not reg.) | Registered | Organizer | Admin |
|---------|---------|----------------------|------------|-----------|-------|
| Manage registrations | — | — | — | **A** | A |
| Payment management | — | — | — | **A** | A |
| Delivery / sync status | — | — | — | C | A |
| Configure Event (details, capacity, templates) | — | — | — | C | **A** |
| Preview as participant | — | — | — | C | C |

### Notes

\* **Visitor organizer notes / private logistics** — Series policy may
  expose limited public prep materials. Public Date & location, Downloads,
  and Accommodation **info** stay on Discover for recognition. Personal
  pickup, room allocation, and packing revisions appear as in-section
  enrichments after registration.

\*\* **What’s New for logged-in, not registered** — Optional: series news
  or “registration opened”; not the full post-registration feed.

\*\*\* **What’s New for organizers** — Ops-oriented aggregate (new
  registrations, unpaid, etc.) *or* the same participant-facing feed when
  previewing; do not model as a separate inbox product.

\* **Participation row for registered users** — Emphasize *their*
  registration state over marketing “spots left”, unless waitlist/capacity
  still matters.

\* **Pricing** — Always transparent when the Event publishes prices;
  optional components may depend on registration choices later.

### Primary question by relationship

| Relationship | Primary question the Event answers first |
|--------------|------------------------------------------|
| Visitor | “Is this for me, and can I register?” |
| Logged-in, not registered | “Shall I start or continue registration?” |
| Registered | **“What has changed since my last visit?”** (Prepare) |
| Organizer | “What needs my attention for this workshop?” |
| Administrator | “Is this Event correctly configured and healthy?” |

### Primary question by lifecycle (participant)

| Phase | Primary question |
|-------|------------------|
| Discover | “Is this for me?” |
| Prepare | “What changed — and what do I need before I arrive?” |
| On-site | “Where do I find practical info without leaving the workshop?” |
| Afterwards | “How do I reflect and stay connected?” |

### Lifecycle × relationship (participant / visitor emphasis)

| | Discover | Prepare | On-site | Afterwards |
|---|----------|---------|---------|------------|
| **Visitor** | Register + overview | — (usually registered by then) | Rare (public info only) | Soft series link |
| **Participant** | (becoming registered) | Same Event Page · enriched sections | Calm essentials | Feedback · leftovers |
| **Organizer** | Publish / open reg | Cohort ops | Quiet ops / day sheet | Close-out |
| **Admin** | Configure | Oversight | Exception only | Archive / templates |

Full phase design: [event-lifecycle.md](event-lifecycle.md).

---

## Mapping from today’s prototype

| Current prototype surface | Adaptive Event mapping |
|---------------------------|-------------------------|
| `/prototype/event/<id>` Event Details | Event · Visitor × Discover |
| `/prototype/my-events` | Index only → open Event |
| `/prototype/event/<id>/home` Event Home | Event · Participant × **Prepare** |
| `/prototype/event/<id>/onsite` | Event · Participant × **On-site** |
| `/prototype/event/<id>/section/...` | In-Event section focus (keep) |
| `/prototype/adaptive-event` | Relationship demo (same Event) |
| Registration wizard | Overlay / subflow of the same Event |

Facilitator Prototype Home and persona cards remain outside the product IA.

---

## Recommendations for prototype evolution

Ordered for demos and stakeholder clarity — **implementation later**.

1. **Unify the story in copy and docs first** (this document) — speak of
   one Event that adapts; stop promising three products.
2. **Single Event entry in demos** — Diana: My Events → *Event* (registered
   lens). Alex: open the *same* Event id (visitor lens). Avoid “open Event
   Home” vs “open Event Details” as competing brands; prefer “open the
   workshop” + visible relationship cue.
3. **Collapse routes when UI work resumes** — one primary Event route;
   relationship selects layout/sections. Keep section deep-links.
4. **Relationship badge in prototype chrome** — e.g. `Viewing as: Diana ·
   Registered` (alongside scenario indicator) so reviewers see adaptation.
5. **What’s New only when it earns attention** — strong for registered;
   subtle or absent for visitors; ops variant for organizers later.
6. **Organizer and admin as lenses on the same Event** — registration
   management and configuration are sections/tools, not `Organizer Event`
   URLs.
7. **Preserve 001-event-details content** — visitor lens must still answer
   decide-to-register questions; do not delete that information architecture,
   fold it into Overview / Participation / Pricing.
8. **Update scenarios** — Alex and Diana open the same fixture Event with
   different relationship; Morgan opens that Event with organizer sections
   enabled.
9. **Leave lists as lists** — My Events, organizer dashboards = indexes.
10. **Defer persistence** — adaptive visibility can stay fixture-driven
    until production auth and registrations exist.

---

## Definition of done (this document)

- [x] Adaptive Event concept defined
- [x] Relationships defined (visitor → administrator)
- [x] Visibility matrix for sections
- [x] Prototype IA updated toward one Event
- [x] Evolution recommendations recorded
- [x] Prepare / Adaptive Event share Discover section skeleton (v0.5)
- [ ] Full route unification — remaining standalone deep-links optional

---

## See also

- [event-lifecycle.md](event-lifecycle.md) — Discover · Prepare · On-site · Afterwards
- [event-home.md](event-home.md) — prior Event Home / What’s New detail
- [registration-workflow.md](registration-workflow.md) — registration subflow
- [architecture.md](../architecture.md) — system layers
