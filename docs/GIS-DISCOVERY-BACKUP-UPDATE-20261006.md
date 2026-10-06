# GIS discovery, reusable snapshots and import review

Upload the package into the site root. No schema migration is required for an installation that already has GIS label mapping and manual overrides (module migrations 039 and 040).

In Site Admin > GIS imports and sync:

- Enter a public HTTPS ArcGIS services, folder, service or layer URL in Find GIS layers. Browse folders/services, then Use this layer to fill the source form. Discovery does not import features or authorize reuse. Record permission/reuse terms before enabling a source.
- Choose 50, 100, 250 or 500 features per batch. Default is 250 for new runs, limited by the provider's advertised maximum. Previously started runs keep their saved provider limit. The one-request-per-minute throttle and resumable cursor remain. Full snapshot limits remain 50,000 IDs / 100 MiB and total staging storage remains 500 MiB.
- Source requests now retain scalar source fields for label review. Older snapshots created with only source IDs do not acquire missing attributes retroactively; download a new run to obtain those fields.
- Completed runs have Download GeoJSON snapshot and Save backup for a fresh install. The NDJSON backup preserves source configuration, geometry, source attributes, label choices, manual labels and original completion date. Keep this downloaded file outside the website before reinstalling.
- On a fresh install, Restore a saved GIS backup uploads the NDJSON file and requires current permission/reuse terms. It creates a complete local snapshot awaiting approval, with provider polling disabled and manual refresh. An unused preconfigured matching source is reused; a source that already has runs is rejected. Review and approve before it appears on maps.
- Backup restore streams the file with integrity, inventory, geometry and storage validation. Failed restores roll back. PHP upload and execution limits still apply. Maximum backup file size is 110 MiB, with a 100 MiB feature-storage limit.

Agency map workspace KML/GeoJSON review now offers primary/secondary field selection, live label previews, manual label/detail and two additional field/value pairs per feature. Source fields and reviewer metadata remain in the stored import row. Only checked valid rows are imported. Truncated submissions fail before import rather than silently dropping values.

Validation: PHP syntax, isolated label validation, discovery/batch/backup integrity fixtures, access and rendered-form checks, and export/restore database round trip in an isolated SQLite fixture. Live county directory listing returned successfully and was parsed. Hosted PHP/MySQL restore and browser acceptance remain pending; no hosted data was modified.
