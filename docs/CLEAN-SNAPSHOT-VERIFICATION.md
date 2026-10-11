# Clean Snapshot Verification

Release: EMA Operations Hub 1.3.1 clean-install snapshot

## Included safeguards

- No generated `config/app.php`, database credentials, user records, incidents, audit records, uploads, cached files, log files, or MP3 recordings are included.
- First-run setup requires a database with zero existing tables and does not contain a database-drop or data-purge operation.
- First-run setup applies the base schema, all Core migrations through 1.3.1, both Pager Audio migrations, initial administrator membership, and Pager Audio activation.
- Pager Audio importing defaults to disabled, its source path defaults to blank, and pseudo-cron defaults to disabled.
- The application remains install-path configurable through the generated Base URL and Base path settings.
- Hidden Apache access-control files are retained in the ZIP.

## Local verification scope

The release archive is built directly from the reviewed workspace with explicit exclusions. Its entries are compared byte-for-byte to the source files and checked for missing or unexpected entries. Required paths, empty protected storage directories, configuration absence, migration ordering, and archive readability are also checked.

PHP and MySQL are not installed in the local workspace. PHP language linting, executing the installer, MySQL migration execution, authentication, sessions, 2FA, and Pager Audio runtime behavior therefore require verification on the target host. Follow the acceptance checklist in `CLEAN-INSTALL-1.3.1.md` before replacing the working installation or enabling any scanner schedule.
