# SITREP context — hosted Chrome acceptance, September 26, 2026

## Result and environment

The primary administrator workflow passed on `https://www.auglaize.co/EOCHUB/` in Chrome between approximately 17:25 and 17:32 America/New_York. The candidate was already deployed when testing began. No runtime fixes were required during this pass. This is scoped hosted acceptance, not a claim that every role/provider/lifecycle permutation has been exercised on the host.

System Health showed Core 1.3.54, PHP 8.5.5, loaded PDO MySQL, connected database, configured/detected `/EOCHUB` path, zero pending core updates, and all enabled modules healthy with zero pending migrations. Module administration showed zero failures for every module. Active911/CAD diagnostics continued to identify offline-only behavior with provider traffic, automatic incidents, and outbound alerts disabled.

## Fictional fixtures and final state

The initial fixtures belong to Dev Test and carry an explicit fictional acceptance label. Later limited-account fixtures are listed below.

| Record | Identity | Final state |
| --- | --- | --- |
| Incident | 65 / INC-2026-00065, SITREP Acceptance 20260926 — Fictional | Test classification, Exercise type, Closed; retained for evidence |
| SITREP | 1 / SITREP-2026-0001 | Internal, Test classification, Draft revision 2; prior revision retained |
| Assessment | 2, FICTIONAL SITE — SITREP acceptance 20260926 | Recoverably deleted after verification |
| Local closure | 13, FICTIONAL closure — SITREP acceptance 20260926 | Cleared/hidden; never publicly published |

Incident and closure coordinates `40.5, -84.2` are synthetic test locations. No browser geolocation was requested. No provider settings, polling jobs, permission assignments, module states, credentials, or existing operational records were changed. The offline field app was inspected but no device enrollment or local queue entry was created.

## Passed through Chrome

1. Created the fictional incident without coordinates and a linked SITREP. The new briefing was present, confirming candidate deployment. Empty damage and closure states were explicit; weather reported no authorized mapped location.
2. Created a submitted structure assessment without coordinates and verified it with Major severity over its original Minor severity. SITREP displayed assessment #2, Dev Test ownership, Verified status, Major reviewed severity, and source update time.
3. Created an active local closure with effective time 15:00 and estimated reopening 16:00. It remained visible at 17:27 with its reason, organization, source update time and explicit estimate label.
4. Followed the briefing's map link successfully to the Incident & Damage map using the configured `/EOCHUB` path.
5. Submitted the fictional SITREP for review and approved it. The user completed two Chrome native confirmation dialogs because the connector could not dismiss them. The UI confirmed Review and Approved states, timestamps, and revision 1.
6. Opened the approved printable report. It contained the saved baseline text and no live damage/closure/weather briefing or automatically incorporated source facts.
7. Cleared closure #13. It disappeared from live SITREP context while the report remained Approved at revision 1 with unchanged saved text.
8. Returned the report to draft, opened the draft editor, and confirmed the same live context. Deliberately entered the reviewed fictional assessment fact into Impacts and damage with a change reason. Saving created revision 2, retained revision 1, and displayed its SHA-256 fingerprint and change reason.
9. Added synthetic incident coordinates. The weather section changed to recorded-coordinate matching, displayed the last successful synchronization, and correctly reported no matching active polygon alert in the available cache.
10. Inspected desktop layout and a measured 390 CSS-pixel-wide mobile viewport. The report stacked correctly, source table text wrapped, and document width remained within the viewport. Reset the viewport override afterward.
11. Recoverably deleted assessment #2. The application explicitly confirmed it could be restored. Live SITREP context changed to no non-deleted assessments, while the deliberately saved fact and revision 2 remained intact.
12. Inspected audit entries for incident creation/update, SITREP creation/submission/approval/return/update, assessment creation/review/deletion, and closure creation/clearing. Actions and reasons matched the test workflow.
13. Closed the fictional incident and rechecked System Health. All displayed checks passed, with zero pending core/module migrations and healthy modules.

## Follow-up checks

### Follow-up: disabled sources, 17:47 America/New_York

The operator temporarily disabled Damage Assessment, Operational Mapping and Weather and Alerts through module administration. Chrome confirmed all three Disabled, compatible, zero pending migrations and zero failures. SITREP 1 continued to render Draft revision 2 with its saved text and revision history intact. Damage and closures displayed source-unavailable messages; weather displayed mapped-weather-unavailable; the operational-map link was absent. Screenshot: `outputs/sitrep-acceptance-20260926/disabled-sources.png`.

The operator restored all three modules. Module administration confirmed Enabled, compatible, dependencies satisfied, zero pending migrations and zero failures. At 17:50, SITREP 1 again showed the map link, normal empty damage/closure states and recorded-coordinate weather matching with synchronization time. Saved revision 2 and prior history remained unchanged. Screenshot: `outputs/sitrep-acceptance-20260926/restored-sources.png`.

### Limited-account fixtures prepared, 17:50–17:51 America/New_York

- CERT incident 66, `SITREP Viewer Acceptance 20260926 — Fictional`: Closed, Test classification, Exercise type, synthetic coordinates `40.5, -84.2`.
- CERT SITREP 2, same title: Internal, Test, Draft revision 1, linked to incident 66.
- CERT SITREP 3, `SITREP Source Boundary 20260926 — Fictional`: Internal, Test, Draft revision 1, linked to Dev Test incident 65 to check independent source authorization.

No account memberships, role permissions or credentials were changed. At 17:55, Chrome incognito confirmed the existing CERT Viewer session, Mapping View Test. SITREP 2 rendered saved content and authorized incident context, omitted editing/approval/print controls, showed damage and weather unavailable under existing permissions, and retained the permitted map link and empty closure state. SITREP 3 rendered its saved content but omitted all live linked context for the inaccessible Dev Test incident. Direct incident 65 and SITREP 1 routes returned 404; direct SITREP 2 edit and print routes returned 403. Screenshots: `viewer-own-report.png` and `viewer-source-boundary.png` in the evidence directory.

**Observed limitation:** SITREP 3 still displays the inaccessible primary incident title and link in its report header. The live context and direct incident route are protected, but this does not establish complete linked-incident metadata suppression. A subsequent local controller fix filters joined incident display metadata in list/detail/print views. Forty-four context checks pass, including denied and allowed rendering of all three templates, active/expired/revoked sharing, restricted and voided records, and missing incident permission. Saved link IDs and narratives are preserved; raw revision snapshot inputs are unchanged. The operator uploaded the replacement package and hosted Chrome retesting at 18:07 passed: Viewer SITREP 3 omitted the incident title/link and live context; the Viewer list omitted incident 65 for SITREP 3 while retaining incident 66 for SITREP 2; SITREP 2 retained its authorized header and live context. Administrator print of SITREP 3 retained the authorized incident label; Viewer print remained 403. The denied printable-template case is locally tested, since this Viewer lacks print permission. System Health confirmed zero pending core database updates. Screenshots: `viewer-source-boundary-fixed.png` and `viewer-list-fixed.png`. Existing editor incident-selection behavior is outside this read-only presentation fix.

### Remaining coverage

- Additional shared-account, restricted-record, revoked/expired-share and permission-removal permutations. The existing CERT Viewer, unrelated Dev Test incident/report, source permission fallback and direct edit/print denials passed above; broader permutations retain local coverage where applicable.
- Containing, non-containing, expired/ended/test/inactive weather fixtures and delayed-feed presentation on the host. The current cache had no matching active polygon for the test location; no live provider data was manipulated.
- Authorized approximate-facility fallback and hidden-facility suppression on the host. Missing location and recorded location passed; fallback/hidden behavior retains local coverage.
- Inactive organization/collection fixtures, unrelated incident source records, and lists exceeding 25 records on the host. Local tests cover these boundaries where documented.
- Source-table failure simulation remains local-only. No hosted schema was altered.

## Evidence and release boundary

Screenshots captured during the pass are in the ignored local directory `outputs/sitrep-acceptance-20260926/`: `desktop-context.png` shows the populated assessment before recoverable cleanup; `mobile-context.png` shows the report at the measured 390 CSS-pixel viewport.

The original tested runtime package is `ema-operations-hub-sitrep-context-ftp-20260926-171440.zip`, SHA-256 `be05da0e0de2f7c50e3c127b56e37f28ded78adf7e5c9e466d542f3ee0f271aa`. This acceptance record and roadmap update were written afterward; the tested ZIP remains unchanged.

The replacement package tested at 18:07 is `ema-operations-hub-sitrep-context-ftp-20260926-180614.zip`, SHA-256 `538ce0ebeaa5dd26d4137b09a37fed7c4cd85e6a6f09532245410a0854722c06`. Subsequent acceptance documentation updates do not change that archive.

No milestone version, changelog migration, clean-install package, commit, or push was created during acceptance.

## Milestone acceptance

The user explicitly accepted this milestone on 2026-09-26 after the hosted metadata-fix retest. Core 1.3.55 and changelog-only migration 076 finalize the milestone. The final release package adds version/changelog metadata to the accepted runtime; its upload and migration remain separate from the completed runtime acceptance. Broader untested permutations above are retained as explicit coverage limits.


## Resume checkpoint

Hosted navigation follow-up displayed Core 1.3.55. Migration 076 application was not independently rechecked after final packaging. Navigation polish was uploaded and verified: Document Library search above Agreements, Agency Maps under Maps, and direct NIOSH / Damage Assessments / Weather and Alerts links. No additional milestone changelog was created for this polish. Deployment archives and screenshots remain in ignored outputs for recovery. Fictional records are retained in the states documented above; broader coverage limits remain open for a future session.

