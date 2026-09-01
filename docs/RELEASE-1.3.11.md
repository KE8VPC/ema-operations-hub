# EMA Operations Hub 1.3.11 released

Version 1.3.11 records hosted acceptance of the Core 1.3.8 through 1.3.10 update line and Operational Mapping 1.1.0-beta, corrects MySQL compatibility for mapping migration 003, and simplifies authorized administrator update controls.

## Fixes and improvements

- Operational Mapping uses `source_row_number` instead of the reserved MySQL `ROW_NUMBER` keyword.
- A failed migration 003 may be retried safely: earlier `CREATE TABLE IF NOT EXISTS` statements preserve partially created tables, the corrected import-row table is created, permissions are seeded, and the migration is then recorded.
- Module migration, activation, and deactivation no longer require repeated password entry from an already authorized administrator.
- Core updates and module lifecycle actions display explicit confirmation prompts.
- Module deactivation still requires an audited reason and preserves module data and migration history.
- Authentication, authorization, POST-only routing, CSRF validation, compatibility/dependency checks, and audit logging remain enforced.

## Hosted acceptance

On 2026-08-31, the combined Core 1.3.10 and Operational Mapping 1.1.0-beta update was installed on the hosted test environment. The initial mapping migration failed on the reserved keyword, the corrected migration completed with zero pending module migrations, and Operational Mapping returned healthy. Chrome acceptance then verified passwordless activation and deactivation against the non-operational Developer Example module, the required deactivation reason, preservation of module data and history, restoration of the example to its original disabled state, zero failures for operational modules, and a current Core database.

## Upgrade

1. Back up the application files and database.
2. Upload the 1.3.11 files over the application root with paths preserved. Do not replace configuration, storage, uploads, recordings, logs, or credentials.
3. If Operational Mapping migration 003 previously failed, keep the module deactivated, upload the corrected complete module files, retry migration 003 under **Modules**, and reactivate it after the pending count reaches zero.
4. Apply Core migration `021_release_1_3_11.sql` under **System updates**.
5. Confirm Core 1.3.11, zero pending Core and module migrations, Operational Mapping 1.1.0-beta healthy, and the 1.3.11 changelog entry.

Individual deletion of duplicate Damage Assessment photos is not part of this release; it remains planned as an audited, recoverable workflow with hash-based duplicate detection.
