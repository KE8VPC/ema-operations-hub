# 1.3.38 - Development interface cleanup

FTP update for an existing 1.3.37 installation. Not a clean-install package. Hosted acceptance pending.

## Changes

- Explicit Enabled/Disabled badges and visitor-triggering status on Scheduled Jobs.
- Disabled jobs show Not scheduled rather than Due now and their Run now button is disabled. Known jobs link to their settings page. No saved job flags, schedules or permissions are changed by this update.
- Pager Audio explains fresh-install job enablement separately from host cron and global pseudo-cron. Legacy installations retain appropriate explanatory text.
- Help and printable guides identify the running Core version instead of fixed historical version text.
- Dashboard workspace guidance replaces obsolete Coming next text.
- Migration 051 adds a private, pending 1.3.38 changelog entry. It does not mark any prior release accepted.

## Upload

1. Back up the existing application and database.
2. Extract the FTP update ZIP. Upload its contents over the CURRENT 1.3.37 application directory, preserving paths. The verified test location is /EOCHUB, not any older /EOC or /emaops directory.
3. Open System > System updates and apply 051_development_interface_cleanup.sql.
4. Confirm Core 1.3.38 and zero pending Core migrations. No new module migration or reactivation is required for these template changes.
5. Check disabled job labels/buttons without running any job. Check Pager Audio hints, Help, printable Help and the dashboard text. Confirm the changelog entry appears for review.

Do not upload the ZIP itself into the application; extract and transfer the contents. No config, uploads, recordings, logs, credentials, or database dumps are included.

Browser-based software update uploads are NOT implemented in this release. See DEVELOPMENT-UPDATER-PROPOSAL.md for a proposed separate milestone.

## Verification

PHP lint and isolated template-render tests cover enabled/disabled job states, escaping, empty lists and dynamic Help version output. Archive paths and every entry hash are checked. Hosted verification remains pending after FTP upload. Existing 1.3.37 functional acceptance gaps remain open.
