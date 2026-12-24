# Inbox

## UI

-  Activities erscheint nicht in der mobilen Navigation.

- Draft registrations should be visible to the participant after login.


## Research

-  Stornierungsregeln HAI dokumentieren.

## Architecture


## Domain Model

-  Investigate a domain concept describing the consequences of shared
      participation in an event (visibility, discovery, messaging,
      recommendations, ...).

-  Find a better name than "Relationship Policy" or "Encounter Policy"
      for this concept.


- Investigate whether Registration should have a timeline of events
  instead of relying solely on a status.

## Payments

- Define the Payment domain.
- Define the relationship between Registration and Payment.
- Define the payment lifecycle.
- Define payment confirmation for both participants and organizers.

## Integration

-  Analyze the existing HAI registration form and identify the minimal
      integration required to synchronize registrations with the current
      HAI system.


## Accommodation

- Model physical accommodation entities (House, Room, Bed).

- Define the room assignment workflow.

- Define accommodation visibility rules.

- Define accommodation policies for different Event Series.

- Investigate automatic room assignment based on participant
  preferences and organizer constraints.

## Discovery

- Define recommendation algorithms.

- Define relationship strength between participants.

- Define organizer recommendations.

- Define Event Series recommendations.

- Investigate explainable recommendations.

## Event Capacity

- Define Capacity Policy.

- Support configurable visibility of remaining places.

- Investigate capacity groups (e.g. gender-specific capacities).

- Define waiting-list behavior for multiple capacity groups.

## Community connections (future feature ideas, post-Version 1)

### Voluntary export of community contacts to a personal address book

- Explore whether members can save an individual contact or export a self-selected set of community connections to an iPhone or Android address book using a standard vCard (.vcf) file. This is a convenience feature, not a goal of the registration pilot.
- Export only fields that the other member has explicitly made available to this viewer for external contact sharing. Visibility within the platform alone must not imply permission to export; exclude private registration and sensitive information.
- Prefer a one-way, user-initiated export and native contact-import/merge tools. No automatic import of private phone contacts, background synchronization, or upload of address books to the platform.
- Duplicate detection and merging are open questions: a name alone is not a reliable match; email and normalized phone numbers may help when available. Any future matching must offer a review before merging or overwriting, preserve existing contact details, and avoid automatic merges.
- Consider the loss of control over exported copies: explain that later profile corrections or withdrawn sharing consent cannot automatically update or remove data in a recipient's external address book.
- Validate actual demand and mobile import behavior before specifying or implementing. No Version 1 commitment, prototype change, or new public feedback topic required at this stage.
