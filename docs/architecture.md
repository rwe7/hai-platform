# Architecture

> Project summary: [PROJECT.md](../PROJECT.md) · Decisions: [adr/](adr/)

## Goals

The architecture shall support the long-term evolution of the platform
while keeping the business domain clean, modular and easy to extend.



The platform starts with HAI as its first design partner but is designed
to support many recurring event communities.

## High-Level Architecture

The platform consists of three logical layers:

- Domain
- Application
- Infrastructure

The domain defines the business concepts.

The application coordinates workflows.

The infrastructure provides persistence, user interface and external
integrations.

## Domain

The domain model represents the business concepts of the platform.

Examples include:

- Person
- Event Series
- Event
- Registration
- Requirement
- Agreement
- Policy

The domain should remain independent of implementation details wherever
possible.

## HumHub Integration

> ADR: [0001 External HumHub dependency](adr/0001-external-humhub-dependency.md)

HumHub is both the application framework and the foundation for generic
platform concepts.

Whenever a HumHub concept naturally represents a business concept, it
should be reused and extended rather than replaced.

Examples include:

- User
- Profile
- Authentication
- Authorization
- Notifications
- Files
- Comments

Platform-specific concepts are introduced only where HumHub does not
provide an appropriate abstraction.

The goal is to benefit from the HumHub ecosystem while keeping the
business domain clean and extensible.

## Modules

> ADR: [0003 Module-first architecture](adr/0003-module-first-architecture.md)

Business functionality is implemented as independent HumHub modules.

Each module owns a well-defined part of the domain.

Examples include:

- Registration
- Communication
- Profiles
- Accommodation

Modules communicate through well-defined interfaces and domain events
where appropriate.

## AI-assisted Event customization (proposal)

Prefer documented, version-controlled and validated Event Series packages
with explicit Event overrides for infrequent structural changes. Keep
common UI, domain semantics, authorization, registration workflows and
persistence in the stable module architecture. Supported typed extension
fields should not require a database schema migration for each Event.
Provide normal organizer screens for recurring operational tasks; AI
is a maintenance aid, not a runtime dependency. See the
[design proposal](event-customization.md) and
[ADR-0013](adr/0013-ai-assisted-event-customization.md). No Version 1
scope change or implementation commitment.

## Resource management (proposal)

Explore one small common domain service for capacity, reservation and
manual allocation of Event-specific resources and services. Accommodation,
BackJack rental, catering demand and railway-station pickups illustrate
pool-based, identifiable and time-bound capacity. Organizer decisions
remain manual; deterministic validation protects commitments. Resource
state is not edited in workshop content packages. See
[Resource Management & Allocation](resource-management.md). No runtime AI,
automatic optimizer or change to Version 1 scope is implied.

## Integration

External systems are integrated through dedicated connectors.

The business domain remains independent of external systems.

The first planned integration is the existing HAI registration system.

Future integrations may include payment providers, email services and
other community platforms.

## Testing

Automated tests are part of the development process.

Testing includes:

- Unit tests
- Integration tests
- Playwright end-to-end tests
- Mobile testing on real devices



## Mobile First

Participants primarily use the platform on mobile devices.

Every feature should therefore be designed and tested for mobile use
before desktop-specific improvements are considered.

Desktop remains important for organizers performing administ

## System of Record

The platform is the authoritative source for participant registrations.

External systems receive data through controlled deliveries or exports.

The platform does not rely on synchronous communication with external
systems during normal operation.

This ensures that participant registrations are never lost due to
temporary failures of external systems.

## Prototype feedback assistant

The project AI is a separate, direct web feedback service for prototype validation,
not part of the HumHub application or Version 1. See
[Project AI architecture and processing](feedback/harry-architecture.md).

## Functional planning horizons

Separate near-term launch requirements (Version 1 pilot), medium-term design
questions needing stakeholder discussion, and long-term exploration. The
[public Open Topics](feedback/open-topics.md) are proposals, not commitments.
[Ralph's personal future development ideas](todo/ralph-future-ideas.md) are
a publicly readable, separately labelled personal backlog, not stakeholder
requests or a roadmap. Promotion requires explicit review and prioritization.
Actual private information must not be stored in this public repository.
GitHub is the canonical versioned project-document and source repository;
private non-project documents and restricted working material belong in a
separate access-controlled store, not Git or Pages.

## Notification and reminder design (future proposal)

Distinguish profile-field visibility, permission to use data for reminders,
and each recipient's category/channel preferences. An optional birthday may
contain day and month only; the year is not required. The member independently
controls visibility and whether their accepted close contacts may receive
birthday reminders. A proposed default is mutual close-contact relationships,
explicit recipient email opt-in, morning-of delivery in the recipient's time
zone, with withdrawal respected before sending. No public birthday mailing
list or disclosure of hidden fields.

Separate necessary registration messages and time-critical changes to an
event a member attends from optional announcements (new workshops, nearby
events), birthday reminders and a configurable weekly summary. Avoid
duplicate sends, allow category-specific opt-out, avoid sensitive details in
email, and provide transparent preference controls. Confirm policy and urgency
with organizers before implementation. Prefer HumHub's existing notification,
mail and scheduling mechanisms; assess the pinned version, missing capabilities,
and extension points before adding a module. See
[ADR-0010](adr/0010-notification-extension-strategy.md). No Version 1 expansion.

## Regional relevance (future proposal)

A voluntarily provided approximate home area (e.g. locality or postal-code
area) and configurable radius (e.g. 50 km) could make nearby event discovery
and carpool offers for outbound and return travel more useful. Keep regional
relevance distinct from personal friendship strength; no automatic relationship
rating, live GPS or tracking. Assess distance to the event itself for event
alerts and compatible approximate origins/routes for ride-sharing. Separate
location visibility, consent to use the area for matching, and notification
preferences. No reuse of private registration addresses for matching by default;
do not expose exact addresses, distances that allow inference, or hidden
locations. Allow disabling matching; assess purpose, retention, access,
revocation, edge cases and community acceptance before implementation.

## Legacy transition

The existing Version 1 pilot and [Delivery Framework](specs/integration/001-delivery-framework.md)
remain the baseline. The broader transition is an open decision; compare
coexistence, staged migration and verified replacement using an authorized
functional inventory. See [migration strategy](migration-strategy.md) and
[ADR-0011](adr/0011-analysis-first-legacy-transition.md).
