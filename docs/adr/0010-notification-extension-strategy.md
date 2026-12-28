# ADR-0010 Notification extension strategy

Status: Accepted
Date: 2026-12-28

## Context
Future proposals involve optional birthdays, discovery notices and weekly
digests as well as existing event communication. Duplicate infrastructure
would increase maintenance and security risk.

## Decision
Prefer HumHub notification, email, queue and scheduler extension points;
verify the pinned version and identify gaps before implementation. Add
platform-specific modules only where necessary. Separate data visibility,
purpose-specific permission, recipient preferences and essential messages.
Never modify core for this proposal. Feature scope and timing remain undecided.

## Consequences
Reuse and maintainability take precedence over a bespoke notification stack.
A feasibility assessment and explicit product decisions are required before
implementation. Version 1 scope is unchanged. See [architecture](../architecture.md).
