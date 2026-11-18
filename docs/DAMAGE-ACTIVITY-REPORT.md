# Damage-assessment activity report

Reports and Analytics 1.2.0 adds **Reports > Damage-assessment activity**, included in signed build 2026111713. It is a read-only current-state register and aggregate summary using existing assessment storage. No migration, new permission, provider connection or scheduled job is added.

## Access and scope

Reports, Incidents and Damage Assessment must be enabled and available to the account. Running needs `reports.run_organization` and `damage_assessment.view`. Printing additionally needs **both** `reports.print` and `damage_assessment.print`; CSV additionally needs **both** `reports.export` and `damage_assessment.export`. These checks apply to direct controller routes as well as buttons. Existing incident scope and restricted-record checks run before matching/limiting. Both the incident owner and assessment owner must remain within the configured agency; legacy cross-owner records are not silently reassigned or included.

Voided incidents and deleted assessments are excluded even for administrators. Revoked memberships deny the underlying records. Administrators remain limited to the configured agency. Disabling a source hides the Reports entry and blocks direct report routines; other report sources remain independent. Reports health checks the assessment table only when its module is available.

## Included data and meanings

- Assessment UUID, accessible incident name/number/classification, server creation time, current workflow status, assessment type, initial severity and current locally verified severity.
- Inclusive creation-date range, limited to 366 days; current status, assessment type and incident-classification filters. The default is the last 30 calendar dates. Creation dates use the server record, not a device-provided observation timestamp. Older assessments updated during the period are not included merely because they changed.
- Total, Verified, Submitted and Needs correction counts; complete workflow/type/initial-severity tables and a separate locally verified-severity table. All incident classifications and drafts are included unless filtered. Unrecognized legacy values remain represented rather than being assigned a known category.
- Only currently `verified` records contribute to verified-severity summaries. Retained values on draft/reviewed/correction records do not become current verified results. Missing verified severity is counted explicitly and never filled from initial severity. An explicit `undetermined` value remains distinct from missing data.
- Branded printable output and formula-safe UTF-8 CSV use the same scoped dataset. The print register repeats headings and retains full identifiers. The shared page footer carries agency footer text without a separate footer-only trailing page.

Addresses, coordinates, photos, people counts, private field/review notes, reviewer identities and assistance/insurance details are not selected or exported. Assessment links open the existing source form, which rechecks its own access. This report does not replace street sheets or individual assessment reports and does not create an immutable evidence snapshot. Status, incident classification and severity describe current saved values rather than state as of the chosen end date. Print/export add audit metadata with filters and count, not a stored report body.

The report rejects more than 10,000 accessible matching assessments instead of silently truncating counts, print or CSV. CSV leaves current verified severity blank for non-verified or missing values; its current-status column provides the workflow context. Generated output includes the installation timezone.

## Local acceptance

- 64 SQLite and 67 native disposable MySQL 8.4 checks cover actual scopes, queries, controllers, views, CSV and optional-source health, with identity/module adapters and fictional data. They exercise configured ownership on both sides of the join, restricted and revoked access, disabled modules, dual print/export permissions, hidden source values, strict/malformed filters, leap-year boundaries, verified versus initial/stale/missing severity, legacy values, literal SQL-shaped input, formula protection, audit metadata, read-only behavior and the row ceiling.
- 35 local Chrome checks cover desktop/tablet/phone widths, four independent bounded summary cards and responsive rows, empty states, escaped content, source/filter-safe output links, all 55 stress-record rows and Letter/A4 generation.
- Populated Letter (11 pages) and A4 (10 pages) checks retain all 55 fictional records and all full stress UUIDs, repeat register headings, exclude private markers and keep text within paper bounds. The last page contains record content, not just a branding footer. The first Letter and final A4 pages were visually inspected.
- Existing EOC acceptance passed 53 SQLite and 56 native MySQL checks after this change. Existing incident/unit timing and scope, module availability, CSV and individual incident-print regression results are recorded with the release checkpoint.

These are local synthetic and layout checks, not independent-user hosted, physical-device, physical-printer or provider acceptance. Hosted acceptance after signed installation is recorded separately. Browser CSV download receipt could not be captured in the preceding EOC pass and browser policy blocked download-history access; this change does not bypass those restrictions or claim a hosted CSV-download result. The About page's existing generic reports description remains accurate; no third-party dependency or provider facts change.

## Hosted acceptance - November 17, 2026

Chrome confirmed build 2026111713 installed through the signed updater, with verified database recovery archive 33, full-site backup, file/sign-in checks and zero database updates. Reports and Analytics 1.2.0 was Enabled/Healthy with zero pending migrations. The Reports entry, default empty view, retained Verified/Structure/Exercise filters, matching print/CSV link parameters and branded empty print view passed. A foreign-agency filter returned the displayed 403 rejection and an invalid calendar date returned the displayed 422 rejection. No browser JavaScript errors were recorded.

Hosted cards remain independent: 91 pixels high in one desktop row at 1366 pixels; 88-pixel cards on two tablet rows at 768; 86-pixel cards on two phone rows at 390. No page-wide horizontal overflow was present, screenshots were visually reviewed, and viewport overrides were reset. No matching assessment rows exist in the tested live period; this does not establish populated hosted-data, separate-account or physical-printer acceptance. CSV generation is verified locally; hosted download receipt remains unverified under the previously recorded browser limitations. No operational record was created or modified.
