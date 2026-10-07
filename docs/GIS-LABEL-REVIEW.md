# GIS map label review

Built 2026-10-06. Hosted acceptance pending.

System Administrators with mapping.import permission can open **GIS imports**, then **Preview map and edit labels** on a snapshot awaiting review or on the currently active approved snapshot.

1. Click a boundary, line or point. Its outline is highlighted and the editor identifies its source record. You may also enter a source record number and choose Find.
2. Inspect Original imported fields. The field selectors show the selected feature's value beside each available field name.
3. Choose Main name and Additional detail from imported fields, or enter a Local main name such as a township name. Local values take priority. The popup and review-map names update immediately.
4. Choose Save this feature's names. This also saves the field choices currently shown. Save field choices for this source separately when only the mapping is being changed. Unsaved local feature edits must be saved or discarded before switching features.
5. For a review candidate, return to GIS imports and approve after reviewing the remaining features. For the active approved snapshot, reload the GIS overlay on the operational map to see the correction.

Clear both local values and save to remove a correction. Original source fields and geometry are retained. Audit events record previous and new local values. A GIS backup includes saved field choices and local corrections; GeoJSON snapshot download retains original source data.

The review map's visible names help identify the area being edited. The current operational GIS overlay displays the main name and additional detail in its clicked feature popup; this update does not add permanent labels to that viewer.

Field choices are source-wide, including the active snapshot. Local corrections belong to a particular snapshot and source record. They are not automatically carried into future provider imports because source IDs can change; review them again or restore a saved backup. Only the active approved snapshot is editable; historical/rollback snapshots remain protected until made active. Geometry editing is outside this update.

If map indexes are missing, return to GIS imports and use Build map indexes before previewing. The preview loads at most 500 features and 10 MiB per request; zoom in when the visible area exceeds that limit. Geometry comes from the Hub, not a fresh county download. Map library and basemap availability are still required.

No database migration is required if the current GIS label/override tables are already installed. Upload the ZIP directly into the site root.

## Local validation

- Isolated database checks: candidate/active-state gates, offscreen/record lookup, missing indexes, coordinate validation, 500-feature cap and unchanged original geometry/data.
- Edit checks: active approved corrections, updates/removal, before/after audit metadata, invalid source/record/state and field/length validation. MySQL upsert behavior tested through an isolated SQLite adaptation; hosted MySQL save remains to verify.
- Controller denial checks include both new read endpoints for nonadministrators and missing import permission.
- Headless Chrome with real MapLibre polygons: selection, highlight, live name changes, retained edits on repeat clicks, unsaved selection protection, escaped text, combined save values and narrow mobile layout. Test basemap was isolated; hosted authentication, actual county features and remote basemap were not tested.
- Existing GIS backup round-trip checks passed.
