# EMA Operations Hub 1.3.6 acceptance release

Version 1.3.6 adds delegated organization user administration without weakening the global System Administrator boundary. It upgrades the accepted 1.3.5 baseline.

## Upgrade

1. Back up application files and the database.
2. Upload the 1.3.6 upgrade with paths preserved. Do not replace `config/app.php`, `storage/`, uploads, recordings, or external audio.
3. Sign in as a System Administrator and open **System > System updates**.
4. Apply `016_delegated_user_administration.sql` once.
5. Confirm Core reports `1.3.6` and zero pending migrations.

The migration grants the built-in Agency Administrator role the new `users.manage_organization` permission and enables user-management authority only on that administrator's active primary membership. A System Administrator can change the explicit **Manage users** checkbox on any membership afterward.

## Security boundaries

- Global `users.manage` retains global user administration.
- Delegated administrators need `users.manage_organization` and an active membership with `can_manage_users=1`.
- Delegated administrators see only Operator or Viewer accounts with exactly one active membership in an authorized organization.
- System Administrator, Agency Administrator, custom/global-role, and out-of-scope multi-organization accounts are hidden and rejected server-side.
- Delegated administrators can assign only Operator or Viewer and create only one organization membership.
- Additional memberships, restricted access, incident-update authority, and user-management delegation remain global-administrator functions.
- Session revocation uses the same target-scope checks.
- Existing final-System-Administrator and self-deactivation safeguards remain in force.

## Acceptance test

Use one Test organization, one Agency Administrator, and disposable Operator/Viewer accounts.

1. As System Administrator, edit the Agency Administrator and confirm **Manage users** is checked only for the intended organization.
2. Sign in as that Agency Administrator and confirm **Organizations > Users** is available.
3. Confirm the list includes manageable Operator/Viewer accounts but excludes System Administrators, other Agency Administrators, and accounts with an outside active membership.
4. Create a Test Operator with a unique email and temporary password of at least 12 characters; require a password change.
5. Confirm the account has one primary membership, can sign in, and follows the existing 2FA policy.
6. Change the Test Operator to Viewer and confirm the change persists.
7. Revoke the Test account's sessions and confirm its active session ends.
8. Request direct edit URLs for a System Administrator and an out-of-scope user; confirm HTTP 403.
9. Alter a delegated submission to send a system role, another organization, additional memberships, restricted access, or user-management authority; confirm it is rejected or discarded server-side.
10. Sign in as System Administrator and confirm global multi-organization and role administration still works.
11. Review Audit Log entries for delegated create, save, and session-revocation actions.

Use fictional information for acceptance. Deactivate the disposable account afterward while retaining its audit history.

## Hosted acceptance record

Accepted on 2026-08-30 against the provider-neutral hosted installation at the configured `/emaops` base path.

- Core reported version 1.3.6 with zero pending database migrations.
- Migration `016_delegated_user_administration.sql` applied successfully.
- The delegated Agency Administrator saw only the authorized organization and only Operator/Viewer account controls.
- System Administrator and Agency Administrator targets were hidden and direct edit requests returned HTTP 403.
- Delegated Operator creation, conversion to Viewer, session revocation, and deactivation succeeded.
- Audit records identified delegated create, save, and session-revocation actions with organization context.
- The System Administrator retained global user and membership administration.
- Both fictional acceptance accounts were deactivated after testing while their audit history was retained.
- System Health passed the application, database, delegated-administration, HTTPS, encryption, storage, base-path, upload-limit, and enabled-module checks.

The browser automation layer timed out while attempting to inject a forged role option into the rendered form, so that one browser-level tamper submission was not executed. Server-side role, organization, membership, and target checks were verified structurally, and live direct-object authorization attempts returned HTTP 403. This limitation does not replace the requirement to retain those server-side checks in future releases.
