# Saved snapshot deletion and initial optimization

Extract into the existing site root. No migration or fresh installation is required. Includes the latest gauge owner label, compact feet/inches entry and reordered controls.

## Delete a saved river snapshot

Open a gauge, expand Saved gauge snapshots, and open the unwanted snapshot. Expand Delete saved snapshot, type DELETE and press Delete snapshot. This permanently removes the source snapshot from the gauge and incident. It does not delete gauge readings or other snapshots. Copies already stored in SITREPs and revision history remain intact. The deletion checks current source permissions, owning agency management authority, the form token and snapshot fingerprint; the action is audited. An authorized Site Administrator may delete it too. No bulk or automatic deletion is included.

## First optimization pass

Request-local module schema checks now reuse a confirmed table existence result instead of asking MySQL repeatedly. Missing schema is checked again rather than cached as permanently unavailable. Preference changes clear the module caches. River snapshot readiness similarly reuses a confirmed result.

Successful non-transactional settings writes update the already-loaded settings cache instead of reloading the entire table. Transactional writes retain the prior invalidation behavior. No cross-user or cross-request permission cache was introduced. No data, credentials, database indexes or retention policies were changed.

A disposable local database benchmark measured 40 repeated module filter calls: metadata SELECTs fell from 40 to 1. Twenty-five settings write/read pairs fell from 25 settings-table reload SELECTs to 0 after the initial cache load. These are query-count measurements, not a claim of a specific hosted page-speed improvement.

Next optimization work: profile heavy gauge/dashboard/SITREP pages, review query plans and reduce repeated per-gauge queries; then optimize branding images and their caching. Hosted delete UI and perceived performance still need acceptance after upload.
