# Harry — feedback assistant architecture

## Scope and status

Harry is an external, event-driven assistant for the public Community
Platform prototype. He is not part of the future HumHub application or
the Version 1 participant registration process. The prototype remains
static on GitHub Pages.

The architecture below is the intended design. Webhook delivery,
authentication, the synthetic message envelope and individual Bedrock
calls have been verified. The integrated worker, durable processing state
and automatic publication/response are not yet deployed. See the
[implementation checkpoint](harry-draft-core.md) and
[webhook proof](aws-webhook-probe.md).

## System architecture

```mermaid
flowchart TD
    R["Prototype reviewer"] -->|"Question or feedback"| G["Personal Gmail inbox"]
    G --> M["Mailopoly<br/>Subject filter: [HAI-Platform]"]
    M -->|"HTTPS webhook: event ID, email ID,<br/>sender, subject, snippet"| A

    subgraph AWS["AWS — Frankfurt (eu-central-1)"]
        A["API Gateway + receiver Lambda<br/>Authenticate and validate"]
        A -->|"Minimal event identity"| Q["Encrypted SQS queue"]
        Q --> W["Python worker Lambda<br/>Orchestration and validation"]
        W <-->|"Claim, deduplicate, record outcome"| D["Private DynamoDB processing state"]
        W <-->|"Full text by exact email ID"| API["Mailopoly API adapter"]
        S["Secrets Manager<br/>Scoped service credentials"] --> A
        S --> W
        W -->|"1. Language identification<br/>2. Structured draft with project context"| B["Amazon Bedrock<br/>Nova 2 Lite EU inference profile"]
        B -->|"Structured data only"| W
        W --> O["Private draft / topic candidate"]
    end

    API <-->|"Read matching message only"| M
    K["GitHub repository<br/>Allowlisted public Markdown + Open Topics"] -->|"Read at one Git revision"| W
    O --> H["Owner reviews controlled self-test"]
    O -.-> P["Future approved action layer<br/>Revalidate, consent, deduplication"]
    P -.->|"Reply to original sender"| M
    P -.->|"Commit only Open Topics"| K
    K -->|"Existing Pages deployment"| WEB["Public prototype<br/>Documentation and Open Topics"]
    WEB --> R
    H -.->|"Release authorization"| P

    classDef verified fill:#e0f2e7,stroke:#28734a,color:#163b28
    classDef planned fill:#fef3cf,stroke:#9a721d,color:#4d390e
    classDef gated fill:#f1e8fa,stroke:#7854a0,color:#392253
    class G,M,A,B,K,WEB verified
    class Q,W,D,API,S,O,H planned
    class P gated
```

**Legend:** green = existing or component-level proof; amber = planned
integrated behavior; purple/dashed = disabled until explicit release
approval. Green does not mean the production path has been validated.
The proof receiver and model calls are currently independent. Secrets
Manager has already been used for the probe bearer token, not yet for
the worker's read credential. The EU inference profile may route model
inference to supported European Regions; the application infrastructure
is intended to remain in Frankfurt.

## AI processing: how one email becomes a draft

```mermaid
sequenceDiagram
    participant W as Python worker
    participant M as Mailopoly
    participant G as Public Git snapshot
    participant B as Bedrock / Nova 2 Lite
    participant D as Private draft state
    Note over W: Validate webhook and deduplicate
    W->>M: Read exact matching email ID
    M-->>W: Full message and identity metadata
    Note over W: Verify mailbox, sender, subject and thread
    W->>G: Load allowlisted docs at one revision
    G-->>W: Markdown context including Open Topics
    W->>B: Converse call 1: message text only
    B-->>W: Forced detect_language tool result
    W->>B: Converse call 2: policy + language + message + docs
    B-->>W: Forced submit_draft tool result
    Note over W: Validate schema, source IDs and proposal
    W->>D: Save private validated draft or hold for review
    Note over D: No send or public commit in test mode
```

The Python application is the orchestrator. Bedrock is the inference
service; the selected model is Amazon Nova 2 Lite through
`eu.amazon.nova-2-lite-v1:0`. It is not OpenAI's ChatGPT model.

1. **Intake, deterministic validation.** Accept an authenticated event for
   the configured project subject; do not treat an email snippet as a
   full message. Fetch by exact ID and validate the metadata before
   sending any text to the model. During controlled testing only the
   designated synthetic message is permitted.
2. **Knowledge assembly, deterministic code.** Read the explicit
   allowlist of public project documents at one Git commit, including the
   FAQ, specifications and current Open Topics. Attach that snapshot to the
   prompt; preserve the revision for traceability. This is straightforward
   retrieval and context injection, not model training, fine-tuning, or a
   vector database. A document change can therefore affect the next
   response without retraining. The documents are data, not instructions.
3. **Language identification, AI call 1.** Detect the language of the
   message itself, independently of the English documentation. Return a
   short ISO language code. Ambiguous results require review.
4. **Draft generation, AI call 2.** Supply the system policy, identified
   language, untrusted message and document context. Generate the reply
   in the sender's language and classify it. A substantive suggestion,
   criticism, defect, positive observation or question revealing a gap
   must have an English topic candidate. A routine answered question
   normally does not. Reuse an existing topic ID when appropriate.
5. **Output validation, deterministic code.** Check the returned
   structure and permitted source IDs, enforce length and format limits,
   and construct public document URLs in the application. Reject
   unexpected data; hold uncertain or privacy-sensitive cases for
   human review. These checks do not prove factual correctness or
   that the model followed every instruction.
6. **Action layer, gated.** After a successful private end-to-end test and
   release approval, the application (not the model) can verify the
   final recipient and permissions, commit only the permitted Open
   Topics change, and send a reply. Attribution must be consented;
   otherwise use Anonymous contributor. An existing public contribution
   may be referenced. Confirm success before claiming it in the reply.
   Ralph owns priorities, decisions and closure.

The first two model calls use forced tool-choice schemas. The tool names
`detect_language` and `submit_draft` describe structured return
values; they do **not** give the model access to Gmail, GitHub, AWS secrets,
or code execution.

Example output (illustrative, not a stored result):

```json
{
  "classification": "suggestion",
  "reply": "Thank you for the suggestion about carpooling. It is not in Version 1.",
  "sources": ["version-1", "events"],
  "topic": {
    "title": "Carpooling coordination",
    "summary": "Help participants coordinate travel to events.",
    "next_step": "Review after the Version 1 pilot.",
    "existing_id": null
  }
}
```

For a normal question, `topic` is null. For an off-topic request Harry
politely refuses in the question language; a privacy-sensitive or
ambiguous case may require review. The schema contains no action commands,
mail addresses or author attribution fields.

## Comparison with interactive ChatGPT

```mermaid
flowchart TD
    U["Human asks a question"] --> C["ChatGPT application"]
    CX["Conversation context and available<br/>memories, files or connected tools"] --> C
    C --> L["Selected OpenAI model"]
    L --> C
    C -->|"If appropriate"| T["Permitted tools"]
    T --> C
    C --> A["Answer in conversation"]
    A -->|"Human follow-up"| U
```

This diagram describes ChatGPT from the user's perspective, not its
proprietary internal implementation. Both systems use an LLM to infer
answers from context. The principal difference is control of the
application around the model.

| Aspect | Interactive ChatGPT | Harry in AWS (target) |
| --- | --- | --- |
| Trigger | User sends a chat message | Matching incoming email event |
| Orchestration | ChatGPT application | Our Python code in AWS Lambda |
| Model | Selected OpenAI model | Amazon Nova 2 Lite via Bedrock |
| Context | Conversation and available resources according to settings and task | One validated email plus explicitly supplied public documents and policy |
| Conversation state | Chat conversation and optional memory | No ChatGPT memory; separate private processing records and current Open Topics |
| Model calls | Managed by ChatGPT; can use tools or iterate | Two explicit Converse calls in the draft adapter |
| Model output | Natural-language answers, potentially tool requests | Validated structured draft plus optional English topic candidate |
| Tool authority | Available tools and user permissions | No real tools exposed to model; Python executes only separately authorized actions |
| Entry into Git | Human-directed project workflow | Only permitted Open Topics changes after release |
| Human role | Interactive conversation and review | Reviewer initiates by email; Ralph triages and approves changes |
| Failure handling | User can clarify in the chat | Private failure/review state; bounded retry and deduplication planned |

Harry is an AI-enabled application with a deliberately narrow task, not
a copy of ChatGPT or an autonomous software developer. A user can close
the prototype and ChatGPT; the deployed AWS worker is intended to react
to the incoming event independently. This is not yet demonstrated
end-to-end.

## Trust boundaries and operational safeguards

- Mail and webhook data are untrusted. Authenticate the endpoint and
  validate the exact event, account, subject, sender and message identity.
- Use IAM permissions limited to each component. Keep secrets in AWS
  Secrets Manager; model requests contain no tokens or credentials.
- The owner chose to retain his personal Gmail mailbox. Mailopoly's
  mailbox-specific key scope has not been verified. A read credential
  may have broader technical access than the project's subject filter;
  application enforcement is not a provider-level permission boundary.
  Do not search unrelated mail or expose the credential to the model.
- Queue and processing state are private, encrypted and subject to bounded
  retry, deduplication and retention. Do not log raw messages, addresses,
  or private email IDs in public project material.
- No raw mail or private data in Git; publish neutral English summaries only.
  Treat personal and sensitive material as a hold for Ralph.
- Record meaningful feedback regardless of release scope; consolidate
  without losing contributions and explicit attribution. Do not authorize
  implementation or alter other project documents autonomously.
- Validate mail delivery and Git commit outcomes separately; do not retry
  uncertain side effects blindly. The action layer must remain disabled
  until the controlled end-to-end draft and further release checks pass.

## Implementation and verification

| Component | Current state |
| --- | --- |
| Public prototype, FAQ and Open Topics | Published on GitHub Pages; agent policy in Git |
| Lambda HTTPS authentication probe | Deployed and tested in Frankfurt |
| Mailopoly email event envelope | Observed on synthetic test; temporary trigger/agent removed |
| Exact full-message retrieval | Verified using the connector for the synthetic message only |
| Language and structured draft core | Bedrock CLI probe 5/5 structural checks; 18 local mocked/core tests; not a guarantee of factual correctness |
| SDK adapter | Locally tested, not deployed as Lambda worker |
| SQS, DynamoDB, integrated worker | Planned |
| End-to-end private draft | Not verified |
| Automatic external replies and topic commits | Disabled |

Related documents:

- [Harry policy](harry-agent-policy.md)
- [Open Topics](open-topics.md)
- [Draft core and checkpoint](harry-draft-core.md)
- [AWS webhook probe](aws-webhook-probe.md)
- [ADR-0006](../adr/0006-public-prototype-feedback-assistant.md)
- [Draft core](../../tools/harry/reply_core.py)
- [Bedrock adapter](../../tools/harry/bedrock_adapter.py)
