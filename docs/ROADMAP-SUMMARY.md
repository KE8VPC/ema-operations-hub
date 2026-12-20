# OPSHUB — condensed progress and roadmap

## December 20 closure update

Document Library follow-up: native MySQL acceptance now covers acknowledgment reporting (12 checks) and controller-driven replacement return/resubmission/approval plus retained retirement (29 checks). Hosted initial and replacement approval remain separate browser evidence; return/deletion-request browser permutations are still open. See DOCUMENT-WORKFLOW-MYSQL-ACCEPTANCE.md. No application defect or module-version change was justified.

The current signed distribution is 1.3.57/build 20261213144318. A consolidated clean installer from committed source `f01e605` is now published and verified through actual disposable MySQL all-module setup plus focused GPIMS, local Incident Reporting, CoCoRaHS and scheduler checks. Native authentication fixtures were repaired for current passkey dependencies and now pass 46 sign-in transition and 78 authenticator-state checks. CoCoRaHS reporting is reproducible using synthetic observations rather than an ignored historical download. No runtime change or module promotion was needed. The current clean-package recommendation is in CUSTOMER-RELEASE-PREPARATION.md; older build numbers below retain historical context. Hosted update status remains unverified in this pass because no Chrome extension session was available.

## Active work queue — November 30, 2026

This section and [Current release status](CURRENT-RELEASE-STATUS.md) define the current queue. Dated sections below retain historical evidence; they do not reopen completed work or removed scope.

| Work | Current disposition | Remaining boundary |
| --- | --- | --- |
| Single-agency setup | Implemented; current clean package passed all-module local MySQL setup. | Fresh customer-host onboarding remains separate. |
| Signed GitHub updates | Stable/Preview 3007 published and installed with verified backups and post-checks. | Customer web workflow; SSH publisher stays disabled. Unknown local edits remain conflicts. |
| Document Library | Released 1.0.0; independent initial approval, requester cancellation and replacement-revision round trip passed hosted checks. | Return/deletion-request permutations remain local evidence; no production document was changed. |
| Weather, HazMat, Mapping, Utility Outages and dashboards | Release versions implemented; bounded hosted results recorded in feature guides. | Provider continuity and device checks are acceptance, not missing implementation. |
| GPIMS | Module 1.1.0; connector 1.0.0. Write workflows and selected returns have hosted evidence. | Forced lost-response retry and other return outcomes remain separate provider acceptance. |
| Reports and printing | Reports 1.2.2; all four CSV routes have hosted receipts. | Native pagination, physical printer and saved-photo export remain deferred. |
| Incident Reporting | Released 1.0.0 for local drafts, review and prepared packages. | Official NERIS submission is outside scope. Host module remains disabled unless separately enabled for use. |
| Active911 | Only Alpha module: 0.9.0-alpha. | Authorized provider acceptance required before promotion. |
| Agency API sharing | 0.1.0-preparation; intentionally disabled. | Linking/configuration preparation only; exchange requires a separate implementation decision. |
| ePCR | Removed from supported scope. | Preserve legacy recovery records; do not reintroduce installer choices or permissions. |
| Recovery/device exercises | Implemented paths with deferred acceptance. | Isolated hosted interruption/restore and real-device checks; no destructive hosted exercise inferred. |

Lightning/mPING, registration keys and expanded sharing remain future improvements. Do not pull them into release closure merely because older plans mention them. A changelog milestone still requires explicit operator finalization.

### Focused closure regression — November 30

Fifteen successful local suite invocations covered optional reporting scope, document review/approval/change policy/previews, GPIMS inventory parsing, Incident Reporting readiness/local review, module setup/navigation, radar, wind, HazMat catalogs, utility snapshot targets and river snapshot read boundaries. All **692 executed assertions** passed; both Incident Reporting suites include the same 44-check foundation, so these are not 692 unique cases. Tests use SQLite/adapted identity or mocked providers; they do not establish hosted/provider acceptance. Native MySQL suites requiring a disposable installation were not run in this pass. No runtime fix or module promotion was justified by these results.

## Historical checkpoints

## Latest November 30 result

Stable/Preview build 2026113007 is published and installed through the customer web updater: 120 files, zero migrations, verified database archive 46 and site backup, successful hash/login checks. Automatic scheduler discovery and the new scheduled-check status panel were verified. The current clean 3007 package passed committed-byte validation and disposable MySQL setup. Corrected exact-base routes preserve strict conflict checks. Remaining provider/device/print gates below are unchanged; SSH auto-publication remains disabled.

The concise current supported scope and remaining acceptance gates are in [Current release status](CURRENT-RELEASE-STATUS.md). Later dated evidence supersedes older pending statements below; documentation-only commits do not require a runtime deployment.

## November 30 — external-install workflow selected

The operator selected ordinary independently hosted installation behavior, including for ke8vpc.net/opshub: signed GitHub release checks, notification, download, approval, backups and installation through OPSHUB. SSH access is not a routine deployment or acceptance dependency; its auto-publisher stays disabled and reactivation is no longer a pending release decision. Hosting cron independently discovered build 3006 at 12:40 without manual Check for updates/Run now. Its staging correctly refused a historical before-hash mismatch before copying. Correction work uses a higher build with reviewed exact-base routes; no client hash guard is bypassed. Local published-artifact convergence checks cover the known legacy and clean-install profiles; hosted backup/apply acceptance remains separate.

## November 30 — SSH publisher preparation verified

The source release marker is aligned with verified signed/installed build 2026113005, retaining the downgrade/conflict guard. Actual GitHub workflow run [46470988810](https://github.com/KE8VPC/ema-operations-hub/actions/runs/46470988810) passed in explicit Preview mode, including source/safety validation, repository-key SSH authentication, migration matching and canonical login preflight. No deployment or backup was executed. Automatic publication remains disabled until explicitly authorized; this is the remaining activation decision, not an unresolved source/schema/key preparation failure. Stable/Preview distribution remains independent and current at build 3005. Provider/device/print acceptance and disabled interagency exchange retain their separate gates.

## November 30 — independent document approver acceptance

Follow-up: the test account requested revision of the labeled approved document. Its own pending-request page showed cancellation only, without approve/reject controls. Management remained locked and reader view retained approved revision 1 and its unchanged body/approver. The requester cancelled the synthetic pending request successfully; cancelled history is retained and no replacement revision was created. This verifies hosted UI self-review exclusion, reader stability and requester cancellation. Forged decision-POST rejection remains local regression evidence, not a browser mutation attempted during this pass.

Under explicit operator authorization, custom role **OPSHUB Document Acceptance** was created with only `procedures.view`, `procedures.manage`, and `procedures.approve`, then assigned to test user 3. The shared Operator profile was unchanged; test user 3 now has the dedicated role rather than Operator. Admin created synthetic document 1 (`TEST-APPROVAL-20261130`), saved revision 1 and submitted it. A separate real sign-in as OPSHUB Acceptance Test approved that exact revision with synthetic authority/note. History identifies Admin as author/submitting user and the test account as approver. Reader view shows approved revision 1, the unchanged synthetic body and approval attribution; editing remains locked. Direct user administration still returns 403. No real policy/agreement or attachment was changed. Test role/account and labeled approved document remain for review. Evidence: ignored `outputs/document-approval-20261130/`. This closes independent initial document approval and approved-reader acceptance; replacement-revision self-approval/return/deletion-request cases retain separate local-test evidence.

## November 30 — independent Operator acceptance

Additional direct-route checks under that real Operator session returned 403 for data backups, configuration backup/restore, role administration, GPIMS inventory/settings and Document Library administration. The disabled Incident Reporting listing returned 404. No privilege expansion, settings mutation, provider call or operational write was performed. This extends actual hosted denial coverage; it does not establish approver workflow acceptance or authorize changing the shared Operator role.

The operator saved a dedicated test account (user 3, OPSHUB Acceptance Test) through the normal admin form with Operator role. A separate actual password sign-in succeeded. Its Home lacks administration settings and labels unauthorized Weather alerts Restricted. Direct user administration and application-updater requests returned 403. The EOC register remained readable, while direct resource print and EOC CSV export returned 403. Activation 1 showed only the internal test resource with **1 tracked**, excluding both the restricted vehicle and its count (the administrator previously saw two). No operational records or role permissions were altered during these checks. Evidence is ignored under `outputs/operator-acceptance-20261130/`. Account creation/ordinary-user denial and restricted EOC list acceptance are now hosted evidence; independent Document Library approval remains untested. No credentials are recorded here.

## November 30 — hosted CSV receipt acceptance

Chrome completed the actual Incident, Unit Activity and Damage Activity CSV downloads for November 1–30. Local CSV parsing verified one Exercise/Monitoring incident and one submitted unit group with matching 2-minute en-route, 3-minute arrival and 1-minute on-scene values (and 4-minute incident total). Damage exported its expected header and zero rows, matching the empty live report. Combined with the earlier populated EOC CSV acceptance, all four current report export routes have hosted download receipts. This does not establish populated damage export, independent-user authorization, physical printing or native print pagination. No source records were edited. Ignored evidence: `outputs/report-export-20261130/`.

## November 30 — Incident Reporting 1.0.0

Signed build **2026113002** is now published on Preview and Stable and installed on ke8vpc.net/opshub. The updater verified database recovery archive **41** and a full-site backup before copying nine files; zero migrations. Health confirmed the new name/version and preserved Disabled state. The install's source was restored to Stable and its current-build offer verified. This is installation/identity acceptance, not an enabled reporting-role workflow test. Evidence: ignored `outputs/incident-reporting-3002/`. Active911 priority (10), keyword/scope/creation (53) and routing (18) local checks passed again; provider acceptance remains open.

Incident Reporting graduates the existing local-only preparation/review/package workflow to 1.0.0 under the operator's revised scope. Navigation and module labels replace NERIS branding, while pinned reference names, saved identifiers, routes, permissions and original evidence remain. Official submission is unsupported and removed from active scope. Local foundation, readiness, mapping, preparation, review and production-view suites pass; foundation/preparation responsive browser suites also pass. Independent-user hosted acceptance remains separate. No schema migration or automatic module activation. Active911 remains Alpha pending authorized live-provider acceptance; agency sharing stays configuration-only.

## November 30 — Incident Reporting scope supersedes official NERIS submission

The operator withdrew official reporting/submission from project scope and requested relabeling the existing module. Its display name/navigation is now **Incident Reporting**, with local draft, readiness, review and prepared-package wording. Official submission is unsupported, not pending. Existing module ID `neris-reporting`, URLs, permission slugs, database tables, saved evidence and NERIS reference identifiers are retained for compatibility and provenance. Earlier official-submission roadmap entries are superseded. No reports are transmitted, no schema/data changes occur, and this naming change alone does not graduate remaining hosted acceptance or change the component version.

## November 30, 2026 — automatic publisher feed renewal

The trusted Windows workstation now runs **OPSHUB signed feed renewal** daily at 10:00 local time. Its first actual Task Scheduler execution returned zero and privately recorded successful Stable and Preview verification. Existing signed metadata is renewed within three days of expiry through the original publisher; no ZIPs, builds, server code or databases are changed. Signing keys remain local. Workstation uptime/sign-in and Git credentials are prerequisites; this is not an always-online hosted service. See [operating requirements](APPLICATION-UPDATES.md#automatic-feed-renewal--publisher-workstation). Offline orchestration and 13 publisher tests passed. Automatic renewal is now configured and its first run verified; future unattended operation remains dependent on the workstation.

## November 24, 2026 — Stable publication and updater follow-up

The operator authorized publishing version 1.3.57 / build 2026111905 as Stable. Existing documented acceptance limits remain; Active911 and NERIS retain their Alpha/provider gates, and interagency exchange stays disabled.

**Updater channel errors implemented locally:** missing channel feeds, exact-base upgrade paths, ZIPs, and expired signed feeds now have distinct diagnostics through the shared manual/scheduled path. No automatic channel switch or trust bypass. Seven diagnostic, 18 routing, 86 updater-engine and 13 publisher checks pass. Signed deployment and hosted acceptance remain pending. Unattended feed renewal remains separate work.

## November 19, 2026 — EOC resource-request register

EOC Coordination 1.1.0 adds a printable resource-request register with period/status filters, agency-scoped access, restricted-record filtering, shared branding, and flowing long notes. Signed build 2026111905 is installed after verified database backup 38 and full-site backup; no schema changes. Local controller/responsive/print checks and hosted administrator report/filter checks passed with clearly labeled deactivated Test fixtures. Native hosted print preview and restricted-user hosted acceptance remain unverified. See [resource report evidence](EOC-RESOURCE-REPORT.md). This does not declare an overall Stable release or changelog milestone.

## November 19, 2026 — GPIMS hosted writes and activity history

GPIMS 1.1.0 is installed in signed build 2026111903. Activity now has action/result filters and 50-entry pages beyond the former 100-row limit. The live GPIMS 1.0.0 integration passed a synthetic one-unit restock and undo, preserving reference/operator and restoring zero stock. Scheduled history showed repeated successful cron refreshes. Hosted filters/empty results passed; large history and responsive layouts passed locally. Database backup 37 and the full-site backup verified before installation. Exact raw API replay-header acceptance and other live movement types remain separate; see [GPIMS evidence](GPIMS-INVENTORY.md). No overall Stable release or changelog milestone is declared.

## November 19, 2026 — NERIS local acceptance refresh

The local reporting workflow passed 35 PHP suites, 33 native MySQL concurrency/controller checks, 18 native-rendered checks with verified viewport widths and five additional browser suites. Two outdated browser fixture routers were repaired to load the actual local action/response scripts and bundled Bootstrap. The native main-form viewport setup was subsequently corrected and rerun; the earlier 15-check run did not itself establish mobile coverage. This refresh changes tests and documentation only. NERIS remains Alpha pending the hosted-role and official-provider gates listed in [NERIS coverage](NERIS-COVERAGE-AUDIT.md); no transmission or provider acceptance is claimed.

## Current component checkpoint - November 17, 2026

The signed Preview release sequence now covers supported component releases for Help, Reports, Document Library, EOC, Situation Dashboard, Weather, CoCoRaHS, Wind, Rivers, Utility Outages, HazMat, GPIMS and its connector. Build 2026111707 adds Damage Assessment 2.5.0 and Operational Mapping 1.34.4, with stale online assessment edit/review protection and print refinements. See the current [acceptance record](RELEASE-CANDIDATE-20261105.md) for the exact local, hosted, mocked-provider and device boundaries. These component releases do not promote the overall distribution to Stable.

Build 2026111708 adds transactional stale-form protection to the NERIS main reporting draft, including simultaneous first-create handling, with native MySQL and responsive browser acceptance. Expanded Active911 tests cover token concurrency, reviewed coordinates, retained unit sources and single-agency creation. These are local workflow improvements; they do not enable provider transmission or remove the provider acceptance gates.

Build 2026111709 makes reviewed Active911 link changes, timeline appends and dismissals atomic with their review history. Native MySQL fault-injection and lock-conflict acceptance passes 46 checks; existing regression suites pass. This closes a reproduced partial-save failure without activating the provider or changing its Alpha boundary.

Build 2026111710 extends core search with bounded, permission-filtered Previous/Next navigation through all five supported source categories and removes unused agency-selector scans. Native MySQL, SQLite and desktop/tablet/phone Chrome fixtures passed; hosted acceptance is separate. This addresses the core usability and query-work scope alongside component completion.

November 17 Chrome acceptance installed the compatible signed sequence from 2026111706 through 2026111710, with verified database/full-site backups for each hop and zero migrations. Core search paging, backward navigation, query reset, reference detail opening, invalid-page/foreign-agency rejection and desktop/tablet/phone overflow checks passed on the live install. Health reports zero pending database updates and Healthy enabled modules, including Damage Assessment 2.5.0 and Mapping 1.34.4. Reports and its printable summary opened successfully. This is Admin-session/screen acceptance; provider, independent-role and physical-print gates remain separate.

Build 2026111711 adds the next Reports increment: a permission-filtered EOC activation register with current status/classification filters, valid recorded deactivation-duration summaries, branded print output and CSV. Reports and Analytics advances to 1.1.0. Local native MySQL, SQLite, responsive Chrome and Letter/A4 tests passed; [EOC report scope](EOC-ACTIVATION-REPORT.md) distinguishes this from staffing/private logs, historical status reconstruction and provider workflows. No schema change is needed.

Chrome subsequently installed 2026111711/1712 with verified recovery archives 31/32 and full-site backups. The EOC register entry, filters, branded empty print view, Reports 1.1.0 source health and corrected four-card responsive layout passed hosted Admin acceptance. Populated EOC data and CSV correctness remain local synthetic acceptance; browser download completion could not be verified. No operational record or provider setting changed.

Build 2026111713 adds the next Reports increment: scoped damage-assessment activity by server creation date, current workflow/type and incident classification, with separate initial/current verified severity, branded print and CSV. Reports advances to 1.2.0 without a schema change. Location, photos, people counts and private notes are excluded, and both source/report output permissions are required. [Acceptance and data meanings](DAMAGE-ACTIVITY-REPORT.md) distinguish local populated tests from hosted and physical-printer checks.

Chrome accepted the 1713 damage-report installation with verified archive 33/full-site backup, healthy Reports 1.2.0, preserved filters and branded empty print output, agency/date rejections and responsive summary cards. Build 2026111714 adds shared quick calendar periods across all four report forms, retaining current submitted filters and chart choice without schema changes. [Quick-period behavior](REPORT-QUICK-PERIODS.md) and the acceptance record retain the distinction between local populated tests and hosted empty-data checks.

The remaining prerelease components are Active911 call intake, NERIS reporting and optional agency-sharing preparation. Active911 needs enabled, authorized provider workflow acceptance; NERIS needs the separately planned official provider/onboarding/submission work. Cross-install sharing remains disabled pending its separate implementation and acceptance pass, as requested. Previously deferred physical-device/photo/Google-provider checks remain distinct from local tests. The DreamHost dispatcher is configured every ten minutes, its allowed minimum; internal job intervals remain independent and visitor-triggered scheduling can fill gaps.

Chrome then installed 2026111714 with verified database recovery archive 34 and site-file backup. All four quick-period forms passed hosted Admin acceptance, including edited-filter/chart retention, cleared-date replacement, manual dates and concrete output ranges. Desktop/tablet/phone checks passed; Reports 1.2.1 is Healthy with zero pending migrations. Public Preview publication matches the signed feed and ZIP. No operational records or provider settings changed; independent-role, hosted CSV receipt and physical-print acceptance remain separate.

The dated checkpoints below retain historical context and are superseded by this current acceptance record where status differs.

## Customer-release focus — November 5, 2026

The current short list is in [RELEASE-CANDIDATE-20261105.md](RELEASE-CANDIDATE-20261105.md). Installed build 2026110510 was confirmed by a fresh read-only file comparison. The supplied real Google-exported PDF confirms agency branding, tables and three saved charts; the next patch addresses its remaining pagination defects. A fresh hosted export and the previously deferred feature/recovery checks remain distinct from local validation. This pass does not reopen a full security audit or add future API/lightning/mPING work to the release scope.

Subsequent Chrome verification confirmed build 2026110513 and a fresh four-page Google export: the empty Weather summary page is gone, with all missing-data wording, branding, graph notes and timestamp/page fields retained. The hosted outage page now shows all ten selected readings current, including AES Ohio. The outdated SITREP context fixture is repaired and passes 49 checks, including configured-agency access boundaries. Module-settings checks pass locally. The small 0514 follow-up corrects misleading old-ZIP status and the remaining plural-agency Home river-alert wording. See the release checklist for its upload check and the remaining explicitly deferred recovery/device/photo checks.

The operator subsequently reported Utility snapshot HTTP 500. Chrome and the server log confirmed that the destination list referenced a nonexistent SITREP `voided_at` column. The corrected draft-only SITREP filter passes a five-check actual-controller/target SQLite regression after original-code reproduction. Combined build 2026110515 includes this fix and the pending 0514 display changes, targeting confirmed installed build 2026110513 without schema changes. Hosted save/view/attach acceptance awaits upload.

## Latest hosted checkpoint — November 5, 2026

The SITREP feedback pass implements formatted Google document import with native tables/headings, saved embedded photos/charts, saved-revision-only content and unchanged export access checks. It also expands a lone linked-briefing card and wraps incident activity-correction controls inside their card. The combined build 2026110510 targets confirmed hosted build 2026110506 and includes the unuploaded queue feature. Local structural/layout/access tests passed; actual Google conversion/pagination and hosted layout acceptance await upload. See SITREP-FORMATTED-GOOGLE-EXPORT.md.

Numbered local release queues are implemented for build 2026110507, targeting the read-only-confirmed hosted build 2026110506. The feature discovers signed incremental paths, prepares one or all packages privately, takes one explicit sequence approval, and delegates every release to the existing backup/migration/health engine. Missing/ambiguous paths and failures stop progression. Counted notifications, legacy `release.zip` support and numbered publisher output are included. Hosted batch installation/recovery and remote multi-release discovery remain separate acceptance/work items. See UPDATE-QUEUE.md.

The operator verified the local signed-update notifier. Chrome subsequently confirmed build 2026110504 complete, retained backups and no remaining update badge on Home. The report actions are now directly below the incident heading, before the long Situation text. These are bounded hosted checks; release-server and recovery gates remain separate.

The operator then reported a cramped Author column in the incident report's activity timeline. A focused template/layout change reserves space for time, type and author while wrapping the entry text. The next signed patch targets confirmed build 2026110504; hosted display and native print acceptance remain pending until installation. No database changes are involved.

Read-only scheduled-job review traced Home's one failure to the utility-outage job: AES Ohio's saved reading is marked Check failed, while Midwest and Pioneer are current. The outage page correctly reports partial coverage and excludes the failed reading from its total. The specific AES fetch/parser failure is not exposed by that page; no provider refresh or scheduler setting change was submitted.

## Report display follow-up — November 5, 2026

The hosted mock incident revealed horizontal scrolling around long text in the printable report's screen view. The shared layout fix extends the existing print wrapping/bounded-table rules to screen viewing. It passed 180 explicit desktop/tablet/mobile screen checks, the 24-PDF regression with 1,174 checks and targeted visual review. The signed patch from confirmed build 2026110409 to 2026110501 has no database updates; hosted upload/display acceptance is pending. Populated native print preview and physical printing remain separate gates. See REPORT-SCREEN-WRAPPING-20261105.md.

## Current development update — November 4, 2026

The signed application updater, ePCR removal, and ZIP/device-location controls for Wind monitoring are implemented and committed. Chrome verification on November 4 confirmed updater build 2026110409 complete, retained database recovery archive ID 5 and site-file backup, and the uploaded ZIP identified as already targeting the installed build without a new-update prepare button. No updater-specific password/authenticator fields remain. Local development uses signed ZIPs in /updates; release-server mode remains off. Actual backup restoration, interrupted-run recovery and the separate long-term installation remain acceptance gates. Core migrations 115/116 belong to the earlier bootstrap/ePCR work. Wind location lookup needs no schema change. A read-only public lookup for ZIP 45895 succeeded; real device GPS remains a separate check.

Current Help instructions now reflect the combined single-agency administration, automatic-check controls, passkey fallback, signed-update approval and public road-closure permission. This is workflow documentation maintenance, not a new full security audit or a finalized changelog milestone.

### Recorded TODO

- **River Gauges:** Chrome confirmed the **Owning agency:** label absent on November 4. Stored ownership, agency boundaries and access checks are unchanged.
- **Wind Maps / Radar:** November 4 Chrome checks confirmed the Maps wind-station link, rendered station map/arrows, distinct stale/unknown readings, Fahrenheit temperatures, absent manual wind controls, and the NWS Radar expanded/full-screen/restore controls. Other roles, providers, device GPS and polling remain separate. See WEATHER-DISPLAY-ACCEPTANCE-20261104.md and WIND-MAPS-RADAR-VIEWPORT.md.

The older dated checkpoint and acceptance details below remain historical evidence; unconfirmed hosted gates remain open.

## Current checkpoint - October 28, 2026

The permanent configured-agency boundary, manual participating-agency directory and incident records, retired local sharing/workspace endpoints, scoped polling/CAD and configuration/account exports, and optional installation-link preparation are implemented. Core migration 113 was applied by the operator, and the October 26 administrator workflow checks passed; legacy records are retained. Actual cross-install exchange is disabled and requires a separate implementation and acceptance pass. See [SINGLE-AGENCY-SYSTEM.md](SINGLE-AGENCY-SYSTEM.md) for upgrade and recovery boundaries.

See SINGLE-AGENCY-HOSTED-ACCEPTANCE-20261026.md for the bounded hosted results. Document Library supports another local approver and the existing administrator override, but an independent hosted reviewer session remains pending. Forecast snapshot selection and local Bootstrap passed hosted checks October 26. The incident edit GPS control was confirmed present October 28; real phone positioning remains a separate check. This is an implementation checkpoint, not a finalized release or security-audit certification.

Updated October 28, 2026. This is the current short roadmap. Historical implementation notes and the larger backlog remain in [ROADMAP.md](ROADMAP.md) and the individual feature guides. Built and uploaded do not necessarily mean fully accepted on the host.

## Architecture direction update — October 24, 2026

The target is a standalone OPSHUB installation for one agency. Optional interagency sharing will happen through a separately enabled API module that connects independently managed installations. This supersedes the planned multi-agency-per-installation workflow, Site Default Agency, and same-install settings-copy/testing/transfer work below. Those items remain historical discussion, not current implementation priorities. Do not restructure or migrate existing installations without a separately reviewed plan and authorization.

## Current progress

| Area | Progress / remaining acceptance |
| --- | --- |
| Core and agency hierarchy | One configured operational agency is enforced; manual outside-agency participation and combined administration passed bounded hosted verification. Historical data is retained. Optional installation-link preparation remains disabled; actual API exchange is not implemented. |
| Core operations | Incidents, documents/agreements, damage assessments, reports, notifications, EOC/SITREP and agency dashboards are established. Earlier SITREP print fixes were confirmed; the newer report page-break/evidence review remains open for final hosted print/PDF acceptance. |
| Active911 | Existing intake accepted by the operator for now. Device/response expansion remains deferred until authorized access and renewed acceptance are available. |
| GIS | Seven active layers retained; 42.20 MiB saved feature content and no cancelled cleanup candidates. Imports, backups and label review work. Large-layer loading speed is the remaining concern, not database capacity. |
| River gauges / weather | USGS/manual readings, graphs, CSV history, alert levels/actions, snapshots and selected-gauge dashboard tiles built. CoCoRaHS ingestion/station reports and Wind monitoring are built. Broader hosted/live notification and long-running acceptance remains. |
| Logos and performance | Cached navigation/report logo derivatives built and uploaded; original images preserved. Operator confirmed logo loading is now satisfactory; separate print-quality acceptance remains. Gauge status batching passed local equivalence checks (20 gauges: 40 queries to 2). |
| Cleanup and neutrality | Redundant vendor/reference/package-note files removed from source; one-time hosted cleanup tool provided, execution not confirmed. Database/GIS storage diagnostics built. Neutral GIS/weather UI uploaded and operator UI pass recorded; Chrome found old overlay script wording, so script-cache fix was built and included in the subsequent map-default package. Operator confirmed the map-default package and subsequently confirmed GIS is updated. |
| Fresh-install defaults | Neutral OHGO boundary defaults package built. Latest Operational Mapping migration 000_neutral_traffic_bounds_defaults.sql uploaded and applied per operator. Existing settings are preserved. |
| NERIS | Extensive agency/per-unit reporting drafts, structured fields, local review and report preparation built and moved into a module. Full hosted verification and official provider submission acceptance remain; compliance is not yet established. |
| ePCR | Removed by operator request on November 4, 2026. Legacy drafts and identifiers are retained for recovery; no replacement is scheduled. |

## Workflow follow-ups — October 28, 2026

- **Hosted control confirmed: Use my location.** Incident creation and editing have the button. Existing or concurrently typed coordinates require explicit replacement; manual entry remains available. Local desktop/tablet/mobile fixtures cover success, refusal, timeout and race cases. October 28 Chrome verification confirmed the edit-page button is uploaded without requesting location or saving the record. Phone positioning accuracy remains unverified.
- **Hosted behavior confirmed: Optional forecast in Weather snapshots.** New snapshots exclude forecasts by default. Test snapshots 6 and 7 confirmed exclusion and explicit inclusion, station-chart retention, separate forecast provenance/valid times, stale-at-capture warning and printable rendering. Historical snapshots are unchanged.
- **Hosted confirmed: Local Bootstrap.** Runtime CSS and JavaScript load from the installation. Local external-network-blocked fixtures cover all eight layouts at root and subfolder paths. External maps and providers still need their own connectivity.
- **Hosted administrator smoke checks passed: Core hardening and dashboard clarity.** Core/module layouts and core view paths now use validated canonical file resolution; incident reference table names are allowlisted; appearance JavaScript uses the app version in both layouts. Home labels its count as active operational incidents and explains classification exclusions. See CORE-HARDENING-DASHBOARD-20261028.md for checks and deployment limits.

## Immediate next steps

1. Core hardening/dashboard and local Bootstrap passed the recorded hosted checks. A limited baseline CSP is now locally verified and awaiting upload; HSTS is delegated to the hosting provider by operator decision and is not an open application task. A read-only inventory retained all 262 historical migrations, including six byte-identical groups with distinct ledger identities. A future-edit EditorConfig policy avoids SQL/vendor normalization. See SECURITY-MAINTENANCE-20261028.md. This is focused maintenance, not a restarted full audit; broad formatting and compatibility-aware migration consolidation remain separate.
2. Close independent-user acceptance for Document Library approval and least-privilege permissions. Restore and offline-device acceptance remain distinct final gates.
3. Complete focused acceptance of already built Weather, HazMat, Document Library, Utility Power Outages, Operational Mapping and NERIS workflows. Weather administration and common single-agency administrator pages already passed the recorded checks; provider credentials and official submission acceptance are not implied.
4. The October 28 report/PDF fixes passed normal hosted report-view and print-style checks. On November 5, 24 current-source synthetic Letter/A4 PDFs passed 1,174 checks, with six pages visually inspected for evidence placement, long tables, charts, photos, forecast separation and HazMat fields. Chrome generated a two-page hosted empty Incident Volume report preview with charts starting on page two. Data-filled hosted print-preview/PDF and physical printing remain acceptance gates. See REPORT-PRINT-REVIEW-20261028.md.

## Prioritized development - updated October 24, 2026

This order supersedes the October 15 multi-agency/default-agency direction and the older GIS-first list. These are planned increments, not completed features or authorization to deploy. Maintain low-cost PHP/MySQL/shared-hosting compatibility and preserve existing data.

| Priority | Increment | Scope and completion condition |
| --- | --- | --- |
| 1 | Security audit and site-wide hardening | Complete local source review, validate and fix confirmed findings, and finish measured optimization. Include the newly recorded CDN independence, security headers, readable security-sensitive code, line-ending policy, migration ownership/checksum compatibility, view/table validation and cache busting. Keep hosted gates deferred until final testing; close with evidence, remaining risks and backup/restore and permission regression. |
| 2 | Single-agency setup and workflow | Make one agency the sole operational tenant for each installation. Combine site and agency administration appropriately; remove multi-agency selectors and cross-agency workflows from core, modules and plugins. Define installer, first-account setup, agency creation, module settings, and a tested upgrade/data-mapping path before changing existing installations. |
| 3 | Near-completion modules and hosted acceptance | Finish focused acceptance of features already implemented: Weather administration hub and agency/provider settings; HazMat local lookup and reviewed map import; Document Library sections; Utility Power Outages; Operational Mapping imports; and NERIS preparation. The Weather single-link settings hub passed administrator hosted verification October 26; independent permission and provider workflows remain separate. Resolve reported errors, confirm upload/migration needs, and record exactly which workflows pass on the hosted install. Avoid new features during this closure pass. |
| 4 | Report generation and printing | Complete the open print-layout review for SITREPs and other printable reports. Put outlines on a new page where requested; move trigger-alert snapshots, graphs and uploaded evidence to the evidence section; start protected damage-assessment photos on a new page; begin Incident Volume charts on a new page and omit incident listings; size charts/images to fit available page space; prevent orphaned headings/footers. Validate a representative set of short and long reports in browser print/PDF. |
| 5 | Optional interagency incident-sharing API module | After the single-agency boundary is stable, connect independently hosted installations only when both agencies enable the module and explicitly authorize a peer. Scope selected incident data and agreed fields/classifications; define versioned least-privilege endpoints, credentials/key rotation, revocation, audit logging, rate limits, replay protection, conflict handling and outage behavior. Keep source records agency-owned; no central database or silent publication. |
| 6 | Local HazMat reference availability and fixed report evidence | October 29: bundled April 2025 EPA List of Lists main table, local lookup, printable source notes, JSON downloads and explicit fixed incident/SITREP/EOC attachments are built; hosted acceptance is deferred. Attachments require additive HazMat module migration 002. See [catalog scope](HAZMAT-LOCAL-REGULATORY-CATALOG.md) and [fixed evidence](HAZMAT-FIXED-EVIDENCE.md). Next: PAC data if rights/access are established and NIOSH/ERG completeness. |
| 7 | HazMat map import and report graphics | Evaluate SHP and DBZ formats plus protected image/PDF report evidence. MARPLOT export findings remain: DBZ, SHP and KMZ are available; do not claim native DBZ support until format and styling are validated. |
| Later | Other roadmap proposals | Privacy-conscious usage analytics, GIS performance expansion, authorized Active911 expansion, OpenFEMA/Ohio guidance and other lower-priority integrations remain deferred. |

## Site-wide optimization scope - paired with the full security audit

Requested after the operator confirmed 1.3.56 migration completion. This expands the planned audit work package; it does not mean a scan or optimization has been performed.

- Establish representative baselines for slow pages, request timings, query counts, returned bytes and browser rendering on desktop/mobile. Prioritize measured bottlenecks and common workflows on PHP/MySQL shared hosting.
- Review PHP hot paths, repeated permission/module lookups, unnecessary queries, N+1 reads, indexes, pagination and bounded result sets. Validate query plans and preserve original records; do not add indexes or rewrite storage merely on assumption.
- Review CSS/JavaScript delivery, cache invalidation, logo/image derivatives, compression where supported, external resource dependencies and avoidable page payload. Preserve attribution and required license notices.
- Review scheduled jobs/pseudo-cron, job overlap, module/agency-off eligibility, polling duplication, retry/backoff and provider request limits. Keep automated work distinct from human page views.
- Review database/file growth, logs, caches, backups and retention/cleanup controls. No destructive purge, reduced evidence history or discarded rollback copies without explicit scope and authorization.
- Review cross-agency cache isolation, sensitive data caching and authenticated downloads together with security findings. A speed improvement must not widen access or weaken validation, encryption, auditing or backup recovery.
- Deliver separate security findings and performance findings with affected paths, evidence, priorities and before/after verification. Complete role/agency, module-off, upgrade and backup/restore regression plus separate hosted acceptance. No production deployment is implied.

## Major design changes and boundaries

- **Single-agency authority:** each installation owns and administers one agency. Preserve individual identities and audit attribution while combining Site Administrator and Agency Administrator controls where appropriate for that installation. Remove cross-agency selectors and multi-tenant assumptions from the standalone workflow.
- **Local defaults:** installation-wide provider/service defaults stay under that installation's administrator. Agency operational settings remain local to its single agency and are never silently shared or updated through the API.
- **Interagency API sharing:** make it an optional module that is off until both peers enable it. Each agency hosts and manages its own installation. Require explicit partner setup and mutual authorization; scope incident sharing by record, fields, classification and permitted actions; support revocation, least-privilege credentials, audit history and privacy review. Do not transfer credentials or encryption keys, or treat shared records as locally owned without an explicit import workflow.
- **Encryption:** assess selected sensitive fields and attachments using per-agency data keys, protected separately from database-only backups. Define key wrapping/storage, restoration, rotation, administrator support access and failure behavior before code. Database theft and running-application compromise are different threats. Preserve a recoverable backup design; encryption is not a replacement for authorization or auditing.
- **Chemical evidence:** use a shared versioned reference catalog with agency-owned notes and report snapshots. Do not copy the bundled CAMEO database wholesale: its installed terms restrict specified third-party data. The live iframe is external-only, and local CAMEO/DBZ inspection did not implement an importer. Full offline resilience also requires downloaded/offline references when OPSHUB itself is unreachable.
- **Release gate:** complete permission/agency regression, backup restoration, module-off behavior, the full security audit and prioritized site-wide optimization checks before describing the platform as a release candidate. No approved development budget exists; avoid unnecessary services and subscriptions.

## Later / blocked work

- Utility outage monitoring and reporting snapshots are built; expand provider coverage only after source/access review. AEP/Mid-Ohio/municipal coverage remains investigation. See [source registry](UTILITY-OUTAGE-INTEGRATION-PLAN.md).
- Active911 devices/responses and run-time ingestion after authorized access is available; continue live keyword acceptance meanwhile.
- CoCoRaHS ingestion is built; further provider/geographic selector work and long-running acceptance remain separate follow-ups.
- Site-to-agency and agency-to-member email and shared-dispatch opt-out. Site notice banner built October 12, 2026; hosted acceptance pending.
- **Installer first-account workflow:** the October 12 Single agency / Multi-agency selector design is superseded by the October 24 standalone single-agency direction. The redesigned installer should configure one agency installation and create the initial account with the combined administration responsibilities; migration of existing multi-agency installations requires separate planning.
- Standalone River Watch PHP/SQLite is tracked in its separate workflow. Maintain deliberate compatibility/porting notes; do not merge its runtime into OPSHUB.
- Optional reviewed audio transcription, OpenFEMA data research and MARPLOT/CAMEO mapping integration.
- Ohio EOP/reporting guidance and sourced suggested next steps; ongoing plain-English help and About maintenance.

## Installer profile workflow — historical proposal superseded October 24, 2026

The former Single agency / Multi-agency profile design below is retained as history only. The current target is a standalone single-agency installation with optional interagency sharing through an API module. Do not implement the multi-agency selection flow from this historical section.

The former dual-profile details are retained in historical discussion only and are not current design requirements. The new installer target is one agency per installation, with the initial account receiving the intended combined administration controls. Any migration of current multi-agency installations must preserve identities, records, permissions and audit attribution through a separately tested upgrade plan.

Cost principle: no approved development budget. Prioritize low-cost/open-source solutions, efficient PHP/MySQL, shared-hosting compatibility and existing functionality. Inventory Management, Building Inspections and Rig Checks remain outside the current scope.

## Optional Incidents and Weather administration — October 12, 2026

Incidents moved to an optional platform/agency module with manual and automatic creation guards. Weather agency administration now has a landing page and separate Alerts, River gauges and CoCoRaHS settings pages. Local validation completed; hosted acceptance pending. Existing records are retained.

## Utility Power Outages preview - October 13, 2026

Implemented an optional agency-controlled module for AES Ohio, Midwest Electric and Pioneer Electric county feeds, a cached map, manual observations, dashboard totals and source status. No provider or location is selected by default. Module migration and hosted acceptance remain required. Next update implements fixed outage evidence for incidents, SITREPs and EOC activations, including a provider count chart. Initial module accepted; this reporting update awaits hosted acceptance. Future work: notifications, automatic incident creation, historical charts and additional providers after their feed and usage terms are verified.

## Wind and conditions - October 14, 2026

Implemented the Wind and conditions subsection of Weather: agency-selected NWS stations, observed speed/direction/gusts and available temperature, separate hourly forecasts, manual observations, station maps with downwind arrows, saved speed/gust history graphs, dashboard monitoring and fixed Weather reporting evidence. Polling remains opt-in and respects agency/module deactivation. No default location is chosen and no chemical threat zones are calculated. Local validation and live NWS parser checks completed; hosted acceptance awaits upload.

Future chemical work remains: validate real ALOHA KML exports and preserve scenario inputs, hazard thresholds and modeled zones. Independent dispersion modeling requires a separately validated engine and release/chemical/atmospheric inputs beyond wind data. Additional weather sources, including direct aviation observations and agency instruments, remain future adapters.

## Full security audit - started October 15, 2026

Treat this as a release-candidate gate. Existing focused fixes and permission tests do not establish a completed repository-wide audit.

- Review login, sessions, two-factor authentication, password recovery, agency isolation, secondary memberships, custom roles and Site Administrator agency switching.
- Review uploads, previews, downloads, public links, backups/restores, installation and updates; SQL injection, cross-site scripting and request-forgery protection; external requests, credentials, scheduled jobs, disabled-module access and sensitive logging.
- Produce a written findings report with severity, affected files, evidence, fixes and verification results. Separate validated vulnerabilities from hardening suggestions and unresolved questions.
- Verify fixes with focused regression checks. Track hosted role/access and deployment configuration checks separately from local code review; use authorized development accounts and fictional records.
- Record remaining risks before release. This audit does not establish HIPAA, NERIS or other compliance certification.

Status: in progress under subsequent user authorization. The initial source review identified session-rotation revocation, shared 2FA attempt-budget and restricted damage-assessment access issues. A focused patch addresses these boundaries, including field-sync incident/assessment binding; 52 local behavioral checks, 43 default-agency checks and 13 authorization performance checks pass. Hosted acceptance, remaining repository coverage and measured site-wide optimization remain pending. This is not a completed audit or release-candidate declaration.

## HazMat tools and shared search - October 15, 2026

Built an optional agency-controlled HazMat reference workspace using existing local NIOSH/ERG lookup, official external CAMEO resources and reviewed MARPLOT file exchange. Added core search for accessible incidents, approved documents/policies, EOC activations and enabled reference indexes, with server-side agency/role filters. Local MySQL, permission, migration and browser checks passed. A supplied MARPLOT KMZ with a bare `Document` root now parses locally into four valid features; hosted upload/review acceptance remains pending. OPSHUB accepts KMZ containing one KML document, KML and GeoJSON; Shapefile/DBZ importing is not supported. See [setup and limits](HAZMAT-AND-HUB-SEARCH.md). Independent plume calculations and the full security audit remain separate future work.

HazMat navigation follow-up: HazMat and Document Library now have separate main-navigation entries. HazMat searches accessible approved agency documents alongside chemical references; Document Library exposes type shortcuts. No additional migration.

Compact navigation and HazMat follow-up: compact sidebar/search form and an explicitly requested live CAMEO UN/NA printable viewer with separate-tab fallback built October 15, 2026. Local browser/input checks and live sandboxed UN1017 loading passed; hosted acceptance pending. It is external content, not local redundancy or saved report evidence. No new migration.

Weather navigation cleanup: the monitoring overview remains under Weather; agency Weather configuration is labeled Agency Weather settings and placed in Module administration. Both admin/ and agency-admin/ module links are classified as settings, with existing module and role filters retained. No routes, data or migrations removed. Four local placement/permission checks and PHP syntax checks passed; hosted acceptance pending.

Document Library section pages built October 15, 2026: Forms/templates, Plans, combined Policies and procedures, and Checklists now list existing accessible documents with search, pagination and empty states. Added landing-page shortcuts and removed SOP from procedure labels. Existing types, agency scope and approval history are preserved. No migration. See DOCUMENT-LIBRARY-SECTIONS.md; hosted acceptance pending.

## Consolidated milestone 1.3.56 - October 15, 2026

User authorized About/changelog refresh and source checkpoint. Core 1.3.56 and migration 111 record agency workspaces, monitoring/evidence, HazMat/Search, navigation and document sections as one development milestone. Outstanding hosted acceptance, full security audit, DBZ conversion and local chemical-reference expansion remain separate. See RELEASE-1.3.56.md. Current cumulative output replaces older generated update packages; no hosted deployment or fresh install performed.

Historical implementation note: Site Default Agency first increment was built October 15, with explicit designation, per-administrator opt-in and quick return/entry controls. This capability remains in the current code but is superseded by the October 24 standalone single-agency target; future work must address its replacement/removal and migration safely. See SITE-DEFAULT-AGENCY.md for the historical implementation record.

Dashboard audit follow-up October 15: RSS refresh parent-dashboard authorization corrected across viewer tile endpoints. Local original-code reproduction and 63 access/query-count checks pass after correction; nine existing profile checks pass. Eight-tile RSS fixture reduced from 10 reads and four unrelated metric calls to three reads and none. Full tile/source hydration uses two reads, excluding metric work. Google/Weather/automation and provider-client source review found no additional confirmed issue in the completed paths. Remaining importer/render/deployment coverage, hosted acceptance and full audit remain pending.

Field-device audit follow-up October 15: field sync and selectors bind enrollment to the effective reporting agency before receipt/conflict/write. Agency enrollment now supports active secondary members without changing their primary agency. Shared-incident reporting and Site Administration global device management remain available. Original-code reproduction, 26 field workflow checks and 52 earlier security regressions pass locally; hosted/device acceptance and full audit remain pending.
