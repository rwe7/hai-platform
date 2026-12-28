# Ralph's personal future development ideas

Owner: Ralph Werchner. Updated: 2026-12-28.

Publicly readable personal exploration; not official project priorities,
stakeholder consultation, implementation promises or Version 1 scope.
Keep separate from the [Open Topics](../feedback/open-topics.md) and promote
ideas only after explicit review. No personal records or confidential
information belong here.


### Voluntary export of community contacts to a personal address book

- Explore whether members can save an individual contact or export a self-selected set of community connections to an iPhone or Android address book using a standard vCard (.vcf) file. This is a convenience feature, not a goal of the registration pilot.
- Export only fields that the other member has explicitly made available to this viewer for external contact sharing. Visibility within the platform alone must not imply permission to export; exclude private registration and sensitive information.
- Prefer a one-way, user-initiated export and native contact-import/merge tools. No automatic import of private phone contacts, background synchronization, or upload of address books to the platform.
- Duplicate detection and merging are open questions: a name alone is not a reliable match; email and normalized phone numbers may help when available. Any future matching must offer a review before merging or overwriting, preserve existing contact details, and avoid automatic merges.
- Consider the loss of control over exported copies: explain that later profile corrections or withdrawn sharing consent cannot automatically update or remove data in a recipient's external address book.
- Validate actual demand and mobile import behavior before specifying or implementing. No Version 1 commitment, prototype change, or new public feedback topic required at this stage.

- Explore stable vCard UID and a recognizable HAI label/category or separate
  native contact group/account, subject to client support. A client may ignore
  UID or categories; never promise replacement or delete contacts in bulk.
  Re-export updated selected fields only after preview and user confirmation;
  preserve manually edited and unrelated contacts. Consider a separate
  opt-in CardDAV-style synchronization only if demand, interoperability,
  authorization, revocation and maintenance justify it.

### Navigation to voluntarily shared addresses

Offer an explicit map/directions link for an address the viewer is authorized
to use externally, with Google Maps or another supported map provider as a
future choice. Never automatically transmit addresses to third parties or
read a user's live location. The user may save the destination and a personal
label in their map app; direct programmatic creation of named personal
favorites is not assumed. Check actual provider support and consent before
implementing. No prototype or Version 1 changes.
