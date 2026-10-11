# EMA Operations Hub 1.3.1 — Clean Hosted Installation

This snapshot is for a new installation with no previous users, incidents, organizations, Pager Audio records, or other application data. The installer deliberately refuses to run against a database containing tables.

## Before changing the live site

1. Download a backup of the current application files and keep the existing database unchanged as a rollback copy.
2. Back up every MP3 currently in the recorder upload folder.
3. Leave server cron disabled.
4. Empty the live audio intake directory only after confirming the MP3 backup opens correctly. The Pager Audio scanner does not recurse into subfolders, but an archive outside the intake directory is safest.
5. In your hosting control panel, create a **new empty MySQL database**, a database user, and a MySQL hostname. Do not reuse the current application's database.

## Recommended staging location

Install first in a temporary private location such as `/ema-clean/` or a staging subdomain. This keeps the working `/ema/` installation available until acceptance checks pass.

## FTP upload

1. Extract the ZIP on your computer. Confirm that it contains `index.php`, `.htaccess`, `app`, `config`, `database`, `plugins`, `public`, `storage`, and `tools`.
2. Upload the **contents** of the extracted folder to the selected web directory. Enable display of hidden files in the FTP program so all `.htaccess` files upload.
3. Do not copy `config/app.php` from an older installation. It is intentionally absent from this snapshot and is created by setup.
4. Confirm these directories exist and are writable by PHP: `config`, `storage`, `storage/logs`, `storage/cache`, and `storage/uploads`. Typical shared-hosting permissions are 755 for directories and 644 for files; do not use 777.

## First-run setup

1. Visit the exact public installation URL over HTTPS, for example `https://example.org/ema-clean/`.
2. Confirm all setup health checks say **Ready**.
3. Verify the detected Base URL and Base path. For `/ema-clean/`, use a Base path of `/ema-clean`. At a domain or subdomain root, leave Base path blank.
4. Enter the exact hosting-provider MySQL hostname, new empty database name, database user, and database password.
5. Enter the initial organization and administrator information, then run setup once.

Setup creates the complete Core 1.3.1 schema, records all Core migrations, installs and enables the Pager Audio plugin schema, creates the administrator and primary organization membership, and writes `config/app.php`. Pager Audio importing remains disabled and its audio path remains blank.

If setup reports that the database is not empty, stop and select a new empty database. Do not delete tables from the old database to work around the protection.

## Acceptance checks before switching live

1. Sign in, complete authenticator 2FA enrollment if required, sign out, and sign in again.
2. Open Dashboard, Organizations, Users, Incident Setup, Incidents, EOC, Pager Audio, Audit, Updates, Modules, and System Health.
3. Confirm Updates shows no pending Core migrations.
4. Confirm Modules shows Pager Audio enabled with no pending migrations.
5. Create a temporary organization, user, incident, EOC activation, narrative, and incident share. Verify print views and then void the test incident and activation.
6. Keep cron, pseudo-cron, and Pager Audio importing disabled during these tests.
7. On System Health, confirm the configured base URL/path and writable folders are correct.

## Start with an empty Pager Audio intake

After the application checks pass and the old MP3s are safely backed up:

1. Confirm the intake directory is empty.
2. In Pager Audio settings, enter the absolute server path to that empty directory and select a service user.
3. Save settings with importing still disabled.
4. Upload one known test MP3 using the established filename format.
5. Use **Run scanner now** and confirm the recording appears once, with the expected organization key and timestamp.
6. Configure and review the corresponding Pager rule before allowing it to create incidents.
7. Test a duplicate, an ignored pager-test time, manual incident linking, playback, and unlinking.
8. Enable the importer only after those checks pass. Leave server cron off until manual scans behave correctly; later use either server cron or pseudo-cron, not overlapping scanners.

## Moving from staging to `/ema/`

The saved Base URL and Base path must match the final public location. The safest production cutover is to perform a second clean setup at the final URL with another new empty database after staging acceptance. If files or the hostname are moved instead, update both values in `config/app.php` together and re-test login, CSRF-protected forms, assets, Pager Audio playback, and redirects.

Keep the old files, old database, and MP3 backup until the new installation has been accepted. Nothing in this package deletes or modifies the previous database or audio backup.
