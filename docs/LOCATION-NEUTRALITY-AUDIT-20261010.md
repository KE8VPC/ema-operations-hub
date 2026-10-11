# Location-neutrality audit — October 10, 2026

Scope: runtime PHP/JavaScript/styles, configuration, manifests, JSON catalogs and SQL migrations in app, modules, plugins, config, themes and public. Excludes installed configuration secrets, private uploads, generated packages, archived copies, third-party vendor code and development fixtures. This is a targeted text/default audit, not proof that no geographic reference exists anywhere.

## Changes to implement

- GIS imports: replace the two Auglaize URL placeholders (Find GIS layers from a URL and Specific ArcGIS layer URL) with neutral guidance. Remove Current county layer examples and its county-specific catalog examples. Do not remove user-configured GIS sources.
- GIS overlays: remove fixed Auglaize County GIS labels from JavaScript and initial view text. Use the configured source attribution already returned by GisOverlay; retain accurate attribution for actual Auglaize-sourced data.
- Map fallback centers: GIS review, workspace view, workspace editing, workspace print and road-closure forms have local longitude/latitude defaults. Prefer configured site/agency/workspace center, actual feature bounds, then a neutral overview if neither is available. Do not replace existing saved centers.
- Weather settings: OHC011 is an Auglaize-specific example. Use generic county/forecast-zone guidance instead of suggesting a local monitored area.
- Installation/migration defaults: mapping OHGO bounds are local. Migration 038 fills existing known-source URLs with Auglaize layers; it does not by itself imply fresh imports. Review these through a new forward change where needed, preserving configured installations and migration history.
- Agency/organization reporting forms: OH is a regional example/default, not an Auglaize reference. Review state defaults for deployment neutrality without removing official state identifiers or existing agency settings.

## Keep distinct

- Auglaize in Ohio county and forecast-zone catalogs is legitimate selectable reference data, not a site-wide setting.
- Official Ohio reporting/legal guidance and OHGO provider names identify genuinely regional integrations; do not disguise them as nationwide services.
- Required map/reference attribution must be accurate, derived from the selected provider.
- Historical release/acceptance notes and past migrations describe actual development history; do not erase or silently rewrite it.
- Saved agency names, incidents, sources, addresses and configuration are operational data, not hardcoded examples. No database changes made in this audit.

The current About view, Help guide and default configuration had no matches for the searched county/agency-name terms. Review all placeholder/examples as part of implementation rather than treating this search as exhaustive geographic detection.

## Matched locations

| File | Line | Matched terms |
|---|---:|---|
| modules/operational-map/migrations/016_ohgo_provider_foundation.sql | 35 | 40.55,-84.55 |
| modules/operational-map/migrations/016_ohgo_provider_foundation.sql | 36 | 40.90,-83.80 |
| modules/operational-map/migrations/038_manageable_gis_snapshot_sources.sql | 9 | Auglaize |
| modules/operational-map/migrations/038_manageable_gis_snapshot_sources.sql | 10 | Auglaize |
| modules/operational-map/migrations/038_manageable_gis_snapshot_sources.sql | 11 | Auglaize |
| modules/operational-map/migrations/038_manageable_gis_snapshot_sources.sql | 14 | auglaize |
| modules/operational-map/migrations/038_manageable_gis_snapshot_sources.sql | 15 | auglaize |
| modules/operational-map/migrations/038_manageable_gis_snapshot_sources.sql | 16 | auglaize |
| modules/operational-map/src/GisCatalog.php | 7 | Auglaize, auglaize |
| modules/operational-map/src/GisCatalog.php | 8 | Auglaize, auglaize |
| modules/operational-map/src/GisCatalog.php | 9 | Auglaize, auglaize |
| modules/operational-map/src/Controllers/OhgoController.php | 25 | 40.55,-84.55, 40.90,-83.80 |
| modules/operational-map/Views/gis-overlay.php | 9 | Auglaize |
| modules/operational-map/Views/gis.php | 7 | auglaize |
| modules/operational-map/Views/gis.php | 16 | auglaize |
| modules/operational-map/Views/road-closure-form.php | 24 | -84.2 |
| modules/operational-map/Views/workspace-feature-form.php | 3 | -84.2 |
| modules/operational-map/Views/workspace-print.php | 9 | -84.2 |
| modules/operational-map/Views/workspace-view.php | 8 | -84.2 |
| modules/weather-alerts/src/Controllers/WeatherAlertController.php | 40 | OHC011 |
| modules/weather-alerts/src/Controllers/WeatherAlertController.php | 76 | Auglaize |
| modules/weather-alerts/src/Controllers/WeatherAlertController.php | 78 | Auglaize |
| modules/weather-alerts/Views/settings.php | 4 | OHC011 |
| public/assets/gis-overlay.js | 9 | Auglaize |
| public/assets/gis-overlay.js | 12 | Auglaize |
| public/assets/gis-overlay.js | 19 | Auglaize |
| public/assets/gis-review.js | 8 | -84.2 |
