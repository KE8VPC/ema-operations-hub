# EMA Operations Hub 1.3.7 with Operational Mapping 1.0.1-beta clean package

Artifact: `outputs/ema-operations-hub-1.3.7-openfreemap-beta-clean-install.zip`

This is a complete source snapshot for a new staging directory and new empty MySQL database. It is not an in-place upgrade. The installer refuses a non-empty database and writes a new `config/app.php` only after setup succeeds.

The archive excludes generated configuration, environment files, logs, cache data, private uploads, backups, sessions, temporary files, Pager Audio recordings, database exports, credentials, source-control metadata, Docker state, prior release archives, and generated outputs. Required protected empty storage directories and `.htaccess` files are included.

Core is version 1.3.7. Operational Mapping 1.0.1-beta is present but inactive until its two immutable module migrations are applied and the module is activated. See `docs/CLEAN-INSTALL-1.3.7-OPENFREEMAP-BETA.md` for the isolated setup and acceptance workflow.

Local PHP and MySQL runtimes are unavailable in this workspace. Archive/source comparison, manifest parsing, migration inventory, JavaScript parsing, secret/path exclusions, required-directory checks, and package integrity are structural evidence only. The isolated `/opshub` installation subsequently passed hosted setup, PHP 8.5.5, MySQL/Core migration, 2FA, protected-path, module activation, OpenFreeMap rendering, style persistence, continuity-mode, role-default, fictional facility, hidden-visibility, audit, and disabled-background-job acceptance on 2026-08-31. Physical-phone, second-account denial, cross-organization visibility, and simulated provider-outage tests remain deferred.
