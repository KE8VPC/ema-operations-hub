# EMA Operations Hub 1.3.13 Damage Assessment completion release

Core 1.3.13, Damage Assessment 2.0.0, and Operational Mapping 1.2.0 complete the intended first production scope of field damage reporting. Hosted migration and browser acceptance passed on 2026-09-01, including verified-status preservation, transactional duplicate rejection, explicit duplicate retention, recoverable photo deletion/restoration, protected report rendering, map continuity, and lifecycle audit events.

## Included

- Recoverable individual-photo deletion and restoration with required reasons and audit events.
- Assessment-scoped SHA-256 duplicate detection. Online users must deliberately retain an identical duplicate with a reason. Offline synchronization retains duplicate evidence, labels it for review, and never silently discards it.
- Active assessment lists, reports, photo counts, and map previews exclude deleted photos.
- Field-device descriptions, mandatory revocation reasons, understandable authorization choices, and a seven-day hard maximum.
- Organization-scoped device listing, enrollment, renewal, and revocation for non-system administrators.
- Damage Assessment report footer values reuse the administrator-managed copyright, organization, credit, and revision settings.
- Operational Mapping includes only non-deleted assessments with valid coordinates that the current user may view. Restricted-incident checks occur before coordinates, links, or photo URLs enter the page payload.
- Editing or adding photos to a reviewed or verified assessment preserves its workflow status. Assessment updates and photo validation now share one database transaction, so a rejected duplicate cannot partially change the assessment.

## Upgrade order

1. Back up the application files and database.
2. Preserve `config/app.php`, `storage/`, protected uploads, external recordings, and local credentials.
3. Upload the update with paths preserved.
4. Apply Core migrations `023_release_1_3_13.sql` and `024_finalize_1_3_13.sql` through System updates.
5. Deactivate Damage Assessment, apply module migration `006_photo_lifecycle_and_duplicates.sql`, and reactivate it.
6. Operational Mapping has no schema migration in this release; confirm it reports 1.2.0 and remains healthy.
7. Review the new photo permissions. Migration 006 grants them only to System Administrator by default.
8. Confirm migration 024 marks the accepted 1.3.13 changelog entry Released, public, and dated 2026-09-01.

## Required acceptance

1. Confirm zero pending Core and module migrations and healthy Damage Assessment and Operational Mapping rows.
2. Upload two different photos, then attempt to upload an identical file. Confirm the duplicate is rejected unless retention is selected and a 5–500 character reason is entered.
3. Delete one photo with a reason. Confirm it disappears from active detail, count, print report, and map preview without deleting the protected file.
4. Open deleted photos as an authorized user, restore the photo with a reason, and confirm it returns.
5. Confirm users without the two photo lifecycle permissions cannot invoke either route.
6. Confirm an Agency Administrator sees and manages only devices in an organization they may update; test enrollment, renewal, expiry, and reasoned revocation.
7. Confirm no device authorization can exceed seven days.
8. On a physical phone, create multiple offline assessments with multiple photos, GPS and JPEG EXIF location; reconnect, interrupt one sync, retry, and confirm each assessment synchronizes once.
9. Print an assessment on phone and desktop. Confirm active photos, captions, provenance, configured footer, record version, and page layout.
10. With Operational Mapping enabled, test an authorized assessment marker, severity color, popup, protected thumbnail, and detail link. Repeat with a second account lacking incident access and confirm the coordinates, photo URL, and record are absent from the page payload.
11. Delete an assessment and confirm it disappears from the map. Restore it and confirm it returns only when otherwise authorized.
12. Review the photo lifecycle, duplicate-retention, field-device, and map-related audit events.

Local PHP and MySQL remain unavailable in this workspace, so local JSON parsing, Git diff checks, route and permission tracing, placeholder review, and package inspection are structural evidence. Hosted PHP 8.5.5 and MySQL migration checks passed. Earlier physical-phone offline synchronization passed, and the final Chrome acceptance confirmed protected printing, photo lifecycle and duplicate controls, verified-status transaction behavior, permission-filtered mapping continuity, and audit events. Multi-account authorization boundaries should remain part of recurring regression testing as additional agency accounts are exercised.
