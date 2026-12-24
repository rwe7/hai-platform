# ADR-0008 Evaluate hosted project feedback tools

Status: Accepted for evaluation; provider not yet selected
Date: 2026-12-24

## Decision

Pause implementation and deployment of the custom AWS feedback backend
described in [ADR-0007](0007-direct-project-ai-feedback.md). Preserve its
code and findings as an experiment. Evaluate managed standard software
before investing more development effort in this non-core capability.

The feedback assistant is a project-development and prototype-validation
tool, not a feature of production Version 1. Whether to offer AI in the
production application is an open, long-term product decision.

## Budget and boundaries

- Target: EUR 10/month including AI use; temporarily up to EUR 20/month
  during intensive validation, subject to owner approval.
- Prefer free plans and no fixed costs when idle. No annual subscriptions.
- Use only public project documentation. No access to participant records,
  private email, personal assistant context or production systems.
- Tell reviewers they are interacting with AI, that responses may be wrong,
  that the project administrator may review conversations, and not to
  provide sensitive or personal data.
- Keep original conversations private; public feedback must be sanitized
  and attributed only using consented pseudonyms or anonymous attribution.
- Keep Git as the source of truth for approved project documentation.
  Do not publish private conversations or future members-only feedback in
  the public repository.

## First candidate: Discourse Free

The hosted free plan includes a forum, two staff seats and daily AI credits.
Its AI bot requires login; specialized voting and solution-marking features
are not on the free tier. See:
- https://www.discourse.org/free
- https://www.discourse.org/pricing
- https://meta.discourse.org/t/discourse-ai-ai-bot/266012
- https://meta.discourse.org/t/you-can-now-use-discourse-to-power-your-own-ai-q-a-homepage/413016

## Evaluation (pending hands-on test)

1. Create a free test workspace with no payment method, no real reviewer
   data and no invitations.
2. Verify public read access and login friction, guest limitations, and
   whether a separate project-only AI persona can be configured.
3. Load a small subset of public English documentation. Test source-grounded
   responses in English, German and Dutch; reject unrelated personal queries.
4. Verify conversation visibility and administrator review, privacy notice,
   hosting/processing terms, deletion and export.
5. Check discussion-based open topics, duplicate detection, attribution,
   and handling of new suggestions. Manual transfer from AI conversations
   is acceptable for the initial small pilot.
6. Verify quota enforcement and no subscription or automatic overage.
7. Only then decide whether to link the workspace from the prototype.

If sign-in or free-tier restrictions are unacceptable, consider Featurebase
Free for feedback and documentation with a separate optional AI question
channel. Do not start a second bespoke implementation.

## Operational follow-up

Existing AWS diagnostic resources are not removed by this decision.
Inventory and safely retire unused Harry probe stacks after confirming
they are not used; verify Mailopoly test triggers and credentials are retired.
No new backend deployment or public integration is authorized by this
evaluation alone.
