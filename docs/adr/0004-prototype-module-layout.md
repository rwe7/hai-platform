# ADR-0004 Prototype Module Layout

Status: Accepted  
Date: 2026-08-02

## Context

Prototype documentation leaves open whether Interactive Scenario Prototype
code lives in `modules/prototype/` or in feature modules with a scenario
backend. Implementation of the first Event Details screen requires a
concrete home for scenario fixtures and presentation code.

## Decision

1. Prototype implementation lives in **`modules/prototype/`** as a standard
   HumHub module (`humhub\modules\prototype`).
2. Scenario fixtures and the scenario repository live under that module
   (`scenarios/`).
3. Pages use a **module-owned layout** (not HumHub’s authenticated shell)
   so screens are reachable without login and feel like a real app during
   UX demos.
4. Application code reads business data only through repository interfaces
   backed by the scenario repository (no database for domain data).

## Consequences

**Positive**

- Clear boundary between prototype chrome and production modules.
- Matches the planned layout in [docs/prototype/README.md](../prototype/README.md).
- Guest-accessible demo URLs without enabling HumHub guest mode globally.

**Negative**

- Some view markup may later move into feature modules during production
  migration.

**Neutral**

- Facilitator toolbar can be added to the same module later without
  touching HumHub core.
