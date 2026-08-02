# PDR-0008 — Focus, not page changes

Status: Accepted  
Date: 2026-08-02

## Context

After Recognize, don't relearn (PDR-0007), Discover and Prepare shared one
Event Page. On-site and Afterwards still felt like different applications
because the **visual focus** — hero, primary card, first sections — was
replaced by entirely new layouts.

Infrequent visitors need the page to stay familiar. What should change is
**what the eye notices today**, not the map of the workshop.

## Decision

**The Event Page should never be replaced. It should change its focus.**

Lifecycle phases adapt by modifying only:

- Hero emphasis (lede, summary strip, status)
- A primary focus panel (e.g. today’s schedule; thank-you actions)
- Highlight or quiet existing sections (●, collapse)
- Available actions

Section **names**, **order**, and **layout** of the Event body remain.

On-site and Afterwards are focus states of the same page — not redesigned
products.

## Alternatives considered

| Alternative | Why rejected |
|-------------|--------------|
| Dedicated On-site / Afterwards apps | Breaks recognition (PDR-0007) |
| Hide all non-phase sections | Removes landmarks people rely on |
| Reorder sections per phase | Breaks spatial memory |

## Consequences

- Prototype uses `EventPageFocus` + shared `_discover_content`
- UX reviews compare Discover / Prepare / On-site / Afterwards as four
  states of one page
- Phase content may appear in a focus panel **above** the stable skeleton,
  not instead of it

## Related documents

- [pdr/0007-recognize-dont-relearn.md](0007-recognize-dont-relearn.md)
- [pdr/0006-one-event-page.md](0006-one-event-page.md)
- [pdr/0003-event-lifecycle.md](0003-event-lifecycle.md)
