# EMA Operations Hub 1.3.26

This milestone advances the accepted NIMS/SITREP foundation with a permission-controlled linked operational briefing. On an existing SITREP, authorized authors and reviewers can compare the current linked EOC activation, operational period, primary incident, and significant incident activity within the report period.

The briefing is deliberately read-only and visually marked as live source context. It is not included in the printable report and is never copied into a SITREP field automatically. An authorized author must evaluate, edit, and save any information that belongs in the reporting product.

## Upgrade

1. Back up the application and database.
2. Upload the update over the application root with paths preserved.
3. Apply Core migration `039_release_1_3_26.sql`.
4. Open an existing SITREP linked to an EOC activation, operational period, and incident.

## Hosted acceptance

1. Confirm Core reports version 1.3.26 with no pending Core migrations.
2. Confirm a linked SITREP displays the EOC, operational-period, and incident briefing.
3. Confirm only significant incident activity inside the SITREP reporting period appears.
4. Confirm the same briefing appears below the edit form and cannot directly modify report fields.
5. Confirm a SITREP without linked records does not show an empty briefing.
6. Confirm EOC and incident briefing sections remain hidden from accounts lacking their respective existing view permissions, and that restricted incidents and SITREPs remain unavailable without their existing server-side access.
7. Confirm printable reports contain only explicitly saved SITREP content, not the live briefing.

## Acceptance

Hosted acceptance completed on 2026-09-06. Chrome verification confirmed Core 1.3.26, a current migration ledger, linked EOC and incident briefing content, reporting-period activity filtering, and exclusion of live source context from printable reports. The operator completed the editable-draft, operational-period, unlinked-record, and access checks and approved the release.
