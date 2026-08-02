# Community Platform Prototype

## Welcome

This interactive prototype lets people experience how Community Platform
supports a workshop — before, during, and after.

It is **not** a finished application. It exists for concept validation.

**Public URL (user validation):**  
https://rwe7.github.io/hai-platform/

Local HumHub module (maintainers):  
http://hai-platform.local/prototype

---

## How to explore (v1.0)

1. Open the public URL (or local Prototype Home).  
2. Choose **Start the walkthrough**.  
3. Follow one Event — HAI Workshop Level 1 — Autumn — through discovery,
   registration, profile reuse, Prepare, On-site, Afterwards, organizer,
   and the cycle again.

Optional: **Adaptive Event lenses** (Visitor / Alex / Morgan).

Facilitators: [DEMO-GUIDE.md](DEMO-GUIDE.md) ·  
Validation: [../user-validation/](../user-validation/)

---

## Canonical Event Page

Hero → Status → What’s important now → Event information →
Practical information → Downloads → People → Related workshops → Actions

Focus changes by relationship and lifecycle. Section names stay stable.

---

## Principles (felt, not lectured)

- Every Event has a Home  
- One Event Page · Adaptive focus  
- Recognize, don't relearn · Focus, not page changes  
- Enter once · Respect attention  

[Product Decision Records](../pdr/README.md)

---

## Technology

- **Source:** HumHub module `modules/prototype/`  
- **Published:** static HTML in `static/` (GitHub Pages)  
- Export: `node tools/static-export/export-prototype.cjs`  
- Deploy: [../deployment/github-pages.md](../deployment/github-pages.md)

---

## Out of scope

Authentication, persistence, messaging, payments, full admin backends.
