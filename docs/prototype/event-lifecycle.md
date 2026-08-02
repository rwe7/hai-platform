# Event Lifecycle

How a workshop evolves on Community Platform — **one Event**, many moments.

Theme: *One Event. One Community. One evolving experience.*

Central principle:

> The platform should never compete with the workshop for the
> participant’s attention.

Related: [PDR-0003 Event Lifecycle](../pdr/0003-event-lifecycle.md) ·
[adaptive-event.md](adaptive-event.md) ·
[adaptive-event-storyboard.md](adaptive-event-storyboard.md) ·
[respect-attention-experiment.md](respect-attention-experiment.md)

---

## Overview

| Phase | When | Participant mood |
|-------|------|------------------|
| **Discover** | Before commitment | Curious, deciding |
| **Prepare** | After registration, before arrival | Getting ready |
| **On-site** | During the workshop | Present, in the room |
| **Afterwards** | After the workshop ends | Reflecting, connecting |

The Event does **not** become a different product in each phase.
Sections appear, quiet down, or change emphasis. The home stays one home.

```
Discover ──► Prepare ──► On-site ──► Afterwards
   │            │           │            │
   └────────────┴───────────┴────────────┘
              same Adaptive Event
```

Lifecycle is **independent** of relationship (Visitor / Participant /
Organizer / Administrator). See [adaptive-event.md](adaptive-event.md#two-dimensions).

---

## Discover

### Target audience

- Visitors and logged-in people who are not yet registered
- People sharing a link or browsing a series

### Primary user goal

Decide whether this workshop is for them — and start registration if yes.

### Information architecture

Emphasize:

- Overview (what / when / where)
- Participation & requirements
- Pricing
- Agreements (readable)
- Primary action: **Register**

De-emphasize or hide:

- What’s New (prep feed)
- Room allocation, pickup logistics
- Organizer ops tools
- Post-event feedback

### Design principles

- Answer decide-to-attend questions on one calm surface
- Do not overwhelm with prep materials meant for confirmed participants
- Mobile-first; clear Register CTA

---

## Prepare

### Target audience

- Registered participants (confirmed, submitted, waiting list as relevant)
- Organizers preparing the cohort

### Primary user goal

**Participant:** “What do I need before I arrive — and what changed?”  
**Organizer:** “Is everyone ready? What still needs attention?”

### Information architecture

Emphasize:

- **What’s New** (aggregated changes — not an inbox)
- Registration status
- Date & location, Downloads, Accommodation
- Organizer notes (as Event content)

Organizer lens (same Event): Participants, Waiting List, Payments,
Announcements (ops) — without renaming the Event.

### Design principles

- Respect attention: highlight what changed; leave the rest quiet
- Information lives with the Event
- Platform accompanies preparation; it does not nag like email

Prototype: Diana’s Event Home (Prepare phase).

---

## On-site

### Target audience

- Participants physically at the workshop
- Organizers running the day

### Primary user goal

Have practical information **available when needed** — without pulling
attention away from the lived experience.

### Information architecture

Calm, sparse Event Home. Suggested areas:

- Today’s schedule
- Venue map
- Meals
- Downloads (essentials only)
- Emergency contact
- Workshop announcements (few, high-signal)

Avoid as primary chrome:

- Notification centers
- Inboxes
- Chat
- Dense What’s New feeds
- Marketing / “spots left” noise

### Design principles

> “This is here when you need it.”

- Intentionally calm visual hierarchy
- Few actions; large touch targets for essentials
- The workshop is the main event — the platform is a quiet companion
- Never compete with the circle, the session, or the facilitators

Prototype: On-site Event Home screen (`/prototype/event/<id>/onsite`).

---

## Afterwards

### Target audience

- Participants who attended
- Organizers closing the loop
- Community continuing relationships

### Primary user goal

Reflect, find leftovers (photos, notes), reconnect — without demanding
daily engagement.

### Information architecture

Emphasize:

- Feedback / reflection (when offered)
- Shared materials or photos (when available)
- Soft links back to the community / series
- What’s New only for rare post-event updates

De-emphasize:

- Date & location (arrival) and packing
- Registration urgency
- On-site logistics

### Design principles

- Gentle re-entry; no pressure
- Support community after the workshop ends
- Still the **same Event** — now in an after phase

Prototype: minimal Afterwards Event Home
(`/prototype/event/<id>/afterwards`) and walkthrough step 5
(`/prototype/walkthrough/afterwards`).

---

## Cross-phase principles


1. **One Event identity** — same title, place, community through all phases.
2. **Lifecycle adapts emphasis** — it does not fork into new apps.
3. **Attention budget** — densest interaction in Discover/Prepare; lightest On-site.
4. **Community over transactions** — registration is a doorway, not the product.
5. **Organizer and participant share one Event** — different relationship lenses.

---

## Prototype mapping (v0.4)

Primary path: **Walk through one workshop**
→ `/prototype/walkthrough` (full product story).

| Phase | In the walkthrough |
|-------|--------------------|
| Discover | Visitor · Alex registers · Diana registers |
| Prepare | Alex · Home · then Diana · Home |
| On-site | Diana |
| Afterwards | Diana · then Morgan · Taylor · Again |

Secondary: Adaptive Event (relationship lenses at one moment).

---

## Success check

Reviewers should say some version of:

> “This is not an event registration system.
> It is one home for a workshop that naturally evolves before, during and
> after the event.”
