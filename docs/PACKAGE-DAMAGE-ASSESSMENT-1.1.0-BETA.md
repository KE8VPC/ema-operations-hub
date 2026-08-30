# Damage Assessment and Field Operations 1.1.0-beta package

This is an upgrade of the optional Damage Assessment module for Core 1.3.4 or later. It adds a mobile-first field layout, recoverable assessment deletion and restoration, and configurable field-device authorization durations with renewal.

FTP testing revision 2 also accepts raw mobile GPS precision, normalizes coordinates and accuracy when queued, and returns an actionable JSON response when a reconnect uses an expired form session.

FTP testing revision 3 adds a mobile photo tray so repeated camera or gallery selections accumulate on the same offline assessment, with count, total size, and individual removal before queueing.

FTP testing revision 4 uses the assessment address as its visible name in desktop and mobile lists and on the assessment detail page. Location description and the short assessment UUID remain safe fallbacks; the UUID remains visible as a technical reference.

## Upgrade

1. Back up the application files and database.
2. Upload the complete `modules/damage-assessment` folder without deleting configuration, storage, recordings, or other modules.
3. Open System > Modules and apply `002_recoverable_deletion_and_device_duration.sql`.
4. Confirm the module reports version `1.1.0-beta` and remains enabled.
5. Review role assignments for `damage_assessment.delete` and `damage_assessment.restore`. The migration grants both to System Administrator only; other roles receive neither automatically.
6. Reload the field app while online once so the `ema-field-v2` service-worker cache replaces the prior shell.

The migration retains all existing assessments, photos, device enrollments, receipts, and conflict records. Its initial authorization policy preserves the prior 24-hour default and 168-hour maximum unless those settings already exist.

## Acceptance gate

Before production use, complete the expanded acceptance checklist in `docs/DAMAGE-ASSESSMENT-FIELD-OPERATIONS.md`. In particular, confirm deleted-record isolation, authorized restoration, renewal limits, revoked-device rejection, mobile capture on representative agency devices, and offline queue survival through reconnect and page reload.
