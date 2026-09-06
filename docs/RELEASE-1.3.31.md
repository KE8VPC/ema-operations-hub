# EMA Operations Hub 1.3.31

This milestone adds an append-only EOC Activity and Decision Log. Entries receive an activation-local sequence number and may apply to the activation or one operational period. They record occurrence time, category, summary, detail, responsible party, significance, sensitivity, and optional links to an incident, objective, or resource request.

Corrections create a new numbered entry and supersede the original without overwriting it. Significant entries within a SITREP reporting period appear as permission-filtered live briefing context; they are not silently copied into a saved or printable SITREP. The log is a local operational record and not an official FEMA form.

## Upgrade

1. Back up the application and database.
2. Upload the incremental package over the application root.
3. Apply Core migration `044_eoc_activity_decision_log.sql`.
4. Open an EOC activation and test the Activity and Decision Log section.

## Hosted acceptance

1. Confirm Core 1.3.31, no pending migrations, and the EOC activity-log health check passes.
2. Add activation-wide entries in multiple categories and confirm sequential numbering and decoded date display.
3. Add an operational-period entry and confirm the selected period remains visible.
4. Link entries to a linked incident, an objective, and a resource request; confirm foreign or unrelated record identifiers are rejected.
5. Mark an entry significant, link the activation to a SITREP whose reporting period includes it, and confirm it appears in live briefing context.
6. Confirm the live entry is not automatically copied into the saved or printable SITREP.
7. Correct an entry and confirm the original remains visible as superseded while the correction receives a new number and references the original.
8. Confirm restricted entries are hidden from an account without restricted-record access.
9. Confirm an account without EOC management permission cannot add or correct entries.
10. Open the printable activity log and export CSV; confirm only entries visible to the current account are included and spreadsheet-leading characters remain inert.
11. Confirm creation, correction, export, and migration audit events are recorded.

## Acceptance record

Hosted acceptance completed on 2026-09-06. Core 1.3.31 and migration 044 reported healthy with no pending migrations. Sequential activation-wide and operational-period entries, related incident/objective/resource context, append-only correction behavior, significant-entry SITREP context, printable-SITREP separation, printable activity-log output, CSV export, permission boundaries, and creation/correction/export/migration audit events passed.
