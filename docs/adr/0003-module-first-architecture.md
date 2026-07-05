# ADR-0003 Module-first Architecture

Status: Accepted  
Date: 2026-07-05

## Context

Business functionality spans registration, profiles, events, agreements,
payments, communication, and legacy delivery. HumHub offers a module
system; the alternative is modifying HumHub core or building a parallel
application layer.

Patching HumHub core creates upgrade pain and mixes upstream code with
domain logic. A separate application would duplicate auth, UI, and
content infrastructure HumHub already provides.

## Decision

1. **All custom functionality** is implemented as HumHub modules under
   **`modules/`** in this repository.

2. Modules follow HumHub marketplace conventions:
   - namespace `humhub\modules\<moduleId>`
   - `Module.php`, `config.php`, `module.json`

3. Modules are loaded via **`HUMHUB_CONFIG__PARAMS__MODULE_AUTOLOAD_PATHS`**
   in `humhub/.env` (set by `scripts/setup-dev.ps1`).

4. **HumHub core is never modified** for domain features (see ADR-0001).

5. Each module should own a **well-defined part of the domain**; cross-module
   communication uses documented interfaces or domain events.

## Consequences

**Positive**

- Modules can be enabled/disabled in HumHub administration.
- Upstream HumHub updates remain feasible.
- Repository structure mirrors domain boundaries.

**Negative**

- Module boundaries must be designed upfront to avoid circular dependencies.
- Some HumHub limitations may require creative extension rather than core patches.

**Neutral**

- Third-party dev tools (e.g. `modules/devtools/`) are optional, gitignored,
  and cloned by setup script when needed.

See also: [docs/architecture.md](../architecture.md), [docs/development.md](../development.md)
