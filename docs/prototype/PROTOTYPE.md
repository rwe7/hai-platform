# Community Platform Prototype

## Welcome

This interactive prototype lets people experience how Community Platform
supports a workshop — before, during, and after.

It is **not** a finished application. It exists for concept validation.

**Public URL (user validation):**  
https://rwe7.github.io/hai-platform/

**About & feedback:**  
https://rwe7.github.io/hai-platform/about.html

Local HumHub module (maintainers):  
http://hai-platform.local/prototype

---

The prototype is available in English, German and Dutch. Choose your language at the top of any page.

## How to explore (v1.3)

1. Open the public URL (or local Prototype Home).  
2. Optionally read **About this prototype**.  
3. Choose **Start the walkthrough**.  
4. Follow one Event — HAI Workshop Level 1 — Autumn — through discovery,
   registration, profile reuse, Prepare, On-site, Afterwards, organizer,
   and the cycle again.

Optional: **Adaptive Event lenses** (Visitor / Alex / Morgan).

Facilitators: [DEMO-GUIDE.md](DEMO-GUIDE.md) ·  
Validation: [../user-validation/](../user-validation/) ·  
Reviewer handout: [../user-validation/prototype-information.md](../user-validation/prototype-information.md)

---

## Canonical Event Page

Hero → Status → What’s important now → Event information →
Practical information (incl. Meals) → Downloads → People →
Related workshops → Actions

Focus changes by relationship and lifecycle. Section names stay stable.

Personalized sections show **Your** status first, then workshop
information, then Event-only `Updated · …` annotations when the workshop
itself changed.

---

## Principles (felt, not lectured)

- Every Event has a Home  
- One Event Page · Adaptive focus  
- Recognize, don't relearn · Focus, not page changes  
- The Event remembers personal participation  
- The Event changes · the participant progresses  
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
