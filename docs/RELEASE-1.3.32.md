# EMA Operations Hub 1.3.32

This milestone adds EOC staffing, position, and assignment tracking for registered users and explicitly identified external personnel. Assignments may apply activation-wide or to one operational period and retain organization affiliation, local position and section terminology, status, work mode and location, contact method, check-in and release times, sensitivity, and handoff notes.

Only assigned and checked-in personnel appear in the permission-filtered live SITREP briefing. Staffing and contact data are not copied into a saved report or published on the public home page. This is a local coordination roster and not an official FEMA or ICS form.

## Upgrade

1. Back up the application and database.
2. Upload the incremental package over the application root.
3. Apply Core migration `045_eoc_staffing_assignments.sql`.
4. Open an EOC activation and test the Staffing, Positions, and Assignments section.

## Hosted acceptance

1. Confirm Core 1.3.32, no pending migrations, and the EOC staffing health check passes.
2. Add a registered user assignment and confirm its authoritative account name is used only when the user has an active membership in the selected organization.
3. Add an external-person assignment without a user account and confirm its organization and name remain visible.
4. Add activation-wide and operational-period assignments and confirm the correct scope displays.
5. Move an assignment through Assigned, Checked in, and Released; confirm automatic timestamps and retained handoff notes.
6. Confirm a release time earlier than check-in is rejected and released assignments disappear from live SITREP staffing context.
7. Confirm physical, virtual, field, and hybrid work modes and optional work locations display correctly.
8. Confirm restricted assignments are hidden from an account without restricted-record access.
9. Confirm an account without EOC management permission cannot add or edit staffing assignments.
10. Open the printable roster and confirm only staffing visible to the current account is included.
11. Confirm staffing creation, update, and migration audit events are recorded.

Hosted acceptance completed on 2026-09-06. Core 1.3.32 and migration 045 reported healthy with no pending migrations. External-person assignment creation, operational-period scope, Assigned / Checked in / Released transitions, automatic and retained timestamps, printable roster output, active-staff-only live SITREP context, printable-SITREP separation, and staffing creation/update/migration audit events passed. Registered-user membership enforcement, restricted-record visibility with a second account, non-manager write denial, invalid timestamp rejection, and all work-mode variants remain deferred to final permission and release-hardening acceptance.
