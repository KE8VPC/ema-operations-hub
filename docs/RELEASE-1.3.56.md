# OPSHUB 1.3.56 - October 15, 2026

This user-authorized consolidated development milestone refreshes About and publishes one changelog entry for agency workspaces, Weather/wind, utility outage monitoring, saved reporting evidence, HazMat/search, navigation and Document Library sections. It does not declare a release candidate, complete the security audit or certify reporting/clinical compliance. Feature-specific hosted acceptance remains documented separately.

## Existing-site update

Use the cumulative `opshub-1.3.56-checkpoint-update-20261015.zip`. Back up application files and the database, extract into the existing site root preserving paths, then use System Updates to apply `111_monitoring_hazmat_library_milestone.sql`. The migration publishes the 1.3.56 changelog entry only; it does not modify operational records, enable modules, alter agency selections or start jobs.

The package contains current source from the retained October 12-15 update packages, plus the milestone files. Existing configuration, credentials, uploads and data are excluded. This is an update, not a fresh installer. Previously applied migrations remain untouched. If an earlier feature package was skipped, apply its outstanding migrations through the appropriate Core/module update screen; the new changelog migration does not install optional feature schemas. Apply Wind through Weather and HazMat through its module as previously documented.

Refresh the browser after upload. About should show October 15, 2026 and the footer should show 1.3.56. The public changelog entry appears after the Core migration. Review live CAMEO availability, agency permissions, new Document Library sections and Weather menu placement on the hosted site.

## Verification and cleanup

The milestone SQL passed MySQL application/retry, single-row publication flags, core-version alignment and public-view rendering checks in a disposable local database. About content and credits rendered locally. PHP syntax and desktop/mobile previews passed. The preceding Document Library update passed 55 MySQL, 54 SQLite and 20 document-approval checks. No hosted deployment was performed.

Older generated packages and preview artifacts in outputs were removed after the cumulative package was built and validated. Keep the current ZIP, checksum, manifest and installation instructions. Source documentation and tests remain tracked in Git; runtime data and output packages remain excluded.
