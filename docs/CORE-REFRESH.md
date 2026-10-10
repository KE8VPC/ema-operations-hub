# OPSHUB Core Refresh

First upload: pause disabled-module jobs consistently in cron/pseudo-cron/manual dispatch; hide their old failures and pending updates from Home/global warnings; explain disabled module health; group core server checks explicitly; display one expandable time synchronization summary; move EOC/NERIS readiness to module health; gate embedded Pager Audio controls and direct routes; compact Home to active incidents; move About goals to the top and use OPSHUB branding. Include pending administrator permission and organization deletion changes and installer fixes.

Remaining refresh scope: grouped permission-filtered administration navigation, complete administrator correction/reassignment/deletion workflows, sharing relationship deletion and existing-access choice, TinyMCE email template editing subject to licensing review, complete backup/restore including user and custom-role transfer, weekly agency/site backups and retention, grouped audit presentation, shared site timezone/source timestamp checks, broader branding/help/email consistency, mobile acceptance and core release-candidate verification. A second backup database remains a design evaluation, not an implemented recovery guarantee.

Future addition: Site Administrator site-status header with show/hide toggle and editable maintenance/service-status message. Treat a notice-only banner separately from actual maintenance access blocking. If access blocking is later enabled, keep authorized administrator recovery available.

This update is incremental; it does not declare core or all modules release-ready. Disabled modules retain their stored data and job preferences; eligibility resumes only when the module is usable and the job is separately enabled. It does not erase historical failures.

## Second upload

Compact Administration groups: My agency, System, Core settings, Organizations and access, and Module administration. Groups with no allowed links are absent; a single allowed destination is a direct link. Larger groups expand inside the menu; the current group opens automatically. Module links require both usable module state and permission. Agency Administrators can manage directional sharing for agencies they have update authority over; Site Administrators can manage all agencies.

Sharing relationships now have a Delete link, a confirmation page, and a mandatory DELETE confirmation with a keep/revoke choice for existing automatic incident shares. Revocation affects only shares currently marked agency_relationship for incidents owned by that rule's owning agency and granted to that rule's partner. Manual and participant access remain, and the reverse rule remains. Historical data tracks automatic shares by agency pair rather than rule ID, so the preview explains this limitation. Access may remain through other independent permissions or memberships.

The About NERIS paragraph is condensed. Health text and paused scheduled-job result corrections are included. No database migration is needed; install Core Refresh 1 first.

Local MySQL checks passed for agency ownership enforcement, Site Administrator deletion, missing confirmation rejection, keep/revoke results, manual-share preservation and permission-filtered navigation. Hosted desktop/mobile menu acceptance remains pending.

## Audit and Help upload

Audit presentation uses plain-English actions and groups only adjacent successful login/two-factor setup events for the same user, agency, IP and browser within five minutes. Repeated actions and logins start separate rows; failures and other actions remain standalone. Original records are not changed. Expand Event details or choose Show individual events to inspect original action names and times. Grouping is limited to the 25 original events loaded for each page; existing audit data does not establish a shared session identity, so these groups are related activity rather than proof of one session.

Help browsing, searches, counts and printable guides now filter by module usability as well as permission. Core and extension-development guides remain. Mixed-permission NERIS agency settings and reference lookup have explicit module associations. No migration is required. Local checks cover grouping boundaries, source preservation, disabled-module guide exclusion, enabled-module restoration and permission enforcement.

## Account transfer upload

Encrypted configuration exports can optionally carry users, roles, role permissions, agency memberships, passwords as hashes, enrolled authenticator material, unused recovery hashes and notification preferences. Source exporting administrator maps to the destination setup administrator without replacing its login credentials. Account exports use payload version 2; old configuration-only version 1 exports remain supported. Permissions are matched by slug and IDs are remapped. Missing permissions and account conflicts block preview. Restore remains restricted to a fresh installation; full weekly database/file backups and account-only merging into an existing installation are not yet implemented. See ACCOUNT-AND-ROLE-TRANSFER.md.

## Email template editor upload

Site Administrators can edit introductions, footers and subject prefixes by email type through Email delivery. TinyMCE 8.9.3 Community is self-hosted with source and license notices. Server filtering removes unsafe markup; original operational and account links are preserved. Preview sends no email. New queued messages use saved templates; old messages and SMTP diagnostic tests remain unchanged. No migration is required. Hosted editor and email presentation acceptance remains pending.

Editable email defaults: separate invitations, recovery and verification; editable subject/body for incident, shared-incident, pager and failed-login notifications; required action placeholders; legacy additions retained; updated Help guide and About license notices. Local rendering/safety checks passed; hosted acceptance pending.

## Data backup upload

Migration 103 adds the encrypted backup catalog, agency backup permission and disabled-by-default weekly core job. Site backups stream MySQL records and include local uploads/Document Library files and original app configuration/key. Agency ownership filtering excludes shared records owned elsewhere and security/provider secrets. Four newest copies per scope are retained; downloads and typed deletion are permission/CSRF protected. A CLI-only recovery tool rejects populated databases and checks the original key; recovered services stay disabled. Local SQL recovery, CLI recovery, encryption, agency access, document files, retention and scheduler checks passed. Automatic agency merging, external audio folders, offsite delivery and large chunked archives remain out of scope for this first backup feature; hosted acceptance is pending. See DATA-BACKUPS.md.

## Backup health and incident-setting recovery upload

System Health shows the latest site backup date with a compact saved/missing/overdue status. Replacement-aware deletion of incident types, statuses, priorities and response categories uses a preview, typed confirmation, foreign-key discovery and transactional rollback. Disabled modules are included; NERIS validation/approval resets and historical artifacts remain. Open status key transfers safely to a non-closed replacement. Six backup-health and fifteen configuration-recovery checks passed against local MySQL. Hosted acceptance remains pending. No new schema migration beyond the included backup migration 103.

## Agency recovery upload

Site Administrators can preview and transfer an incorrect agency into an active destination. Duplicate memberships and sharing keep destination restrictions; other unique-key conflicts block changes. Source records retain IDs, integrations pause, and NERIS ownership/validation/approval reset. Source backups/history stay separate and the old agency becomes inactive before separate dependency-checked deletion. Explicit membership denials now override the legacy primary-agency fallback. See ORGANIZATION-RECOVERY.md. No new migration is required; hosted acceptance remains pending.

## Incident administrative deletion upload

Site Administrators have a separate Administrative delete action on the incident page. The preview distinguishes owned records removed from independent records retained with links cleared. Nested NERIS and damage data are included while disabled; unknown dependencies block deletion. Typed confirmation, reason, expiring preview and transactional rollback protect the correction. Source fingerprints remain; linked pager records become Ignored and unshared CAD sources become Dismissed, including on ordinary changed-payload ingestion. Files, external copies and emails remain. No schema migration is required. See INCIDENT-ADMINISTRATIVE-DELETION.md; hosted acceptance remains pending.

## Incident owning-agency correction upload

Site Administrators can preview and correct an incident's owner with typed MOVE and a reason. Access is rebuilt from the new owner's rules while deliberate shares and revocations for other agencies remain. The previous owner loses ownership access by default, with an explicit View option. Agency-specific reports, assessments, unit work and original sources retain their ownership. Ordinary incident editing cannot bypass this review. Transactional rollback and 24 local checks passed; hosted acceptance remains pending. No new migration. See INCIDENT-OWNING-AGENCY-CORRECTION.md.

## EOC administrative recovery upload

Site Administrators can find and permanently remove incorrect activations when EOC Coordination is active. Activation-owned records are removed; linked incidents and independent approved SITREPs remain. Associated public status is hidden for review, with status history retained. Domain logic and recovery routes stay inside the EOC module. Inactive-owner ordinary editing is also available to Site Administrators when enabled. Initial deletion checks passed; module-activation gating supersedes the original disabled-recovery exception. No migration; hosted acceptance remains pending. See EOC-ADMINISTRATIVE-RECOVERY.md.

## Module deactivation policy correction

Disabled modules have no administrator-recovery exception. EOC recovery registers only with the active module; navigation, Help, legacy bridges and deletion routines are gated. Pager-rule deletion also requires active Pager Audio, and organization cleanup lists its retained rules with an activation instruction rather than a working delete link while disabled. Scheduler checks still pause cron, pseudo-cron and manual module runs. Core backups and dependency inventories retain visibility of stored data; they do not activate modules or execute module callbacks. No migration; hosted acceptance remains pending.

## Controlled-document recovery upload

With Document Library active, Site Administrators can start an authorized correction draft or immediately remove a document from the live catalog. Original approved revisions and files remain; replacement edits still require submission and approval. Agency owners cannot approve their replacement. Prior active requests are cancelled without erasing reviewer notes; a failure rolls back the transaction. Removed documents are excluded from the default management list and remain accessible through its explicit removed filter. Site Administrators can manage inactive-agency documents. Twenty-seven local checks passed; hosted workflow acceptance remains pending. No new migration; uses Document Library 011. See DOCUMENT-ADMINISTRATIVE-RECOVERY.md.

## GIS and capability recovery uploads

GIS active-snapshot deletion withdraws the layer and pauses source downloads; rollback-copy deletion keeps the active map intact. Pointer changes reject stale submissions. See GIS-ADMINISTRATIVE-RECOVERY.md. No migration.

Capability deletion now previews affected agencies. Site Administrators may choose an active replacement; duplicate assignments keep destination metadata and primary status from either assignment. Unknown dependencies block deletion; failures roll back. Fire Suppression removal warns about NERIS readiness. Sixteen local database checks passed; hosted acceptance remains pending. See CAPABILITY-RECOVERY.md. No migration.

## Dashboard administrative deletion upload

With Situational Awareness active, Site Administrators can review and permanently delete a site or agency dashboard, including its tiles, sources, agency shares and dashboard-specific display settings. Incidents and other underlying records remain. Changed previews and unknown dependencies block deletion; failed operations roll back. Sixteen local database/access/activation checks passed. No migration; hosted acceptance remains pending. See DASHBOARD-ADMINISTRATIVE-DELETION.md.

## Combined module recovery review upload

Site Administrator NERIS editing and agency-map editing now include inactive agencies. NERIS draft changes clear old validation/approval stamps while historical snapshots remain. NERIS context and draft mutation, damage/weather controller entry points and workspace access require active modules. Reviewed agency-map deletion removes owned features, imports, shares, reference links and activity while retaining original source layers and operational records. Unknown and cross-map references block deletion; changed previews reject stale submissions; failures roll back. Thirty-five local database/access/module checks and ten existing static agency-map checks passed. No migration; hosted desktop/mobile acceptance remains pending. See CORE-MODULE-RECOVERY.md.

## Final planned consistency and installer package

Remaining default installer/public/account branding now uses OPSHUB, and a malformed agency Active911 selector prompt is cleaned up. The clean installer includes self-hosted TinyMCE and its bundled license/source notices, the isolated site-backup recovery tool, the current recovery documentation and protected empty storage subdirectories. The configuration-transfer guide now correctly describes the optional users/custom-role/two-factor section.

Local core-only/all-module install and account-transfer acceptance passed on PHP 8.5.11/MySQL 8.4. All 609 runtime PHP files passed syntax checks. Health/navigation/module scheduling/Help/backup health/email template/recovery checks passed. See CORE-REFRESH-ACCEPTANCE-20261009.md for results and remaining hosted/mobile checks. No new migration, release milestone, version bump, commit or push is included in this pass.
