# ChatGPT Review Package — Prototype v0.5

**Purpose:** Enable a complete Product & UX Review of Prototype v0.5, focused on **Recognize, don't relearn**.  
**Audience:** ChatGPT (product / UX review) — not end users.  
**Assumption:** ChatGPT cannot run the prototype locally. Screenshots and this package are the primary evidence.  
**Build label:** Prototype v0.5 Alpha 1  
**Primary Event:** HAI Workshop Level 1 — Autumn (`hai-workshop-l1-autumn-2026`)  
**Live entry (local):** `http://hai-platform.local/prototype` → **Walk through one workshop**  
**Walkthrough URL:** `http://hai-platform.local/prototype/walkthrough`  

**Screenshot root:** `tools/screenshots/v0.5-walkthrough/`  
Prefer `*-full.png` (full page). `*-viewport.png` is first-screen only.

**Related materials:**

| Document | Role |
|----------|------|
| [docs/prototype/PROTOTYPE.md](../prototype/PROTOTYPE.md) | Product overview |
| [docs/prototype/adaptive-event-storyboard.md](../prototype/adaptive-event-storyboard.md) | Facilitator storyboard |
| [docs/prototype/DEMO-GUIDE.md](../prototype/DEMO-GUIDE.md) | Demo script |
| [docs/prototype/releases/v0.5-alpha-1.md](../prototype/releases/v0.5-alpha-1.md) | Release notes |
| [docs/pdr/0007-recognize-dont-relearn.md](../pdr/0007-recognize-dont-relearn.md) | Core principle for this iteration |
| [docs/pdr/0006-one-event-page.md](../pdr/0006-one-event-page.md) | One Event Page |
| [docs/process/ux-regression-review.md](../process/ux-regression-review.md) | UX Regression Review process |
| [docs/reviews/product-ux-review-template.md](product-ux-review-template.md) | Product & UX Review template |
| [docs/reviews/chatgpt-review-package-v0.4.md](chatgpt-review-package-v0.4.md) | Prior package (baseline) |

---

## 1. Executive Summary

### What Prototype v0.5 demonstrates

Community Platform as **one recognizable Event Page** across relationships and lifecycle phases — not a registration funnel that becomes a different app after signup.

v0.4 established one continuous walkthrough. v0.5 fixes a spatial-memory failure: Event Home / Prepare must feel like **Discover continuing**, enriched with personal state and ● updates — not a redesigned participant dashboard.

### What changed compared to v0.4

| v0.4 | v0.5 |
|------|------|
| Discover = full Event Page | Same |
| Prepare often used parallel IA (e.g. Travel nav) | Prepare = **same section skeleton** as Discover |
| Section rename risk after registration | Stable names: Date & location, Accommodation, Downloads, Registration, Organizers |
| Adaptive Event / Event Home could feel like another product | Same page + in-place enrichments + Organize for Morgan |

### What reviewers should focus on

1. **Recognition** — Compare Discover (`01`) with Alex Prepare (`04`) and Diana Prepare (`06`). Same map?  
2. **Enrichment vs redesign** — Do ● updates live *inside* familiar sections?  
3. **Adaptive lenses** — Visitor → Alex → Morgan: same page identity?  
4. **Older / infrequent users** — Could someone who visits twice a year still find Date & location?  
5. **Regression** — Did Discover’s decide-and-register purpose survive?  
6. **Readiness** — Ready for user validation, or still facilitator-only?

**Success line (target):**

> This is not an event registration system.  
> It is one home for a workshop that evolves before, during and after the event.  
> I recognize where everything is after I register — I don’t relearn the page.  
> The platform remembers me, guides my attention to what matters, and supports the community without getting in its way.

---

## 2. Storyboard

Complete guided walkthrough. One section per step.

---

### Step 0 — Prototype Home (entry)

**Who:** Facilitator / first-time reviewer  

**Purpose:** Single primary action — Walk through one workshop.

**Expected takeaway:** One recommended story.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/00-prototype-home-full.png`

---

### Step 1 — Visitor discovers the workshop

**Route:** `/prototype/walkthrough/discover`  
**Who:** Visitor  

**Purpose:** Full public Event Page — Organizers, Description, Requirements, Date & location, Accommodation, Downloads, Price, Registration.

**Expected takeaway:** I can decide; I learn where information lives.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/01-discover-full.png`

---

### Step 2 — Alex registers for the first time

**Route:** `/prototype/walkthrough/register`  
**Who:** Alex  

**Purpose:** Registration overview for this Event.

**Expected takeaway:** Registration is the doorway, not the whole product.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/02-register-full.png`

---

### Step 3 — Alex creates a reusable participant profile

**Route:** `/prototype/walkthrough/alex-details`  
**Who:** Alex  

**Purpose:** Step 1 with empty long-lived fields.

**Expected takeaway:** Enter once — sets up Diana contrast.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/03-alex-profile-full.png`

---

### Step 4 — Alex · Prepare (same Event Page)

**Route:** `/prototype/walkthrough/alex-prepare`  
**Who:** Alex  

**Purpose:** **Critical recognition beat.** Same hero/sections as Discover; personal arrival/room/packing facts appear inside Date & location, Accommodation, Downloads; Registration shows status; What’s New optional.

**Expected takeaway:** I still know where everything is. The page got richer — not replaced.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/04-alex-prepare-full.png`

---

### Step 5 — Diana · profile reuse

**Route:** `/prototype/walkthrough/diana`  
**Who:** Diana  

**Purpose:** Welcome back · ✓ reused · • remaining.

**Expected takeaway:** Enter once. Reuse everywhere.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/05-diana-reuse-full.png`

---

### Step 6 — Diana · Prepare

**Route:** `/prototype/walkthrough/diana-prepare`  
**Who:** Diana  

**Purpose:** Same Event Page pattern as Alex Prepare.

**Expected takeaway:** Different person, same recognizable home.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/06-diana-prepare-full.png`

---

### Step 7 — On-site

**Route:** `/prototype/walkthrough/onsite`  
**Who:** Diana  

**Purpose:** Calm companion during the workshop.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/07-onsite-full.png`

---

### Step 8 — Afterwards

**Route:** `/prototype/walkthrough/afterwards`  
**Who:** Diana  

**Purpose:** Community continues after the weekend.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/08-afterwards-full.png`

---

### Step 9 — Morgan · Organizer

**Route:** `/prototype/walkthrough/organizer`  
**Who:** Morgan  

**Purpose:** Same Event identity; organizer tools as relationship, not a fork.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/09-organizer-full.png`

---

### Step 10 — Taylor · Next

**Route:** `/prototype/walkthrough/next`  
**Who:** Taylor  

**Purpose:** Series continues.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/10-next-full.png`

---

### Step 11 — Again

**Route:** `/prototype/walkthrough/again`  
**Who:** Visitor  

**Purpose:** Lifecycle loops.

**Screenshot:** `tools/screenshots/v0.5-walkthrough/11-again-full.png`

---

## 3. Screenshot Index

### Walkthrough

| Step | Full page |
|------|-----------|
| Home | `tools/screenshots/v0.5-walkthrough/00-prototype-home-full.png` |
| Discover | `.../01-discover-full.png` |
| Register | `.../02-register-full.png` |
| Alex profile | `.../03-alex-profile-full.png` |
| Alex Prepare | `.../04-alex-prepare-full.png` |
| Diana reuse | `.../05-diana-reuse-full.png` |
| Diana Prepare | `.../06-diana-prepare-full.png` |
| On-site | `.../07-onsite-full.png` |
| Afterwards | `.../08-afterwards-full.png` |
| Organizer | `.../09-organizer-full.png` |
| Next | `.../10-next-full.png` |
| Again | `.../11-again-full.png` |

### Adaptive Event

| File | Lens |
|------|------|
| `.../adaptive-visitor-full.png` | Visitor |
| `.../adaptive-participant-full.png` | Alex |
| `.../adaptive-organizer-full.png` | Morgan |

---

## 4. Product Principles

### Recognize, don't relearn (new — primary for v0.5)

**Demonstrated by:** Side-by-side Discover (`01`) and Alex Prepare (`04`) / Adaptive Visitor vs Alex. Section titles and order match; enrichments sit inside Date & location, Accommodation, Downloads, Registration.

### Every Event has a Home / One Event Page

**Demonstrated by:** Walkthrough Prepare and Adaptive Event reuse `_discover_content` — not a separate participant product.

### One Event, many perspectives

**Demonstrated by:** Adaptive lenses + Morgan step.

### One Event, many lifecycle phases

**Demonstrated by:** Prepare → On-site → Afterwards → Again.

### Enter once. Reuse everywhere.

**Demonstrated by:** Alex empty profile → Diana Welcome back.

### Respect attention

**Demonstrated by:** ● on sections; What’s New optional/collapsed.

---

## 5. UX Regression Review (v0.5 — implementer)

### 1. Which user journey became stronger?

Prepare / Event Home recognition after registration. Spatial memory preserved for infrequent visitors.

### 2. Which user journey might have become weaker?

On-site / Afterwards / Organizer walkthrough steps are still phase-specific surfaces (not yet the full Discover skeleton). Risk: reviewers may still see a “different page” mid-lifecycle. Acceptable for v0.5 if Discover ↔ Prepare recognition is clear; flag for later unification if On-site breaks recognition badly.

Discover must remain decide-focused — verify Register CTA and full public content still present (`01`).

### 3. Primary purpose preserved?

| Surface | Purpose preserved? |
|---------|-------------------|
| Discover | Yes — full decide content + Register |
| Prepare | Yes — prepare via enrichment of same page |
| Registration | Yes — profile reuse path intact |
| On-site | Yes — calm companion (phase UI) |
| Afterwards | Yes — soft close |

### 4. Story vs individual experience

Continuity improved without thinning Discover (lesson from v0.4).

### 5. Recognition check

Ask ChatGPT explicitly against screenshots `01` vs `04` vs `06` vs adaptive trio.

### 6. Checklist

- [x] Discover still inspires participation (structure retained)
- [x] Registration still feels simple
- [x] Event Home looks like Discover continuing
- [x] Section names/order stable (Date & location, not Travel-as-product)
- [x] Information primary; ● annotations
- [x] On-site calm
- [x] Afterwards closes lifecycle

---

## 6. Review questions for ChatGPT

1. Comparing Discover and Alex Prepare: would a 65-year-old who last visited six months ago know where Date & location is?  
2. Does any screen still feel like a different application after registration?  
3. Are enrichments clear without becoming a change feed?  
4. Is Adaptive Event (Visitor / Alex / Morgan) convincing as one page?  
5. Ready for first user validation with HAI participants?

---

## 7. Package / ZIP

Build folder: `tools/chatgpt-handoff-v0.5/`  
Archive: `tools/chatgpt-handoff-v0.5.zip`
