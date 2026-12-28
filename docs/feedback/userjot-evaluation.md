# UserJot evaluation

## Goal

Evaluate a hosted project-feedback service, separate from the production platform. Reviewers should need no account to ask project questions, submit meaningful feedback, or discuss existing topics. English Open Topics, multilingual answers, optional contributor pseudonyms, admin review access, no private or sensitive data. Aim for minimal implementation and a monthly ceiling of EUR 20.

## Configuration observed on 2026-12-24

- Community Platform workspace created; automatic Pro trial until January 7, 2027. No paid plan purchased. Billing shows 100 conversations; target Free plan.
- Default Features board renamed Open Topics. Existing Bugs board retained; both public. Guest submissions and public roadmap enabled. Weekly email digest disabled.
- Juno enabled with feedback request actions enabled (visitor confirmation is required). Product description manually replaced with a project-only description and rules: public sources only, distinction between prototype/planned/undecided, current-question language, English topic titles and summaries, no personal data, no invented commitments, optional pseudonyms and consent before posting.
- One website knowledge source configured at https://rwe7.github.io/hai-platform/project/. Status subsequently observed as Knowledge is live / Published. Actual retrieval and document coverage remain unverified. Initial automatic generation from homepage reported HTTP 404; the manual description replaces this. Need verify actual document ingestion and if necessary use a consolidated public Markdown export instead.
- Conversations enabled, chat on portal enabled in settings, visitor details set to Don't ask, email and name collection off. Greeting explicitly identifies AI, warns about errors, administrator access, sensitive data and public feedback.
- Public portal and empty Open Topics board visibly verified. AI chat was not visible in administrator's portal session despite enabled settings. Widget installation not yet done.
- Project Documentation Help Center enabled. Public top-level article [Start here: Community Platform](https://hai-platform-feedback.userjot.com/help/articles/start-here-community-platform) published and verified in the portal. It links the prototype, project documentation, FAQ, Version 1 and feedback portal, and explains AI limitations and privacy. Author display and article search-engine indexing disabled. The Help navigation item is now visible.
- Portal still shows no chat entry point in the signed-in administrator session, including Help Center; signed-out validation is the next gate. Do not equate enabled settings with working guest access.
- No real feedback, invitations, paid upgrade, or GitHub Pages integration yet.

## Guest acceptance tests (2026-12-24)

User-provided screenshots from signed-out/incognito Chrome demonstrate:

- Guest chat works without account creation. Juno answered a German question about carpooling accurately: not available in the prototype, explicitly excluded from Version 1, possible later without commitment. It linked Version 1 and drafted an English request.
- After explicit visitor consent, Juno created the public Open Topics entry **Organize carpooling for workshops** with English title and description, Pending status, one vote and `Submitted by: RW` in the description. Author identity is displayed as Guest, not an authenticated user. This is a genuine project suggestion used as a test.
- A new guest session asked the equivalent question in Dutch. Juno answered in Dutch, referenced existing scope, surfaced the existing request and suggested voting for it. The list still contained one entry, not a duplicate. Cross-language recognition passed for this example.
- Full knowledge coverage, English answers, privacy/off-topic refusal, guest comments, administrator access to originals, limits after trial and public comment automation remain to be verified. No paid upgrade or live prototype integration yet.

## Next verification

1. Verify actual retrieval and document coverage from the published crawl.
2. Guest portal test passed; a separate widget test is only needed if embedding is later selected.
3. Check English and off-topic refusal; German and Dutch passed in the guest carpooling example. Test broader prototype versus production distinction.
4. Guest submission, English request with confirmation, contributor pseudonym and cross-language duplicate recognition passed in the example. Test guest comments, additional contributions, administrator access to originals and cost controls in Free.
5. Check privacy and moderation capabilities that remain after trial. Public moderation approval is a paid feature; do not rely on trial-only options. Verify whether public comments receive AI responses or only private conversations.
6. Only after acceptance, link portal and bounded widget from prototype; keep product architecture independent. Discourse and AWS diagnostics remain paused.

Related: ADR 0008 and discourse-evaluation.md.

## Discussion seeds (2026-12-24)

The public [Open Topics board](https://hai-platform-feedback.userjot.com/feedback/open-topics) is the live source of reviewer discussion. The following six ideas have been published and verified with Pending status. They invite feedback; they do not amend Version 1 scope or promise implementation.

| Topic | Motivation and discussion scope |
|---|---|
| [Organize carpooling for workshops](https://hai-platform-feedback.userjot.com/feedback/p/organize-carpooling-for-workshops) | Structured offers and requests for outbound and return journeys, departure points and times, seat availability and privacy. A comment includes an illustrative two-screen concept with fictional data, not an implemented feature. |
| [Regional Locals and Community Weekends](https://hai-platform-feedback.userjot.com/feedback/p/regional-locals-and-community-weekends) | Subgroups of a community, recurring local events, registration and fees, configurable participation requirements (e.g. Level 1 or invited friends). |
| [Consent-based community member directory](https://hai-platform-feedback.userjot.com/feedback/p/consent-based-community-member-directory) | Find members and contact details only within their visibility choices, with convenient mobile contact actions. |
| [Organize member-led meetups and activities](https://hai-platform-feedback.userjot.com/feedback/p/organize-member-led-meetups-and-activities) | Members can arrange informal gatherings with permitted audiences and voluntary participation. |
| [Private interest groups and discussions](https://hai-platform-feedback.userjot.com/feedback/p/private-interest-groups-and-discussions) | Member-created conversations and groups for shared interests, with appropriate audience controls and privacy. |
| [Workshop communication beyond Google Groups](https://hai-platform-feedback.userjot.com/feedback/p/workshop-communication-beyond-google-groups) | Reduce barriers currently experienced by members without Google accounts, fragmented mailing lists and registration workflows. Event-specific organizer announcements are in Version 1; participant discussions and replacing mailing-list infrastructure are possible later extensions. Optional email notifications should not require a Google account. |

The carpooling entry originated from the guest acceptance test with contributor initials RW. Its illustrative comment and the five new seed entries were published through the project administrator's account, so the service displays its public author name. UserJot assigns an initial vote to new submissions. Guest submissions should continue to use optional pseudonyms rather than full names.

These topics complement the product vision and make current community pain points visible without expanding the production milestone. Keep the public project-feedback system separate from private community discussions in the eventual application.

## Discussion updates (2026-12-28)

Board and existing topics inspected in the signed-in project account before
publication. A new [notification preferences and birthday reminders](https://hai-platform-feedback.userjot.com/feedback/p/personal-notification-preferences-and-birthday-reminders) topic
was published with a detail comment. Existing regional and legacy topics
received one relevant supplement each to avoid duplicates. All three public
results were visibly verified. No personal future backlog or restricted
legacy material was posted. No Version 1 commitment. Juno knowledge
retrieval of these updates remains to be verified separately; administrator
view does not establish guest chat behavior.
