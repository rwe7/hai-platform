# ADR-0011 Analysis-first legacy transition

Status: Accepted
Date: 2026-12-28

## Context
The required legacy organizer workflows and data dependencies are not
fully verified. A transition choice without this knowledge risks disruption.

## Decision
Obtain authorized, sanitized source and schema material; analyze it statically
first. Validate an evidence-based inventory with current operators. Run only
an isolated synthetic-data instance if static inspection leaves material
uncertainty. Compare coexistence, staged migration and full replacement
against explicitly agreed acceptance and rollback criteria.

## Consequences
No permission to acquire or disclose legacy material is implied. No production
access or cutoff is authorized. The Version 1 pilot and its delivery model
remain unchanged pending a separate decision. See [migration strategy](../migration-strategy.md).
