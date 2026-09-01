# EMA Operations Hub 1.3.12 FTP update package

This final incremental package is built over the accepted 1.3.11 release. It contains the Core version and released changelog migration, Pager Audio 1.2.0-beta manifest, retry-safe source-profile module migration, source-aware scanner/controller/views/health check, and supporting documentation. Hosted acceptance was completed on 2026-08-31.

It must not contain configuration, `.env` files, storage, uploads, recordings, external audio, logs, credentials, database dumps, Git metadata, or older generated packages.

Upload with paths preserved while Pager Audio scheduled execution is disabled. Apply Core migration 022 first and Pager Audio migration 003 second. Configure the actual source profile and complete the manual Pager Audio acceptance check before re-enabling scheduled or pseudo-cron scans.
