# Quick report periods

Build 2026111714 / Reports and Analytics 1.2.1 adds calendar shortcuts to the four existing report filter forms: Incident volume, Agency/unit activity, EOC activations and Damage-assessment activity.

- **Last 7 days:** today and the preceding six calendar dates.
- **Last 30 days:** today and the preceding 29 calendar dates.
- **This month:** the first of the current month through today.
- **Previous month:** its complete calendar month, including leap-day where applicable.
- **Year to date:** January 1 through today, including all 366 dates in a leap year when applicable.

All dates use the existing installation timezone. Quick buttons submit their owning form, including filter edits and the current hidden chart-style selection, and replace only the dates. They bypass browser date-field validation because those old date fields are intentionally replaced; existing server filter, permission, module, scope and record-count checks still run. Unknown or array period values return HTTP 422. Manual Run report does not submit a period value, so entered dates continue to work normally.

The generated report filter data contains the resolved start/end dates, not a rolling-period token. Print/CSV output therefore uses the dates that produced the displayed report. Refreshing a URL that explicitly includes `period` recalculates that named period for the current installation date. This does not create a saved template, frozen evidence snapshot, scheduled delivery or preference setting. No schema, permission or background-job changes are included.

Local acceptance: 106 deterministic calendar and actual-source-filter checks cover month/year rollover, leap years, DST calendar boundaries, multiple timezones, all four source filter parsers, invalid inputs, manual dates and retained filters. Eighty-four local Chrome checks cover source-specific GET submission, edited filters, chart selection, cleared date fields, manual runs without a stale period token and responsive layout. Updated EOC and Damage Assessment fixture suites verify each named period against the actual scoped source queries. Hosted acceptance is recorded separately after signed installation.

Hosted Chrome acceptance on November 17 confirmed installed build 2026111714 after verified database recovery archive 34 and site-file backup. Reports 1.2.1 is Enabled and Healthy with zero pending database updates. Damage filters edited before submission survive Last 7 days even with a cleared start date; manual October dates subsequently submit without a period token. Incident Pie and Unit Donut selections survive period changes. EOC Previous month resolves to October 1–31 in the installation timezone, retaining Exercise classification. Output links carry concrete dates rather than a rolling token. Desktop/tablet/phone checks at 1366/768/390 pixels show wrapped controls without page-wide overflow; viewport overrides were reset. No browser JavaScript errors were captured. A phone full-page screenshot timed out; phone layout checks used the rendered DOM geometry. The desktop screenshot was saved and inspected.

Live Incident and Unit reports contain an existing record; the tested EOC and Damage ranges are empty. Populated EOC/Damage totals, row ceilings, CSV contents and print pagination remain local fixture acceptance. Hosted CSV download completion, independent non-Admin sessions and physical printing were not established. No operational records or provider settings were changed.

## November 19 report filter accessibility follow-up

Incident and Unit Activity date labels now reference their form controls; Incident type, Status and Priority labels are also associated. The redundant owning/reporting agency display is removed from these filter forms, retaining the configured agency ID hidden field and existing server scope checks. Date fields use the available row width.

Local validation: PHP lint, 106 calendar/filter checks, 84 period form checks, and rendered actual PHP filter forms at 1366/768/390 pixels passed. Actual-form checks verify accessible labels, retained agency field and no page-wide overflow. This follow-up is source-only pending the next signed release; hosted acceptance has not been performed for it. Remaining provider-dependent prerelease labels are retained.

November 19 hosted follow-up: signed build 2026111901 was published and installed on ke8vpc.net/opshub with verified database recovery archive 35 and site-file backup. The public Preview feed and predecessor hop match the local signed feed; both clean-install histories match the package previous hashes. Chrome confirmed Incident filter accessible names, Monitoring + Last 7 days submission with agency scope retained, Unit date labels and Last 7 days output dates, and 1366/768/390 layouts without page-wide overflow. Viewport overrides were reset; no JavaScript errors were captured. No database updates were required. The earlier source-only status is superseded by this acceptance.

## November 19 chart-link consistency

Reports 1.2.2 gives an explicitly requested chart_style precedence over the browser's remembered style on Incident and Unit Activity reports. With no chart_style parameter, the remembered preference still applies. Invalid explicit values retain the server's Bar fallback. Selection, hidden submitted chart style and print links remain aligned; dates and source filters are preserved. No schema or authorization changes.

The original script reproduced a Pie-link/remembered-Bar mismatch. The corrected actual template scripts pass 112 local Chrome checks covering explicit styles, invalid explicit values, remembered defaults, invalid stored values, blocked storage and user changes. Existing 106 date/filter and 84 form-submission checks pass. Hosted acceptance follows signed publication.

Hosted acceptance: build 2026111902 installed November 19 through the signed updater, with verified database recovery archive 36 and site-file backup and zero database updates. Chrome confirmed Incident explicit Pie overrides remembered Bar, Unit explicit Donut overrides remembered Bar, print links match, and Incident Last 7 days retains the selected style and configured agency. Browser preferences were returned to their observed Pie/Donut values. No JavaScript errors were captured. Public signed feed, predecessor hop and immutable ZIP digest were verified. No operational records changed.
