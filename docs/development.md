# Development Rules

> Agents: [AGENTS.md](../AGENTS.md) · Workflow: [development-workflow.md](development-workflow.md)

## Framework

- Never modify HumHub core code.
- All custom functionality lives in modules.
- Prefer extension points over patches.

## AI Workflow

The project uses two complementary AI roles:

- **ChatGPT** — product vision, domain modelling, architecture,
  specifications, design reviews, and decision support.
- **Workspace AI Agent** — implementation, repository analysis, testing,
  and local development tasks.

Typical flow:

1. ChatGPT designs.
2. Workspace AI Agent implements.
3. ChatGPT reviews.

See [workspace-ai-agent.md](workspace-ai-agent.md) for responsibilities,
rules, and tooling notes. Cursor is the currently recommended Workspace
AI Agent. Process ADR: [adr/0002-ai-assisted-development-workflow.md](adr/0002-ai-assisted-development-workflow.md).

Significant implementation decisions require an ADR in [docs/adr/](adr/).

## Git

- One feature branch per feature.
- One logical commit per completed step.

## Quality

- Smallest working solution first.
- No duplicated code.
- Follow HumHub conventions.

## HumHub Module Convention

Custom modules follow the same namespace convention as official HumHub marketplace modules.

Example:

namespace humhub\modules\community

config.php must contain

'namespace' => 'humhub\modules\community'

Never use flat namespaces such as

namespace community;