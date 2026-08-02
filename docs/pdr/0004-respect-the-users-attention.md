# PDR-0004 — Respect the User's Attention

Status: Accepted  
Date: 2026-08-02

## Context

Event systems often center “what’s new” — feeds, badges, and update lists —
as the primary navigation. That trains people to hunt for changes instead
of finding information (travel, materials, registration status).

For Community Platform, especially near and during a workshop, attention
is scarce. The product must guide focus without becoming the main event.

Prototype work (including the Diana Event Home experiment) validated a
clearer model, later adopted as a product principle in Prototype v0.4.

## Decision

**Respect the user’s attention.**

- Users navigate to **information**.  
- Changes are **annotations**, not destinations.  
- What’s New (or equivalent) is **optional** — never the primary navigation.  
- On-site, the platform must stay calm and must **not compete** with the
  workshop for attention.

On the Event Page, information stays visually distinct so layers do not
compete:

| Layer | Answers | Visual language |
|-------|---------|-----------------|
| Shared workshop information | What is this Event? | Normal section typography |
| Personal participant state | What is my status / progress? | Summary card under the heading |
| Event timeline changes | What changed on the workshop? | Inline `Updated · <date>` on Event content |

**Two independent timelines**

1. **Event timeline** — the workshop evolves (shuttle time, dinner time,
   new download, schedule). Annotate with `Updated · …` on the affected
   Event information.
2. **Personal participation timeline** — the participant’s relationship
   progresses (room assigned, payment confirmed, registration accepted).
   Describe the **business transition** inside the personal card
   (Assigned / Confirmed / Accepted / Paid / Received). Never label
   personal progress as “Updated.”

The Event changes. The participant progresses. These are different
concepts and must not share the same linguistic pattern.

Structure and placement carry meaning. Labels only clarify remaining
ambiguity. Do **not** put a separate “What’s New” block inside sections.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| What’s New / inbox as home | Makes updates the product; information becomes secondary |
| Aggressive “● Updated” chrome everywhere | Noise; trains anxiety scanning |
| Same density On-site as Prepare | Competes with the room |
| Separate Updates list inside each section | Competes with personal state and workshop content |
| Calling personal transitions “Updated” | Confuses Event evolution with participation progress |

## Consequences

- Event Page IA: workshop information primary; personal state first inside
  personalized sections; Event changes as short inline annotations.
- Personal state transitions use business verbs — not “Updated.”
- Future notification designs must subordinate to information navigation.
- UX Regression Reviews must check: Event update vs personal progress are
  obvious without a legend; On-site stays calm.

## Related documents

- [prototype/respect-attention-experiment.md](../prototype/respect-attention-experiment.md)
- [prototype/event-home.md](../prototype/event-home.md)
- [prototype/event-lifecycle.md](../prototype/event-lifecycle.md)
- [pdr/0001-every-event-has-a-home.md](0001-every-event-has-a-home.md)
- [pdr/0007-recognize-dont-relearn.md](0007-recognize-dont-relearn.md)
- [pdr/0009-event-remembers-participation.md](0009-event-remembers-participation.md)
- [process/ux-regression-review.md](../process/ux-regression-review.md)
