# Resource Management & Allocation

Status: Proposed functional and domain concept — not implemented  
Date: 2026-12-29

## Goal

Reduce the organizer's operational workload by supporting the collection,
reservation, manual allocation and confirmation of resources and services
associated with a workshop. Rather than build a separate workflow for every
accommodation type, rental item or pickup service, reuse a small, shared
domain model where their business semantics genuinely match.

The organizer remains the decision-maker. The platform supplies a clear
overview of requests, remaining capacity, available units and assignment
conflicts. Deterministic validation is essential; an automatic optimization
algorithm, runtime AI, and a general-purpose resource planning system are not
required.

This proposal builds on [Event Authoring and Bounded Customization](event-customization.md)
and [ADR-0013](adr/0013-ai-assisted-event-customization.md). It extends the
discussion of [Registration Data](specs/registration/002-registration-data.md)
and [Organizer Registration Management](specs/organizers/001-registration-management.md)
without changing those accepted specifications or the
[Version 1 scope](releases/v1.md).

## 1. Real workshop situations

HAI workshops may use seminar venues with a mixture of single, twin,
three-, four- and five-bed rooms; a large shared sleeping room (e.g. 20
people); tent pitches; caravan and motorhome pitches; and externally
arranged accommodation in a nearby hotel. A workshop may also offer rental
BackJacks (meditation floor seats), different meal options, or pickups from
a railway station. Actual facilities, prices and supplies vary by venue and
Event; none of the illustrative figures below are operational data.

| Example | Capacity unit | Example capacity | Specific allocation needed? |
|---|---|---:|---|
| Single room | Room or occupied bed (single occupancy) | 3 rooms | Room, if offered as concrete inventory |
| Twin room | Bed, or exclusively booked room | 6 rooms / 12 beds | Yes, for concrete room assignment |
| Three-, four-, five-bed rooms | Bed | 2 three-, 2 four-, 1 five-bed rooms | Yes |
| Dormitory | Bed | 20 | Optional; resource pool may suffice |
| Tent pitch | Tent/pitch, not necessarily person | 8 | Only if pitches are individually identified |
| Caravan/motorhome pitch | Vehicle/pitch | 4 | Optional; common or distinct pools according to site |
| Hotel/self-arranged lodging | External, no organizer-managed inventory | Not tracked | No; do not imply a hotel reservation |
| BackJack rental | Item | 25 | Usually no serial-number assignment |
| Vegetarian meals | Meal per person and service period | Demand count, if supply is not constrained | No |
| Special dietary requirement | Requirement for kitchen planning | Demand count or review by kitchen | Usually no; not a promise of availability |
| Railway-station pickup | Passenger seat on a specific trip | 4 per departure | Yes if several trips exist |

Resources may be objects, spaces, limited services, or time-specific seats.
An unconstrained request records demand; it is not an unlimited guarantee.
An external option does not imply the organizer controls capacity.

## 2. Domain model (proposed)

| Concept | Meaning |
|---|---|
| Resource Type | Stable category and allowed unit/constraints, e.g. BackJack or accommodation |
| Resource Offering | Event-specific option available to participants; references a pool (if applicable), eligible intervals and optional pricing option |
| Resource Pool | Authoritative capacity of an interchangeable supply, scoped to the Event or explicitly shared across Events |
| Resource Unit | Optional identifiable item, space or service instance with capacity, e.g. room 12 with two beds or pickup trip A with four seats |
| Resource Request | Participant's requested offering, quantity, interval and permitted preferences, linked to a Registration |
| Resource Reservation | Confirmed or temporary hold of capacity for a request without necessarily selecting a unit |
| Resource Allocation | Assignment of the reserved demand to a unit or service instance, or confirmation of a pooled quantity |
| Resource Constraint | Supported capacity, compatibility, eligibility or time constraint evaluated by the central service |
| Venue / Location | Facility or place relevant to offerings and service instances; detailed Venue model remains open |

The distinctions are conceptual, not a prescribed set of database tables.
Start with the minimum implementation that covers real operational needs.
A simple pooled-resource confirmation need not create redundant physical
inventory or separate user-facing workflow steps.

```mermaid
flowchart TD
    E["Event"] --> O["Resource Offering"]
    O --> P["Resource Pool"]
    P --> U["Optional Resource Units"]
    R["Registration"] --> Q["Resource Request"]
    Q --> H["Reservation of capacity"]
    H --> A["Allocation / confirmation"]
    A -. "if applicable" .-> U
    H -. "consumes capacity" .-> P
```

A Registration remains the authoritative source of the participant's
event-specific choices. Prefer existing typed domain properties for arrival,
accommodation, or dietary preferences, rather than duplicate data entry.
Resource management owns availability, reservations and assignments.
Profile defaults can be reused during registration but neither allocation
results nor event-specific answers silently change the reusable profile.

An offering can be displayed to several participants while referring to the
same underlying capacity. Do not model each alternative offer as a separate
physical supply unless that inventory is truly independent.

### 2.1 Simplified model — alternative for discussion

**Status: Discussion proposal only (2026-12-29).** This is a candidate
simplification of the model above, not an accepted domain model, database
design, implementation instruction or change to Version 1 scope. The
existing distinctions remain useful for expressing business rules. Review
the alternative with organizers before deciding which concepts need their
own persistent representation.

The starting point can be three primary domain concepts:

| Concept | Question it answers | Minimal information |
|---|---|---|
| Resource Offering | What is available for this Event? | Category, quantity unit, capacity mode, applicable period; optional pool or identifiable units and approved pricing reference |
| Resource Request | What does this participant want? | Registration reference, requested offering, quantity, interval, preferences and required conditions |
| Resource Allocation | What has been committed to this participant? | Request reference, selected offering, committed quantity and interval, commitment status; optional specific resource unit, confirmation and change history |

In this alternative, a reservation of capacity and the later assignment of
a specific resource unit are **stages of the same allocation commitment**,
not two independent capacity-consuming bookings. A reservation can exist
before a room or trip is selected only if authoritative capacity is known.
Otherwise the request stays open. Adding or changing the specific unit
updates the existing commitment; it does not reserve the quantity again.
For a pooled resource, a quantity can be confirmed without any individual
unit identifier. A request can remain unfulfilled without an allocation.

```mermaid
flowchart TD
    O["Resource Offering: what is available"] --> Q["Resource Request: what is wanted"]
    R["Registration"] --> Q
    Q --> A["Resource Allocation: what is committed"]
    A --> H["Reserve capacity"]
    H --> U["Assign specific unit, if needed"]
    U --> C["Confirm to participant"]
    H --> C
```

Examples of the same basic interaction:

| Offering | Participant request | Allocation or outcome |
|---|---|---|
| BackJack rental | One BackJack | One item reserved; no serial number needed |
| Twin room | One bed for the workshop nights | Reserve one bed; later assign room 12, optionally a bed identifier |
| Larger shared room / dormitory | One sleeping place | One place in the relevant room or pool |
| Tent or motorhome pitch | One pitch for the relevant nights | One pitch reserved; identify the pitch only if needed |
| External accommodation | Self-arranged hotel stay | Record the choice; no organizer-managed booking or capacity promise |
| Vegetarian meals | Vegetarian food | Record demand for the relevant meal periods; confirmation if appropriate |
| Special dietary requirement | A specific dietary need | Restricted requirement for kitchen review; never infer fulfillment from a quantity count |
| Railway-station pickup | One seat after a stated arrival time | Reserve a seat on a compatible scheduled trip; communicate pickup details |

#### What remains necessary

- Keep requested preferences separate from committed quantities. An open
  request or an alternative is not a reservation. Allow cancellation and
  release without losing the relevant history.
- Resource Type, Pool, Unit, Constraint and Venue remain useful supporting
  concepts or configuration references. Introduce separate entities only
  when genuine shared capacity, independently identifiable units or other
  business requirements justify them. Three primary domain concepts do
  not imply precisely three database tables.
- Capacity modes (finite, period-based, demand-only and external) must
  remain explicit. Shared inventory, exclusive room bookings, overlapping
  intervals and specific unit occupancy must be checked without double
  counting. Preserve the deterministic, atomic and concurrency-safe
  validation described in Sections 3 and 4.
- Keep hard constraints separate from preferences, and distinguish
  operational fulfillment from the participant-facing confirmation.
  Pricing, payments, eligibility, privacy and system-of-record boundaries
  remain unchanged. Preserve submitted registration choices, existing
  commitments and communications when configurations change.
- Use the bounded Event customization contract for supported offering
  properties. Do not add a new schema or custom allocation algorithm for
  each workshop; new unsupported business semantics still require review.

#### Organizer workflow

Present the common interaction as **Requests → Assign → Confirm**.
An organizer first sees outstanding requests and available capacity,
then reserves or assigns the appropriate resource manually, and finally
communicates the confirmed arrangement to the participant. Reservation
and unit assignment may happen together or on different days. For
demand-only options, the assignment step may be unnecessary.

A shared resource workspace can use a simple overview of capacities,
commitments and unassigned requests, with a more detailed room or trip
view only where necessary. Participants see their own arrangements in
the relevant section of Event Home. No optimizer, runtime AI, drag-and-drop
scheduler or separate application for each resource type is implied.

**Questions to validate:** Is this simple interaction sufficient for actual
organizer work? Which real cases require separate reservation and
assignment histories, multiple or partial commitments, or more detailed
capacity rules? Which distinctions are needed for the pilot, and which
can be deferred? Discuss these questions in the
[Workshop Resource Management Open Topic](https://hai-platform-feedback.userjot.com/feedback/p/workshop-resource-management).
No implementation or Version 1 scope change follows from this proposal
without a separate reviewed decision.

## 3. Capacity and constraints

### Capacity modes

- Finite pooled quantity: e.g. 25 BackJacks for the whole workshop.
- Finite identifiable units: e.g. six rooms with two beds each, with
  individual assignment and occupancy checks.
- Interval-based or scheduled service: e.g. capacity per night, per meal, or
  per scheduled trip. Use explicitly defined units and time intervals.
- Demand-only: record quantities for catering or organizer review without
  blocking on a numeric stock count.
- External/unmanaged: a participant organizes the service outside the
  platform; availability and fulfillment are not asserted by the platform.

For each finite pool, the available quantity for a relevant interval is
the effective capacity minus active reservations and any other valid
capacity-consuming commitments. Allocation of an already reserved place
must not decrement the pool a second time. Check both the pool and the
individual unit when a unit is assigned. Capacity reductions below existing
commitments must be detected and reconciled, never silently applied.
Do not treat open requests, alternatives or cancelled/expired holds as
confirmed capacity consumption.

Use a consistent local Event time zone; define check-in/out and service
periods including adjacent non-overlapping intervals. A room reservation
is for the requested nights, not necessarily the complete Event. A BackJack
may be reserved for the whole Event, a pickup seat for one specific trip.
An overlapping Event must not independently promise the same physical
inventory or vehicle: explicitly partition capacity or use a shared pool
with interval checks where required. Do not build a global venue inventory
system unless actual use cases justify it.

### Constraints and manual decisions

The common service validates hard rules: quantity, compatible unit size,
time overlap, duplicate booking, eligibility and authorized use. For rooms,
a bed booking consumes one place; an exclusive room booking consumes the
entire room for the interval. Do not sell the other bed in an exclusive
room. Inventory may be split into defined categories or managed with
compatible occupancy policies; never count a flexible room twice across
alternative categories.

A room requested for women only is an example of a sharing preference or
explicitly approved occupancy policy, not necessarily a fixed inventory
type. Do not infer identity or eligibility from names or undisclosed
attributes. Respect participant consent and defined community policies,
and allow organizer review when the necessary information is missing.
Accessibility, preferred roommates and similar conditions may require
manual judgment. Separate required constraints from preferences; hard
conflicts block confirmation, while unresolved preferences receive a
visible warning and explicit review. Never override a participant's
stated requirement silently.

The organizer considers interpersonal preferences, speaks to participants
when needed and decides who shares a room or which pickup makes sense.
The system may show compatible available units using simple deterministic
filtering. It need not search for an optimal assignment or recommend
roommates through AI.

## 4. Request, reservation and allocation lifecycle

```mermaid
flowchart LR
    Q["Requested"] --> H["Capacity reserved"]
    H --> A["Assigned (if unit required)"]
    A --> C["Confirmed to participant"]
    H --> C
    Q --> W["Unavailable / waitlisted"]
    W --> H
    Q --> X["Withdrawn / cancelled"]
    H --> X
    A --> X
    C --> Y["Changed / cancelled with review"]
```

Logical states can be simplified in implementation. The key distinction is
between demand, a capacity commitment and a final communicated allocation.

1. During registration the participant selects a preferred option, any
   acceptable alternatives, quantity, relevant dates/times and optional
   needs. Drafts do not reserve capacity by default. Display the difference
   between a requested preference, a reservation and a guaranteed allocation.
2. On submission apply the configured policy: collect the request for
   organizer review, or create a capacity hold/reservation when the supply
   and eligibility are known. Any temporary hold must have a defined
   expiry. Unknown capacity is not guaranteed. If unavailable, keep the
   request visible or waitlist it, without overcommitting.
3. An authorized organizer reviews requests, contacts the participant if
   necessary, confirms a suitable resource category and reserves quantity.
   Alternative choices are not independent bookings.
4. For identifiable units the organizer assigns participants to specific
   rooms, pitches or trips, immediately or closer to the Event (e.g. the
   day before). For pooled rental items or catering quantities the
   confirmation of a quantity may be sufficient.
5. The platform checks capacity and relevant constraints at every
   reservation, move and confirmation, and publishes the assignment to
   the appropriate participant when authorized.
6. Changes and cancellations release or replace capacity consistently and
   preserve history. Explicitly handle pending participant agreement,
   waitlist offers, time changes and any financial consequences. Event
   registration, payment, resource and fulfillment status are separate;
   a confirmed registration does not automatically mean every requested
   service is confirmed.

Capacity updates and assignment moves must be atomic, server-validated
and concurrency-safe, including simultaneous organizer edits and
participant bookings. Idempotent retries must not duplicate reservations.
An invalid move must leave the previous allocation intact. Do not confirm
an inconsistent allocation or automatically displace another participant.

## 5. Examples

### A. Accommodation and late room assignment

A participant requests one bed in a twin room for Friday through Sunday,
with a shared room as an acceptable alternative. The organizer sees the
request and the remaining twin-room capacity, reserves a bed while the
concrete room is undecided, and later selects room 12. Another participant
can share the room if capacity and compatibility permit; the organizer
may ask both participants first. The room assignment consumes the
previously reserved capacity, rather than issuing a new booking.

The organizer sees occupancy by room and night, unassigned reservations,
available beds and warnings. An exclusive room, a dormitory, pitches
and self-arranged lodging retain their distinct units and rules. Physical
rooms, bed numbers or pitch identifiers are optional where only pooled
capacity matters. Do not require detailed floor plans or per-bed tracking.

The participant sees their requested or confirmed accommodation, price,
room identifier and, only when authorized and appropriate, roommate
information in Event Home under Accommodation. Disagreement or a change
to another category is not silently treated as acceptance.

### B. BackJack rental

A workshop has 25 BackJacks. One participant selects rental of one item.
The organizer can see how many are requested, reserved and still available.
No individual serial numbers need to be recorded. A cancellation releases
one reservation after the relevant rules are applied. If the pool is full,
collect an outstanding request or show unavailability, rather than
promise an item.

### C. Meals and dietary requirements

The participant selects vegetarian food or specifies a dietary need.
Food choices may be simple demand-only options; if a specific meal has
limited availability, use a finite pool per meal/service period. The
kitchen receives an aggregate count and the minimum necessary information
for handling individual requirements. A health-related dietary need
is a requirement requiring appropriate review when necessary, not an
ordinary unlimited product or a guaranteed safe meal. Do not assume
that dietary restrictions are always preferences or that its fulfillment
can be validated by generic capacity arithmetic.

### D. Railway station pickups and return transport

Participants may request a pickup at a given station, provide expected
arrival date/time, optionally a train number, necessary luggage or
accessibility details and the number of seats (normally one; group seats
only under a reviewed booking policy). The organizer can see all unassigned
requests sorted by arrival time and location, then create or select a
specific pickup service instance: station, meeting point, departure time,
authorized driver/vehicle reference and available passenger seats, plus
relevant compatibility constraints. A return drop-off can be modelled
as a separate request and trip.

For example, one trip at 15:30 has four available passenger seats and
another at 17:00 has four. An organizer assigns three suitable requests
to the first trip and two to the second. The overview shows 3/4 and 2/4;
remaining seats are real only within each trip's verified availability.
Do not automatically assign a passenger to a departure before the
expected arrival or violate an approved transfer buffer, shared vehicle
capacity or known driver availability. Luggage and accessibility may
need manual confirmation. A changed/delayed arrival prompts organizer
review and potential reassignment, not autonomous rerouting.

After confirmation, the relevant participant sees the meeting point,
pickup time and approved contact details in Event Home under Travel &
Arrival. Driver/participant lists are restricted to necessary operational
roles. No live location tracking, navigation, route optimization or
community carpool matching is assumed.

## 6. Organizer and participant interfaces

Keep the common participant Event page and registration workflow. Display
available categories and prices before registration, subject to the Event's
capacity-visibility policy; present requested versus reserved versus
confirmed details, and contextual changes where the participant needs them.
Do not expose occupancy lists or other participants' details publicly.

Provide a focused resource workspace for an authorized Event organizer,
reachable from registration management. Reuse shared controls instead of
a separate comprehensive booking system for each resource type:

- filter by offering, status, date/time and participant;
- show requested quantities, reservations, assignments, unfulfilled
  requests, available capacity and relevant warnings;
- show a pool list or occupancy grid by room/interval/trip as appropriate,
  and a list of unassigned participants;
- select, move or remove an assignment, preview conflicts, confirm and
  publish (individually or through a reviewed batch);
- see personal preferences only where necessary, record manual
  clarifications and retain an audit trail;
- generate operational summaries (rooming list, rental count, kitchen
  quantities, pickup manifest) with scoped authorization and minimum
  necessary data. Avoid exporting the entire registration record by default.

Prefer a straightforward list and select controls with keyboard and touch
support. A sophisticated drag-and-drop scheduler, Gantt chart, optimizer,
or large inventory system is not needed to validate value. Organizer
tasks must be usable without AI and on ordinary devices.

## 7. Pricing, privacy and system boundaries

Resource offerings may reference approved pricing components from
[Event Pricing](specs/events/002-event-pricing.md), including per night or
quantity where already supported. The same choice and price calculation
must feed the registration and Event Home. A change to a higher/lower
priced resource or duration requires review, clear participant communication
and the appropriate payment adjustment or refund workflow; never silently
overwrite the previously recorded price. Preserve the accepted quote
and financial history. The [Payment Lifecycle](specs/payments/001-payment-lifecycle.md)
remains independent. A resource allocation is not evidence that a
payment has been verified.

Use Event- and role-scoped authorization for all reads, modifications,
exports and notifications. Restrict participant contact, dietary/health,
accessibility and roommate information by purpose and necessity; do not
publish such data in Git, public Event content or generic exports. Share
only permitted information with participants, drivers, venue or kitchen
staff. Provide retention/deletion rules consistent with other Event data.
Keep relevant administrative changes auditable, without logging sensitive
free text unnecessarily.

Existing legacy delivery rules remain unchanged; see the
[Delivery Framework](specs/integration/001-delivery-framework.md). During
migration, decide who owns resource inventory and assignment for each
Event. Do not create two independently editable systems of record.
If assignments are delivered, use explicit versioned field mappings,
reviewed scope and repeatable delivery. A failed transfer must not
reverse a stored allocation.

## 8. Bounded Event customization and AI-assisted maintenance

The proposed Event package can define offerings, stable identifiers,
localized labels, units, initial capacity/policy defaults, and references
to approved pricing/field types. Series defaults and Event overrides
follow the [customization contract](event-customization.md). Actual
inventory counts, reservations, assignment decisions, operational driver
details and participant data are application-owned, not editable as
public HTML, executable package code or Git fixtures. A live capacity
change must pass the same server-side rules as a manual assignment.

A maintainer may ask an AI tool to add a supported motorhome pitch
offering, for example, without changing unrelated code or migrating the
database once the generic feature exists. The AI edits and validates the
bounded definition; the core implements capacity checks, reservation
semantics, permissions and pricing. Unsupported service rules or
optimization capabilities require a separately reviewed core change.
Do not implement one custom algorithm per workshop or make AI a runtime
dependency.

## 9. Incremental implementation proposal (scope open)

The current Version 1 excludes accommodation planning and automatic room
assignment. The existing registration preferences and pricing/organizer
management specs remain the baseline. This concept is a candidate for
discussion with actual organizers: if manual allocation is essential to
the pilot, review an explicit scope adjustment; otherwise schedule it for
a later release such as 1.1. No scope change is made by this document.

A possible first usable increment (once approved):

1. Define configurable offerings, units, capacities and request/confirmation
   status for pooled supplies and non-capacity demands.
2. Add simple manual allocation of participants to rooms and scheduled
   pickup trips, finite capacity validation and release on cancellation.
   Start with the actual workshop's required date/time granularities and
   supported constraints rather than anticipating every scheduling scenario.
3. Show confirmed choices and allocations on the existing participant
   Event Home; offer operational lists, audit and export where needed.

Advanced automatic assignment, mathematical optimization, AI suggestions,
routing, real-time vehicle tracking, venue-wide inventory, external hotel
booking and detailed room/bed management beyond the actual need are
explicitly postponed. Do not add a generic rule language or workflow
engine speculatively. Validate with HAI organizers who currently perform
room allocation and transfer coordination manually.

### Open design questions

- Who owns each supply during legacy coexistence? Which resources need
  exact physical units, shared pools or only demand tracking?
- Which requests reserve capacity on registration submission versus after
  manual review? What are hold, waitlist and cancellation policies?
- Which accommodation sharing rules are hard constraints, and which are
  preferences? What data may be recorded and who may see it?
- Which adjustment and notification workflows are required for changes
  after confirmation and for an altered pickup time?
- Which date/time granularity, group requests and pricing modes are
  necessary for the first implementation?
- What minimum operational exports are needed by the venue, drivers and
  kitchen, and how should they be restricted?

### Proposed acceptance scenarios

- A pooled rental reserves one item; a second concurrent request cannot
  reserve the same final available item; cancellation releases capacity.
- A twin room has two overlapping bed allocations; a third fails.
  An exclusive booking blocks both beds; non-overlapping nights can be
  allocated again. Mutually exclusive offerings cannot duplicate stock.
- A participant's requested room can be reserved without a room number,
  assigned later and displayed on Event Home; assigning does not double
  count capacity. A rejected move preserves the original assignment.
- A shared dormitory, tent pitch, motorhome pitch and external lodging
  are configured without a new schema/table per offering; external lodging
  is not presented as an organizer-managed booking.
- Vegetarian and dietary needs can be counted without inventing an
  availability guarantee or exposing sensitive information to unauthorized
  people.
- Two pickup trips show seat counts, outstanding requests and arrival-time
  conflicts; the organizer can reassign safely and notify the affected
  participant without exposing other passengers' travel details.
- A revised offering or price preserves previous accepted choices and
  price history. Cancelled or changed pickup/room assignments release or
  replace capacity correctly; repeated requests or retries do not duplicate
  reservations.
- Verify authorized access, keyboard/mobile use and localization, and that
  other Events and existing workflows remain unaffected by a bounded
  customization. All behavior works without runtime AI.
