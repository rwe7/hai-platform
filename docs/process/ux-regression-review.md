# UX Regression Review

## Purpose

Whenever a significant UX refactoring is performed, verify that improving
one part of the product has not unintentionally weakened another.

The objective is to preserve existing strengths while introducing new
ideas.

**Lesson (Prototype v0.4):** The overall product story became stronger,
but Discover briefly became weaker because its primary purpose (help
visitors *decide*) was partially lost. That was not a coding error — it
was a UX regression. This process exists to catch the same class of
problem before a prototype iteration is considered complete.

---

## When this review is required

Run a UX Regression Review when:

- a major prototype iteration ships (e.g. v0.4 → v0.5),
- a significant UX refactoring changes information architecture,
  navigation, or the primary journey,
- Product & UX Review is performed for a prototype release.

This review is **mandatory** before considering a prototype iteration
complete.

Full Product & UX Reviews must include a **UX Regression Review**
section. Use the template:
[docs/reviews/product-ux-review-template.md](../reviews/product-ux-review-template.md).

---

## Review Process

For every major prototype iteration answer the following questions.

### 1. Which user journey became stronger?

Describe the intended improvement.

Examples:

- Discover
- Register
- Prepare
- On-site
- Afterwards
- Organizer
- Administrator

---

### 2. Which user journey might have become weaker?

Look specifically for unintended regressions.

Do not assume that improvements are free.

---

### 3. Was the primary purpose of every affected page preserved?

Examples:

**Discover**

Primary purpose:
Help visitors decide whether they want to join.

**Prepare**

Primary purpose:
Help registered participants prepare.

**On-site**

Primary purpose:
Provide information without competing for the workshop.

**Afterwards**

Primary purpose:
Support reflection and continued community.

Also check:

**Register** — Collect what is needed without intimidation; reuse long-lived profile data where possible.

**Event Home** — One home for the Event; information primary; changes as annotations.

**Organizer / Administrator** — Same Event (or series), different relationship — not a different product.

---

### 4. Did the product story improve by sacrificing an individual experience?

If yes,

reconsider the design.

The overall story must never become stronger by making one individual
phase less useful.

---

### 5. Recognition check (spatial memory)

For every Event-facing screen ask:

> Would a participant who visited this workshop six months ago immediately
> recognize where everything is?

If not, redesign toward enrichment of the stable Event Page — do not invent
a parallel information architecture after registration.
([PDR-0007](../pdr/0007-recognize-dont-relearn.md))

---

### 6. Regression Checklist

Before every prototype release verify:

- [ ] Discover still inspires participation.
- [ ] Registration still feels simple.
- [ ] Event Home remains the participant's home **and looks like Discover continuing**.
- [ ] Section names/order stay stable across relationships.
- [ ] Information remains primary.
- [ ] Changes remain annotations.
- [ ] On-site stays calm.
- [ ] Afterwards closes the lifecycle.

---

## Process Change

Every future **Product & UX Review** must include a **UX Regression
Review** section answering the questions above and completing the
checklist.

Prototype documentation should point facilitators and reviewers to this
process (see [docs/prototype/README.md](../prototype/README.md)).

Workspace agents and ChatGPT should treat an incomplete UX Regression
Review as a blocker for “iteration complete,” the same way missing
verification blocks an implementation task.

---

## Related

| Document | Role |
|----------|------|
| [product-ux-review-template.md](../reviews/product-ux-review-template.md) | Review write-up template |
| [development-workflow.md](../development-workflow.md) | Design → implement → verify → review |
| [prototype/README.md](../prototype/README.md) | Prototype documentation index |
| [chatgpt-review-package-v0.5.md](../reviews/chatgpt-review-package-v0.5.md) | Example review package (v0.5) |
