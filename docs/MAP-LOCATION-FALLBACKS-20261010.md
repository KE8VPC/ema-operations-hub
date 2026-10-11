# Neutral map fallback locations

Extract into existing site root. No migration. Includes the previous GIS script-cache fix.

Workspace viewing, printed workspace maps and feature editing now share a validated initial-location helper. A valid workspace latitude/longitude pair takes priority, then configured site map coordinates, then a neutral [0,0] overview at zoom 1. Saved feature bounds continue to fit the map through the existing rendering logic. Road closure entry prioritizes its actual starting coordinates, then configured map center, then neutral overview. Removed the local State Route 198 placeholder.

No coordinates, agency records, GIS providers, basemap settings or stored geometries are written. Existing workspace location settings are preserved. This introduces no new agency-wide coordinate settings: agency-owned workspace settings provide the current agency override.

Validation: 21 coordinate precedence, range/finite validation, zero-coordinate and real display-settings integration checks passed. Five PHP files linted. Hosted workspace, road-closure and print rendering remain pending after upload.

GIS script cache correction is included: overlay and review asset URLs derive a version from their file contents. After upload, reload GIS reference and select a layer; source attribution should use the configured provider host, not a fixed county name.

Remaining installation review: old OHGO bounds and migration-derived GIS source defaults. Historical migrations and existing settings remain untouched in this pass; a future install-default change must avoid clearing intentional user configuration.
