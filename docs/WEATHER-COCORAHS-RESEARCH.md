# Weather expansion: CoCoRaHS and river gauges

Research date: October 9, 2026. Planning only; no runtime changes.

## Accepted direction

Rename the user-facing Weather and Alerts module to Weather. Consolidate NWS alerts, USGS river gauges and manual river observations, then add CoCoRaHS. Preserve records, agency ownership, permissions and links through migration. Retire the separate river module only after data and disabled-module checks pass. A display-name change does not require renaming internal IDs or tables.

## Research findings

CoCoRaHS offers daily precipitation, multi-day totals, significant weather, snow, hail and condition monitoring reports. Public station information can support maps and history.
https://api.cocorahs.org/ViewData/

The new API landing page says it is not intended for external data users and directs prospective users to info@cocorahs.org. Legacy API documentation exists but does not establish approved external authentication, request limits or a stable service contract. Confirm these before automatic ingestion.
https://webapi.cocorahs.org/
https://api2.cocorahs.org/Help/Api/GET-api-DailyPrecipObs-id_units

A public export interface offers report type, output format, location and date controls. File import is an initial fallback; validate a real exported sample before defining supported formats and columns.
https://data.cocorahs.org/cocorahs/Export/ExportManager.aspx

The usage-policy body specifies Creative Commons Attribution 3.0; its footer specifies 4.0. Confirm the license applicable to the supplied dataset and show source credit on displays, exports and About.
https://www.cocorahs.org/content.aspx?page=datausagepolicy

## Proposed workflow

- Mobile-friendly Weather overview: Alerts, River gauges, Rain / snow observations.
- Agency-selected stations and areas, shared cached provider data to avoid duplicate requests.
- Read-only CoCoRaHS ingestion; no observer passwords or submission of reports.
- Preserve station IDs, coordinates, observation time and reporting period, units, trace flags, source record IDs and import time. Handle corrected reports without duplicates.
- Distinguish zero, trace and missing data. Do not distribute multi-day totals across individual days or double count overlapping reports. Volunteer observations remain distinct from official warnings.
- Precipitation bar charts and river line charts with observation ages, source credit, local times and retained provider time offsets.
- Separate manual OPSHUB observations from provider data. Do not describe daily rainfall reports as live readings.
- Each source has independent scheduling, status and refresh controls. Disabling Weather stops all its jobs and admin routines; saved data is preserved.

## Implementation sequence

1. Consolidate Weather navigation and safely migrate river module ownership.
2. Confirm CoCoRaHS external access, credentials, request frequency, formats, history and licensing.
3. Validate a real export sample; build previewed file import if automated access is unavailable.
4. Add station monitoring, charts and maps, followed by dashboard and SITREP summaries.
5. Hosted checks for agency permissions, module deactivation, provider corrections, date boundaries and mobile views.

No API access request or email was sent. Automated access remains unresolved. No upload package is required for these planning documents.
