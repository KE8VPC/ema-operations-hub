# EMA Operations Hub 1.3.12 released

Core 1.3.12 and Pager Audio 1.2.0-beta identify TwoToneDetect or another compatible recorder as the source of imported pager audio without coupling the application to one recorder product.

## Included

- Configurable recorder display name, stable source identifier, location, coverage, and timezone.
- Optional no-recording health threshold, disabled by default.
- Source identifier snapshots on newly imported recordings.
- Pager Audio source summary and separate paged/received timestamps.
- Source-aware module health messages.
- Retry-safe Pager Audio migration `003_recorder_source_profile.sql`.

Filename parsing, agency mapping, recurring test exclusions, duplicate detection, incident creation/linking, authenticated playback, scheduled execution, permissions, and internal Pager Audio names remain unchanged.

## Hosted acceptance

Accepted on the hosted installation on 2026-08-31. Core migration 022 and Pager Audio migration 003 applied successfully. The TwoToneDetect source profile, source-aware Pager Audio interface, and existing import workflow operated correctly, and the changelog was promoted to Released on the testing site.

## Upgrade order

Disable Pager Audio scheduled execution, upload all update files, apply Core migration 022, apply Pager Audio migration 003 under **Modules**, configure and save the source profile, run a manual acceptance scan, and only then re-enable scheduling.
