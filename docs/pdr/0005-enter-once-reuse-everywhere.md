# PDR-0005 — Enter long-lived information once. Reuse it everywhere.

Status: Accepted  
Date: 2026-08-02

## Context

Recurring community workshops ask participants for the same long-lived
details repeatedly: contact, languages, dietary preferences, emergency
contacts. That friction signals a transactional system, not a community
platform.

Community Platform is built for people who return. Profile reuse is a
core product idea, not a convenience feature.

## Decision

**Enter long-lived information once. Reuse it everywhere.**

- Long-lived participant data belongs to a reusable **profile**.  
- Event-specific data (arrival, accommodation, workshop questions) is
  collected per registration.  
- Returning participants should immediately see that most profile fields
  are already known (“Welcome back”) and only event-specific work remains.

Demonstrated in Prototype v0.4 by contrasting Alex (first-time empty
profile) with Diana (same workshop, reused profile) inside the main
walkthrough — not as a separate demo.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Re-enter everything per event | High friction; contradicts recurring-community vision |
| Silent pre-fill with no contrast | Harder for reviewers/users to notice the benefit |
| Profile reuse as an optional “advanced” feature | Too central to bury |

## Consequences

- Registration Step 1 is profile-centric; later steps are event-specific.
- Specs for profiles and registration must keep this split clear.
- Demos should show first-time vs returning contrast when teaching the
  principle.
- Future integrations must not force re-collection of long-lived fields
  without cause.

## Related documents

- [specs/profiles/001-profile-management.md](../specs/profiles/001-profile-management.md)
- [specs/registration/001-registration-workflow.md](../specs/registration/001-registration-workflow.md)
- [prototype/registration-workflow.md](../prototype/registration-workflow.md)
- [prototype/PROTOTYPE.md](../prototype/PROTOTYPE.md)
- [prototype/adaptive-event-storyboard.md](../prototype/adaptive-event-storyboard.md)
