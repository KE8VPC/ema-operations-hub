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

## Device controls

Administrators enroll a specific user, primary organization, device label, and authorization duration from 1 to 168 hours. The device UUID is selected in the field app. Synchronization requires the signed-in user, active enrollment, matching device UUID, non-revoked state, unexpired authorization, and current manager access to the selected incident.

Revocation cannot reach a disconnected browser immediately. Expiration bounds this risk. On reconnection the server rejects revoked or expired devices. A lost device still requires normal agency mobile-device response, credential reset when appropriate, session revocation, and device-management controls.

## Photo controls

Only content-validated JPEG and PNG files up to 10 MB each are accepted. Files receive randomized protected storage names and SHA-256 hashes. They are served through an authenticated incident-access route, not a public upload URL. Mobile browsers may offer direct camera capture, but behavior varies by device.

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

Test on a non-production Test incident. Exercise connected save, photo validation, unauthorized photo access, device enrollment, airplane-mode draft/photo capture, manual sync, duplicate retry, expired enrollment, revoked enrollment, server-version conflict, session expiry, deliberate local-data removal, and module disable/re-enable with data preservation.
