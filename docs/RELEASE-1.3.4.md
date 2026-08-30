# EMA Operations Hub 1.3.4 release and acceptance

## Purpose

This release creates a separate NERIS reporting workflow linked to, but not replacing, the operational incident. It is a Level 2 local-workflow foundation and does not claim authoritative schema validation or API compatibility.

## Included

- One NERIS report-readiness record per incident.
- Reportability and official reporting-entity ownership.
- Source system, source event, and future external incident identifiers.
- Version-labelled incident type, aid type, and location-use codes.
- Dispatch, arrival, controlled, and cleared times.
- Working actions/tactics and casualty summaries.
- Local completeness and time-order checks.
- Immutable canonical JSON snapshots with SHA-256 hashes.
- Explicit `schema_verified=false` and `submittable=false` snapshot metadata.
- Separate view, edit, validate, and future-approval permissions.

## Acceptance

1. Apply migration 014 and confirm no update remains pending.
2. Confirm System Health reports `Level 2 local workflow`.
3. Use an incident classified as Test and owned by an organization configured with a fictional test-format Entity ID.
4. Confirm a user with only view permission cannot save or validate.
5. Set Not reportable, save, and confirm no operational incident fields change.
6. Set Reportable without a reporting entity and confirm HTTP 422.
7. Select an incident participant that is not configured as a NERIS entity and confirm it is unavailable as reporting owner.
8. Save a reportable draft with an eligible reporting owner.
9. Validate with missing type code and confirm Needs information with a visible error.
10. Enter a clearly fictional test code, location, and dispatch time, then validate.
11. Confirm a snapshot is created only when local checks pass.
12. Confirm the snapshot is labelled Schema verified: No and has a 64-character SHA-256 hash.
13. Edit the report and confirm workflow resets to Draft without modifying the prior snapshot.
14. Validate again and confirm snapshot number increments.
15. Confirm Pager Audio and Active911 records do not automatically create, validate, or snapshot a NERIS report.
16. Confirm no external request, credential prompt, or transmission occurs.
17. Remove fictional test reporting data or retain it only on clearly classified Test records.

## Runtime boundary

The local environment does not provide PHP or MySQL. PHP linting, migration execution, authorization, constraints, snapshot generation, and browser behavior require target-host acceptance.

## Cleanup hotfix

The organization editor clears a NERIS identity in place instead of deleting its database row. This allows administrators to remove a fictional or retired Entity ID even when a test report references the identity, while preserving referential integrity and immutable snapshot history. No database migration is required for this controller-only correction.
