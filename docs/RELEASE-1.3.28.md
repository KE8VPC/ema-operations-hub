# EMA Operations Hub 1.3.28

This milestone adds an EOC Essential Elements of Information tracker. Requirements may apply to an entire activation or one operational period and carry category, status, current value, source and source time, assigned owner, sensitivity, and notes.

The linked SITREP briefing displays accessible active requirements as live context. It does not copy them into the report or printable output automatically. This is a local NIMS-aligned information-management feature, not an implementation or certification of FEMA ICS 209.

## Upgrade

1. Back up the application and database.
2. Upload the incremental package over the application root.
3. Apply Core migration `041_eoc_essential_information.sql`.
4. Open an EOC activation and test the Essential Elements of Information section.

## Hosted acceptance

1. Confirm Core 1.3.28, no pending migrations, and the EEI health check passes.
2. Add activation-wide Needed and operational-period Monitoring requirements.
3. Edit a requirement, mark it Verified, and confirm source and owner information remain visible.
4. Confirm a restricted EEI is hidden from an account without restricted-record access.
5. Link the activation and operational period to a SITREP and confirm applicable EEIs appear only in the live briefing.
6. Confirm EEIs are not automatically copied into saved or printable SITREP content.
7. Confirm an account without EOC management permission cannot add or edit an EEI.
8. Confirm creation and update audit events are recorded.

## Acceptance record

Hosted acceptance completed on 2026-09-06. Core 1.3.28 and migration 041 reported healthy with no pending Core migrations. Activation display, add/edit form behavior, retained source details, SITREP live context, printable-output separation, and `eoc.eei_created` / `eoc.eei_updated` audit events were confirmed. Restricted-record visibility, non-manager write denial, and operational-period isolation remain deferred until appropriate secondary accounts and an activation with operational periods are available.
