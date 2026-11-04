# Module setup, Weather evidence and printing — October 30, 2026

## Administration consistency

Weather remains one administration-menu entry, opening a page of Alerts, CoCoRaHS, River gauges and Wind settings. Ordinary monitoring pages retain observation entry, refresh and evidence actions; configuration stays in administration. A paused job for an enabled module retains its settings link, while disabled/unavailable module jobs remain hidden. Scheduled-job labels now distinguish **Paused** from an unavailable module, and the River job opens its complete provider/gauge settings page directly.

Obsolete shared-service/default forms for Weather sections, Alerts, CoCoRaHS and Utility outages return a 409 directing administrators to the current settings page. This prevents stale bookmarks/forms from writing a second set of settings or changing only one half of a monitoring/job switch. Existing authorization and CSRF checks remain. Public alert-publication settings still use their existing guarded endpoint.

Document Library administration is now available in Module administration for existing document managers and approvers who can view documents. It uses the existing authorized controller; ordinary readers gain no access. Legacy management links redirect to the administration URL while preserving supported document IDs and filters. Existing document saves, reviews and approvals retain their handlers.

### Reviewed configuration locations

| Module or plugin | Administration location / boundary |
| --- | --- |
| Weather | `agency-admin/weather`; section pages contain monitoring choices and automatic-check controls |
| River gauges | `admin/river-gauges`; per-gauge settings remain under the Weather administration routes |
| Power outages | `admin/utility-outages`; provider/county and automatic checks saved together |
| Active911 / CAD | `agency-admin/active911`; connection, mapping and rule administration retain existing permission gates |
| Maps / GIS / OHGO | Map settings, GIS imports/sync and OHGO settings remain in Module administration |
| Situation dashboards | Dashboard settings in Module administration; ordinary dashboard display retains no inline configuration forms |
| HazMat / NIOSH / ERG | HazMat and catalog administration entries; ordinary search and report-reference attachment are operational actions |
| Pager Audio | Audio Intake settings in Module administration; ordinary intake review remains operational |
| Damage assessments | Field-device administration; assessment creation/review is operational work, not module configuration |
| Documents | `admin/document-library`; content categories, controlled revisions and approval workflows retain existing permissions |
| NERIS | Agency reporting identifiers remain in the agency profile under administration; incident entry remains operational. ePCR was removed on November 4, 2026; see EPCR-REMOVAL.md. |
| Agency links | Optional module administration; cross-install exchange remains disabled |
| Help / Reports | Reader/report filters are operational controls; no new provider configuration or background job was added |

This inventory concerns setup placement and tested workflow consistency. It is not a new repository-wide security certification. Existing database ownership columns and historical records are retained.

## Complete optional forecast evidence

Forecast inclusion is still off by default. Explicit inclusion now retains the available hourly temperature, conditions summary, precipitation chance and period end time in addition to wind. The parser preserves available numeric or QuantitativeValue temperature data; display converts it to Fahrenheit. Missing values remain **Not recorded**, and a confirmed 0% chance remains 0%.

New wind snapshots identify each selected station by name and ID and include its observed temperature in Fahrenheit. Forecasts remain a separate section, preserving source endpoint, issue/retrieval times and valid times. Capture-time metadata distinguishes an older forecast, unknown issue-time freshness and a forecast whose known periods have all ended. A corrupt opted-in forecast produces an actionable validation error; observations-only capture does not depend on reading that forecast.

Existing snapshot JSON and hashes are never rewritten. Old wind-only forecast caches cannot supply fields they never stored: those fields display Not recorded. An explicit normal **Check forecast** retrieves richer data after this update; uploading or capturing evidence does not initiate a provider request. Previously saved reports retain their original information. Incident/EOC attachments and SITREP copies render the additional fields from the frozen evidence; later provider updates do not fill or change an old copy.

Provider schema reference: [NWS API documentation](https://www.weather.gov/documentation/services-web-api), including its temperature QuantitativeValue feature flag. The implementation does not enable an additional provider feature flag or polling schedule.

## Reports and printing

The common print layout adds Page N of M counters and keeps report branding together. Forecast headings and provenance stay with the first forecast row instead of being stranded on the preceding page. Forecast tables have bounded columns and readable short headers. Long HazMat evidence can flow across pages with repeating table headers, while short source-note paragraphs stay together and each distinct source appendix starts on a new page. Original chemical values and evidence hashes are unchanged.

## Local validation

- 51 forecast/parser/archive/attachment checks, including malformed caches, explicit inclusion, zero/missing values, source-data changes, incident/EOC rendering and retained SITREP revision evidence. SQLite adapts MySQL-specific syntax; this is not MySQL lock acceptance.
- 15 obsolete-form, CSRF and document-navigation checks; fixtures forbid any database access on retired setting paths.
- 34 single-agency scheduler checks; 69 module navigation checks; 71 existing HazMat evidence checks; 26 wind display checks.
- 222 single-agency setup interface checks and 502 layout/Weather/GPS regression checks at desktop, tablet and phone widths, with root/subfolder paths and external traffic blocked. Device positioning is simulated.
- 24 Letter/A4 PDFs from twelve real-template scenarios: short/long incidents and SITREPs, EOC, observed-only/forecast-only/mixed Weather, HazMat references with long context and source notes, analytics and protected photos. 1,174 extraction/margin/image/pagination checks pass. Poppler visual review covered the forecast heading/table transition, short A4 incident report, split HazMat reference and source-note appendix.
- Changed PHP syntax and Git whitespace checks pass. Generated fixtures/PDFs remain under ignored outputs directories, outside Git and the upload package.

## Installation and acceptance

This portion of the update requires replacement files only: no fresh install, schema migration, data reset, provider credential changes or module/polling activation. Preserve configuration, storage and server-only files and use the supplied update manifest. A separately bundled authentication feature may have its own documented migration requirement; do not infer it from this file-only portion.

After upload, verify the admin settings links and paused-job labels, create observation-only and explicitly forecast-included test snapshots, attach evidence to a Test record, and inspect Letter/A4 print preview or saved PDF. Real provider availability, real device GPS, hosted independent-user sessions and physical printer settings remain separate acceptance. No hosted write, migration or deployment was performed during this development pass.
