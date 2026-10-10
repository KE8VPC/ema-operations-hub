# Site and agency data backups

Extract the update into the site root and apply **103_core_backup_vault.sql** through System Updates. PHP ZIP with AES-256 encryption and Sodium are required. The job is off until the Site Administrator enables it.

## Create and download

Site Administrators open **System → Data backups**. Agency Administrators open **My agency → Agency data backups**. Choose a scope, create a copy, and download it. Use **Show backup password** and keep that password separately in a secure place. The generated password stays the same for that scope's archives. An entire-site password cannot open an agency archive, or vice versa.

Open the download using a ZIP utility that supports AES-256 encryption. Basic ZIP viewers may not support this encryption. All archive entries, including the manifest, are password protected. Filenames within the ZIP are not concealed by ZIP encryption. The site checks the stored archive's SHA-256 before downloading it.

The site archive includes MySQL base-table structure and records, local files in storage/uploads and storage/document-library, and the original application configuration/key for recovery. Account passwords remain hashes. Live sessions, single-use email links and stale backup catalog rows are omitted. Jobs, email delivery and pseudo-cron are disabled in the recovery SQL. No application code, server logs, remote camera/image data, external pager audio source folder, MySQL server grants, stored routines or hosting configuration is included. Retain the corresponding application installer separately.

An agency archive contains JSON records owned by that agency and descendants whose owning parents belong to it, plus referenced local uploads and document-library files. It includes restricted records, so it requires the explicit **backups.manage_agency** permission, agency administration access and an active membership with agency user-management authority. The migration assigns the permission to the Agency Administrator role. Global configuration, other agencies' shared records, password hashes, authenticator secrets, provider credentials and session tokens are excluded. Missing referenced files and excluded tables are listed in manifest.json. This is a portable data export, not a ready-to-import agency SQL database; automatic agency merging/restoration is not implemented.

## Weekly copies and retention

Site Administrators enable automatic backups from the same page. The dispatcher checks hourly and creates one overdue site or active-agency copy per run. Each scope becomes due after seven days. Inactive agencies remain manually selectable. Existing host cron uses tools/run-scheduled-jobs.php; no separate cron entry is necessary. Visitor triggering is optional and also requires global pseudo-cron, so busy or infrequently visited installations may run late.

Four newest copies are retained per scope, including manual copies. Making extra manual copies can therefore replace older weekly copies. Delete requires typing DELETE and removes only the selected stored archive. Keep downloaded copies elsewhere; copies on the same hosting account do not protect against losing that account. A second database on that account would not replace an independent backup.

Generation allows at most 512 MiB of uncompressed database/files per archive. Large sites need hosting-level backups or a later chunked worker. Disk space and host execution limits can also stop a run. Database reads use an InnoDB repeatable-read transaction and stream rows. File copies occur after the database snapshot; pause uploads and data changes when a strict point-in-time recovery is needed. Review any missing-file warning rather than assuming the archive is complete.

## Recover an entire site

Do this in an isolated recovery installation first. Do not upload or restore the SQL over an operating site.

1. Download an entire-site archive and save its password separately. Retain the matching OPSHUB application files.
2. With a compatible ZIP utility, decrypt recovery/original-config.php. Place its contents at config/app.php in the recovery installation. Change only the database connection and site URL/path settings to the recovery environment. Preserve the original application key: encrypted credentials and authenticator information depend on it.
3. Configure a new **empty** database. The restore tool refuses a database with any existing tables. Use clean storage/uploads and storage/document-library directories; the tool refuses to overwrite existing uploaded files. Retain storage/.htaccess protection.
4. From the recovery installation's command line, run `php tools/restore-site-backup.php /path/to/downloaded-backup.zip`. Enter the archive password when prompted, then type RESTORE after checking the target database name. The password is read from standard input, not a command argument; terminal input is visible.
5. The tool imports database structure/data and copies local uploads/documents. It checks the original-key fingerprint. A failed restore may leave a partial database; use another empty recovery target rather than rerunning over it.
6. Sign in and check agency memberships, documents, representative incidents, timezone, URLs, application key and source-folder settings. Background jobs remain disabled. Re-enable services deliberately only after verification. Existing in-flight sessions and old one-use email links do not survive recovery.

If command-line recovery is unavailable, a hosting administrator can import database.sql into an empty database and copy the archived storage folders using the same original-key and disabled-service checks. Agency data exports require a separately reviewed import process; they cannot be passed to the site restore tool.

Local acceptance covers SQL recovery to an empty MySQL database, binary/Unicode/JSON values, encrypted access, owned agency rows and child filtering, excluded secrets/files, four-generation retention and temporary-file cleanup. Hosted PHP ZIP support, host runtime limits, agency login permissions and recurring execution still need verification.
