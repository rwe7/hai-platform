# ADR-0005 Event Details Visual Baseline

Status: Accepted  
Date: 2026-08-02

## Context

The Interactive Scenario Prototype needs a stable visual reference before
the Registration workflow and further screens are built. Redesigning
Event Details repeatedly would slow UX validation with organizers.

## Decision

1. The current **Event Details** screen in `modules/prototype` is the
   **visual baseline** for the prototype (layout, typography, colour,
   CTA patterns, mobile-first density).
2. Further Event Details work is limited to **minor refinements** unless
   usability feedback requires a deliberate redesign (then update this ADR).
3. New prototype screens (starting with Registration) should reuse the
   same visual language and module layout.

## Consequences

**Positive**

- Clear design reference for ChatGPT / Workspace Agent collaboration.
- Faster iteration on Registration without revisiting Event Details look.

**Neutral**

- Screenshots under `tools/screenshots/` document the baseline for reviews.
