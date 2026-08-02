# PDR-0009 — The Event remembers personal participation

Status: Accepted  
Date: 2026-08-02

## Context

The Event Page already communicates public workshop information well
(PDR-0001, PDR-0006). After registration, participants still had to
remember what they entered during registration — room preferences,
meals, travel choices, payment options — or open a separate summary.

That treats registration as a form that ends, instead of as the start of
a lasting relationship with the workshop.

## Decision

**The Event is both the shared home of the workshop and the
participant’s personal record of participation.**

Personal participation state appears **inside** the relevant Event
sections as small, visually subordinate summaries. It answers:

- What did I choose?
- What has been confirmed?
- What is my current status?

There is **no** separate “My Registration” page. Crossing registration
enriches the Event Page; it does not open another product surface.

Examples of in-section personal summaries:

| Section | Personal summary may show |
|---------|---------------------------|
| Accommodation | Room type, roommate, confirmation |
| Meals | Meal preference, organizer confirmation |
| Date & location | Pickup / backcheck / arrival choices |
| Price | Selected options, price breakdown, payment status |
| Requirements | Submitted agreements, missing items |

Public workshop content remains primary. Personal cards are secondary
and sit **directly under the section heading** (participant state first).

**Language:** Personal progress uses business transitions
(Assigned, Confirmed, Accepted, Paid, Received) with natural timing
(“Assigned yesterday”, “Registration accepted on 2 Aug”).

**Event** changes use `Updated · <date>` on workshop content only
(PDR-0004). Never label a personal state transition as “Updated.”

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Separate “My Registration” page | Splits memory away from the Event; contradicts One Event Page |
| Replace public sections with personal dashboard | Loses shared workshop identity (PDR-0007) |
| Show personal data only in a global status panel | Detaches choices from the section they belong to |

## Consequences

- Prototype participant lenses (Prepare / Adaptive participant) show
  scenario personal summaries in place.
- No backend required for the prototype — scenario fixtures supply state.
- Production design should keep personal participation on the Event
  surface, not invent a parallel registration archive UX.
- UX reviews ask: can a participant answer booking / preference /
  payment questions without leaving the Event Page?

## Related documents

- [pdr/0001-every-event-has-a-home.md](0001-every-event-has-a-home.md)
- [pdr/0005-enter-once-reuse-everywhere.md](0005-enter-once-reuse-everywhere.md)
- [pdr/0006-one-event-page.md](0006-one-event-page.md)
- [pdr/0007-recognize-dont-relearn.md](0007-recognize-dont-relearn.md)
- [prototype/adaptive-event.md](../prototype/adaptive-event.md)
- [specs/registration/002-registration-data.md](../specs/registration/002-registration-data.md)
