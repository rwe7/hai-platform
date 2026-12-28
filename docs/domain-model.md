# Domain Model

## Purpose

This document defines the core business concepts of the platform.

It intentionally describes the domain independently of implementation
details such as databases, APIs or HumHub modules.

The domain model evolves continuously as the understanding of the domain
improves.

## Person

A human being using the platform.

A person has exactly one identity across all event series and
communities.

A person may participate in events, organize events and build
relationships with other people.

## Organizer

An organizer is a role of a person.

An organizer manages one or more Event Series or Events.

## Event Series

An Event Series represents a recurring type of event.

Examples include:

- HAI Local
- HAI Workshop Level 1
- Weekly Biodanza
- Men's Circle
- Zen Retreat

An Event Series defines characteristics shared by all of its Events.

Typical examples include:

- organizers
- participation requirements
- agreements
- policies
- communication

## Event

An Event is a concrete occurrence within an Event Series.

Examples include:

- HAI Local Frankfurt – September 2026
- Biodanza Frankfurt – 2026-09-08

Participants register for Events.

## Registration

A Registration represents a person's intention or commitment to
participate in an Event.

A Registration contains all information required to organize the
participant's attendance.

Examples include:

- accommodation preferences
- dietary preferences
- arrival information
- special requests

## Requirement

A Requirement defines a prerequisite for participation.

Examples include:

- previously attended workshops
- required qualifications
- organizer approval

## Agreement

An Agreement is a statement that must explicitly be accepted before a
Registration can be completed.

Examples include:

- participation agreement
- code of conduct
- privacy agreement

## Policy

A Policy defines how an Event Series or Event behaves.

Examples include:

- registration policy
- cancellation policy
- communication policy
- relationship policy

Policies may be inherited from an Event Series by its Events.

## Community

A Community emerges through recurring participation in one or more Event
Series.

Communities are an emergent property of the platform rather than an
entity that users explicitly join.

## Open Questions

The following concepts require further exploration:

- Organization
- Event Template
- Relationship Policy
- Accommodation
- Recommendation
- Conversation

### Resource management (proposal)

Explore shared concepts for Resource Type, Resource Offering, Resource Pool,
optional Resource Unit, Resource Request, Resource Reservation, Resource
Allocation and Resource Constraint. They support accommodation, rental items,
catering demand and scheduled services such as railway-station pickups.
The Registration remains the participant's event-specific record; capacity
and allocation are managed by the resource service. See the
[Resource Management & Allocation proposal](resource-management.md).
The model and release scope remain open for review.
