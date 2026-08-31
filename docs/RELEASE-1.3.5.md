# EMA Operations Hub 1.3.5 release

Version 1.3.5 combines incident media and offline-location resilience. It adds secure MP4 attachment handling, protected byte-range playback, media-aware incident attachments, attachment captions, printable incident photos, non-image attachment listings, mobile print readiness, effective PHP upload-limit checks, and Damage Assessment GPS/EXIF provenance.

## Release status

Released on 2026-08-30 after hosted final acceptance. Core 1.3.5 and Damage Assessment 1.4.0-beta reported zero pending migrations and healthy status. Final acceptance covered MP4 upload, playback and seeking; protected attachment handling; printable incident photos; offline GPS synchronization; JPEG EXIF location handling; and the mobile field workflow.

## Upgrade order

1. Back up application files and the database. Preserve `config/app.php`, `storage/`, uploads, recordings, and external audio.
2. Upload the complete 1.3.5 package with paths preserved.
3. Open **System > System updates** and apply `015_incident_media.sql` before uploading new attachments or opening printable incident reports.
4. Open **Administration > Modules** and apply Damage Assessment migration `005_offline_location_provenance.sql`.
5. Confirm Core reports `1.3.5`, Damage Assessment reports `1.4.0-beta`, both migration counts are zero, and module health passes.
6. Reopen the Offline Field Assessment page while online so service-worker cache `ema-field-v5` replaces the prior field application.

## Configuration

Defaults are provider-neutral and merge into existing `config/app.php` installations:

```php
'uploads' => [
    'document_max_bytes' => 10485760,
    'video_max_bytes' => 104857600,
    'allowed_extensions' => ['pdf','png','jpg','jpeg','doc','docx','xls','xlsx','csv','mp4'],
],
```

The effective maximum is also constrained by PHP `upload_max_filesize` and `post_max_size`. System Health shows the application limits and effective PHP request limit. If the PHP limit is below the configured 100 MB video limit, either reduce the application limit or adjust hosting PHP settings through the hosting control panel.

## Incident media acceptance

Use a Test-classified incident with authorized collaboration access.

1. Upload a small valid JPEG with a caption. Confirm inline display, protected download, and printable report display.
2. On a phone, open the printable report. Confirm the Print button waits for the protected image and the photo/caption remain within the page width.
3. Upload a small valid MP4 with a caption. Confirm inline HTML5 playback, seeking, pause/resume, and protected download.
4. Confirm an unauthenticated/private window cannot retrieve either media URL.
5. Rename a non-MP4 file to `.mp4` and confirm it is rejected as an invalid MP4 container.
6. Attempt a file above the application or PHP limit and confirm a controlled validation message rather than an HTTP 500.
7. Confirm PDF/office/CSV attachments remain downloadable and appear in the printable report's Other attachments table.

Do not use sensitive operational media for initial acceptance testing.

## Offline location acceptance

Use an enrolled agency-controlled phone and a Test-classified incident.

1. Reload Field Assessment online and confirm the new location-status panel appears.
2. Enter airplane mode, select **Use current GPS**, and confirm success or a permission/timeout explanation. GPS hardware may work without internet, but device/browser behavior varies.
3. Select a JPEG known to contain GPS EXIF data. Confirm the photo shows coordinates, capture time when present, and `accuracy not supplied by EXIF`.
4. Select **Use photo location for assessment** and confirm the assessment location source becomes Photo EXIF with blank accuracy.
5. Select a PNG, screenshot, or metadata-stripped JPEG and confirm the interface states that no JPEG GPS metadata was found.
6. Queue while offline, reconnect, synchronize, and confirm assessment/photo location source survives on the server and printable report.
7. Manually edit coordinates and confirm source changes to Manual.
8. If multiple photos contain materially different coordinates, review them individually before choosing an assessment location. This release does not silently average them.

EXIF metadata may be removed by camera settings, messaging applications, browser transformations, or privacy controls. The system never fabricates EXIF accuracy or assumes the photo location is the current responder location.

## Security boundaries

- MP4 requires an allowed extension, accepted MIME type, and an ISO Base Media `ftyp` container signature.
- Files retain randomized private storage names and SHA-256 hashes.
- Incident authorization is checked before every inline or download response.
- Video seeking uses a single validated byte range and returns HTTP 416 for malformed/unsatisfiable ranges.
- Inline rendering is limited to JPEG, PNG, and MP4; office/PDF/CSV content remains attachment-only.
- Offline EXIF parsing occurs locally in the browser and does not contact a third party.
- When the host provides PHP EXIF support, synchronized JPEG GPS/capture metadata is parsed again from the stored file and takes precedence over client-supplied EXIF values; System Health reports whether this verification is available.
- Location source and accuracy remain separate; EXIF accuracy is stored as unknown.
