# Application update rollout and handoff

## Current workflow — November 16, 2026

For new setup and publication, follow [Application updates](APPLICATION-UPDATES.md). The ke8vpc.net installation at `/opshub` has tested signed GitHub Preview discovery and a DreamHost cron installation, with verified backups and zero database migrations in the unattended run. Build `2026111602` is installed there. The working cron changes into the application directory and runs under the account that owns the installation. Stable publication, a separate customer host, and recovery on that host remain open.

The clean-install Preview ZIP for build `2026111601` passed native local MySQL installation and bundled module checks. It now has a signed Preview upgrade path to `2026111602`. Local ZIP updates remain available. The earlier static-host plan and rollout observations are retained below as historical notes.

## Phase 1 — original local development rollout

The selected workflow is a signed ZIP placed in `/updates/release.zip`. Browser ZIP uploads are not implemented. Release-server checks and downloads are off by default, even if an older feed URL or enabled job remains saved.

1. Back up the existing installation and upload the complete manual bootstrap package with paths preserved. Keep config/app.php, storage, all .htaccess files and server-only files. Apply pending Core migrations 115/116 from the previous work if shown.
2. Open System > Updates > Application release updates. The workflow should say Local development.
3. Use Prepare private update storage once, reviewing the proposed outside-public-root directory and confirming through the existing signed-in administrator session. The updater adds no extra password or authenticator entry; normal login protection remains enforced. If the host cannot create private sibling directories, use the manual configuration in APPLICATION-UPDATES.md. No update or scheduler is started by setup.
4. On the publishing workstation, create a signed exact-base release with publish-application-release.php --local. Keep its publication.json and deployed package hash inventories. Only the publisher's public key belongs in the application; its private key stays outside Git and hosting.
5. Upload the signed ZIP to a temporary name inside the installation's updates folder, then rename it to release.zip when transfer is complete. Do not extract a signed release into the application root.
6. Choose Inspect uploaded release.zip, review its signed notes/files/migrations, and approve installation. Both backups must verify before code changes. Keep the updater page open and verify the affected workflows after completion.

The separate signed verification package advances only app/release.json from build 2026110401 to 2026110402; it has no schema or operational feature change. Use it only after the matching bootstrap is uploaded, pending migrations are applied and storage setup succeeds. It exercises signature/baseline checks, explicit approval, backups and final health verification. It is not evidence of successful production recovery or feature acceptance by itself. Do not apply the old bootstrap again after advancing the signed build.

The subsequent signed password-retry fix supersedes that verification-only package for an installation still on 2026110401. It advances to the distinct build 2026110403 while replacing the update controller so correct-password storage retries do not consume the incorrect-password limit. Build 2026110402 remains reserved for the original verification package. Use the fix package instead of the earlier verification ZIP; do not try to install both. For an older session already blocked, wait fifteen minutes or sign out and authenticate again before completing storage setup and approving the release.

The public trust key included in this bootstrap is:

```text
hkPj+K24KWL/jR6RSlIrBRDONR7zdmuesVDXjNccB+c=
SHA256 36852ecd3f4ef28431e6c98232058a8cb27c467b0178f6b4706e95d7492161f6
```

Verify this through the original package handoff when establishing trust. It is a public verification key, not an application encryption key or a private signing credential. The private publisher key was created separately in a restricted workstation folder. Keep a secure offline recovery copy; loss of that key requires a separately reviewed manual public-key rotation.

The operator reported the verification update from 2026110401 to 2026110402 complete on November 4, 2026. The next streamlined-approval package targets that installed baseline and advances to 2026110404. It replaces the update controller/view, Help guidance and build identity, removes updater-only credential prompts and the obsolete password counter, and retains explicit installation approval and all package/backup checks. Do not use the earlier 2026110401-based password-retry package on a site already at 2026110402. Hosted backup restoration and future release-server acceptance are still separate gates.

Read-only hash comparison subsequently confirmed build 2026110405 and its exact updater page/script baseline. The combined updater-interface package advances that baseline directly to 2026110408, including the unuploaded 2026110406/2026110407 progress changes, live stage headings, clearer interrupted/session-expiry messages, an expandable signed-file list and removal of competing controls during a pending run. Upload only this combined package to a site still on 2026110405; do not install 2026110406 or 2026110407 first. It changes the updater page/script and generated build identity, with no database updates or update-engine changes. Recovery, signature, approval and backup requirements are unchanged.

A subsequent read-only comparison confirmed hosted build 2026110408, including the exact controller/page/script hashes. The uploaded-package status patch advances that baseline to 2026110409. It verifies the public ZIP on administrator-page refresh, distinguishing a newer signed package from an installed, old, incompatible, incomplete or invalid one. It never stages, installs or deletes a package during detection. Full preparation still re-verifies the private copy, compatibility and installed-file hashes. No database update, background watcher, update-engine replacement or automatic cleanup is included.

The operator installed 2026110409, and Chrome subsequently confirmed the completed five-file update with zero database updates, database backup ID 5 and retained site-file backup. Uploaded-package status correctly identified its target build as already installed and offered no prepare button. This closes the hosted installed-ZIP display check, not the newer-ZIP detection, isolated recovery or release-server gates.

## Phase 2 — original release-host plan

The administrator navigation notifier is packaged as build 2026110503 for the read-only-confirmed hosted baseline 2026110502. It adds a cached, authenticated availability endpoint and an **Update available** badge for newer compatible local packages or saved release-server offers. It replaces the prior remote-only banner, changes no database schema, and never stages or installs an update. Local checks cover signed-package classification, access gates, caching and responsive navbar rendering; hosted positive detection requires a subsequent signed package after installing this notifier. See [UPDATE-NOTIFIER.md](UPDATE-NOTIFIER.md).

Chrome verification on November 4 confirmed installed build 2026110404 and its completed four-file update, with retained database recovery archive ID 2 and site-file backup. No updater-specific password or authenticator inputs were present. An additional inspection of the already installed ZIP was rejected because its base build was 2026110402; this does not undo or invalidate the completed run. Replace the distribution ZIP with the next exact-base package instead of reusing an installed release. Backup restoration and interrupted-run recovery have not been exercised by this observation.

The intended static HTTPS address remains https://ke8vpc.net/hub/updates. No directory, release feed or remote installation was created by this build.

Host only distributable signed release ZIPs and feeds. Publish each ZIP under an immutable releases/BUILD/release.zip path, verify its download/hash, then publish stable.json last. The feed and ZIP must use the same configured host and direct credential-free HTTPS responses; redirects and private/reserved DNS addresses are rejected. Keep backups, site configuration, signing keys, agency records and development outputs out of that directory.

An already tested local ZIP can be promoted using --feed-for with its eventual public package URL. This signs a feed for the unchanged ZIP; it does not rebuild, upload or install it. Feeds expire and must be refreshed as documented. Retain immutable release metadata and publish a compatible bridge for installations on an older baseline.

After the host/download checks pass, deliberately configure the target installation:

```php
'updates' => [
    'mode' => 'server',
    'feed_url' => 'https://ke8vpc.net/hub/updates/stable.json',
    // Retain the independently verified public key and existing private storage.
],
```

Config/defaults.php values merge with local overrides. If trust/path fields were previously set in config/app.php, retain them. Host-local paths prepared through the admin setup stay in application settings. Enable automatic metadata checks explicitly if wanted. Both sources retain signature verification, administrator approval, backups and migration journaling; there is no automatic installation. Local ZIP inspection remains available in server mode.

Existing scheduler preferences are retained. A previously enabled release-check job is inert in local mode and becomes eligible again when server mode and its feed are deliberately enabled. Review the preference when making that transition; new installations start with checks paused.

## Phase 3 — separate long-term handoff installation

Create a new independent installation using a clean-install package, an empty database, its own public address, application encryption key, administrator credentials and private update folder. Do not clone the development config/app.php, database, storage, sessions or agency/member records. Register passkeys on the new hostname. The public release verification key may be shared; the private publisher key must not be copied onto the release server or recipient installation.

Before handoff, verify clean setup, module preferences, access controls, release checks, signature/baseline rejection, backup creation and isolated recovery, an approved file update, and a reviewed additive migration on disposable data. Verify browser timeout/resume behavior and retain a written recovery procedure. Existing local/synthetic checks do not complete these hosted gates.

Neither a development release, feed publication nor a Git push authorizes a hosted deployment. Use the documented approval-gated Windows workflow for manual deployments, or the authenticated updater approval for a staged signed release. No migration, backup restore or production install runs as part of publishing a ZIP/feed.
