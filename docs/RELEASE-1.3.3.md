# EMA Operations Hub 1.3.3 release and acceptance

## Purpose

**NERIS Entity and Station Foundation** separates organizational identity, operational capability, physical location, and external reporting identity. It supports fire-only, EMS-only, combined fire/EMS, countywide, regional, government, nonprofit, utility, railroad, towing, and other assisting organizations without changing incident ownership or access rules.

This release reaches **NERIS readiness Level 1 only**. It does not submit NERIS incidents or claim certification, approval, compliance, or production API compatibility.

## Included

- Editable organization capabilities and multiple assignments with one primary capability.
- Response scope, outside-primary-jurisdiction status, and multiple facilities.
- Address, telephone, coordinates, primary-location, status, notes, and map visibility.
- Generic external reporting-entity and facility crosswalk tables.
- Optional validated 10-character NERIS Entity ID, official entity type, enrollment state, headquarters FIPS reference, and state reporting ID.
- Optional NERIS Station ID crosswalk and future synchronization state.
- Health-page Level 1 readiness check.
- Semantic version changelog ordering and retry-safe migration.

## Upgrade

1. Back up application files and database.
2. Disable scheduled and pseudo-cron imports during upload.
3. Upload the upgrade package without deleting configuration, storage, uploads, or external recordings.
4. Open **System → System updates** and apply `013_organization_facility_foundation.sql`.
5. Confirm no migration remains pending before opening organization administration.

## Acceptance

1. Confirm existing organizations, memberships, Pager Audio mappings, relationships, incidents, and shares remain present.
2. Confirm each existing organization received an initial capability.
3. Add Fire Suppression and EMS capabilities to one test organization and select one primary.
4. Save and reopen its response scope, abbreviation, outside-area setting, and notes.
5. Add two facilities, mark one primary, and confirm only one remains primary.
6. Confirm invalid or incomplete coordinate pairs are rejected.
7. Deactivate/reactivate a facility and delete an unused test facility.
8. Exercise capability add, edit, color, deactivate, reactivate, and safe deletion.
9. Confirm capability, facility, geography, and reporting identity changes do not grant incident access.
10. Confirm an invalid NERIS Entity ID is rejected and a valid 10-character alphanumeric ID is normalized to uppercase.
11. Confirm the NERIS readiness flag is refused unless the entity is enrolled and has an Entity ID.
12. Save a NERIS Station ID, reopen the facility, and confirm it remains a non-synchronized crosswalk.
13. Confirm **System health** reports `Level 1 foundation` after migration.
14. Review logs for database, uniqueness, controller, or authorization errors.

## Deferred gates

NERIS incident schemas, controlled vocabulary synchronization, report validation, OAuth credentials, API submission, retries, acknowledgements, amendments, and no-activity reporting are deliberately deferred. See `docs/NERIS-COMPATIBILITY.md`.
