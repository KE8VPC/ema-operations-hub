# Damage Assessment and Field Operations 1.2.0-beta package

This upgrade adds structured protected-photo metadata and an immutable assessment review history. Offline responders can attach a category and caption to every selected photo. Capture time and assessment coordinates accompany each photo when available. Authorized reviewers can correct photo details, choose an explicit verified severity, require corrections with notes, and see every prior review decision.

## Upgrade

1. Back up the application files and database.
2. Upload the complete `modules/damage-assessment` folder without deleting configuration, storage, recordings, or other modules.
3. Before opening Damage Assessments or Field Assessment, open System > Modules and apply `003_photo_metadata_and_review_history.sql`.
4. Confirm the module reports version `1.2.0-beta`, zero pending migrations, and healthy status.
5. Reload the field app while online so the `ema-field-v3` service-worker cache replaces the prior shell.

The migration retains all assessments, photos, device enrollments, receipts, and conflicts. It adds photo-metadata audit fields and a review-history table. Existing current review decisions are copied into the history table once when a reviewer and review timestamp are available.

## Acceptance gate

Use a non-production Test incident. Queue several categorized and captioned photos offline, reconnect, synchronize, and confirm every photo retains its metadata. Correct metadata administratively, verify an assessment with an explicitly selected severity, request a correction with notes, and confirm the complete decision timeline remains visible. Recheck protected-photo access and offline queue preservation.
