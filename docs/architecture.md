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
