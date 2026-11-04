# Updating OPSHUB

For signed releases, the optional Application Updates page can inspect a publisher-signed ZIP placed in the installation's `/updates/release.zip`, or check a configured HTTPS feed. Installation still requires administrator approval and verified backups. Initial setup and recovery instructions are in [APPLICATION-UPDATES.md](APPLICATION-UPDATES.md). The first updater bootstrap is a manual upload with Core migration 115; ordinary historical update ZIPs cannot be installed through the signed updater.

1. Download and retain an encrypted site backup, its password and the original configuration/encryption key. Follow DATA-BACKUPS.md. Also preserve external audio folders and any other storage excluded from the backup.
2. Read the supplied update instructions. Extract files into the existing site root, preserving paths and hidden protection files. Keep the installed config/app.php and private storage. Do not run the fresh installer over an existing site.
3. Open System Updates as Site Administrator. Apply pending Core and module migrations. Do not assume an upload applies SQL automatically.
4. Check System Health and enabled modules. Verify the changed pages, permissions and any relevant scheduled jobs. Test agency access separately from Site Administration.
5. If an update fails, retain the protected error log and stop repeated configuration changes. Restore into an isolated installation using the documented backup recovery procedure; do not overwrite a live populated database blindly.

A fresh install is a different workflow: use a new empty database and the clean install guide. A configuration transfer is separate from the application files and should exclude incident/imported operational data when starting preconfigured and fresh.

Historical release notes stay in the project repository and the site's changelog; they are excluded from the clean deployment documentation.
