# Harry draft-only core

Status: locally tested; not deployed. 2026-12-24.

The event-driven email webhook proof succeeded. The next step is to verify
response generation independently of the transport. The model provider is
injected, so the pure draft core is testable without a live model.

## Implementation

- `tools/harry/reply_core.py`: fixed public-document allowlist, subject and
  size gates, project-only prompt, structured draft parsing, known source
  links and anonymous topic proposals. No send, commit or storage functions.
- `tools/harry/test_reply_core.py`: 13 local tests using synthetic input
  and mocked model output.
- `tools/harry/bedrock_reply_probe.py`: one fixed synthetic question,
  public documents at one Git revision, AWS Bedrock model candidate,
  draft printed to the terminal only.

The local checks validate structural rules, not model judgment, language
quality, factual accuracy or resistance to every prompt injection. Model
output is untrusted. Topic proposals are not approved or published;
attribution requires separate explicit consent validation.

## Validation gates

1. Verify model access and run the fixed synthetic probe. Bedrock model
   access was not yet available during the first attempted invocation.
2. Review representative German, English and Dutch answers, unsafe or
   irrelevant requests, and topic proposals.
3. Build the authenticated receiver, durable queue and constrained worker.
   Verify the external event and permitted mailbox operations with synthetic
   inputs, fail closed for unexpected accounts and sender fields, and
   deduplicate before any side effects.
4. Run a controlled self-test with draft-only actions. The existing public
   prototype continues to indicate test mode. Automatic external responses
   and public topic changes remain disabled until release approval.

The geographic EU Bedrock inference profile is a candidate, not an
approved or validated production provider. No private mail was used in
local tests.

## Synthetic model tests — 2026-12-24

Bedrock access is confirmed. First German draft passed structural validation,
but overstated actual prototype persistence and duplicated source IDs.
Free-form JSON failed in three of four subsequent synthetic cases; the
private-life request was correctly refused. The forced `submit_draft` tool
then returned structurally valid answers in all four cases, but all three
English questions received German replies. Dutch was correctly detected in
that answer, but the reply overstated the current profile capability.
No external emails or topic writes were performed.

Next experiment: separate language detection from project-aware generation,
using an isolated forced tool call on the question only. Explicitly pass the
validated language code into the second model call. Retain the existing
schema validation and public-document allowlist, and include the FAQ in the
synthetic probe. Five cases cover English, Dutch, German, carpooling and a
private-life refusal. Structural checks are not a guarantee of correct
language or content; manual review is required. The prototype remains in
pilot mode and no external replies or commits by Harry are enabled.
