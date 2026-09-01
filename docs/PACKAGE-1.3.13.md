# EMA Operations Hub 1.3.13 final FTP update package

This incremental package is built over accepted 1.3.12. It contains Core 1.3.13 and its separate candidate/finalization migrations, Damage Assessment 2.0 code and retry-safe migration 006, Operational Mapping 1.2.0 assessment-layer integration, the verified workflow-status transaction hotfix, and release documentation.

The archive must not contain installed configuration, `.env` files, Git metadata, storage, uploads, recordings, logs, credentials, database dumps, test evidence, prior packages, or ACL backups. The accompanying SHA-256 file must be generated after the final archive and verified before upload.

Follow `docs/RELEASE-1.3.13.md`. Hosted acceptance passed on 2026-09-01. Apply both pending Core migrations and the Damage Assessment module migration before confirming the released changelog entry and healthy module status.
