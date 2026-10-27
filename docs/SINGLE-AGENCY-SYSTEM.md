# Single-agency system and participating agencies

OPSHUB now operates one configured agency per installation. The former mode setting cannot re-enable local multi-agency tenancy. The administrator manages both the application and its configured agency without workspace switching or impersonation. Existing module, role, restricted-record and MFA checks still apply.

## Installation and upgrade

Fresh setup remains single-agency only. Create the agency profile after creating the administrator. Existing installations do not need a fresh installation or data reset. Back up the database and site, upload the cumulative update, and apply Core migration `113_single_agency_participation.sql` through System updates before optional module updates.

The migration adds a participating-agency directory and incident participation records. It does not delete organizations, accounts, memberships, incidents, old sharing evidence or uploaded files. A previously configured default agency is retained. An installation with exactly one active agency can resolve it automatically. If legacy active agencies are ambiguous, the administrator must confirm the owning agency once, using the current password. This selects the installation identity; it does not transfer records or memberships. Other legacy tenants remain in the database for deliberate recovery outside normal operations.

Saved workspace/preview sessions are cleared. Submitting a stale modifying form is rejected. Old workspace switching, impersonation, relationship, transfer, incident-sharing and dashboard/map-sharing endpoints are retired. Owner selectors in normal forms are replaced by the configured agency. Scheduled agency jobs are constrained to that owner, including older tenants that still have enabled settings.

## Migration 113 retry after collation error

If an earlier package failed with MySQL error 1267, replace `database/migrations/113_single_agency_participation.sql` with the corrected file and retry System updates. The corrected default-agency lookup compares numeric IDs rather than text with differing collations. It accepts only digit-only saved IDs. Earlier setting inserts are idempotent and the migration uses `CREATE TABLE IF NOT EXISTS`; do not clear the migration ledger, delete tables, or change database-wide collations to retry. A read-only hosted check reproduced the original comparison failure and verified the corrected SELECT; applying the migration remains an administrator action.

## Participating agencies

Use administration > Agency profile > Participating agencies to enter outside organizations manually. Incident managers can select a directory entry or enter a name when recording participation. These are operational contacts, not tenants: they create no users, memberships, access grants or automatic sharing. Incident participation captures the agency name so later directory edits do not rewrite the original report evidence. Historical incident participation remains visible on the configured agency’s incident and report.

Local unit and user assignments belong to the configured agency. Outside EOC resource suppliers can be entered with the assigned resource or notes; historical structured supplier references remain retained. Search includes local authorized records and enabled reference catalogs without an agency selector.

## Optional independently hosted links

The optional **Agency API sharing preparation** module adds an HTTPS installation URL for a manually entered participating agency. Apply Core migration 113 before its own module migration. The module requires its dedicated management permission and may be disabled. It stores configuration only. It makes no outbound requests, accepts no API credentials, grants no remote access, and has no working data-exchange endpoints or scheduled jobs.

A future exchange implementation needs a separate design and acceptance pass covering peer authentication, explicit incident selection, field redaction, revocation, audit history, retention, duplicate handling and consent. Each agency retains its own independently managed installation.

## Recovery and review boundaries

Configuration/account exports exclude other legacy tenants and their credentials. Old multi-agency configuration archives are rejected instead of silently restoring tenancy; retain original encrypted archives for deliberate recovery. Full-site disaster recovery backups remain full-site backups and can contain retained legacy records; protect them accordingly.

Approved Document Library replacement/deletion requests may be reviewed by another local user with Document approval permission. The requester cannot decide their own request or approve its replacement revision, and the submitting user cannot approve their own replacement. The existing administrator override is retained. Restricted-document permission remains required. The external reviewer-agency selector is removed.

## Acceptance

Local SQLite fixtures exercise ownership, manual participants, polling/CAD visibility and additive migration behavior; they are not native MySQL acceptance. Local rendered-template checks cover desktop, tablet and phone layouts. Before production acceptance, apply the migration on a backed-up MySQL installation and verify login/MFA, agency profile, users/roles, settings, polling, incident participation/report, EOC resource updates, mapping import review, configuration exports and optional links. No production deployment or automatic migration is part of the build.
