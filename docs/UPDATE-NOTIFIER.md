# Administrator update notifier

The numbered-package queue adds a reachable-release count to the badge, such as **3 updates available**. Both numbered uploads and legacy `release.zip` participate; duplicate copies of the same ZIP count once. Prepared/running/blocked queues suppress the badge in favor of their Application updates status. See [UPDATE-QUEUE.md](UPDATE-QUEUE.md). Release-server multi-release discovery is not yet included.

The common application administration bar displays **Update available**, linking to **System → Application updates**, when a newer compatible release is detected. The badge is outside the collapsed administration menu on phones and tablets. Only the actual System Administrator sees it; agency preview/support sessions and ordinary users do not receive it. It is separate from the existing pending database-migration count.

In local mode, upload the signed package as `updates/release.zip`. The notifier verifies its signature and payload, installed base build, version and release floor. Already installed, older, invalid and incompatible packages do not trigger the badge. During an unfinished or recovery-required update run, the badge is hidden; use Application updates to finish or review that run.

In release-server mode, a saved, unexpired compatible offer from the existing release checker can also trigger the badge. Enable **Check automatically** in **Application updates** and run hosting cron or enable visitor-triggered scheduling. The check is due every 15 minutes by default. An enabled legacy 12-hour schedule adopts the shorter interval on its next eligible dispatcher run. Visitor-triggered checks wait for site activity, and the banner reads the last verified offer.

The browser requests status when the page opens and every minute while it is visible. An unchanged upload's verification result is cached in the administrator's session for at most 60 seconds. File metadata, installed identity, user, signing key or release-floor changes invalidate that cache. A failure to check status hides the badge. Open Application updates for detailed status if the badge is absent unexpectedly. Guest, public and wallboard layouts do not include it.

Availability is a review hint, not an installation-readiness guarantee. The existing staging checks still verify destination files, requirements and migration compatibility. The notifier neither stages nor installs an update, deletes a ZIP, runs migrations, changes the release-check schedule, or alters backups. Explicit installation approval and backup requirements remain in place.

## Validation

Local validation commands:

```
php tools/dev/test-application-update-notice.php
php tools/dev/test-application-update-access.php
php -d extension=zip -d extension=sodium tools/dev/test-application-updater.php
node tools/dev/test-application-update-notice.cjs
```

The browser checks render the shared administration navbar at 1366, 768 and 390 pixels with synthetic status responses. The updater contract checks use disposable files and ephemeral signatures. These are local checks, not hosted acceptance.

After installation, the installed release ZIP should not trigger the badge. To accept positive hosted detection, upload a subsequent signed package built for the installed identity, visit another ordinary application page as the actual administrator, and confirm the badge opens Application updates. Check it again after installation to confirm it disappears. Ordinary users and preview/support sessions must not see the badge.

### Hosted checkpoint — November 5, 2026

The operator reported the notifier working with the signed identity-only test package (2026110503 → 2026110504). Subsequent authenticated Chrome inspection confirmed installed build 2026110504, the completed one-file run with zero database updates, retained database recovery archive ID 9 and site-file backup, and an installed-package status with no new update available. Home no longer displayed the update badge. This accepts the local notification/install/clear workflow. Release-server checks, independent-user hosted access checks, recovery and physical backup restoration remain separate gates.
