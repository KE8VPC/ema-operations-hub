# Operational Mapping 1.30.0-alpha

Agency map workspaces can now stage bounded KML and GeoJSON files, review every parsed row, and explicitly create workspace-owned snapshots from selected valid rows.

## Safety and provenance

- The uploaded source is parsed from protected temporary storage and is not publicly retained.
- The application records filename, SHA-256 hash, detected format, uploader, reviewer, timestamps, valid/error counts, per-row disposition, and resulting workspace feature.
- The same active or completed file hash cannot be silently staged twice in one workspace.
- Parsing alone never creates a map feature. An authorized collaborator must select rows and confirm the import.
- Invalid rows cannot be selected; unselected valid rows are recorded as skipped.
- Imported features are snapshots owned by the workspace and are clearly described with their source filename and abbreviated hash. They do not synchronize with the original file.
- Workspace collaboration authorization is checked for upload, review, and commit.

## Install

Upload with paths preserved, apply module migration `036_workspace_external_imports.sql`, and reactivate Operational Mapping. Confirm version `1.30.0-alpha`, zero pending migrations, and healthy status.

## Acceptance

1. Open an agency workspace with collaboration access and choose **Import KML / GeoJSON**.
2. Upload a small valid `.kml`, `.geojson`, or `.json` FeatureCollection.
3. Confirm the review screen shows source format, row names, geometry types, vertex counts, and any row errors without adding features yet.
4. Uncheck at least one valid row, select a category/color, and approve the remaining rows.
5. Confirm only selected rows appear on the workspace map and the history contains staged/completed events.
6. Attempt to upload the identical file again to the same workspace and confirm the duplicate warning.
7. With a view-only workspace account, confirm the import link is absent and direct stage/review/commit access is denied.

No milestone changelog entry is created for this intermediate phase.
