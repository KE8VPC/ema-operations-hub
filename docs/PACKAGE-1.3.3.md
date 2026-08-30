# EMA Operations Hub 1.3.3 package manifest

The clean-install package contains the complete application and migrations through the NERIS-aware `013_organization_facility_foundation.sql`. It excludes installed configuration, credentials, logs, uploads, Pager Audio recordings, test data, and development archives.

The upgrade package contains the 1.3.3 controller, route, views, migration, navigation, installer, health check, changelog, and NERIS boundary documentation. Upload it over 1.3.2 without deleting `config/app.php`, `storage/`, or external audio. Apply migration 013 before opening organization administration.

ZIP files are compared entry-by-entry with their source files and accompanied by SHA-256 checksums. Native PHP linting, MySQL migration execution, browser behavior, and authorization acceptance remain target-host checks because PHP and MySQL are unavailable in the local workspace.
