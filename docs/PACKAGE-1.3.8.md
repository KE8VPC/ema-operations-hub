# EMA Operations Hub 1.3.8 package handoff

Build the FTP archive from the committed source tree after synchronizing it to the deployment laptop. Include the updated `app`, `database/migrations/018_fire_department_identification.sql`, `docs`, and `README.md` paths along with the in-progress Operational Mapping module update when that update is part of the same deployment.

Do not include `config/app.php`, storage, uploads, recordings, external audio, logs, database dumps, credentials, or the supplied real-world KML sample.

After upload, apply Core migration `018` before opening the Organizations page. If Operational Mapping 1.1.0-beta is included, also follow its separate module migration and activation sequence in `docs/OPERATIONAL-MAPPING-1.1.0-BETA.md`.
