# Viewport county GIS overlays

Operational Mapping 1.8.0-alpha removes the original whole-snapshot preview ceiling. An approved county GIS snapshot is queried from the application's own database for only the geographic area currently visible on the map.

## Behavior

- Map viewers never contact the county GIS service. Only an administrator-approved local snapshot is displayed.
- Panning or zooming reloads the visible area after a short delay.
- Each response is limited to 1,500 features and 5 MiB. If that limit is reached, the map asks the operator to zoom in.
- The full approved snapshot bounds remain available for **Zoom to overlay**.
- The first successful selection of a layer automatically fits the map to the approved snapshot boundary. Panning, zooming, and automatic viewport reloads do not repeatedly reset the operator's chosen view. Turning the overlay off and selecting it again starts a new initial fit.
- Selecting an imported feature shows its approved layer name, source record ID, snapshot ID, and county attribution. No additional county attributes are exposed.
- Server-side `mapping.view` permission checks still apply to every request.

## Existing snapshots

Migration `008_viewport_gis_index.sql` adds local geometry-bound columns. New imports populate them automatically. Existing review or approved snapshots show **Build 500 map indexes** under **System > GIS imports**. Run that action until the snapshot reports **Map index ready**. This process reads only data already stored by the application and does not contact the county service.

## Acceptance checklist

1. Apply the module migration and reactivate Operational Mapping.
2. Build the map index for an existing approved snapshot until no rows remain.
3. Open the Operational Map and select the approved county GIS layer.
4. Pan and zoom; confirm the visible features update without a full page reload.
5. Confirm **Zoom to overlay** frames the full approved snapshot.
6. At a dense zoom level, confirm the display-limit message appears and zooming in reduces the result.
7. Confirm an account without `mapping.view` cannot retrieve the data URL directly.

This is a scalable host-local overlay, not a downloadable offline basemap. County connectivity, source reuse authorization, and live hosted performance remain separate acceptance items.
