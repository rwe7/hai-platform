# GitHub Pages deployment — Community Platform Prototype

## Goal

Publish the **static** prototype so participants only need a URL.
No PHP, XAMPP, MySQL, or sessions.

## Expected public URL

For this repository (`rwe7/hai-platform`):

**https://rwe7.github.io/hai-platform/**

Entry: the home page (`index.html`) → **Start the walkthrough**.

## Repository structure

| Path | Role |
|------|------|
| `static/` | Published site (HTML, CSS, JS) |
| `static/index.html` | Home |
| `static/walkthrough/*.html` | Guided story |
| `static/adaptive-event/*.html` | Relationship lenses |
| `static/assets/` | `event-details.css` / `event-details.js` |
| `.github/workflows/deploy-pages.yml` | Auto-deploy on `git push` |
| `tools/static-export/export-prototype.cjs` | Regenerate `static/` from local HumHub |

The HumHub PHP module under `modules/prototype/` remains the **source**.
`static/` is the **published snapshot** for validation.

## Public documentation and direct project AI

The Pages workflow runs `node tools/static-export/publish-project-docs.cjs`
prior to uploading the static artifact. It renders a fixed allowlist of
public Markdown files and adds links to Documentation, Open Topics and
the project AI to the existing prototype navigation. The local export also
runs this command. The direct assistant calls a separate HTTPS API once enabled; no access
codes, credentials or sensitive input belong in GitHub Pages.

The canonical open topics file is `docs/feedback/open-topics.md`. A commit
to this file triggers a Pages deployment; no local HumHub export is needed.
The topic pages are generated, not edited manually. The assistant's release
gate and consent rules are in [the AI policy](../feedback/harry-agent-policy.md).

## One-time GitHub setup

1. Repo **Settings → Pages**
2. **Source:** GitHub Actions
3. Ensure Actions are allowed for the repository

## Publish (maintainer)

After changing the prototype locally:

```bash
# 1. Local HumHub must be running (hai-platform.local)
node tools/static-export/export-prototype.cjs

# 2. Commit static site + docs
git add static .github/workflows/deploy-pages.yml docs
git commit -m "Publish static prototype for user validation"

# 3. Push — Pages deploys automatically
git push origin master
```

Only `git push` is required for redeploy once the workflow exists and
Pages is set to GitHub Actions.

## Regenerate static files

```bash
node tools/static-export/export-prototype.cjs
```

Optional: `PROTO_BASE=http://hai-platform.local` (default).

## Local preview of static site

Serve the folder with any static server, e.g.:

```bash
npx --yes serve static
```

Or open `static/index.html` via a local static server (file:// may block some paths).

## Known static limitations

- Standalone registration POST / My Events deep demos are not in the
  static set — the **walkthrough** covers the validation story.
- Adaptive “Register” on the visitor lens returns to home (no wizard POST).
- Always re-export after meaningful PHP view changes.
