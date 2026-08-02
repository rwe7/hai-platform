# ChatGPT Review Package — Prototype v0.4

**Purpose:** Enable a final Product & UX Review of Prototype v0.4 and decide whether it is ready for first user validation.  
**Audience:** ChatGPT (product / UX review) — not end users.  
**Assumption:** ChatGPT cannot run the prototype locally. Screenshots and this package are the primary evidence.  
**Build label:** Prototype v0.4 Alpha 1  
**Primary Event:** HAI Workshop Level 1 — Autumn (`hai-workshop-l1-autumn-2026`)  
**Live entry (local):** `http://hai-platform.local/prototype` → **Walk through one workshop**  
**Walkthrough URL:** `http://hai-platform.local/prototype/walkthrough`  

**Screenshot root:** `tools/screenshots/v0.4-walkthrough/`  
Prefer `*-full.png` (full page). `*-viewport.png` is first-screen only.

**Related materials:**

| Document | Role |
|----------|------|
| [docs/prototype/PROTOTYPE.md](../prototype/PROTOTYPE.md) | Product overview |
| [docs/prototype/adaptive-event-storyboard.md](../prototype/adaptive-event-storyboard.md) | Facilitator storyboard |
| [docs/prototype/DEMO-GUIDE.md](../prototype/DEMO-GUIDE.md) | Demo script |
| [docs/prototype/releases/v0.4-alpha-1.md](../prototype/releases/v0.4-alpha-1.md) | Release notes |
| [docs/reviews/prototype-v0.3-product-review.md](prototype-v0.3-product-review.md) | Prior review (baseline for “what changed”) |
| [docs/process/ux-regression-review.md](../process/ux-regression-review.md) | UX Regression Review process (mandatory) |
| [docs/reviews/product-ux-review-template.md](product-ux-review-template.md) | Product & UX Review template |

---

## 1. Executive Summary

### What Prototype v0.4 demonstrates

Community Platform as **one home for one workshop** that evolves before, during, and after the event — not as an event registration system.

A guided walkthrough follows a single Event through:

- discovery and first-time registration (Alex),
- reusable participant profile,
- Event Home (Prepare),
- returning-participant registration (Diana) with profile reuse,
- Prepare → On-site → Afterwards,
- organizer (Morgan) and administrator (Taylor) on the same Event / series,
- the lifecycle beginning again for the next workshop.

### What changed compared to v0.3

| v0.3 | v0.4 |
|------|------|
| Parallel demo cards (Adaptive Event, Alex, Diana, On-site…) | **One primary path:** Walk through one workshop |
| Relationship and lifecycle shown as separate demos | Same Event lived **in sequence over time** |
| Afterwards mostly documented | **Minimal Afterwards** in the walkthrough |
| Diana as a separate “returning” demo | Diana **inside** the main story (profile reuse beat) |
| Reviewers needed a facilitator to assemble the story | Story is the default entry; Adaptive Event is secondary |

v0.4 did **not** add a large feature set. It optimized for **continuity and product understanding**.

### What reviewers should focus on

1. **Coherence** — Does it feel like one Event, or still a stack of screens?  
2. **Memorable beats** — Alex empty profile → Diana “Welcome back” / reused vs remaining.  
3. **Event Home** — Information primary; changes as annotations (●); What’s New optional.  
4. **On-site** — Does the platform stay out of the workshop’s way?  
5. **Afterwards** — Is “community continues” credible with a minimal surface?  
6. **Readiness** — Is this enough for first **user validation**, or only for facilitated stakeholder demos?

**Success line (target):**

> This is not an event registration system.  
> It is one home for a workshop that evolves before, during and after the event.  
> The platform remembers me, guides my attention to what matters, and supports the community without getting in its way.

---

## 2. Storyboard

Complete guided walkthrough. One section per step.

---

### Step 0 — Prototype Home (entry)

**Who:** Facilitator / first-time reviewer  

**Purpose:** Establish a single primary action — Walk through one workshop — and demote secondary exploration.

**Expected takeaway:** There is one recommended story, not a menu of unrelated demos.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/00-prototype-home-full.png`  
*(viewport: `00-prototype-home-viewport.png`)*

---

### Step 1 — Visitor discovers the workshop

**Route:** `/prototype/walkthrough/discover`  
**Who:** Visitor  

**Purpose:** Full public workshop page (Discover) — hero, overview, description, why participate, date & location, practical info, price — then Register. Decide before registering.

**Expected takeaway:** I understand whether this workshop is right for me; Register comes after that decision.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/01-discover-full.png`

---

### Step 2 — Alex registers for the first time

**Route:** `/prototype/walkthrough/register`  
**Who:** Alex  

**Purpose:** Registration overview (wizard steps) for a first-time participant on this Event.

**Expected takeaway:** Registration is a short journey into *this* workshop — the doorway, not the whole product.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/02-register-full.png`

---

### Step 3 — Alex creates a reusable participant profile

**Route:** `/prototype/walkthrough/alex-details`  
**Who:** Alex  

**Purpose:** Registration Step 1 with **empty** long-lived fields (contact, emergency, diet, languages, etc.).

**Expected takeaway:** First-time participants enter profile details once. Sets up the Diana contrast.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/03-alex-profile-full.png`

---

### Step 4 — Alex enters Event Home (Prepare)

**Route:** `/prototype/walkthrough/alex-prepare`  
**Who:** Alex  

**Purpose:** Same Event as Event Home · Prepare. Primary nav = workshop information sections; ● marks updates; What’s New collapsed/optional.

**Expected takeaway:** After registering, I have a **home** for this workshop. I navigate to information, not to a change feed.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/04-alex-prepare-full.png`

---

### Step 5 — Diana opens the same workshop (profile reuse)

**Route:** `/prototype/walkthrough/diana`  
**Who:** Diana  

**Purpose:** Same Event, Registration Step 1 for a returning participant: “Welcome back, Diana.” ✓ Already reused vs • Still needed; fields marked “From your profile.”

**Expected takeaway:** *Enter long-lived information once. Reuse it everywhere.* — felt, not explained.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/05-diana-reuse-full.png`

---

### Step 6 — Diana prepares for the workshop

**Route:** `/prototype/walkthrough/diana-prepare`  
**Who:** Diana  

**Purpose:** Event Home · Prepare again, now as Diana — same home pattern, same Event identity.

**Expected takeaway:** Different person, same Event Home. Relationship changed; the product did not fork.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/06-diana-prepare-full.png`

---

### Step 7 — Diana experiences On-site

**Route:** `/prototype/walkthrough/onsite`  
**Who:** Diana  

**Purpose:** Calm On-site Event Home — schedule, venue, meals, downloads, emergency, quiet notes.

**Expected takeaway:** During the workshop the platform is a quiet companion. It does not compete for attention.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/07-onsite-full.png`

---

### Step 8 — Diana reaches Afterwards

**Route:** `/prototype/walkthrough/afterwards`  
**Who:** Diana  

**Purpose:** Minimal after phase — thank you, photos placeholder, feedback, related workshops, stay connected.

**Expected takeaway:** The Event Home continues after the weekend. Community does not end at checkout.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/08-afterwards-full.png`

---

### Step 9 — Morgan opens the same Event as organizer

**Route:** `/prototype/walkthrough/organizer`  
**Who:** Morgan  

**Purpose:** Same workshop title/identity with organizer areas (participants, waiting list, payments, announcements — vision-level).

**Expected takeaway:** One Event, many perspectives. Organizer tools are a relationship lens, not a different app.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/09-organizer-full.png`

---

### Step 10 — Taylor creates the next workshop

**Route:** `/prototype/walkthrough/next`  
**Who:** Taylor  

**Purpose:** Administrator stub — configure next occurrence (details, pricing, agreements, open registration).

**Expected takeaway:** The series continues inside the same platform. Admin is not a separate product world.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/10-next-full.png`

---

### Step 11 — The lifecycle begins again

**Route:** `/prototype/walkthrough/again`  
**Who:** Visitor (next occurrence)  

**Purpose:** Close the loop — Spring workshop opens; visitor can begin again as Discover.

**Expected takeaway:** Workshops recur. The product story is cyclical, not a one-shot registration funnel.

**Screenshot:** `tools/screenshots/v0.4-walkthrough/11-again-full.png`

---

## 3. Screenshot Index

All paths relative to repository root. Grouped logically.

### Prototype Home

| File | Notes |
|------|--------|
| `tools/screenshots/v0.4-walkthrough/00-prototype-home-full.png` | Primary CTA + explore further |
| `tools/screenshots/v0.4-walkthrough/00-prototype-home-viewport.png` | First viewport |
| `tools/screenshots/prototype-home-full.png` | Older capture (pre–v0.4 home); prefer v0.4 folder |

### Walkthrough (complete story)

| Step | Full page | Viewport |
|------|-----------|----------|
| Discover | `.../01-discover-full.png` | `.../01-discover-viewport.png` |
| Register | `.../02-register-full.png` | `.../02-register-viewport.png` |
| Alex profile | `.../03-alex-profile-full.png` | `.../03-alex-profile-viewport.png` |
| Alex Event Home | `.../04-alex-prepare-full.png` | `.../04-alex-prepare-viewport.png` |
| Diana reuse | `.../05-diana-reuse-full.png` | `.../05-diana-reuse-viewport.png` |
| Diana Event Home | `.../06-diana-prepare-full.png` | `.../06-diana-prepare-viewport.png` |
| On-site | `.../07-onsite-full.png` | `.../07-onsite-viewport.png` |
| Afterwards | `.../08-afterwards-full.png` | `.../08-afterwards-viewport.png` |
| Organizer | `.../09-organizer-full.png` | `.../09-organizer-viewport.png` |
| Next (admin) | `.../10-next-full.png` | `.../10-next-viewport.png` |
| Again | `.../11-again-full.png` | `.../11-again-viewport.png` |

### Adaptive Event (secondary exploration)

| File | Lens |
|------|------|
| `tools/screenshots/v0.4-walkthrough/adaptive-visitor-full.png` | Visitor |
| `tools/screenshots/v0.4-walkthrough/adaptive-participant-full.png` | Alex / registered |
| `tools/screenshots/v0.4-walkthrough/adaptive-organizer-full.png` | Morgan |

### Event Home / registration (standalone, older or deep-dive)

| File | Notes |
|------|--------|
| `tools/screenshots/registration-step1-first-time-full.png` | Alex-style Step 1 (standalone) |
| `tools/screenshots/registration-step1-returning-full.png` | Diana-style Step 1 (standalone) |
| `tools/screenshots/event-details-first-time-full.png` | Event Details outside walkthrough |
| `tools/screenshots/event-details-mobile-full.png` | Mobile Event Details (may be older home misfile — verify if used) |

### On-site / Afterwards / Organizer / Administrator

Covered primarily by walkthrough shots `07`–`10` above. Standalone Afterwards also exists in product at `/prototype/event/<id>/afterwards`.

---

## 4. Product Principles

How each principle is **demonstrated** (not described).

### Every Event has a Home

**Demonstrated by:** After Alex registers, Step 4 opens **Event Home** for the same workshop title. Diana’s Prepare (Step 6), On-site (7), and Afterwards (8) are the same home evolving — not separate apps. Chrome keeps the Event title visible across steps.

### One Event, many perspectives

**Demonstrated by:** Walkthrough moves Visitor → Alex → Diana → Morgan → Taylor on **HAI Workshop Level 1 — Autumn** (and Spring as next). Secondary Adaptive Event screenshots show Visitor / participant / organizer lenses on the same Event at one moment.

### One Event, many lifecycle phases

**Demonstrated by:** Continuous path Discover → Prepare (Alex/Diana) → On-site → Afterwards → series continues (Again). Phase badge on Event Home (Prepare / Afterwards) and On-site calm layout show phase change without product fork.

### Enter long-lived information once. Reuse it everywhere.

**Demonstrated by:** Step 3 (Alex — empty profile fields) immediately followed by Step 5 (Diana — Welcome back, ✓ reused list, pre-filled “From your profile,” • still needed for arrival/accommodation/workshop questions). No principle banner required if the contrast lands.

### Respect the User's Attention

**Demonstrated by:** Event Home leads with **Workshop information** sections; ● annotates updates; What’s New is optional/collapsed. Users open sections for full content rather than living in a change feed.

### The platform never competes with the workshop for attention

**Demonstrated by:** On-site (Step 7) — sparse layout, schedule/map/meals/emergency, promise “Here when you need it. The workshop comes first.” No inbox/chat surface in that phase.

---

## 5. Remaining Questions

Known uncertainties — list only; do not solve here.

1. Is **What’s New** sufficiently unobtrusive on Event Home, or does it still pull focus?  
2. Is **Event Home** already the correct information architecture for Prepare, or will sections need rethinking after user tests?  
3. Is **Afterwards** complete enough to communicate “community continues,” or does it feel like a stub that undercuts the lifecycle?  
4. Is **Prototype Home** sufficiently focused, or does “Explore further” still fragment first-time reviewers?  
5. Does the walkthrough chrome (step rail, Continue) feel like product or like a slide deck?  
6. Is the **Alex → Diana** jump in time/persona clear enough without narration?  
7. Does **Alex Event Home** then **Diana Event Home** feel like the same home twice (redundant) or like intentional dual perspectives?  
8. Is the **organizer** lens deep enough for organizers to recognize their world, or only a label?  
9. Is **Taylor / Next / Again** credible, or does the series loop feel bolted on?  
10. Are venue/naming details consistent enough that “same Event” never feels staged?  
11. Can a **first-time reviewer complete the walkthrough without a facilitator** and still reach the success line?  
12. Which principle remains **weakest** when someone only skims screenshots vs clicking Continue?

---

## 6. What is intentionally NOT implemented

Outside Prototype v0.4 on purpose — vision continuity over completeness.

| Omitted | Why outside v0.4 |
|---------|------------------|
| Persistence / database for demo data | Scenario fixtures keep demos instant and resettable |
| Authentication / real login | Personas are switched by walkthrough/scenario, not accounts |
| Messaging / chat / inbox | Would compete with On-site calm principle |
| Notifications | Attention model not yet productized as a notification system |
| Backend integrations (email, CRM, legacy HAI delivery) | UX validation first; integrations later |
| Payment providers | Pricing is presentational; payment lifecycle is post-vision |
| Full registration Steps 2–4 | Enough of Step 1 + contrast; options/agreements/review are stubs |
| Full organizer workflows | Morgan communicates *same Event, organize* — not ops completeness |
| Full administrator tooling | Taylor is a series-continuation stub |
| Production HumHub module depth | Prototype module is the UX vehicle ([ADR-0004](../adr/0004-prototype-module-layout.md)) |

---

## 7. Review Questions for ChatGPT

Checklist for the final Product & UX Review:

- [ ] Is the **product story coherent** from Prototype Home through Again?  
- [ ] Does the walkthrough feel like **one evolving Event**, not a collection of demos?  
- [ ] Does the **Alex → Diana** contrast make profile reuse memorable without explanation?  
- [ ] Does **Event Home** successfully treat information as primary and changes as annotations?  
- [ ] Does **On-site** convincingly stay out of the workshop’s way?  
- [ ] Is **Afterwards** sufficient to close the lifecycle for validation, or a critical gap?  
- [ ] Which **product principle is still weakest**?  
- [ ] Does Prototype Home’s **Explore further** help or hurt first-time understanding?  
- [ ] Is the prototype ready for **first user validation** (unfacilitated or lightly facilitated)?  
- [ ] If not ready, what is the **minimum** fix before users see it?  
- [ ] What should **Prototype v0.5** focus on?  

### Requested verdict format

Please conclude with:

1. **Overall verdict** (ready / ready with caveats / not ready for user validation)  
2. **Strongest moment** in the walkthrough  
3. **Weakest moment** or principle  
4. **Top 3 recommendations** for v0.5 (prioritized)  
5. One sentence a HAI organizer might say after the walkthrough  

---

*End of ChatGPT Review Package — Prototype v0.4*
