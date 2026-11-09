# Standalone administration and push-to-live preparation — 2026-11-09

## Implemented source changes

- Shared navigation now groups operational pages under Operations, Maps & Monitoring, Personnel & Resources and Modules; permission/module filtering remains in force. Existing document shortcuts remain available. Home, About, account and Help remain available.
- One Settings & Administration entry opens `/admin/settings`: searchable, permission-filtered categories for installation configuration, users/roles, system maintenance, core settings and enabled module settings. Duplicate destinations are removed. Administrative screens include a consistent return link.
- Replaced the profile page's agency-administration title and scoped badge with installation wording; simplified user-list columns and save/help labels. New user creation already automatically assigned the configured installation and synchronized local roles; its existing controller regression remains green.
- Accounts with no primary agency and no legacy memberships now belong to the configured installation and use their existing assigned role. The user directory, individual user boundary, runtime permission resolution, background permission SQL and EOC query agree with that model. Explicit legacy memberships/denials and foreign legacy accounts retain their boundaries. No users, organizations, memberships or operational identifiers are reassigned or deleted by this patch.
- SSH deployment now journals commit/timestamps and attempts verified code-only rollback after copy/hash/health errors. It checks current hashes to avoid overwriting concurrent edits. Existing mandatory SQL/site backups, protected paths, pinning and baseline checks remain.
- Added an inactive Windows polling worker for `origin/main`, using a separate clean clone and private external activation policy. It validates PHP and focused regressions, requires fast-forward history, stops for schema/updater/deployment-script changes, and blocks subsequent cycles on failure. Automated runs require HTTPS login-form availability after copying. No scheduled task, hosted workflow activation or production apply was performed.

## Local validation

- 71 module-navigation checks; 6 primary-navigation permission/module checks; 5 settings-controller checks.
- 15 local-account membership/role/background-SQL checks; 25 real-controller role-save checks; 67 single-agency architecture/manual-participation checks; 31 audit-boundary checks; 11 profile controls; 16 account-export assertions; 34 scheduler checks; 25 provider/CAD/configuration scope checks.
- Browser: 30 searchable settings-directory checks, 36 shared navigation checks, 23 update-notifier checks, and 502 broader local Bootstrap/layout/GPS/evidence checks. Desktop/tablet/phone widths and root/subdirectory paths tested. These are local fixtures with synthetic identities/providers, not production or device acceptance.
- Python deployment tests cover protected paths, backup failure, changed baselines, successful application, failed post-copy health with verified rollback, new-file removal, concurrent-edit refusal, blocked manual-release paths, and inactive default approval policy.
- Changed PHP syntax, Python compilation and whitespace checks pass. PHP CLI extensions were enabled per test invocation, without changing machine configuration.

## Release boundary and remaining interaction

No database migrations are introduced by this patch. Existing unrelated About-page work was preserved and excluded from this checkpoint. No changelog milestone or release/version bump was created.

Production apply and permanent push-to-live activation require explicit approval under `AGENTS.md` and the Windows deployment procedure. Before activation, establish a verified live commit/schema baseline, complete the fresh dry-run review, confirm real SQL/site backups and host disk/permissions, and exercise hosted sign-in, administrator/viewer access and recovery. Local recovery tests do not establish successful production backup restoration.

The polling option requires an awake Windows machine and working SSH/GitHub credentials under the scheduled-task account. It is prepared, not installed or running. A server-side webhook remains an alternative implementation, not part of this patch. Database-changing releases still require reviewed manual delivery; this worker does not automatically migrate data. See `tools/windows-deploy/README.md` for concrete activation and recovery steps.


## Fresh hosted read-only comparison

At the 2026-11-09 checkpoint, the existing pinned SSH credential completed the read-only comparison. Of 1,186 eligible source files, 550 differed by raw bytes: 482 were line-ending-only differences and 68 had substantive content changes or were new (20 new paths). This includes earlier committed work as well as this patch; it is a cumulative release review.

A separate direct read-only database transaction, without application bootstrap or migration execution, reported PHP 8.2.35, MySQL 8.4.11 and 116 applied core migrations. No core or module/plugin migration filenames in the current source were absent from the hosted ledger. This verifies ledger presence, not migration checksums, backup restoration or authenticated hosted acceptance. No production data was modified.

Source checkpoints: `b7612fe` (navigation/local access) and `34ae2b8` (deployment preparation), pushed to `origin/main`. The first accepted manual deployment must establish a known live source commit before enabling automatic pushes. No usable credential was missing in the completed SSH/ledger checks; production approval and the initial hosted backup/recovery/role acceptance remain the activation boundary.
