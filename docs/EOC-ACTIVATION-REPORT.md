# EOC activation report

## November 30 hosted populated report acceptance

Chrome completed the November 1–30 CSV download with the labeled Test activation EOC-2026-0001. Local inspection of the downloaded file confirmed its identifier, Unicode name, Exercise level, Deactivated status, Test classification, original timestamp, empty missing deactivation/duration and America/New_York timezone. The populated printable page retained the same facts, date range, branding and explicit unavailable duration. This closes hosted CSV receipt and populated printable screen-view checks, not physical printing or native print pagination. No activation was edited. Screenshot: ignored `outputs/gpims-checkout-20261130/eoc-register.jpg`.

Reports and Analytics 1.1.0 adds a read-only activation register under Reports > EOC activations. EOC Coordination must be enabled and available to the account. The user needs `reports.run_organization` and `eoc.view`; printable output independently requires `reports.print`, and CSV requires `reports.export`. Disabling either module blocks direct report routes. Existing configured-agency and EOC membership scope applies before filtering and limiting records. A retired foreign-agency parameter cannot change reporting ownership.

## Included scope

- Activation number/name, recorded activation level, current status, classification, activation/deactivation timestamps and valid recorded duration.
- Inclusive start/end dates, limited to 366 days, with current-status and classification filters. The default period is the last 30 calendar dates. All classifications, including Exercise/Training/Test, are included unless filtered.
- Current status totals, including a separate warning/count for unrecognized legacy statuses. Status is not reconstructed as of the selected end date.
- Valid deactivated-duration average with its sample and missing/invalid count. Active/monitoring duration is not estimated. Missing, reversed or invalid timestamp pairs do not become zero; a genuine recorded zero is valid. Duration interprets the existing local timestamps in the installation timezone; it does not recover missing original offsets or clock corrections.
- The period selects records whose activation **started** within it. Earlier activations still in progress are outside this register. End timestamps can extend past the selected end date; durations describe the recorded full activation, not clipped hours inside the filter window.
- Screen, printable register and formula-safe UTF-8 CSV use the same scoped dataset. Printed headings repeat across pages; long names wrap and rows stay together. Configured-agency branding is retained even when no rows match. CSV includes the installation timezone and leaves unavailable durations blank.

The report reads current source records rather than creating an immutable evidence snapshot. It excludes voided activations, staffing, private logs, situation narratives, resource details and public-status publication. It performs no provider call or operational mutation. Print/export add audit metadata containing count and filters, without storing the full report body. A 10,000-row ceiling rejects oversized reports rather than silently truncating totals or exports. Independent detail routes still recheck their access when an activation link is opened.

## Installation and compatibility

Build 2026111711 includes the new report, routes, help instructions and optional-source health check. No new permission or database migration is needed; existing EOC activation storage is reused. Reports stays available for its other workflows when EOC is disabled, and the EOC report entry is hidden. Reports health checks the EOC activation table only when that source is available. The application distribution remains Preview.

## Local acceptance

- 53 actual-query/controller checks passed in SQLite and 56 against disposable native MySQL 8.4. Identity and module adapters are used; actual AgencyScope and SingleAgencyMode enforce configured ownership. Coverage includes revoked membership, administrator scope, module/permission rejection, date boundaries, leap-year range validation, malformed/array/null-byte inputs, filters, escaped titles, empty results, legitimate zero/missing/reversed durations, unknown statuses, print audit, real controller CSV serialization/formula protection, the row ceiling and optional-source health diagnosis.
- 35 local Chrome checks passed at desktop, tablet and phone widths and generated populated Letter/A4 PDFs using the actual shared print layout. All 52 fictional rows were retained in each nine-page stress report. Continuation headings and page bounds were checked, and the first Letter and final A4 pages were visually inspected. These fixtures deliberately use long names; they do not establish physical-printer acceptance.
- Existing incident/unit timing and scope tests passed 25 checks each in SQLite and native MySQL. Optional reporting module checks passed 126, CSV wrapper/serialization checks passed 350, and 12 incident-print cases passed through the real module renderer/layout.

Hosted empty/filtered report, print view, output links, health and responsive acceptance will be recorded separately after installation. Local populated data is fictional and never uploaded. Separate-user sessions, physical printing and operational acceptance remain distinct from these fixture results. The generic About page reporting description remains accurate; no dependency/license/provider fact changed.

## Summary-card follow-up

Hosted screenshot review of build 2026111711 exposed a missing column-closing tag: summary cards nested instead of remaining siblings and stretched vertically. Build 2026111712 corrects that one template tag. The browser suite now asserts four independent bounded cards, one desktop row and two tablet/phone rows, in addition to overflow and report-content checks. All 35 browser checks and the 53 SQLite controller checks pass; populated Letter/A4 output still retains all 52 rows. No calculation, permission, query or schema changes are part of this correction.

Build 2026111711 installed through the signed updater with verified database recovery archive 31 and full-site backup. The live Admin session opened the report, retained Deactivated/Exercise filters and produced the matching branded empty print view. Reports 1.1.0 is Healthy with zero pending database updates. CSV browser capture timed out; download-history inspection was blocked by browser policy and was not bypassed. Actual CSV generation is verified locally, but hosted download completion is not claimed. Final hosted visual acceptance of the corrected summary cards follows installation of 2026111712.

## Corrected hosted acceptance - November 17, 2026

Chrome installed build 2026111712 through the signed updater. It reported verified database recovery archive 32 and full-site backup, verified file hashes/sign-in health, and zero database updates. Actual hosted geometry confirms four separate 91-pixel-high cards on one row at 1366 pixels, two rows of 88-pixel cards at 768 pixels, and two rows of 86-pixel cards at 390 pixels. There is no page-wide horizontal overflow. The screenshot was visually reviewed after correction, and the temporary viewport override was reset. The report remains open as the browser deliverable.

The live site has no matching activation rows in the tested period. The hosted filter/empty-state/branded-print checks therefore do not establish populated hosted-data acceptance. Populated calculations, row retention and CSV remain covered by the separate fictional native MySQL/SQLite and print fixtures. Hosted download receipt could not be captured; browser policy blocked download-history inspection, and no alternate surface or filesystem workaround was used. No hosted activation, private log, staffing record or provider setting was created or modified.
