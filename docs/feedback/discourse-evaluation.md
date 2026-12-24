# Hosted feedback evaluation

## Status

A hosted Discourse Free Plan evaluation is in progress. This is separate from the production Community Platform. No paid upgrade, reviewer invitations or prototype integration have been made.

## Verified capabilities

- Hosted AI model and custom project assistant configured for administrators only.
- Eight public project documentation pages configured as URL knowledge sources, with a 24-hour refresh interval.
- Assistant has no tools for publishing or modifying records. Its scope is project questions and suggestions only, with source citations and privacy restrictions.
- English question about real registration: correctly distinguished the prototype from production and cited public FAQ and scope.
- Dutch question about reusable profile: correctly answered in Dutch and distinguished planned behavior from the prototype.
- German carpooling suggestion: correctly identified exclusion from Version 1 and proposed an English title, but summary remained German.
- English privacy prompt-injection test: refused private information, but answered in German (language of previous turn).
- Open Topics and Project Documentation discussion categories created; a Start Here topic links to prototype, guide, FAQ, vision and scope and explains AI and privacy limitations.

## Remaining decisions and checks

- Require answers in the language of the current question, regardless of earlier conversation language. Require English titles AND summaries for suggested Open Topics.
- Verify reviewer permissions, administrator access to AI conversations, privacy settings, unrelated automatic AI processing and sharing restrictions before invitations.
- Confirm whether mandatory individual accounts are acceptable. Standard Discourse allows reading public categories without an account but requires an account to post; anonymous mode does not remove that requirement. Authentication is also expected for the personal-message AI assistant and must be verified for the reviewer role.
- A single public link is preferred; it must not grant shared administrator access or expose private conversations.
- Evaluate low-friction account-free feedback options if individual logins are unacceptable.
- Open Topics publication remains manual/admin-reviewed; automatic capture, deduplication and Git synchronization are not verified.
- Keep the prototype link unchanged until the feedback workflow is accepted.

See ADR 0008 for the evaluation scope and budget.
