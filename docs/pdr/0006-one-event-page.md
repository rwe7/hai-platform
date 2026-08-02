# PDR-0006 — One Event Page

Status: Accepted  
Date: 2026-08-02

## Context

Even with Adaptive Event (PDR-0002) and Event Home (PDR-0001), the
prototype still presented **Discover** and **Event Home** as different
page designs. After registration, the workshop felt like a jump into
another module.

That undermines the product story: relationship changes; the Event does
not.

## Decision

**There is only one Event Page.**

It is rendered in different **contexts** (relationship × lifecycle):

- Visitor  
- Registered participant (Prepare)  
- Participant On-site  
- Participant Afterwards  
- Organizer  
- Administrator  

Contexts reveal different capabilities while preserving the same visual
identity: hero, title, date, location, description, organizers,
requirements, pricing, practical information, layout, and typography.

Crossing registration **enriches** the page (status, What’s New, personal
participation summaries inside sections — see PDR-0009 — organizer tools).
It does not replace the application.

Internally: **Event Page + Context Renderer** — not separate Discover /
Event Home / Organizer products.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Separate Discover vs Event Home designs | Feels like two apps after register |
| Replace public content with a prep dashboard | Loses workshop identity; harder “same Event” |
| Parallel organizer dashboard URL as the mental model | Breaks one-Event framing |

## Consequences

- Prototype Adaptive Event demo must keep one page structure across lenses.
- Attention guidance (PDR-0004) adds highlights — it does not duplicate or
  replace stable information.
- Future production IA should prefer adaptive sections on one Event surface.
- Walkthrough scaffolding may still step through time; the Event surface
  should remain recognizably the same workshop.

## Related documents

- [pdr/0001-every-event-has-a-home.md](0001-every-event-has-a-home.md)
- [pdr/0002-adaptive-event.md](0002-adaptive-event.md)
- [pdr/0003-event-lifecycle.md](0003-event-lifecycle.md)
- [pdr/0004-respect-the-users-attention.md](0004-respect-the-users-attention.md)
- [pdr/0009-event-remembers-participation.md](0009-event-remembers-participation.md)
- [prototype/adaptive-event.md](../prototype/adaptive-event.md)
