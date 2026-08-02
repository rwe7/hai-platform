# PDR-0003 — Event Lifecycle

Status: Accepted  
Date: 2026-08-02

## Context

A workshop is not a single moment. Needs differ when someone is deciding,
preparing, in the room, or reflecting afterward. Without an explicit
lifecycle, products either stay stuck in “registration mode” or invent
disconnected post-event tools.

Community Platform must support the full arc without becoming a different
application each weekend.

## Decision

**One Event evolves through lifecycle phases:**

1. **Discover** — decide whether to join  
2. **Prepare** — get ready after registration  
3. **On-site** — calm companion during the workshop  
4. **Afterwards** — reflection and continued community  

The Event does not become a different product in each phase. Emphasis
changes; the home stays one home.

Lifecycle is independent of relationship (PDR-0002).

Central constraint:

> The platform should never compete with the workshop for the
> participant’s attention.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Registration + email only after submit | No continuous home; community drops after the form |
| Always-dense “portal” across all phases | Competes with the room On-site; overwhelms Discover |
| Separate post-event community product | Breaks “same Event” continuity |

## Consequences

- Discover must remain a real decision surface, not a stub (see UX
  Regression Review).
- On-site must stay intentionally quiet.
- Afterwards may start minimal but must exist so the lifecycle closes.
- Prototype walkthroughs should follow one Event through time.

## Related documents

- [prototype/event-lifecycle.md](../prototype/event-lifecycle.md)
- [prototype/adaptive-event.md](../prototype/adaptive-event.md)
- [pdr/0002-adaptive-event.md](0002-adaptive-event.md)
- [pdr/0004-respect-the-users-attention.md](0004-respect-the-users-attention.md)
- [process/ux-regression-review.md](../process/ux-regression-review.md)
