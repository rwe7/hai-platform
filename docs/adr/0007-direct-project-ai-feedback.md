# ADR-0007 Direct project AI feedback

Status: Accepted
Date: 2026-12-24

## Context

The earlier email architecture assumed reuse of the owner's personal
ChatGPT assistant. The separately hosted AWS Bedrock model has no access to
that assistant or its personal context. Email and Mailopoly are unnecessary
for the prototype's feedback workflow.

## Decision

Replace the email intake with a project-only AI chatbot embedded in the
public prototype. The static browser UI calls a constrained HTTPS API on
AWS; the Python code supplies the public document snapshot to Bedrock,
validates the structured output and returns the answer to the browser.
Reuse the existing draft core, language detection, documentation and
Open Topics model. No Gmail, Mailopoly, or private mailbox access.

Clearly identify the service as AI before submitting input. Tell users
not to share sensitive or personal information and that only project
questions and feedback are supported. Explain AI processing, limitations,
and public feedback attribution. See [policy](../feedback/harry-agent-policy.md)
and [architecture](../feedback/harry-architecture.md).

## Consequences

The application can operate without the owner's personal ChatGPT account.
The static UX prototype remains independent of HumHub. This is a separate
prototype-validation service, not an expansion of production Version 1.
The initial controlled web pilot requires an access code, input limits
and an enforced daily request quota; no public publishing. Start with a
synchronous request/response, evaluate latency and use a durable job
queue if necessary before wider release. The backend must enforce the
limits, not trust the browser. Release requires an end-to-end privacy,
quality and abuse-control review. Later substantive feedback is recorded
in Open Topics with consented short aliases or anonymous attribution;
never full real names. A restricted, disclosed administrator review history
is planned separately, and no user-facing transcript archive is required.
Ralph controls triage.
The previous Gmail design is retired, not a fallback. Remove unused
diagnostic AWS stacks after verifying their identity, and revoke old keys.
