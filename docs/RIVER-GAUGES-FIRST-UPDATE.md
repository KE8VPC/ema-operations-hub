# River gauges: first usable integration

This update replaces the River Gauge Data information placeholder with agency-owned gauges, cached USGS water-level/streamflow readings and separate manual observations. It also replaces the invalid Windows-encoded apostrophe in Agency Administration with an ASCII apostrophe. No role permissions are removed.

## Installation

Extract the update ZIP into the site root. Under System > Modules apply the River Gauge Data migration `001_river_gauges.sql`. Keep the module enabled, or activate it if required. This is a module migration, not a Core numbered migration.

Existing river_gauges.view grants remain. Grant river_gauges.manage to roles allowed to add/delete agency gauges and submit manual reports. The migration grants new management/configuration permissions to System Administrator only; it does not automatically give agencies new write access.

Open River Gauges from navigation or Home. Add a local gauge with a meaningful name and measurement reference. Alternatively enter an 8-15 digit USGS station number including leading zeros; the provider name and coordinates are looked up from the official modern API. A station may have no current readings.

Site Administrators may save a USGS api.data.gov key using the protected provider form. Anonymous access is supported at lower limits. Turn on automatic checks only when ready. The new job uses the existing scheduler and starts disabled. Hosting cron or globally enabled visitor scheduling is required. Each ten-minute run checks the five oldest-checked stations. Module deactivation pauses it.

## Manual reports

Each report records station, value, unit, actual observation time, observer, entering user, notes and entry time. Observations use the site timezone. They remain separate from provider readings. Use a consistent gauge zero/reference; different units and measurement references are not silently combined into a trend.

The recent-reading table shows up to twelve observations per gauge, with source, sensor identity, provisional/approved qualifiers and age. Older-than-two-hours labels use observation time. Missing USGS readings do not become zero. Failures retain previously saved readings. Agency membership is enforced on reading views and write/delete actions. Typed gauge deletion removes its readings and is audited.

## Boundaries and acceptance

This first implementation includes USGS station-number lookup, water level and streamflow, scheduled checks and manual reports. Geographic discovery, charts, map overlays, official NOAA flood forecasts, threshold notifications, shared gauge subscriptions and individual report correction/export are later work. USGS readings are not flood forecasts. No automatic incident creation is performed.

Local validation: PHP syntax checks; migration; source separation; missing/zero values; timezone conversion; HTML escaping; cross-agency write denial; disabled-module scheduler; live public USGS station lookup and saved observation checks. Hosted upload/migration, agency manual save, provider-key setup and scheduled acceptance still need verification.

USGS API fields and sources are documented in [USGS research](USGS-WATER-DATA-RESEARCH.md). No new third-party library is bundled.
