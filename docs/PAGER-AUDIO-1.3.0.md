# Pager Audio Importer 1.3.0

## Data flow

The external recorder remains responsible for tone detection, recording, filename creation, and SFTP transfer. The plugin reads completed `.mp3` files from a configured absolute filesystem directory such as `/home/account/example.org/audio`; it does not accept browser uploads and does not scrape a directory URL.

The final six underscore-separated numeric filename fields are parsed as `year_month_day_hour_minute_second`. Everything before them is the agency key. Examples:

```text
Example_FD_2026_08_21_16_08_33.mp3
County_All_Call_2026_08_09_20_19_46.mp3
St_Johns_FD-EMS_2026_08_24_11_22_15.mp3
```

## Security and storage

Prefer a recorder folder outside the public domain directory. If the existing folder is `example.org/audio/`, place this `.htaccess` inside that audio folder and verify a direct MP3 request returns Forbidden:

```apache
Require all denied
```

The PHP account still needs filesystem read access. Never use permissions `777`. The application stores metadata and hashes in MySQL but leaves original audio in the recorder folder. Playback uses an authenticated route, organization visibility checks, basename confinement, real-path confinement, MP3 extension validation, and byte-range streaming.

## Installation order

1. Back up MySQL, `config/app.php`, and `storage/uploads/`.
2. Upload the 1.3.0 package over the existing application without deleting the live directory.
3. Apply Core migration `008_pager_audio_release.sql` through **Updates**.
4. Open **Modules**, locate Pager Audio Importer, and apply its `001_pager_audio.sql` migration.
5. Activate the plugin with the current administrator password.
6. Configure agency rules and Wednesday/Saturday test schedules before enabling imports.
7. Open **Pager Audio → Importer settings**, enter the absolute folder, choose an active service user, set a completion delay, and initially leave imports disabled.
8. Protect the source folder and verify direct HTTP access is forbidden.
9. Enable the importer and run one manual SSH scan from the application directory: `php tools/scan-pager-audio.php`.
10. Add a five-minute server cron only after manual acceptance succeeds and the correct PHP executable is confirmed by SSH.

## Acceptance matrix

Test with synthetic, non-sensitive audio:

1. Valid mapped filename parses agency and timestamp correctly.
2. `St_Johns_FD-EMS` preserves underscores and hyphen in its agency key.
3. Impossible date and malformed name enter review without an incident.
4. A young/partially uploaded file remains waiting and is not hashed.
5. Repeated scan of an unchanged file creates no second record.
6. Same MP3 bytes under another valid filename are marked Duplicate.
7. Wednesday and Saturday schedule matches perform Ignore or Review Only exactly as configured, including a schedule crossing midnight.
8. A matching active incident is linked and receives the mapped agency participation.
9. Delayed Mutual Aid and CERT pages match within their extended configured windows.
10. An unmatched Attach Existing page goes to review.
11. Auto Create without a service user or complete defaults becomes a candidate.
12. Auto Create with complete configuration creates exactly one incident and outbox event.
13. Manual Link, Create, and Ignore decisions produce Audit entries.
14. Authorized playback works and seeking works; signed-out, unauthorized, traversal, missing-file, and direct `/audio/` requests fail.
15. Two simultaneous scanner commands result in one scan and one clean lock refusal.
16. Plugin disable removes its routes/navigation while preserving metadata, files, migration history, and incidents.
17. Login, 2FA, Incidents, EOC, Changelog, Modules, System Health, and Audit pagination remain operational.

Do not publish the 1.3.0 changelog entry until these checks pass on the target host.
