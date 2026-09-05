# Pager Audio retention 1.2.0-beta

This update adds optional deletion of MP3 files from the configured Pager Audio source directory. Retention is disabled by default.

## Upgrade

1. Back up the application, database, and source MP3 directory.
2. Upload the update with paths preserved.
3. Open System, then Modules, and apply Pager Audio migration `003_audio_retention.sql`.
4. Confirm Pager Audio reports version `1.2.0-beta` and zero pending migrations.
5. Open Pager Audio, then Importer settings, and choose a retention policy and number of days.
6. Save while retention is disabled first, review the eligible count, then enable the intended policy.
7. Run the purge manually with a disposable test MP3 before relying on scheduled cleanup.

## Policies

- **Recording age:** deletes an imported source MP3 after its file-modification timestamp is older than the configured number of days.
- **Linked incident closed:** deletes only recordings linked to an incident whose status is marked closed and whose close or last-update timestamp is older than the configured number of days. Unlinked and open-incident recordings remain untouched.

The database record, filename, timestamps, organization, incident relationship, and audit trail remain after deletion.

## Scheduling

The migration registers `pager_audio_purge` as a daily scheduled job. It can run through pseudo-cron or manually from Scheduled Jobs. For a hosting control-panel cron, use:

```text
php tools/purge-pager-audio.php
```

Do not schedule overlapping purge processes. The scheduler uses a shared Pager Audio maintenance lock and a configurable per-run limit.

## Safety boundary

The purge accepts only imported `.mp3` basenames directly inside the configured source directory. It rejects symbolic links, nested paths, non-MP3 names, and targets resolving outside that directory. Physical deletion is permanent; retain an independent backup when required by records policy.
