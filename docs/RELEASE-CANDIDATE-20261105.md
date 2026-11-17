# November 5 customer-release checklist

This is the current release-preparation checkpoint. Earlier dated feature notes remain historical evidence. No changelog milestone has been finalized.

## November 17 Help and reporting release

- Help and How-To Center 1.0.0 adds current signed GitHub release checks, numbered update queues, hosting-account scheduling guidance and GPIMS inventory movement instructions. Its existing controller/integration suite passed 27 checks for the starter extension, search, escaping, enabled-module filtering and printable content. Browser checks covered integration guides and print output. The new GPIMS guide follows module and view permissions.
- Reports and Analytics 1.0.0 covers the incident-volume and unit-activity reports, with their existing print and CSV output. Both now scope contributing narrative rows to the configured agency, including for administrators. The regression fixture reproduced an unrestricted legacy-agency narrative affecting local timing before the correction. The updated fixture passed 25 checks on MySQL 8.4 and separately on SQLite. CSV exporter checks passed 350 cases across reporting and related modules.
- The current hosted browser returned the module-unavailable page for Help and Reports. This pass verified these changes locally and retains earlier hosted reporting evidence in the roadmap. Scheduled report delivery, additional report types, physical printing and independent-user hosted acceptance remain separate work. No operational records or database schema changed.
- The EOC staffing directory now requires current agency scope for ordinary managers in addition to the installation boundary. Its 18 local checks cover empty/revoked scope, legacy agency membership, inactive accounts, administrator scope and retained historical staffing names. Help also hides CoCoRaHS guides when that section is disabled and describes local document approval and configured-agency recovery. EOC remains alpha pending its broader current workflow acceptance.
- Document Library 1.0.0 covers its existing controlled revision, local approval and attachment preview workflows. Six local suites passed 128 checks for management visibility, change policy, approval authority, independent local approval and preview delivery/rendering. The approval and review forms passed Chrome desktop/mobile checks. Agreements and denied-review messages now use local-review terminology. Independent hosted approver acceptance remains open. A refreshed SITREP fixture separately passed 38 validation, ownership, save/update, historical revision and display checks; it also reproduced the configured-agency owner when a legacy agency was posted.

## November 16 module acceptance on the ke8vpc.net installation

- River Gauges 1.0.0 covers configured agency monitoring, manual history and reporting. The disposable all-module MySQL installation passed 132 ingest, stale-data and threshold, action and notification-queue, snapshot, and CSV checks. Earlier hosted checks showed successful USGS polling. The optional ToltHawk card still displays an archived reference only. Real alert email delivery was outside these fixture checks.
- HazMat 1.0.0 covers the local EPA catalog, linked reference modules, and fixed incident and reporting evidence. Prior hosted checks opened HazMat and the EPA lookup. Local coverage includes 114 catalog checks, 71 evidence and revision checks, 36 incident-link permission checks, and 60 MySQL search checks. The search fixture verifies the configured agency remains the boundary even with a surviving legacy agency membership. The 14 PubChem checks used offline fixtures, and PubChem remains an optional online lookup.
- Weather and Weather Alerts 1.0.0 cover monitoring, NWS checks, radar and saved reporting evidence. The disposable MySQL 8.4 suite passed 71 checks covering a fresh schema, upgrade from legacy modules, the configured-agency boundary, job pause and resume, and report evidence. Local radar, optional forecast and public-alert checks also passed. The hosted workflow previously showed successful weather jobs. Windows checkouts now preserve LF for the paired legacy and consolidated SQL files so the original migration checksums match.
- Utility Power Outages 1.0.0 graduates its selected-provider monitoring and fixed snapshot workflows. Hosted evidence includes successful scheduled polling, current selected readings and the earlier outage snapshot acceptance. The disposable MySQL 8.4 suite passed 58 parser, cache, legacy-agency isolation, snapshot and report checks using fixtures. Coverage remains limited to configured providers and counties, and manual observations are shown separately from provider totals.
- Emergency Response Guidebook 1.0.0 and Safety References and NIOSH NMAM 1.2.2 graduate their reference workflows. The current hosted check confirmed ERG search by UN number, material details and source citation, and the recorded edition validation for 2,767 material rows and 64 guides. It also confirmed NIOSH search by CAS number, record details with the official source and its individual verification status, and catalog administration. Earlier acceptance of incident linking, export, catalog imports and Green Table review is recorded in the roadmap. This pass made no hosted record changes, reran no imports, and leaves Green Table calculations disabled and source and verification states intact.
- First 1.0.0 component releases: CoCoRaHS, Wind and Conditions, GPIMS, and GPIMS Inventory Connector. Hosted CoCoRaHS returned a successful 15-observation import and a populated station print view. Hosted Wind showed station observations, Fahrenheit readings and separate forecasts. The hosted GPIMS scheduled action completed a read-only inventory refresh of 116 items; submitted stock movements were accepted against a disposable GPIMS deployment. Live inventory write acceptance and extended unattended GPIMS operation remain open.
- The overall application stays on the Preview channel while the new release receives hosted acceptance. NERIS official submission, Active911 provider acceptance on this installation, device/recorder tests, and standalone agency data exchange remain separate milestones.

- Build 2026111609 rendered the Weather overview, CoCoRaHS, Wind, Radar, Weather snapshots, River gauges, HazMat and local EPA lookup, Document Library and its four sections, Utility Power Outages and snapshots, Maps and Imports, Damage Assessments, EOC and Reports. This was signed-in administrator page acceptance. Module administration showed zero pending migrations and zero recorded module failures. Active911, NERIS, Pager Audio and agency API sharing preparation were disabled on this installation.
- Hosted job history showed successful CoCoRaHS, NWS alerts and wind, USGS, utility outages and OHGO runs. GPIMS had an enabled sync job with visitor triggering off and no recorded run. Its hosted manual action returned HTTP 422 because the registered job was absent from a separate list of manually runnable jobs. The follow-up uses the same registered job list for the action and its button and adds opt-in visitor triggering in GPIMS settings. Automatic GPIMS execution still needs hosting cron or an administrator's visitor-triggering choice.

## November 16 Preview and recovery follow-up

- DreamHost cron installed signed Preview build `2026111505` on the ke8vpc.net installation at `/opshub`. The run verified the database and site-file backups, applied zero migrations, and checked the HTTPS sign-in page. The operator subsequently confirmed the passkey help update on build `2026111602`. Stable remains unpublished.
- The locally validated clean-install Preview ZIP starts at `2026111601`. Its separate signed upgrade path to `2026111602` was discovered and staged against the archive's exact files using the public GitHub feed.
- A disposable PHP 8.5/MySQL 8.4 install created and verified real encrypted database and site-file backups for a signed code-only update. An intentionally failed health check put the update into recovery. The independent recovery CLI restored the prior files, verified the original build, cleared its maintenance marker, and preserved a MySQL record and uploaded file. This rehearsed code rollback with real backups and an injected health failure. Hosting recovery and restoration of a hosted backup remain open.

## November 15 local MySQL follow-up

- MySQL 8.4.13 accepted two clean installs staged from commit `ef099f6`, with core modules only at the domain root and all available modules under `/hub`. The installer completed the selected migrations, left scheduled work disabled, and refused to overwrite the populated schema.
- The existing customer ZIP for build 2026110515 matched its published SHA-256 and passed a separate all-modules install on the same MySQL version. The ZIP still contains its original November 5 source. See [Customer clean-install candidate preparation](CUSTOMER-RELEASE-PREPARATION.md) for the exact artifact.
- The setup administrator signed in on the staged current source, created the first agency, received the local Agency Administrator role alongside site administration, and was prevented from creating a second agency. The installer template also passed 78 browser checks at desktop, tablet, and phone widths.
- The application backup vault passed 16 checks, including encrypted archive access, scope, retained uploads, and round-trip preservation of Unicode, binary values, and decimals. The recovery CLI passed three checks on a separate empty local schema, including disabling recovered scheduled jobs and refusing a second restore into the now-populated target.
- The signed update queue passed 44 local checks with synthetic backup, migration, and health adapters. The document review and approval authority suites passed 40 local checks. The intended-host clean installation, hosted update and interruption recovery, independent hosted approver, and previously deferred photo and device checks remain open.

## Confirmed on the host

- Chrome confirmed installed build **2026110515**, version 1.3.57, with its update sequence complete. Database recovery archive **16** and full-site backup retention were displayed. Both retained numbered/legacy ZIPs are correctly labeled installed or older. No production deployment or migration was performed by the agent during this verification.
- A fresh Google Docs copy of the saved test SITREP was exported to PDF and all **four pages** visually reviewed. Agency branding, reporting details, all eight explicit empty narrative states, two river graphs with their notes, the precipitation graph/table, custom footer and correctly evaluated Page X of 4 fields are retained. The empty Weather summary page and timestamp-only final page are gone. The saved Hub report remains revision 1; the Google copy is independent. This report contains no saved photo.
- The hosted utility-outage page showed **all ten selected provider/county readings current**, including AES Ohio, Midwest and Pioneer. The prior current-feed failure is no longer present in that view. Its original cause remains unknown; the agent did not trigger polling or change configuration. Coverage still represents only configured providers/counties.
- Current Home correctly excludes the fictional Exercise incident from the operational incident count. The earlier report/correction-form fixes remain installed. An independent role session was not used in this pass.

## Installed corrections

Combined build **2026110515** targets installed build 2026110513 and changes four runtime files, including build identity, with no database changes. It supersedes the uninstalled standalone 0514 ZIP:

- Verified uploaded ZIPs targeting an already installed or older build display **Installed or older**, even after the anti-replay floor advances. Package/signature verification still runs, and future incompatible releases are still excluded from the install chain.
- Home's empty river-alert message reads **No enabled river gauge alert levels.** Stored agency scope, access checks and alert evaluation are unchanged.
- Utility Power Outages snapshot destinations use the correct draft-SITREP filter rather than a nonexistent `voided_at` column. Chrome/server-log evidence and local original-code reproduction confirmed the library's HTTP 500. The real controller/target regression passes five checks after the fix. See UTILITY-SNAPSHOT-DESTINATIONS-FIX.md.

Install this signed patch through Application updates. The required review checkbox introduced in 0513 should now be used for approval. Existing administrator/session/CSRF/signature and verified-backup requirements remain. Afterward, check the historical ZIP label, Home's river-alert message and Utility snapshot library/save workflow.

The operator installed this combined build. Hosted follow-up confirmed the snapshot library and its existing test snapshot/chart, and attachment to the fictional incident with the same saved readings/chart in its printable report. The test attachment is retained. Actual SITREP/EOC attachment remains untested; their destination choices were displayed. See the fix guide for details.

Photo testing was explicitly deferred by the operator. The attempted synthetic-image chooser timed out before selection; no image was uploaded and no saved SITREP was edited. The prepared image is a local test fixture only. The browser extension file-access setting remains a prerequisite if this test is resumed.

The local Document Library review-policy/controller suite passed 20 checks, approval-authority suite passed 20 checks, and authority-form validation/layout checks passed at desktop/mobile widths. These are SQLite/synthetic checks; an independent hosted approver session remains separate.

## Customer handoff package

A clean-install candidate for a new empty folder/database is built at version 1.3.57 / build 2026110515. It contains the current runtime plus the queue operating guide, with no local credentials, private signing key or operational records. The packager now requires the reviewed build ID and uses exact committed bytes to avoid Windows line-ending mismatches in future signed updates. Its 1,468-file archive passed 8,223 independent checks, including all 873 PHP files; installer selection passed 78 root/subfolder responsive browser checks. See CUSTOMER-RELEASE-PREPARATION.md for filename, source commit and hash.

Native MySQL installation on an empty customer/test host remains required. This tooling/documentation-only pass does not require another update on the existing hosted build 2026110515. A customer candidate package is not a finalized changelog milestone or a declaration that deferred hosted/device checks passed.

## Local verification supporting this checkpoint

- Formatted export: 47 checks, including eight empty sections from the real report template. Export-controller authorization: 19 checks. OAuth lifecycle: 45 checks. Context/reference handling: 49 SQLite/synthetic checks, including configured-agency boundaries and disabled-incident metadata suppression.
- Report screen layouts: 198 desktop/tablet/phone checks. Correction forms/briefing cards: 54 checks. Browser printing: 1,180 checks across 24 Letter/A4 PDFs. Six report route/link permission pairs passed static checks.
- Module settings: 15 obsolete-form/CSRF/navigation checks and 231 responsive single-agency interface checks.
- Update approval/session gates: 118 checks. Single-update UI: 479 checks. Queue UI: 129 checks. Queue/catalog/engine: 44 real-signature/disposable-file checks, including retained old ZIP status and continued rejection of incompatible or corrupt packages. Backup/migration/health adapters in those engine scenarios are synthetic. The 75 updater contract/recovery checks also passed in the prior checkbox pass.
- The latest patch receives PHP syntax and package inventory/baseline checks. Native MySQL integration was not rerun: no listener was available at the guarded local test port 33317 and Docker's local engine was not running. Existing databases and production configuration were not used for substitute testing.

## Retained acceptance items

These are the previously deferred checks, not newly discovered defects or a restart of the completed source review:

1. A real Google export containing a saved photo — explicitly deferred by the operator; physical printing when available.
2. An independent local Document Library approver session.
3. A hosted multi-release batch, interrupted-run recovery and isolated backup restoration. Successful backup creation does not establish restoration.
4. Real-device GPS and offline field workflows.

Remote multi-release discovery, inter-install API sharing, lightning and mPING remain future scope. Record any customer-specific feature deferrals before handoff. Keep these evidence boundaries when preparing release notes or finalizing a milestone.
