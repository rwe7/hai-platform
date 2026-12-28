# ADR-0002 AI-assisted Development Workflow

Status: Accepted  
Date: 2026-07-05

## Context

The project is developed with AI assistance at two different layers:
strategic design (vision, domain, specs) and tactical implementation
(code, tests, local environment).

Early documentation named a specific implementation tool. That tied process
docs to one product and blurred accountability between design and code.

## Decision

1. Adopt two **tool-agnostic roles**:
   - **ChatGPT (Design Agent)** — vision, domain modelling, architecture,
     specifications, design reviews, decision support.
   - **Workspace AI Agent** — implementation, repository analysis, testing,
     local development tasks under human review.

2. **Cursor** is the currently recommended Workspace AI Agent but not
   required permanently.

3. Workflow phases: domain → architecture → implementation → verification
   → review → commit (human or explicitly authorized agent; amended 2026-12-28).

4. Agent rules live in **[AGENTS.md](../../AGENTS.md)**; role detail in
   **[docs/workspace-ai-agent.md](../workspace-ai-agent.md)**; process in
   **[docs/development-workflow.md](../development-workflow.md)**.

5. Agents read **[PROJECT.md](../../PROJECT.md)** first, then
   **[docs/README.md](../README.md)**.

## Consequences

**Positive**

- Documentation survives tool changes.
- Clear boundary: agents implement approved designs; they do not redefine product.
- Humans retain commit and infrastructure authority. An explicit spoken or written commit instruction from the project owner authorizes the agent for the specified scope; no second project-level confirmation is required. Platform permissions and protections remain in force.

**Negative**

- Two-tool workflow requires discipline to keep specs and code aligned.

**Neutral**

- Playwright is the preferred verification technology when tests exist;
  manual smoke checks acceptable until then.

See also: [PROJECT.md](../../PROJECT.md#ai-assisted-development-strategy)
