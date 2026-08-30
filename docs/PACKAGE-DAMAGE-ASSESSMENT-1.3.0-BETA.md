# Damage Assessment and Field Operations 1.3.0-beta package

This upgrade adds permission-safe printable assessment reports, incident CSV export, provider-neutral coordinate handoff, and per-record recovery controls for the offline device queue. Reports include protected photos and review history. CSV downloads are incident-scoped, audited, and protected against spreadsheet-formula injection.

FTP revision `r1` generates the complete CSV in a temporary buffer before sending response headers, includes an explicit byte length and record-count header, and fails visibly if generation produces no content. This avoids empty attachment responses on hosts that do not reliably flush direct `php://output` CSV streams.

## Upgrade

1. Back up the application files and database.
2. Upload the complete `modules/damage-assessment` folder without deleting configuration, storage, uploads, recordings, or other modules.
3. Before opening Damage Assessments or Field Assessment, open System > Modules and apply `004_damage_assessment_export_permission.sql`.
4. Confirm the module reports version `1.3.0-beta`, zero pending migrations, and healthy status.
5. Reload the field app once while online so the `ema-field-v4` service-worker cache replaces the prior shell.

The migration retains all existing data and adds only the `damage_assessment.export` permission. System Administrator receives it automatically. Assign it deliberately to any other approved role.

## Acceptance gate

Use a non-production Test incident. Open an assessment report, print or save it as PDF, and confirm photos and review history appear. Export the incident CSV and verify its scope. Confirm a role without export permission cannot download it. Test coordinate copy and Open in map app on a phone. Queue an offline assessment, simulate a failed or expired-session sync, verify that the local record and photos remain, reload online when required, then retry successfully. Confirm conflicts do not retry automatically and deliberate local removal requires confirmation.
