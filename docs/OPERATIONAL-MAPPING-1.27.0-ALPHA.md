# Operational Mapping 1.27.0-alpha

This first existing-source phase adds an authorized live-reference picker to agency map workspaces. It does not yet render references on the workspace map; that is the next phase after the authorization and lifecycle boundary is accepted.

## Install and test

Upload with paths preserved, apply module migration `035_workspace_live_references.sql`, and reactivate Operational Mapping.

1. Open an editable agency map and select **Existing map sources**.
2. Confirm only operational features already authorized for the signed-in user are offered.
3. Attach a source, refresh, and confirm it appears once in Attached references.
4. Attach it again and confirm no duplicate row is created.
5. Detach it and confirm the original operational-map feature is unchanged.
6. Confirm a view-only shared user cannot open the picker or call attach/detach actions.
7. If practical, remove the test account's access to an attached source and confirm its details become **Restricted or unavailable source**.

No milestone changelog entry is created for this intermediate phase.
