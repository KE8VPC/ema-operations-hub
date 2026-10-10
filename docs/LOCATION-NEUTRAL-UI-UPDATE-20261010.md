# Location-neutral GIS and weather text

Extract into the existing site root. No migration.

GIS discovery and specific-layer inputs now use neutral instructions. Removed the Current county layer examples section and its unused hardcoded catalog. Existing configured sources, saved URLs, imported snapshots, label overrides and approvals are untouched.

Overlay status and MapLibre source attribution now use the configured source host already returned by the protected GIS endpoint. The source attribution is escaped for map HTML. Changing the provider on the same selected layer refreshes the map source attribution. An actual Auglaize-sourced layer will still correctly show its provider host. Overlay-off text no longer names a county.

The weather custom-code placeholder no longer suggests OHC011. Official Ohio county/zone choices, saved monitored areas, regional provider names and legal references remain. GIS review initializes to a neutral overview then fits the layer bounds already returned by the review endpoint.

Validation: four PHP syntax checks and two JavaScript syntax checks passed; existing overlay behavior tests passed, expanded to check configured attribution and escaping/provider replacement. Seventeen GIS discovery, batch and backup checks passed. These are local/mock checks, not hosted map rendering acceptance.

Remaining audit work: workspace and road-closure coordinate fallbacks, local OHGO installation bounds, and migration-derived source defaults. Historical migrations and current saved settings were not rewritten by this UI update. See LOCATION-NEUTRALITY-AUDIT-20261010.md for the broader audit.
