# EMA Operations Hub 1.3.23

This milestone adds Pager Audio missing-file reconciliation. It checks imported Pager Audio records against the configured source directory in bounded cursor-based batches. Missing files are marked unavailable and automatically unlinked from incidents while the incident, Pager Audio database record, source metadata, and audit history remain intact.

Apply Pager Audio plugin migration `004_missing_file_reconciliation.sql`, then reactivate Pager Audio Importer `1.3.0-beta`. No Core database migration is required.

The reconciler can be run from Pager Audio settings, Scheduled Jobs, pseudo-cron, or `php tools/reconcile-pager-audio.php`. It shares the existing Pager Audio maintenance lock so scans, retention deletion, and reconciliation cannot overlap. Pseudo-cron reconciliation is disabled by default after migration; run the manual acceptance test before enabling it from Pager Audio settings.

Acceptance must confirm that an existing source file remains playable and linked; a deliberately removed test MP3 becomes Missing and Audio unavailable; its incident link is removed without deleting the incident; the audit log records `pager_audio.source_missing`; a second run does not repeat the same missing record; scheduled-job results include checked, missing, unlinked, and error counts; an unreadable source directory fails safely without marking every record missing; and ordinary Pager Audio importing and retention remain functional.

Hosted acceptance completed successfully on 2026-09-05.

Corrective Core migration `036_release_1_3_23.sql` adds the private `ready_for_testing` changelog record so an administrator can review and approve the release notes. It does not modify Pager Audio data or behavior and preserves an existing manually created 1.3.23 changelog record.
