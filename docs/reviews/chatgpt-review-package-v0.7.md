# ChatGPT Review Package — Focus validation (v0.7 handoff)

**Purpose:** Product & UX Review after **Focus, not page changes** (PDR-0008).  
**Handoff archive:** `tools/chatgpt-handoff-v0.7.zip`  
**Supersedes:** v0.6 architecture-validation package (pre-focus On-site/Afterwards).  
**Audience:** ChatGPT (cannot run the local prototype).  
**Build label:** Prototype v0.5 Alpha 1  
**Purpose:** Comprehensive Product & UX Review of Prototype **v0.5** focused on
architectural consistency â€” not new features.  
**Handoff archive:** `tools/chatgpt-handoff-v0.7.zip`  
**Audience:** ChatGPT (cannot run the local prototype).  
**Build label:** Prototype v0.5 Alpha 1  
**Primary Event:** HAI Workshop Level 1 â€” Autumn  

**Central hypothesis:**

> Community Platform is fundamentally one adaptive Event Page.  
> Different users and lifecycle phases should experience the same Event with
> different emphasis â€” not different applications.

---

## How to use this package

1. Read this START-HERE document.  
2. Read **architecture reviews** (IA matrix, navigation map, principles validation).  
3. Walk **screenshots/** in order `00` â†’ `11`, then Adaptive trio.  
4. Consult **docs/pdr/** for intended principles.  
5. Answer the review questions in Â§7.

---

## Package map

| Path | Role |
|------|------|
| `START-HERE-chatgpt-review-package-v0.6.md` | This brief |
| `VERIFICATION.md` | What was packaged |
| `docs/reviews/event-page-information-architecture-review.md` | **IA review + matrix + verdict** |
| `docs/reviews/prototype-navigation-map.md` | Full navigation map |
| `docs/reviews/product-principles-validation.md` | PDR-by-PDR validation |
| `docs/PROTOTYPE.md` | Product overview |
| `docs/DEMO-GUIDE.md` | Facilitator path |
| `docs/adaptive-event-storyboard.md` | Storyboard |
| `docs/adaptive-event.md` | Adaptive Event architecture |
| `docs/event-lifecycle.md` | Lifecycle |
| `docs/release-v0.5-alpha-1.md` | Release notes (product build) |
| `docs/pdr/` | PDR-0001 â€¦ 0007 |
| `docs/process/ux-regression-review.md` | UX Regression process |
| `screenshots/` | Full-page PNGs |

---

## 1. What is the product?

Community Platform (prototype) is a home for a workshop community Event â€”
before, during, and after â€” not a standalone registration funnel.

Users should **recognize** the Event Page across relationships (visitor â†’
participant â†’ organizer) and over time.

---

## 2. Why is it different?

| Typical event systems | This prototypeâ€™s claim |
|----------------------|-------------------------|
| Public page vs member dashboard vs organizer tool | One Event Page, adapted |
| Inbox / message feed as home | Information areas; â— annotations |
| Re-enter profile every event | Enter once; reuse |
| Redesign after registration | Recognize, don't relearn |

---

## 3. How is it structured?

See [event-page-information-architecture-review.md](event-page-information-architecture-review.md).

**Short version:**

- **Unified now:** Visitor Discover, Participant Prepare, Organizer (+ Adaptive lenses).  
- **Still separate surfaces:** Registration wizard, On-site companion, Afterwards list, Administrator next-workshop stub.

---

## 4. How does the user move through it?

See [prototype-navigation-map.md](prototype-navigation-map.md).

Primary path: Prototype Home â†’ Walkthrough `01`â€¦`11`.  
Secondary: Adaptive Event relationship switcher.

---

## 5. Which principles are actually visible?

See [product-principles-validation.md](product-principles-validation.md).

Strongest experiential: **0005 Reuse**, **0007 Recognize**, **0002/0006 Adaptive One Page** (relationship axis).  
Weakest against a strict one-page reading: lifecycle extremes + admin.

---

## 6. Screenshot index

Prefer `*-full.png`.

| File | Screen |
|------|--------|
| `00-prototype-home-full.png` | Prototype Home |
| `01-discover-full.png` | Discover |
| `02-registration-overview-full.png` | Registration Overview |
| `03-alex-profile-full.png` | Alex Profile |
| `04-alex-event-home-full.png` | Alex Event Home |
| `05-diana-registration-full.png` | Diana Registration |
| `06-diana-event-home-full.png` | Diana Event Home |
| `07-onsite-full.png` | On-site |
| `08-afterwards-full.png` | Afterwards |
| `09-organizer-full.png` | Organizer |
| `10-administrator-full.png` | Administrator (Next) |
| `11-again-full.png` | Again |
| `adaptive-visitor-full.png` | Adaptive Â· Visitor |
| `adaptive-participant-full.png` | Adaptive Â· Alex |
| `adaptive-organizer-full.png` | Adaptive Â· Morgan |

**Critical comparisons:** `01` â†” `04` â†” `06`; Adaptive visitor â†” participant â†” organizer; `01`/`04` vs `07`/`08` (lifecycle gap).

---

## 7. Review questions for ChatGPT

1. Can the product honestly be called **one adaptive Event Page**? Where yes / where no?  
2. Does Discover â†’ Alex Event Home preserve spatial memory for older infrequent users?  
3. Are On-site and Afterwards acceptable as intentional emphasis shifts, or do they break the architecture story?  
4. Which PDRs are proven by screenshots alone?  
5. Is the prototype ready for **broader user validation** with HAI participants, or still facilitator-only?  
6. What is the single highest-risk architectural inconsistency to resolve next (no feature laundry list)?

---

## 8. Implementer verdict (for challenge, not acceptance)

From the IA review: **partial yes** â€” relationship adaptation on one page is real; full-lifecycle one page is not yet true. Optimize the review for clarity of that distinction.

