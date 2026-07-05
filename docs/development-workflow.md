# Development Workflow

> Read [PROJECT.md](../PROJECT.md) and [AGENTS.md](../AGENTS.md) first.

This workflow describes how **ChatGPT**, the **Workspace AI Agent**,
and human reviewers collaborate from idea to committed code.

See [workspace-ai-agent.md](workspace-ai-agent.md) for role definitions.
ADR: [adr/0002-ai-assisted-development-workflow.md](adr/0002-ai-assisted-development-workflow.md).

---

## 1. Domain

Discuss the feature from a user's perspective with **ChatGPT**.

No code.

---

## 2. Architecture

Design the solution with **ChatGPT**.

Keep it simple. Record decisions in specifications or architecture
notes where appropriate.

---

## 3. Implementation

The **Workspace AI Agent** implements one approved feature.

No unrelated changes.

Cursor is the currently recommended agent environment, but any tool
that can access the repository and run local verification may be used.

---

## 4. Verification

The **Workspace AI Agent** verifies the feature.

Prefer automated end-to-end tests (for example Playwright) when
available. Use manual testing only when automation does not yet cover
the feature.

---

## 5. Review

**ChatGPT** and the human reviewer examine every Git diff.

Focus on:

- architecture
- readability
- maintainability
- alignment with the specification

---

## 6. Commit

The human commits after approval.

One logical change per commit.

---

## 7. Milestones

Create Git tags for important milestones.
