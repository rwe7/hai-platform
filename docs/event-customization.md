# AI-assisted Event Authoring and Bounded Customization

Status: Design proposal — not implemented or a Version 1 scope decision  
Date: 2026-12-29  
Related decision: [ADR-0013](adr/0013-ai-assisted-event-customization.md)

## Objective

A future maintainer should be able to hand a repository checkout and its
documentation to a capable AI agent (ChatGPT, Kiro or an equivalent tool)
and request a workshop change without relying on the original developer,
private conversations, personal accounts or a proprietary AI provider.
The application itself must run normally without AI. AI is a maintenance
and authoring tool, not a runtime dependency.

Minimize the scope of changes: an ordinary variation of one workshop
should affect only the applicable workshop package, not the platform
kernel, other Events, other Event Series, other communities, or the database
schema. This is a design constraint, not a promise that every possible
future feature can be implemented without core changes.

## 1. Stable core and explicit variation boundary

The core owns the shared domain semantics: Person, Event Series, Event,
Registration, Requirement, Agreement and Policy; authorization, lifecycle,
validation, payment calculation, delivery and persistence remain core services.
See the [domain model](domain-model.md), [architecture](architecture.md)
and [registration data specification](specs/registration/002-registration-data.md).

Event customization is a bounded configuration/content layer consumed by
these services. It is not a new application, an event-specific HumHub
module, an independent database, or an executable plugin for each workshop.
The core stays within the module-first architecture.

Proposed conceptual flow:

```mermaid
flowchart TD
    A["Maintainer + AI (any suitable tool)"] --> B["Series or Event package"]
    B --> V["Validate, preview, test, approve"]
    V --> R["Versioned published definition"]
    R --> P["Common Event UI and form renderer"]
    P --> S["Authorized application services"]
    S --> D["Core registration + typed extension values"]
    S --> C["Core pricing, requirements, agreements, delivery"]
```

A folder is an organizational boundary, not a security sandbox. Both
authoring and runtime must enforce the contract independently.

## 2. Package structure and inheritance

Illustrative repository layout; final paths and file formats are open for
implementation review. A possible arrangement of configuration within a
custom module is:

```text
modules/events/
  customization/
    series/hai-level-1/
      manifest.json
      registration.json
      content/
        en.md
        de.md
        nl.md
      assets/
    events/hai-level-1-2027-spring/
      overrides.json
      content/
        en.md
        de.md
        nl.md
      assets/
    contract/
      manifest.schema.json
      registration.schema.json
      examples/
      README.md
```

The general Event UI has a common shell, component library, recognizable
section meanings and lifecycle/relationship adaptation. Each Event Series
defines defaults; a concrete Event may override explicitly permitted
properties and content slots. Precedence and merge behavior must be
deterministic (including lists), validated and documented. No arbitrary
cross-package references or inheritance cycles. A published Event pins the
resolved, approved Series/override revisions; editing a Series must not
silently change all live Events. Apply changes to a particular audience
or Event only after explicit selection and review.

Dynamic operational facts (e.g. live capacity, registration status,
payment status, room assignment) remain in the application, not copied
into templates. Versioned packages contain definitions, not participant
records. Secrets and private contact data must never be placed in this
public Git repository. Restricted production configuration and data
require an appropriately access-controlled store.

## 3. Content and forms

Allow AI to create or revise localized text, assets, and permitted UI
sections while maintaining the established Event presentation and mobile
accessibility. Markdown, a sanitized HTML subset, or a declarative
component template may be sufficient. Free visual design is not required.
Treat every package as untrusted input at runtime. No arbitrary scripts,
inline handlers, server-side code, uncontrolled CSS, raw SQL, remote
requests, or unapproved form destinations inside a workshop package.
Render forms through the application's own trusted components. Content
rendering must escape substituted values and enforce a reviewed allowlist.

The form definition references stable, documented core field identifiers
rather than inventing unrelated copies of participant or registration
data. For genuinely event-specific questions, use typed extension
properties (e.g. text, boolean, date, single choice, multiple choice).
The central form renderer and application services own labels, core
bindings, accessibility, validation, conditional visibility, required
fields, and persistence. The server validates the resolved schema,
submitted values, authorization and business rules independently of the
client. All presentation variants share the same source of truth.

Illustrative logical definition only, not a finalized API:

```json
{
  "contractVersion": 1,
  "eventSeries": "hai-level-1",
  "fields": [
    {
      "id": "arrival-time",
      "binding": "registration.arrivalTime"
    },
    {
      "id": "meditation-session",
      "binding": "registration.extensions.meditation-session",
      "type": "singleChoice",
      "required": false,
      "options": ["yes", "no", "undecided"],
      "labels": {
        "en": "Would you like to join an optional morning meditation?",
        "de": "Möchtest du an einer freiwilligen Morgenmeditation teilnehmen?",
        "nl": "Wil je deelnemen aan een optionele ochtendmeditatie?"
      }
    }
  ]
}
```

The first field reuses an existing business concept. The second is a
bounded extension value attached to the Event's Registration. A package
can reference approved pricing options but cannot implement its own price
formula, payment workflow, entitlement, or access-control policy. If a
new property must influence pricing or eligibility, use an existing core
capability with explicit validation; otherwise review and extend the
core model separately.

Define stable field identifiers, types, allowed values, limits, labels,
scope, purpose, visibility/access classification, and retention rules.
No arbitrary collection of sensitive data: new fields and uses require
appropriate review before publication. Do not copy workshop answers to
long-lived profiles implicitly. Organizer views, exports and the Delivery
Framework must resolve extension values according to the same approved
contract, and delivery mappings must be explicit, not guessed.

### Worked domain application: resource management

The [Resource Management & Allocation proposal](resource-management.md)
illustrates how supported Event-specific offerings (accommodation, BackJack
rental, meals and railway-station pickups) can share the central capacity,
reservation and manual allocation workflow. Packages configure validated
options, labels and defaults; live inventory, requests and assignments
remain controlled application state. Do not add per-workshop algorithms,
arbitrary executable code or duplicate domain data. Release scope is open.

## 4. Data and schema evolution

Select the simplest storage design after evaluating the actual needs of
the pilot. A typed, validated extension-value store (e.g. bounded JSON
associated with a Registration, or a separate property table) is a
candidate; neither representation is selected yet. Indexing and querying
needs, data sensitivity, export, retention, integrity and the underlying
database must be evaluated before implementation.

Once the generic extension mechanism exists, adding an optional supported
property should not require DDL, a new table column or a core migration.
It may require a package revision and review. Keep the stable core
Registration domain strongly modelled rather than turning all business
data into unstructured attributes.

- Persist the form/definition revision against drafts and submitted
  registrations, and preserve the original meaning of submitted values,
  accepted agreements and the price agreed at registration.
- Use durable field/option identifiers, never translated labels as keys.
  Changing labels does not change semantics. Incompatible type or
  meaning changes require a new identifier or explicit reviewed
  migration/conversion. Retired fields remain interpretable until
  their retention period expires.
- Define how drafts are handled if the schema changes; prefer a pinned
  revision or explicit revalidation and explanation over silent
  reinterpretation. Existing records must remain readable.
- Rollback activates a previous compatible package; it does not erase
  registrations or rewind payments or agreement history. If historical
  submissions reference newer revisions, retain their definitions.
- New core concepts, global invariants, new operations and cross-event
  workflows require normal architecture and domain review; database or
  data migrations may be necessary. Reject unsupported customizations
  rather than bypassing the core.

## 5. Safe AI-assisted authoring

A future human maintainer gives an AI tool a task such as:

> In the spring Level 1 Event, add an optional morning-meditation choice
> and a short preparation paragraph in English, German and Dutch. Do not
> change any other Event or core functionality.

The intended workflow:

1. Read [PROJECT.md](../PROJECT.md), [AGENTS.md](../AGENTS.md), this
   document, the affected Series/Event definitions, schemas and
   examples; identify the exact target and allowed paths.
2. Generate changes only inside that package, with synthetic fixtures
   for preview and tests. The AI has no production database access,
   unrestricted deployment credentials or personal data requirement.
3. Run a path-scope/diff check against the intended target, schema and
   binding validation, security and asset validation, compatibility
   checks for previously published records, and mobile/locale previews.
   Fail closed on unsupported properties, missing translations,
   disallowed content or cross-event effects.
4. Show the proposed result and semantic diff (including new questions,
   required fields, prices, visibility and affected existing registrations)
   to an authorized human for approval. Ordinary operational changes
   continue through the organizer UI; no assumption of unconditional
   autonomy.
5. Commit reviewed changes, build a validated immutable package and
   activate the reviewed revision through an authorized publishing
   workflow. The platform rejects unvalidated packages and retains
   previous revisions for rollback.
6. Confirm the affected Event and other Event baselines, record the
   revision and verification in Git. For a failed check, stop and fix or
   propose a separate core change.

For a real technical boundary, do not rely on an AI prompt or a developer
convention alone. The authoring environment should restrict write access
to the designated package and have no sensitive production credentials;
the protected validation/publishing pipeline must independently reject
changes outside the approved scope and verify the package. At runtime,
files are interpreted only through the supported declarative contract.
A future need for custom executable behavior must be separately assessed
for isolation, capabilities and security; it is not part of this design.

## 6. Durable AI handover

Keep one authoritative, human-readable source of truth in English in Git.
For a fresh agent session, repository documents and examples must explain:

- product vision, scope, domain vocabulary, invariants and permission model;
- architectural ownership and public, versioned extension interfaces;
- exact package layout, field catalogue, accepted schemas, supplied UI
  components, allowed markup, precedence and validation rules;
- working examples and synthetic fixture data, setup/build/test commands,
  how to preview a package and how to interpret failures;
- migration, release, approval, activation and rollback instructions;
- known limitations, pending decisions and owner/role responsibilities.

Maintain these contracts alongside code and tests as they evolve.
Validate examples against the actual schemas once implemented. New
maintainers must be able to use the same process with different AI tools,
or manually if an AI is unavailable. AI tools may propose repository
changes but must not be required for production operation.

## 7. Start small and keep the scope clear

The immediate goal remains the [Version 1 pilot](releases/v1.md).
Do not build a generic CMS, visual page builder, arbitrary plugin engine,
or a large form framework speculatively. Use the actual pilot's variants
to discover a minimal shared model, one or two supported customization
slots and typed field kinds. Evaluate existing HumHub capabilities
before adding custom infrastructure.

Keep infrequent structural changes version-controlled and AI-assisted;
provide ordinary organizers with straightforward screens for recurring
operations (e.g. managing registrations, confirmations and payments).
The exact organizer authoring UI, field types, persistence format and
package activation strategy remain open. No version scope or prototype
behavior changes by adopting this document as a proposal.

### Proposed acceptance checks for a future implementation

- Add an optional field and localized text to one Event without changing
  any core file or database schema after the extension mechanism exists.
- Other Events, Series and core workflow behavior remain unchanged.
- The system rejects arbitrary script, unauthorized fields, invalid
  bindings or attempts at access/price/status manipulation.
- Submit, reopen, export and display both old and new registration
  revisions correctly; no existing data is lost or silently
  reinterpreted during a package rollback.
- A capable maintainer unfamiliar with the project can complete the
  example using only the repository documentation, tests, appropriate
  scoped access and a chosen AI tool — without contacting Ralph.
