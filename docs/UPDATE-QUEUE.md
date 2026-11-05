# Numbered local update queue

The combined SITREP/Google export update **2026110506 → 2026110510** also includes this queue feature. If using that package, skip the older standalone 0507 package and its 0508/0509 test pair; those tests require the 0507 starting build. Future numbered releases can start from 0510 normally.

OPSHUB can keep several signed incremental releases in its installation's `/updates` folder. This adds a queue around the existing updater engine; its signature, before-hash, database/module compatibility, migration, backup and health checks remain in force. No protected `app/Updates` engine files are replaced by this feature.

## Enable the queue

Install the queue feature itself through the existing signed `/updates/release.zip` workflow. The initial queue update is build **2026110506 → 2026110507**, version 1.3.57, with no database migrations. Older installations need their matching intermediate packages before this update.

After installing it, upload future packages with unique names, for example:

```
/updates/opshub-update-2026110507-to-2026110508.zip
/updates/opshub-update-2026110508-to-2026110509.zip
```

The folder also accepts `release-BUILD.zip` and the original `release.zip`. The signed contents define the required starting build, target build and version; the filename cannot override them. Other ZIP names and subfolders are not scanned. Publishing now produces both the numbered name and an identical `release.zip` compatibility copy. Upload one copy of each release; identical copies are deduplicated if both are present.

The catalog checks at most 25 recognized packages and 500 MiB combined, retaining the existing per-package limit. Move old uploads out of this folder when needed. They are never deleted automatically. Each installed release retains its own backups, so batches need space for multiple full-site backups as well as their private package copies.

## Install next or all

1. Open **System → Application updates**. **Local update queue** shows signed build paths and verification status, including installed/older uploads and invalid packages.
2. Choose **Prepare next update** for one release, or **Prepare all N updates** for the continuous sequence. Missing intermediate builds and conflicting alternatives are reported; “all” is disabled until the path is unambiguous and complete. A valid prefix can still be prepared one release at a time.
3. Preparation copies all selected ZIPs into private storage, verifies their signatures/payloads, checks the chained before-hashes and PHP/MySQL requirements, and prepares the first release using the existing engine. It does not install anything.
4. Review the build sequence, notes, file lists and database changes. Select **I have reviewed this update** (or **these updates** for a sequence), then choose **Install next update** or **Install all N updates**. The checkbox starts unchecked and is required by the browser and server. Approval is bound to this queue, the signed-in actual administrator and the account's password binding for two hours. Preview/support contexts cannot approve it. There are no extra updater password or authenticator prompts.

Build 2026110513 replaces the earlier typed installation phrase with this review checkbox for single-package and queued updates. Installing that patch still uses the confirmation form in the currently installed build; subsequent approvals use the checkbox. Signature verification, compatible starting build, administrator/CSRF checks, bound-session expiry and mandatory database/full-site backup verification are unchanged. Local validation passed 118 controller approval/access checks, 479 single-update interface checks, 129 queue interface checks, 40 real-signature queue/engine checks and 75 engine contract/recovery checks. Desktop, tablet and phone layouts were checked. Storage, backup, database and provider services in these tests are synthetic; hosted checkbox acceptance remains pending installation.

Build 2026110514 corrects historical package display after the replay floor advances: a verified package targeting the installed build or an older build is labeled **Installed or older**, rather than as an incompatible new upgrade. Verification still precedes that classification; corrupt packages are rejected and future releases below the floor or with a lower version still cannot join the install chain. The queue regression now passes 44 checks. This changes neither the replay floor nor installation eligibility.
5. Keep the page open. Requests run serially. Each release gets verified database and full-site backups, its own file/migration journal and health verification before the next starts. The page reloads between releases so the next step boots the newly installed code and module metadata. Normal access may briefly return at a successfully completed release boundary.

The administrator notifier counts the reachable signed sequence (for example, **2 updates available**). It does not stage or install it. During a prepared or running queue the badge is hidden; use Application updates for its progress. Saved release-server offers and the existing single-package download method still work, but this pass does **not** download a multi-release chain from a remote catalog. Remote multi-release discovery remains a separate increment.

## Pause, failure and recovery

Closing a tab or losing the connection pauses browser-driven progression after any request already in flight. Reopen Application updates. A valid approval in the same session continues; otherwise explicitly approve resuming. Logout, changed credentials, revoked administrator access or approval expiry prevent further steps. A completed engine run is reconciled rather than repeated if its last response was lost.

Any backup, baseline, package, migration, compatibility or health failure stops the queue. Later releases remain untouched. There is no automatic retry of an uncertain migration, rollback, or background/cron installation. A blocked queue requires inspection; it cannot simply be resumed past a failure. Follow [APPLICATION-UPDATES.md](APPLICATION-UPDATES.md) for the affected release's recovery. After its state has been deliberately reconciled/cancelled, cancel the remaining queue and prepare a fresh reviewed path. Never remove a journal or lower the release floor to force progress.

**Cancel remaining queue** is available only when the active release is still unapproved, complete or cancelled. It does not undo completed releases, migrations or operational records. It retains private packages and recovery files. A release already changing files or requiring recovery must be finished/recovered first.

The protected update folder contains `queue-active.json` and `queue-ID/state.json`, with private numbered ZIP copies. The queue's `runs` list points to each existing engine run folder, which retains its database/site backup and before-file recovery data. Completed runs display their database backup ID and run ID. Public uploads can be replaced or removed after preparation without changing the approved private sequence. Keep private journals and backups out of the public `/updates` folder and source control.

Existing release-floor checks remain authoritative. A previously observed newer server offer can make an older intermediate package ineligible. An operator must publish an appropriate reviewed path/bridge; the queue does not weaken replay protection to install it.

## Validation and acceptance boundary

Local tests use ephemeral signing keys, disposable files, the real package verifier and filesystem engine, and synthetic backup/database-migration/health adapters. They cover sequence ordering, legacy fallback, identical-package deduplication, missing and conflicting paths, chained before-hashes, private-copy tampering, public replacement/removal, separate per-release backups/health checks, failed backups and uncertain migrations, lost-response reconciliation, ownership, approval and locking. Controller tests cover actual administrator/session/CSRF guards and credential-bound queue grants. Browser fixtures check approval, progress, stopped errors and responsive layouts at 1366/768/390 pixels.

These checks do not establish hosted multi-release installation, real database migration success, backup restoration, physical recovery or remote release-catalog acceptance. After installing the feature, the two optional identity-only test packages can exercise the local queue without changing application features or schema. Upload both numbered ZIPs side by side, prepare all, review two one-file releases, approve, and verify the sequence finishes and the badge clears. No package is uploaded or installed by building it.

Validation for this build passed 40 signed queue/engine checks, 94 controller access/approval checks, 120 queue browser checks, the existing 455 legacy updater UI checks, 75 updater contract/recovery checks, 28 notifier cache checks, 23 notifier browser checks, nine module-policy checks, seven process/scheduling checks, six encrypted-backup adapter checks and the offline publisher checks. Backup/database/health adapters in these local scenarios are synthetic. Mobile approval and displayed release details were visually inspected in local fixtures; no hosted queue installation or database change was performed.
