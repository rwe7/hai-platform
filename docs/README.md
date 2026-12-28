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
| [pdr/](pdr/) | **Product Decision Records** — product philosophy and why |
| [process/ux-regression-review.md](process/ux-regression-review.md) | **UX Regression Review** (mandatory for major prototype iterations) |
| [reviews/](reviews/) | Product & UX Reviews · [review template](reviews/product-ux-review-template.md) |
| [workspace-ai-agent.md](workspace-ai-agent.md) | Workspace AI Agent vs ChatGPT roles |
| [development.md](development.md) | Coding rules and HumHub module conventions |
| [adr/](adr/) | Architecture Decision Records (technical / process) |

---

## Domain and architecture

| Document | Purpose |
|----------|---------|
| [vision.md](vision.md) | Full product vision and mission |
| [architecture.md](architecture.md) | Layers, HumHub integration, testing, mobile-first, future design horizons |
| [migration-strategy.md](migration-strategy.md) | Analysis-first legacy transition and alternatives |
| [domain-model.md](domain-model.md) | Core business concepts |
| [event-customization.md](event-customization.md) | Proposed bounded Event packages, typed form extensions and AI-assisted maintenance |
| [resource-management.md](resource-management.md) | Proposed resource requests, capacity, manual allocation, accommodation and pickup services |
| [glossary.md](glossary.md) | Term definitions |

---

## Version 1

| Document | Purpose |
|----------|---------|
| [releases/v1.md](releases/v1.md) | Scope, success criteria, NFRs, migration strategy |

---

## Interactive Scenario Prototype

Runnable UX validation module (`modules/prototype/`) used for demos and
usability sessions **before** full production implementation.

| Document | Purpose |
|----------|---------|
| [prototype/README.md](prototype/README.md) | Section index, goals, demo philosophy |
| [prototype/PROTOTYPE.md](prototype/PROTOTYPE.md) | Community Platform Prototype overview |
| [prototype/DEMO-GUIDE.md](prototype/DEMO-GUIDE.md) | Facilitator demo walkthrough *(skeleton)* |
| [prototype/EXECUTIVE-SUMMARY.md](prototype/EXECUTIVE-SUMMARY.md) | Stakeholder summary *(skeleton)* |
| [prototype/architecture.md](prototype/architecture.md) | Scenario repository, layers, facilitator toolbar |
| [prototype/scenarios.md](prototype/scenarios.md) | Role-based scenarios and mock data |
| [prototype/registration-workflow.md](prototype/registration-workflow.md) | Participant registration screen flow |
| [prototype/adaptive-event.md](prototype/adaptive-event.md) | Adaptive Event · relationship + lifecycle |
| [prototype/event-lifecycle.md](prototype/event-lifecycle.md) | Workshop lifecycle phases |
| [prototype/adaptive-event-storyboard.md](prototype/adaptive-event-storyboard.md) | Demo storyboard |
| [prototype/event-home.md](prototype/event-home.md) | Event Home notes (→ adaptive Event) |
| [releases/v1.3-prototype-internationalization.md](releases/v1.3-prototype-internationalization.md) | Prototype languages: German, English, Dutch |
| [releases/v1.2-user-validation.md](releases/v1.2-user-validation.md) | **v1.2 ready for user validation** |
| [user-validation/](user-validation/) | Observation session kit + [prototype information](user-validation/prototype-information.md) |
| [deployment/github-pages.md](deployment/github-pages.md) | Static GitHub Pages deploy |
| [process/user-validation-workflow.md](process/user-validation-workflow.md) | Observe → learn → improve cycle |
| [reviews/](reviews/) | Product & UX Reviews (include UX Regression Review) |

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

## Reviews

| Document | Purpose |
|----------|---------|
| [reviews/prototype-v0.3-product-review.md](reviews/prototype-v0.3-product-review.md) | Product/UX review of Prototype v0.3 (vision communication) |

---

## Prototype feedback assistant

| Document | Purpose |
|----------|---------|
| [feedback/faq.md](feedback/faq.md) | Public FAQ for prototype reviewers |
| [feedback/open-topics.md](feedback/open-topics.md) | Entry point to the sole live feature discussion forum (UserJot); no topic mirror |
| [feedback/harry-architecture.md](feedback/harry-architecture.md) | Direct web architecture and AI processing; comparison with ChatGPT; verified vs planned components |
| [feedback/harry-agent-policy.md](feedback/harry-agent-policy.md) | Project AI scope, languages, consent, operating rules and release gate |

---

## Work in progress

| Document | Purpose |
|----------|---------|
| [todo/inbox.md](todo/inbox.md) | Research notes and open questions |
| [todo/ralph-future-ideas.md](todo/ralph-future-ideas.md) | Ralph's personal future development ideas (publicly readable, not commitments) |

---

## Architecture decisions

See [adr/README.md](adr/README.md) for the ADR index and format.
