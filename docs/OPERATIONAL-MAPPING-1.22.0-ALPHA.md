# Operational Mapping 1.22.0-alpha

Agency-owned workspaces now support their first operational content: manually entered point markers.

## Included

- Owners and currently authorized collaborators can add and edit points.
- View-only shared organizations can see points but receive no editing controls.
- Points contain a name, category, description, color, latitude, and longitude.
- Point geometry is validated on the server and stored as GeoJSON.
- Removing a point is recoverable at the database level and records the responsible user and time.
- Create, update, and removal actions are written to workspace history and the system audit log.
- The workspace map frames stored points or uses its configured default view when empty.

## Migration

Apply Operational Mapping migration `033_workspace_point_features.sql`, then reactivate the module. Expected version: `1.22.0-alpha`, zero pending migrations, and healthy status.

## Acceptance

1. Add a point as the owning agency and confirm its marker, label, category, description, color, and coordinates appear.
2. Edit that point and confirm the map and table update.
3. Confirm a view-only shared agency sees the point but no Add, Edit, or Remove controls.
4. Confirm a collaborator can add and edit a point.
5. Remove a disposable point, confirm it disappears, and confirm the workspace and global audit histories record the action.
6. Revoke the collaborator share and confirm its existing login immediately loses workspace access.
7. Attempt to open or edit a point using an unrelated workspace ID and confirm access is denied.

Interactive map placement, line drawing, polygon drawing, and point restoration remain later phases.
