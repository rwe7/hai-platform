# Event Home (Prototype) — historical notes

> **Superseded conceptually** by [adaptive-event.md](adaptive-event.md).
>
> Community Platform treats an **Event** as a **single adaptive workspace**.
> “Event Home” was an intermediate name for the **registered-participant
> lens** of that Event — not a second product beside “Event Details” or
> “Organizer Event”.

This page retains What’s New and journey notes useful for the current
prototype UI until routes are unified.

Related: [adaptive-event.md](adaptive-event.md) · [PROTOTYPE.md](PROTOTYPE.md) ·
[scenarios.md](scenarios.md) ·
[001-contextual-communication](../specs/communication/001-contextual-communication.md) ·
[002-organizer-announcements](../specs/communication/002-organizer-announcements.md)

---

## Concept (legacy wording → adaptive Event)

After a participant selects a workshop from **My Events** (an **index**),
they open **the Event** in the registered-participant presentation.

That presentation is organised around **information areas**, not messages.

Design goal for registered participants:

> “I want to know what changed about my workshop.”

Not:

> “I have received another message.”

Organizer notes, packing-list revisions, travel updates, and room
allocations are **changes to the Event**, surfaced in **What’s New** and
as unread markers on sections.

---

## Information architecture

Target IA: [adaptive-event.md](adaptive-event.md).

Current prototype still uses separate routes (to be collapsed later):

```
Prototype Home (facilitator)
    │
    ├── Alex → Event (visitor lens) → Registration…
    │
    └── Diana → My Events (index) → Event (registered lens)
                    │
                    └── Same Event Page as Discover
                        (enriched Date & location, Accommodation, …)
```

### My Events

Index of workshops. Selecting a row opens **the Event** (adapted), not a
different application named “My Event”.

### Primary sections (registered lens = Discover skeleton)

| Area | Role |
|------|------|
| **Date & location** | Public facts + arrival / pickup enrichments |
| **Accommodation** | Options + personal allocation when published |
| **Downloads** | Materials + revision notes |
| **Registration** | Status and workshop-specific choices |
| **What’s New** | Optional aggregated overview (not the primary nav) |

Visibility for other relationships: see the matrix in
[adaptive-event.md](adaptive-event.md#visibility-matrix).

---

## What’s New

Aggregated view of everything that changed since the participant’s last
visit (prototype: curated fixture list).

Examples:

- Updated travel information
- New organizer note
- Packing list revised
- Room allocation published

Each item points to the **section** it belongs to — not a message thread.

---

## Unread indicators

Sections show a marker when they contain unread updates (e.g. Travel ●).

---

## Participant journey

### First-time (Alex)

1. Open the Event (visitor / not-registered lens).
2. Decide and start registration.
3. After confirmation, the same Event appears under My Events and opens
   in the registered lens.

### Returning (Diana)

1. My Events → open the Event (registered lens).
2. Answer: what changed since last visit?
3. Open What’s New or a marked section.

---

## Prototype routes (current implementation)

| Screen | Route | Adaptive mapping |
|--------|--------|------------------|
| My Events | `/prototype/my-events` | Index |
| Event (registered UI) | `/prototype/event/<id>/home` | Registered lens |
| Section | `/prototype/event/<id>/section/<section>` | In-Event focus |
| Event (visitor UI) | `/prototype/event/<id>` | Visitor lens |

---

## Out of scope (until UI evolution)

- Unifying visitor and registered into one adaptive Event route
- Organizer / admin lenses on the same Event
- Real read/unread persistence

See [Recommendations](adaptive-event.md#recommendations-for-prototype-evolution).
