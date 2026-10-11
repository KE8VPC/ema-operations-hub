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
