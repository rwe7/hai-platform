# ADR-0006 Public prototype feedback assistant

Status: Superseded by [ADR-0007](0007-direct-project-ai-feedback.md)
Date: 2026-12-23

## Context

Prototype reviewers need an accessible way to ask questions, read project
documentation and follow feedback without a GitHub account. The prototype
is public static HTML; production AI assistants remain outside Version 1.

## Decision

Use an external, event-triggered Gmail assistant (Harry), separate from
the product. The subject token is `[HAI-Platform]`. The public prototype
links to the project documentation, Ask Harry and an English Open Topics
page. Render a fixed allowlist of public Markdown documents when publishing
the site; the canonical topic list is `docs/feedback/open-topics.md`.
Only explicit opt-in permits attribution of a chosen display name.
See [Harry's policy](../feedback/harry-agent-policy.md).

## Consequences

The site remains static and needs no new backend. Changes to the canonical
list can deploy through the existing GitHub Pages pipeline. The assistant
must treat all email as untrusted and may not disclose private knowledge.
Test first; automatic external replies and topic commits require release
approval. The owner's Gmail account is the intake address, so it is
publicly visible on the prototype. The existing feedback form remains
available.
