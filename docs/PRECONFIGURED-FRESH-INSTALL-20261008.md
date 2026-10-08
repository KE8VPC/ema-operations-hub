# Preconfigured fresh testing installation

## First: save configuration on the current site

Upload configuration-backup-update-20261008.zip into the existing site root. No database migration is required for the backup tool. Open Administration > Configuration backup. Enter a passphrase of at least 16 characters twice. Select Include protected connection credentials to preserve Active911 refresh/cached access tokens, agency Google credentials and SMTP/OHGO/shared Google application secrets. Download the encrypted .opshub backup. Keep two copies and keep the passphrase separately.

This does not modify live calls or settings. The backup is encrypted as a whole and contains no installation key, database password, user password, two-factor secret or account data. Without Include credentials, connections will need credentials entered again after restoration. Source tokens can still expire or be revoked by the provider; restoring does not create or validate provider tokens.

## What is included

Site presentation/footer/public-home preferences, selected provider preferences, agency profiles/contact details and relationships, agency capabilities/facilities/reporting identifiers, local incident labels/statuses/priorities, Active911 providers/connections/subgroups/routes/participants/value mappings/keyword rules, pager rules and recurring ignore schedules, dashboard definitions/tiles/sources/shares, GIS source definitions, EOC status profile definitions, agency Google setup and module enable/disable preferences.

The explicit configuration allowlist is app/data/configuration-backup-tables.json. Runtime diagnostics, cursors and job leases are excluded. Agency IDs and agency appearance keys are remapped; other configuration IDs are retained to preserve configuration links. Source administrator ownership maps to the new setup administrator agency.

## What is excluded

User accounts, passwords, invitations, memberships, custom roles/role assignments and two-factor recovery data; incidents, dispatch calls and audio history/files; NERIS reports/packages, SITREPs and EOC records/status history; damage assessments, documents and uploaded attachments; imported GIS/map features and import runs; weather alerts, queues and audit history; logos and other files; local config/app.php, installation encryption key, database credentials and cron/service credentials.

Save any documents/logos and approved GIS snapshot downloads separately if required. Reinvite agency users and review their access after restore. This is not a substitute for a full database/files backup when preserving operational history.

## Fresh install

1. Keep a recoverable copy of the old site and database. Do not erase them before downloading and checking the configuration backup.
2. Extract ema-operations-hub-1.3.55-fresh-install-20261008.zip into an empty site root. The ZIP includes protected storage/cache, storage/logs and storage/uploads placeholders. It includes no local configuration or call data.
3. Use a new empty database; do not point first-run setup at the old database. Complete setup with a new administrator login, the correct public HTTPS base URL/path and named timezone. Select the same modules used on the source site; Help is core.
4. Open Configuration backup and preview the encrypted .opshub file with its passphrase. Resolve missing modules/migrations. Restore is blocked unless only the setup account/agency exists, operational tables are empty and all jobs are off.
5. Review the agency names and configuration section counts. Type RESTORE and apply. The setup agency is replaced by the source administrator agency details; its new account remains. Other agencies are created and links remapped.
6. Check settings, Active911 ownership/routes/keywords, pager schedules and dashboards. Reinvite users, reupload logos/documents and import saved GIS snapshot files as needed. The pager audio folder is deliberately cleared; enter the correct new server path.
7. Scheduled jobs, pseudo-cron, Active911 polling, pager scanning, NWS/OHGO ingestion and email delivery remain disabled. After checking the setup, enable selected connections/jobs for testing. Existing valid cached Active911 tokens are restored, not automatically regenerated. Provider calls are not made by the backup or restore tool.
8. Only after these checks should the old hosted files/database be retired. The supplied packages do not delete or clear the existing installation.

## Verification

Local tests exercise production encryption/authentication, wrong passwords and tampering, secret omission/portability across new installation keys, ID remapping, configuration restoration, existing-record/repeated-restore blocking and transaction rollback. Local encryption/SQLite checks do not establish hosted MySQL or complete first-run acceptance; verify preview/restoration on the fresh test database before retiring the old install.
