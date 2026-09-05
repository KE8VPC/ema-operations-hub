# EMA Operations Hub 1.3.20 clean installation

This snapshot is for a new installation in an empty web directory with a new, empty MySQL database. It must not be extracted over an existing application. Keep any working installation, database, configuration, uploads, recordings, and backups unchanged until the new installation passes acceptance.

## Before uploading

1. Create a separate test directory, subdomain, or domain location.
2. Create a new, empty MySQL database and a database user with access to it.
3. Keep scheduled imports, external webhooks, and production audio sources disconnected during acceptance.
4. Record the final HTTPS base URL and base path. The installer supports a domain root, a subfolder, or a subdomain without code changes.

## Install

1. Extract the ZIP locally and upload its contents with paths preserved. Enable hidden-file transfer so the root and protected-directory `.htaccess` files are included.
2. Open the chosen public URL. The first-run health checks must pass before installation is allowed.
3. Enter the detected base URL/path, provider-assigned MySQL hostname and credentials, primary organization, and initial administrator account.
4. Complete setup once. The installer refuses a database that already contains tables.
5. Sign in, configure authenticator-app 2FA, store recovery codes securely, and sign in again.
6. Open **System > System health** and confirm Core `1.3.20`, database connectivity, base-path detection, protected/writable storage, and zero pending Core migrations.

The installer applies all Core migrations through `034_nims_sitrep_foundation.sql`. It also installs Pager Audio's database migrations but leaves external importing dependent on explicit administrator configuration. It does not connect a production recording directory, send notifications, enable Active911, or configure third-party credentials.

## Optional modules

Open **System > Modules** and activate only the modules needed for acceptance. Apply each module's pending migrations before activation. Verify the displayed version and zero failures:

- Damage Assessment and Field Operations `2.2.0-beta`
- Operational Mapping `1.3.0-beta`
- Safety References `1.2.0-beta`
- Situational Awareness `0.4.1-alpha`
- Weather and Alerts `0.3.0-alpha`

The Developer Example module is documentation/sample code and does not need to be activated on an operational installation.

## Minimum clean-install acceptance

1. Verify login, logout, CSRF handling, activity-based session continuity, 2FA, and recovery codes.
2. Confirm the initial System Administrator cannot accidentally deactivate the last active administrator.
3. Create a Test organization, user, incident, EOC activation, SITREP, and printable reports.
4. Confirm readable incident labels and that portrait incident photos do not overlap captions, attachments, or the footer in Print Preview.
5. Confirm organization membership and incident-sharing boundaries using a second non-administrator account when available.
6. Activate selected modules, apply their migrations, and confirm zero pending Core and module migrations.
7. Test the Damage Assessment incident-area selector and offline field workflow without real personal or operational data.
8. Confirm Operational Mapping loads OpenFreeMap and filters facilities by type without hiding unrelated selected layers.
9. Test a Situational Awareness source and confirm a fresh result is not immediately marked stale.
10. Verify direct web requests cannot browse or download protected configuration, logs, private uploads, backups, or session files.
11. Keep Pager Audio scanning, pseudo-cron, weather polling, webhooks, and other integrations disabled until their paths, schedules, recipients, and credentials are reviewed.

## Snapshot limits

Local PHP and MySQL runtimes are not available in the packaging workspace. Archive integrity, exclusions, manifests, migration inventory, JavaScript/static checks, and hosted feature acceptance provide structural evidence. The newly generated clean-install archive still requires one isolated hosted installer/database run before it becomes the authoritative clean-install baseline.

NERIS fields, NIMS-aligned SITREPs, NIOSH references, and weather information are assistance features. They do not certify compliance, replace official systems or professional judgment, or submit data to an external authority.
