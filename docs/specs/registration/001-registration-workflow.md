# Registration Workflow

## Goal

Allow a participant to register for an existing Event.

The workflow should be simple for participants while collecting all
information required by organizers.

The workflow serves as the foundation for the migration from the current
HAI registration system.

## Scope

This specification assumes that:

- the Event already exists,
- the Event Series already exists,
- the participant has found the Event,
- authentication already works.

Creating Events is outside the scope of this specification.

## Actors

- Participant
- Organizer

## Workflow

### 1. Open Registration

The participant opens the registration page for an Event.

The page displays all information required before registration.

### 2. Enter Registration Data

The participant provides all information required for the registration.

Whenever possible, fields are pre-filled from the participant's profile.

Examples include:

- contact information
- accommodation preferences
- dietary preferences
- special requests

### 3. Accept Agreements

The participant explicitly accepts all required agreements.

Registration cannot be completed until all mandatory agreements have
been accepted.

### 4. Submit Registration

The platform validates the entered data.

If validation succeeds, a Registration is created.

### 5. Confirmation

The participant receives confirmation that the Registration has been
received.

The organizer receives a notification about the new Registration.

## Profile Integration

The participant profile is the primary source for personal information.

Information already stored in the profile should automatically be reused
during registration.

Participants should not be required to enter the same information for
every registration.

Registration-specific information remains part of the Registration.

Participants may override profile values for a specific Registration
without changing their profile.

Whenever registration data differs from the participant's profile, the
platform may offer to update the profile using the newly entered values.

## Migration

The workflow must support synchronization with the existing HAI
registration system.

Initially, registrations may continue to be transferred into the
existing HAI workflow.

This allows gradual migration without disrupting current organizer
processes.

## Open Questions

- Which fields are mandatory?
- Which agreements are required?
- Which information belongs to the participant profile rather than the
  Registration?
- Which data must be synchronized with the current HAI system?