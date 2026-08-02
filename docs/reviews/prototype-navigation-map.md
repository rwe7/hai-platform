# Prototype Navigation Map

**Prototype:** v0.5 Alpha 1  
**Purpose:** Let a reviewer mentally walk the product without running it.  
**Primary path:** Guided walkthrough. Secondary: Adaptive Event + scenario cards.

Base URL (local): `http://hai-platform.local`

---

## Overview diagram

```mermaid
flowchart TD
  PH[Prototype Home] -->|Start the walkthrough| D[01 Discover]
  PH -->|Adaptive Event| AV[Adaptive Visitor]
  AV --> AP[Adaptive Alex]
  AP --> AM[Adaptive Morgan]

  D -->|Continue / Register| R[02 Registration Overview]
  R --> AProf[03 Alex Profile]
  AProf --> AHome[04 Alex Event Home]
  AHome --> Diana[05 Diana Registration]
  Diana --> DHome[06 Diana Event Home]
  DHome --> OS[07 On-site]
  OS --> AF[08 Afterwards]
  AF --> ORG[09 Organizer]
  ORG --> ADM[10 Administrator / Next]
  ADM --> AG[11 Again]
  AG -->|Begin again as visitor| D
  AG -->|Back| PH

  PH -.->|Explore further cards| SE[Standalone scenarios]
  SE --> ED[Event Details]
  SE --> ME[My Events → Event Home]
  SE --> OS2[Standalone On-site]
  SE --> AF2[Standalone Afterwards]
```

Facilitator chrome on walkthrough steps: step strip + **Continue · {next}** / **Previous** / Prototype Home.

---

## Facilitator entry

### Prototype Home

| Field | Value |
|-------|--------|
| **Screen** | Prototype Home |
| **URL** | `/prototype` |
| **Incoming** | Direct entry; links from walkthrough “Back to Prototype Home” |
| **Outgoing** | Start walkthrough → Discover; Adaptive Event; scenario cards |
| **Primary user goal** | Choose how to explore the prototype |
| **Primary CTA** | Start the walkthrough |
| **Secondary actions** | Open Adaptive Event; open scenario cards (Alex Details, Event Home, On-site, Afterwards, Morgan, Taylor pending) |
| **Relationship** | N/A (facilitator) |
| **Lifecycle phase** | N/A |

---

## Guided walkthrough screens

### 01 · Discover

| Field | Value |
|-------|--------|
| **Screen** | Discover the workshop |
| **URL** | `/prototype/walkthrough/discover` |
| **Incoming** | Walkthrough start; Again → Begin again; Previous from Register |
| **Outgoing** | Continue → Registration Overview; sticky/inline Register (same story); Previous none |
| **Primary user goal** | Decide whether to join |
| **Primary CTA** | Register (Event Page) / Continue · Register (walkthrough) |
| **Secondary actions** | Scroll sections; Prototype Home |
| **Relationship** | Visitor |
| **Lifecycle phase** | Discover |

### 02 · Registration Overview

| Field | Value |
|-------|--------|
| **Screen** | Alex registers (wizard overview) |
| **URL** | `/prototype/walkthrough/register` |
| **Incoming** | Continue from Discover |
| **Outgoing** | Continue → Alex Profile; Previous → Discover |
| **Primary user goal** | See registration steps for this Event |
| **Primary CTA** | Continue · Profile |
| **Secondary actions** | Previous |
| **Relationship** | Alex · becoming participant |
| **Lifecycle phase** | Register (doorway) |

### 03 · Alex Profile

| Field | Value |
|-------|--------|
| **Screen** | Your details (Step 1 · empty) |
| **URL** | `/prototype/walkthrough/alex-details` |
| **Incoming** | Continue from Registration Overview |
| **Outgoing** | Continue → Alex Event Home; Previous → Register |
| **Primary user goal** | Enter long-lived profile data once |
| **Primary CTA** | Continue · Alex · Home |
| **Secondary actions** | Previous |
| **Relationship** | Alex · first-time registrant |
| **Lifecycle phase** | Discover / Register |

### 04 · Alex Event Home

| Field | Value |
|-------|--------|
| **Screen** | Event Home · Prepare (same Event Page, enriched) |
| **URL** | `/prototype/walkthrough/alex-prepare` |
| **Incoming** | Continue from Alex Profile |
| **Outgoing** | Continue → Diana; Previous → Profile |
| **Primary user goal** | Prepare using familiar Event sections |
| **Primary CTA** | Continue · Diana |
| **Secondary actions** | Expand What’s New; Previous; Prototype Home |
| **Relationship** | Registered participant (Alex) |
| **Lifecycle phase** | Prepare |

### 05 · Diana Registration

| Field | Value |
|-------|--------|
| **Screen** | Diana registers · Welcome back / reuse |
| **URL** | `/prototype/walkthrough/diana` |
| **Incoming** | Continue from Alex Event Home |
| **Outgoing** | Continue → Diana Event Home; Previous → Alex Home |
| **Primary user goal** | Feel profile reuse for the same workshop |
| **Primary CTA** | Continue · Diana · Home |
| **Secondary actions** | Previous |
| **Relationship** | Returning participant (Diana) |
| **Lifecycle phase** | Discover / Register |

### 06 · Diana Event Home

| Field | Value |
|-------|--------|
| **Screen** | Event Home · Prepare (Diana) |
| **URL** | `/prototype/walkthrough/diana-prepare` |
| **Incoming** | Continue from Diana Registration |
| **Outgoing** | Continue → On-site; Previous → Diana |
| **Primary user goal** | Same home pattern as Alex |
| **Primary CTA** | Continue · On-site |
| **Secondary actions** | What’s New; Previous |
| **Relationship** | Registered participant (Diana) |
| **Lifecycle phase** | Prepare |

### 07 · On-site

| Field | Value |
|-------|--------|
| **Screen** | Event Page · On-site focus (schedule) |
| **URL** | `/prototype/walkthrough/onsite` |
| **Incoming** | Continue from Diana Event Home |
| **Outgoing** | Continue → Afterwards; Previous → Diana Home |
| **Primary user goal** | See today’s schedule; still recognize the workshop page |
| **Primary CTA** | Continue · Afterwards |
| **Secondary actions** | Expand quiet sections; Previous |
| **Relationship** | Participant (Diana) |
| **Lifecycle phase** | On-site |

### 08 · Afterwards

| Field | Value |
|-------|--------|
| **Screen** | Event Page · Afterwards focus (thank you) |
| **URL** | `/prototype/walkthrough/afterwards` |
| **Incoming** | Continue from On-site |
| **Outgoing** | Continue → Organizer; Previous → On-site |
| **Primary user goal** | Photos / feedback / stay connected on the same page |
| **Primary CTA** | Continue · Organizer |
| **Secondary actions** | Expand quiet sections; Previous |
| **Relationship** | Participant (Diana) |
| **Lifecycle phase** | Afterwards |

### 09 · Organizer

| Field | Value |
|-------|--------|
| **Screen** | Organize this Event (Morgan) |
| **URL** | `/prototype/walkthrough/organizer` |
| **Incoming** | Continue from Afterwards |
| **Outgoing** | Continue → Next; Previous → Afterwards |
| **Primary user goal** | See ops on the same Event Page |
| **Primary CTA** | Continue · Next |
| **Secondary actions** | Previous; scroll Event sections |
| **Relationship** | Organizer (Morgan) |
| **Lifecycle phase** | Prepare (ops) / Same Event |

### 10 · Administrator (Next)

| Field | Value |
|-------|--------|
| **Screen** | Prepare the next workshop (Taylor) |
| **URL** | `/prototype/walkthrough/next` |
| **Incoming** | Continue from Organizer |
| **Outgoing** | Continue → Again; Previous → Organizer |
| **Primary user goal** | Sense series continuity / next occurrence |
| **Primary CTA** | Continue · Again |
| **Secondary actions** | Previous |
| **Relationship** | Administrator (Taylor) |
| **Lifecycle phase** | Series / next Discover prep |

### 11 · Again

| Field | Value |
|-------|--------|
| **Screen** | Lifecycle begins again |
| **URL** | `/prototype/walkthrough/again` |
| **Incoming** | Continue from Next |
| **Outgoing** | Begin again as visitor → Discover; Back to Prototype Home; Previous → Next |
| **Primary user goal** | Close the loop |
| **Primary CTA** | Begin again as visitor |
| **Secondary actions** | Back to Prototype Home; Previous |
| **Relationship** | Visitor (next occurrence, narrative) |
| **Lifecycle phase** | Discover (cycle) |

---

## Adaptive Event (secondary path)

| Screen | URL | In | Out | Goal | Primary CTA | Relationship | Phase |
|--------|-----|----|-----|------|-------------|--------------|-------|
| Visitor lens | `/prototype/adaptive-event?as=visitor` | Home / lens switch | Alex / Morgan lenses; Prototype Home | Decide | Register | Visitor | Discover |
| Alex lens | `?as=participant` | Lens switch | Visitor / Morgan | See enrichments | Lens switch | Participant | Prepare |
| Morgan lens | `?as=organizer` | Lens switch | Visitor / Alex | Ops on same page | Lens switch | Organizer | Prepare |

No walkthrough Continue strip — relationship switcher is the navigation.

---

## Standalone / explore-further routes

| Screen | URL | Notes |
|--------|-----|-------|
| Event Details | `/prototype/event/<id>?scenario=…` | Visitor Event Page outside walkthrough |
| My Events | `/prototype/my-events?scenario=participant-returning` | Index → open Event Home |
| Event Home | `/prototype/event/<id>/home` | Prepare · shared Event Page |
| On-site | `/prototype/event/<id>/onsite` | Same calm UI as walkthrough |
| Afterwards | `/prototype/event/<id>/afterwards` | Same minimal UI |
| Section deep-link | `/prototype/event/<id>/section/<section>` | Exists; not linked from current Event Home UI |
| Registration start | `/prototype/registration/start` | Standalone wizard entry |
| Registration details | `/prototype/registration/details` | Step 1 (Alex/Diana scenarios) |
| Pending (Taylor card) | `/prototype/home/pending` | Placeholder |

---

## Relationship × phase cheat sheet

| | Discover | Prepare | On-site | Afterwards |
|--|----------|---------|---------|------------|
| **Visitor** | Walkthrough 01 / Adaptive Visitor | — | — | — |
| **Participant** | Register/Profile subflow | 04 / 06 / Adaptive Alex | 07 | 08 |
| **Organizer** | — | 09 / Adaptive Morgan | — | — |
| **Administrator** | — | 10 (next Event stub) | — | — |

---

## How a reviewer should “walk” offline

1. Open screenshot `00` → understand single primary path.  
2. `01` → learn the Event map.  
3. `02`–`03` → registration doorway + empty profile.  
4. `04` → **critical:** same map as `01`, richer.  
5. `05`–`06` → reuse + same home.  
6. `07`–`08` → lifecycle emphasis shifts (different layouts — see IA review).  
7. `09` → same Event + Organize.  
8. `10`–`11` → series continues.  
9. Adaptive trio → freeze time; flip relationship.
