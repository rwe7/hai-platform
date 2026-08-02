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

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| What’s New / inbox as home | Makes updates the product; information becomes secondary |
| Aggressive “● Updated” chrome everywhere | Noise; trains anxiety scanning |
| Same density On-site as Prepare | Competes with the room |

## Consequences

- Event Home IA: workshop information sections first; dots mark updates;
  full section content with selective highlights.
- Future notification designs must subordinate to information navigation.
- UX Regression Reviews must check: information primary, changes annotations,
  On-site calm.

## Related documents

- [prototype/respect-attention-experiment.md](../prototype/respect-attention-experiment.md)
- [prototype/event-home.md](../prototype/event-home.md)
- [prototype/event-lifecycle.md](../prototype/event-lifecycle.md)
- [pdr/0001-every-event-has-a-home.md](0001-every-event-has-a-home.md)
- [process/ux-regression-review.md](../process/ux-regression-review.md)
