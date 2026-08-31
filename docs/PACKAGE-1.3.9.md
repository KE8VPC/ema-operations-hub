# EMA Operations Hub 1.3.9 package handoff

Build the FTP archive from the committed source tree after synchronizing it to the deployment laptop. Include the updated `app`, `database/migrations/019_user_organization_unit_identifiers.sql`, `docs`, and `README.md` paths along with migrations 018 and the in-progress Operational Mapping module update if those pending updates have not yet been deployed.

Do not include `config/app.php`, storage, uploads, recordings, external audio, logs, database dumps, credentials, or the supplied real-world KML sample.

After upload, apply pending Core migrations in order. Migration 019 must be applied before opening user administration or creating a narrative. If Operational Mapping 1.1.0-beta is included, follow its separate module migration and activation sequence in `docs/OPERATIONAL-MAPPING-1.1.0-BETA.md`.
