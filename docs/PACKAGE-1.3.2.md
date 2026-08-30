# EMA Operations Hub 1.3.2 package manifest

## Clean-install package

The clean-install ZIP contains the complete application source, forward-only migrations through `012_release_1_3_2.sql`, the Pager Audio plugin, protected storage directory conventions, and hosting documentation. It does not contain an installed `config/app.php`, database credentials, logs, uploaded files, Pager Audio recordings, test data, or development archives.

## Upgrade package

The upgrade ZIP contains only the 1.3.2 application, view, migration, and documentation changes. It must be uploaded over an existing 1.3.1 installation without deleting `config/app.php`, `storage/`, or the external audio directory. Apply the Core migration from **System → System updates** after upload.

## Verification boundary

Each ZIP is verified entry-by-entry against its source files and accompanied by a SHA-256 checksum. PHP is not installed in this local workspace, so PHP syntax, MySQL migration execution, authenticated session rotation, and browser acceptance must be verified on the target hosting environment before the release is marked public.
