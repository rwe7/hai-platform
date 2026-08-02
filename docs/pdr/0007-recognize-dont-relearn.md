# PDR-0007 — Recognize, don't relearn

Status: Accepted  
Date: 2026-08-02

## Context

Many HAI participants are older adults (50+, 60+, 70+) who may visit the
platform only a few times a year. They rely on **visual recognition** and
**spatial memory** more than on reading and relearning interfaces.

Even after One Event Page (PDR-0006), participant surfaces still risked
feeling like a different application — new section names (e.g. Travel),
new navigation, new layout — so people who had visited Discover before
registration could not find “where things live.”

## Decision

**Recognize, don't relearn.**

Users should immediately recognize a workshop they have already visited.
The platform preserves spatial memory by keeping stable across the Event
lifecycle:

- Hero and Event title  
- Section **names** and **order**  
- Typography, layout, visual rhythm, information hierarchy  

Registration changes the **relationship**. It must not change the user’s
**mental map**.

Enrich sections in place. Do not replace Discover with a different Event
Home information architecture.

Inside a personalized section, recognition follows a stable sequence:

1. **My information** — personal progress under the heading  
2. **Workshop information** — shared Event content  
3. **Event changes** — `Updated · …` only when the workshop itself changed  

Personal progress uses different words (Assigned, Confirmed, Accepted).
That keeps the mental map stable while making “what happened to me?”
distinct from “what changed on the Event?” (PDR-0004).

Examples of stable names: Organizers, Requirements, Date & Location,
Accommodation, Meals, Downloads, Price, Registration.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Separate “prep dashboard” after register | Forces relearning; fails older infrequent users |
| Rename sections for participants (Travel vs Date & Location) | Breaks spatial memory |
| Collapse familiar sections by default | Hides landmarks people rely on to orient |
| Mixing personal state and updates in one “enrichment” block | Forces users to decode competing meanings |

## Consequences

- Event Page + context enrichments (PDR-0006) must keep Discover’s section
  skeleton visible.
- Attention markers (PDR-0004) annotate within stable sections — not as
  a competing section language.
- UX Regression Reviews must ask: “Would someone who visited six months
  ago still know where everything is?” and “Can they tell workshop /
  mine / changed without a legend?”
- Prototype walkthrough Prepare steps use the same Event Page as Discover.

## Related documents

- [pdr/0006-one-event-page.md](0006-one-event-page.md)
- [pdr/0004-respect-the-users-attention.md](0004-respect-the-users-attention.md)
- [pdr/0001-every-event-has-a-home.md](0001-every-event-has-a-home.md)
- [process/ux-regression-review.md](../process/ux-regression-review.md)
