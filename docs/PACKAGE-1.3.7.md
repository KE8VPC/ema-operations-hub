# EMA Operations Hub 1.3.7 upgrade package

Artifact: `outputs/ema-operations-hub-1.3.7-upgrade.zip`

This provider-neutral FTP upgrade contains only the files changed for the organization directory and structured incident-participation milestone. It excludes generated configuration, storage, uploads, recordings, logs, database exports, backups, SSH keys, and prior output artifacts.

Upload its contents over the accepted 1.3.6 installation with paths preserved, then immediately apply `database/migrations/017_organization_directory_participation.sql` through **System updates**. Follow `docs/RELEASE-1.3.7.md` for the staged acceptance workflow.

Local PHP and MySQL runtimes are not available in this workspace. The final archive was compared entry-by-entry with its source and the hosted migration, health, organization eligibility, structured participation, Notified-only access suppression, printable-report, and audit workflows passed on 2026-08-30. See `docs/RELEASE-1.3.7.md` for the exact evidence and remaining validation boundaries.
