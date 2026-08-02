# ChatGPT Review Package — Personal participation (v1.1)

**Handoff archive:** `tools/chatgpt-handoff-v1.1.zip`  
**Date:** 2026-08-02

## Goal of this handoff

Validate that after registration, the Event Page becomes the participant’s
**personal memory** of the workshop — without a separate “My Registration”
page.

## Product decision

[PDR-0009 — The Event remembers personal participation](../pdr/0009-event-remembers-participation.md)

The Event remains:

1. the shared home of the workshop  
2. the participant’s personal record of participation  

## What changed (prototype)

Subordinate **Your participation** cards inside stable Event sections
(scenario data only):

| Section | Personal summary |
|---------|------------------|
| Accommodation | Room type, roommate, confirmation |
| Meals | Meal preference, organizer confirmation |
| Date & location | Station pickup, backcheck, arrival |
| Price | Selected options, total, payment status |
| Requirements | Submitted agreements, missing items |

Public workshop content stays primary. No new module; no backend.

## Where to look

| Surface | URL (local) | What to notice |
|---------|-------------|----------------|
| Alex Prepare | `/prototype/walkthrough/alex-prepare` | Cards in Requirements → Date & location → Accommodation → Meals → Price |
| Diana Prepare | `/prototype/walkthrough/diana-prepare` | Same memory pattern after profile reuse |
| Adaptive participant | `/prototype/adaptive-event?as=participant` | Same enrichments on Adaptive Event lens |
| Visitor (contrast) | `/prototype/adaptive-event?as=visitor` | No personal cards — public sections only |

Static / Pages: https://rwe7.github.io/hai-platform/ (after deploy)

## Screenshots

`tools/screenshots/v1.1-walkthrough/`

Priority: `04-alex-prepare-full.png`, `adaptive-participant-full.png`,
`adaptive-visitor-full.png` (contrast).

## Acceptance questions

A participant should answer **without opening another page**:

- What did I book?
- What preferences did I submit?
- What did I tell the organizers?
- What is my current payment status?
- Which options contribute to my total price?

## Related PDRs

0001 · 0005 · 0006 · 0007 · **0009**
