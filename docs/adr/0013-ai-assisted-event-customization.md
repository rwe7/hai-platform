# ADR-0013 AI-assisted, bounded event customization

Status: Proposed  
Date: 2026-12-29

## Context

The platform should remain maintainable when its original developer is no
longer available. A competent successor using a capable AI tool (not a
specific vendor or a particular chat history) should be able to understand
the system from its versioned documentation and make ordinary workshop
changes without editing unrelated platform code.

A full CMS or generic form builder is not justified for infrequent
structural changes. Conversely, recurring organizer operations must remain
usable without AI. Event-specific variations must not compromise the
consistent Event Home, registration integrity, or privacy.

## Proposed decision

1. Keep common application services, business invariants, the UI shell,
   and persistence in the existing module architecture.
2. Provide a narrow, documented, versioned event customization contract:
   an Event Series package with explicit Event-specific overrides.
   Packages contain declarative configuration, localized content, and
   approved assets; configurable registration fields bind to the core
   model or typed, event-scoped extension properties.
3. Allow ordinary content and supported field variations without changing
   core code or migrating the database. A new generic capability or
   business invariant is a separate reviewed platform change, not a local
   extension.
4. Prefer version-controlled, AI-assisted maintenance to speculative
   administration UI. Keep ordinary operational organizer tasks in
   dedicated, AI-independent screens.
5. Constrain package changes by technical validation and permissions, not
   by AI instructions alone. Preview, test, review and approve versioned
   changes before activation. Preserve the meaning of submitted
   registrations and support rollback of configuration.
6. Make repository documentation and repeatable tooling the durable
   handover contract; no dependency on Ralph, a particular AI subscription,
   or access to personal accounts.

See the [detailed design proposal](../event-customization.md) for the
package boundary, schema lifecycle, security constraints and verification.

## Consequences

- Reduced need for a general-purpose CMS and fewer scattered edits;
  future maintainers and different AI tools can work within a known scope.
- A small extension contract, validation and compatibility discipline
  must be built and maintained. Arbitrary executable code is not safe
  merely because it resides in a workshop directory.
- Generic extension storage is suitable only for validated, bounded
  properties; new business behavior may require core design and migrations.
- Do not implement this proposal, add product commitments to Version 1,
  or change the public prototype merely by recording it.

Compatible with [ADR-0002](0002-ai-assisted-development-workflow.md),
[ADR-0003](0003-module-first-architecture.md) and the existing
[registration data specification](../specs/registration/002-registration-data.md).
