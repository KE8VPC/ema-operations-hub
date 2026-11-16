# Pager Audio 1.3.1-beta — accepted agency isolation

## Standalone follow-up

In current single-agency installations, the queue and playback use the configured agency. Local staff can access the agency's audio through their installation account, including accounts without legacy membership rows. System administrators can also review unassigned recordings without an incident link. Audio owned by a legacy foreign agency stays out of the queue, direct playback and incident attachments. This update leaves saved recordings and incident links in storage.

## Confirmed source paths

The prior list used AgencyScope::organizationIds with a legacy primary-organization fallback. Direct playback and record management also admitted incident-sharing access. Incident-linked recording lists returned all recordings on an accessible incident. These violate the requested active-member-agency restriction.

The new AudioAccess predicate checks active user_organizations rows joined to active organizations. It is shared by list counts/results, record lookup for playback and actions, and incident-linked lists. System Administrator retains access to all recordings including unmapped records. Other accounts require active agency membership; incident sharing alone no longer grants audio access. Existing feature permissions and incident collaboration checks continue to apply.

Global importer configuration, scanning, retention, reconciliation, candidate mapping, pager-rule administration and the global Scheduled Jobs page/actions now additionally require System Administrator. This also prevents generic scheduler execution from bypassing the pager guards. Agency recording managers can still review authorized recordings. Inaccessible incident associations and internal decision reasons are suppressed on non-admin recording lists to avoid disclosing unrelated incident identifiers. Restricted incident unlink requires restricted-record access.

## Installation

Back up application files. Deactivate Pager Audio, upload the extracted package over Core 1.3.33, then reactivate Pager Audio. Expected plugin version: 1.3.1-beta. No migration required. This package includes app/Controllers/PagerConfigController.php and the changed plugin files; no configuration, logs, recordings, or credentials.

## Verification status

Outcome: operator accepted the hosted agency-access update on 2026-09-09. Chrome confirmed version 1.3.1-beta, enabled, zero pending migrations, administrator playback, viewer list filtering, foreign recording direct playback denial (404), and direct global administration page denial (403). The operator then confirmed own-agency playback, foreign-agency denial while a member, membership revocation, and two-agency membership passed. No permissions were changed by the browser verifier.

The broader regression checklist below remains documented; restricted/shared-incident combinations, inactive organizations, and delegated-manager mutation routes were not independently exercised in this browser session. Synthetic SQL/wiring checks cover additional paths but do not replace hosted execution. No local PHP executable was available. node tools/dev/test-pager-agency-scope.cjs passed; git diff --check passed. The host reports a separate service-user-not-selected configuration warning relevant to automatic incident creation.

## Hosted acceptance

1. System Administrator: listing, playback/seek, incident attachments, configuration, mappings and manual scan remain available.
2. Agency A viewer: sees and plays A recordings but not B, including B audio attached to an incident shared with A. Direct B playback ID returns 404. Incident attachments omit B recordings.
3. Membership in A and B: both agencies are available. Revoke B while retaining any legacy primary agency; B becomes inaccessible. Repeat with no active memberships and an inactive organization.
4. Delegated pager manager: own-agency review works; foreign link/unlink/ignore/create requests fail. Global settings, scan, purge, reconcile, rules, candidates and generic Scheduled Jobs routes return 403 even with the corresponding manage permissions.
5. Own-agency audio linked to an inaccessible/restricted incident: recording list does not expose incident number, URL, or internal decision reason. Existing incident access checks still apply.
6. Confirm no PHP/SQL errors and plugin health. Hosted source-folder URLs are outside application-route enforcement and retain their existing host configuration.

Assessment read-only controls and other administration backlog items remain separate upcoming work. Acceptance above records exactly which hosted checks were performed and which were operator-reported.
