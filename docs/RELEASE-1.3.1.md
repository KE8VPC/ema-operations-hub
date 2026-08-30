# EMA Operations Hub 1.3.1 — DreamHost upgrade and acceptance

This is an upgrade milestone for an existing 1.3.0 installation. It preserves the generated `config/app.php`, private storage, users, incidents, EOC activations, Pager Audio records, and module migration history.

## Before uploading

1. Back up the MySQL database, `config/app.php`, `storage/uploads/`, and any recorder MP3 folder that is not independently backed up.
2. Confirm at least one active System Administrator can sign in and complete 2FA.
3. Temporarily disable the DreamHost cron entry that runs `php tools/scan-pager-audio.php`.
4. Record the current Pager Audio settings and verify the recorder continues uploading complete MP3 files while the scanner is paused.

## Upload and migrate

1. Extract the 1.3.1 ZIP locally and upload its contents over the existing `/ema/` directory. Do not delete or rename the live directory first.
2. Do not overwrite a working `config/app.php` with a local configuration. Release packages should not contain an installed configuration.
3. Sign in and open **Updates**. Apply the three pending Core migrations in their displayed order: `009_multi_agency_sharing.sql`, `010_background_scheduler.sql`, and `011_release_1_3_1.sql`.
4. Open **Modules**, select **Pager Audio Importer**, and apply `002_agency_candidates.sql`.
5. Open **System** and confirm application version 1.3.1, zero pending Core migrations, database connectivity, base-path detection, required extensions, and writable storage.
6. From SSH in the application directory, run the host-native syntax check described below before resuming automated imports.

## DreamHost native syntax check

From the directory that contains `index.php`, run:

```sh
find app plugins tools -type f -name '*.php' -print0 | xargs -0 -n1 php -l
```

Every file must report `No syntax errors detected`. If the domain uses a versioned PHP binary, replace `php` with the same binary configured for the site and cron job.

## Operational acceptance

1. Confirm an existing single-agency user retains normal incident and EOC access.
2. Assign a test user to two agencies. Confirm the user sees authorized records from both and does not see an unrelated restricted incident.
3. Create separate incidents for two related agencies. Share one incident as **View** and another as **Collaborate**; verify the permitted actions differ.
4. Add an agency as a participating agency and verify access is granted. Revoke the share and verify access is removed without deleting the participation history or incident.
5. Relate two incidents and confirm each incident links back to the other.
6. Upload a correctly named MP3 for an unknown agency key. Run the scanner manually, approve or map the pending agency, reprocess it, and verify the resulting recording is reviewable.
7. Link a recording to an incident. Confirm it appears and plays on the incident page, then unlink it with a reason and confirm it returns to review.
8. Print an EOC activation and inspect the browser print preview for activation details, operational periods, linked incidents, and revision footer.
9. Open **Scheduled Jobs**, leave pseudo-cron disabled initially, and run Pager Audio manually. Confirm a completed job-history row and no duplicate incident or MP3 record.
10. Re-enable the DreamHost cron job and allow one scheduled scan to finish. Confirm its job history and protected log contain no error.
11. Only if real cron is unavailable, disable the real cron job first, enable pseudo-cron, browse normal GET pages after the configured interval, and confirm one due job runs. MP3 playback requests must not trigger pseudo-cron.

## Security acceptance

1. Verify login, logout, password change, 2FA challenge, recovery-code regeneration, and administrator 2FA reset.
2. Verify deactivating the final active System Administrator is rejected.
3. Submit duplicate user and changelog values and confirm friendly validation appears instead of a 500 error.
4. Attempt direct access to the recorder `/audio/` folder and private upload paths; Apache must deny those requests.
5. Verify a user without incident access cannot download its attachment or play its linked Pager Audio recording.
6. Review `storage/logs/` and the DreamHost error log after the acceptance run.

## Rollback boundary

Do not try to reverse the database migrations by deleting tables or columns. If acceptance fails, disable the Pager Audio cron and pseudo-cron, preserve logs, and restore the pre-upgrade application files and database backup together. Restoring only files or only the database can leave code and schema versions inconsistent.

## Readiness statement

The release package can be structurally checked off-host, but production readiness is established only after DreamHost runs the PHP syntax check, applies both Core and plugin migrations, and passes the operational and security acceptance tests above.
