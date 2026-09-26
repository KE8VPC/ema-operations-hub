# Stable releases: Damage Assessment 2.2.2 and Pager Audio 1.4.1

Damage Assessment and Pager Audio are graduated from prerelease labels on September 26, 2026. Stable describes their documented, hosted-accepted support boundaries; it does not imply that every planned enhancement in the project roadmap is complete.

## Damage Assessment 2.2.2

Supported capabilities include organization- and incident-scoped online and offline field entry, enrolled field devices, multi-photo capture, protected photo delivery, GPS and EXIF provenance, review history, conflict handling, recoverable assessment and photo deletion/restoration, duplicate evidence controls, printable reports, and CSV export.

Operational use still requires correct organization memberships, role permissions, device enrollment, upload limits, HTTPS, backups, and a final agency policy for evidence retention and review.

## Pager Audio 1.4.1

Supported capabilities include bounded MP3 folder scanning, TwoToneDetect and compatible filename profiles, recorder/source identity, organization rules and pending mappings, organization-scoped lists and playback, authenticated byte-range audio delivery, manual and configured automatic incident workflows, unlink/relink handling, scheduled retention, missing-file reconciliation, and recoverable removal of missing unlinked entries.

Pager Audio remains an optional fallback and corroborating intake. It does not replace authoritative CAD data, silently overwrite incident fields, or guarantee that every third-party recorder filename can be decoded. New receiver formats should be validated with real sample filenames before enabling automatic incident creation.

## Upgrade and acceptance

1. Back up the application, database, protected storage, and external audio folder.
2. Pause Pager Audio scheduled scanning while uploading the package.
3. Upload the package over the application root with paths preserved.
4. Apply Damage Assessment migration `008_stable_release.sql`.
5. Apply Pager Audio migration `006_stable_release.sql`.
6. Confirm Damage Assessment `2.2.2` and Pager Audio `1.4.1`, zero pending migrations, and healthy module/plugin status.
7. Confirm an authorized assessment opens with its protected photos and printable report.
8. Run one manual Pager Audio scan, play one authorized recording, and confirm unauthorized organization access remains denied.
9. Re-enable only the scheduled jobs previously enabled by the administrator.

These migrations publish milestone changelog entries only; they do not alter operational records or permissions.
