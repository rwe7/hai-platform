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

## Language-isolated probe result — 2026-12-24

The CloudShell run of `bedrock_tool_reply_probe.py` reported 5/5 structural
checks. The supplied terminal excerpt includes correctly localized Dutch,
English and German answers, an English carpooling topic candidate that
correctly recognizes carpooling is excluded from Version 1, and an English
refusal of the private-life request. The first English registration answer
is absent from the excerpt and has not been manually reviewed.

Profile answers still blur the difference between demonstrated reuse
and actual persistence. The Dutch answer also contains literal escaped
newline characters. No real data was used, no email sent, and no topic
was published. This is sufficient to move to draft-only end-to-end
integration, not to enable unattended replies.

## Next implementation slice: draft-only event worker

- Preserve the existing verified connectivity probe until a replacement is
  independently verified. Capture the precise shape of a uniquely matched
  synthetic Mailopoly event; do not log raw mail bodies, headers, tokens,
  addresses or private message IDs.
- Authenticate the receiver, validate the event and intended mailbox, and
  process only the explicitly authorized self-test. Unknown fields or event
  identity must not grant access to another message or mailbox.
- Use an encrypted, bounded private queue and durable deduplication state;
  acknowledge only after a successful durable handoff. No periodic mailbox
  polling. Store only the minimum data needed for processing and expire
  test records after a short defined retention period.
- Integrate the verified forced-tool draft adapter and independent language
  detection with the current allowlist, including the FAQ. Add an explicit
  authoritative capability statement about the static prototype (no real
  registration, profile persistence or payments). Review factual claims,
  language, source links, formatting and topic candidates.
- Test against a single explicitly designated self-test email and show the
  resulting draft only to Ralph. The worker must not be granted send or
  GitHub write permissions at this stage. No automatic external answers,
  no publication and no broad mailbox access from the model.

The Mailopoly external API key's mailbox-level scope is not yet verified.
Do not store a broadly privileged key in the worker without addressing
that limitation explicitly. Release requires a separate controlled
end-to-end test and Ralph's approval.

## Feedback intake decision — 2026-12-24

Ralph requires all substantive, relevant, good-faith comments to be recorded
in Open Topics, including author attribution (public name with explicit
consent, otherwise Anonymous contributor). This covers criticism, defects,
usability observations, positive feedback, suggestions, and questions
revealing gaps, regardless of planned release scope. Related comments are
consolidated without losing their distinct contributions. The draft core
uses the existing suggestion classification for all recordable feedback
and rejects missing topic candidates for that classification. Model judgment
still requires review; no automatic sending or publishing is enabled.

## Event envelope and SDK integration checkpoint — 2026-12-24

The original connectivity test discarded the entire webhook body. The email
event envelope and exact sender/mailbox/message identity fields are therefore
not yet known. Do not guess this contract or grant a model mailbox access.

- `deploy-webhook-shape.sh` creates a separate short-lived
  `harry-feedback-shape` stack in Frankfurt, preserving the verified original.
  It authenticates before inspecting bounded JSON and emits only recognised
  field names, types and bounded counts, never string values or arbitrary
  keys. Unknown or invalid bodies are not interpreted as mail.
- `connect-mailopoly-shape.py` reuses the temporary agent registration,
  with the separate stack and unique synthetic subject. No new trigger
  is created by the external key when trigger tools are missing. Register
  only the unique self-test trigger via the connector, then remove it and
  retire the temporary agent. Revoke the temporary key.
- `bedrock_adapter.py` uses an injected SDK client and the tested forced
  tool/language model approach. The FAQ is now in the base allowlist.
  The prompt distinguishes static prototype behavior from planned real
  persistence; literal escaped newlines in replies are normalized.

Local verification: 18 unit tests passed (including mocked SDK calls).
Shell and Python syntax, CloudFormation YAML and embedded Lambda handler
syntax, rejected unauthorized requests, JSON and base64 shape handling,
unknown-key suppression and malformed/oversized bodies were checked locally.
No AWS deploy or real event observed for the new stack yet. The adapter has
not been live-tested as an AWS Lambda role. No send or public topic write
is enabled. This is a preparatory step, not an end-to-end draft result.
Next: capture the synthetic event schema; then implement exact envelope
validation, bounded encrypted queue, durable deduplication, and the worker.
Delete the diagnostic stack after the test to avoid unnecessary AWS charges.

## Real Mailopoly event envelope verified — 2026-12-24

The separate shape stack deployed successfully and returned 401 for a wrong
bearer token and 204 for the correct token. The first test message from
the owner's other mailbox arrived in Gmail Spam and did not fire the
received-only trigger. A new unique Gmail-to-self synthetic test with
direction all fired once. AWS received the authenticated event roughly
one second later. The diagnostic emitted the following field names and
types only (no values or private content):

```json
{"email":{"email_id":"string","sender":"string","sender_email":"string","snippet":"string","subject":"string","_unknown_fields":1},"event_id":"string","trigger_name":"string","type":"string"}
```

This proves event delivery and identifies the message lookup ID. It does
not prove a complete body, mailbox identity, recipient, actual event type
value, or thread identity. The snippet must not be used as if it were the
complete message. The temporary triggers were deleted and the agent
retired. The deployed diagnostic stack remains until operator cleanup;
the operator should revoke the temporary API key.

Next decision: use a narrowly scoped or separate mail account for the
worker, or explicitly approve a broadly scoped Mailopoly read credential
protected in AWS Secrets Manager with application-enforced exact-message
and mailbox/subject validation. Do not silently deploy the latter. No
automated response, full-message retrieval or public topic write occurred.

## Resume checkpoint — 2026-12-24

Ralph explicitly chose to retain his personal Gmail intake after the
mailbox-scope tradeoff was explained. A broadly scoped read credential
may be used for the constrained draft-only worker if mailbox-level
scoping is unavailable. This is not permission to search unrelated mail
or to give the model access to credentials. Store the least-privileged
read-only credential in AWS Secrets Manager, not in Git or chat.
Automatic send/publish remains disabled until verified and approved.

A connector read of only the designated synthetic self-test message
confirmed the complete-text lookup contract: `get_email(email_id,
include_action_links=false)` yields `email_id`, `subject`,
`sender_email`, `to`, `account`, `body`, `source`, `thread`
(with `thread_id` and `may_be_incomplete`), `reply_to`, `answered`
and `attachments`. The test body matched the expected synthetic text.
No real correspondence or unrelated messages were read. Do not retain
actual message IDs or personal content in Git.

Resume: build the isolated draft-only worker stack. Authenticate incoming
webhooks, allow only a uniquely configured self-test subject, sender and
trigger, and persist the minimum event identity via encrypted SQS.
Validate again in the worker, deduplicate using a private DynamoDB
conditional claim, fetch only that exact email ID, verify the mailbox,
recipient, sender, subject, source and expected synthetic body, then
invoke the isolated language/draft adapter with fixed public documents.
No attachments, real mail content, send permissions, or GitHub write
permissions in this controlled test. Record draft/status privately with
short retention; show Ralph the result via CloudShell. Unknown event
type values or incomplete identity require review before production.
The earlier shape diagnostic stack is still deployed; remove after use.
The temporary agent and triggers were retired; revoke the test key in
Mailopoly if not already done. No worker deployment has yet started.

## Architecture pivot — 2026-12-24

The owner chose direct web feedback instead of email, because the Bedrock
assistant is independent of personal ChatGPT. [ADR-0007](../adr/0007-direct-project-ai-feedback.md)
and [direct architecture](harry-architecture.md) supersede all planned
Gmail/mailbox steps above. The previous synthetic proofs remain historical.
No mailbox credentials are needed. Reuse the draft core; start a controlled
web test with an AI disclosure, project-only warning, private access code,
and enforceable request bounds. Public topic commits remain disabled.

The direct pilot implementation adds `web_feedback.py` and
`deploy-web-feedback.py` with an access-code-protected HTTP API, one
concurrent Lambda invocation, ten permitted model requests per UTC day,
and a pinned public document snapshot. All replies and topic proposals
remain previews, with no message storage or public writes. This is a
small synchronous pilot: API Gateway's response deadline may require
an asynchronous job design if model latency is too high. The code is
prepared locally; no AWS deployment or public model access is claimed.

The owner additionally wants the future web assistant to display only the
current answer to a visitor and to maintain original questions, answers,
known identities and outcomes in a restricted administrator history for
quality/feedback review. Public topics use anonymous attribution or a
consented short alias/initials, never a full real name or email address.
An individual invitation or future account is necessary to identify a
reviewer; the shared technical pilot code is not an identity mechanism.
A proposed short retention period of 30 days and explicit disclosure
must be agreed before real feedback storage. No such audit store is
implemented in the first technical pilot. The owner will not have to
approve ordinary AI answers manually after release; uncertain/sensitive
cases and topic triage remain reviewable.

Public contribution attribution refinement: an optional two-letter code
chosen by the reviewer (or Anonymous) may be retained for that browser
session; it is not required for ordinary questions or a verified unique
identity. Show the public summary and code before consent. No email-based
identifier or full name. This is planned for the publication stage, not
implemented by the nonpublishing technical pilot.
