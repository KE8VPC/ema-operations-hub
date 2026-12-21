# Signed application updates

## Command-line failure reporting

The application's global error handler reports an unhandled CLI exception with exit status 1 and a short stderr message pointing to the private application log. This includes the automatic update worker after bootstrap. It does not bypass or retry a failed signature, exact-base conflict, backup or installation check. Successful commands retain their existing output/status. Inspect the updater journal and private error log to determine the cause; a reporting improvement alone does not establish that a site's timer ran or its update installed.

## Automatic feed renewal — publisher workstation

The GitHub workflow **OPSHUB signed releases** (`.github/workflows/signed-releases.yml`) replaces the workstation renewal task. It runs on pushes to main and twice daily at 05:23 and 17:23 UTC. GitHub-hosted runners renew Stable and Preview feeds within three days of expiry, including older upgrade hops. Renewal preserves immutable ZIPs, build sequences and application contents. The workstation task must be disabled only after a successful GitHub renewal run.

For ordinary code releases, validate, commit and push to main. GitHub tests the publisher/updater and application source, builds from the exact committed bytes, signs a package, publishes Preview, then promotes the same package to Stable. Documentation/tooling-only pushes renew feeds without creating builds. Build IDs are increasing UTC timestamps; application versions do not change automatically. `OPSHUB_RELEASE_SIGNING_KEY` and `OPSHUB_RELEASE_PUBLISH_TOKEN` are encrypted Actions secrets, never source files or artifacts. The token needs release-write access to the separate public distribution repository. Watch Actions failures and maintain that credential when it expires or is revoked. Scheduled jobs can be delayed; twice-daily checks and the three-day renewal margin provide headroom.

Automatic publishing refuses SQL changes, application-version changes, deletions and protected updater/configuration changes. Those require a separately reviewed release. Existing signature, exact-base and local-file conflict checks remain enforced. A failed Preview-to-Stable promotion can resume with the same source commit and verified package. Diverged channels stop for review. GitHub uses the previous signed manifest's source commit and hashes as its baseline; canonical Git-archive bytes are required. The 3007 canonical baseline remains the starting point; never overlay older raw-byte inventories.

Sites enrolled in unattended installation use their own hosting cron and the existing `--automatic` worker described below. No release workflow connects to a customer host. Enrolling a site is a one-time local configuration/cron operation; publishing a release does not enroll other independent installations. Keep the SSH auto-publisher disabled.

December 8 cutover: GitHub run `48139171869` passed publisher/updater checks, 901 deployable PHP syntax checks and focused application regressions. Stable remained current and 18 Preview feeds were renewed and publicly verified. The Windows renewal task was then disabled. The existing hosted installation already had automatic Stable updates enabled; its cron schedule was changed from nightly to minutes 7, 22, 37 and 52 of every hour. The prior crontab was backed up privately and unrelated cron jobs were preserved. The new schedule installs one eligible exact-base hop per invocation, allowing older enrolled sites to catch up through retained signed routes.

End-to-end acceptance: GitHub run `48139831203` built and published **20261208191631** from `608e944d4f120715353ff8490202b1941f13b8f4` to Preview and Stable. The acceptance package changes only generated `app/release.json`, retains version 1.3.57 and contains no migrations. The existing site's `--automatic` worker was invoked once for acceptance and completed the signed download, exact-base staging, verified database backup 49 and site backup, installation and HTTPS login health check. A subsequent read confirmed installed build 20261208191631, phase `complete`, `automatic=true` and no error. Cron configuration is verified; the acceptance invocation was explicit, not evidence of a later timer firing. No application feature files, unrelated pending About changes or operational records were changed by this release.

This is an interactive-user task with no saved password: the workstation must be awake and that Windows user signed in, with Python/PHP/Git credentials available. StartWhenAvailable catches missed schedules when possible. An offline workstation cannot renew feeds; prolonged absence requires a manual trusted-workstation renewal. Signing keys are not uploaded to hosting or GitHub. Overlapping invocations stop on a local lock. A timeout can leave partially renewed channel metadata, so inspect the receipt/channel before retrying.

## November 30 manual maintenance acceptance

The operator approved the exact two-file plan from commit `a456db5`: add `app/Updates/DownloadDiagnostics.php` and replace `app/Updates/Service.php`. The Windows SSH workflow installed both after PHP lint, matching migration ledgers, canonical login preflight, database dump and full-site backups. Private backup location: `/home/ke8vpc/.opshub-deploy/run-gmog6xc8`. No database changes, deletions, configuration or root-site updates. Installed release identity remains 2026111905 because this was a scoped maintenance deployment. Chrome's signed-in Stable check then completed successfully and reported the installed build current. Missing/error-path diagnostics retain local-test evidence; no production failure was deliberately introduced.

The manual scripts now pin `ke8vpc@iad1-shared-b8-35.dreamhost.com:/home/ke8vpc/ke8vpc.net/opshub`. Repeat `--include` for each reviewed tracked maintenance file; scoped payloads cannot use automatic publication. The broad comparison found 516 differences and was not applied. Only the approved two-file comparison was deployed.

Download diagnostics distinguish an unpublished GitHub channel feed, a missing exact-base upgrade path, and a missing release ZIP. Expired signed feeds explain that the publisher must renew them. Manual and scheduled checks share these diagnostics. No source is switched automatically; signature, expiry, replay, TLS and host restrictions remain enforced.

OPSHUB can check public GitHub Releases, a static HTTPS release feed, or signed ZIPs in its own `/updates` folder. The scheduled check informs the site administrator. Operators can additionally configure a hosting cron job to install eligible signed code-only GitHub releases. Each installation remains independent. The release service receives ordinary HTTPS requests for public assets and no agency records, credentials or signing keys.

## Scheduled release checks and notifications

With automatic checking enabled, the dispatcher checks for signed offers every fifteen minutes. The administrator badge polls the saved result every minute while the page is visible; it does not contact GitHub itself. A failed scheduled check therefore needs investigation even when the manual Check for updates button works. Review the release-check row in Scheduled jobs and its protected `storage/logs/scheduler-application_update_check-YYYY-MM-DD.log` file.

The November 15 clean-install updater can interpret an empty CLI document root as cron's current directory. When cron starts in the hosting home, that causes a false rejection of otherwise private update storage. Build 2026111706 runs scheduled release checks from the installation directory and restores the previous directory on success or failure. It retains the configured public-root and actual request-root checks and requires no change to the hosting cron command. The immutable v1 updater files are not replaced. A next compatible build is the next incremental upgrade hop; it may be earlier than the latest published build.

## First installation of the updater

Upload the bootstrap update package preserving paths, including app/Updates, app/release.json, app/bootstrap.php, the controller/view/assets, recovery CLI tools and config/defaults.php. Preserve config/app.php, storage, all existing .htaccess files and server-only files. Apply **Core migration 115** through System > Updates. It adds a paused 12-hour release-check job; no operational tables or records are removed. The installed application version remains 1.3.57; build **2026110401** identifies this bootstrap baseline. This is separate from a changelog milestone.

Use a quiet window for this initial manual bootstrap and let older requests/CLI workers finish before testing the updater. Processes started before the new bootstrap was uploaded do not hold its update lock.

The updater engine/trust/maintenance implementation and app/bootstrap.php cannot replace themselves through a remote v1 package. Changes to those files require a separately reviewed manual deployment. The Windows deployment workflow remains available and is not automatically invoked or changed.

64-bit PHP **8.2+**, ZIP with AES-256, Sodium, cURL, OpenSSL, a compatible MySQL 8.x database, writable application files and a private writable update folder are required. MariaDB is not accepted by this first updater version. The update backup limit is 512 MiB for each backup operation. Larger sites must use the hosting deployment/backup workflow. No SSH shell, WSL, GitHub Actions or signing private key is needed on an agency installation.

The bootstrap includes the publisher's public verification key. The private signing key stays on the publishing workstation, outside Git and every upload package. It was prepared separately with restricted Windows permissions; development tests continue to use ephemeral keys only.

On supported Unix hosting, open Application release updates and use **Prepare private update storage** once. Review the proposed location and confirm setup using the existing signed-in Site Administrator session. Normal sign-in/MFA policy remains enforced, but the updater does not ask for credentials again. The setup creates 0700 directories outside the verified document root and stores only host-local paths in application settings. It does not edit config/app.php, change the trust key, contact a release host or install anything. If the host does not permit creating a private sibling folder, an operator must create one. Windows-hosted PHP requires manually restricted NTFS storage instead of automatic folder creation.

Manual configuration remains available. Create an existing folder **outside the actual public document root**, with mode 0700 on Unix. Add this section to the existing local `config/app.php` array, retaining all existing configuration:

```php
'updates' => [
    'mode' => 'local',
    'feed_url' => '',
    'public_key' => 'hkPj+K24KWL/jR6RSlIrBRDONR7zdmuesVDXjNccB+c=',
    'work_dir' => '/home/hosting-user/.opshub-updates/site-name',
    'public_root' => '/home/hosting-user/example.org',
],
```

The public key above is the bundled publisher trust key; the filesystem paths are examples and must match the actual host. A local trust-key override is preserved. The future selected release location is https://ke8vpc.net/hub/updates; it has not been created or verified. Defaults are now local mode with an empty feed address. A saved feed address alone does not enable networking. Switching to server mode is a deliberate local configuration change; automatic metadata checks also require explicitly enabling the paused job. Existing enabled release-check jobs are skipped in local/unconfigured mode without failure runs or network calls. No production endpoint is enrolled merely by uploading the bootstrap.

## Agency administrator workflow

1. Open **System > Updates > Application release updates**.
2. In local development, upload the signed package as `/updates/release.zip`, then choose Inspect uploaded release.zip. In configured server mode, choose Check for updates and Download and verify; local ZIP inspection remains available as a fallback. Only server mode offers automatic metadata checks. Hosting cron is preferred; pseudo-cron also requires its existing global switch.
3. Review the verified package build, signed notes, expandable **Files included** list and complete list of selected database migrations. Ordinary historical manual-upload ZIPs are not signed releases. While a release is prepared, installing or awaiting recovery, unrelated inspection/download/check/schedule controls and the separate database-update link are hidden. Complete or cancel a prepared run before selecting another package; a failed installation requires recovery. These controls return after completion or cancellation. Existing server-side permissions and update locks still enforce the operation boundaries.
4. Use the existing signed-in Site Administrator session. Select **I have reviewed this update**, then choose Back up and install. The checkbox starts unchecked and is required by both the browser and server, including renewed approval after a session change. No additional password, authenticator code or passkey ceremony is required by the updater.
5. The page advances the approved run through backup, bounded file copying, one migration at a time, and verification. Keep the page open. While running, a progress indicator replaces the resume button and the heading tracks the current stage. File processing and completed database-update counts are shown when available; backup and verification stages do not invent a completion percentage. File-only updates explicitly say no database updates are included. If a request fails, **Review update status** reloads the saved journal instead of blindly retrying an uncertain operation. Expired-session/page and interrupted/non-status responses explain the needed review; a failed browser request does not prove the server stopped or rolled back. A refresh can continue a resumable approved run; a recovery-required run stays stopped. After its two-hour browser approval expires, the administrator must explicitly approve resuming it again.
6. Confirm completion, then verify sign-in and changed workflows. The updater checks expected file hashes, migration ledgers and a real HTTPS sign-in-page response. Static asset URLs receive the installed build ID so a patch sharing the displayed version does not reuse old cached CSS/JS. That is not complete feature/provider acceptance.

Only actual System Administrators may use these endpoints; support/preview contexts are rejected. Every mutation verifies CSRF and every step rechecks administrator access. Normal login, MFA and session policy remain in force. Installation approval is bound to the run, account/password binding and expiry; logout or credential changes invalidate that browser approval. An update lock drains active bootstrapped requests/jobs and blocks new normal work. Approved steps keep maintenance active until verification completes. An independent minimal update layout avoids module UI dependencies during replacement. Existing job/module preference values are not toggled or re-enabled by installation.

Existing pending core/module migrations must be applied before preparing a release. New core migrations run before enabled module/component migrations, in dependency order. Disabled capabilities receive source files when included but are not enabled or migrated. Previous migration bytes may not change. Only publisher-reviewed additive migrations are eligible; destructive/rename/change/routine/event/privilege/file-I/O SQL is refused by the conservative v1 scanner and requires a manual deployment. This check is intentionally restrictive, not a SQL correctness proof.

## Release-server layout

For a static release server, place stable.json at the configured HTTPS address and keep numbered ZIPs at immutable URLs on that same host. Publish a ZIP before replacing the feed. Static feeds and the local login health check refuse redirects.

### GitHub Releases

The workstation publisher reads mutable channel feeds using a fresh query URL and `Cache-Control: no-cache` to avoid stale GitHub asset redirects. API SHA-256 and publisher-signature checks still apply; a stale or altered response remains a failure. This does not change installation-side checks or permit replacing immutable release ZIPs. When preparing a package from a Windows clean install, supply that clean-install inventory before chronological update inventories so the signed previous-file hashes describe deployed bytes, including line endings.

1. On a site with private update storage prepared, select **GitHub · Preview** or **GitHub · Stable** under **System → Updates → Application release updates**. Save the source, use **Check for updates**, and enable **Check automatically** if desired. The built-in source is `KE8VPC/opshub-releases`. Operators with a locally managed source can set `updates.mode='server'`, `updates.github_repository='OWNER/NAME'` and `updates.github_channel='stable'` in `config/app.php`. A configured host override disables the browser source selector.
2. Publish a verified signed ZIP as `release.zip` under a unique `build-BUILD` tag in the public release repository. Use that tag's exact GitHub asset URL when signing the feed. Use existing publisher tooling on the trusted workstation. The private development repository and signing key stay private.
3. Attach the signed feed to the `preview` or `stable` channel release as `latest.json`. Keep each earlier exact-base hop as `from-BASE_BUILD.json` on that channel release. An installation starting below the base of the latest package requests its own next hop. Retain the referenced immutable ZIPs and refresh the signed feed assets before their expiry, including the earlier hops still needed by installations. Publish each channel feed after its ZIPs are available.
4. GitHub assets may redirect once to GitHub’s release asset host. Both connections use HTTPS and a pinned public DNS answer. OPSHUB checks the feed signature, package digest, embedded manifest signature and local file baseline.

### Publishing from the workstation

The selected operating model as of November 30 is independent customer hosting, including ke8vpc.net/opshub. Release checks, notifications, downloads, installation approval, backups and verification use this GitHub-signed updater workflow; the publisher needs no SSH access to customer installations. The legacy SSH publisher stays disabled and is not a release-readiness activation gate. Commit/push and signed release publication are separate steps.

Release payloads and clean installs must use the same committed Git-archive bytes. Build identity alone cannot distinguish historical line-ending/file baselines. After the build 3007 reconciliation, start future before-hash inventories from its canonical clean-install manifest, then overlay only newer signed releases. Do not overlay the older 1601 stream on that new baseline. Preserve exact hash guards; a customer modification or unknown baseline must stop for review.

For an explicitly reviewed historical profile, the offline builder's `--reconcile-baseline` compares all distributable code against the supplied `--baseline-manifest` inventory, including known absent files represented by a null hash. It refuses incomplete coverage of existing source files. It excludes SQL, protected updater/bootstrap/configuration paths, retired/developer modules and non-distributed documentation/preview files. Target bytes come from the committed Git archive. Review every included path and baseline provenance before signing; this is not an automatic customer-file overwrite or normalization option.

Build the ZIP and signed feed with `tools/dev/publish-application-release.php`. Use the exact package URL `https://github.com/KE8VPC/opshub-releases/releases/download/build-BUILD/release.zip`. Then use the GitHub publisher on the resulting output directory:

```powershell
python tools/dev/publish-github-release.py outputs/release-BUILD --channel preview
python tools/dev/publish-github-release.py outputs/release-BUILD --channel preview --apply
```

The first command is read-only. The second uploads verified release artifacts, preserves the preceding upgrade hop, and verifies the public channel feed. The publisher uses Git Credential Manager or `GH_TOKEN` for release write access. It reads the bundled public verification key. The signing key is only required when building or refreshing signed release files. If the workstation requires a separate trusted CA bundle, pass its path with `--ca-file`.

On the installation, **Scheduled release checks** shows the checker's last completion, last success, next due time, consecutive failures and recorded result, with a Scheduled jobs link. This is read-only scheduler state, separate from the manual Check for updates button. Enabled means eligible to run, not proof that the hosting dispatcher is running; a due time does not execute a job by itself. Missing, never-run and unavailable states are distinct. No status panel operation enables a job, contacts GitHub or installs an update.

After validating the release on Preview, repeat with `--channel stable`, first in preview mode and then with `--apply`. Stable promotion verifies that Preview already contains the same signed package, and a populated channel must advance from its published build. For initial Stable enrollment, start installations from the base build of the first promoted package. When an existing channel asset is missing, a build already exists as an unfinished draft, or verification reports an unexpected digest, inspect the release in GitHub before retrying.

After verifying the public Stable feed, the publisher removes the matching build release's GitHub **Pre-release** label and marks that build as Latest. It rechecks the immutable ZIP digest and verifies the resulting label; it does not rewrite the package or signed feed for this metadata change. A Preview publication never demotes an already Stable build. If the label API step fails after feed publication, retry the same Stable command with `--apply`: it repairs the label without re-uploading the ZIP or replacing an already-current feed. A dry run never changes labels. Channel renewal and alternate-base bridge publication do not change the Latest release marker.

Use the workstation to check and renew the current offer and earlier upgrade hops:

```powershell
python tools/dev/publish-github-release.py --channel preview --refresh
python tools/dev/publish-github-release.py --channel preview --refresh --apply --key C:/private/opshub-release.key
```

The refresh selects expired offers and those expiring within three days by default. It verifies the existing signatures and ZIP digests, then signs only a later expiry. It preserves each package, build number, sequence, release note, and upgrade URL. Repeat separately for any published Stable channel. `--within-days` accepts zero through six days. Refresh requires the signing workstation for apply, so check before published offers expire.

If a clean-install archive starts at a build outside the channel's main upgrade path, sign an exact-base package against that archive's source and file inventory. Its target must match the channel's current build. Set its package URL to `https://github.com/KE8VPC/opshub-releases/releases/download/build-TARGET-from-BASE/release.zip`. Preview the bridge with the workstation publisher's `--bridge` option, then repeat with `--apply`. It adds `from-BASE.json` while preserving the channel's current offer. Installations already on the target build have no new update to install.

If a previously published route is known to have an incorrect baseline, use a new higher target build and separately signed exact-base bridge. The publisher's explicit `--repair-bridge` operation may replace an older route to that current channel build only after normal Preview/package/signature checks. It retains the old signed feed as `superseded-from-BASE-to-OLDTARGET.json`, preserves the old immutable ZIP and leaves latest.json unchanged. A missing route, non-advancing replacement, concurrent channel change or failed verification stops the operation. Dry runs do not change assets. Never replace an immutable ZIP or weaken client conflict checks to repair a route.

### Optional unattended code-only installation

First verify a signed release on the intended installation using **Check for updates**. To opt into unattended installs, set `updates.automatic_code_updates=true` and set `updates.automatic_owner_id` to an active Site Administrator's numeric account ID in the installation's local `config/app.php`. Configure hosting cron to run:

```sh
cd /absolute/path/to/opshub && /path/to/php tools/run-application-update.php --automatic
```

Use the hosting account that owns the installation and an off-peak schedule. The worker uses the selected GitHub channel and applies one exact-base package per invocation. It requires verified database and site backups, checks the HTTPS login page before recording the new build, and stops on conflicts or recovery errors. Packages containing SQL or changing the application version require the browser approval flow. A manually staged or approved update stays under the administrator's control. Check the job output and the Application updates page if the worker stops. Use `automatic_code_updates=false` to stop automatic installation while retaining update notices.

## Uploading a ZIP into the same installation

A local upload does not need a release web server. After this updater and its trusted public key/private folder are configured, upload an **updater-signed** package as `<installation>/updates/release.zip`. Upload to a temporary name first and rename it after transfer finishes. Open or refresh System > Updates > Application release updates. Its read-only uploaded-package status verifies the publisher signature and payload hashes before identifying a compatible newer build. It distinguishes missing, already-installed, older, incompatible and invalid/incomplete packages. It makes no network request, stages nothing, and deletes nothing. Detection runs only on this administrator page when there is no pending run; it is not a site-wide background watcher. Reading and hashing a large ZIP may take time on shared hosting.

For a compatible package choose **Inspect and prepare update**. This separately copies it into the private run folder, re-verifies the embedded publisher signature, exact payload hashes, installed-file baseline, database/module compatibility and release floor, then presents the approval/backup/migration workflow. Detection is not installation readiness or approval. No feed file or network download is needed for this local inspection. An ordinary historical update ZIP or clean-install ZIP has no trusted updater signature and is refused. If automatic status is unavailable, manual inspection remains available and enforces the same full checks.

Local mode does not disable the final HTTPS sign-in-page health probe after an approved installation. That probe targets this installation only and still requires a publicly resolvable HTTPS sign-in address. Local mode means no release-server checks/downloads; it is not a disconnected-host installer.

After completion, the distribution ZIP remains in `/updates/release.zip` and its status identifies that its target build is already installed. It is not advertised as a new update and has no prepare button. Directly submitting that old ZIP still safely rejects its older starting build; it does not reinstall the release or undo the completed run. Use the installed build shown on the page to select the next exact-base package, and replace the public ZIP only when that package is ready. Retained recovery archives remain in private update storage. No automatic ZIP deletion is performed.

`/updates` can also host stable.json and release subdirectories for other sites, so both options can coexist under an existing installation. These are static distribution files and are never executed or modified by the installer. Normal OPSHUB Apache rules serve existing ZIP/JSON files directly. Keep only distributable code packages/feed files there, with directory listing disabled; never put backups, signing keys or configuration in it. The updater does not expose a general browser-upload endpoint or automatically install a newly uploaded file. The public distribution `/updates` folder is excluded from site recovery archives to avoid collecting historical release ZIPs, and is preserved during installation.

## Publisher workflow on Windows

Use the existing local Git checkout and PHP CLI, with ZIP and Sodium enabled. The tools run offline and never upload or deploy. Example commands below are templates; choose actual paths and IDs. Do not copy the example private-key path into an agency configuration.

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --create-key=C:/Users/OWNER/.opshub-signing/release.key
```

Create the parent directory privately first. The command prints only the public key and refuses to put the private key inside the repository or overwrite an existing key. Protect the key with Windows file permissions and an offline recovery copy; chmod alone is not a Windows ACL policy. No production signing key was generated by development tests.

For a release, commit and validate the source first. Use the previous published source commit and its installed build/version, a strictly increasing target build, and a target version matching `Migrations::APP_VERSION`:

For current local development, omit the package URL and use `--local`:

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --local --key=C:/Users/OWNER/.opshub-signing/opshub-publisher/opshub-release.key --base-ref=PREVIOUS_COMMIT --target-ref=HEAD --base-build=2026110401 --base-version=1.3.57 --build=2026110402 --version=1.3.57 --output=outputs/local-release-2026110402 --notes="Describe the tested changes"
```

This creates release.zip and local publication metadata without a stable.json feed or network access. Copy only release.zip into the installation's updates folder. Retain publication.json and deployed hash manifests for the next exact-base release. Do not re-upload an older bootstrap after a signed release: its installed build identity can be older.

For future release-server publication:

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --key=C:/Users/OWNER/.opshub-signing/release.key --base-ref=PREVIOUS_COMMIT --target-ref=HEAD --base-build=2026110401 --base-version=1.3.57 --build=2026110402 --version=1.3.57 --package-url=https://ke8vpc.net/hub/updates/releases/2026110402/release.zip --output=outputs/release-2026110402 --notes="Describe the tested changes"
```

Add `--reviewed-additive` only after reviewing any included SQL. The publisher derives replacement hashes from the base Git commit, generates the installed release identity, syntax-checks changed PHP without executing it, signs the exact manifest/feed bytes, and independently reopens/verifies the resulting ZIP. It refuses managed-file deletions, protected paths, existing migration modifications and version downgrades. Arbitrary ZIPs and older FTP packages are not accepted as signed releases. Preserve each release's publication.json: it records source/base commits and build IDs for the next package.

Older Windows-built manual packages can contain CRLF bytes that differ from Git's LF bytes. For that baseline, supply `--baseline-manifest=PATH` with the retained deployed package's hash manifest. Repeat the option in deployment order to overlay subsequent manual package manifests, including this bootstrap's manifest. These trusted local inventories determine the exact expected prior hashes; they do not relax on-server matching. Without a matching deployed inventory, a differing installation safely refuses the release and needs a deliberately prepared bridge/manual update. Do not change existing migration bytes or ignore a conflict to force installation.

Publish `release.zip` at its immutable HTTPS address first; publish `stable.json` last. Publish only to an audience intended to receive the application source code. This version uses credential-free HTTPS downloads; external host/IP restrictions can limit access, but authenticated release APIs are not implemented. Copy only the ZIP/feed to the release server. Publish no key files, site backups, database credentials, development fixtures or local configuration. Package and feed must use the same configured HTTPS host. Downloads do not follow redirects, send credentials, or permit private/reserved DNS destinations. ZIP links, unsafe/colliding/unlisted entries and oversized payloads are rejected.

To publish a feed for an already tested local signed ZIP without rebuilding its bytes:

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --feed-for=outputs/local-release-2026110402/release.zip --key=C:/Users/OWNER/.opshub-signing/opshub-publisher/opshub-release.key --package-url=https://ke8vpc.net/hub/updates/releases/2026110402/release.zip --output=outputs/server-feed-2026110402 --notes="Describe the tested release"
```

The command verifies the existing ZIP with the publisher key and creates only stable.json. It does not modify or upload the package. See UPDATE-ROLLOUT-HANDOFF.md before enabling server mode or preparing the separate long-term installation.

Feeds expire after seven days by default, with a maximum accepted remaining lifetime of fourteen days. To keep a stable release available without changing its immutable ZIP, re-sign the existing feed offline periodically:

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --key=C:/Users/OWNER/.opshub-signing/release.key --refresh-feed=outputs/release-2026110402/stable.json --output=outputs/feed-refresh-2026110402
```

Publish only the refreshed stable.json. It preserves package URL/hash and sequence/build ID. Clients retain the highest observed sequence and refuse expired/lower-sequence offers. Key rotation is a separate manual trust rollout in this version. This publisher supports exact base-to-target upgrades; publish an appropriate bridge release for older installations rather than silently guessing an upgrade path.

## Backups, interruption and recovery

### Credentials and older password-attempt messages

The current workflow uses the existing signed-in administrator session for setup, staging, installation and resume. It adds no password/authenticator fields and does not read the obsolete updater password counter. Signature verification, explicit review-checkbox approval, verified backups, CSRF and administrator checks remain mandatory. After a sign-out or expired approval, authenticate through the normal sign-in page and explicitly approve the run again; the updater adds no separate credential prompt.

Older bootstrap code may still show password fields or a fifteen-minute updater limit until this change is installed. Wait for that old session limit to expire or sign out and authenticate again. Installing the streamlined workflow through the older screen may require its existing credential prompt once; subsequent update operations use the administrator session. Do not edit server session files or disable the normal sign-in policy to resolve the old prompt.

All run files live in the private configured folder. Each approved run retains:

- `release.zip` and `state.json` with exact file/migration progress.
- `database-recovery.zip`: a retained copy of the existing encrypted site BackupVault archive; its SQL covers application tables/data, preserves the original application key/configuration for recovery, and intentionally excludes live sessions/single-use tokens/old backup-catalog rows. It uses BackupVault's existing application recovery format, not a hosting-level dump of arbitrary native routines/events/triggers.
- `site-before.zip`: AES-encrypted application/site files, including config and uploads; previous backup vault, the public /updates distribution folder, Git/development artifacts and the external updater work folder are excluded to prevent recursion.
- `before/`: private code recovery copies for affected existing files, with baseline hashes in the journal.

Both encrypted archives are fully read/decrypted and verified before copying application files. The password is the existing site backup password, retained in encrypted application settings. Keep that password and a secure copy of config/app.php separately; losing the application encryption key also loses access to the stored password. No old completed backups are pruned by an update run.

A failed download/preview changes no application code. Once approved, a failure leaves maintenance active. Do not delete the journal, click Apply database updates concurrently, or blindly unzip a backup over a running site. Background jobs, existing CLI imports and normal web requests that bootstrap OPSHUB are gated; external SFTP deployments, hosting tools and separate database writers must be kept quiet by the operator.

File-copy checkpoints are resumable and accept an already replaced file only if its expected new hash matches. Each migration has a durable in-flight marker written before execution. An interrupted or failed SQL operation is never blindly retried: MySQL DDL is not safely reversible as one transaction. Resolve uncertain database changes using a forward fix or matching database restore before reopening. Code restoration alone cannot undo a migration.

Backups and individual SQL operations must finish within host request limits. A browser request can time out while server work continues: refresh and inspect status, never submit a duplicate approval blindly. For an already approved run whose journal remains in an active resumable phase, an operator can inspect or continue it from the server's PHP CLI:

```text
php tools/run-application-update.php --run=RUN_ID
php tools/run-application-update.php --run=RUN_ID --continue-approved --approval="CONTINUE APPROVED UPDATE"
```

This tool cannot approve a prepared release. It uses the same locks, backups, signature checks and migration journal. A recovery-required run cannot automatically continue.

For independent recovery inspection, even if the normal app cannot boot:

```text
php tools/recover-application-update.php --work-dir=/private/path --run=RUN_ID
```

If **no migration may have run**, `--restore-code --approval="RESTORE CODE"` restores verified prior existing files. It keeps maintenance active and preserves new files and operational data. Inspect any newly added application files the tool lists and remove them deliberately before reopening. After every prior hash and missing-file baseline has been restored, `--finish-code-recovery --approval="CONFIRM RECOVERY"` verifies that baseline, cancels the run and clears its matching maintenance marker. An interrupted or failed health check qualifies only when the tool verifies the staged package signature and confirms that the manifest contains no SQL. Completed installs, recorded or in-flight migrations, and uncertain SQL runs require separate recovery review using the matching old code and original key/configuration.

Retained run artifacts are not automatically pruned. Monitor private disk usage and retain/retrieve recovery copies under the site's backup policy. Never expose this directory or recovery archives through the public release service.

## Validation boundary

Development tests exercise signed metadata/archives, local/server isolation, private-path planning, path and baseline rejection, resumable filesystem installation, backup failure, encrypted archive verification, uncertain migration stop, process locks, authorization/CSRF, scheduling defaults, offline publishing/feed promotion and responsive synthetic UI flows. Tests create ephemeral keys and disposable files only. Native MySQL migrations, automatic Unix hosting-folder preparation, real full-site backup generation/restore, HTTPS release-host downloads and host timeout/recovery behavior still require isolated hosted acceptance. The publisher key was prepared separately on the workstation; only its public key is distributed. No release endpoint or production installation was configured by this build.
# Numbered local release queue

The local workflow now supports multiple numbered signed ZIPs alongside the original `release.zip`. See [UPDATE-QUEUE.md](UPDATE-QUEUE.md) for **Prepare next / Prepare all**, one sequence approval, per-release backups, interruption handling and recovery boundaries. Install the queue feature through the original single-package method before uploading a sequence. Release-server multi-package discovery is not included in this increment.
