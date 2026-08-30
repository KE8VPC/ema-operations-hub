# Damage Assessment and Offline Field Operations

## Scope

The optional module supports organization-owned storm and incident damage assessments, protected photographs, review, verification, bounded field-device enrollment, offline local queues, and synchronization. It is subagency-neutral: the installation operator, incident owner, assessment owner, participating organization, and external reporting owner remain separate concepts.

## Offline boundary

The field page is a Progressive Web App for intermittent connectivity. It caches the field interface and stores pending records and photo blobs in the browser's IndexedDB. This is not a second authoritative database and not a full copy of the administrative application.

Local browser storage is not represented as cryptographically encrypted by this release. Use only agency-controlled devices protected by operating-system encryption, screen lock, managed browser profiles, and device policy. Minimize sensitive data. A future cryptographic envelope requires a reviewed key-recovery and device-loss design; adding cosmetic client encryption without defensible key management would provide false assurance.

## Synchronization guarantees

- Each assessment uses a device-generated UUID.
- Each submission has a SHA-256 idempotency key.
- Successful synchronization returns a server version and removes the local queued copy.
- A retry with the same idempotency key returns the original receipt instead of duplicating the assessment.
- If the server version changed, the client payload is preserved in the conflict table and is not silently applied.
- Background Sync is opportunistic. The visible Sync pending button is the authoritative user control.
- An expired session or CSRF token requires reconnecting and reloading the field page; local queued work remains until successful sync or deliberate removal.
- Each failed queue item shows the server or connectivity message, photo count and size, a deliberate retry control, and a local-removal control. A non-JSON server response is treated as a recoverable sync error instead of discarding the queue item.
- Version conflicts are not retried automatically. Resolve the server record deliberately, then retain or remove the local evidence according to agency procedure.

## Device controls

Administrators enroll a specific user, primary organization, device label, and authorization duration. The default is 24 hours and the initial maximum is 168 hours. Administrators may configure both values, subject to a hard maximum of 720 hours (30 days), and may renew an active or expired authorization without changing the device UUID. Each enrollment and renewal records its actual duration in the audit log.

The device UUID is selected in the field app. Synchronization requires the signed-in user, active enrollment, matching device UUID, non-revoked state, unexpired authorization, and current manager access to the selected incident.

Revocation cannot reach a disconnected browser immediately. Expiration bounds this risk. On reconnection the server rejects revoked or expired devices. A lost device still requires normal agency mobile-device response, credential reset when appropriate, session revocation, and device-management controls.

## Assessment lifecycle

Damage assessment deletion is recoverable. Users require the dedicated delete permission, manager access to the incident, and a reason between 5 and 500 characters. Deleted assessments are excluded from active lists and become read-only. Their photos remain protected and available only to users authorized to view deleted records.

Users with the dedicated restore permission and incident manager access may view the deleted list and restore an assessment. Delete and restore operations increment the record version and write audit events. An offline copy cannot synchronize over a deleted server record; it remains in the local queue with an instruction to restore the server record first.

## Mobile capture layout

The field form is organized into assignment, classification/location, conditions/impact, and photo sections. Mobile controls use touch-sized targets, status indicators remain visible, and the queue actions remain reachable at the bottom of the viewport. Saving a record retains the selected device and incident for the next field observation. Raw phone GPS precision is accepted; latitude and longitude are normalized to seven decimal places and accuracy is normalized to two decimal places when the record enters the queue.

Administrative assessment pages display the recorded coordinate pair and accuracy without selecting a commercial map provider. The Open in map app link uses the device-neutral `geo:` scheme, and the copy control supports transfer into an agency-approved GIS or mapping tool.

If a reconnect occurs after the authenticated form session expires, synchronization returns an explicit session-expired message. Reload the field page while online to refresh the session, then use Sync pending. Reloading does not delete IndexedDB queue records.

## Photo controls

Only content-validated JPEG and PNG files up to 10 MB each are accepted. Files receive randomized protected storage names and SHA-256 hashes. They are served through an authenticated incident-access route, not a public upload URL. Mobile browsers may offer direct camera capture, but behavior varies by device.

The offline field form maintains a photo tray for the current assessment. A responder may open the camera or photo picker repeatedly; every accepted selection is accumulated instead of replacing the previous capture. The tray shows the photo count and total size and allows individual photos to be removed before the assessment is queued. All retained photos synchronize with the same assessment.

Each queued photo may carry a category and caption. Capture time is derived from the selected file when available, and the assessment coordinates are copied to each photo at queue time. Authorized reviewers may correct the category, caption, capture time, and photo coordinates without exposing the protected storage path. Metadata edits increment the assessment version and write an audit event.

## Review and verification

Reviewers select Reviewed, Verified, or Needs correction. Verification requires an explicit verified severity; it does not silently assume the initial field severity. Correction requests require explanatory notes. Every decision is appended to an immutable review-history table while the assessment retains its current decision for list and reporting use.

## Reporting and export

Every accessible assessment has a printable report containing incident context, current and verified severity, coordinates, conditions, impact, provenance, review history, and protected photos. The report uses the same incident visibility and deleted-record rules as the assessment page; photo requests still pass through the authenticated photo route.

Incident CSV export requires the dedicated `damage_assessment.export` permission in addition to incident visibility. Active-list exports exclude deleted assessments. The deleted-record view may produce a complete export only for users with restore access. Export actions are audited, and text fields beginning with spreadsheet-formula characters are neutralized before download.

## Not included

- Full administrative operation while offline.
- Silent guaranteed background transmission.
- Remote erasure of a disconnected device.
- Client-side encryption or agency key escrow.
- Image resizing, thumbnails, resumable chunk uploads, EXIF stripping, or photo redaction.
- Map visualization, FEMA/state exports, or authoritative external damage classifications.
- A deployable local LAN server or server-to-server replication.

These are later gates. The local incident-node option should be evaluated only after field exercises prove the PWA queue and conflict workflow.

## Activation

Upload the module folder, open System > Modules, apply its migration, activate it, and assign its permissions through role administration. System Administrator receives all module permissions automatically. Other roles receive none until explicitly assigned.

## Acceptance

Test on a non-production Test incident. Exercise connected save, multiple repeated phone-camera captures on one assessment, offline photo category/caption/capture metadata, administrative metadata correction, photo removal before queueing, photo validation, unauthorized photo access, explicit verified severity, correction-note enforcement, review-history persistence, printable report/photo output, permission-restricted CSV export, spreadsheet-formula neutralization, coordinate copy/map-app handoff, device enrollment, configurable duration boundaries, renewal, airplane-mode draft/photo capture, mobile layout at narrow viewport widths, manual sync, non-JSON server failure, per-record retry and removal, duplicate retry, expired enrollment, revoked enrollment, server-version conflict, delete/restricted visibility/restore, sync rejection against a deleted record, session expiry, deliberate local-data removal, and module disable/re-enable with data preservation.

### Hosted 1.1.0-beta acceptance result

Accepted on the hosted environment on 2026-08-30. Migration `002_recoverable_deletion_and_device_duration.sql` applied successfully. The accepted checks included the mobile field layout, raw phone GPS input normalization, repeated multi-photo capture on one offline assessment, reconnect synchronization with all photos, address-based assessment names, recoverable deletion and restoration, configurable device-duration settings, and device authorization renewal.

The initial upload briefly produced a 500 response because the enabled module code was opened before migration `002` was applied. Applying the pending module migration resolved the response. Future upgrades must apply a module's pending migration before opening its operational routes.

### Hosted 1.2.0-beta acceptance result

Installed and interface-verified on the hosted environment on 2026-08-30. Migration `003_photo_metadata_and_review_history.sql` applied successfully; the module reported version `1.2.0-beta`, zero pending migrations, and healthy status. Protected-photo metadata controls, explicit severity verification, and the immutable review-history interface loaded successfully.

### Hosted 1.3.0-beta acceptance result

Accepted on the hosted environment on 2026-08-30. Migration `004_damage_assessment_export_permission.sql` applied successfully; the module reported version `1.3.0-beta`, zero pending migrations, and zero failures. Printable reports, protected report photos, provider-neutral coordinate handoff, incident CSV export with three active assessment rows, the `ema-field-v4` cache, offline queue capture with a photo, reconnection synchronization, and return to zero pending records were verified. FTP revision `r1` resolved an empty CSV attachment response by buffering the completed export and sending an explicit content length.
