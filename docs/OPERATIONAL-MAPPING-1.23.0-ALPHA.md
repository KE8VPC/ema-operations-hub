# Operational Mapping 1.23.0-alpha

This package supersedes the unaccepted 1.22 coordinate-first editor. Agency workspaces now support field-friendly point and line placement.

## Included

- Point mode places or moves a marker with one map tap/click.
- Line mode appends ordered vertices with each map tap/click.
- Undo Last and Clear controls correct field-entry mistakes.
- Use Current Location requests high-accuracy browser geolocation. It places a point or appends a line vertex and displays the browser-reported accuracy.
- Existing point and line geometry can be reopened and edited.
- The server accepts only validated Point or LineString GeoJSON, requires at least two line vertices, and limits lines to 500 vertices.
- Workspace maps render both markers and colored lines.
- View-only, collaborator, revocation, audit, and recoverable-removal boundaries from 1.21/1.22 remain enforced.

Browser geolocation requires HTTPS, device location services, and user permission. Reported accuracy is advisory and should be checked before saving operational data.

## Migration

If `033_workspace_point_features.sql` has not already been applied, apply it after upload. No additional migration is needed for line geometry because migration 033 stores validated GeoJSON and its geometry type. Expected version: `1.23.0-alpha`.

## Acceptance

1. In Point mode, tap the map, save, and confirm the marker appears at the selected location.
2. Edit the point, tap a new location, and confirm it moves.
3. In Line mode, add three or more vertices, use Undo Last, add the replacement vertex, save, and confirm the line renders.
4. Reopen the line, confirm its geometry loads, modify it, and save.
5. On an HTTPS mobile session, allow location permission and confirm Use Current Location places a point and displays reported accuracy.
6. Confirm denied location permission produces a useful message without losing other form data.
7. Confirm a view-only shared agency can see points and lines but receives no mutation controls.
8. Confirm a collaborator can edit, then revoke its share and confirm access ends immediately.

Polygon drawing and continuous GPS track recording remain deferred.
