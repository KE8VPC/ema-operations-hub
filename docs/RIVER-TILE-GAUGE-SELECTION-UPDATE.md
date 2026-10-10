# Select gauges per dashboard tile

Extract into site root. No migration required. Requires the installed River alert monitoring update.

Both Site Administrator and agency tile add forms now include Gauges to monitor in this tile. Select one gauge for a dedicated tile, or check a chosen group. At least one selection is required when saving a river tile. Site agency scope and each viewer's permissions still apply. An agency can select only its agency's available gauges.

For existing tiles, select gauges and save. Site Administrators use the existing tile edit form. Agency dashboards have Edit monitored gauges with Save monitored gauges. An unconfigured existing tile prompts for selection and does not default to all gauges. Removing a gauge or permission never exposes other gauges in its place.

Selections are stored in existing dashboard settings. They are included in dashboard configuration handling and removed with tile or dashboard deletion. No readings, alert rules, emails or incidents are changed. Tile refresh still uses saved readings only.

Verification: PHP syntax, 27 alert/status/scope checks including selected-only filtering, empty-selection validation and unavailable gauge rejection; actual site and agency tile saves with persisted selections, refresh endpoint rendering, and both settings page render checks passed. Hosted visual acceptance remains after upload.
