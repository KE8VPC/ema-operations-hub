# EMA Operations Hub 1.3.10 ready for testing

Version 1.3.10 fixes the update-notification gap discovered during the 1.3.9 FTP test. Previously, the Core migration warning appeared only on the dashboard, and pending module migrations were visible only after opening Modules.

## Upgrade

1. Back up the test-site database and application files.
2. Upload the 1.3.10 files over the application root with paths preserved.
3. Refresh any authenticated page while signed in as a System Administrator.
4. Confirm a persistent warning reports pending Core and module update counts.
5. Open **System updates** and apply pending Core migrations in order, including `020_persistent_update_notifications.sql`.
6. Open **Modules** and apply any pending module migrations. Operational Mapping 1.1.0-beta uses migration `003_geospatial_feature_import.sql`.
7. Confirm the warning and System navigation badges clear when both update types reach zero pending migrations.

Migration 020 only records the release changelog entry; it does not alter operational tables. The migration intentionally provides a pending Core update during the acceptance test so the repaired notification can be observed immediately after upload.

## Expected behavior

- System Administrators see a warning on every authenticated application page while any Core or module migration is pending.
- The warning links Core updates to **System updates** and module updates to **Modules**.
- The System navigation displays the combined pending count and separate menu counts.
- A failed update-status check produces a visible warning instead of silently reporting a current database.
- Non-administrators do not receive migration counts or update links. They retain the generic dashboard warning when a Core update blocks normal dashboard data.
- The pending Core migration list is cached only for the current request and is cleared after migrations are applied.

## Acceptance test

1. Visit Incidents, Organizations, Map, or another non-dashboard page before applying migration 020 and confirm the warning is visible.
2. Confirm the Core count includes 020 and any earlier unapplied Core migrations.
3. If Operational Mapping migration 003 is pending, confirm a separate module count and Modules link appear.
4. Apply the Core migrations and confirm only the module warning remains when applicable.
5. Apply module migration 003 and confirm the banner and navigation badges disappear.
6. Sign in as a non-administrator and confirm migration filenames, counts, and administrative links are not exposed.
7. Review System Health and confirm Core 1.3.10, zero pending updates, and healthy module status.

Hosted PHP/MySQL and browser acceptance must pass before changing the changelog status from ready for testing.
