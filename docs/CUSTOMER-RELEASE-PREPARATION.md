# Customer clean-install candidate preparation

## Current recommendation — December 20, 2026

Use [opshub-clean-install-20261220-build20261213144318.zip](https://github.com/KE8VPC/opshub-releases/releases/download/build-20261213144318/opshub-clean-install-20261220-build20261213144318.zip) for an empty destination and database. Source `f01e6053f225f293af9e4c8c123b328331394ad7`, version 1.3.57/build 20261213144318; 1,520 files; 5,988,305 bytes. SHA-256: `b59e56be43880dd5c5191a87e1c21fb19856489d7e42b0118b9a40663c2ed2c4`. GitHub asset digests and the complete anonymous download were verified. The existing signed incremental release ZIP was not changed.

The exact archive passed 8,523 independent package checks including 913 PHP syntax checks. Its actual installer completed against disposable local MySQL 8.4.13 at the guarded loopback port, using `/customer` as the installation path and all selectable modules. Actual-result checks confirmed the single-agency mode, one setup administrator without a prematurely created agency, selected modules/Weather sections, complete core/module migrations, paused scheduled jobs/pseudo-cron, empty CAD intake and refusal to overwrite a populated schema.

The disposable stage then passed 52 GPIMS action/journal checks with fixture provider replies, 33 local Incident Reporting controller/native concurrency checks, 16 synthetic CoCoRaHS report/snapshot checks and the disabled-module scheduler suite. Real Auth/SessionRegistry and TwoFactor helpers separately passed 46 and 78 MySQL state-transition checks using isolated databases and session transport adapters. These are local installation/database checks, not fresh customer hosting, live provider, physical device or native-printer acceptance.

Existing sites use their signed updater; do not overwrite them with a clean-install ZIP. New independent sites require their own provider configuration, update enrollment and hosting scheduler. Active911 remains Alpha pending authorized provider acceptance; agency exchange remains disabled preparation and official NERIS submission is outside scope. Older recommendations below are historical.

## Current recommendation: clean build 2026113007

This supersedes the older package recommendations below. Download [opshub-clean-install-20261130-build2026113007.zip](https://github.com/KE8VPC/opshub-releases/releases/download/build-2026113007/opshub-clean-install-20261130-build2026113007.zip): source `18aa157`, version 1.3.57, 1,520 files, 5,986,827 bytes. SHA-256: `4db37bc6e007ccdc1d2a37f5d9edab97403fc1635f6de3739556e4f98c573579`. Public ZIP/checksum asset digests verified; immutable incremental ZIP retained.

The exact archive passed 8,523 independent checks including 913 PHP syntax checks and actual all-module installation on disposable MySQL 8.4.13. Result checks confirmed single-agency setup identity, module/Weather selection, complete migrations, paused jobs, empty CAD intake and populated-schema refusal. The stage passed 52 fixture-provider GPIMS and 34 EOC/SITREP controller/database checks. These do not establish fresh customer-host, provider, device or native-printer acceptance.

Use only with an empty destination and database. Existing sites use signed Application updates and reviewed exact-base routes. The live install completed 3005-to-3007 with database archive 46 and full-site backup, no migrations, and file/login post-checks. SSH publication stays disabled. For future before-hashes start with the canonical clean 3007 manifest and overlay only newer signed manifests; never overlay older historical raw-byte inventories. Unknown local edits remain conflicts.

## Current Stable clean install — November 30, 2026

The current fresh-install package is **[opshub-clean-install-20261130-build2026113004.zip](https://github.com/KE8VPC/opshub-releases/releases/download/build-2026113004/opshub-clean-install-20261130-build2026113004.zip)**, source `f1c4a96`, version 1.3.57/build 2026113004. It consolidates the earlier installer plus reusable report links, Incident/Unit CSV and print timezones, and private no-store report responses. Inventory: 1,519 files; 5,984,061 bytes; SHA-256 `2c4d28cafe6e4cc9d8c6e45e12ea8d061f2f8f7a470bcb2520fb54a0c48faf62`. The public Stable build release contains the archive and checksum; API asset digests verified. Existing signed incremental ZIP bytes were retained.

The exact archive passed 8,517 independent package checks including 912 PHP syntax checks and completed an all-module install on disposable local MySQL 8.4.13. Actual-result checks confirmed setup/single-agency identity, all selected modules and Weather sections, completed migrations, disabled scheduled jobs/pseudo-cron, empty CAD intake and refusal to overwrite the populated schema. The installed stage also passed 52 GPIMS action/journal checks with fixture provider replies and 34 EOC/SITREP controller/database checks with injected test identity. This is local installation acceptance, not a customer-host installation or live-provider result. Operational records and credentials were confined to ignored disposable outputs. The earlier 3002 package below is retained as history.

Use the clean ZIP only with an empty destination and database. Existing sites use signed Application updates; 3005 follows the 3002 → 3003 → 3004 sequence. Read-only pinned SSH verification on November 30 confirmed ke8vpc.net/opshub at 3005 and exact hashes for all eight cumulative update files. This supersedes the earlier pending-installation statement; current browser workflow and updater backup receipts were not verified by this comparison. GitHub now labels build 3005 Stable/Latest, consistent with the signed Stable feed. CSV consumers requiring an exact field count must accommodate the appended Incident/Unit `timezone` column.

### Previous consolidated installer — build 2026113002

`opshub-clean-install-20261130-build2026113002.zip` is published on the [Stable build release](https://github.com/KE8VPC/opshub-releases/releases/tag/build-2026113002), replacing the November 19 artifact for new installs. Source `ac52628`, version 1.3.57/build 2026113002; 1,518 files, 5,982,960 bytes; SHA-256 `f4ec27b4cc2843d1777e38a92eb85f679171881c59e17b75ddadbc95b93c7476`. Includes the updater diagnostics maintenance fix and Incident Reporting 1.0.0. Existing signed update ZIP is unchanged.

Independent validation passed 8,512 package checks including 912 PHP files. That exact archive completed a fresh all-module install on disposable MySQL 8.4.13. Actual-result checks verified setup identity/single-agency mode, every selected module and Weather section, migration completion, paused scheduled jobs and refusal to overwrite the populated schema. The local container was stopped afterward. No customer/production setup was executed. Independent-user, customer-host/browser, device and remaining print/recovery acceptance remain separate; Active911 remains Alpha. Adjacent local manifest/build/hash receipts remain ignored, and published ZIP/checksum asset digests were verified through GitHub.

## Current candidate — November 19, 2026

November 30 local installation acceptance: the exact published build 2026111905 ZIP was extracted into a new ignored stage and installed with all selectable modules against a disposable MySQL **8.4.13** container bound only to `127.0.0.1:33317`. The actual installer completed. Result checks verified one setup administrator, no premature agency/membership records, single-agency mode, all core and selected-module migrations, all selected Weather sections including CoCoRaHS, disabled scheduled work/pseudo-cron, empty CAD intake, and rejection of a repeated install without overwriting the administrator. This closes native all-module package installation acceptance locally; fresh customer hosting and browser onboarding remain separate.

On this disposable installation, 52 GPIMS action/journal checks passed with fixture provider replies, followed by 34 EOC/SITREP controller/MySQL workflow checks with injected setup-administrator identity and intercepted redirects. These are local native database results, not live-provider or independent-user hosted acceptance. No production database, credentials or uploaded files were used. The test container was stopped afterward; generated local configuration is confined to ignored `outputs/clean-acceptance-1130/`.

- ZIP: `outputs/opshub-clean-install-20261119-build2026111905.zip`
- Version/build: **1.3.57 / 2026111905**; committed source `6cb7eea`.
- Inventory: **1,517 files**, **5,980,438 bytes**.
- SHA-256: `3a31e219e4a508c5ae4c9befbdca37bc871447a62a425abbb2c288d138d88aab`.
- Independent validation passed **8,506** content, committed-byte, privacy, and identity checks, including syntax validation of **911 PHP files**.
- Includes the completed component work through the EOC resource-request report and GPIMS activity history. This is the current clean-install candidate; the November 5 receipt below is historical.
- No installer, database setup, provider request, upload, or deployment was executed for this packaging pass. Fresh-host installation remains required. Active911/NERIS provider acceptance and disabled interagency exchange retain their existing boundaries; this package does not promote the distribution to Stable.

The adjacent `.manifest.json`, `.build.json`, and `.sha256` files record its inventory, source identity, and checksum. Packages remain outside Git. Use only on an empty destination with an empty database; existing sites use signed incremental updates.

The clean-install package is for an empty destination and an empty database. Existing installations continue to use the signed incremental updater. Do not overwrite a running installation with this ZIP.

Build only from a clean committed checkout. The packager now requires the intended release build explicitly:

```powershell
pwsh -File tools/dev/build-clean-install.ps1 -ReleaseBuild 2026110515 -Label opshub-clean-install-candidate-20261105-build2026110515
```

The tracked source identity was aligned with verified signed build 2026113005 on November 30 after confirming that application source still matched that release. Earlier commits retain the original bootstrap identity. A distribution must still use an explicit reviewed build that matches its included code: the clean-install packager generates staged `app/release.json` from the requested build and committed application version without changing the source file. A separate `.build.json` next to the ZIP records source commit, build and version. Source identity alone does not prove customer acceptance or authorize publishing a newer, unreviewed checkout.

Runtime and required distribution files come from a Git archive of that commit, rather than working-copy bytes. This avoids Windows line-ending conversions breaking future signed-update before-hash checks. Pending tracked changes block distribution. Required files absent from the commit fail packaging. Existing runtime type/path, pinned resource-catalog, ZIP path, duplicate-entry and payload-hash checks remain.

The archive contains no site configuration, operational uploads, customer database, backups, signing private key, development attachments, Git checkout or prior update ZIPs. Only the public release-verification key is distributed. The two immutable SQLite reference catalogs are distributable resource data, not agency operational databases. Keep each installation's credentials, encryption key, public URL and private updater workspace independent.

Package checks and PHP lint do not establish a completed MySQL installation. Before customer operational use, complete a fresh setup on the intended host, create its agency/admin through the normal installer, verify selected module settings and application-update setup, and record any deferred acceptance checks from RELEASE-CANDIDATE-20261105.md. No hosted installation, migration, account credential entry or release publication is performed by this packaging command.

## Candidate built November 5

- Filename: `opshub-clean-install-candidate-20261105-build2026110515.zip`
- Application version/build: 1.3.57 / 2026110515.
- Source commit: `9f5a5156bf1cc76b07af814730469a9157da8dec`.
- Inventory: 1,468 files; ZIP size 5,887,639 bytes.
- SHA-256: `53b183a82490bec489623b847645584703fa763b9f39873dd52966c4ca44ff5c`.
- Independent package inspection passed 8,223 content/path/privacy/identity/committed-byte checks, including PHP syntax checks for all 873 packaged PHP files. Metadata and per-file/hash receipts are next to the ZIP. Missing build ID, unsafe label and dirty-checkout guards were also checked before building.
- Installer selection passed 78 actual-template browser checks at the domain root and `/hub`, using desktop/tablet/phone widths. No install was submitted by those checks.
- The local MySQL service at guarded port 33317 was unavailable; native fresh-install and database-result checks were not completed. The ZIP is a customer/test candidate, not a completed fresh-host acceptance result.

The packager and documentation maintenance do not change the running application. Existing build 2026110515 sites do not need a new signed application patch from this pass. Photo export testing remains explicitly deferred by the operator. Independent reviewer, isolated restore/recovery and real-device GPS/offline acceptance remain listed separately.
