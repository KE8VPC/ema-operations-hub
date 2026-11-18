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
