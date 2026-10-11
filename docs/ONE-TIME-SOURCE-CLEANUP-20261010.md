# One-time obsolete source cleanup

1. Extract this package into the existing OPSHUB site root.
2. Sign in as Site Administrator in the same browser.
3. Open https://www.auglaize.co/OPSHUB/opshub-cleanup-once-20261010.php (adjust the base URL for another installation).
4. Review the file count and press Delete obsolete files once.

No database migration is required. This tool uses a fixed embedded list of 117 obsolete files. It does not read deletion paths from a request or the editable cleanup list. GET only previews; POST requires the existing administrator session and CSRF token. Background jobs are not started by this tool.

Files must match the original source checksum, allowing only Windows/Unix line ending differences. Modified files and symbolic links block the cleanup before deletion. NERIS module copies must match their originals; minified script replacements must exist. No directories are removed. Configuration, operational records, uploads, licenses and active scripts remain.

The tool uses an exclusive lock and saves a completion marker in protected storage/cache. After success it attempts to remove its own PHP file. If the server does not permit self-removal, delete opshub-cleanup-once-20261010.php through FTP; the completion marker prevents repeat execution. If a filesystem error interrupts cleanup, corrected permissions allow a retry, with already removed files skipped. Do not remove the completion marker to run again.

Local deletion and boundary tests passed. Hosted execution still requires the administrator action after upload.
