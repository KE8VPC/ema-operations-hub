# Core 1.3.34 — operational report print permissions

Status: hosted testing deferred by the operator into the next cumulative work phase (1.3.35); not accepted.

## Changes

- incidents.print controls the formatted incident report.
- eoc.print controls activation, activity-log, staffing roster and operational handoff reports.
- sitreps.print controls formatted situation reports.
- A central pre-dispatch gate protects all six direct GET report routes. Existing controller view, agency, restricted-record and lifecycle checks remain unchanged. Matching links are hidden when print permission is absent.
- Migration 047 grants these permissions only to System Administrator. Other roles must be deliberately granted the relevant permissions in Roles. Existing CSV exports are unchanged.
- These permissions do not prevent screenshots or a browser printing already-visible information. They control access to the formatted report endpoints only.

## FTP installation

1. Back up site files and database. Upload the extracted package over the application root, preserving paths. Do not upload to a different installation folder.
2. Apply Core migration 047_report_print_permissions.sql through System updates.
3. Confirm Core 1.3.34 and zero pending Core migrations. No module migration is needed for this package.
4. Under role settings, grant Print incident reports, Print EOC reports or Print situation reports only to intended roles. Default assignment is System Administrator only.

The migration adds an in-development 1.3.34 changelog entry and the previously accepted Damage Assessment 2.2.2-beta entry, without overwriting existing entries. Source/configuration/storage/recordings are not included except the explicitly changed application files.

## Hosted acceptance

For each of /incidents/report, /eoc/report, /eoc/log-report, /eoc/staffing-report, /eoc/handoff-report and /sitreps/report, use an existing accessible record ID:

1. View permission but no matching print permission: page details remain accessible, corresponding print link is absent, direct report URL returns 403.
2. Both view and print: authorized report opens in a new tab and retains content, branding and images.
3. Print without view: direct report URL is denied. Print does not grant access to other agencies or restricted records.
4. Remove print permission: a previously copied report URL is denied on the next request. Already-loaded pages cannot be retracted.
5. System Administrator retains access after migration. CSV and ordinary record workflows are unchanged.

Local checks cover route/link wiring and package hashes. No local PHP executable was available; these checks are not PHP/MySQL runtime validation. Do not mark hosted acceptance complete until the above tests pass.
