# Community Platform

*A community platform built around recurring events, trust and long-term relationships.*

> **Status:** Early development — building the first real-world pilot with HAI.

**New here?** Read **[PROJECT.md](PROJECT.md)** (humans and AI agents).  
**AI agent?** Read **[AGENTS.md](AGENTS.md)** next, then **[docs/README.md](docs/README.md)**.

---

## Overview

Community Platform helps recurring event communities organize events and
build lasting relationships between participants. It starts with HAI as
the first design partner and is designed for many community types.

Full vision: [docs/vision.md](docs/vision.md) · Project guide: [PROJECT.md](PROJECT.md)

---

## Interactive prototype (user validation)

A **static** concept prototype is published for observation sessions.
Participants need only a browser — no PHP or local setup.

| | |
|--|--|
| **Public URL** | https://rwe7.github.io/hai-platform/ |
| **Validation kit** | [docs/user-validation/](docs/user-validation/) |
| **Deploy docs** | [docs/deployment/github-pages.md](docs/deployment/github-pages.md) |
| **Release** | [docs/releases/v1.0-user-validation.md](docs/releases/v1.0-user-validation.md) |

Publish updates: regenerate `static/` then `git push` (GitHub Actions → Pages).

```powershell
node tools/static-export/export-prototype.cjs
git add static
git commit -m "Update static prototype"
git push origin main
```

---

## Design Principles

- Mobile First
- Privacy by Design
- Community before Technology
- Reuse before Replace
- Open and Extensible Architecture
- Incremental Migration from Existing Systems

---

## Development Approach

AI-assisted workflow: **ChatGPT** for design and specs, **Workspace AI
Agent** (Cursor recommended) for implementation. HumHub is the application
framework; custom code lives in `modules/`.

Details: [PROJECT.md](PROJECT.md) · [docs/development-workflow.md](docs/development-workflow.md)

---

## Developer Setup

Target time: **under 15 minutes** on Windows with XAMPP.

### Prerequisites

Install and add to `PATH`:

| Tool | Version | Notes |
|------|---------|-------|
| [Git](https://git-scm.com/) | any recent | clone repositories |
| [PHP](https://windows.php.net/) | **8.2+** | included in XAMPP |
| [Composer](https://getcomposer.org/) | 2.x | PHP dependencies |
| [XAMPP](https://www.apachefriends.org/) | PHP 8.2+ | Apache + MySQL |

Start **Apache** and **MySQL** in the XAMPP Control Panel.

### Quick start

```powershell
git clone https://github.com/rwe7/hai-platform.git
cd hai-platform
.\scripts\setup-dev.ps1
```

The script will:

1. Clone **HumHub v1.18.3** into `humhub/` (gitignored — not part of this repo)
2. Run `composer install`
3. Write `humhub/.env` (database + custom module paths)
4. Clone **devtools** into `modules/devtools/` if missing
5. Print the Apache checklist and validate the setup

Custom modules in `modules/` (e.g. `activities`) are loaded automatically.

### Apache (one-time, ~5 min)

The setup script prints the exact VirtualHost block. Summary:

1. Enable `Include conf/extra/httpd-vhosts.conf` in `httpd.conf`
2. Add a VirtualHost for `hai-platform.local` pointing at `<repo>/humhub`
3. Add to `C:\Windows\System32\drivers\etc\hosts`:
   ```
   127.0.0.1  hai-platform.local
   ```
4. Restart Apache

Open **http://hai-platform.local** — you should see the HumHub login page.

### Database

The default database name is `hai_platform`.

- **Existing team database:** import a dump, then run `.\scripts\setup-dev.ps1`.
  The script reconnects without re-installing or recreating the schema.
- **First-time setup:** create an empty database, then open the HumHub web
  installer at http://hai-platform.local:
  ```sql
  CREATE DATABASE hai_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  ```

Override credentials if needed:

```powershell
.\scripts\setup-dev.ps1 -DbUser root -DbPassword "your-password"
```

### Useful script options

```powershell
.\scripts\setup-dev.ps1 -FreshHumHub          # re-clone HumHub
.\scripts\setup-dev.ps1 -SkipDevtools         # skip devtools clone
.\scripts\setup-dev.ps1 -SkipValidation       # setup only, no checks
```

### Project layout

```
hai-platform/
├── PROJECT.md      # primary guide (start here)
├── AGENTS.md       # AI agent rules
├── docs/           # specifications, architecture, ADRs, validation kit
├── modules/        # custom HumHub modules (tracked in git)
├── static/         # GitHub Pages site (exported prototype)
├── scripts/        # setup and helper scripts
├── humhub/         # HumHub core (gitignored, created by setup script)
└── tools/          # export scripts, screenshots, handoffs
```

### Troubleshooting

| Problem | Fix |
|---------|-----|
| `Cannot serve directory …/humhub/` | Run `.\scripts\setup-dev.ps1` — HumHub is missing |
| Site unreachable | Check Apache is running, hosts file, and VirtualHost |
| Database connection error | Start MySQL in XAMPP; verify `-DbUser`/`-DbPassword` |
| Module not visible | Enable it under Administration → Modules |

See also:

- [PROJECT.md](PROJECT.md) — project guide
- [AGENTS.md](AGENTS.md) — AI agent rules
- [docs/README.md](docs/README.md) — documentation map
- [docs/development.md](docs/development.md) — coding conventions

---

## Documentation

Full map: **[docs/README.md](docs/README.md)** · Entry point: **[PROJECT.md](PROJECT.md)**

Includes vision, architecture, domain model, functional specifications,
release planning, ADRs, and AI-assisted development guides.

---

## Roadmap

The current milestones are:

- ✅ Product Vision
- ✅ Domain Model
- ✅ Architecture
- 🔄 Version 1 Specifications
- ⏳ Interactive Scenario Prototype (v0.2)
- ⏳ Clickable Prototype
- ⏳ First Pilot Workshop
- ⏳ Version 1 Release

---

## Contributing

Community Platform is still in an early stage.

Ideas, discussions and constructive feedback are highly appreciated.

---

## License

The license will be defined before the first public release.
