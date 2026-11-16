# Configuration transfer with accounts and roles

Upload opshub-account-role-transfer-update-20261008.zip into the source site root before exporting, and into the new destination root before previewing. No database migration is needed. This extends the existing encrypted configuration export; it is not a full site/database backup or an account merge tool.

## Export

Open System, Configuration backup. Check Include users, roles and agency memberships. Enter the backup passphrase twice. Include protected connection credentials separately if provider tokens should transfer. Download and retain the encrypted .opshub file and its passphrase securely.

Account transfer includes users, active/inactive status, existing password hashes, verified-email state, password-change requirements, enrolled authenticator secrets, unused recovery-code hashes, roles and their named permissions, user role assignments, agency memberships and unit identifiers, and email notification preferences. Authenticator secrets are carried only inside the encrypted payload and re-encrypted with the destination key. Account material is independent of the provider-credentials checkbox. Sessions, pending login challenges, invitations, password-reset links, failed-login counters and operational records are not transferred.

The exporting administrator's account maps to the destination setup administrator. The destination administrator keeps its new email/login, password and authenticator. The source administrator's additional role assignments and memberships are transferred; the setup System Administrator assignment remains. Other administrators are imported as separate accounts according to their source roles. No plaintext passwords are needed or exported.

## Restore

Use a fresh installation with one setup administrator, one setup agency, no operational records and scheduled jobs off. Restore before creating any additional accounts. The setup administrator can sign in and enroll a passkey before previewing the backup. The destination passkeys and sign-in attempt records are preserved. Preview the file before confirming RESTORE. Agency IDs, user IDs and role IDs are remapped. Permissions are matched by their stable names. Older backups may contain retired permissions, including ePCR. Restore skips those grants and still requires every active permission. Incompatible storage, duplicate user emails and conflicting built-in/custom role identities block restore.

Accounts cannot be added retrospectively to an older configuration-only file. Re-export from the retained original site with Include users checked. Do not clear the current test site merely to try this update; preserve it and use a separate fresh test installation for acceptance. Restoration into an already configured/populated site remains blocked.

New configuration backups include river gauge stations and alert thresholds. To bring gauges over after restoring an older backup, open **Settings & Administration → River gauge alert levels → Transfer river gauge settings** on both installations. Download from the source and import on the destination. The transfer adds missing gauges and their thresholds. It skips existing USGS IDs and local gauges with a matching name and measurement reference. It does not copy reading history, snapshots, credentials, notification recipients, or automatic incident actions. A gauge-only import assigns destination IDs. Recheck any dashboard tiles that select specific gauges.

Account exports use payload version 2 so an older restore tool rejects rather than silently ignores the account section. Existing configuration-only version 1 exports remain readable by this update. The UI explicitly states when accounts are absent. Polling, scanning and outbound delivery remain off after restore.

## Verification

The existing 29 configuration-backup checks and 13 controller authorization/CSRF/preview checks passed. Disposable local MySQL verification exercised a fresh restore, encrypted account material, missing-permission blocking, password preservation, authenticator portability between different installation keys, custom-role permission mapping, membership restrictions and identifiers, unused recovery codes, notification preferences, unchanged setup-administrator credentials and disabled jobs. Hosted transfer acceptance remains pending.
