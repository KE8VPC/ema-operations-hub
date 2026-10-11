# Preconfigured fresh testing installation

This guide applies to the OPSHUB Core Refresh clean-install package dated October 9, 2026. A full installer is for a new empty directory and database; use the separate cumulative update ZIP for your existing site.

## Save the existing site first

Keep the current files and database recoverable. Open System > Data backups and download a full site backup before retiring anything. It preserves operational records and local files; it is separate from a configuration transfer.

For a preconfigured fresh site with no old calls, open System > Configuration backup. Enter a passphrase of at least 16 characters twice. Select **Include users, roles and agency memberships** to retain accounts, custom roles, memberships and enrolled authenticator material. Select **Include protected connection credentials** separately if Active911, Google and other provider secrets should transfer. Download the encrypted .opshub file, keep two copies, and store its passphrase separately.

A file exported before account transfer was added cannot gain its accounts afterward. Re-export from the retained source site with the users option selected. Preview clearly reports whether accounts are present.

## Included and excluded

Configuration transfer includes agency profiles, capabilities, facilities, reporting identifiers, sharing rules, incident labels, Active911 setup and call rules, pager rules/schedules, dashboard definitions, GIS source definitions, module preferences and eligible site settings. Optional accounts include password hashes, custom roles, memberships, notification preferences and protected enrolled two-factor material. Optional credentials are re-encrypted for the destination installation. See ACCOUNT-AND-ROLE-TRANSFER.md for details.

It excludes incidents, dispatch/audio history, NERIS responses and snapshots, SITREPs/EOC activity, damage assessments, controlled documents and attachments, imported GIS features/runs, weather history, queues and audit history. Files such as logos are not included. Database passwords, the original installation key and active sessions are not transferred.

Save documents/logos separately if needed. Download approved GIS snapshot backups to restore map data without downloading it from the provider again. This transfer is not a full database/files restore.

## Fresh installation

1. Extract **opshub-core-refresh-fresh-install-20261009-r2.zip** into a new empty site directory. Protected storage/cache, storage/logs and storage/uploads placeholders are included. No local configuration, credentials or operational data are included.
2. Create a new empty MySQL database and give the database user access to it in your hosting control panel. Use the exact database name and host supplied by hosting. Complete setup with your named timezone, HTTPS address/path and a new administrator login. Select modules needed for the source configuration; Help remains core.
3. Open Configuration backup and preview the encrypted transfer file. Resolve missing module storage or permissions before applying it. The destination must still have only its setup account/agency, empty operational tables and all scheduled jobs off.
4. Review the agency and account counts. Type RESTORE and apply. Source agency/user/role IDs are remapped. The exporting administrator maps to the new setup administrator; that account keeps its new login credentials and authenticator. Other accounts retain their password hashes and transferred security settings.
5. Check accounts, custom roles, agency memberships and denials. Check Active911 ownership, routes and keywords, pager schedules, dashboards and appearance. Reupload required logos/documents and restore saved GIS backups for review. Re-enter the correct pager audio server folder.
6. Polling, scanning, pseudo-cron and email delivery stay off after restore. Enable only the services you have checked. Restored tokens may have expired or been revoked; restoration does not contact providers or generate tokens.
7. Keep the previous installation until hosted acceptance succeeds. Neither package erases the existing site or database.

## Full recovery instead of a fresh data reset

Use a full encrypted site backup when preserving operational records. The included tools/restore-site-backup.php is an isolated command-line recovery tool for an empty destination, not a browser upload or agency merge tool. Follow DATA-BACKUPS.md and retain the original backup/key material as directed. Agency backups are owned-data exports and cannot automatically merge into a site.

## Acceptance boundary

Use CORE-REFRESH-ACCEPTANCE-20261009.md for the hosted checks. Local clean-install verification does not establish hosted, mobile, email/provider or live-ingestion acceptance. This package is a Core Refresh testing build; no new release milestone or version bump is declared.
