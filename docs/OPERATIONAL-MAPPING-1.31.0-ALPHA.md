# Operational Mapping 1.31.0-alpha

This update adds provenance display and recoverable removal for workspace features, including snapshots imported through Mapping 1.30.

## Changes

- Imported elements are visibly labeled **Imported snapshot**.
- Expandable provenance shows source filename, format, original row/name, full SHA-256 hash, and approval time.
- The existing feature editor can change the current display name, category, description, geometry, and color without overwriting the original imported name recorded in provenance.
- Removing a workspace feature remains a soft removal and now explicitly explains that it can be restored.
- Authorized collaborators see up to 50 recently removed features and can restore one through a confirmation-protected, CSRF-protected POST action.
- Removal and restoration are recorded in workspace history and the system audit log.

## Install and acceptance

Upload with paths preserved and reactivate Operational Mapping. There is no new migration after `036_workspace_external_imports.sql`.

1. Open a workspace containing an imported snapshot and expand **Source provenance**.
2. Confirm the filename, original row/name, SHA-256 hash, and approval time are present.
3. Edit the imported feature display name and confirm its original provenance name remains unchanged.
4. Remove the feature, confirm it leaves the active map, then restore it from **Recently removed features**.
5. Confirm it returns to the map and workspace history records both actions.

No milestone changelog entry is created for this intermediate phase.
