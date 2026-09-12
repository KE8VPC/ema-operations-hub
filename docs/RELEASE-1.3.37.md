# 1.3.37 - Clean-install candidate

Status: in development, pending isolated hosted acceptance.

- Consolidates current source through administration 1.3.36; prior acceptance gaps are not closed by packaging.
- Fresh installer validates a named timezone and checks PHP/MySQL UTC clock difference before schema writes.
- Aligns each fresh installation's database session clock to the application's local-time storage contract.
- Adds System health timezone, seasonal offset and clock diagnostics.
- First-run module migrations share the installer connection, not default database credentials.
- Background jobs start disabled. Original recordings and existing installations are untouched.
- Pager scan-time display uses the event's named timezone rules on newly configured installations, preserving the legacy branch for old configurations.
- Core migration 050 seeds this candidate's changelog entry; it is not an existing-data conversion migration.

See CLEAN-INSTALL-1.3.37.md for installation, rollback and known DST/storage limitations. Full UTC conversion from CLEAN-INSTALL-TIMEZONE-PLAN.md is deferred, not completed.
