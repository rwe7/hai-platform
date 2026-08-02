# PDR-0002 — Adaptive Event

Status: Accepted  
Date: 2026-08-02

## Context

Early prototype framing presented distinct destinations — Event Details
(public), Event Home (participant), organizer surfaces — that stakeholders
could read as three products for one workshop.

That mental model encourages the wrong question (“which app do I open?”)
instead of the right one (“who am I to this Event, and where are we in
time?”).

## Decision

**There is one Adaptive Event.**

Users experience one Event that adapts along two independent dimensions:

| Dimension | Answers |
|-----------|---------|
| **Relationship** | Visitor · Participant · Organizer · Administrator — *Who am I to this Event?* |
| **Lifecycle** | Discover · Prepare · On-site · Afterwards — *Where is the workshop in time?* |

Neither dimension creates a second product. Sections appear, emphasize,
or stay quiet. The Event identity stays one.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Separate public / personal / organizer apps | Fragments identity; harder to teach “one workshop” |
| Role-based sites with different URLs as the mental model | Navigation between products instead of adaptation within one Event |
| Lifecycle alone without relationship | Cannot explain organizer vs participant on the same weekend |

## Consequences

- Prototype demos should keep the same Event title/identity when switching
  lenses or phases.
- Organizer and administrator tools are relationship lenses on the same
  Event (or series), not a different product world.
- Specs and IA should prefer adaptive visibility over parallel “modes”
  that feel like forks.
- Strengthened by [PDR-0006 One Event Page](0006-one-event-page.md): one
  page structure enriched by context, not separate Discover / Home designs.

## Related documents

- [prototype/adaptive-event.md](../prototype/adaptive-event.md)
- [prototype/adaptive-event-storyboard.md](../prototype/adaptive-event-storyboard.md)
- [pdr/0001-every-event-has-a-home.md](0001-every-event-has-a-home.md)
- [pdr/0003-event-lifecycle.md](0003-event-lifecycle.md)
- [specs/events/001-event-details.md](../specs/events/001-event-details.md)
