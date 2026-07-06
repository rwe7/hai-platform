# Documentation

Map of project documentation. **Read [PROJECT.md](../PROJECT.md) first.**

For AI agents, follow the reading order in [AGENTS.md](../AGENTS.md).

---

## Start here

| Document | Purpose |
|----------|---------|
| [PROJECT.md](../PROJECT.md) | Vision, goals, architecture summary, AI strategy, v1 scope, quality |
| [AGENTS.md](../AGENTS.md) | Rules for Workspace AI Agents |
| [README.md](../README.md) | Public overview and **developer setup** |

---

## Process and development

| Document | Purpose |
|----------|---------|
| [development-workflow.md](development-workflow.md) | Design → implement → verify → review → commit |
| [workspace-ai-agent.md](workspace-ai-agent.md) | Workspace AI Agent vs ChatGPT roles |
| [development.md](development.md) | Coding rules and HumHub module conventions |
| [adr/](adr/) | Architecture Decision Records |

---

## Domain and architecture

| Document | Purpose |
|----------|---------|
| [vision.md](vision.md) | Full product vision and mission |
| [architecture.md](architecture.md) | Layers, HumHub integration, testing, mobile-first |
| [domain-model.md](domain-model.md) | Core business concepts |
| [glossary.md](glossary.md) | Term definitions |

---

## Version 1

| Document | Purpose |
|----------|---------|
| [releases/v1.md](releases/v1.md) | Scope, success criteria, NFRs, migration strategy |

---

## Interactive Scenario Prototype

UX validation **before** production implementation. Documentation only until
Prototype v0.2 is approved for build.

| Document | Purpose |
|----------|---------|
| [prototype/README.md](prototype/README.md) | Goals, demo philosophy, facilitator mode |
| [prototype/architecture.md](prototype/architecture.md) | Scenario repository, layers, facilitator toolbar |
| [prototype/scenarios.md](prototype/scenarios.md) | Role-based scenarios and mock data |

---

## Functional specifications

Specs live in `docs/specs/<domain>/`. Each describes **what** the system
should do, not implementation details.

| Domain | Specs |
|--------|-------|
| Events | [001-event-details](specs/events/001-event-details.md), [002-event-pricing](specs/events/002-event-pricing.md) |
| Registration | [001-registration-workflow](specs/registration/001-registration-workflow.md), [002-registration-data](specs/registration/002-registration-data.md) |
| Profiles | [001-profile-management](specs/profiles/001-profile-management.md) |
| Organizers | [001-registration-management](specs/organizers/001-registration-management.md) |
| Agreements | [001-agreements](specs/agreements/001-agreements.md) |
| Requirements | [001-participation-requirements](specs/requirements/001-participation-requirements.md) |
| Communication | [001-contextual-communication](specs/communication/001-contextual-communication.md), [002-organizer-announcements](specs/communication/002-organizer-announcements.md) |
| Payments | [001-payment-lifecycle](specs/payments/001-payment-lifecycle.md) |
| Integration | [001-delivery-framework](specs/integration/001-delivery-framework.md) |
| Discovery | [001-event-discovery](specs/discovery/001-event-discovery.md) *(post-v1)* |

---

## Work in progress

| Document | Purpose |
|----------|---------|
| [todo/inbox.md](todo/inbox.md) | Research notes and open questions |

---

## Architecture decisions

See [adr/README.md](adr/README.md) for the ADR index and format.
