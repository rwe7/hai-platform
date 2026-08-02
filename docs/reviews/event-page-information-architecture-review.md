# Event Page Information Architecture Review

**Prototype:** v0.8 Alpha 1  
**Date:** 2026-08-02  
**Question:** Does the prototype consistently behave as **one adaptive Event Page**?

**Hypothesis:** Community Platform is fundamentally one adaptive Event Page.
Different users and lifecycle phases should experience the same Event with
different emphasis — not different applications.

**Method:** Review every guided-walkthrough step against the shared Event
Page skeleton introduced in v0.5 (`_discover_content.php`), plus Adaptive
Event lenses. Screenshots: `tools/screenshots/v0.8-walkthrough/`.

**Legend (emphasis):** High · Medium · Low · Hidden

---

## Canonical Event Page rhythm (v0.8)

1. Hero  
2. Status / Context  
3. What's important now (focus; Prepare jumps / On-site schedule / Afterwards thanks)  
4. Event information — Description, Requirements  
5. Practical information — Date & location, Accommodation, Price  
6. Downloads  
7. People — Organizers (+ Organize for Morgan)  
8. Related workshops / Community  
9. Actions — Registration  

Sections expand, collapse, or carry ● Updated / ● Today / ● New.
They do not move into a different IA. What’s New summary removed.

---

## Step-by-step review

### 0 · Prototype Home (facilitator entry)

| Question | Answer |
|----------|--------|
| Visible Event information | None as Event content — lists the story of one workshop |
| Strongest emphasis | Start the walkthrough |
| Less important | Scenario cards / Explore further |
| Intentionally hidden | Full Event Page |
| Same Event? | N/A — outside the product IA |

---

### 1 · Visitor (Discover)

**Route:** `/prototype/walkthrough/discover`  
**Surface:** Shared Event Page · Visitor

| Question | Answer |
|----------|--------|
| Visible | Full skeleton: Overview, Organizers, Description, Requirements, Date & location, Accommodation, Downloads, Agreements, Price, Registration |
| Strongest emphasis | Decide: hero summary, Description, Requirements, Price, Register CTA |
| Less important | Personal logistics (none yet) |
| Hidden | Participant enrichments (pickup, room, packing revisions); Organize tools |
| Same Event? | **Yes** — this is the reference Event Page |

---

### 2 · Registration Overview (Alex)

**Route:** `/prototype/walkthrough/register`  
**Surface:** Registration subflow (wizard overview)

| Question | Answer |
|----------|--------|
| Visible | Event title; numbered registration steps |
| Strongest emphasis | Registration journey structure |
| Less important | Full Event body (not shown) |
| Hidden | Almost all Event sections |
| Same Event? | **Partially** — clearly *about* the Event, but a **doorway overlay**, not the Event Page. Acceptable as a subflow if users return to the same page after. |

---

### 3 · Alex Profile

**Route:** `/prototype/walkthrough/alex-details`  
**Surface:** Registration Step 1 (empty long-lived profile)

| Question | Answer |
|----------|--------|
| Visible | Event title in chrome; profile fields (contact, emergency, diet, languages…) |
| Strongest emphasis | Enter reusable participant data |
| Less important | Event logistics / description |
| Hidden | Event Page sections |
| Same Event? | **No as a page** — wizard step. Same *Event identity* via title/chrome only. |

---

### 4 · Alex Event Home (Prepare)

**Route:** `/prototype/walkthrough/alex-prepare`  
**Surface:** Shared Event Page · Participant (enriched)

| Question | Answer |
|----------|--------|
| Visible | Full Discover skeleton + “You’re registered” + in-place enrichments under Date & location, Accommodation, Downloads, Registration; What’s New optional |
| Strongest emphasis | Personal prep facts (●) inside familiar sections; status |
| Less important | Marketing “decide” pressure (Register CTA gone) |
| Hidden | Organize tools; visitor-only Register button |
| Same Event? | **Yes** — strongest evidence for the hypothesis (v0.5) |

---

### 5 · Diana Registration

**Route:** `/prototype/walkthrough/diana`  
**Surface:** Registration Step 1 (returning / reuse)

| Question | Answer |
|----------|--------|
| Visible | Event title; Welcome back; ✓ reused vs • remaining; profile fields |
| Strongest emphasis | Profile reuse contrast |
| Less important | Full Event Page |
| Hidden | Event sections |
| Same Event? | **Same as Alex Profile** — subflow, not Event Page. Product principle visible; IA is wizard, not adaptive page. |

---

### 6 · Diana Event Home (Prepare)

**Route:** `/prototype/walkthrough/diana-prepare`  
**Surface:** Shared Event Page · Participant

| Question | Answer |
|----------|--------|
| Visible | Same as Alex Prepare |
| Strongest emphasis | Same Prepare pattern |
| Less important | Decide CTA |
| Hidden | Organize |
| Same Event? | **Yes** — different person, same page |

---

### 7 · On-site

**Route:** `/prototype/walkthrough/onsite`  
**Surface:** Shared Event Page · On-site focus (PDR-0008)

| Question | Answer |
|----------|--------|
| Visible | Same skeleton; focus panel = today’s schedule / next session; Date & location + Downloads highlighted; quieter sections collapsed |
| Strongest emphasis | Hero “Today’s workshop”; schedule; next session |
| Less important | Description, Requirements, Accommodation, Price, Registration (collapsed, still present) |
| Hidden | Nothing relocated to a new IA — collapsed only |
| Same Event? | **Yes** — focus change, not a new page |

---

### 8 · Afterwards

**Route:** `/prototype/walkthrough/afterwards`  
**Surface:** Shared Event Page · Afterwards focus (PDR-0008)

| Question | Answer |
|----------|--------|
| Visible | Same skeleton; focus panel = Photos / Feedback / Stay connected; familiar sections below (many collapsed) |
| Strongest emphasis | Thank you; after actions |
| Less important | Prep logistics (collapsed) |
| Hidden | Nothing relocated — collapsed only |
| Same Event? | **Yes** — focus change, not a new page |

---

### 9 · Organizer (Morgan)

**Route:** `/prototype/walkthrough/organizer`  
**Surface:** Shared Event Page · Organizer (+ Organize block)

| Question | Answer |
|----------|--------|
| Visible | Full Event skeleton + Organize (Participants, Waiting List, Payments, Announcements) + organizing status |
| Strongest emphasis | Organize ops stats near top; Event truth still present below |
| Less important | Participant ● enrichments (not shown on this lens) |
| Hidden | Visitor Register CTA |
| Same Event? | **Yes** — Adaptive/organizer walkthrough aligned with Discover skeleton |

---

### 10 · Administrator (Taylor · Next)

**Route:** `/prototype/walkthrough/next`  
**Surface:** Admin stub for *next* occurrence

| Question | Answer |
|----------|--------|
| Visible | Checklist: Event details, Pricing & capacity, Requirements & agreements, Open registration — for Spring workshop |
| Strongest emphasis | Series / next Event configuration |
| Less important | Autumn Event Page content |
| Hidden | Full Adaptive Event for Autumn or Spring |
| Same Event? | **No for Autumn Event Page** — intentionally shifts to **next Event** prep. Series continuity, not one adaptive page for the current workshop. Stub UI only. |

---

### 11 · Again

**Route:** `/prototype/walkthrough/again`  
**Surface:** Meta closing / cycle

| Question | Answer |
|----------|--------|
| Visible | Narrative that Spring opens; link back to Discover |
| Strongest emphasis | Lifecycle loops |
| Less important | Concrete Event sections |
| Hidden | Full Event Page (until Begin again) |
| Same Event? | **Meta** — product story beat, not an Event presentation |

---

## Secondary: Adaptive Event lenses

| Lens | Same Event Page? | Notes |
|------|------------------|-------|
| Visitor | Yes | Matches Discover body |
| Alex (participant) | Yes | Matches Prepare enrichments |
| Morgan (organizer) | Yes | + Organize block |

Best single demo of “one page, three relationships” at one frozen moment.

---

## Information Architecture Matrix

Emphasis of Event areas by relationship / lifecycle column.

| Event area | Visitor | Prepare | On-site | Afterwards | Organizer | Administrator |
|------------|---------|---------|---------|------------|-----------|---------------|
| Overview (hero / title / series) | **High** | **High** | **High** | **High** | **High** | Medium (next Event) |
| Description | **High** | Medium | Hidden | Hidden | Medium | Low / Hidden |
| Requirements | **High** | Medium | Hidden | Hidden | Medium | Medium (config stub) |
| Date & location | **High** | **High** (+ enrich) | Low (venue fragment) | Hidden | **High** | Medium (next dates) |
| Travel / arrival logistics | Hidden | **High** (inside Date & location) | Low | Hidden | Medium | Hidden |
| Accommodation | Medium | **High** (+ room) | Hidden | Hidden | Medium | Low |
| Downloads | Medium | **High** (+ ●) | Medium | Hidden | Medium | Hidden |
| Organizers | Medium | Medium | Hidden | Hidden | Medium | Low |
| Price / Payments (participant) | **High** | Medium | Hidden | Hidden | Medium | Medium (pricing stub) |
| Registration | **High** (CTA) | **High** (status) | Hidden | Hidden | Low | Medium (open reg) |
| What’s New / Announcements | Hidden | Low (optional) | Low (quiet) | Hidden | Medium (ops) | Hidden |
| Schedule | Hidden | Hidden | **High** | Hidden | Hidden | Hidden |
| Participants (ops / social) | Hidden | Hidden | Hidden | Hidden | **High** (ops) | Hidden |
| Payments (ops) | Hidden | Hidden | Hidden | Hidden | **High** | Low |
| Community / Stay connected | Hidden | Hidden | Hidden | **High** | Hidden | Hidden |
| Feedback | Hidden | Hidden | Hidden | **High** | Hidden | Hidden |
| Photos | Hidden | Hidden | Hidden | **High** | Hidden | Hidden |
| Related workshops | Hidden | Hidden | Hidden | **High** | Hidden | Medium |
| Organize / Configure | Hidden | Hidden | Hidden | Hidden | **High** | **High** (stub) |

Notes:

- **Travel** is not a separate top-level product area in v0.5; it is enrichment under **Date & location** (PDR-0007).
- **Administrator** column reflects the walkthrough “Next” stub (Spring), not a full admin Event Page.

---

## Final assessment

### Can Community Platform honestly be described as “One adaptive Event Page”?

**Yes for lifecycle focus states Discover → Prepare → On-site → Afterwards**
(plus relationship lenses). Registration wizard and Administrator “next workshop”
remain intentional non-page subflows / series stubs.

| Claim | Verdict | Evidence |
|-------|---------|----------|
| One Event identity | **Yes** | Same workshop title/id across walkthrough |
| One page for Visitor ↔ Registered ↔ Organizer | **Yes** | Shared `_discover_content` |
| Recognize after registration | **Yes** | Discover ↔ Prepare |
| One page across lifecycle focus | **Yes (PDR-0008)** | On-site / Afterwards = focus panel + same skeleton |
| Registration as part of the page | **Subflow** | Wizard doorway |
| Administrator on the same page | **Not yet** | Taylor “Next” series stub |

### Concrete evidence — same Event Page

- `01-discover` ↔ `04-alex-event-home` ↔ `07-onsite` ↔ `08-afterwards`
- Adaptive visitor / participant / organizer
- Organizer walkthrough reuses Discover skeleton + Organize

### Still separate (acceptable)

- Registration overview / profile wizard
- Administrator next-workshop stub

**One-line verdict:**

> The Event never changes — only the participant’s focus does. Discover, Prepare, On-site, and Afterwards are four states of one Event Page.
