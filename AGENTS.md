# Agent Instructions

Rules for **Workspace AI Agents** (and humans using agent tools) working
in this repository.

Role definitions: [docs/workspace-ai-agent.md](docs/workspace-ai-agent.md)

---

## Required reading order

1. **[PROJECT.md](PROJECT.md)** — vision, goals, architecture, AI strategy, scope, quality bar.
2. **[docs/README.md](docs/README.md)** — documentation map and spec index.
3. Task-specific docs (specs, ADRs, development rules) as needed.

Do not implement from memory. Read the relevant specification before
writing code.

---

## Core rules

### HumHub core

- **Never modify HumHub core** (`humhub/`) unless explicitly instructed.
- `humhub/` is gitignored, installed locally, and owned by upstream HumHub.
- Prefer **modules**, **configuration** (`.env`), and **HumHub extension points**.

### Implementation discipline

- **Prefer modules over core modifications** — all custom code belongs in `modules/`.
- **Implement only the requested task** — no unrelated refactors or drive-by edits.
- **Explain the implementation plan** before changing code (scope, files, verification).
- **Smallest working solution first** — match existing conventions in surrounding code.

### Architecture decisions

- **Document significant decisions as ADRs** in `docs/adr/` using the lightweight format in [docs/adr/README.md](docs/adr/README.md).
- Do not embed long rationale in code comments when an ADR is appropriate.

### Git and infrastructure

- **Wait for human approval before committing** unless explicitly instructed to commit.
- An unambiguous spoken or written instruction from the project owner (Ralph) to commit is approval for the specified changes; no separate click or repeat confirmation is required by this project rule. An instruction to publish or push must likewise be clear. Record the scope, review the diff, verify the changes and report the commit SHA. Never treat general discussion as commit approval.
- Required authentication, platform approvals, branch protections and permissions still apply; never bypass them.
- **Never modify Git history** (rebase, force-push, amend) without explicit approval.
- **Never restart Apache** without explicit approval.

### Design authority

- **Do not change product vision, domain model, or specifications** without instruction.
- Architecture and spec work belong to **ChatGPT** and human decision-makers.
- If a spec is missing or ambiguous, stop and ask — do not guess.

---

## Verification

Every completed change must include a **verification explanation**:

1. What was run (commands, URLs, tests).
2. What passed or failed.
3. What could not be verified and why.

**Minimum checks when applicable:**

| Change type | Verification |
|-------------|--------------|
| Environment / setup | `.\scripts\setup-dev.ps1` (or `-SkipHumHubCheckout` if HumHub unchanged) |
| HumHub module | Enable module in admin UI; hit affected route; `php humhub/protected/yii migrate/up --interactive=0` only if migrations added |
| Documentation | Links resolve; no contradiction with PROJECT.md or ADRs |
| PHP code | Syntax valid; follows [docs/development.md](docs/development.md) |

When Playwright tests exist, run them for UI changes. Until then, HTTP
smoke checks against `http://hai-platform.local` are acceptable.

---

## HumHub module conventions

- Namespace: `humhub\modules\<moduleId>`
- Required files: `Module.php`, `config.php`, `module.json`
- See [docs/development.md](docs/development.md)

---

## Key paths

| Path | Purpose |
|------|---------|
| `modules/` | Custom HumHub modules (committed) |
| `humhub/` | HumHub core (local, gitignored) |
| `docs/specs/` | Functional specifications |
| `docs/adr/` | Architecture Decision Records |
| `scripts/setup-dev.ps1` | Local environment bootstrap |

---

## When stuck

- Re-read [PROJECT.md](PROJECT.md) and the relevant spec.
- Check [docs/adr/](docs/adr/) for prior decisions.
- Ask the human rather than inventing behavior not in the specifications.
