# EMA Operations Hub 1.3.6 upgrade package

Artifact: `outputs/ema-operations-hub-1.3.6-upgrade.zip`

This provider-neutral FTP upgrade contains only the files changed for delegated organization user administration. It intentionally excludes `config/app.php`, `.htaccess`, storage, uploads, recordings, logs, external audio, database exports, backups, and prior output artifacts.

Upload the archive contents over the existing accepted 1.3.5 installation with paths preserved, then apply `database/migrations/016_delegated_user_administration.sql` through **System updates**. Follow `docs/RELEASE-1.3.6.md` for security boundaries and acceptance tests.

The archive is structurally compared byte-for-byte with the working source before delivery. Hosted migration execution, System Health, and role-based browser acceptance passed on 2026-08-30. The workspace still has no local PHP or MySQL runtime, so the hosted checks remain the runtime evidence for this release.
