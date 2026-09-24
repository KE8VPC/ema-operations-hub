# Operational Mapping 1.21.0-alpha

This release establishes organization-owned map workspaces before workspace drawing or feature storage is introduced.

## Included

- An agency can create and manage a workspace only for an organization it is authorized to update.
- Workspace ownership cannot be transferred after creation.
- Owners can grant another active organization either view-only or collaborate access.
- Shares can expire, be changed, or be explicitly revoked.
- Active organization membership remains required even when a workspace has been shared.
- Owners receive workspace event history, while the system audit log receives matching security events.
- System Administrators retain authorized oversight.
- Workspace-specific drawing is intentionally absent until the access boundary passes hosted multi-account acceptance.

## Migration

Apply Operational Mapping migration `032_organization_map_workspaces.sql`, then reactivate the module. Expected module version: `1.21.0-alpha`, zero pending migrations, and healthy status.

## Hosted acceptance

Accepted on the hosted test installation. Ownership, direct-ID isolation, view/collaborate sharing, expiration/revocation controls, membership enforcement, and audit history passed.

## Acceptance record

1. As a System Administrator, create a workspace owned by Agency A and confirm it appears in Agency maps.
2. As an Agency A administrator, confirm the workspace can be viewed and edited but ownership cannot be changed.
3. Confirm an unrelated Agency B account cannot discover or open the workspace by changing the URL ID.
4. Grant Agency B view-only access and confirm it can view metadata but cannot edit or manage sharing.
5. Change Agency B to collaborate access and confirm the access label changes, while owner-only controls remain hidden.
6. Set a future expiration and confirm the share is active; then revoke it and confirm Agency B immediately loses access.
7. Confirm Workspace history and the global Audit log record creation, sharing, changes, and revocation.
8. Confirm an inactive or unauthorized organization cannot be selected as workspace owner.

Workspace feature editing remains deferred to the next mapping phase.
