# Payment Lifecycle

## Goal

Track the financial state of a Registration from the participant's and
the organizer's perspective.

The payment workflow should be transparent, easy to understand and
independent of the payment provider.

## Scope

This specification describes the lifecycle of a Payment.

Payment methods and payment providers are outside the scope of this
document.

## Relationship to Registration

Each Registration may have one associated Payment.

The Registration references the Payment status but does not manage the
payment workflow.

## Payment Statuses

### Not Required

No payment is required.

### Pending

Payment is expected but has not yet been initiated.

### Requested

Payment instructions have been sent to the participant.

### Paid

The participant indicates that payment has been made.

The platform may record supporting information such as payment date or
reference.

### Verified

The organizer or an external integration has confirmed receipt of the
payment.

### Refunded

The payment has been refunded, either fully or partially.

### Cancelled

The payment is no longer required because the Registration was cancelled
or another arrangement was made.

## Status Changes

Typical lifecycle:

Not Required

or

Pending

↓

Requested

↓

Paid

↓

Verified

↓

Refunded

or

↓

Cancelled

## Visibility

Participants should always be able to see the current payment status.

Organizers should be able to search and filter registrations by payment
status.

## Future Extensions

Possible future extensions include:

- online payment providers
- partial payments
- installment payments
- automatic payment verification
- invoices
- credit notes
- sponsorships