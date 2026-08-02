# Product & UX Review — Prototype v0.3

**Date:** 2026-08-02  
**Reviewer role:** Product designer / UX architect (not engineering)  
**Materials:** Handoff ZIP (`tools/chatgpt-handoff-2026-08-02`), live prototype surfaces, `docs/prototype/*`  
**Scope:** Vision communication and experience coherence — not bugs, not code quality  

---

## Overall assessment

Prototype v0.3 is a **credible vision prototype**. It no longer reads as “a few nice screens for registration.” The strongest moments — Adaptive Event lens switching, Prepare Event Home with section-first navigation, and the On-site calm companion — make Community Platform feel like a **workshop home that evolves**, not an event form.

It is **not yet one continuous story**. A first-time reviewer can understand the ideas **if they follow the facilitator path** on Prototype Home. If they explore freely, they still encounter **parallel entry points** (Adaptive Event demo vs Alex Event Details vs Diana Event Home vs On-site) that feel related in branding but not yet like a single lived journey through time.

**Verdict for HAI organizers:** Comfortable for a **facilitated** walkthrough (30–45 minutes with a guide). Not yet comfortable for **unfacilitated** self-serve exploration without explanation.

**Direction for v0.4:** Collapse the story into one Event surface that moves through lifecycle with relationship as a secondary adaptation — so reviewers experience continuity instead of choosing between demos.

---

## Strengths

1. **Key Ideas land early**  
   Prototype Home states the product in one line (“One Event. One Community. One evolving experience”) and four principles. That framing is unusually clear for this stage.

2. **Adaptive Event demo works**  
   Visitor → Alex → Morgan keeps the same hero (title, date, place, price band). The Register vs “You’re registered” vs “You’re organizing” contrast is immediate. Reviewers can answer “how many Events?” with “one” after that exercise.

3. **Respect Attention refined in the right direction**  
   Event Home now leads with **Workshop information**. Dots (`Travel ●`) annotate without becoming a feed. Sections show **full content** with selective “Changed” highlights. What’s New is demoted — correctly treating changes as annotations.

4. **On-site embodies a hard principle**  
   “Here when you need it. The workshop comes first.” plus schedule / map / meals / emergency / quiet footer is the clearest demonstration that the platform should **not compete with the room**. This is emotionally and strategically distinctive for HAI.

5. **Visual identity is cohesive enough**  
   Shared brand bar, serif titles, teal accents, and the green hero create recognition across lenses. Same workshop identity is readable without reading the docs.

6. **Documentation and storyboard support facilitation**  
   Lifecycle + adaptive dimensions + storyboard give facilitators a script. That is appropriate for a vision prototype.

---

## Weaknesses

1. **The product still feels like a demo menu**  
   Prototype Home offers Adaptive Event, On-site, Alex, Diana, Morgan as parallel cards. That teaches concepts but fragments the narrative. Reviewers may conclude “there are several prototypes” rather than “there is one product journey.”

2. **Adaptive Event is partly didactic**  
   Labels such as “Difference for visitors: start registration” and “presentation only” help facilitators but break immersion. Organizers may feel they are watching a slide deck with a switcher, not using a product.

3. **Lifecycle is named more than lived**  
   Prepare and On-site are real. Discover exists as Event Details / Visitor lens. **Afterwards is almost absent in experience** (docs only). Transitions between phases are manual previews (`Preview On-site`, `Prepare view`) rather than a continuous timeline.

4. **Relationship demos and lifecycle demos don’t share one path**  
   Alex in Adaptive Event (registered, Prepare-ish) is not the same continuous person as Alex registering from Event Details, nor as Diana preparing. Personas teach well; continuity of “my workshop over time” is weaker.

5. **Inconsistencies undercut “one Event”**  
   Example risk from screenshots/fixtures: location naming can differ across surfaces (e.g. Seminarhaus variants). Even small mismatches make “same Event” feel staged.

6. **Organizer lens is thin**  
   Morgan’s Participants / Waiting List / Payments / Announcements communicate the *idea* of ops on the same Event, but there is no depth. Fine for vision; insufficient if organizers are asked to “evaluate their workspace.”

7. **Diana card copy lags the UX**  
   Prototype Home still steers Diana toward “see what changed,” while Event Home correctly prioritizes information sections. Messaging drift re-centers the product on updates.

---

## Missing concepts (experience gaps)

| Concept | In docs? | Experienced in UI? |
|---------|----------|-------------------|
| Discover → Register | Yes | Yes (Alex / Visitor) |
| Prepare / Event Home | Yes | Yes (Diana) |
| What’s New as annotation | Yes | Yes (refined) |
| On-site calm companion | Yes | Yes |
| Afterwards | Yes | **No** (critical lifecycle hole) |
| One continuous participant arc | Partial | **Weak** |
| Community after the workshop | Partial | **No** |
| Organizer day-of quiet mode | Partial | **No** (ops lens is Prepare-flavored) |
| Administrator | Stub | No |

---

## UX observations

### Product story

- **With facilitation:** Strong. Key Ideas + Adaptive Event + Diana Prepare + On-site is a coherent arc.
- **Without facilitation:** Medium. People may bounce between cards and miss that On-site is the *same* home in another phase.
- Differentiation (“not just registration”) is **visible** in On-site and Prepare Event Home; less so if someone only opens Alex’s registration flow.

### Adaptive Event

- **Obvious** inside `/prototype/adaptive-event` because the switcher forces the comparison.
- **Less obvious** when moving from Alex’s classic Event Details to Diana’s Event Home — different chrome, different hero treatment, different entry metaphor.
- Risk: Adaptive Event remains a **teaching toy** rather than the **default product model**.

### Event lifecycle

| Phase | Visibility | Consistency |
|-------|------------|-------------|
| Discover | Good | Visitor / Event Details |
| Prepare | Good | Event Home + badge |
| On-site | Good (standalone) | Feels related, but linked as “preview,” not arrived-at |
| Afterwards | Poor | Documented only |

Phase badges help. A reviewer still cannot *feel* time passing on one Event without facilitator narration.

### Respect the User’s Attention

**Much improved** on Event Home:

- Sections first  
- Small dots  
- Full section content  
- Optional What’s New  

Remaining cognitive load:

- Prototype Home still asks users to choose among many conceptual demos.
- Adaptive Event participant view still explains itself (“Full sections are the destination…”).
- “CHANGED” badges inside sections are clear but slightly loud; acceptable for experiment, may need softer styling for production taste.
- Users may still wonder whether the dot means “unread message” until they open a section once — one learning moment is OK if the section rewards them with full information.

### Information architecture

**Clear purposes when inside Event Home:** Registration, Travel, Downloads, Accommodation, Organizer each earn their place.

**Duplication / competition:**

- Adaptive Event participant areas vs Diana Event Home (two presentations of Prepare).
- Discover Event Details vs Adaptive Visitor (overlapping).
- What’s New optional list vs dots on sections (intentional redundancy — keep light).

**Findability:** Good for Prepare. On-site findability is excellent *once there*. Crossing from Prepare → On-site is the weak link.

---

## Architectural observations (product architecture, not code)

1. **Two dimensions (relationship × lifecycle) are the right model** — and currently easier to see in documentation than in a single interactive object.

2. **Lists as indexes (My Events) are correct** — do not let My Events become a second home.

3. **The next architectural UX move is unification**, not more sections: one Event URL/family, relationship as lens, lifecycle as phase. Facilitator switchers can remain, but they should switch dimensions of *one surface*, not open alternate apps.

4. **On-site proves a governance rule for the product:** density and engagement must drop when the workshop is live. That should constrain future feature proposals (chat, social feeds, gamification) more than any backlog item.

---

## Product principles — visibility scorecard

| Principle | Visible in experience? | Mostly docs? | Notes |
|-----------|------------------------|--------------|-------|
| Community before Technology | Partial | Yes | Tone is human; little post-event community yet |
| Every Event has a Home | **Yes** | — | Event Home + On-site make this real |
| Adaptive Event | **Yes** (in demo) | Partial | Needs to become default, not a card |
| Respect the User’s Attention | **Yes** (Prepare) | — | Strong after v0.3 refinement |
| Never compete with the workshop | **Yes** (On-site) | — | Best principle demonstration in the prototype |

---

## Would I present this to HAI organizers?

**Yes — as a facilitated vision session.**

Not yet as:

- a self-serve click-through without a host, or  
- a readiness review for “build this next quarter as-is.”

### Three biggest missing pieces (for confidence)

1. **One continuous journey through time** on a single Event (Discover → Prepare → On-site → Afterwards) without jumping demo cards.  
2. **Afterwards** — without it, “before, during, and after” remains a slogan.  
3. **Remove didactic scaffolding** from the product surfaces (or confine it to Prototype Home) so organizers feel the product, not the lecture.

---

## Top priority for the next sprint (ONE thing)

### Unify the Adaptive Event into a single continuous Event experience with an explicit lifecycle phase control

**What:** One Event surface (same hero identity). Controls for:

- **Phase:** Discover · Prepare · On-site · Afterwards  
- **Relationship:** Visitor · Participant · Organizer (optional second control)

Participant journey and Diana/Alex demos should open *that* surface in the right phase — not separate page families that only look related.

**Why this creates the biggest leap in understanding:**

v0.3 already has the ingredients (lenses, Prepare home, On-site calm). Reviewers fail not because ideas are missing, but because **the story is assembled from parts**. Unification turns “I saw three clever demos” into “I lived one workshop home that changed as time and role changed.” That single shift maximizes comprehension of Adaptive Event, lifecycle, and attention principles together — and sets a clear bar for v0.4 without requiring deep organizer/admin builds.

Everything else (Afterwards content, quieter chrome, organizer depth) should hang off that unified Event object.

---

## Recommendations (keep short — supporting the one priority)

1. Rewrite Prototype Home around **one recommended path**: “Walk one workshop through time,” with Adaptive relationship as a secondary exercise.  
2. Align Diana home copy with section-first attention model (drop “see what changed” as the headline promise).  
3. Add a minimal **Afterwards** phase so the lifecycle sentence is complete.  
4. Soften or relocate meta labels (“Difference for visitors…”) out of the product chrome.  
5. Normalize fixture identity (one venue name, one date story) across all lenses/phases.

---

## Closing

Prototype v0.3 successfully **proves the strategic thesis** of Community Platform in spots of excellence — especially Adaptive Event switching, Prepare Event Home, and On-site restraint. It does not yet **deliver that thesis as one inevitable experience**.

v0.4 should optimize for **continuity**, not for more features.

If organizers leave saying:

> “It’s one home for the workshop — and it knows when to get out of the way,”

the prototype has done its job.
