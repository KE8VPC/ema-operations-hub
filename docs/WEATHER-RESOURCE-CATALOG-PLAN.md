# Shared Weather Resource Catalog Plan

## Goal

Reduce first-use setup time by shipping verified, read-only reference catalogs with OPSHUB. Agencies select from locally available choices without needing the setup page to discover every source over the network. Agency settings, selections, observations, and report snapshots remain in MySQL and remain agency-scoped where appropriate.

This improves Weather configuration and first-use responsiveness. It does not shorten the core MySQL schema installation by itself; it removes or defers provider discovery requests from configuration screens.

## Implementation status — first catalog build

- Built `modules/weather/data/weather-resources.sqlite` from the reviewed Ohio NWS county JSON. It contains 88 county UGC records and source/version/hash metadata; it contains no agency configuration, member information, readings, incident data or credentials.
- `NwsAreaCatalog` reads this catalog read-only when the runtime has `pdo_sqlite`; it falls back to the existing JSON catalog when the extension or database is missing or unreadable. Ohio county selection still works without a network request.
- The local PHP 8.5.11 CLI does not have `pdo_sqlite`, so local runtime verification exercised the JSON fallback. SQLite structure, uniqueness, source hash, read-only access and integrity were verified with Python's standard SQLite library. The host's PHP web handler still needs acceptance before relying on the PDO reader.
- This first build establishes the catalog format and packaging exception. It does not yet include USGS gauge stations, CoCoRaHS directory records, forecast zones or wind observations. Agency selections and all retrieved/operational data remain in MySQL.

## Current repository state

- Ohio NWS alert county UGC codes already have a bundled JSON list at `modules/weather/data/nws-county-areas-oh.json`. `NwsAreaCatalog` uses it for Ohio and falls back to the NWS API for other states.
- CoCoRaHS station metadata is currently discovered from provider responses and stored in MySQL. The importer retrieves county daily XML; a prebundled nationwide station directory is not present.
- River gauges use the modern USGS Water Data OGC API. Gauge discovery is currently performed when an administrator enters a station; readings and gauge metadata are stored in MySQL.
- Wind station discovery is location-driven through NWS `/points` and its nearby-observation-station link. A fixed national list would not replace the location query reliably.
- SQLite is used by development tests, but the installer does not currently require or check the PHP `pdo_sqlite` extension.
- The Windows deploy workflow excludes `.sqlite`, `.sqlite3`, and `.db` files by design. A catalog file will not reach an installed site until packaging and deployment have an explicit, narrow exception.

## Proposed data boundary

Bundle one versioned, read-only SQLite resource catalog, initially for Ohio. It is reference metadata shared by all agencies on the installation. It must not contain credentials, agency preferences, live measurements, incident information, or report snapshots.

| Catalog data | Seed decision | Runtime behavior |
| --- | --- | --- |
| NWS alert county and zone codes | Start with the existing Ohio county list; add Ohio forecast-zone records only after validating identifiers and labels against the official NWS resource | Populate county/zone selectors locally. Preserve explicit agency choice and the current whole-state option. |
| USGS gauge locations | Build an Ohio monitoring-location index from the modern USGS API after agreeing the desired coverage/size | Search/select catalog entries locally; use live USGS requests only for measurements. Keep manual station-ID discovery as a fallback. |
| CoCoRaHS station directory | Do not package bulk provider records until their data access and redistribution terms are confirmed | If approved, bundle station identity/location metadata only and refresh it on a published cadence. Keep observations in MySQL. Until approved, retain the existing provider discovery path and its shared MySQL station cache. |
| NWS wind stations | Do not treat a static list as authoritative; stations available and nearest stations depend on the agency's location and NWS links | Keep location-based `/points` discovery. Consider a short-lived shared cache for repeated coordinates, with a refresh path, rather than a stale nationwide station snapshot. |

Every catalog release should include a manifest with catalog version, build timestamp, source URL, source retrieval date, record count, and SHA-256. Inactive/decommissioned records should be retained with a status and source timestamp rather than silently deleted where the source permits.

## Runtime and installation design

1. Keep the catalog under a tracked module data path, for example `modules/weather/data/weather-resources.sqlite`, and open it read-only. The build process—not the installer—creates and validates the catalog.
2. Do not add a MySQL migration for static reference rows. Continue writing agency selections, source-specific configuration, observations, imports, and evidence snapshots to MySQL.
3. Verify `pdo_sqlite` availability on the actual hosting PHP web runtime before making the catalog a required Weather dependency. If unavailable, either retain a generated JSON fallback from the same catalog build or defer runtime adoption; do not make clean installation fail because an optional catalog extension is missing.
4. Include the catalog in clean-install packages. For update deployment, add a path-specific exception only for the named immutable Weather catalog, with file-type/header and hash validation. Keep the generic exclusions for arbitrary SQLite databases, user databases, backups, and runtime storage intact.
5. Provide a source/version/date indicator in the Weather administration page and retain the existing live-discovery fallback when a catalog entry is absent or marked stale.
6. Do not automatically select a station, enable polling, or enable delivery merely because a catalog contains a matching record. Agencies still choose coverage and the setup continues to leave jobs disabled until explicitly enabled.

## Build and validation phases

1. **Compatibility gate:** confirm `pdo_sqlite` is available in the selected PHP handler, or implement and test the JSON fallback before packaging a SQLite-only reader.
2. **Ohio NWS catalog:** convert the existing Ohio UGC JSON source into the catalog build input and test county/zone lookups, completeness, duplicate IDs, state matching, and no-network fallback behavior.
3. **USGS Ohio index:** define the intended geographic and status coverage, fetch official monitoring-location metadata using the modern API, validate station IDs and coordinates, and measure the catalog size. Do not use the retiring WaterServices endpoint.
4. **CoCoRaHS decision:** confirm terms and an approved station-directory export. If a stable bulk source is not authorized, keep the provider-supported discovery workflow rather than scraping or redistributing it.
5. **Wind behavior:** leave station discovery location-based; only add a bounded shared cache if tests show setup latency warrants it.
6. **Packaging gate:** test clean-install ZIP contents, the Windows deploy allowlist exception, read-only opening, hash mismatch handling, and fallback behavior. Verify no runtime MySQL data or agency records enter the catalog.
7. **Acceptance:** compare setup page load behavior with network access disabled, then with the catalog missing/corrupt, and confirm the UI reports which source/fallback was used.

## Source notes and constraints

- NWS API documentation describes its endpoints as open data, with reasonable rate limits; location points provide current observation-station and zone links. Forecast grid mappings can change, so a catalog does not replace periodic validation of live links. Source: <https://www.weather.gov/documentation/services-web-api>.
- CoCoRaHS's Web API landing page says it is not currently intended for external data users and directs users seeking data access to contact CoCoRaHS. Confirm permission for any bundled bulk station directory before including it. Source: <https://webapi.cocorahs.org/>.
- USGS says WaterServices will be decommissioned on February 22, 2027, and directs users to the modernized Water Data APIs. The existing gauge client already uses the modern OGC API family. Sources: <https://www.usgs.gov/tools/usgs-water-data-apis> and <https://api.waterdata.usgs.gov/docs/ogcapi/>.

## Not part of this plan

- Moving live provider readings or historical observations from MySQL into SQLite.
- Changing agency permissions, alert coverage defaults, polling schedules, or data-retention rules.
- Bundling a nationwide CoCoRaHS export before permission and source stability are confirmed.
- Turning on external requests or scheduled jobs during clean installation.
