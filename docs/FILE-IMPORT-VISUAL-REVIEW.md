# Visual review of staged map files

Operational Mapping 1.34.3-alpha, built October 7, 2026. Hosted acceptance pending. No database migration or provider-import changes.

Staged KML imports and agency-workspace KML/GeoJSON imports now show a map before approval. Click a point, line or polygon to highlight it and inspect the corresponding imported fields. Use Find a feature when its source name is unclear. Choose primary/secondary imported fields in the existing form or enter a manual name for the selected feature. The map card and preview names update immediately. Switching features retains each row's manual values in the same form.

Go to this row takes you to the existing review-table controls, where missing values can be added as reviewer-supplied data. Those additions appear in the selected map-card preview and are saved through the existing approval path. Original imported properties and geometry remain unchanged. Clear a manual name to return to the selected source field. Unchecked features stay visible in gray and show that they will be skipped. Use the existing approval action to save/publish selected rows; the preview has no independent save action.

Facility-point imports display their original names and locations; manual layer-label controls are unavailable for that destination. Their existing facility ownership/type controls remain in the table.

Preview geometry is embedded only in the already authorized staged-review page. Existing import/workspace access checks, CSRF, server-side validation and approval permissions are retained. No new read or mutation endpoint is introduced. Inline JSON and popup/field text are escaped. A preview includes at most 500 valid features and a six MiB serialized-data budget; omitted rows are clearly counted and remain in the full review table. Invalid geometry is excluded from preview rather than preventing table review.

MapLibre renders the shapes. OpenStreetMap supplies the background with attribution, and OpenFreeMap supplies label fonts. External background/font failures do not remove the existing table or authorize publishing. This review does not edit active county GIS snapshots or change running county import jobs.

## Upload and check

Upload package contents into the existing site root. No migration is required. Stage a small authorized KML or GeoJSON in an agency map workspace (or a KML through site map imports). Click a boundary, change its manual name, switch rows and return, add a missing field, then verify the preview. Uncheck an unwanted row and approve using the existing workflow. Reopen the workspace and compare the saved popup/description and original import provenance. Check with a collaborator and a viewer to confirm existing permissions still apply.

Local validation covers both review templates, bounded/safe embedded data, real MapLibre polygon clicks/highlights, imported/manual/extra-field previews, retained edits, row navigation, unchecked state, escaped malicious text, and 390-pixel layout. Basemap/provider availability and hosted approval/database behavior remain to verify. Existing label/provenance tests passed; no approval or data-model code was changed.
