# Prepare an agency report

This single Core 100 update combines optional reporting fields, local reporting rules and complete local report-package preparation. It requires Core 083–099 and the previous mapping updates.

## Install

Extract the ZIP directly into the site root, preserving folders. Apply `100_neris_report_preparation.sql` in System Updates. It adds optional-detail storage and a package history table. Existing drafts, unit responses, review journals and snapshots are retained.

## Enter and review

Open the saved agency reporting draft. Choose **Additional reporting details** for dispatch center/codes/disposition, automatic-alarm answer, confirmed dispatch clear time/comments, agency and dispatch operational timestamps, non-fire-agency aid and special circumstances. Confirm the page even if no optional facts apply. Unknown facts are never guessed.

Alternate addresses and named address attributes can be attached to the incident, dispatch location or an exposure. Boundary files can be attached to the incident or an exposure. Upload one WGS84 Polygon/MultiPolygon or one-feature GeoJSON file, no larger than 256 KiB with up to 10,000 vertices. Closed coordinate rings and longitude/latitude ranges are checked. Existing boundaries remain unless replaced or removed. Later exposure changes require another review of their additions so index-based assignments are not silently reused.

Reporting location adds further address components and direction of travel. Each unit page adds staging time and a confirmed coordinate pair. Per-unit medical times remain on their separate page. Times use explicit timezone offsets; unknown times stay blank and ambiguous fall clock-change times require UTC entry.

## Prepare

Choose **Prepare agency report**. The screen separates missing local details, official-reference structure, reporting rules and current agency review. Rules check primary/unique types, section applicability, required structure/cooking protection and support-aid exception, distinct other-agency aid, unit identities/ownership, ordered call/unit/medical events, staging and handoffs, provider reporting date bounds, None-only lists, release applicability and firefighter-only facts.

Complete local validation and snapshot, request review and mark the current draft Reviewed locally. Prepare again after any change. Saving additional facts resets validation; draft/review changes invalidate earlier preparation.

**Save local report package** records the exact canonical incident payload and check results with a checksum. Blocked packages can be retained for inspection and remain clearly marked Blocked. Locally ready requires all implemented checks plus current agency review. Downloads include preparation metadata and blockers; they are local review artifacts, not provider-ready submission requests. Previous copies remain unchanged, and access is scoped to the agency and incident.

## Scope and verification

No NERIS credentials, API calls, transmissions, provider device/response ingestion or enrollment changes are added. Structural checking uses the pinned official 1.5.1 artifact; reporting rules implement the relevant IncidentPayload local relationships. The package preserves schema_verified=false and submittable=false. Hosted acceptance, provider onboarding/conformance, submission, receipts, retries and reconciliation remain separate gates. Incident analysis reporting is separate from this incident-report package.

Local verification covers a complete locally ready fixture, explicit blocked packages, schema/rule violations, stale edits/reviews/exposure additions, CSRF, agency scope, snapshot preservation, checksum integrity, expanded location/unit entry, and mobile add/remove/layout behavior. PHP controller tests adapt MySQL writes to SQLite; the MySQL migration and real upload/download must still be accepted on the hosted installation.
