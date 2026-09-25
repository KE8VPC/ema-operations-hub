# Operational Mapping 1.29.0-alpha

This intermediate update adds the bounded GeoJSON parser used by the upcoming agency-workspace external-source staging workflow. It does not yet expose an upload or database-write action.

## Import boundary

- Accepts RFC 7946 `FeatureCollection` documents only.
- Accepts Point, LineString, and Polygon geometry only.
- Rejects coordinate-reference overrides and per-feature bounding boxes.
- Limits a file to 5 MB, 2,000 features, 20,000 coordinates, and 50 properties per feature.
- Reuses the operational-map geometry validator before returning a row.
- Retains scalar properties only; nested property payloads are discarded.
- Returns invalid feature rows as review errors rather than treating them as approved workspace data.

## Install and verification

Upload the package with paths preserved and reactivate Operational Mapping. There is no database migration and no new administrator page in this parser-only phase. Confirm **Operational Mapping 1.29.0-alpha**, zero pending migrations, and a healthy module status.

The next phase will connect this parser to a staged review workflow. No uploaded feature will become workspace data until an authorized user explicitly reviews and confirms it.

No milestone changelog entry is created for this intermediate phase.
