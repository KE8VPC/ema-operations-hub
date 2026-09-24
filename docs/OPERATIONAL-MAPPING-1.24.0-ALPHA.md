# Operational Mapping 1.24.0-alpha

Agency map workspaces now have a permission-controlled printable report.

## Included

- A dedicated `mapping.workspaces.print` permission, initially assigned to System Administrator and Agency Administrator roles.
- The print route rechecks current workspace access, including active membership, sharing expiration, and revocation.
- The owning organization’s logo, report header, report footer, and contact information appear when configured.
- The map frames all authorized point and line features and uses a print-preserved drawing buffer.
- Print remains disabled until the map becomes idle, with a bounded fallback if a tile provider is slow.
- A feature legend and text index accompany the map for accessibility and poor-color printers.
- The report records a global audit event with workspace, owning organization, and feature count.
- Landscape print sizing is applied specifically to the workspace map report.

## Migration

Apply `034_workspace_print_permission.sql`. If the superseded 1.22/1.23 packages were skipped, also apply `033_workspace_point_features.sql`. Expected module version: `1.24.0-alpha`, zero pending migrations, and healthy status.

## Acceptance

1. Open an authorized workspace containing at least one point and one line.
2. Open Printable Map in a new tab and wait for Map ready.
3. Confirm the map frames every feature and the legend/index matches the screen workspace.
4. Open browser print preview and confirm landscape layout, map visibility, colors, organization logo/header, and footer.
5. Confirm a shared viewer with both workspace access and print permission can print the workspace.
6. Remove the print permission and confirm the printable route returns 403 even though the workspace remains viewable.
7. Revoke or expire a workspace share and confirm the formerly authorized account cannot print by retaining the old URL.
8. Confirm `mapping.workspace_printed` appears in the Audit log.

Browser/PDF print rendering is a hosted acceptance boundary and may differ by browser and printer driver.
