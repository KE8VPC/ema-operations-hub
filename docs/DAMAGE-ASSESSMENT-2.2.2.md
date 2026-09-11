# Damage Assessment 2.2.2-beta — role-based report printing

Core remains 1.3.33. This is the first scoped print-permission update; incident, EOC and SITREP print permissions remain future work.

The formatted assessment report requires both damage_assessment.view and damage_assessment.print, plus the existing incident access and deleted-assessment checks. The button requires print permission. CSV permissions are unchanged. Browser printing/screenshots of already visible content cannot be prevented by this permission.

## FTP installation

1. Back up files and database. Deactivate Damage Assessment.
2. Upload package contents over the application root with paths preserved.
3. Apply module migration 007_print_permission.sql, then reactivate.
4. Confirm version 2.2.2-beta and zero pending migrations.

The permission defaults to the system-admin role only. Deliberately grant Print damage assessments to other roles as needed. Migration 007 also adds the accepted 2.2.1 changelog entry without overwriting an existing entry. No historical migrations were changed.

## Accepted 2026-09-10

Operator confirmed the update was uploaded and hosted acceptance passed. The checklist below records the accepted test scope; this release was not independently browser-retested by the assistant.

- Viewer without print: no Printable report button; a direct report URL returns 403. Normal assessment detail/photo access remains available.
- Account with view and print: accessible report opens in a new tab and retains agency branding/photos.
- Print without view: report denied. Foreign or restricted incident access remains denied even with print permission.
- Removing print permission denies a previously copied report URL on the next request.
- System Administrator can still print after migration; CSV access is unchanged.

Local static tests and package source-hash verification are not PHP/MySQL hosted acceptance. No local PHP runtime was available.
