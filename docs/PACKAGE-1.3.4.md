# EMA Operations Hub 1.3.4 package manifest

The clean-install package contains the complete application and migrations through `014_neris_schema_ready_reporting.sql`. It excludes installed configuration, credentials, logs, uploads, Pager Audio recordings, test data, and development archives.

The upgrade package contains only the 1.3.4 controller, routes, view integration, migration, version, health, and documentation changes required over an accepted 1.3.3 installation. Apply migration 014 before opening the new report-readiness page.

ZIP entries are compared byte-for-byte with source files and accompanied by SHA-256 checksums. Native PHP linting and MySQL/browser acceptance remain target-host checks.
