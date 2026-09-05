# EMA Operations Hub 1.3.20 clean-install package

Artifact: `outputs/ema-operations-hub-1.3.20-clean-install-windows-compatible.zip`

The archive contains the complete installable application source, Core migrations through `034_nims_sitrep_foundation.sql`, bundled module/plugin migrations, provider-neutral hosting guidance, protected empty storage-directory placeholders, and Apache access-control files.

The archive excludes installed configuration, environment files, Git metadata, generated outputs, historical archives, temporary/rendered test files, runtime cache, logs, private uploads, backups, sessions, external Pager Audio recordings, database dumps, credentials, editor state, and dependency folders.

Package verification must confirm:

- `index.php`, root `.htaccess`, `config/defaults.php`, and all application source are present;
- `config/app.php` and `.env` files are absent;
- `storage/cache/.gitkeep`, `storage/logs/.gitkeep`, `storage/uploads/.gitkeep`, and `storage/.htaccess` are present;
- no archive, output, temporary, credential, database dump, audio recording, runtime upload, or Git paths are present;
- Core migrations are present in numeric order through `034`;
- module and plugin JSON manifests parse successfully;
- the ZIP reopens successfully and its SHA-256 checksum matches the accompanying file.

See `docs/CLEAN-INSTALL-1.3.20.md` for isolated hosted acceptance. A successful source/archive comparison is not a substitute for running the installer against a new database.
