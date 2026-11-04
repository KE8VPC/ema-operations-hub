# Signed application updates

This updater checks a static HTTPS release feed and installs only an administrator-approved signed package. It never installs merely because a release was found. Each installation remains independent; no agency/member/incident data or hosting credentials are sent to the release service. Normal source-host access logs can still record requesting IP addresses.

## First installation of the updater

Upload the bootstrap update package preserving paths, including app/Updates, app/release.json, app/bootstrap.php, the controller/view/assets, recovery CLI tools and config/defaults.php. Preserve config/app.php, storage, all existing .htaccess files and server-only files. Apply **Core migration 115** through System > Updates. It adds a paused 12-hour release-check job; no operational tables or records are removed. The installed application version remains 1.3.57; build **2026110401** identifies this bootstrap baseline. This is separate from a changelog milestone.

Use a quiet window for this initial manual bootstrap and let older requests/CLI workers finish before testing the updater. Processes started before the new bootstrap was uploaded do not hold its update lock.

The updater engine/trust/maintenance implementation and app/bootstrap.php cannot replace themselves through a remote v1 package. Changes to those files require a separately reviewed manual deployment. The Windows deployment workflow remains available and is not automatically invoked or changed.

64-bit PHP **8.2+**, ZIP with AES-256, Sodium, cURL, OpenSSL, a compatible MySQL 8.x database, writable application files and a private writable update folder are required. MariaDB is not accepted by this first updater version. The update backup limit is 512 MiB for each backup operation. Larger sites must use the hosting deployment/backup workflow. No SSH shell, WSL, GitHub Actions or signing private key is needed on an agency installation.

An operator must create a folder **outside the actual public document root**, with mode 0700. Add the following `updates` section to the existing local `config/app.php` array, retaining all existing configuration:

```php
'updates' => [
    'feed_url' => 'https://ke8vpc.net/hub/updates/stable.json',
    'public_key' => 'BASE64_ED25519_PUBLIC_KEY',
    'work_dir' => '/home/hosting-user/.opshub-updates/site-name',
    'public_root' => '/home/hosting-user/example.org',
],
```

The operator selected https://ke8vpc.net/hub/updates as the release location. The directory/feed have not been created or verified by this build. The public key and private filesystem paths above are placeholders: verify the signing key independently and use the actual agency host paths. The feed URL is provided as a default, but checks remain inactive until the trusted key/private paths are configured and the paused job is explicitly enabled. Keep the signing private key on the publishing workstation, outside the repository and outside public hosting. Changing the trust key or update host is a deliberate local configuration action. Existing installations are not automatically enrolled, contacted or updated by uploading the bootstrap files.

## Agency administrator workflow

1. Open **System > Updates > Application release updates**.
2. Choose Check for updates. Optionally enable Check automatically. This only enables metadata checks through the existing scheduled-job dispatcher. Hosting cron is preferred; pseudo-cron also requires its existing global switch. Automatic installation is not offered in v1.
3. Download and verify the compatible offered release. Review its build, file count, notes and complete list of selected database migrations.
4. Enter the current administrator password and, if needed, a fresh authenticator code. An already verified passkey/authenticator session is accepted for the five-minute step-up window. Type **INSTALL UPDATE** and approve Back up and install.
5. The page advances the approved run through backup, bounded file copying, one migration at a time, and verification. Keep the page open. A refresh can continue the same approved run. After its two-hour browser approval expires, the administrator must explicitly approve resuming it again.
6. Confirm completion, then verify sign-in and changed workflows. The updater checks expected file hashes, migration ledgers and a real HTTPS sign-in-page response. Static asset URLs receive the installed build ID so a patch sharing the displayed version does not reuse old cached CSS/JS. That is not complete feature/provider acceptance.

Only actual System Administrators may use these endpoints; support/preview contexts are rejected. Every mutation verifies CSRF. Approval is bound to the run, account/password and expiry. An update lock drains active bootstrapped requests/jobs and blocks new normal work. Approved steps keep maintenance active until verification completes. An independent minimal update layout avoids module UI dependencies during replacement. Existing job/module preference values are not toggled or re-enabled by installation.

Existing pending core/module migrations must be applied before preparing a release. New core migrations run before enabled module/component migrations, in dependency order. Disabled capabilities receive source files when included but are not enabled or migrated. Previous migration bytes may not change. Only publisher-reviewed additive migrations are eligible; destructive/rename/change/routine/event/privilege/file-I/O SQL is refused by the conservative v1 scanner and requires a manual deployment. This check is intentionally restrictive, not a SQL correctness proof.

## Release-server layout

Create a static HTTPS directory at ke8vpc.net/hub/updates. Place stable.json directly inside it and immutable packages under releases/BUILD_ID/release.zip. No PHP script or database is required on the release server. Serve stable.json with short/no caching and upload the package before replacing the feed. Keep private keys, backups, staging journals and agency configuration off this public server. No directory or file was uploaded there during this build. GitHub Releases is an alternative for public assets, but this v1 transport deliberately refuses redirects; GitHub asset redirects/private repository authentication would need a separate adapter before selecting that source.

## Uploading a ZIP into the same installation

A local upload does not need a release web server. After this updater and its trusted public key/private folder are configured, upload an **updater-signed** package as `<installation>/updates/release.zip`. Upload to a temporary name first and rename it after transfer finishes. Under System > Updates > Application release updates choose **Inspect uploaded release.zip**. The updater copies it into the private run folder, verifies the embedded publisher signature, exact payload hashes, baseline and compatibility, and presents the same approval/backup/migration workflow. No feed file or network download is needed for this local inspection. An ordinary historical update ZIP or clean-install ZIP has no trusted updater signature and is refused.

`/updates` can also host stable.json and release subdirectories for other sites, so both options can coexist under an existing installation. These are static distribution files and are never executed or modified by the installer. Normal OPSHUB Apache rules serve existing ZIP/JSON files directly. Keep only distributable code packages/feed files there, with directory listing disabled; never put backups, signing keys or configuration in it. The updater does not expose a general browser-upload endpoint or automatically install a newly uploaded file. The public distribution `/updates` folder is excluded from site recovery archives to avoid collecting historical release ZIPs, and is preserved during installation.

## Publisher workflow on Windows

Use the existing local Git checkout and PHP CLI, with ZIP and Sodium enabled. The tools run offline and never upload or deploy. Example commands below are templates; choose actual paths and IDs. Do not copy the example private-key path into an agency configuration.

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --create-key=C:/Users/OWNER/.opshub-signing/release.key
```

Create the parent directory privately first. The command prints only the public key and refuses to put the private key inside the repository or overwrite an existing key. Protect the key with Windows file permissions and an offline recovery copy; chmod alone is not a Windows ACL policy. No production signing key was generated by development tests.

For a release, commit and validate the source first. Use the previous published source commit and its installed build/version, a strictly increasing target build, and a target version matching `Migrations::APP_VERSION`:

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --key=C:/Users/OWNER/.opshub-signing/release.key --base-ref=PREVIOUS_COMMIT --target-ref=HEAD --base-build=2026110401 --base-version=1.3.57 --build=2026110402 --version=1.3.57 --package-url=https://ke8vpc.net/hub/updates/releases/2026110402/release.zip --output=outputs/release-2026110402 --notes="Describe the tested changes"
```

Add `--reviewed-additive` only after reviewing any included SQL. The publisher derives replacement hashes from the base Git commit, generates the installed release identity, syntax-checks changed PHP without executing it, signs the exact manifest/feed bytes, and independently reopens/verifies the resulting ZIP. It refuses managed-file deletions, protected paths, existing migration modifications and version downgrades. Arbitrary ZIPs and older FTP packages are not accepted as signed releases. Preserve each release's publication.json: it records source/base commits and build IDs for the next package.

Older Windows-built manual packages can contain CRLF bytes that differ from Git's LF bytes. For that baseline, supply `--baseline-manifest=PATH` with the retained deployed package's hash manifest. Repeat the option in deployment order to overlay subsequent manual package manifests, including this bootstrap's manifest. These trusted local inventories determine the exact expected prior hashes; they do not relax on-server matching. Without a matching deployed inventory, a differing installation safely refuses the release and needs a deliberately prepared bridge/manual update. Do not change existing migration bytes or ignore a conflict to force installation.

Publish `release.zip` at its immutable HTTPS address first; publish `stable.json` last. Publish only to an audience intended to receive the application source code. This version uses credential-free HTTPS downloads; external host/IP restrictions can limit access, but authenticated release APIs are not implemented. Copy only the ZIP/feed to the release server. Publish no key files, site backups, database credentials, development fixtures or local configuration. Package and feed must use the same configured HTTPS host. Downloads do not follow redirects, send credentials, or permit private/reserved DNS destinations. ZIP links, unsafe/colliding/unlisted entries and oversized payloads are rejected.

Feeds expire after seven days by default, with a maximum accepted remaining lifetime of fourteen days. To keep a stable release available without changing its immutable ZIP, re-sign the existing feed offline periodically:

```powershell
php -d extension=zip -d extension=sodium tools/dev/publish-application-release.php --key=C:/Users/OWNER/.opshub-signing/release.key --refresh-feed=outputs/release-2026110402/stable.json --output=outputs/feed-refresh-2026110402
```

Publish only the refreshed stable.json. It preserves package URL/hash and sequence/build ID. Clients retain the highest observed sequence and refuse expired/lower-sequence offers. Key rotation is a separate manual trust rollout in this version. This publisher supports exact base-to-target upgrades; publish an appropriate bridge release for older installations rather than silently guessing an upgrade path.

## Backups, interruption and recovery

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

If **no migration may have run**, `--restore-code --approval="RESTORE CODE"` restores verified prior existing files. It never deletes new files or operational data and keeps maintenance active. Inspect and deliberately remove any newly added application files listed by the tool. After every prior hash/missing-file baseline has been restored, `--finish-code-recovery --approval="CONFIRM RECOVERY"` verifies that baseline, cancels the run and clears its matching maintenance marker. The tool refuses this path if a migration was completed/in-flight or health/finalization was reached. Database restoration remains a separate operator decision using the matching old code and original key/configuration.

Retained run artifacts are not automatically pruned. Monitor private disk usage and retain/retrieve recovery copies under the site's backup policy. Never expose this directory or recovery archives through the public release service.

## Validation boundary

Development tests exercise signed metadata/archives, path and baseline rejection, resumable filesystem installation, backup failure, encrypted archive verification, uncertain migration stop, process locks, authorization/CSRF, scheduling defaults, offline publishing and responsive synthetic UI flows. Tests create ephemeral keys and disposable files only. Native MySQL migrations, real full-site backup generation/restore, HTTPS release-host downloads and host timeout/recovery behavior still require an isolated hosted acceptance installation before using this for a live operational update. No public release endpoint or production signing key is configured by this build.
