# Home operational workspace — Core 1.3.43

The static Operational workspace card is replaced by permission-aware Quick Actions and Needs Attention panels. Authorized top metric cards now link to their corresponding pages. Home performs no mutating action; each link opens the existing protected workflow.

Quick Actions can include incidents, EOC activations, Operational Map, Damage Assessments, field assessment entry, Pager Audio, SITREPs, and Help. A link appears only when its module is active where applicable and the current user has the required permission.

Needs Attention currently reports stale weather data to permitted weather viewers. System Administrators can also see pending module migrations, enabled scheduled jobs with failures, completed GIS snapshots awaiting approval, and Pager Audio agency identities awaiting review. These are summary counts and links, not automatic approvals or repairs. If an administrative check fails, Home logs the failure and shows a generic system-review notice rather than exposing a database error.

Existing incident and EOC metric counts retain their established organization, sharing, classification, and restricted-record checks. The workspace does not add access to underlying records.

## FTP installation

1. Back up the application and database.
2. Upload the extracted ZIP contents over the application root with paths preserved.
3. Apply Core migration `056_home_operational_workspace.sql` through System Updates.
4. Confirm Core 1.3.43 and zero pending Core migrations. The changelog entry remains ready for testing until acceptance.

## Acceptance

Test at least one System Administrator and one restricted agency/view account. Confirm each account sees only authorized actions; direct URLs remain protected. Confirm linked metrics open Incidents or EOC and unlinked metrics remain plain cards. For a System Administrator, compare module-update, scheduled-job, GIS-review, and Pager-agency counts with their administrative pages. Verify stale Weather data produces a notice and fresh/no-alert data does not. Test desktop and mobile layouts. No dashboard check should alter a record, run a job, approve a snapshot, resolve an agency, or poll an external provider.
