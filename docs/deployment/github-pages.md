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

## Public documentation and project feedback

The Pages workflow and local static export run `node tools/static-export/publish-project-docs.cjs`. It renders an allowlist of public Markdown documents and adds navigation links for Documentation, FAQ, Open Topics and Juno. The local `project/ask-harry.html` path remains a compatibility link to the new hosted feedback service, not an AWS chat form. The generated home and About pages recommend Juno and offer direct feedback as an alternative. No widget, secrets or AWS inference calls are needed in the static site.

[UserJot](https://hai-platform-feedback.userjot.com) hosts live feedback. `docs/feedback/open-topics.md` is only a public entry point to the sole authoritative discussion forum; neither the site nor Git maintains a topic list or discussion mirror. UserJot owns topic details, comments, votes and statuses. See [ADR-0012](../adr/0012-userjot-canonical-discussion-forum.md). The earlier self-hosted AWS approach is paused; see [UserJot evaluation](../feedback/userjot-evaluation.md). No user data, original private chats or credentials belong in Git. Review public contributions and update project documentation when the owner requests it.

## Internationalization

The publication step generates shared locale assets from `tools/static-export/i18n/`. English is the canonical source; German and Dutch are maintained in the translation dictionary. The browser language preference and a user-selected language govern presentation, not workshop language. Run the localization smoke test after changing the static export or public docs. The original PDF is English. See [ADR-0009](../adr/0009-static-prototype-internationalization.md).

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
