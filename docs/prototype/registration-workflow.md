# Participant Registration Workflow (Prototype)

Design for the Interactive Scenario Prototype registration journey.
Visual baseline: Event Details ([ADR-0005](../adr/0005-event-details-visual-baseline.md)).

Production specs:

- [001-registration-workflow](../specs/registration/001-registration-workflow.md)
- [002-registration-data](../specs/registration/002-registration-data.md)
- [001-agreements](../specs/agreements/001-agreements.md)
- [001-profile-management](../specs/profiles/001-profile-management.md)

Scenario entry: `participant-first-time` (Alex) from Event Details → **Register**.

Registered participants (Diana) continue in the **Event Home** workspace after
selection from **My Events** — see [event-home.md](event-home.md). That path
replaces an announcements-inbox model with event-centric information areas.

---

## Entry

| | |
|---|---|
| **Trigger** | Participant taps **Register** on Event Details |
| **Route** | `/prototype/registration` or `/prototype/registration/<eventId>` |
| **Out of scope** | Login, payment, organizer tools, legacy sync, database |

Prototype behaviour: in-memory scenario repository only; refresh resets state.

---

## Screen flow

```mermaid
flowchart TD
  ED[Event Details] -->|Register| S0[Registration start]
  S0 -->|Continue| S1[Your details]
  S1 --> S2[Event options]
  S2 --> S3[Agreements]
  S3 --> S4[Review and submit]
  S4 -->|Save draft| D[Draft confirmation]
  S4 -->|Submit| C[Received confirmation]
  D --> ED
  C --> ED
  S0 -->|Back| ED
  S1 -.->|Back| S0
  S2 -.->|Back| S1
  S3 -.->|Back| S2
  S4 -.->|Back| S3
```

---

## Screens

### S0 — Registration start (implemented shell)

- Event title context
- Step list preview (1–4)
- Primary: **Continue**
- Secondary: back to Event Details

### S1 — Your details (implemented)

Route: `/prototype/registration/details`

Collect / confirm **profile** fields (Version 1 profile spec):

- Preferred name, legal name (required)
- Email, phone (required)
- Emergency contact name & phone (required)
- Home location, dietary preferences, accessibility, spoken languages (optional)

**Scenarios**

- `participant-first-time` (Alex) — empty profile, create-as-you-register
- `participant-returning` (Diana) — pre-filled; fields marked “From your profile”

Add `?scenario=participant-returning` to demo reuse.

Actions: **Continue to event options** (POST draft to memory → Step 2), Back.

### S2 — Event options

**Registration-specific** fields:

- Arrival / departure
- Accommodation preference (shared / single / tent)
- Roommate preferences
- Transportation notes
- Special requests

Show running **typical total** when accommodation choice changes (mock only).

### S3 — Agreements

List required agreements with review + explicit accept (no pre-checked boxes).

Cannot continue until all mandatory agreements are accepted.

### S4 — Review & submit

Summary of profile + options + accepted agreement versions.

Actions:

- **Submit registration** → confirmation (Received)
- **Save as draft** → draft confirmation
- Back to edit previous steps

### Confirmation screens

- **Received:** registration submitted; organizer notified (simulated copy)
- **Draft saved:** can resume from Event Details later (prototype: reset on refresh)

---

## Navigation & chrome

- Same prototype layout and CTA language as Event Details
- Progress indicator: Step *n* of 4 (from S1 onward)
- Mobile-first; primary CTA full-width
- No facilitator toolbar on these screens until global prototype chrome is added

---

## Implementation order

1. ~~Event Details baseline + Register entry~~  
2. ~~S0 Registration start shell~~  
3. ~~S1 Your details (forms, mock prefill from scenario user)~~  
4. S2 Event options  
5. S3 Agreements  
6. S4 Review + draft/submit confirmations  
7. Wire draft/submit into scenario repository state (still no DB)

---

## Mapping to Version 1 workflow

| Spec step | Prototype screen |
|-----------|------------------|
| Open registration | S0 ← Event Details Register |
| Enter registration data | S1 + S2 |
| Accept agreements | S3 |
| Submit | S4 |
| Confirmation | Received / Draft |
