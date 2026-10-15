# OPSHUB — condensed progress and roadmap

Updated October 15, 2026. This is the current short roadmap. Historical implementation notes and the larger backlog remain in [ROADMAP.md](ROADMAP.md) and the individual feature guides. Built and uploaded do not necessarily mean fully accepted on the host.

## Current progress

| Area | Progress / remaining acceptance |
| --- | --- |
| Core and agency hierarchy | Existing workspaces, roles and agency module/automation choices are built. New priority: practical Site Administrator support access, an explicitly designated Site Default Agency, and reviewed settings transfer. The explicit default-agency workspace increment is built; hosted acceptance and broader support access/settings transfer remain pending. |
| Core operations | Incidents, documents/agreements, damage assessments, reports, notifications, EOC/SITREP and agency dashboards are established. SITREP print layout and recent graph/photo/tile work confirmed by operator; broader release regression remains. |
| Active911 | Existing intake accepted by the operator for now. Device/response expansion remains deferred until authorized access and renewed acceptance are available. |
| GIS | Seven active layers retained; 42.20 MiB saved feature content and no cancelled cleanup candidates. Imports, backups and label review work. Large-layer loading speed is the remaining concern, not database capacity. |
| River gauges / weather | USGS/manual readings, graphs, CSV history, alert levels/actions, snapshots and selected-gauge dashboard tiles built. CoCoRaHS ingestion/station reports and Wind monitoring are built. Broader hosted/live notification and long-running acceptance remains. |
| Logos and performance | Cached navigation/report logo derivatives built and uploaded; original images preserved. Operator confirmed logo loading is now satisfactory; separate print-quality acceptance remains. Gauge status batching passed local equivalence checks (20 gauges: 40 queries to 2). |
| Cleanup and neutrality | Redundant vendor/reference/package-note files removed from source; one-time hosted cleanup tool provided, execution not confirmed. Database/GIS storage diagnostics built. Neutral GIS/weather UI uploaded and operator UI pass recorded; Chrome found old overlay script wording, so script-cache fix was built and included in the subsequent map-default package. Operator confirmed the map-default package and subsequently confirmed GIS is updated. |
| Fresh-install defaults | Neutral OHGO boundary defaults package built. Latest Operational Mapping migration 000_neutral_traffic_bounds_defaults.sql uploaded and applied per operator. Existing settings are preserved. |
| NERIS | Extensive agency/per-unit reporting drafts, structured fields, local review and report preparation built and moved into a module. Full hosted verification and official provider submission acceptance remain; compliance is not yet established. |
| ePCR / proposed ePCR Notes | Existing demonstration module remains unchanged. Proposed replacement is a limited response checklist and mileage export, not full clinical charting. Scope/privacy review precedes implementation; no compliance established. |

## Immediate next steps

1. Operator confirmed the 1.3.56 migration completed. Continue feature-specific hosted checks for About/changelog, Document Library sections, navigation and enabled Weather/HazMat tools; migration completion alone does not establish all-feature acceptance. No fresh installation is required.
2. Start the **Site Administrator / Site Default Agency design and access correction** described below. Inventory existing assistance, member-preview, agency scoping and module permission behavior before changing ownership or assigning roles.
3. Preserve the ability to test real agency restrictions. Do not let administrator convenience turn the separate view-as-user acceptance mode into an unrestricted support session.

## Prioritized development - discussion concluded October 15, 2026

This order supersedes the older GIS-first list. These are planned increments, not completed features or authorization to deploy. Maintain low-cost PHP/MySQL/shared-hosting compatibility and preserve existing data.

| Priority | Increment | Scope and completion condition |
| --- | --- | --- |
| 1 | Site Administrator access and Site Default Agency | Give Site Administration practical cross-agency viewing/correction access, with owning agency shown. Explicitly designate a real agency workspace the Site Administrator can operate as Agency Administrator for testing. Persist a clear selected context; require an explicit destination for writes. Keep support authority and restricted view-as-user mode distinct. No silent first-agency creation or reassignment of existing ownership. |
| 2 | Copy, test and transfer module settings | Copy selected settings from a problem agency into the administrator's test/default agency, test there, then compare and apply chosen settings back. Preview source/destination and differences, map agency-owned references, take a restore point and audit the transfer. Never silently overwrite destination settings or records. |
| 3 | Full security audit, site-wide optimization and sensitive-data design | Run the security audit alongside a measured site-wide efficiency review. Cover administrator context, previews and transfers; PHP/database queries and indexes; page rendering, assets/images/caching; scheduled jobs, API polling and storage/retention. Track security severity separately from performance impact. Fix validated issues and verify unchanged permissions, behavior and recovery before release candidate. Evaluate agency-specific encryption keys and recovery/rotation; a salt is not an encryption key. No unmeasured rewrites or compliance claims. |
| 4 | Local HazMat reference availability and fixed report evidence | Inventory eligible publisher-sourced datasets and reuse terms; prioritize EPA List of Lists, then a reviewed PAC import if rights/access are established, and NIOSH/ERG completeness. Preserve originals, versions, units, durations, notes and source dates. Let agencies select chemical reference facts and save immutable evidence for incidents, SITREPs and EOC activations. Keep published guidance distinct from observed incident facts. |
| 5 | HazMat map import and report graphics | Add a direct protected file-picker/review workflow for supported map exports and map images/PDFs, then fixed report evidence. Investigate DBZ using the supplied test archive; select layers rather than importing national reference data automatically. Validate binary geometry and unsupported styling before claiming native DBZ support. |
| 6 | Limited ePCR Notes proposal | Replace the demonstration concept with structured response checkboxes: medication administered without details, refused transport, supplies used, lift assist only, and numeric transport mileage. Plan export for manual entry into an external ePCR system. No patient identifiers, drug/dose details, diagnosis or clinical narrative planned. Assess links to identifying incidents and exports before implementation; a simpler name does not establish exemption or compliance. |
| 7 | Usage analytics | Choose Matomo in a separate database or a small built-in aggregate usage feature. Record generic page/module categories and optional aggregate agency usage, not incident titles, search text, full record URLs or patient information. Separate humans from polling/jobs and keep analytics distinct from accountable audit history. No tracker installed. |
| Later | Performance and remaining integrations | GIS profiling/storage changes remain lower priority. Retain NERIS completion, authorized Active911 expansion, OpenFEMA/Ohio guidance, communications and other existing backlog items. |

## Site-wide optimization scope - paired with the full security audit

Requested after the operator confirmed 1.3.56 migration completion. This expands the planned audit work package; it does not mean a scan or optimization has been performed.

- Establish representative baselines for slow pages, request timings, query counts, returned bytes and browser rendering on desktop/mobile. Prioritize measured bottlenecks and common workflows on PHP/MySQL shared hosting.
- Review PHP hot paths, repeated permission/module lookups, unnecessary queries, N+1 reads, indexes, pagination and bounded result sets. Validate query plans and preserve original records; do not add indexes or rewrite storage merely on assumption.
- Review CSS/JavaScript delivery, cache invalidation, logo/image derivatives, compression where supported, external resource dependencies and avoidable page payload. Preserve attribution and required license notices.
- Review scheduled jobs/pseudo-cron, job overlap, module/agency-off eligibility, polling duplication, retry/backoff and provider request limits. Keep automated work distinct from human page views.
- Review database/file growth, logs, caches, backups and retention/cleanup controls. No destructive purge, reduced evidence history or discarded rollback copies without explicit scope and authorization.
- Review cross-agency cache isolation, sensitive data caching and authenticated downloads together with security findings. A speed improvement must not widen access or weaken validation, encryption, auditing or backup recovery.
- Deliver separate security findings and performance findings with affected paths, evidence, priorities and before/after verification. Complete role/agency, module-off, upgrade and backup/restore regression plus separate hosted acceptance. No production deployment is implied.

## Major design changes and boundaries

- **Administrator authority versus agency context:** separate cross-agency support permissions from the agency that owns new records. The Site Default Agency is an explicitly designated operational/testing workspace, not a catch-all owner. Retain individual identities and audit attribution. Give operators a clear return to Site Administration.
- **Publishing defaults:** the administrator tests a configuration, then deliberately publishes an allowlisted settings template. Other agencies opt to copy it; later template edits do not overwrite their agency settings. Existing site defaults should be reused where possible.
- **Transfers:** exclude credentials, encryption keys, reporting identifiers, notification recipients and operational records by default. Require mapping for gauges, dashboards, routing destinations and other agency-owned references. Copied email delivery, automatic incident creation and external actions start paused until reviewed. Same-site transfer comes first; portable cross-install export is later.
- **Encryption:** assess selected sensitive fields and attachments using per-agency data keys, protected separately from database-only backups. Define key wrapping/storage, restoration, rotation, administrator support access and failure behavior before code. Database theft and running-application compromise are different threats. Preserve a recoverable backup design; encryption is not a replacement for authorization or auditing.
- **Chemical evidence:** use a shared versioned reference catalog with agency-owned notes and report snapshots. Do not copy the bundled CAMEO database wholesale: its installed terms restrict specified third-party data. The live iframe is external-only, and local CAMEO/DBZ inspection did not implement an importer. Full offline resilience also requires downloaded/offline references when OPSHUB itself is unreachable.
- **Release gate:** complete permission/agency regression, backup restoration, module-off behavior, the full security audit and prioritized site-wide optimization checks before describing the platform as a release candidate. No approved development budget exists; avoid unnecessary services and subscriptions.

## Later / blocked work

- Utility outage monitoring and reporting snapshots are built; expand provider coverage only after source/access review. AEP/Mid-Ohio/municipal coverage remains investigation. See [source registry](UTILITY-OUTAGE-INTEGRATION-PLAN.md).
- Active911 devices/responses and run-time ingestion after authorized access is available; continue live keyword acceptance meanwhile.
- CoCoRaHS ingestion is built; further provider/geographic selector work and long-running acceptance remain separate follow-ups.
- Site-to-agency and agency-to-member email and shared-dispatch opt-out. Site notice banner built October 12, 2026; hosted acceptance pending.
- **Installer profiles and first-account workflow:** clarified October 12, 2026 after fresh-install review. Show an explicit Single agency / Multi-agency choice before collecting administrator details. See the requested workflow below. Not implemented.
- Standalone River Watch PHP/SQLite is tracked in its separate workflow. Maintain deliberate compatibility/porting notes; do not merge its runtime into OPSHUB.
- Optional reviewed audio transcription, OpenFEMA data research and MARPLOT/CAMEO mapping integration.
- Ohio EOP/reporting guidance and sourced suggested next steps; ongoing plain-English help and About maintenance.

## Installer profile workflow — requested October 12, 2026

The October 15 Site Default Agency discussion adds an explicit optional agency designation to this design. Reconcile it with both installation modes before implementation; do not restore the previously unexpected silent first-agency behavior. Existing installations must not have identities or ownership reassigned automatically.

- **Single agency:** the person installing creates one administrator account with site administration privileges. After installation, guide that person through creating their agency and automatically assign the same account its Agency Administrator membership/role. Separate site and agency responsibilities still exist, but the installer does not need a second account to manage their own agency.
- **Multi-agency:** the installer creates the Site Administrator account with site administration credentials. Do not require or silently create a "first agency" during installation, and do not automatically assign this account to an agency. After setup, guide the administrator through creating agencies and their separate Agency Administrator accounts/memberships. Existing administrator assistance remains available for agency setup and support.
- Save the selected installation mode as a site setting and explain the resulting account responsibilities in plain English before setup is submitted. Keep provider connections, scheduled jobs and external delivery off until explicitly configured. Preserve authorization checks and audit attribution in either mode.
- Acceptance must cover both modes on empty databases, the post-install agency creation/assignment step, and the absence of an unexpected initial agency. Existing installations must retain their users, memberships and permissions; this TODO does not authorize changing the current site or installer yet.

Cost principle: no approved development budget. Prioritize low-cost/open-source solutions, efficient PHP/MySQL, shared-hosting compatibility and existing functionality. Inventory Management, Building Inspections and Rig Checks remain outside the current scope.

## Optional Incidents and Weather administration — October 12, 2026

Incidents moved to an optional platform/agency module with manual and automatic creation guards. Weather agency administration now has a landing page and separate Alerts, River gauges and CoCoRaHS settings pages. Local validation completed; hosted acceptance pending. Existing records are retained.

## Utility Power Outages preview - October 13, 2026

Implemented an optional agency-controlled module for AES Ohio, Midwest Electric and Pioneer Electric county feeds, a cached map, manual observations, dashboard totals and source status. No provider or location is selected by default. Module migration and hosted acceptance remain required. Next update implements fixed outage evidence for incidents, SITREPs and EOC activations, including a provider count chart. Initial module accepted; this reporting update awaits hosted acceptance. Future work: notifications, automatic incident creation, historical charts and additional providers after their feed and usage terms are verified.

## Wind and conditions - October 14, 2026

Implemented the Wind and conditions subsection of Weather: agency-selected NWS stations, observed speed/direction/gusts and available temperature, separate hourly forecasts, manual observations, station maps with downwind arrows, saved speed/gust history graphs, dashboard monitoring and fixed Weather reporting evidence. Polling remains opt-in and respects agency/module deactivation. No default location is chosen and no chemical threat zones are calculated. Local validation and live NWS parser checks completed; hosted acceptance awaits upload.

Future chemical work remains: validate real ALOHA KML exports and preserve scenario inputs, hazard thresholds and modeled zones. Independent dispersion modeling requires a separately validated engine and release/chemical/atmospheric inputs beyond wind data. Additional weather sources, including direct aviation observations and agency instruments, remain future adapters.

## Full security audit - started October 15, 2026

Treat this as a release-candidate gate. Existing focused fixes and permission tests do not establish a completed repository-wide audit.

- Review login, sessions, two-factor authentication, password recovery, agency isolation, secondary memberships, custom roles and Site Administrator agency switching.
- Review uploads, previews, downloads, public links, backups/restores, installation and updates; SQL injection, cross-site scripting and request-forgery protection; external requests, credentials, scheduled jobs, disabled-module access and sensitive logging.
- Produce a written findings report with severity, affected files, evidence, fixes and verification results. Separate validated vulnerabilities from hardening suggestions and unresolved questions.
- Verify fixes with focused regression checks. Track hosted role/access and deployment configuration checks separately from local code review; use authorized development accounts and fictional records.
- Record remaining risks before release. This audit does not establish HIPAA, NERIS or other compliance certification.

Status: in progress under subsequent user authorization. The initial source review identified session-rotation revocation, shared 2FA attempt-budget and restricted damage-assessment access issues. A focused patch addresses these boundaries, including field-sync incident/assessment binding; 52 local behavioral checks, 43 default-agency checks and 13 authorization performance checks pass. Hosted acceptance, remaining repository coverage and measured site-wide optimization remain pending. This is not a completed audit or release-candidate declaration.

## HazMat tools and shared search - October 15, 2026

Built an optional agency-controlled HazMat reference workspace using existing local NIOSH/ERG lookup, official external CAMEO resources and reviewed MARPLOT KML file-exchange links. Added core search for accessible incidents, approved documents/policies, EOC activations and enabled reference indexes, with server-side agency/role filters. Local MySQL, permission, migration and browser checks passed; hosted access and desktop MARPLOT exchange acceptance remain pending. See [setup and limits](HAZMAT-AND-HUB-SEARCH.md). Independent plume calculations and the full security audit remain separate future work.

HazMat navigation follow-up: HazMat and Document Library now have separate main-navigation entries. HazMat searches accessible approved agency documents alongside chemical references; Document Library exposes type shortcuts. No additional migration.

Compact navigation and HazMat follow-up: compact sidebar/search form and an explicitly requested live CAMEO UN/NA printable viewer with separate-tab fallback built October 15, 2026. Local browser/input checks and live sandboxed UN1017 loading passed; hosted acceptance pending. It is external content, not local redundancy or saved report evidence. No new migration.

Weather navigation cleanup: the monitoring overview remains under Weather; agency Weather configuration is labeled Agency Weather settings and placed in Module administration. Both admin/ and agency-admin/ module links are classified as settings, with existing module and role filters retained. No routes, data or migrations removed. Four local placement/permission checks and PHP syntax checks passed; hosted acceptance pending.

Document Library section pages built October 15, 2026: Forms/templates, Plans, combined Policies and procedures, and Checklists now list existing accessible documents with search, pagination and empty states. Added landing-page shortcuts and removed SOP from procedure labels. Existing types, agency scope and approval history are preserved. No migration. See DOCUMENT-LIBRARY-SECTIONS.md; hosted acceptance pending.

## Consolidated milestone 1.3.56 - October 15, 2026

User authorized About/changelog refresh and source checkpoint. Core 1.3.56 and migration 111 record agency workspaces, monitoring/evidence, HazMat/Search, navigation and document sections as one development milestone. Outstanding hosted acceptance, full security audit, DBZ conversion and local chemical-reference expansion remain separate. See RELEASE-1.3.56.md. Current cumulative output replaces older generated update packages; no hosted deployment or fresh install performed.

Site Default Agency first increment built October 15: explicit designation of an existing active agency, per-administrator opt-in Agency Administrator membership and untimed normal workspace, plus quick return/entry controls. Assistance and member preview remain separate; no settings publishing/transfer or broad module bypass added. Hosted validation and remaining module-specific support access review are next. See SITE-DEFAULT-AGENCY.md.

Dashboard audit follow-up October 15: RSS refresh parent-dashboard authorization corrected across viewer tile endpoints. Local original-code reproduction and 63 access/query-count checks pass after correction; nine existing profile checks pass. Eight-tile RSS fixture reduced from 10 reads and four unrelated metric calls to three reads and none. Full tile/source hydration uses two reads, excluding metric work. Google/Weather/automation and provider-client source review found no additional confirmed issue in the completed paths. Remaining importer/render/deployment coverage, hosted acceptance and full audit remain pending.

Field-device audit follow-up October 15: field sync and selectors bind enrollment to the effective reporting agency before receipt/conflict/write. Agency enrollment now supports active secondary members without changing their primary agency. Shared-incident reporting and Site Administration global device management remain available. Original-code reproduction, 26 field workflow checks and 52 earlier security regressions pass locally; hosted/device acceptance and full audit remain pending.
