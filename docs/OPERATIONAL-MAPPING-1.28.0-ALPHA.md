# Operational Mapping 1.28.0-alpha

Attached live references now render on agency workspace maps and printable maps. The authoritative source is queried and authorized again for the current viewer on every request; stored workspace-reference rows do not contain copied geometry or protected labels.

## Install and acceptance

Upload with paths preserved and reactivate Operational Mapping. Migration `035_workspace_live_references.sql` must already be applied from 1.27.0-alpha; there is no additional migration.

1. Attach an authorized source through **Existing map sources**.
2. Return to the workspace and confirm the referenced geometry is visible and identified as a live reference in its popup text.
3. Open the printable map and confirm the authorized reference is included in the map and legend.
4. Detach the reference and confirm it disappears from both normal and printable maps without changing the original source.
5. With a second account that can view the workspace but cannot view the source, confirm the protected reference is absent from its map payload and print output.

No milestone changelog entry is created for this intermediate phase.
