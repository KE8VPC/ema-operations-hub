# Current release status — December 20, 2026

## Current distribution and closure checks

Additional Document Library acceptance on December 20: a separate fresh all-module stage on disposable MySQL 8.4.13 passed 12 acknowledgment report/revision/permission checks and 29 actual-controller save/review/return/retirement checks. This covers stale edits, independent replacement approval after return, reader-copy stability and retained retirement history. Real SQL and permission/session helpers were used with fixture identities and intercepted redirects; this does not establish hosted browser return/deletion-request or account authentication acceptance. See DOCUMENT-WORKFLOW-MYSQL-ACCEPTANCE.md. No runtime change was needed.

Stable and Preview feed verification confirms **build 20261213144318 / version 1.3.57**. The current source repository is public, as requested December 13. The consolidated [December 20 clean-install ZIP](https://github.com/KE8VPC/opshub-releases/releases/download/build-20261213144318/opshub-clean-install-20261220-build20261213144318.zip) is published with verified API digests and full anonymous download; the signed incremental ZIP is unchanged. See CUSTOMER-RELEASE-PREPARATION.md for source/hash and package boundaries.

That exact package passed 8,523 checks including 913 PHP syntax checks and actual all-module setup on disposable MySQL 8.4.13. Module selection/migrations, single-agency setup and paused jobs passed actual-result checks. Subsequent database checks passed: GPIMS actions/journal 52 (fixture provider), local Incident Reporting main-form/concurrency 33, CoCoRaHS reporting/snapshots 16 (synthetic observations), and disabled-module scheduler filtering. Separate disposable databases passed 46 password/passkey-enrollment-state transition checks and 78 authenticator-state checks, using real helpers with session transport adapters.

The old authentication fixtures lacked current passkey dependencies. The CoCoRaHS reporting fixture depended on an absent ignored provider download and the retired global station selection. Tests now load the actual helpers, use synthetic observations/current agency selection, and fail with a nonzero CLI exit on an unhandled error. No runtime authentication or module behavior changed. These checks do not promote Active911 or replace provider/device/print acceptance.

Current hosted installation was not reverified in this pass: the computer-use inventory exposed no Chrome extension session. The December 8 installation receipt below remains the latest recorded direct hosted proof; publication alone is not installation. SSH auto-publication remains disabled. Feed renewal currently runs once daily under the later `f01e605` workflow change; older twice-daily statements below are historical.

## GitHub automation cutover — build 20261208191631

The GitHub-hosted signed-release workflow now validates and publishes eligible main pushes to Preview and Stable, and renews feeds twice daily. Run `48139171869` passed and renewed 18 Preview feeds. The workstation renewal task is disabled; SSH auto-publication remains disabled.

Run `48139831203` published a signed identity-only acceptance package from source `608e944`. The hosted automatic worker installed it with verified database backup 49 and site backup, and completed its HTTPS sign-in health check. Read-back confirmed version 1.3.57 / build **20261208191631**, automatic run complete, no error. No feature changes or migrations were included. The existing site's automatic cron now runs at minutes 7/22/37/52, with the previous crontab retained privately. This verifies explicit automatic-worker execution and the saved schedule; a later timer invocation was not observed during acceptance. Other independent sites require their own local enrollment. See `APPLICATION-UPDATES.md` for restrictions and operation.

## Latest verified result: build 2026113007

This result supersedes the older installed/published statements below. Stable and Preview publish build **2026113007**. The live `ke8vpc.net/opshub` installation completed the normal signed web update from 3005: **120 files, zero migrations**, verified database recovery archive **46** and full-site backup retained in private update storage, followed by successful file-hash and sign-in-page checks. No SSH was used for this installation.

The new Scheduled release checks panel shows enabled status and a successful automatic check at 1:00 PM. Hosting cron discovered the release without manual Check for updates or Run now. A Home-page notification badge was not separately verified. Earlier build 3006 staging correctly refused a historical byte-baseline conflict before production file changes. Corrected 3007 packages use reviewed exact before-hashes and canonical committed after-bytes; unknown local edits still block staging.

The published clean 3007 ZIP passed **8,523 package checks, including 913 PHP syntax checks**, and actual all-module setup on disposable local MySQL 8.4.13. Its installed stage passed 52 fixture-provider GPIMS and 34 EOC/SITREP controller/database checks. Published-artifact convergence checks cover known clean 1905/3002/3004 and reconstructed historical 3005/3006 code profiles; their backup/HTTP adapters are synthetic. Fresh customer-host onboarding, provider/device and native-printer acceptance remain separate gates.

Confirmed installed application: **1.3.57 / 2026113005** on `ke8vpc.net/opshub`, verified read-only over pinned SSH on November 30. All eight cumulative file hashes from signed updates 3003–3005, including generated release identity, match exactly. Published Stable and Preview are also **2026113005**. The consolidated 3004 clean install remains available and can apply the subsequent signed filter-validation update. Earlier statements that installation was awaiting an administrator session are superseded by this direct verification; update execution/backup receipts and browser behavior were not established by the SSH comparison.

## Completed acceptance increments

### Document replacement revision — November 30

Hosted Chrome acceptance completed on labeled synthetic document `TEST-APPROVAL-20261130` (document 1). Admin requested revision and exercised the existing administrator override to authorize a replacement draft. Authorization created revision 2; saving distinct replacement content created revision 3. Admin submitted revision 3 for review. Before approval, reader view still served the unchanged approved revision 1 with its original approval attribution, while management locked the submitted replacement.

A real separate sign-in as OPSHUB Acceptance Test reviewed the replacement. The operator completed Chrome's native confirmation after extension controls stalled on the dialog. Fresh management state then showed revision 3 Approved, the request Completed, disabled editing controls, and an approval-history entry naming OPSHUB Acceptance Test at 2:20 PM. Reader view served saved replacement content as revision 3 with that approver; revisions 1 and 2 remained in management history. The synthetic body's phrase “replacement revision 2” is test text, not the authoritative revision number: the saved/approved record is revision 3. No real policy, agreement, attachment, permission or provider setting changed. This closes the hosted replacement-revision round trip; it does not establish every return/deletion-request permutation.

### GitHub SSH Preview acceptance — November 30

Tracked release identity now exactly matches signed/installed 2026113005. Before alignment, the signed ZIP/feed were verified and application-source differences from its manifest source commit were confirmed absent. All 16 deployment safety tests, the offline signed-package publisher suite and ten application regression suites passed. A fresh workstation schema/health/file comparison passed without writes. The actual [GitHub Preview run 46470988810](https://github.com/KE8VPC/ema-operations-hub/actions/runs/46470988810), source `8a0b6e2`, then passed exact checkout, PHP setup, full source/safety validation, the repository SSH key, schema matching and canonical login preflight. Mode was explicitly `preview`, with no deployment approval. No database/site backup or file apply was performed. This resolves the build-identity/preflight preparation blocker; automatic publication remains disabled pending explicit activation authorization.

### Release tooling and live-file reconciliation — November 30

The workstation publisher now synchronizes GitHub's Stable/Latest release labels after signed-feed verification, supports retrying a failed label operation without rewriting ZIPs/feeds, and leaves Preview, bridge and renewal behavior distinct. Seventeen fixture publisher tests, the offline signed-package publisher suite and renewal orchestration checks passed. Existing build 3005 was repaired and its Stable/Latest metadata verified through GitHub; package bytes were unchanged. No new application build is needed for workstation tooling.

The corrected SSH wrapper completed a read-only preflight: migration ledgers and canonical HTTPS login passed. Before source identity alignment, the Windows checkout comparison reported 520 differences; separate read-only hashing found 510 equivalent after CRLF normalization. The remaining ten were generated release identity, documentation and an excluded preview artifact. The cumulative signed update manifests independently matched all eight relevant installed files exactly. These are source/file checks, not current browser acceptance or proof of update backup receipts. The SSH publisher remains disabled. Its remote helper rejects malformed, regressing or conflicting release identity before backup execution/public-file replacement; 16 offline deployment tests pass, including the actual apply-path refusal with no database/backup subprocess calls. Identity alignment and subsequent GitHub Preview acceptance are recorded above.

### Report filter validation — build 2026113005

Source `6a3ca5a` corrects Incident/Unit report scalar parsing and date validation. The added regression reproduced the array-to-string warning before the fix. Arrays, malformed/NUL-containing dates, fractional/mixed/negative identifiers and integer overflow now receive controlled 422 responses. Valid zero/leading-zero/numeric IDs and the existing unknown-scalar chart fallback remain. EOC and Damage already had strict validation; new regression cases cover all four report types. Local checks: 182 calendar/filter, 58 EOC query/controller, 69 Damage query/controller, 38 CSV/HTTP, 120 report-link, 84 period browser, 112 chart precedence and 25 Incident/Unit scope/timing checks; PHP lint passed. Signed package contains two report classes plus release identity, with zero migrations. Publication is separate from hosted installation; admin updater access remains pending and the SSH publisher remains disabled.

### Consolidated clean install — build 2026113004

Published ZIP source `f1c4a96`: 1,519 files, 5,984,061 bytes, SHA-256 `2c4d28cafe6e4cc9d8c6e45e12ea8d061f2f8f7a470bcb2520fb54a0c48faf62`. The exact archive passed 8,517 package checks including 912 PHP syntax checks and an all-module installation on disposable MySQL 8.4.13. Actual-result checks confirmed setup identity, module/section selection, complete migrations, paused jobs and populated-schema refusal. The installed stage passed 52 fixture-provider GPIMS action/journal checks and 34 EOC/SITREP controller/database checks. Public ZIP/checksum asset digests verified; existing signed incremental ZIP retained. Fresh customer-host/browser onboarding remains distinct.

### Report-link increment — build 2026113003

Signed Stable and Preview build **2026113003** is published from source **72759e9**. It adds Copy report link to all four report pages, preserving the displayed fixed filters and providing manual copying when clipboard access fails. The package changes three files including release identity, with zero migrations. Local checks passed: 106 calendar/report-filter checks, 120 clipboard/fallback/responsive checks and 84 quick-period browser checks, plus PHP lint. Hosted installation is pending because Chrome is signed into the restricted acceptance account. Build 2026113002 remains the last confirmed installed version. See REPORT-LINKS.md for behavior and privacy boundaries.

Signed Stable and Preview build **2026113004**, source **4f18cdb**, follows 3003. Incident and Unit Activity CSVs append a timezone column, their print headers identify timezone, and their report/print responses use private no-store caching. Existing CSV field order, permission checks, formula protection and missing-value handling remain. Exact-column-count CSV consumers must accommodate the trailing field. Validation: 38 actual CSV serialization/local HTTP header checks with synthetic report sources across three timezones, 12 real-renderer incident print cases, 112 chart/print-link browser checks and changed PHP lint. No migrations. Both updates remain available for the administrator updater; the SSH publisher was verified disabled and was not re-enabled. No live installation or hosted acceptance of these increments is claimed.

- Signed Stable update installation with database recovery archive 41 and full-site backup; zero migrations.
- Actual current-ZIP all-module installation on disposable MySQL 8.4.13; selected Weather sections, paused jobs and populated-schema refusal.
- Independent Operator sign-in; administration, backup, GPIMS and export denials; restricted EOC resource/count exclusion.
- Dedicated non-administrator document approver: administrator-authored revision approved independently, reader copy/attribution, locked approved revision, own change-request controls excluded, cancellation retained in history.
- Hosted CSV receipts for all four report routes: populated Incident, Unit and EOC, plus empty Damage. Local parsing matched visible report values.
- GPIMS restock/undo, asset checkout/Good return, quantity checkout/partial/final returns, and Needs-attention maintenance outcome, using labeled test records. Test asset restored available; quantity fixture restored to three.
- Private Windows daily Stable/Preview feed renewal, with its first scheduled execution successful. Requires workstation uptime/sign-in and credentials.

## Scope and remaining gates

- Incident Reporting 1.0.0 is local-only; official NERIS submission is removed from scope. Existing host module remains disabled. Local validation is distinct from enabled independent-user hosted reporting.
- Active911 remains Alpha and disabled pending authorized live provider acceptance or an explicit scope decision. No credentials or provider activation are inferred.
- Agency sharing is configuration-only by explicit earlier decision; cross-install data exchange remains disabled.
- Remaining acceptance: customer-host/browser onboarding, native print pagination/physical printing, saved-photo export, real-device GPS/offline operation, forced provider lost-response retry, other GPIMS return outcomes and isolated hosted restore/interruption recovery. Earlier user deferrals still apply. Existing local tests do not become hosted/device evidence.

No new compliance certification, full-audit completion or provider acceptance is claimed. Historical roadmap entries are superseded where the dated records above establish newer evidence.
