# Core hosted checks — October 10, 2026

Chrome connector exposed the Site Administrator session only. Checked the hosted OPSHUB installation without modifying settings or records. Temporarily used the built-in agency preview for the existing EMA Agency Administrator, then explicitly returned to Site Administration and verified the System Health page was accessible again. Preview start/stop may create their normal audit entries; normal non-preview GET requests can run existing pseudo-cron behavior.

## Verified

- Dashboard displays three recent activities, automatic audio source labels and no attention warning.
- Modules page lists no pending migrations or recorded failures; all current extensions are enabled, compatible and healthy.
- System Health checks pass, including application/database time alignment, encryption, HTTPS, storage, memberships and email setup. Latest site backup displays October 8 at 11:20 PM; this does not establish restore usability.
- Scheduled-job page shows successful recent Active911, weather, OHGO, audio, river and email results. Disabled GIS job displays Not scheduled (disabled), No runs recorded; no failure claim for inactivity.
- Agency preview excludes System and Core settings menus. Direct global modules and scheduled-jobs URLs return 403.
- Agency member-role management lists its primary member; roles offered include Agency Administrator, Operator and Viewer.
- Agency module preferences and agency automatic task settings load for the selected agency. Automatic task page shows its latest backup on October 9 at 1:30 AM.
- Site Administrator session restored at completion. Screenshot: outputs/opshub-core-check-20261010.png.

## Not established by this pass

- Separate agency login/session behavior and lower-privilege Operator/Viewer roles.
- Primary/secondary member behavior across agencies: the selected agency lists one primary member, with no secondary fixture to test.
- Live module-deactivation gating across routes, navigation, help and schedules: all extensions are enabled; none were deactivated during this check.
- Permission changes, form saves, source checks, backup downloads/restoration or mobile breakpoint workflows were not exercised.

## Minor follow-up

System Health still names the active theme EMA Operations Hub Default. This is a cosmetic old-title reference; rename without changing the theme identifier or appearance. No runtime fixes or deployment package produced in this read-only acceptance pass.

## Additional agency acceptance checks

Used the existing Agency Administrator through agency access mode on October 10. Report branding, themes and branding, Google exports, Document Library management, and agency dashboard management loaded without a 500. Google callback uses the OPSHUB base path once. Document creation's owning-organization choices were limited to the selected agency. Dashboard gauge selections displayed the selected agency's gauges and owning agency names. These are page-load and visible-scope checks, not save/export or complete isolation acceptance.

Returned to Site Administrator; the page explicitly confirmed access restored and System/Core settings navigation returned. Screenshot: outputs/agency-acceptance-returned-20261010.png.

Two fictional organizations were created: Acceptance Test A (18) and Acceptance Test B (19), with Other as the primary capability. Three account forms were prepared but not submitted: agency administrator for A, operator for A and B, and viewer for B. Password entry and submission remain a user handoff. No authentication settings were changed. All three forms remain open in Chrome. Separate login, secondary membership and lower-role checks remain pending.

## Normal incognito account checks - October 11, 2026

The user signed in using the saved test credentials; no credentials or two-factor settings were changed by the agent. Acceptance Operator had only Test A and Test B workspace choices, switched A to B and back successfully, and received 403 for agency role management and global module administration. Its dashboard included the Create incident link.

Acceptance Viewer had only Test B in its workspace list. Its dashboard omitted incident creation, and direct incident creation, agency role management and global module administration returned 403. Left the Viewer on Test B's dashboard. Evidence: outputs/operator-incognito-20261011.png and outputs/viewer-incognito-20261011.png.

These checks establish navigation and direct GET restrictions for the normal sessions. Existing-record edit denial, write request authorization, record-level cross-agency isolation, and the secondary membership roster still require additional fixtures/checks; no incident was created in this pass.

## Local backup recovery checks - October 11, 2026

Used current application files in the guarded local smoke installation (127.0.0.1:33317, ema_smoke_ database names only). Backup vault round-trip passed 16 checks: encryption/wrong-password denial, upload and recovery configuration inclusion, Unicode/binary/decimal preservation, disabled recovered jobs, agency parent/child scope, secret exclusion, site configuration exclusion, unrelated-file exclusion and retention cleanup. Recovery CLI passed three checks: empty-target recovery, disabled recovered jobs and refusal to overwrite a populated database. Retained recovery database ema_smoke_backuprestore_20b994d373 and local recovery installation opshub-backup-cli-f2cc848604 for inspection.

The legacy backup-access fixture stopped at the new agency administration plus backups.manage_agency permission guard. This is an unresolved fixture/authorization acceptance check, not evidence of a runtime failure or completed permission validation. No hosted database restoration, hosted backup download, provider call or source-runtime change occurred.

Hosted Test B EOC module availability was temporarily disabled and restored. Viewer navigation and EOC status disappeared, SITREP direct route returned an agency-disabled 409 message, and EOC Help guides were absent. Test A remained enabled. Normal Site Administrator workspace was restored. This does not establish site-wide module-off scheduler acceptance.


Backup access fixture updated for agency-scoped roles; seven local checks passed, including owned scope, foreign/site scope denial, CSRF and membership management removal. Viewer incident badge now displays View access when its agency relationship is manager but its role lacks incident update permission. Existing action gates are unchanged. Hosted badge acceptance pending.
