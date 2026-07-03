# HAI Platform Architecture

## Vision

The HAI Platform extends HumHub through independent modules.

HumHub provides:

- authentication
- permissions
- spaces
- users
- notifications
- messaging
- search

The HAI Platform provides the HAI-specific domain.

---

## Modules

activities
community
registrations
profiles
teams
messaging
matching

---

## Design Principles

- Never modify HumHub core.
- Prefer extension points over overrides.
- Keep modules loosely coupled.
- Every module owns its own domain.
- UI follows HumHub conventions.

---

## Responsibilities

Activities
    Activities, events, workshops, retreats

Community
    Communities, locals, regional groups

Registrations
    Sign-ups, waiting lists, participation

Profiles
    HAI-specific profile extensions

Teams
    Organizers and support teams

Messaging
    HAI communication features

Matching
    Find people and events