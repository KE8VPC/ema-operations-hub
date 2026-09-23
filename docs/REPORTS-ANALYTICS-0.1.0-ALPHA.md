# Reports and Analytics 0.1.0-alpha

This candidate introduces a read-only reporting module for incident volume and recorded response times. It does not modify operational records or connect to external services.

Hosted acceptance completed on 2026-09-23, including the permission boundaries, filters, response-time exclusions, print output, and CSV export described below.

## Included

- Reports navigation and landing page.
- Date, owning-organization, incident-type, status, and priority filters.
- Incident, open/closed, mutual-aid, and represented-organization totals.
- Volume by organization, type, status, and priority with accessible bar and table presentations.
- Dispatch/reference-to-en-route, dispatch/reference-to-arrival, on-scene, and total-duration averages.
- Visible sample and excluded/incomplete counts for every time metric.
- Incident detail table, printable output, and formula-safe CSV export.
- Separate view, organization-run, system-wide-run, print, and export permissions.
- Existing incident-sharing, organization, restricted-record, and voided-record boundaries.
- A 366-day period limit and a 10,000-row ceiling for predictable shared-host operation.

The dispatch reference is `reported_at` when present and otherwise `opened_at`. En-route, arrival, and clear timestamps come from unit narratives. Missing, negative, or out-of-order intervals are excluded rather than estimated. These reports are operational summaries, not payroll, disciplinary, compliance, or public-performance determinations.

## Installation

1. Back up the site and database.
2. Upload the package over the application root with paths preserved.
3. Open **System > Modules** and apply Reports and Analytics migration `001_reports_foundation.sql`.
4. Activate **Reports and Analytics**.
5. Confirm version `0.1.0-alpha`, zero pending migrations, and healthy status.
6. Review the new permission group. System Administrator receives every report permission; Agency Administrator receives organization reports, printing, and export; Operator receives view and organization-run permissions.

## Hosted acceptance

1. Confirm the module is healthy and Reports appears in the operational navigation.
2. Run the default 30-day report as System Administrator and compare the incident total with the accessible Incidents list for the same period.
3. Exercise organization, type, status, priority, and date filters individually and in combination.
4. Confirm an ordinary organization-scoped account cannot select or count another organization's unshared incidents or unauthorized restricted incidents.
5. Confirm open/closed and mutual-aid totals against fictional records.
6. Add fictional narrative timestamps, verify each duration, then test a missing and an out-of-order value and confirm it is counted as excluded.
7. Open printable output in a new tab and verify headings, totals, metrics, and detail rows.
8. Export CSV and confirm its row count and filters match the displayed report.
9. Confirm a role without `reports.print` cannot open the print route and a role without `reports.export` cannot open the export route.
10. Verify the Audit Log records print and export events without storing report contents.

Do not mark the module released until organization isolation and restricted-record behavior pass with a non-System-Administrator account.
