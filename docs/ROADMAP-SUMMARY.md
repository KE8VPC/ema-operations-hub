# OPSHUB — condensed progress and roadmap

Updated October 15, 2026. This is the current short roadmap. Historical implementation notes and the larger backlog remain in [ROADMAP.md](ROADMAP.md) and the individual feature guides. Built and uploaded do not necessarily mean fully accepted on the host.

## Current progress

| Area | Progress / remaining acceptance |
| --- | --- |
| Core and agency hierarchy | Core refresh, agency workspaces, scoped roles, agency module choices and automation controls built. User has uploaded the preceding hierarchy updates. Continue role/agency and recovery regression checks before release candidate. |
| Core operations | Incidents, documents/agreements, damage assessments, reports, notifications, EOC/SITREP and agency dashboards are established. SITREP print layout and recent graph/photo/tile work confirmed by operator; broader release regression remains. |
| Active911 | Read-only ingestion, routing, multi-agency page groups and keyword classification built. More live-call acceptance remains; devices/responses need additional authorized API access. |
| GIS | Seven active layers retained; 42.20 MiB saved feature content and no cancelled cleanup candidates. Imports, backups and label review work. Large-layer loading speed is the remaining concern, not database capacity. |
| River gauges / weather | USGS/manual readings, graphs, CSV history, alert levels/actions, snapshots and selected-gauge dashboard tiles built. Broader live alert, notification and long-running acceptance remains. CoCoRaHS ingestion is future work. |
| Logos and performance | Cached navigation/report logo derivatives built and uploaded; original images preserved. Operator confirmed logo loading is now satisfactory; separate print-quality acceptance remains. Gauge status batching passed local equivalence checks (20 gauges: 40 queries to 2). |
| Cleanup and neutrality | Redundant vendor/reference/package-note files removed from source; one-time hosted cleanup tool provided, execution not confirmed. Database/GIS storage diagnostics built. Neutral GIS/weather UI uploaded and operator UI pass recorded; Chrome found old overlay script wording, so script-cache fix was built and included in the subsequent map-default package. Operator confirmed the map-default package and subsequently confirmed GIS is updated. |
| Fresh-install defaults | Neutral OHGO boundary defaults package built. Latest Operational Mapping migration 000_neutral_traffic_bounds_defaults.sql uploaded and applied per operator. Existing settings are preserved. |
| NERIS | Extensive agency/per-unit reporting drafts, structured fields, local review and report preparation built and moved into a module. Full hosted verification and official provider submission acceptance remain; compliance is not yet established. |
| ePCR | Demonstration/non-clinical foundation only. No HIPAA BAA or clinical compliance established. Further ePCR development deferred. |

## Immediate next steps

1. Current defaults migration, logo loading and GIS update confirmed by operator. Separate logo print-quality, broader mobile and release regression checks remain.
2. Git checkpoint requested October 10, 2026 for the current hierarchy, reporting, performance and cleanup work. Commit/push completion is recorded in the checkpoint handoff.
3. Next development: profile slow large GIS layers before changing storage or simplifying geometry.

## Next development priorities

- **Full security audit before release candidate:** review the current core, modules and plugins together, fix validated findings, and complete separate hosted security verification. See the audit scope below. This is planned work, not a completed audit.

1. **Large GIS layer performance:** measure viewport query time, returned geometry size and browser rendering for parcels, floodplain and watersheds. Optimize the measured bottleneck while preserving original geometries, labels and permissions. Alternative snapshot storage is an investigation, not an approved rewrite.
2. **Release-candidate readiness:** focused mobile, two-factor recovery, agency access, module-off behavior, backup/restore and upgrade checks. Complete efficient PHP/MySQL/shared-hosting regression work; fix measured problems.
3. **NERIS completion and acceptance:** finish agency/unit reporting validation and authorized reporting-provider integration; verify schema/version mapping and submission lifecycle before claiming compliance.

## Later / blocked work

- **Utility outage feeds and optional SitRep dashboard tile:** earmarked October 12, 2026. AES Ohio XML and Midwest/Pioneer county JSON verified in a separate live sample. Plan 15-minute collection, partial-coverage totals and stale/unknown states; AEP/Mid-Ohio adapters and municipal coverage remain investigation. See [source registry and tile plan](UTILITY-OUTAGE-INTEGRATION-PLAN.md). The initial optional OPSHUB module is implemented and accepted; reporting snapshot integration is the next update.
- Active911 devices/responses and run-time ingestion after authorized access is available; continue live keyword acceptance meanwhile.
- CoCoRaHS weather ingestion; expanded state/territory county and zone selectors.
- Site-to-agency and agency-to-member email and shared-dispatch opt-out. Site notice banner built October 12, 2026; hosted acceptance pending.
- **Installer profiles and first-account workflow:** clarified October 12, 2026 after fresh-install review. Show an explicit Single agency / Multi-agency choice before collecting administrator details. See the requested workflow below. Not implemented.
- Standalone river gauges using SQLite/local execution; retain OPSHUB module support. Not built.
- Optional reviewed audio transcription, OpenFEMA data research and MARPLOT/CAMEO mapping integration.
- Ohio EOP/reporting guidance and sourced suggested next steps; ongoing plain-English help and About maintenance.

## Installer profile workflow — requested October 12, 2026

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

## Full security audit - planned October 14, 2026

Treat this as a release-candidate gate. Existing focused fixes and permission tests do not establish a completed repository-wide audit.

- Review login, sessions, two-factor authentication, password recovery, agency isolation, secondary memberships, custom roles and Site Administrator agency switching.
- Review uploads, previews, downloads, public links, backups/restores, installation and updates; SQL injection, cross-site scripting and request-forgery protection; external requests, credentials, scheduled jobs, disabled-module access and sensitive logging.
- Produce a written findings report with severity, affected files, evidence, fixes and verification results. Separate validated vulnerabilities from hardening suggestions and unresolved questions.
- Verify fixes with focused regression checks. Track hosted role/access and deployment configuration checks separately from local code review; use authorized development accounts and fictional records.
- Record remaining risks before release. This audit does not establish HIPAA, NERIS or other compliance certification.

Status: planned. No audit, hosted probing or runtime changes are authorized by this roadmap entry alone.

## HazMat tools and shared search - October 15, 2026

Built an optional agency-controlled HazMat reference workspace using existing local NIOSH/ERG lookup, official external CAMEO resources and reviewed MARPLOT KML file-exchange links. Added core search for accessible incidents, approved documents/policies, EOC activations and enabled reference indexes, with server-side agency/role filters. Local MySQL, permission, migration and browser checks passed; hosted access and desktop MARPLOT exchange acceptance remain pending. See [setup and limits](HAZMAT-AND-HUB-SEARCH.md). Independent plume calculations and the full security audit remain separate future work.

HazMat navigation follow-up: HazMat and Document Library now have separate main-navigation entries. HazMat searches accessible approved agency documents alongside chemical references; Document Library exposes type shortcuts. No additional migration.

Compact navigation and HazMat follow-up: compact sidebar/search form and an explicitly requested live CAMEO UN/NA printable viewer with separate-tab fallback built October 15, 2026. Local browser/input checks and live sandboxed UN1017 loading passed; hosted acceptance pending. It is external content, not local redundancy or saved report evidence. No new migration.

Weather navigation cleanup: the monitoring overview remains under Weather; agency Weather configuration is labeled Agency Weather settings and placed in Module administration. Both admin/ and agency-admin/ module links are classified as settings, with existing module and role filters retained. No routes, data or migrations removed. Four local placement/permission checks and PHP syntax checks passed; hosted acceptance pending.

Document Library section pages built October 15, 2026: Forms/templates, Plans, combined Policies and procedures, and Checklists now list existing accessible documents with search, pagination and empty states. Added landing-page shortcuts and removed SOP from procedure labels. Existing types, agency scope and approval history are preserved. No migration. See DOCUMENT-LIBRARY-SECTIONS.md; hosted acceptance pending.

## Consolidated milestone 1.3.56 - October 15, 2026

User authorized About/changelog refresh and source checkpoint. Core 1.3.56 and migration 111 record agency workspaces, monitoring/evidence, HazMat/Search, navigation and document sections as one development milestone. Outstanding hosted acceptance, full security audit, DBZ conversion and local chemical-reference expansion remain separate. See RELEASE-1.3.56.md. Current cumulative output replaces older generated update packages; no hosted deployment or fresh install performed.
