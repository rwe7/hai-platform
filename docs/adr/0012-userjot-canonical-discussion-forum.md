# ADR-0012 UserJot as the canonical discussion forum

Status: Accepted
Date: 2026-12-28

## Context

Prototype reviewers use UserJot and its AI assistant Juno to discuss features. Maintaining a second topic index in GitHub and Pages creates redundant upkeep and risks stale information.

## Decision

The public [UserJot Open Topics board](https://hai-platform-feedback.userjot.com/feedback/open-topics) is the sole authoritative forum for feature discussions during prototype validation. UserJot hosts topics, details, comments, votes and statuses. Juno assists with questions and feedback; it does not write project specifications. The [GitHub Pages entry point](../feedback/open-topics.md) links to the board without maintaining a separate item list or discussion mirror.

GitHub remains the source of truth for project architecture, specifications and reviewed decisions. Only relevant findings and agreed decisions may enter those documents after review by the project owner. No private chat transcripts or personal data belong in Git. Historical Git revisions are retained; they are not current feedback records. The prior custom AWS feedback intake and its planned Git writing are paused as described in [ADR-0008](0008-hosted-feedback-evaluation.md); this decision replaces the former Git topic index policy for current operations.

## Consequences

Reviewers always see current discussions without a Pages rebuild. New posts, comments and votes do not require Git changes. The prototype changes only when authorized, not whenever feedback arrives. No change to Version 1 scope or permission to purchase a plan.
