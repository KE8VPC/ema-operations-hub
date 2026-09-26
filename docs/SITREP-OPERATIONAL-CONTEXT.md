# SITREP operational context expansion

Accepted milestone: Core 1.3.55 / Operational Mapping 1.31.1-alpha. Runtime acceptance was performed on Core 1.3.54 before the milestone version change. The primary administrator workflow passed hosted Chrome acceptance on 2026-09-26; the existing CERT Viewer and module disable/restore checks also passed. The linked-incident metadata fix passed local checks and hosted Viewer list/detail plus administrator print retesting; additional access permutations and provider fixtures remain as recorded in `SITREP-OPERATIONAL-CONTEXT-ACCEPTANCE-20260926.md`. The final package includes Core 1.3.55 and migration 076, which publishes the accepted milestone changelog only. Upload it and run System updates; no operational schema change is included.

## Behavior

SITREP list, detail and print metadata now follow incident view permission, ownership/sharing, restricted access and non-voided status. Denied incident titles, numbers and links are omitted from these read-only presentations. Saved link IDs, narrative fields and revision snapshots remain unchanged.

The existing linked operational briefing on saved SITREP view and draft-edit pages now includes current source context for the primary incident:

- Up to 25 most recently updated, non-deleted damage assessments, including those without coordinates. Show organization, source update time, workflow status, assessment type, and reported or reviewed severity. A 26th row detects overflow without an unbounded count query.
- Up to 25 most recently updated active local road closures from active collections and organizations. Show local ownership, source update time, reason, effective time, and estimated reopening. Cleared records are excluded. Estimated reopening does not automatically clear a closure. Imported local closures are included; live OHGO provider records are not queried.
- Unexpired mapped weather alerts containing the incident point, using the same polygon matching as the incident map. Show weather synchronization time and delay, effective and ending times, and explicit approximate provenance when an authorized primary facility supplies the location. Matching uses the map's existing maximum of 250 active polygon alerts; alerts lacking polygon data are outside this view.
- A base-path-aware link to the Incident & Damage map workspace.

All sections explicitly describe current source state rather than reconstructing the SITREP reporting period. Authors must deliberately incorporate reviewed facts into saved report text. Live source context is not written into report rows, revisions, approval state, or printable report content. Existing save, audit, CSRF, revision and approval workflows remain in control.

## Access and availability

Incident view permission, current owner/shared incident access, restricted-record scope, and non-voided status are required before reading the new sources. Each source also requires its module to be enabled and its view permission. Mapping is required for closures, geographic weather matching and the map link; damage context remains available independently. Weather requires its own permission and enabled module in addition to mapping.

For linked local map features, visibility follows the existing map rule: incident access plus restricted access, with active collection and organization checks. Linking never grants access. Assessments use incident access as in the existing assessment workflow. No contacts, protected evidence, raw geometry or attachment data are embedded in this summary.

Missing coordinates do not suppress damage or closure summaries. Disabled or unauthorized sources are labeled unavailable without counts. Source errors are logged server-side and shown as an unknown state, never as an empty result. The existing primary-incident briefing query also now applies the central restricted-record SQL filter before loading incident details and significant activity.

## Local validation

- PHP lint for modified and added PHP files.
- `tools/dev/test-sitrep-operational-context.php`: disposable in-memory SQLite fixtures run the real AgencyScope checks, source queries and MapData location/polygon matching. Coverage includes organization isolation, sharing and revocation/expiration, restricted access, module/permission gates, lifecycle filtering, absent/approximate/hidden location, weather expiry and provider status, overflow, escaping, subfolder links, source failure isolation and print separation. This does not establish MySQL or hosted acceptance.
- Existing incident-map and weather-map checks. The incident-map test's stale hardcoded asset version was replaced with a check for the actual base-path-aware versioned asset contract; the production incident asset was already newer before this change.
- ZIP verification compares each archive entry byte-for-byte with its allowlisted source and emits SHA-256.

Run the context test with a PHP CLI that has PDO SQLite enabled. No application configuration or operational database is used.

## FTP deployment and acceptance

Run `tools/dev/build-sitrep-operational-context.ps1`. Upload the ZIP contents over the application root, retaining paths. It contains only the candidate application files and these documents; it excludes configuration, protected storage, uploads, recordings, credentials and database data. Back up the corresponding deployed files before replacement. No migration or module activation is required. Keep the latest accepted package for rollback; restore the prior files and remove only the newly introduced context service and view if rolling back.

On the fictional test installation:

1. Open a saved SITREP linked to an authorized incident, then edit the draft. Verify the new sections, current-context/reporting-period labels, timestamps and map link in the configured installation path. A new unsaved draft receives the briefing after it is saved.
2. Add a fictional assessment without coordinates and one with a reviewed severity. Confirm both appear with correct provenance. Recoverably delete one and confirm it disappears. An assessment linked to another incident must remain absent.
3. Link a fictional active local closure. Confirm its reason, update/effective times and estimated reopening. Clear it and confirm disappearance. Inactive collection/organization records and other incidents' closures must remain absent. A past estimated reopening alone must not clear an active local record.
4. Using an approved fictional weather fixture or existing authorized cache, verify containing versus non-containing polygons, expired/ended/inactive/test alerts, and delayed synchronization. Do not change production provider settings or create real alerts for this test.
5. Test a missing incident location and an authorized primary-facility fallback. Damage/closures must still load; weather must distinguish unavailable location from a clearly labeled approximation. Hidden facilities must not appear.
6. Exercise organization owner, shared view-only, unrelated organization, expired/revoked share, and restricted-record roles. Permission removal must suppress the corresponding source and its links; the existing primary-incident briefing must also withhold restricted details/activity. Verify that direct source routes retain their own denials.
7. Disable optional modules on the test installation, restoring prior settings afterward. Confirm source-specific unavailable states and a usable SITREP. Simulate source failure only in a disposable local database, not by altering hosted tables.
8. With more than 25 assessments or closures, confirm the bounded list and overflow message. Check desktop and narrow/mobile layout and keyboard-accessible links.
9. Capture saved report text/revision/approval state, reload the live briefing after source updates, and verify those saved values remain unchanged. Print the report and confirm no live summary is appended. Deliberately save reviewed facts through the existing edit flow, then verify audit and revision history and approval behavior.
10. Confirm System Health has no new failures and no pending migrations. Record actual hosted results separately before finalizing the milestone.
