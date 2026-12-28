# Community Platform — Project Guide

**Start here.** This document is the primary entry point for humans and
AI agents working on the repository.

For agent-specific rules, see [AGENTS.md](AGENTS.md).  
For the documentation map, see [docs/README.md](docs/README.md).

---

## Vision

Community Platform helps recurring event communities organize
experiences and build lasting relationships between participants.

It begins with **HAI (Human Awareness Institute)** as the first design
partner and is intentionally built for many similar communities
(Biodanza, meditation groups, men's and women's circles, retreats, and
more).

The platform focuses on **people**, not registrations alone: discovery,
registration, reusable profiles, contextual communication, and
connections that continue after an event.

Full narrative: [docs/vision.md](docs/vision.md)

---

## Project goals

- Deliver a **Version 1 pilot** that supports a real HAI workshop end to end.
- Keep the **domain model** clean, documented, and independent of HumHub details.
- **Reuse HumHub** for generic platform capabilities (users, profiles, auth, notifications, files).
- Implement business functionality as **independent modules** in this repository.
- Develop using an **AI-assisted workflow** that separates design from implementation.
- Support **incremental migration** from legacy systems without big-bang replacement.
- Optimize for **mobile-first** participant experience and **privacy by design**.

---

## Non-goals

The platform is **not** intended to become:

- a general-purpose social network or messenger,
- a single-customer HAI-only fork,
- a full replacement for existing organizer systems on day one,
- a monolithic codebase that vendors HumHub inside git.

Product-level exclusions for Version 1 (discovery, AI assistants, accommodation, etc.) are listed in [docs/releases/v1.md](docs/releases/v1.md).

Platform non-goals from [docs/vision.md](docs/vision.md#non-goals) apply throughout.

---

## Architecture principles

| Principle | Meaning |
|-----------|---------|
| **Domain → Application → Infrastructure** | Business concepts stay independent; HumHub coordinates workflows; persistence and integrations sit at the edges. |
| **Reuse before replace** | Extend HumHub concepts (User, Profile, Space, Notification) before inventing parallel ones. |
| **Module-first** | Each bounded context is a HumHub module under `modules/`. |
| **External HumHub dependency** | HumHub core lives in gitignored `humhub/`, installed by `scripts/setup-dev.ps1`. |
| **System of record** | This platform owns participant registrations; legacy systems receive explicit deliveries. |
| **Mobile first** | Design and verify for mobile before desktop polish. |

Details: [docs/architecture.md](docs/architecture.md)  
Decisions: [docs/adr/](docs/adr/)

---

## AI-assisted development strategy

Development separates **design** from **implementation**:

| Role | Tool (current) | Responsibility |
|------|----------------|----------------|
| **Design Agent** | ChatGPT | Vision, domain model, architecture, specifications, reviews, decisions |
| **Workspace AI Agent** | Cursor (recommended) | Implementation, repo analysis, testing, local dev tasks |

Workflow: ChatGPT designs → Workspace AI Agent implements → ChatGPT and human review → human or authorized agent commits.

- Role definitions: [docs/workspace-ai-agent.md](docs/workspace-ai-agent.md)
- Step-by-step process: [docs/development-workflow.md](docs/development-workflow.md)
- Coding rules: [docs/development.md](docs/development.md)
- ADR: [docs/adr/0002-ai-assisted-development-workflow.md](docs/adr/0002-ai-assisted-development-workflow.md)

---

## Feature discussion and documentation

[UserJot Open Topics](https://hai-platform-feedback.userjot.com/feedback/open-topics) is the authoritative forum for feature proposals and reviewer feedback, including all topic details, comments, votes and statuses. Juno is its AI assistant. The [prototype Open Topics page](docs/feedback/open-topics.md) is only an entry point, not a duplicate list. GitHub remains the authoritative source for specifications, architecture and reviewed decisions; no private chats or discussion threads are copied into Git. See [ADR-0012](docs/adr/0012-userjot-canonical-discussion-forum.md).

---

## Why HumHub

HumHub provides a mature open-source foundation for community software:
authentication, profiles, spaces, content, notifications, files, and an
extensible module system on Yii2/PHP.

Using HumHub avoids rebuilding generic social-platform infrastructure and
lets the team focus on **event-community domain logic** (registration,
requirements, agreements, delivery to legacy systems).

HumHub is the **application framework**, not the product. Business rules
and Version 1 features live in this repository as modules and
documentation.

---

## Why HumHub stays outside the repository

HumHub is an **upstream open-source project** with its own release cycle,
license, and contribution model.

Keeping `humhub/` **gitignored**:

- prevents accidentally committing third-party code and vendor trees,
- allows pinning HumHub versions independently (see setup script),
- keeps pull requests focused on domain modules and specs,
- simplifies upgrades by replacing the checkout rather than merging forks.

Local install: `.\scripts\setup-dev.ps1` (default: **v1.18.3**).

ADR: [docs/adr/0001-external-humhub-dependency.md](docs/adr/0001-external-humhub-dependency.md)

---

## Why extensions are implemented as modules

All custom functionality lives in `modules/` as standard HumHub modules
(`humhub\modules\<name>` namespace, `config.php`, `module.json`).

This ensures:

- clear ownership per domain area (registration, profiles, events, …),
- enable/disable via HumHub administration,
- no patches to HumHub core that break on upgrade,
- autoloading through `HUMHUB_CONFIG__PARAMS__MODULE_AUTOLOAD_PATHS` in `humhub/.env`.

ADR: [docs/adr/0003-module-first-architecture.md](docs/adr/0003-module-first-architecture.md)

---

## Version 1 scope

Version 1 delivers a production-capable pilot for one HAI workshop:
participant registration and profiles, organizer registration management,
agreements, participation requirements, payments lifecycle, announcements,
and **Delivery Framework** export to the legacy HAI system.

**In scope (summary):** Event details, registration workflow, profiles,
organizer tools, agreements, requirements, payments, delivery.

**Explicitly excluded:** Event discovery, recommendations, messaging,
community networking, in-product AI assistants, accommodation automation.

Full scope and success criteria: [docs/releases/v1.md](docs/releases/v1.md)  
Functional specs: [docs/specs/](docs/specs/) (indexed in [docs/README.md](docs/README.md))

**Before production:** validate UX with the [Interactive Scenario Prototype](docs/prototype/README.md) (Prototype v0.2).

---

## Quality goals

- **Smallest working solution first** — no speculative abstractions.
- **Specification-driven** — implement what is specified; propose spec changes separately.
- **No HumHub core edits** — extend via modules and configuration.
- **Automated verification** — prefer Playwright end-to-end tests; use `scripts/setup-dev.ps1` validation until test suite exists.
- **Review every diff** — architecture, readability, maintainability, spec alignment.
- **One logical commit per completed step** — human or authorized agent commits after approval (spoken or written explicit instruction; see AGENTS.md).
- **Document decisions** — significant architecture choices as ADRs in `docs/adr/`.
- **Production readiness (v1)** — security, GDPR-aware design, backups, and monitoring per [docs/releases/v1.md](docs/releases/v1.md#non-functional-requirements).

---

## Repository layout

```
hai-platform/
├── PROJECT.md          ← you are here
├── AGENTS.md           ← rules for AI agents
├── README.md           ← overview and developer setup
├── docs/               ← specifications, architecture, ADRs
├── modules/            ← custom HumHub modules (tracked)
├── scripts/            ← setup and tooling
├── humhub/             ← HumHub core (gitignored, local install)
└── tools/              ← reserved
```

Quick setup: [README.md#developer-setup](README.md#developer-setup)
