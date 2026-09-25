# Agency map sources design

## Goal

Agency map workspaces need two safe ways to reuse geography without redrawing it:

1. Attach an existing authorized application record as a live reference.
2. Import an external KML or GeoJSON file as a reviewed workspace-owned snapshot.

These paths must remain distinct because they have different ownership, authorization, update, and provenance behavior.

## Live application references

Eligible sources may include facilities, incidents, damage assessments, road closures, hydrants, search-and-rescue features, and other operational-map features already visible to the current user.

- The picker is populated only through the source record's existing server-side authorization path.
- A workspace stores the source kind and stable source identifier, not a copied unrestricted payload.
- Every workspace view, print, and export request re-authorizes the source for the current viewer.
- If authorization is lost, the source is omitted and shown only as a restricted/unavailable reference count to an authorized workspace owner. Its name, location, geometry, and other protected metadata are not leaked.
- Workspace sharing never grants access to the referenced source.
- The displayed geometry follows the current authoritative source. A later optional snapshot action must be explicit and must record why a frozen copy was required.
- The same source may be attached only once per workspace. Removal detaches the reference without deleting or modifying the source record.
- Attach, detach, unavailable-source, and restored-source state changes are auditable.

## External KML and GeoJSON snapshots

- Accept bounded `.kml`, `.geojson`, and `.json` uploads through protected storage; never execute or publicly serve an uploaded file.
- Enforce configured upload size, decompression, feature-count, coordinate, nesting, string-length, and geometry-vertex limits.
- Reject remote URLs, network links, scripts, HTML, styles with external resources, unsupported coordinate systems, malformed JSON/XML, and archive containers in the first phase.
- Stage parsed rows before mutation. Show source filename, SHA-256 hash, detected format, feature name, geometry type, vertex count, warnings, and validation errors.
- Require the user to select the destination workspace and review the rows to import. No row is imported merely because a file was uploaded.
- Imported rows become workspace-owned snapshots with new UUIDs. Preserve original source name/identifier and approved non-sensitive properties in provenance fields.
- Re-uploading the same file hash to the same workspace warns about the prior import and does not silently duplicate features.
- Imported snapshots follow workspace access and sharing because they no longer depend on a live application record. The UI must clearly label them as imported snapshots rather than authoritative live data.
- Record uploader, reviewer, import time, file hash, row count, accepted/rejected rows, and later removal in workspace and system audit history.

## Delivery sequence

1. Add the live-reference schema and authorized picker.
2. Render, print, and detach references with per-request authorization.
3. Add bounded KML staging by reusing the existing parser only after its workspace limits are independently enforced.
4. Add bounded GeoJSON staging.
5. Add explicit reviewed snapshot import, duplicate-file safeguards, and provenance display.
6. Complete hosted multi-account tests proving that workspace sharing cannot widen access to any referenced source.

No milestone changelog entry is created until the complete source/import phase passes hosted acceptance.
