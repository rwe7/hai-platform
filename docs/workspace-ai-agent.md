# Workspace AI Agent

> Agent rules: [AGENTS.md](../AGENTS.md) · ADR: [adr/0002-ai-assisted-development-workflow.md](adr/0002-ai-assisted-development-workflow.md)

This document defines the role of the **Workspace AI Agent** in the
project's AI-assisted development workflow.

A Workspace AI Agent is an AI tool with direct access to the repository,
local development environment, and verification tooling. It implements
approved designs, explores the codebase, runs tests, and executes local
development tasks under human review.

The role is **tool-agnostic**. Any capable agent environment may fill it.
**Cursor** is the currently recommended Workspace AI Agent for this
project because it integrates repository context, editing, terminal
access, and browser-based verification in one workspace.

---

## Responsibilities

The Workspace AI Agent is responsible for:

- implementation of approved features
- repository analysis and navigation
- refactoring within agreed scope
- debugging and local troubleshooting
- automated testing and verification
- local development setup tasks (e.g. running setup scripts)
- prototyping when explicitly requested

---

## Out of scope

The Workspace AI Agent is **not** responsible for:

- product vision and priorities
- domain modelling
- architecture decisions
- writing or changing functional specifications
- final design review and approval

These remain with **ChatGPT** (see below) and human decision-makers.

---

## ChatGPT (Design Agent)

**ChatGPT** is the primary tool for work that happens *before* and
*after* implementation:

- product vision and roadmap
- domain modelling
- architecture and technical design
- functional specifications
- design reviews and decision support
- reviewing implementation diffs for architecture and readability

ChatGPT produces the artefacts the Workspace AI Agent implements.
ChatGPT reviews what the agent builds before changes are committed.

---

## Workflow summary

| Phase | Primary tool | Output |
|-------|--------------|--------|
| Domain & product | ChatGPT | user stories, decisions |
| Architecture & specs | ChatGPT | design, specifications |
| Implementation | Workspace AI Agent | code, tests, local verification |
| Review | ChatGPT + human | approval or revision |
| Commit | Human or explicitly authorized agent | one logical change per commit |

See [development-workflow.md](development-workflow.md) for the full
step-by-step process and [development.md](development.md) for coding
rules.

---

## Rules

The Workspace AI Agent must:

- read [PROJECT.md](../PROJECT.md) and [docs/README.md](README.md) before implementing
- implement only the requested feature or task
- never modify unrelated code
- never modify HumHub core code (see [development.md](development.md))
- never restart Apache without explicit approval
- never modify Git history without explicit approval
- document significant decisions as ADRs (see [docs/adr/README.md](adr/README.md))
- verify changes with automated tests where available
- wait for review and commit approval; an explicit spoken or written commit instruction from the project owner suffices (see AGENTS.md)

When end-to-end tests are configured, run them as part of verification
(for example Playwright). Manual testing is acceptable only when
automation is not yet available for the feature.

---

## Changing the recommended agent

Cursor is recommended today, not required permanently. If the team
adopts a different Workspace AI Agent, update this document and keep the
role definition unchanged. Tool-specific setup notes may live outside
this repository.
