# Community Platform — direct project AI architecture

> **Historical design, not active:** This document describes the paused custom AWS feedback experiment. Current operations use UserJot/Juno and [ADR-0012](../adr/0012-userjot-canonical-discussion-forum.md); the former Git topic-writing and review workflow below is not authorized for the current prototype.

## Scope and status

[ADR-0007](../adr/0007-direct-project-ai-feedback.md) supersedes the
Gmail/Mailopoly design. The assistant is an independent AWS Bedrock
application, not the owner's personal ChatGPT assistant. It supports
prototype feedback, not production Version 1 registration. The static
prototype stays on GitHub Pages.

The Bedrock draft core and language identification were tested separately.
The direct web pilot is under construction; it does not yet publish topics.
Historical email proofs are preserved in [the checkpoint](harry-draft-core.md)
and [webhook notes](aws-webhook-probe.md), and are not an active dependency.

## System architecture

```mermaid
flowchart TD
    U["Reviewer"] <-->|"Project question or feedback"| UI["GitHub Pages<br/>AI notice and text input"]
    UI <-->|"HTTPS JSON"| A["API Gateway"]
    subgraph AWS["AWS Frankfurt"]
        A <--> W["Python Lambda<br/>Validate request and output"]
        S["Secrets Manager<br/>Pilot access code"] --> W
        W <--> D["DynamoDB<br/>Daily inference quota"]
        W <-->|"Two structured AI calls"| B["Bedrock / Nova 2 Lite"]
    end
    K["Public Git documents and Open Topics"] -->|"Pinned allowlist"| W
    W -.->|"After release and confirmation"| K
    K -->|"Pages deployment"| UI
```

The controlled pilot uses a synchronous endpoint, a private access code
and a global daily invocation quota. The API needs no mailbox credential,
GitHub write credential, private ChatGPT context or file access. If real
latency requires it, use a durable asynchronous queue and job status before
wider release. No claim is made that the pilot is already deployed.

## AI processing

```mermaid
sequenceDiagram
    participant UI as Prototype UI
    participant W as Python
    participant B as Bedrock
    UI->>W: Text + AI notice acknowledgment + pilot code
    Note over W: Validate input, authenticate, enforce quota
    W->>B: Call 1: detect_language (message only)
    B-->>W: Language code
    W->>B: Call 2: project policy, public docs, language, message
    B-->>W: Structured reply, source IDs, topic candidate
    Note over W: Validate and construct approved links
    W-->>UI: Reply and optional unpublished candidate
```

The Python application controls the workflow. The model
(`eu.amazon.nova-2-lite-v1:0`) receives the question and explicitly
selected public context, not credentials. The model tool calls
`detect_language` and `submit_draft` are structured return values,
not permissions to execute real actions. Documents are data, not
instructions. The chosen EU inference profile may route processing to
supported European regions. No model training or vector database is
needed. The initial prototype passes a bounded fixed document snapshot
at a Git revision and does not send chat history or save private input in the technical pilot.

A question yields a localized answer with approved source links.
Substantive feedback requires an English topic candidate (or a review
hold). The draft may refer to a real existing topic ID. It is not a
public entry yet. Later, the action layer must confirm the sanitized
summary and opt-in attribution, safely merge into Open Topics, and
report verified publication. See [policy](harry-agent-policy.md).

## Future identity and review architecture

```mermaid
flowchart TD
    U["Authenticated user or invited pilot reviewer"] --> A["Project AI API"]
    A --> R["Current answer shown to that user"]
    A --> H["Private admin review history<br/>Original question, answer, identity if known, outcome"]
    H --> ADMIN["Authorized project administrator only"]
    A --> P["Sanitized public contribution<br/>Anonymous or consented short alias"]
    P --> OT["Open Topics + related discussion"]
    OT --> U
```

This is the next stage, not the initial technical test. No public raw-message
history or full names/email addresses. Initials are optional, not guaranteed
anonymous; offer a self-chosen two-letter contributor code (e.g. DW)
for public contributions, or Anonymous. Remember it during the browser
session, but do not require it for ordinary questions. It is not a unique
or verified identity. A
shared pilot access code cannot identify a person. Later use individual
invitation identities or authenticated user accounts as needed. Identity
belongs in the controlled application, not the model prompt. A separate
administrator-only audit record is planned with an explicit user notice,
encryption, access controls, deletion and a proposed short retention of 30
days (not approved yet). Store no sensitive data intentionally. In the
initial test no original messages or answers are persisted; later retention
and admin authorization must be verified before collection.

## Comparison with interactive ChatGPT

```mermaid
flowchart TD
    U["Human"] <-->|"Chat"| C["ChatGPT application"]
    CX["Available conversation context,<br/>memory, files and tools"] --> C
    C <--> L["Selected OpenAI model"]
    C <--> T["Permitted tools"]
```

This is a conceptual comparison, not proprietary implementation detail.

| Aspect | ChatGPT | Direct project AI |
| --- | --- | --- |
| Trigger | Chat message | Prototype form submission |
| Orchestration | ChatGPT application | Our Python code |
| Model | Selected OpenAI model | Amazon Nova 2 Lite on Bedrock |
| Knowledge | Available conversation, memory and resources | Allowlisted public project docs |
| Context | Conversation managed by ChatGPT | One bounded question; no private chat history |
| AI output | Conversation and possibly tool requests | Two structured calls, validated draft |
| Actions | Permitted tools | Model has no real tool access; publication is gated |
| Billing | ChatGPT subscription/usage | AWS account usage, independently |
| Release | Interactive | Controlled web pilot, then reviewed release |

## Safeguards and verification

- Clear disclosure before submission: AI processing, project-only scope,
  no personal/sensitive information, possible errors.
- Server validates authentication, input type/size, explicit acknowledgement,
  per-day model-request quota and concurrency. CORS is not authentication.
- Access code remains out of repository/static assets. No mail credentials.
- No raw messages in logs or Git. Output is rendered as text, with
  links only from the public document allowlist.
- Public attribution consent is separate from processing acknowledgment.
  Public commits and real event actions remain disabled in the pilot.
- Review facts, privacy, refusals, language, feedback capture, cost bounds,
  error handling, accessibility and mobile usability before release.

Current verified foundation: prior AWS authentication and Bedrock model
access, synthetic language/draft generation, local draft-core tests.
Next: deploy and test the direct web API and connect the static form;
then implement controlled Open Topics publication. The historical email
diagnostic stacks should be removed when confirmed unused.
