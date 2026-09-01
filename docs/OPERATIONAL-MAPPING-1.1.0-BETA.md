# Operational Mapping 1.1.0-beta

This optional-module update adds reviewed OGC KML 2.2 import, reusable operational feature layers, true organization-facility creation from point placemarks, and permission-filtered KML export. It preserves the accepted OpenFreeMap facility map and provider-neutral continuity mode.

## Supported data

- Operational feature layers: Point, LineString, Polygon, and KML MultiGeometry converted to GeoJSON geometry collections.
- Initial categories: facilities/points of interest, hydrants, tornado sirens, search areas, search tracks, hazards, road closures, resources, and other features.
- Organization facilities: Point placemarks only. Each reviewed row receives its own owning organization and facility type, so one KML can contain several fire/EMS agencies plus EMA locations.
- Optional incident linkage for feature layers. Incident-linked layers always use current incident authorization, even if a broader visibility value is submitted.
- KML export of only the facilities and operational features the current account can view.

This release does not geocode addresses, fetch KML icons, follow NetworkLinks, retain the raw uploaded KML, import KMZ/Shapefile/GeoJSON, or synchronize with Google My Maps, Active911, CAD, Emergency Networking/Tyler, or ESO.

## Security and authorization

- `mapping.view` remains required for the map.
- `mapping.import` is required to stage and approve imports. The user must also have update authority for every owning organization and manager access to any selected incident.
- `mapping.export` is required to download KML. Export calls the same server-side facility and feature visibility checks as the interactive map.
- Migration `003` initially grants the two new permissions only to System Administrator. Assign them to another role only after that role's organization and incident scope has been tested.
- Organization visibility requires active membership. Authorized visibility is limited to authenticated users who have `mapping.view`. Incident visibility requires current incident access and the restricted-incident permission where applicable.
- The parser rejects DOCTYPE and ENTITY declarations, uses non-network XML parsing, accepts only the OGC KML 2.2 namespace, and limits uploads to 5 MB, 2,000 placemarks, and 20,000 coordinates.
- The importer records the source filename, SHA-256 hash, counts, owner, status, and audit events, but does not retain the raw XML. Exact duplicate files are blocked within the same organization, incident, and destination workflow.
- Unsupported or malformed placemarks are shown as errors during review and cannot be approved. Nothing is inserted until an authorized user explicitly approves selected rows.
- Existing organization-facility duplicate checks compare the owning organization, case-insensitive name, and approximately one-meter coordinate window. A detected match stops the approval transaction without partially importing the file.

## Upgrade

1. Back up the database and application files.
2. Deactivate Operational Mapping or place the site in its normal maintenance window before replacing module files; the new code requires migration `003`.
3. Upload the complete `modules/operational-map` folder with paths preserved.
4. Open **System > Modules**, apply `003_geospatial_feature_import.sql`, and reactivate Operational Mapping.
5. Confirm version `1.1.0-beta`, zero pending module migrations, and healthy status.
6. Keep `mapping.import` and `mapping.export` limited to System Administrator for initial acceptance.
7. Open **Map**, confirm accepted facility markers still load, and then test staged import and export with non-sensitive data.

Migrations `001` and `002` are immutable and must not be edited or reapplied manually. A fresh installation applies `001`, `002`, and `003` in order.

## Supplied station/POI sample acceptance

Use the supplied `FD - EMS Stations & POI.kml` only from an authorized local copy; it is not included in the repository or release package.

1. Choose **Import KML** and **Organization facilities**.
2. Choose Auglaize County EMA as the coordinating organization and select the intended visibility.
3. Confirm the preview contains seven valid Point placemarks and no parsing errors.
4. Assign `EOC` and `EMA Office` to Auglaize County EMA with the EOC and Office facility types.
5. Assign the St. Marys Township, St. Marys, Wapakoneta, and Cridersville locations to their matching fire/EMS organizations. Review each suggested facility type before approval.
6. Approve the selected rows and confirm seven facility markers appear once. Confirm the external Google icon referenced by the source KML was not downloaded or reused.
7. Export authorized KML and open it in a separate viewer to confirm the expected authorized facilities are present.

## Hydrant, siren, and search-and-rescue acceptance

Use **Operational feature layer** for infrastructure and operational overlays. Import point hydrants or sirens with the matching category. Import search boundaries as Polygon, tracks as LineString, and mixed search content as MultiGeometry. Test organization-only and incident-linked visibility with separate accounts before using sensitive operational data.

The current beta imports one category and one visibility scope per feature-layer approval batch. Split a source file into separate reviewed imports when categories or scopes differ. Layer editing, recoverable deletion, GeoJSON/Shapefile support, styling controls, and bulk layer lifecycle management remain later milestones.

## Acceptance status

Hosted PHP/MySQL migration, module activation, health reporting, and the MySQL reserved-keyword correction passed on 2026-08-31. Role-boundary, phone layout, staged KML facility/feature approval, KML round-trip, and multi-account visibility acceptance remain required before the complete 1.1.0-beta workflow is marked accepted.
