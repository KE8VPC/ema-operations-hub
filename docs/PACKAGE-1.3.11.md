# EMA Operations Hub 1.3.11 FTP package

Build the incremental FTP archive from the accepted source delta after Core 1.3.10. Include the module migration 003 MySQL compatibility correction, its matching parser/controller/view references, administrator module/update controls, Core version change, migration `021_release_1_3_11.sql`, README, roadmap, upgrading guidance, and release/package documentation.

Do not include `config/app.php`, `.env` files, storage, uploads, recordings, external audio, logs, credentials, database dumps, supplied operational samples, generated archives, or Git metadata. Extract locally and upload the archive contents over the application root with paths preserved.

After upload, apply Core migration 021. If module migration 003 previously failed and remains pending, upload the corrected module files before retrying it. Confirm Core 1.3.11, Operational Mapping 1.1.0-beta, zero pending migrations, healthy module status, confirmation-based administrator controls, and the released 1.3.11 changelog entry.
