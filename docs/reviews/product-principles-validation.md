# Product Principles Validation — Prototype v0.8

**Date:** 2026-08-02  
**Scope:** Evaluate whether the prototype *demonstrates* each Product Decision
Record through experience — not whether documentation states it.  
**Method:** Walkthrough + Adaptive Event screenshots (`v0.8-walkthrough`).  
**Updated for:** Canonical layout polish + removal of What’s New summary.

> **Note on numbering:** The task brief listed “PDR-0006 UX Regression Review.”
> In the repository, **PDR-0006 is One Event Page**. UX Regression Review is a
> **process** document (`docs/process/ux-regression-review.md`), not a PDR.
> Both are evaluated below.

---

## PDR-0001 — Every Event has a Home

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes** |
| **Where?** | After registration, Alex/Diana Prepare (`04`, `06`); My Events → Event Home; walkthrough keeps Event title in chrome through lifecycle |
| **Immediately understandable?** | **Mostly** — Prepare clearly feels like “my workshop home.” On-site/Afterwards still say “Event Home” in copy but look different |
| **Still weak?** | Home metaphor fractures when layout changes at On-site/Afterwards; Administrator leaves the Autumn home for a next-workshop stub |

---

## PDR-0002 — Adaptive Event

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes** |
| **Where?** | `/prototype/adaptive-event` Visitor / Alex / Morgan; walkthrough Morgan on shared Event Page; relationship status in hero |
| **Immediately understandable?** | **Yes** on Adaptive Event (lens switcher). Walkthrough teaches it over time rather than at one glance |
| **Still weak?** | Admin relationship not on Adaptive Event; On-site/Afterwards not presented as lenses of the same page |

---

## PDR-0003 — Event Lifecycle

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes** |
| **Where?** | Full walkthrough Discover → Prepare → On-site → Afterwards → Again; phase labels in chrome |
| **Immediately understandable?** | **Yes** as a story sequence |
| **Still weak?** | Lifecycle phases do not all share one page structure — phase change still equals UI change for On-site/Afterwards |

---

## PDR-0004 — Respect the User's Attention

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes** |
| **Where?** | ● Updated / ● Today / ● New on sections; Prepare “What’s important now” jumps to those sections; no What’s New dump; On-site calm |
| **Immediately understandable?** | **Yes** — navigate to content, not a change feed |
| **Still weak?** | Jump list on Prepare is a light index — must stay short or it becomes a mini-feed again |

---

## PDR-0005 — Enter long-lived information once. Reuse it everywhere.

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes — one of the strongest beats** |
| **Where?** | `03` Alex empty profile → `05` Diana Welcome back / ✓ reused / • remaining |
| **Immediately understandable?** | **Yes** — contrast is explicit and memorable without reading PDRs |
| **Still weak?** | Only Step 1 is shown; later wizard steps / cross-Event reuse are not walked; fields are prototype/fixture-driven |

---

## PDR-0006 — One Event Page

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes for relationships; partial for lifecycle** |
| **Where?** | Shared `_discover_content` for Discover, Prepare, Adaptive lenses, Organizer walkthrough |
| **Immediately understandable?** | **Yes** when comparing `01` vs `04` vs Adaptive trio |
| **Still weak?** | Registration wizard, On-site, Afterwards, Administrator are separate presentations — see [event-page-information-architecture-review.md](event-page-information-architecture-review.md) |

---

## PDR-0007 — Recognize, don't relearn

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes — primary win of v0.5** |
| **Where?** | Same section names/order Discover → Alex/Diana Prepare; Date & location (not Travel-as-product); enrichments in place |
| **Immediately understandable?** | **Yes** if reviewer compares `01` and `04` side by side |
| **Still weak?** | Recognition breaks again at On-site/Afterwards; walkthrough chrome (step strip) differs from production chrome — facilitators must ignore chrome when judging recognition |

---

## PDR-0008 — Focus, not page changes

| Question | Assessment |
|----------|------------|
| **Visible?** | **Yes** (post-refactor) |
| **Where?** | On-site (`07`) and Afterwards (`08`) share Discover skeleton; focus panels for schedule / thank-you actions; quiet sections collapsed |
| **Immediately understandable?** | **Yes** when comparing `01` / `04` / `07` / `08` side by side |
| **Still weak?** | Focus panel adds content *above* the skeleton — must stay visually secondary to Event title; registration wizard and admin stub still outside the page |

---

## Process — UX Regression Review (not a PDR)

| Question | Assessment |
|----------|------------|
| **Visible in process?** | **Yes** — `docs/process/ux-regression-review.md`; checklist in v0.5 review package |
| **Applied to this iteration?** | **Yes** — v0.5 deliberately restored Discover while unifying Prepare |
| **Immediately understandable?** | Process is clear for reviewers/agents |
| **Still weak?** | Must remain mandatory: lifecycle unification later could again thin Discover or overload On-site |

---

## Summary table

| Principle | Demonstrated? | Clarity | Weakest gap |
|-----------|---------------|---------|-------------|
| PDR-0001 Home | Yes | Medium-High | On-site/Afterwards look unlike Home |
| PDR-0002 Adaptive | Yes | High (Adaptive tool) | Admin lens missing |
| PDR-0003 Lifecycle | Yes | High (story) | Phase ≠ same page |
| PDR-0004 Attention | Yes | High | Enrichment density risk |
| PDR-0005 Reuse | Yes | **Very high** | Partial wizard only |
| PDR-0006 One Page | Partial | High where applied | Lifecycle extremes |
| PDR-0007 Recognize | Yes | High (01↔04↔07↔08) | Wizard / admin still separate |
| PDR-0008 Focus | Yes | High | Focus panel density |
| UX Regression process | Yes | High | Discipline ongoing |

---

## Overall principles verdict

The prototype **earns** its principles for:

1. Profile reuse (0005)  
2. Recognize after registration (0007)  
3. Relationship adaptation on one Event Page (0002 + 0006)  
4. Attention model on Prepare (0004)  

It **does not yet fully earn** a strict reading of “one adaptive Event Page across the entire lifecycle,” because On-site, Afterwards, and Administrator remain independent surfaces.

**For user validation:** Principles that matter most to infrequent participants (recognize, home, reuse, attention) are already experiential. Lifecycle extremes can be validated later or framed as intentional calm/minimal phases — but reviewers should not be told the *layout* is already unified end-to-end.
