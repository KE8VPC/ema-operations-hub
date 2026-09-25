# Operational Mapping 1.26.0-alpha

Agency map workspaces can now draw bounded areas in addition to points and lines. Areas can represent search sectors, hazard or evacuation boundaries, staging zones, perimeters, and other agency-defined operational geography.

## Behavior and boundaries

- Select **Area**, then tap or click at least three boundary vertices. The editor closes the boundary automatically.
- Undo removes the most recent vertex; Clear removes the draft.
- Mobile current-location capture adds the reported location as the next area vertex.
- Server validation requires one closed exterior ring containing 3 to 500 user-selected vertices. Holes and multipolygons are not accepted in this field editor.
- Existing points, lines, and areas remain visible during editing.
- Duplicate/overlap review includes boundary proximity, geometry intersections, points inside areas, and areas containing existing vertices.
- Existing workspace access, collaboration, removal, audit, and print permission boundaries remain unchanged.

## Upload and acceptance

Upload the package over the application root with paths preserved, then deactivate and reactivate Operational Mapping. There is no database migration; the existing workspace geometry column already supports the new type.

1. Confirm the module reports `1.26.0-alpha` and zero pending migrations.
2. Open an editable agency map, add an **Area**, and place at least three vertices.
3. Confirm the area closes automatically and appears on the saved workspace map.
4. Reopen the area, add and undo a vertex, then save the edit.
5. Draw an area around an existing point and confirm an overlap warning requires acknowledgement.
6. Open the printable map and confirm the area boundary appears and frames correctly.
7. Confirm a view-only shared user cannot add, edit, or remove an area.

This is an incremental alpha package and does not create a milestone changelog entry.
