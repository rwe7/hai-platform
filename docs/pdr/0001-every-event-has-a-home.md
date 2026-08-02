# PDR-0001 — Every Event has a Home

Status: Accepted  
Date: 2026-08-02

## Context

Traditional event software often treats a workshop as a registration
destination: a public page, then a form, then little continuity. Organizers
and participants navigate separate “products” for marketing, personal
prep, and ops.

Community Platform exists for recurring communities. Participants need a
stable place for *this* workshop before, during, and after — not only a
funnel into a transaction.

## Decision

**Every Event has a Home.**

The Event is the central object. After someone belongs to a workshop
(typically after registration), Event Home is their primary place for
that Event’s information and next steps.

Registration is a doorway. The product is the ongoing Event home and the
community around it.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Registration as the product center | Reduces Community Platform to an event form; weak after submit |
| Separate public site vs “member portal” | Fragments one workshop into multiple apps |
| Inbox / feed as the home | Competes with workshop information; see PDR-0004 |

## Consequences

- Discover remains the **public** face of the Event (decide to join).
- Event Home is the **participant** home after commitment.
- Lifecycle and relationship change what the home emphasizes — they do
  not create a second product (PDR-0002, PDR-0003).
- Future features should ask: “Does this strengthen the Event’s home?”

## Related documents

- [prototype/event-home.md](../prototype/event-home.md)
- [prototype/adaptive-event.md](../prototype/adaptive-event.md)
- [prototype/PROTOTYPE.md](../prototype/PROTOTYPE.md)
- [domain-model.md](../domain-model.md)
- [reviews/chatgpt-review-package-v0.4.md](../reviews/chatgpt-review-package-v0.4.md)
