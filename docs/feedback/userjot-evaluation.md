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

## Next verification

1. Verify actual retrieval and document coverage from the published crawl.
2. Test public portal in a signed-out browser; if needed use a separate test page with the official v3 widget snippet, without adding it to the live prototype yet.
3. Test English, German, Dutch and off-topic refusal; test difference between prototype and production.
4. Test guest submission and discussion, Juno's duplicate detection and English consolidated request with visitor confirmation, optional pseudonym, and administrator access to originals. Verify cost controls in Free.
5. Check privacy and moderation capabilities that remain after trial. Public moderation approval is a paid feature; do not rely on trial-only options. Verify whether public comments receive AI responses or only private conversations.
6. Only after acceptance, link portal and bounded widget from prototype; keep product architecture independent. Discourse and AWS diagnostics remain paused.

Related: ADR 0008 and discourse-evaluation.md.
