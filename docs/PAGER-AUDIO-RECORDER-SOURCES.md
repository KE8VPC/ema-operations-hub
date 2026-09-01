# Pager Audio recorder sources

Pager Audio is the internal intake, authorization, playback, agency-mapping, and incident-correlation subsystem. TwoToneDetect is an external recorder program that monitors two-tone radio traffic, creates MP3 recordings, and transfers them to the configured server folder. The project does not rename its routes, permissions, database tables, scanner command, or scheduled-job key to TwoToneDetect because other compatible recorders may use the same intake contract.

## Source profile

Administrators with `pager_audio.manage` configure:

- a human-readable source name, such as `TwoToneDetect`;
- a stable lowercase identifier, such as `twotonedetect-01`;
- the physical or operational recorder location;
- a coverage description;
- the recorder timezone used by filename timestamps; and
- an optional interval after which module health warns that no recording has arrived.

The source identifier is copied onto each newly detected file. Renaming the display name does not change historical identity. If an old record predates this feature and has no saved identifier, the interface displays the current source identifier as a clearly operational fallback.

The no-recording warning is disabled by default because silence may be normal. Enabling it does not prove that radio traffic was missed; it only reports that the application has not imported a new recording within the selected interval.

## Timing meanings

- **Paged** comes from the date and time encoded in the accepted filename format.
- **Received** is when the EMA application detected and recorded the completed server file.
- **File modified** is server filesystem metadata and is retained for upload-completion handling.

The configured source timezone determines how new filename timestamps are interpreted; the importer converts them into the application timezone before matching or storing them. It does not rewrite existing filenames or historical timestamps.

## Upgrade and acceptance

1. Back up application files and the database.
2. Disable the Pager Audio scheduled job and pseudo-cron scan while files and schema are being updated.
3. Upload the update with paths preserved.
4. Apply Core migration `022_release_1_3_12.sql`.
5. Apply Pager Audio migration `003_recorder_source_profile.sql`, then confirm Pager Audio reports version `1.2.0-beta`, zero pending migrations, and healthy or intentionally disabled status.
6. Open **Pager Audio → Importer settings**, review the prefilled TwoToneDetect source profile, enter the actual recorder location and coverage, and save with the current administrator password.
7. Upload a uniquely named non-operational test MP3, run the scanner manually, and verify agency parsing, page time, received time, source identifier, authenticated playback, and normal incident/linking behavior.
8. Re-enable scheduled execution only after manual acceptance passes.

Do not put recorder credentials, transfer passwords, or secrets in the source name, location, coverage, or identifier fields.
