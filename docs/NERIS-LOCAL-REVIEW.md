# Agency report review

Save the agency facts and unit responses. Run Local completeness validation. A current passing snapshot is needed before requesting review; the official agency identifier and enrollment checks still apply. The operator has deferred hosted verification, so this feature can be installed without changing those real account settings.

Use the Agency review panel on the reporting page:

1. Check the confirmation and Request agency review.
2. A user with reporting validation permission and edit access for that agency can Mark reviewed locally or Return for changes.
3. Returning requires a reason. Reopen draft review starts another review cycle.

This uses existing permissions and permits an authorized agency reviewer to review their own request. It does not impose a separate-person approval policy. A stricter separation-of-duties policy would be additional work.

Each action appends a review-history record referencing the exact snapshot, reviewer, timestamp, notes and content fingerprint. Earlier history is retained. A stale form is rejected. Changing agency facts, unit entries/revisions, relevant incident details, entity identity/enrollment/enablement, or creating a newer snapshot makes the earlier review out of date.

Save operations reset local validation. Re-run validation and request review again. Old snapshots lacking a fingerprint remain readable but cannot be newly reviewed; validation creates a new snapshot.

Snapshot validation and review operations now serialize on the agency report and incident while reading and writing, and snapshot creation is transactional. No external approval or submitted status is set. All snapshots remain schema_verified=false and submittable=false.

Install Core migration 093 after extracting the update into the site root. Core 083–092 must already be installed. Full hosted verification remains deferred.

## Main-form stale edit protection - November 17, 2026

Build 2026111708 also versions the main summary/classification/dispatch/agency-response form. Its saved-field fingerprint is checked while the report is locked in the database transaction. A stale or pre-update form returns HTTP 409; reopen it before saving. Simultaneous new-report forms cannot overwrite the first created draft. Existing detail pages keep their independent version checks, and main-form saves preserve their data. Validation-state changes also invalidate an older main form. This adds no schema field or migration and does not change the local review policy, official schema verification flags, provider transmission or submission status.

The native test uses a separately staged all-module local MySQL 8.4 installation and three two-process races. No live provider request, hosted reporting-identity change or operational record is part of that test.
