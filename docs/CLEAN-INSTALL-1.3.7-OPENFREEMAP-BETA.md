# EMA Operations Hub 1.3.7 with Operational Mapping 1.0.1-beta clean installation

This snapshot is for a new installation in a new web directory with a new, empty MySQL database. It contains no generated configuration, database credentials, users, organizations, incidents, assessments, audit records, uploads, Pager Audio recordings, external integration credentials, or sample operational data.

## Isolation requirements

Do not install this snapshot over a working application. Create a separate staging directory or staging subdomain and a new empty database. Keep the working installation, its database, configuration, storage, and external audio directory unchanged until the clean installation passes acceptance.

## Upload

1. Back up the working application, database, private uploads, and external Pager Audio files.
2. Extract the clean-install ZIP locally.
3. Upload the extracted contents, including `.htaccess` files, into the new staging web directory.
4. Confirm `config`, `storage`, `storage/logs`, `storage/cache`, and `storage/uploads` exist and are writable by PHP. Do not use world-writable permissions.
5. Confirm `config/app.php` is absent. Setup creates it; never copy the configuration from another installation.

## Setup

1. Visit the exact new HTTPS staging URL.
2. Review the detected base URL and base path. Use a blank base path at a domain or subdomain root; use the complete leading-slash path for a subfolder.
3. Enter credentials for the new empty database only.
4. Create the initial organization and System Administrator.
5. Run setup once. If setup is interrupted after schema creation starts, use another new empty database rather than deleting or reusing partially created tables.
6. Sign in, enroll and verify authenticator 2FA, sign out, and sign in again.

## Core acceptance

Confirm **System updates** reports application version 1.3.7 with no pending Core migrations. Confirm System Health passes PHP, required extensions, HTTPS, database connectivity, base URL/path agreement, encryption, and writable storage. Test CSRF-protected sign-in and administration under the configured subfolder.

Pager Audio is installed with importing disabled. Do not point staging at the production audio folder, enable scanning, configure Active911, enable webhooks, or enable scheduled jobs during clean-install acceptance.

## Optional modules

Optional modules are included but must be migrated and activated deliberately through **System > Modules**. Apply each selected module's migrations in filename order. Never edit an applied migration.

For Operational Mapping:

1. Apply `001_operational_map_settings.sql` and `002_openfreemap_provider.sql` in the same migration action.
2. Activate Operational Mapping 1.0.1-beta.
3. Confirm zero pending migrations and health `OpenFreeMap facility layer and continuity mode ready`.
4. Keep `mapping.view` and `mapping.manage` assigned only to System Administrator during initial acceptance.
5. Test OpenFreeMap, selectable styles, continuity mode, and a clearly fictional facility as described in `docs/OPERATIONAL-MAPPING-1.0.1-BETA.md`.

OpenFreeMap is the only external basemap source in this beta. No Google Maps, CalTopo/SARTopo, geocoding, routing, offline tile download, Active911, or CAD request occurs through the mapping module.

## Acceptance and cutover

Do not treat staging as production until login/2FA, users, organizations, incidents, EOC, print views, uploads, enabled modules, role scoping, audit logging, scheduled-job disabled state, and application health pass. Use fictional data for all tests and remove it afterward.

If a final production cutover is desired, the safest method is another clean setup at the final URL with another new empty database. Preserve the old application and database as rollback material until the new installation is accepted. Moving an installed copy requires changing the saved base URL and base path together and retesting login, sessions, CSRF, redirects, assets, protected files, and module routes.
