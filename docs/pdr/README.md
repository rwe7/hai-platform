# Product Decision Records

Lightweight records of significant **product** decisions — why Community
Platform is designed the way it is.

PDRs are similar in spirit to [Architecture Decision Records](../adr/README.md),
but they capture **product thinking**, not technical implementation.

---

## Purpose

A Product Decision Record captures:

- the problem
- the alternatives considered
- the decision
- the reasoning
- expected consequences

Implementation details belong in specs, ADRs, and modules.

PDRs document product philosophy. Over time this collection should become
the institutional memory of Community Platform: not only *what* the
product does, but *why*.

---

## Format

Each PDR is a single markdown file: `NNNN-short-title.md`.

```markdown
# PDR-NNNN — Title

Status: Proposed | Accepted | Superseded
Date: YYYY-MM-DD

## Context
What problem or tension led to this decision?

## Decision
What was decided?

## Alternatives considered
What else was considered, and why rejected?

## Consequences
How does this affect future design?

## Related documents
Prototype · Specifications · Reviews · ADRs
```

Keep PDRs short. Link to detailed docs instead of duplicating them.

Future Product & UX Reviews may reference PDRs instead of repeating
rationale.

---

## Index

| PDR | Title | Status |
|-----|-------|--------|
| [0001](0001-every-event-has-a-home.md) | Every Event has a Home | Accepted |
| [0002](0002-adaptive-event.md) | Adaptive Event | Accepted |
| [0003](0003-event-lifecycle.md) | Event Lifecycle | Accepted |
| [0004](0004-respect-the-users-attention.md) | Respect the User's Attention | Accepted |
| [0005](0005-enter-once-reuse-everywhere.md) | Enter long-lived information once. Reuse it everywhere. | Accepted |
| [0006](0006-one-event-page.md) | One Event Page | Accepted |
| [0007](0007-recognize-dont-relearn.md) | Recognize, don't relearn | Accepted |
| [0008](0008-focus-not-page-changes.md) | Focus, not page changes | Accepted |
| [0009](0009-event-remembers-participation.md) | The Event remembers personal participation | Accepted |

New PDRs use the next sequential number. Update this index when adding one.

---

## Related process

| Document | Role |
|----------|------|
| [adr/](../adr/) | Technical / process architecture decisions |
| [process/ux-regression-review.md](../process/ux-regression-review.md) | Preserve strengths when refactoring UX |
| [reviews/product-ux-review-template.md](../reviews/product-ux-review-template.md) | Product & UX Review template |
