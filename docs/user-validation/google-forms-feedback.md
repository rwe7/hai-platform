# Google Forms — question reference

Canonical form creation is automated:

→ **[google-forms-setup.md](google-forms-setup.md)**  
→ Script: `tools/google-forms/create-feedback-form.gs`

This file is a readable checklist of the current questions.
Prefer running the Apps Script instead of building the form by hand.

---

## Title

Community Platform Experience Prototype Feedback

## Description

Thank you for taking the time to explore the Community Platform
Experience Prototype.

Your feedback will directly influence the future development of the
platform.

There are no right or wrong answers.

Honest criticism is much more valuable than polite praise.

---

## Questions

| # | Question | Type | Required |
|---|----------|------|----------|
| 1 | Which perspective best describes you? | Multiple choice (+ Other) | Yes |
| 2 | Would you choose to use it? (with lead-in about next HAI workshop) | Multiple choice | Yes |
| 3 | Why? | Paragraph | Yes |
| 4 | What particularly impressed you? | Paragraph | No |
| 5 | What confused you? | Paragraph | No |
| 6 | If you could improve only ONE thing, what would it be? | Paragraph | Yes |
| 7 | May we contact you if we have a follow-up question about your feedback? | Multiple choice Yes/No | No |
| 8 | If yes, please leave your email address. | Short answer | No |

### Q1 options

Interested visitor · First-time participant · Returning participant ·
Organizer · Facilitator · Administrator · Other

### Q2 options

Definitely · Probably · Not sure · Probably not · Definitely not

---

## Confirmation message

Thank you very much for your feedback.

Your observations will directly influence the future development of the
Community Platform.

---

## After the form exists

Replace `GOOGLE_FORMS_URL_PLACEHOLDER` in:

- `docs/user-validation/prototype-information.md`
- `modules/prototype/views/home/about.php`

Then regenerate PDF, re-export `static/`, commit and push.
