# EMA Operations Hub roadmap

## Current development priority

- Reports and Analytics 0.1.0-alpha completed hosted acceptance on 2026-09-23. The read-only foundation provides permission-aware incident volume and recorded response-time reporting, filters, accessible charts and tables, printable output, CSV export, sample/exclusion counts, and bounded shared-host queries with accepted organization and restricted-record boundaries.

1. **Operational workflow integration** — continue connecting Incidents, EOC, Damage Assessment, Weather, SITREP, road closures, and the accepted mapping foundation without weakening organization or restricted-record boundaries.
2. Complete the remaining hosted acceptance and polish for Situational Awareness display controls, multiple dashboard profiles, and the condensed authenticated Home presentation.
3. Continue access-control, updater, retention, deployment, performance, and release-hardening work required for dependable field use.
4. Continue public-information presentation and operational workflow integration now that public-safe road-closure publication has passed hosted acceptance.
5. Treat **Active911/CAD as the principal future dispatch-intake integration** and Pager Audio as a lower-priority fallback/corroborating source. Build the provider-neutral intake, deduplication, review, linking, and test framework after the current incident operational-integration milestone; keep production Active911 credentials and traffic disabled until a safe acceptance environment and authoritative message contract are available.

Core 1.3.49 completed hosted acceptance on 2026-09-20. It normalizes the accepted project snapshot so every existing Core, module, and plugin changelog entry is Released, Public, unpinned, and dated. Migration 062 repairs existing installations. The clean installer repeats the normalization after bundled module migrations so a fresh installation cannot reintroduce older accepted entries as Ready for Testing. Future migrations added after this checkpoint retain their declared development status until separately accepted.

Core 1.3.50 completed hosted acceptance on 2026-09-20. The explicitly published EOC operational status moves into the blue hero with its approved label, summary, color, verification context, authorization indicator, and stale warning. The redundant hero sign-in action and duplicate body status card are removed; Staff sign in remains in public navigation. Existing hidden/no-status and public/private boundaries are unchanged. Migration 064 publishes the accepted changelog entry without modifying migration 063.

Core 1.3.51 records the completed authenticated-navigation milestone as one significant public release rather than publishing each incremental menu adjustment. Migration 066 adds the released milestone after the accepted desktop sidebar, administration/account top bar, mobile menus, Help and Procedures placement, clickable Home metrics, and default-map behavior were exercised on the hosted installation.

- **Public changelog milestone cleanup — hosted acceptance completed 2026-09-20.** The complete release history remains available to System Administrators, while the public changelog selects only entries explicitly designated as significant milestones. Migration 065 adds the designation and seeds a conservative initial set of major platform milestones; administrators can revise the selection. Routine fixes, migration-only checkpoints, and internal acceptance entries remain stored but no longer fill the public page. No records are deleted, and this incremental implementation intentionally creates no changelog entry of its own.

Mapping priority does not relax security, privacy, licensing, attribution, or hosted-acceptance requirements. Map layers and endpoints must continue to enforce server-side organization, incident-sharing, classification, and restricted-location rules.

- **Core 1.3.54 / Operational Mapping 1.20.0-alpha incident integration accepted 2026-09-21:** the incident-detail map includes recorded or explicitly approximate fallback location, authorized incident-linked operational features and damage assessments, active mapped weather alerts containing the displayed point, a full Incident & Damage map link, and a permission-safe printable context summary. The module-disabled fallback also passed. See `docs/INCIDENT-OPERATIONAL-INTEGRATION-1.3.54.md`.
- **Unified real-cron dispatcher accepted with Core 1.3.54:** `tools/run-scheduled-jobs.php` lets one once-per-minute hosting cron service all enabled and due Scheduler jobs while retaining individual intervals, leases, retry state and feature-specific locks. Real cron does not require per-job visitor triggering; pseudo-cron remains a separate fallback. This dispatcher updates configured operational data and maintenance only—it never downloads application releases, applies migrations, activates modules or enables jobs. See `docs/UNIFIED-SCHEDULED-JOBS.md`.

- Provider lifecycle clarification completed hosted acceptance on 2026-09-20 in Weather and Alerts 0.4.1-alpha and Operational Mapping 1.19.2-alpha. NWS `ends`/`expires` and OHGO `end_at` now control record display independently from provider-poll health. Delayed polling produces a feed-level synchronization warning, not an individual stale label, and unexpired NWS alerts remain visible while expired NWS/OHGO records are removed automatically. See `docs/PROVIDER-EXPIRATION-SYNC-SEMANTICS.md`.

- **OHGO traffic-data integration — high-priority mapping phase, planned.** Add a disabled-by-default server-side provider that uses an administrator-supplied OHGO API key in the authorization header, never exposes the key to browsers or logs, and stores validated provider records in a bounded local cache. Phase 1 imports incidents/closures and construction/work-zone/detour data for an administrator-configured geographic scope. Public Conditions Preview gains separate OHGO layer controls, source attribution, provider timestamps, last-sync and stale-state indicators. Provider records must be deduplicated by stable OHGO identity, updated by payload hash, retained through a short disappearance grace period, and handled with timeouts and rate-limit backoff. A provider outage must show cached last-known data and must not cause a map-page 500. OHGO events never automatically create EMA incidents, EOC activations, local road closures, or public notices; authorized users may later review and explicitly link or copy a provider event. Cameras, road-weather sensors, travel delays, dangerous slowdowns, and digital signs are later optional phases. Exact geographic filters and response contracts require API-key-backed Swagger acceptance before implementation claims. See `docs/OHGO-INTEGRATION-PLAN.md`.

- OHGO provider foundation and map presentation completed hosted acceptance on 2026-09-19 through Mapping 1.16.1-alpha. Accepted behavior includes encrypted administrator key storage, bounded county/regional synchronization, local incident/construction cache, repeated synchronization, separate map filtering, attribution, Public Conditions and Incident & Damage layers, Search & Rescue exclusion, public weather visibility controls, a disabled-by-default no-login publication policy, and the embedded public-home conditions map. The response hotfix remains required because it normalizes provider envelope casing and redacts key arguments from future traces. Further public-home design, local road-closure approval/publication, provider-record-to-local-incident review, cameras, road-weather sensors, delays and signs remain later phases.
- Mapping 1.17.0-alpha adds direct manual road-closure entry without KML or GIS import. Authorized users can create point or line closures for agencies they may update, optionally link an incident they may collaborate on, record reason/timing/notes, and clear or reactivate the record. These closures remain internal; public publication is still a separate deferred workflow.
- Mapping 1.17.1-alpha completed hosted acceptance on 2026-09-19. Authorized users can create point or line road closures directly, edit and clear them, optionally link them to an incident, and see active standalone or incident-linked closures on the Incident and Damage map. Public-map publication remains separate and disabled by default.
- Mapping 1.18.0-alpha completed hosted acceptance on 2026-09-19. The explicit OHGO review queue lets authorized staff select a cached provider record, review its prefilled geometry and timing, choose an owning agency and optional incident, and deliberately create one locally managed road closure. A conversion ledger prevents accidental repeated conversion and preserves provider provenance. This workflow does not auto-create or publicly publish any operational record.
- Clarify the OHGO workflow language and operational intent. Current OHGO records are authoritative external reference data and should synchronize, display, update and expire without local approval. Rename **OHGO provider review** to **Create local record from OHGO** (or similarly explicit wording) and explain that review is required only when staff deliberately create a locally owned operational record—not to validate or approve ODOT/OHGO data.
- Add direct **Reference on incident** support for an authorized OHGO event without copying or taking ownership of the provider record. Preserve provider ID, source link, title, route/direction, provider timing, geometry, current/expired state and the time it was linked. The incident should retain an auditable reference/snapshot after the live provider record expires while clearly labeling current provider status and never presenting the historical snapshot as an active closure.
- Add optional local **Route impact and alternate-route planning** connected to either an OHGO reference or a local closure. Authorized staff may identify affected response routes, evacuation routes, access points, stations/facilities, organizations and operational periods; record impact severity, local verification, alternate-route text and planning notes; and draw or attach an approved alternate-route line where needed. Show these on the Incident & Damage and Combined Operations maps with provider/local provenance. Initial planning is staff-entered and advisory—do not claim automatic routing, travel-time optimization or road suitability until a separately approved routing provider and authoritative local review are available.
- Mapping 1.18.1-alpha adds an independent Search tracks show/hide selector to the Combined Operations and Search and Rescue workspaces. Hiding tracks retains search areas, hazards, resources and other authorized SAR features.
- Mapping 1.18.2-alpha completed hosted acceptance on 2026-09-19. Live inspection showed the remaining SARTopo line was categorized as a Search area rather than a Search track; the corrected selector now reliably offers show all SAR data, hide tracks only, or hide all SAR data on the Combined Operations and Search and Rescue maps.
- Mapping milestone through 1.18.2-alpha finalized on 2026-09-19. Migration 026 publishes the accepted 1.15.0 through 1.18.2 changelog line without modifying any previously applied migration checksum. Generated FTP archives are disposable and excluded from Git; source, migration history, tests, and package builders remain the durable release record.
- Mapping 1.18.3 through 1.18.5 completed hosted acceptance on 2026-09-20. The Public Home embed now contains only the map, avoids nested scrolling, uses a reliable fixed canvas height, and opens at the operator-approved north-to-south extent that includes Minster and the southern county/mutual-aid area instead of stopping near New Knoxville. Migration 030 publishes these accepted corrections without altering migrations 027 through 029.
- Public Home hero cleanup completed hosted acceptance in Core 1.3.50. The explicitly published EOC operational status occupies the hero, the duplicate status card and redundant hero sign-in were removed, and Staff sign in remains available in public navigation.

- Situational Awareness 0.5.1-alpha per-dashboard stale-notice preference implemented locally. The viewer overlay can be hidden while stale state, timestamps, administration status, health checks and logs remain active. Other source failures remain visible. Hosted acceptance pending; see `docs/SITUATIONAL-DISPLAY-PREFERENCES.md`.

- Situational Awareness 0.5.1-alpha per-dashboard automatic tile-refresh preference implemented locally. Disabling it stops periodic image/iframe reloads and incident-summary fetches while preserving source rotation, background health checks, a manual Refresh action and loaded time. Existing profiles default on for compatibility; administrators can disable it for live streams. Hosted acceptance pending.

- Core 1.3.43 Home operational workspace passed hosted acceptance. Core 1.3.44 condensed layout is implemented locally: Quick Actions removed as duplicate navigation, full-width weather removed, and compact Weather Alerts moved into the right column above Needs Attention. Count, highest severity, freshness state, full-page link, metric links, EOC status, permissions and mobile stacking are retained. Hosted acceptance pending; see `docs/CONDENSED-HOME-DASHBOARD.md`.

- Weather and Alerts 0.3.1-alpha Home panel implemented locally: up to three highest-priority active alerts, total count, severity, affected area, expiration and full-list link, using existing stored data and `weather_alerts.view`. Distinguishes no-alert, stale, disabled, unavailable and restricted states. It does not poll on page load or change public publication. Hosted acceptance pending; see `docs/HOME-WEATHER-ALERTS.md`.

- Operational Mapping 1.19.1-alpha public road-closure publication completed hosted acceptance on 2026-09-20. Acceptance confirmed explicit publication, signed-out display, approved-field-only popups, the public layer selector, update and withdrawal behavior, internal-record retention, automatic withdrawal when the operational closure is cleared, and audit visibility. Version 1.19.1 corrected the initial publication insert parameter mismatch without changing migration 031. Expiration and 24-hour stale timing remain suitable for later long-duration observation. See `docs/PUBLIC-ROAD-CLOSURE-PUBLICATION.md`.

- Deferred stacked-page / automatic mutual-aid intake requirement: one broadcast recording can identify multiple separate agencies joined by `+`, for example `Agency_Alpha_First_Responders+Agency_Bravo_EMS_2026-09-15_02-24-42_Receiver1_d9157d.mp3`. Parse the timestamp/receiver/recording ID suffix first, then split the agency portion on `+` and normalize each agency key independently. Agency Alpha and Agency Bravo remain distinct agencies; never propose a combined plus-delimited organization. Resolve each through its own approved mapping (unknown agencies reviewed individually). Intended outcome is one recording linked to one incident with both agencies participating, not duplicate incidents. Define an explicit administrator-approved primary/owning agency and participation/sharing policy; do not infer ownership from filename order or grant access solely from uploader text. Reconcile conflicting rules, pager-test exclusions, unmatched agencies and existing-incident linking through review before automatic creation. Preserve original filename, fingerprint/deduplication and recording timestamp. Test repeated scans, reversed agency order, partial mappings and per-agency visibility. Planning only; decoder implementation/testing remains paused pending live recordings. Existing combined-agency candidates need a separate reviewed correction, not automatic merging/deletion.

- Situational Awareness 0.6.0-alpha implements the deferred multi-profile usability work: an explicit New dashboard action, clear profile selection and default guidance, and viewer switching that carries the chosen profile into wallboard mode. Separate tile/source layouts and existing permission checks are preserved. Hosted acceptance pending.

- Situational Awareness 0.6.0-alpha adds audited tile deletion for layout managers with CSRF validation, current-title verification, an explicit source-count confirmation, and clear operational-data boundaries. Child source configurations are removed with the tile; incidents, weather records, EOC records, and other underlying data are retained. Hosted acceptance pending.

- Situational Awareness 0.6.1-alpha adds first-class YouTube Live compatibility for Embedded page sources. Recognized watch/live/short/embed URLs normalize to the privacy-enhanced player, receive the provider-required origin referrer and sandbox/player capabilities, and retain the recommendation to disable automatic tile refresh. A persistent top-level YouTube link and the existing External link type provide a compliant fallback when a creator prohibits third-party playback; the application does not proxy or bypass provider restrictions. Hosted acceptance is pending with `KHTVAXzWAt4` as the operator-supplied restricted example; see `docs/SITUATIONAL-YOUTUBE-LIVE.md`.

- Situational Awareness 0.7.0-alpha completed operator acceptance on 2026-09-20 for Call volume metrics: open, closed, today, current month, year to date, and monthly average. Administrators can select one authorized organization or leave scope viewer-relative. Initial rendering and automatic refresh enforce incident membership, sharing, restricted-record access, and voided-record exclusion on the server. Migration 005 and primary hosted checks passed. At the operator's direction, the unexecuted second-agency profile scenario is accepted as residual risk and will be corrected if a future field test exposes a failure.

- Situational Awareness 0.7.1-alpha completed operator acceptance on 2026-09-20. Active Road Closures separates authorized active local closures, currently published public notices, and active unconverted OHGO traffic conditions and supplies a clearly labeled combined total. Local counts follow the selected authorized organization or the viewer's active organization memberships; provider conditions remain global and separately labeled.

- Situational Awareness 0.8.0-alpha completed operator acceptance on 2026-09-20 for daily and weekly Top 1, 3, and 5 agency rankings. The named cross-agency tile remains System-Administrator-only. At the operator's direction, the unexecuted non-System-Administrator denial scenario is accepted as residual risk and will be corrected if a future field test exposes a failure.

- Situational Awareness 0.9.0-alpha completed operator acceptance on 2026-09-20. The Currently Active Users tile supports 5, 10, 15, or 30 minute activity windows and optional organization scope, counting distinct active accounts with non-revoked recent sessions. System Administrators and an administrator explicitly delegated user-management authority for the selected organization may see up to five names; other authorized agency members receive a count only. The tile never returns IP, hostname, user-agent, 2FA, or other security details. Migration 007 and hosted behavior passed acceptance.

- Situational Awareness 0.10.0-alpha completed hosted acceptance on 2026-09-20. It adds a native server-fetched RSS/Atom tile with up to five sanitized recent items and new-tab article links. Approved-domain, public-address, TLS, redirect, timeout, response-size, and safe XML parsing controls apply. The proposed Reminders and Upcoming Tasks tile was removed from the plan at the operator's direction.

- Situational Awareness 0.10.1-alpha completed interactive hosted acceptance on 2026-09-20. It replaces crowded all-options tile forms with type-aware conditional controls and a compact Display options section. Add and Edit forms correctly reveal organization, ranking, active-user, refresh, rotation, and media-fit controls only where applicable; server-side validation remains authoritative.

- **Situational Awareness operational-dashboard milestone finalized 2026-09-20.** Migration 008 publishes one significant public 0.10.1-alpha milestone covering accepted multi-profile management, audited tile deletion, source/display controls, call volume, road closures, agency rankings, privacy-limited active users, RSS/Atom feeds, and type-aware administration. Incremental entries remain available in administrative history but do not become separate public milestones.

- Navigation clarification completed hosted acceptance on 2026-09-20: Help moves to the top administration/account bar as role-aware site and agency guidance, while Procedures remains in the operational sidebar as an authorized field-reference and document-library workflow for agency administrators and members. The two modules retain independent permissions and active-page indication; NIOSH and ERG placement remains unchanged. This incremental navigation adjustment intentionally has no standalone changelog entry; it will be summarized with the completed navigation milestone.

- **Authenticated navigation milestone completed hosted acceptance on 2026-09-20.** Desktop uses the operational sidebar and separate administration/system/account top bar; mobile retains separate collapsible menus. Module administration links stay out of operational groups, Home metrics link to permitted destinations, Help is in the top bar, and Procedures remains an operational field reference. Permission filtering, update badges, account/logout actions, public/print/wallboard layouts, and existing routes remain unchanged. Incremental navigation changes were intentionally held for this consolidated milestone rather than receiving separate changelog entries.

- **Administration navigation visual follow-up accepted 2026-09-20:** the desktop menu now uses a 22rem width with clear Core administration and Module settings/data sections; mobile retains its normal responsive width, and existing height/scroll limits remain. Longer-term, add a permission-filtered Administration landing page and keep the top dropdown to concise category links; mobile should use accessible grouped/accordion navigation rather than a wide desktop-style menu. Preserve active-page indication, keyboard navigation, responsive behavior, and permission filtering.

## Situational Awareness 0.5.0-alpha Incident Summary (hosted acceptance pending)

- Selectable Today/month/year/all-time incident total with a separate all-date active count, authorized organization/sharing/restricted scope, voided exclusions and automatic refresh. No external URL or schema migration required.
- Added isolated service checks; hosted SQL, role, calendar-boundary and wallboard acceptance remain required. See docs/INCIDENT-SUMMARY-TILE.md. Desktop sidebar user reports it looks better; refinements deferred.

## Desktop sidebar interface follow-up (accepted 2026-09-20)

- Authenticated desktop navigation moved to a scrollable left sidebar at 992 CSS pixels and above, with inline grouped menus. Mobile retains the top menu button. Preserve permission filtering, routes, account/logout, update badges, and independent public/print/wallboard layouts.
- Clickable Home dashboard metrics now link to permitted destination pages. Operational-map settings provide the accepted default center and zoom behavior used when no visible data determines the viewport.
- See docs/DESKTOP-SIDEBAR-UPDATE.md for the implementation and acceptance scope. No database migration was required; browser-updater development remains separate.

## Development updater foundation (local work, 2026-09-14)

- Pager filename-decoder hosted acceptance is paused at the user's request until more live Tone Sentry recordings arrive. Existing organization mapping and review-only handling remain unchanged.
- Begin the optional browser-update milestone with a local-only manifest contract validator and negative tests under tools/dev. No upload route, signing key, extraction, installation, host configuration change, or release-version bump is included.
- Local-only signed-package and bounded ZIP inventory verification implemented with 15 real-archive tests, in addition to 27 manifest checks. No release signing key generated or host trust configured. Next: private staging and destination-conflict preflight, then administrator preview with explicit trust enrollment and reauthentication. Existing FTP archives are not browser-update packages. Keep installation disabled until authorization, backup, interruption recovery and deployment controls have separate tests.

## Core 1.3.42 / Pager Audio 1.4.1-beta missing entry cleanup (user-confirmed working 2026-09-14)

- System Administrator-confirmed recoverable removal of missing, unlinked recordings from the normal Pager Audio list and counts. Separate Removed entries view and confirmed restore; no source MP3, incident or original import record is deleted.
- Plugin migration 005 stores removal markers. Retains original fingerprints and audit history. Current/removed pagination preserves the selected view. Core migration 055 seeds the testing changelog entry.
- Seventeen local database/static checks passed, including eligibility rechecks, idempotency and recovery. Cumulative FTP package includes filename-decoder work; hosted cleanup and filename-decoder acceptance remain separate. No hosted records changed while implementing this update.
- User reported the cleanup worked on 2026-09-14. Record feature acceptance on that basis, not an independent full browser retest or confirmation of every permission/restore edge case. Filename-decoder real-audio, incident-linking and agency-access acceptance remains outstanding unless separately confirmed. Next checkpoint: preserve 1.3.41/1.3.42 in Git before further feature work.

## Core 1.3.40 changelog simplification (user-confirmed acceptance 2026-09-14)

- Remove the changelog pin option from administration forms and remove pinned indicators from admin/public lists.
- Stop prioritizing existing pinned entries; sort changelog entries by version descending, with a stable tie-breaker. Preserve publication status and release notes.
- Retire pinning safely without editing historical migrations. Existing stored pin flags must no longer affect display order.
- Implemented after the 1.3.39 publication package. Cumulative 1.3.40 FTP package includes the pending 1.3.38/1.3.39 changes and migration 053; no clean-install archive generated. User confirmed acceptance on 2026-09-14; no independent browser retest was performed for that confirmation. Live changelog publication status has not been independently checked.

## Core 1.3.38 interface cleanup (local; hosted testing pending)

- FTP-only follow-up to the 1.3.37 fresh-install baseline: scheduled-job state labels/disabled buttons, correct fresh-versus-legacy importer hints, dynamic Help/print version text and current dashboard guidance.
- Migration 051 creates a private pending changelog entry; no operational settings, job flags or permissions are changed by the migration. PHP lint, 12 template/static checks and nine-file ZIP integrity verification passed locally.
- Browser update upload requested as a possible development workflow. Proposal only in docs/DEVELOPMENT-UPDATER-PROPOSAL.md; separate approval/implementation milestone required. No upload/deployment endpoint or signing key exists yet.

## Core 1.3.37 clean-install candidate (2026-09-11)

- Explicitly requested fresh snapshot; no change or deletion on the existing hosted site. Includes the pending administration checkpoint.
- Named timezone validation, application-local MySQL session alignment, clock-skew/seasonal diagnostics, shared first-run module connection and disabled background-job defaults implemented. Historical data conversion and full UTC normalization are not included; local DATETIME/DST limitations are documented.
- PHP 8.5.10 lint and timezone/parser tests passed. Two real local MySQL 8.4.11 clean installs passed with New York/subfolder and Kathmandu/root configurations, all nine extensions healthy, matching migration checksums, safe defaults and session/clock checks.
- Hosted clean-install acceptance is next. Existing 1.3.36 access/device acceptance gaps remain open. Do not mark released or replace the working host until accepted.

## Core 1.3.36 cumulative administration checkpoint (local; testing deferred)

- Consolidates 1.3.34, 1.3.35 and administration usability follow-ups; migration 049 adds a pending changelog entry without marking earlier work accepted.
- Combined acceptance instructions in docs/RELEASE-1.3.36.md and explicit runtime file inventory prepared. Operator requested cumulative FTP ZIP on 2026-09-11; package prepared for upload and subsequent Chrome acceptance.

## Administration usability follow-up (local changes; testing deferred)

- Read-only per-user deletion/restoration history shows actor, timestamp and reason with 25-event server-side pagination. Uses the existing pending migration 048; protected by System Administrator and users.manage checks.

- User directory gains name/email/organization/membership search, exact role-profile and status filters, and stable 25-user pagination. Filters run only after delegated scope and deleted-account exclusions; role choices derive only from those authorized rows. Current implementation paginates the scoped result in PHP, not a database-level scalability overhaul.

- Main authenticated Dashboard navigation label becomes Home; URL and public splash routing unchanged.
- Existing module-grouped role editor gains a SITREP group, print-only and selected-only filters, clear filters, an empty-results message and explanatory access guidance. Filters retain hidden selections; no permission assignments or stored role descriptions are changed.
- Combine with 1.3.34 and 1.3.35 in a later cumulative package at the operator's request. No new FTP ZIP this round. Test role search/filter/save behavior, protected System Administrator controls, and deferred print/user-lifecycle checks together before acceptance.

## Core 1.3.35 recoverable user deletion (testing deferred into next cumulative package)

- System Administrator-only recoverable deletion and inactive restoration. Current account and last active administrator protected; historical authorship retained; sessions, memberships and field device registrations revoked.
- Existing edit/save rejects deleted accounts, including stale edit submissions. Restoration requires a separate intentional reactivation and membership review.
- Cumulative FTP package includes deferred 1.3.34 report permissions. No accepted status until hosted lifecycle and carried-forward print checks pass.

## Core 1.3.34 operational report printing (testing deferred into 1.3.35)

- Separate incidents.print, eoc.print and sitreps.print permissions gate six report routes and their links. Existing record-view and agency restrictions remain.
- Migration 047 grants System Administrator by default and includes the accepted assessment-printing changelog entry. FTP package prepared; hosted role and direct-URL acceptance required.

## Damage Assessment 2.2.2-beta (accepted 2026-09-10)

- Separate formatted-report print permission enforced before report queries, with matching button visibility. Existing view and incident scope checks remain required.
- Operator confirmed upload and hosted acceptance passed. Core remains 1.3.33.
- Migration 007 grants print to System Administrator only and adds the accepted 2.2.1 changelog entry. Other roles require explicit grant. Incident, EOC and SITREP print permissions remain planned.

## Damage Assessment 2.2.1-beta (accepted 2026-09-09)

- Read-only assessment details replace editable-looking controls when the account lacks create permission or incident manager access, and for deleted assessments.
- Authorized review, photo and restoration controls remain separately permissioned. Operator reported hosted acceptance passed; Core remains 1.3.33.

## Pager Audio 1.3.1-beta agency isolation (accepted 2026-09-09)

- Central active-membership filtering for recording lists, playback, incident attachments, and record-management lookup; global intake administration limited to System Administrator.
- Chrome verified administrator access, viewer filtering, direct foreign playback denial and global administration denial. Operator confirmed own playback, foreign denial, revocation and multi-agency membership passed. Extended regression cases are distinguished in docs/PAGER-AUDIO-1.3.1-ACCESS.md. Assessment read-only controls remain next in the access review.

## Procedures 0.1.2-alpha (accepted 2026-09-09)

- Added title/body search, status filters, and agency-scoped 25-row pagination to procedure administration.
- Included the previously accepted Guides/Procedures release entry through module migration 002, avoiding manual changelog entry.

### Agency Document Library and Procedures hierarchy (planned)

- Agency Document Library 0.2.0-alpha is now a hosted-testing candidate. It preserves existing Procedures records and routes while adding controlled document types, organization sections/subsections, sequential and alphanumeric codes, parent-child documents, approval/review metadata, restricted visibility, immutable revisions, protected attachments, catalog filters, detail views, and agency-branded printing. Approval routing, acknowledgments, document relationships, retention/disposition and records-management policy remain later phases.

- Expand the existing Procedures workflow into a shared, organization-scoped **Agency Document Library**. Provide focused views for Policies, Procedures/SOPs, M.O.U.s and agreements, Forms and templates, Plans, Checklists, Resource listings, Codes and reference material, Training documents, After-action/improvement documents, and locally defined types. Help remains separate application guidance rather than agency policy.
- Add nested collections, sections, and subsections so library material can be browsed as a hierarchy instead of one flat list. Allow each collection to use either a **Sequential / Process-Based** numbering scheme (for example `1`, `1.1`, `1.1.1`, ordered steps, phases, or workflow stages) or a **Part-Whole / Alphanumeric** scheme (for example `A`, `A.1`, `A.1.a`, `MOU-FIRE-001`, or locally configured department/subject prefixes). A collection may define its display pattern, starting values, labels, and maximum depth without changing stable internal record IDs.
- Give M.O.U.s agreement-specific metadata: participating organizations, owning organization, agreement number, scope/purpose, effective, review, notice, expiration and renewal dates, renewal terms, status, signatories, signed attachment, linked resources/facilities/capabilities, and superseding agreement. Track draft, under-review, active, expiring, expired, superseded, and terminated states without treating an expired agreement as an ordinary archived procedure.
- Support administrator-controlled parent selection, sibling ordering, move/reorder operations, automatic descendant renumbering, and a preview before structural changes are saved. Prevent circular parent relationships and preserve redirects or historical references when visible numbers change.
- Keep organization ownership, membership permissions, visibility/sensitivity, draft/published/archived states, revision and approval history, retention metadata, search, attachments, printable output, and agency branding at every level. Users should be able to print one item, one branch with its descendants, or an approved complete manual with a generated table of contents.
- Search results and direct links should show document type and full hierarchy path. Published field users receive a simple expandable tree, filters, and breadcrumb navigation; editing and structural controls remain limited to authorized administrators.
- Keep Contacts/Rolodex as a separate structured module because contact details change independently and require dedicated permissions, fields, actions, and exports. Allow library items and M.O.U. parties/signatories to link to contacts and organizations without copying mutable contact information into document content.
- Design migration and import tools for existing flat procedures: place them in an uncategorized Procedures collection first, then let an administrator organize, classify, and number them without changing their content or publication status.
- Operator accepted the hosted update; Core remains 1.3.33.

## Guides navigation and separate Procedures module (accepted 2026-09-09)

- Agency-managed plain-text procedures with draft, published, and archived states; search and print published content within active agency memberships.
- Dedicated management permission, immutable owning agency, revision-based concurrent edit rejection, CSRF protection, and save audit events.
- Procedures 0.1.1-alpha owns agency procedure workflows independently of Help Center 0.3.1-alpha. Guides groups Help and Procedures according to enabled modules and permissions.
- Printable procedures include owning-agency logos and report headers, with text fallback when no logo is configured.
- Procedures module migration 001 creates or reuses the existing procedure table. The Help 0.3.0 migration is retained unchanged for compatibility with previously applied checksums. Operator reported acceptance passed for the cumulative package; Core remains 1.3.33.

## Help Center 0.2.2-alpha (accepted 2026-09-09)

- Added contextual Help links from Pager Audio, Operational Map, Weather Alerts, and Damage Assessments to their matching system guides.
- Links require an enabled compatible Help Center and Help access; destination guides preserve feature permission filtering.

### Role-separated Help experience (planned)

- Separate Help into two clear entry points: **User Guide** for operators, responders, assessors, and ordinary agency members; and **Administration & How-To** for agency administrators and System Administrators. Administrators may access both, while users should not have to navigate configuration, migration, integration, or system-maintenance material to find operational instructions.
- The User Guide should provide task-focused, mobile-friendly instructions for adding and updating incident narratives, recording dispatched/en-route/on-scene/cleared times, adding participating units and agencies, uploading evidence and scene photos, adding captions and location context, protecting sensitive material, linking pager audio, entering damage assessments, using offline field workflows, printing authorized reports, and correcting an entry without destroying its audit history.
- Administration & How-To should cover organizations and memberships, roles and permissions, invitations and account recovery, two-factor enforcement, email delivery, modules and migrations, scheduled jobs, Pager Audio rules, mapping and external providers, public publication, backups/restores, retention, health checks, deployment, and troubleshooting.
- Tag every guide by audience, module, task, required permission, and applicable version. Contextual Help links should open the correct task for the current page and hide guidance for features the viewer cannot access. Printable quick guides and administrator-editable local guidance remain planned, but Help must stay distinguishable from controlled agency policies and procedures in the Document Library.
- Operator confirmed hosted acceptance for matching guides, existing controls, disabled-module behavior, and readers without Help permission.
- Core remains 1.3.33. Agency-managed local procedures remain planned.

## Help Center 0.2.1-alpha (accepted 2026-09-09)

- Expanded the library to nine system guides with Pager Audio, mapping, weather, and field/offline assessment guidance.
- Added printable search results in a new tab with separate help-center.print permission and shared guide filtering.
- Operator reported hosted acceptance passed, including limited-role content filtering and direct print-access denial.
- Core remains 1.3.33. Local agency procedure editing and contextual help links remain planned.

## Help Center 0.1.0-alpha (accepted 2026-09-09)

- Added Help navigation and searchable bundled guides for account security, organizations, incidents, EOC handoffs, and system updates.
- Require help-center.view and filter operational guides by the reader's existing feature permissions.
- Operator confirmed module activation, navigation, search, Clear, empty results, and limited-role filtering on the hosted site.
- Core remains 1.3.33; no database migration required. Local agency procedure editing, contextual links, and dedicated printable guides remain planned.

## 1.3.33 - EOC Operational-Period Handoff (accepted 2026-09-09)

- Establish activation-wide and operational-period-scoped handoff records for outgoing and incoming supervisors.
- Capture current situation, priorities, safety concerns, unmet needs, outstanding resources, staffing changes, facility/equipment issues, and owned follow-up actions.
- Add acknowledgement, sensitivity controls, immutable status/history behavior, printable output, SITREP live context, and audit events through the hosted acceptance milestone.

## 1.3.32 - EOC Staffing, Positions, and Assignments (accepted 2026-09-06)

- Add activation-wide and operational-period staffing assignments for registered users and external personnel.
- Track organization affiliation, locally defined position and section, assigned/checked-in/released/cancelled status, physical/virtual/field/hybrid work mode, work location, contact method, check-in and release times, sensitivity, and handoff notes.
- Validate linked user membership and active organizations while allowing explicitly identified external personnel without creating application accounts.
- Include permission-filtered current staffing as live SITREP briefing context without publishing contact information or copying the roster into a saved report.
- Provide a printable permission-filtered roster, health status, server-side validation, and creation/update audit events.

## 1.3.31 - EOC Activity and Decision Log (accepted 2026-09-06)

- Add a chronological, sequentially numbered EOC operational log for activities, decisions, coordination, notifications, command direction, safety, and resource updates.
- Scope entries to an activation or operational period and optionally link them to an incident, objective, or resource request from the same authorized activation context.
- Preserve log integrity through append-only corrections that supersede, but never silently overwrite, an earlier entry.
- Include permission-filtered significant entries from the SITREP reporting period as live briefing context without copying them into saved or printable SITREP content.
- Provide a printable activity log, guarded CSV export, restricted-entry controls, server-side validation, health status, and audit events.
- Hosted acceptance confirmed migration and health status, sequential activation-wide and operational-period entries, related-record context, append-only corrections, significant-entry SITREP context, printable-SITREP separation, printable log and CSV output, permission boundaries, and audit events.

## 1.3.30 - EOC Resource Status and Requests (accepted 2026-09-06)

- Track numbered activation-wide or operational-period resource requests with requesting and supplying organizations, quantity, unit, priority, status, requester, assignment, needed and fulfilled times, sensitivity, and coordination notes.
- Support a provider-neutral Requested, Approved, Assigned, En route, On scene, Fulfilled, Released, Denied, and Cancelled lifecycle with organization scope and audit events.
- Include permission-filtered, applicable requests as live SITREP briefing context without silently copying them into a saved or printable report.
- Establish a foundation for later inventory, apparatus, mutual-aid, cost-recovery, and authorized external resource workflows without representing a local record as an external order or authorization.
- Hosted acceptance confirmed migration and health status, request creation, the complete Requested-through-Released lifecycle, organization and assignment retention, fulfillment timestamps, SITREP live context, printable-output separation, and creation/update audit events. Operational-period scope, restricted visibility, non-manager authorization, invalid organization/period rejection, cancelled/denied filtering, additional sequence numbers, and needed-by handling remain deferred until final project acceptance.

## 1.3.29 - Structured EOC Operational Objectives (accepted 2026-09-06)

- Track numbered activation-wide or operational-period objectives with priority, status, owner, target time, completion evidence, sensitivity, and supporting detail.
- Allow authorized EOC managers to add and update objectives while retaining audit events and organization scope.
- Include permission-filtered, applicable objectives as live SITREP briefing context without silently copying them into a saved or printable report.
- Preserve legacy narrative objective fields for compatibility while the structured workflow is tested and adopted.
- Hosted acceptance confirmed migration and health status, sequential numbering, activation-wide and operational-period scope, owner and target-time retention, status and completion behavior, restricted visibility, non-manager write denial, SITREP live-context filtering, printable-output separation, and creation/update audit events.

## 1.3.28 - EOC Essential Elements of Information (accepted 2026-09-06)

- Track activation-wide or operational-period EEIs by category, owner, status, source, source time, sensitivity, and current value.
- Allow authorized EOC managers to add and update requirements while retaining audit events.
- Include permission-filtered EEIs as live, read-only SITREP briefing context; authors must deliberately incorporate reviewed facts into a report.
- Preserve the distinction between this local NIMS-aligned workflow and the separate FEMA ICS 209 significant-incident reporting product.
- Hosted acceptance confirmed migration and health status, activation display, add/edit behavior, SITREP live-context separation, printable-output separation, and creation/update audit events. Cross-organization restricted-record, non-manager authorization, and operational-period isolation checks remain deferred until suitable test accounts and periods are available.

## 1.3.27 - Formal EOC status model (accepted 2026-09-06)

- Add protected standard and editable local terminology profiles with separately stored canonical severity.
- Separate internal status from Hidden, Manual, or Synchronized public publication.
- Add effective and review times, authorizing context, history, and audit events.
- Integrate authorized status with EOC activation pages, SITREP linked briefings, and the public home page.
- Preserve the rule that weather, incidents, Pager Audio, assessments, and external feeds cannot independently declare or publish an EOC status.

## 1.3.26 - SITREP linked operational briefing (accepted 2026-09-06)

- Add a permission-controlled, read-only briefing of linked EOC activation, operational-period, primary-incident, and significant activity data.
- Limit incident activity to significant entries within the SITREP reporting period.
- Keep source context out of the printable reporting product unless an authorized author deliberately incorporates and saves it.
- Preserve organization scope, restricted-record controls, review/approval workflow, revision snapshots, and audit behavior.
- Hosted acceptance confirmed the current database state, linked EOC and incident context, reporting-period activity boundary, printable-output separation, and the remaining edit, operational-period, unlinked-record, and access checks completed by the operator.

## 1.3.25 - ERG 2024 Green Table review dataset (accepted 2026-09-06)

- Add review-only Table 1 data with 369 distance groups covering all 522 independently indexed Green-marked material names.
- Add all 22 Table 3 container/wind rows for administrative source comparison.
- Preserve source pages, metric and imperial values, Table 3 referrals, plus-distance indicators, review notes, permissions, and audit history.
- Keep all calculations, incident decisions, public output, alerts, recommendations, and map geometry disabled pending a later separately accepted operational milestone.
- Hosted acceptance confirmed the independently indexed Table 1 lookup dataset, Table 3 administrative source comparison, reviewed distance display, module health, and migration recovery behavior. Operational calculations and map geometry remain intentionally disabled for a later separately validated milestone.

## 1.3.24 - Emergency Response Guidebook 2024 foundation (accepted 2026-09-06)

- Add a dedicated, permission-controlled ERG 2024 module with 2,767 searchable material index rows and Orange Guides 111 through 174 extracted from the pinned official PDF.
- Record edition provenance, PDF hash, printed-page references, import history, independent Yellow/Blue index validation, and known lookup anchors.
- Support organization-safe incident reference linking, immutable link snapshots, module-safe incident display, and guarded CSV export.
- Keep Green Table protective-action distance calculations and map overlays disabled until the rotated tables complete a separate validated import milestone.

## 1.3.23 - Pager Audio missing-file reconciliation (accepted 2026-09-05)

- Add bounded, cursor-based reconciliation between Pager Audio database records and the configured source MP3 directory.
- Mark missing recordings unavailable, automatically unlink them from incidents, and preserve Pager Audio records, incident records, source metadata, and audit history.
- Support manual, scheduled cron, and pseudo-cron execution with visible result counts and protected job locking.
- Keep source retention and missing-file reconciliation separate so reconciliation never deletes a source file.

## 1.3.22 - NIOSH navigation and reference cleanup (accepted 2026-09-05)

- Consolidate reference lookup and catalog administration beneath one top-level NIOSH menu while preserving separate view and management permissions.
- Use task-oriented child labels for reference lookup and controlled catalog/import administration.
- Remove completed or obsolete near-term roadmap entries after the 1.3.20 and 1.3.21 hosted acceptance checkpoints.

## 1.3.21 - Enrollment, installer, navigation, and map controls (accepted 2026-09-05)

- Add local QR-assisted authenticator enrollment with manual setup fallback.
- Automatically migrate and activate bundled production modules during clean installation, excluding Developer Example and leaving failed modules disabled for review.
- Nest Situation Reports under EOC and Devices under Damage Assessments.
- Replace Operational Map checkboxes with station-category, hydrant-organization, incident-organization, and damage-incident selectors; retain non-hydrant imported features without showing the general feature layer.
- Add Hospital and Urgent Care facility types, compact default-coordinate settings, agency-grouped facility point editing, and clearly labeled approximate incident markers at an agency's mapped primary facility when incident coordinates are absent.
- Add agency-scoped editing for imported hydrant names, identifiers, coordinates, notes, and active state. Allow sanitized external links and basic formatting in global footer copyright and credit fields.

## Governing intent

EMA Operations Hub is initially intended for use in Ohio as a broad EOC-style dashboard supporting operations, monitoring, planning, coordination, documentation, situational awareness, exercises, planned events, response, recovery, and related emergency-management work. It is designed to support local agencies, counties, participating organizations, and broader coordination without assuming that one organization owns every record or workflow. This Ohio-first scope does not imply State of Ohio ownership, approval, endorsement, or designation as an official state system. See [Project Intent](PROJECT-INTENT.md).

## Current baseline

- Core 1.3.15 Organization Branding foundation completed hosted acceptance on 2026-09-03, adding validated organization logos and report identity text to the public home page and printable Incident, EOC Activation, and Damage Assessment reports.
- Core 1.3.16 and Weather and Alerts 0.1.0-alpha completed hosted acceptance on 2026-09-04, adding official NWS alert ingestion, lifecycle revisions, monitored area configuration, internal active/history views, provider health, and scheduled or pseudo-cron polling without automatic public or operational actions.
- Core 1.3.17 and Weather and Alerts 0.2.0-alpha completed hosted acceptance on 2026-09-04 with disabled-by-default public-home publication, severity and exact-event filters, stale/expiration safeguards, bounded output, per-user internal acknowledgment, audit logging, and no automatic operational or outbound-notification actions.
- Core 1.3.18, Weather and Alerts 0.3.0-alpha, and Situational Awareness 0.4.0-alpha completed initial hosted acceptance on 2026-09-04 with profile-selectable, permission-aware internal NWS alert tiles and explicit active, normal, stale, unavailable, and restricted states. Visual layout refinements remain available for a later non-foundational update.
- Core 1.3.14 Public Home and Status foundation completed initial hosted acceptance on 2026-09-03, with a public root page, separate authenticated dashboard route, explicit public-content settings, manual EOC status, manual weather fallback, public notice and contact links, and no automatic exposure of operational records.
- Situational Awareness Dashboard 0.3.0-alpha completed hosted acceptance on 2026-09-03 with dashboard profiles, responsive portal and wallboard views, click/tap/keyboard tile enlargement, audited source deletion and source tests, approved-domain policy, persisted source checks, stale/failure states, official-source fallbacks, PHP 8.5 compatibility, zero pending migrations, zero failures, and healthy module status.
- Core 1.3.12 and Pager Audio 1.2.0-beta accepted on the hosted environment on 2026-08-31, adding a configurable TwoToneDetect/compatible-recorder source profile without changing existing Pager Audio routes, rules, or incident behavior.
- Core 1.3.13, Damage Assessment 2.0.0, and Operational Mapping 1.2.0 completed hosted acceptance on 2026-09-01. The release includes recoverable individual-photo lifecycle controls, assessment-scoped duplicate evidence handling, bounded organization-scoped field-device administration, configurable reports, and permission-filtered assessment map markers.
- Core 1.3.11 accepted on the hosted environment on 2026-08-31, including MySQL-compatible Operational Mapping migration 003 and confirmation-based Core/module administration without repeated password entry.
- Core 1.3.10 persistent Core/module update notifications accepted on the hosted environment on 2026-08-31.
- Core 1.3.9 agency membership identifiers accepted on the hosted environment on 2026-08-31; identifiers are per organization and can default new narrative unit/apparatus attribution.
- Core 1.3.8 fire department identification accepted on the hosted environment on 2026-08-31; state-issued FDID remains separate from NERIS identity.
- Core 1.3.7 organization directory and structured incident participation released after hosted migration and acceptance over the accepted 1.3.6 baseline.
- Core 1.3.6 delegated organization user administration accepted on the hosted installation over the accepted 1.3.5 baseline.
- Core 1.3.5 incident media and printable-photo update accepted on the hosted environment on 2026-08-30.
- Grouped Role Permissions 1.3.4c accepted on the hosted environment on 2026-08-30.
- Safety References and NIOSH NMAM 1.0.0-beta framework installed and acceptance-tested on the hosted environment; no unverified method records are preloaded.
- Core 1.3.19 and Safety References 1.2.0-beta passed hosted acceptance with 677 Publication 2005-149 Pocket Guide records, controlled current CDC/NIOSH Pocket Guide and NMAM metadata imports, retrieval provenance, non-destructive refreshes, and retained human-verification boundaries.
- Core 1.3.20 NIMS/SITREP foundation completed hosted acceptance, with organization-scoped drafts, EOC/operational-period/incident links, structured operational sections, review and approval, immutable revision snapshots, printable output, and restricted-distribution enforcement. This is a local NIMS-aligned workflow, not FEMA certification or an external submission interface.
- The pre-snapshot interface consolidation completed hosted acceptance: readable incident/date presentation, nested Weather administration, database-relative dashboard freshness, map facility-type filtering, and active-incident Damage Assessment filtering.
- Pager Audio operational through manual scanning and live observation.
- Pager Audio retention 1.2.0-beta scheduler repair completed hosted verification on 2026-09-04 after Core 1.3.16 omitted the registered purge dispatcher. The accepted retention service, administration controls, CLI tool, documentation, and unchanged migration checksum are restored to source control.
- Damage Assessment and Field Operations 1.1.0-beta accepted on the hosted environment on 2026-08-30, including mobile GPS normalization, repeated multi-photo offline capture and reconnect synchronization, address-based display names, recoverable deletion/restoration, and configurable device authorization with renewal.
- Damage Assessment and Field Operations 1.2.0-beta installed and interface-verified on the hosted environment on 2026-08-30, with zero pending migrations and healthy status.
- Damage Assessment and Field Operations 1.4.0-beta GPS/EXIF provenance update accepted on the hosted environment on 2026-08-30.
- Local NERIS report-readiness foundation implemented; official submission remains gated on authoritative specifications, enrollment, and sandbox access.

## Near term

1. Complete Mapping 1.5.1-alpha hosted acceptance: source configuration, throttled import, pause/resume, review, approval, rollback, protected download, overlay selection, permissions, attribution, and scheduled-refresh controls.
2. Improve the primary Operational Map workflow: simplify layer selectors; finish editable agency facilities, stations and hydrants; add hospital/urgent-care types; retain a saved default center/zoom; and provide clear empty/error/stale states.
3. Complete hosted acceptance of the locally implemented authorized incident and Damage Assessment layers, including organization/incident filters, missing-location fallback to the owning agency's approved station, and the Mapping 1.7.0-alpha embedded incident-detail map.
4. Complete hosted acceptance of Mapping 1.8.0-alpha viewport county GIS overlays. The local implementation now indexes feature bounds, returns only visible features in bounded batches, reloads after map movement, and backfills existing snapshots 500 features at a time. Quarterly/semiannual synchronization and rollback behavior remain preserved.
5. Complete hosted acceptance of Mapping 1.10.0-alpha authenticated road-closure layers. Public road-closure publishing remains separate and disabled.
6. Complete hosted acceptance of Mapping 1.14.0-beta. The purpose-based workspace suite now includes Facilities and Infrastructure, Incident and Damage, Search and Rescue, authenticated Public Conditions Preview, County GIS Reference with automatic initial snapshot framing, and the transitional combined map. Focused workspaces use database-scoped feature queries. Public publication remains a separate explicit workflow.
7. Continue monitoring delegated organization administration with real operational roles.
8. Add offline NIOSH documents only through an approved curation workflow, retaining source provenance and review state.
7. Maintain Pager Audio as an optional fallback/corroborating intake path, continue live-format observation when recordings are available, and avoid prioritizing new Pager Audio features ahead of the principal Active911/CAD workflow.
8. Continue the accepted Weather and Alerts integration with later visual refinements, incident/EOC/SITREP linkage, map overlays, and separately controlled notification rules. Begin the provider-neutral Active911/CAD intake framework after incident operational integration rather than deferring it to the end of the project.
9. Continue the accepted **Situational Awareness Dashboard** toward organization/incident/EOC dashboard assignments, additional reviewed source types, and prolonged unattended-display testing. Keep `/dashboard/v3/` available in parallel until a later explicit retirement decision.
10. Add reviewed SITREP data aggregation and locally approved terminology to the accepted Core foundation.
11. Continue field hardening of Damage Assessment as additional real-world exercises identify usability improvements.
12. Extend the accepted server-side Weather and Alerts publication policy to coordinated EOC public status only after its separate status model and authorization rules are approved.

## Administration, authorization, and navigation backlog

- Add an optional Cloudflare protection deployment/integration path alongside application-level IP and country controls. Planned only; preserve provider-neutral hosting and full functionality without Cloudflare. Evaluate edge firewall/WAF, DDoS and bot protections, rate limiting, country rules, and optional login/registration Turnstile challenges; verify current plan availability and terms at implementation time rather than promising bundled features. Document operator-approved DNS/proxy setup, HTTPS, origin protection where supported, rollback, and administrator recovery. Trust forwarded client-IP headers only from validated trusted proxies; prevent direct-origin/header-spoofing bypasses. Explicitly bypass caching for authenticated pages, private media, APIs, session and CSRF responses; test uploads, MP3 playback/range requests, offline sync, scheduled jobs, and integrations against challenge/rate-limit rules. Keep Cloudflare account credentials out of client code and packages; require explicit authorization before any DNS, account, or live security-policy change.
- Add optional System Administrator-managed IP range blocking (IPv4/IPv6 and CIDR) and country allow/block lists, including a USA-only access mode. Country filtering is the intended interpretation of the operator's "county blocklist" note. Roadmap only: disabled by default; no current access restrictions changed. Include validated rules, explicit public/login/API scope, trusted-proxy-aware client IP detection, allowlist exceptions, preview/monitor-only evaluation, expiration and audit history, and a tested administrator lockout-recovery path before enforcement. Define handling for unknown geolocation and lookup failures; account for VPNs, mobile networks, travel, geolocation inaccuracies, and database freshness/licensing. Treat geographic filtering as supplemental defense, not a substitute for authentication, 2FA, authorization, or rate limiting; preserve approved integrations and operational continuity.
- Revise the Pager Audio navigation and record queries so System Administrators may view all authorized recordings while other users see only recordings belonging to organizations in which they hold an active membership. Enforce this scope on the server for lists, playback, downloads, incident linking, exports, and direct record URLs; hiding a navigation link alone is not sufficient.
- Add a controlled user-deletion workflow. Prefer deactivation and recoverable deletion while operational, audit, authorship, or evidence records still reference the account; prevent deletion of the last active System Administrator; preserve required attribution and audit history; and allow irreversible anonymization or purge only through an explicitly authorized retention process.
- Add separate printable-output permissions by role and report type so viewing an operational record does not automatically grant printing, PDF generation, bulk export, or access to restricted material through a print route. Apply the same organization, sharing, classification, and sensitivity checks to on-screen and printable output.
- Rename the authenticated `Dashboard` navigation label to `Home` without changing its configured base-path-safe route, and keep it clearly distinct from the unauthenticated public home/status page.
- Add a System Administrator **view-as organization/role** diagnostic mode for permission and presentation troubleshooting without repeated login/logout. Require explicit target selection, a persistent high-visibility banner, one-click exit, short expiration, session isolation, and audit events for entry, target changes, exit, and attempted actions. Default the mode to read-only preview; never expose credentials, 2FA secrets, personal sessions, or another user's identity, and require a separate deliberate design decision before allowing any mutation while previewing.
- Correct Damage Assessment read-only presentation so users with view permission but without the applicable edit/review permission see static text instead of interactive dropdown menus, selectors, or other mutation controls. Apply this consistently to assessment status, severity, incident association, organization assignment, review state, and similar editable fields while retaining server-side authorization checks that reject forged write requests.
- Add an optional public-weather fallback widget mode for an administrator-approved provider such as WeatherWidget.io. Do not execute arbitrary stored HTML or JavaScript from the weather summary field. Store structured widget settings or a validated provider embed identifier/URL; render through a dedicated allowlisted adapter or sandboxed iframe with restrictive Content Security Policy, referrer, permissions, dimension, and loading controls. Keep the existing escaped-text fallback available, show provider attribution and freshness/failure state, require an explicit administrator enable action, and ensure a third-party widget cannot read authenticated pages, cookies, internal weather records, or operational data.

## Priority 1 — Operational Mapping and county GIS

1. Operational Mapping 1.0.1-beta accepted: authenticated facility markers, server-enforced visibility, OpenFreeMap vector maps, selectable styles, and provider-neutral continuity fallback.
2. Operational Mapping 1.1.0-beta hosted installation, MySQL-compatible migration 003, activation, and health checks accepted on 2026-08-31. Staged KML point/line/polygon/MultiGeometry imports, agency-specific facility creation, generic hydrant/siren/search layers, organization or incident scope, and permission-filtered KML export still require the documented KML workflow and multi-account acceptance tests.
3. Add layer lifecycle controls, recoverable feature deletion, row-level categories/styles, GeoJSON/Shapefile support, and tested bulk-update conflict handling.
4. Add Damage Assessment markers, severity, review status, clustering, photos, and offline coordinate capture.
5. Add historical activity reports and heat maps after enough reliable operational data exists.
6. Add regional mutual-aid facilities, hospitals, utilities, specialized resources, and out-of-county assets.
7. Integrate inventory and apparatus availability after those modules are implemented.
8. Add configurable offline/local map services after provider, licensing, privacy, and continuity requirements are defined.
9. Display incident-linked map data on the incident detail page. Show the incident location and authorized linked points, lines, polygons, facilities, hydrants, hazards, staging areas, road closures, or other operational features in a compact embedded map with a link to the full Operational Map. Enforce organization membership, incident participation/sharing, record classification, feature visibility, and restricted-location permissions on the server; do not expose hidden coordinates or map data merely because the incident page is accessible. Provide a clear empty state when no map data is attached and preserve feature source, update time, and attribution.

All map-data endpoints must enforce organization membership, record sharing, incident classification, and facility visibility on the server. OpenFreeMap is the sole basemap source for the current beta and MapLibre is the client renderer; geocoding remains disabled and future provider changes require a new licensing and privacy review.

## Planned modules and integrations

### Core 1.3.41 / Pager Audio 1.4.0-beta filename profiles (local candidate; hosted acceptance pending)

- Decoder, declarative profile editor/preview and scanner integration implemented locally. Tone Sentry is opt-in; TwoToneDetect remains enabled by default. Profiles use existing app_settings, so no plugin migration is required. Core migration 054 seeds the release note. See docs/RELEASE-1.3.41.md for cumulative upload and hosted acceptance steps. Existing hosted behavior is unchanged until upload.

- Add Tone Sentry MP3 filename parsing alongside the existing TwoToneDetect format; preserve backward compatibility and allow both formats in the intake folder.
- Example: `Example EMS_2026-09-10_20-36-08_664c71c3-9b20-4159-803c-85eff57ee8d3.mp3` maps to agency Example EMS and September 10, 2026 at 20:36:08 in the configured recorder timezone.
- Additional confirmed target format: `Example_FD_EMS_2026-09-11_22-37-53_Receiver1_980c0f.mp3` extracts agency Example FD EMS, recording time 2026-09-11 22:37:53, recorder identifier Receiver1 and unique suffix 980c0f. Recorder and suffix must not become part of the agency key.
- Add a System Administrator filename-decoder settings page under Pager Audio with named, enable/disable parsing profiles for different uploading receivers. Include built-in TwoToneDetect and Tone Sentry presets and a guided field/template editor for agency, date, time, optional receiver and optional unique identifier. Use declarative validated templates, not executable code supplied through settings.
- Each profile should define its recording timezone and optional receiver/source association. Filename receiver labels are descriptive metadata, not trusted authentication or authority to bypass organization access rules.
- Provide a side-effect-free sample-filename preview showing the matching profile, extracted fields, normalized agency, recording time and mapped organization (or pending mapping). Show invalid dates, unmatched filenames and multiple matching profiles explicitly; ambiguous matches require review rather than guessing. Validate overlapping enabled profiles before activation.
- Decode into normalized database fields and readable labels while retaining the original source filename. Do not physically rename source MP3s by default; any future rename/conversion feature needs separate collision, playback-link, retention and recovery design.
- The operator is considering removing the UUID or shortening the recording identifier. Support the timestamp-only form `Example EMS_2026-09-10_20-36-08.mp3`; define and validate any shortened optional suffix once Tone Sentry's final convention is settled. Do not require a full UUID or show the suffix in the display label.
- For agency matching, replace underscores with spaces, trim and collapse repeated whitespace: `Example_EMS` and `Example EMS` identify the same agency. Apply normalization only to the extracted agency portion, preserve the original filename, and flag ambiguous existing mappings rather than silently merging organizations.
- Feed either parsed format through existing agency rules, test exclusions, incident linking, playback, retention and agency access checks. Preserve duplicate-import protection without treating agency plus timestamp alone as proof of duplicate content. Confirm how Tone Sentry handles same-second recordings if identifiers are removed so uploads cannot silently overwrite distinct recordings.
- Hosted acceptance must cover both legacy and new formats, spaces/underscores, absent/full/short identifiers, invalid dates, ambiguous mappings and duplicate handling. Old malformed recordings are not automatically reprocessed; safe explicit reprocessing remains deferred.

### Software registration and activation keys (planned; not implemented)

- Add installation-level software registration and an activation-key system to unlock the full software. Keep this separate from individual user registration, invitations, login and two-factor authentication.
- Provide a System Administrator activation/status page. Define the unactivated feature set, full-software entitlements, key issuance, installation binding, transfer/recovery and upgrade behavior before implementation.
- Decide whether activation is offline, online or hybrid, and whether licenses are perpetual or time-limited. Pricing, enforcement rules and any licensing service remain undecided.
- Plan for disconnected field operations and licensing-service outages; define continuity and recovery behavior explicitly so activation failures do not unexpectedly interrupt emergency work or prevent access to existing agency data and backups.
- Protect activation keys, validate entitlements server-side, audit activation changes without logging full keys, and minimize any installation data sent to a licensing service.
- Roadmap only: do not introduce activation requirements, lock existing installations, or change current access until the design is approved.


- In-application, role-separated **User Guide** and **Administration & How-To** areas for new users, agency operators, agency administrators, and system administrators. Include role-aware onboarding, searchable task guides, module and capability overviews, common operational workflows, field and offline instructions, setup and troubleshooting guidance, terminology explanations, contextual help links, version-aware release guidance, and printable quick-reference material. User guidance prioritizes narratives, response times, evidence/scene photos, participating resources, damage assessment, offline work, and authorized reporting; administration guidance covers configuration, access, modules, providers, scheduled jobs, backups, deployment, and diagnostics. Locally approved agency policies and procedures remain distinguishable controlled content in the Agency Document Library. Help content must respect permissions and must not expose restricted records, credentials, internal configuration secrets, or operational data merely to illustrate a workflow.
- FEMA/NIMS-aligned incident and EOC workflows, including configurable ICS terminology, organizational assignments, operational periods, objectives, resource-status concepts, and role-aware access. Treat alignment as an implementation target; do not claim FEMA certification or formal compliance without an authoritative review.
- Situation Report (SITREP) functionality with configurable reporting periods, incident/EOC linkage, executive summary, current situation, impacts, actions completed, planned actions, resource status, unmet needs, weather and map references, approvals, revision history, printable/PDF output, and controlled distribution/export.
- Higher-priority Weather and Alerts module with normalized observations, forecasts, watches, warnings and advisories; monitored counties/zones/points; acknowledgment and disposition; incident, EOC and SITREP linkage; alert history; printable summaries; permission-controlled configuration; scheduled polling; pseudo-cron fallback; and server-side map overlays. Weather alerts must not silently create incidents or activate the EOC.
- Official NWS weather-provider plugin as the initial U.S. source, with provider identifiers, deduplication, update/cancellation handling, source timestamps, severity/urgency/certainty, polygons and zones, forecasts, observations, and explicit stale-data/provider-failure status. Additional licensed local-station, hydrology, lightning, air-quality, or road-sensor plugins may follow later.
- Public Home and Status page with configurable branding and introductory content; public contact, telephone, email, website, social, preparedness, and emergency links; a prominent staff login link; current conditions and forecast summary; active public NWS alerts; EOC activation level and last-updated time; accessibility and mobile-first presentation; provider-failure fallbacks; and administrator-controlled publication settings. Operational incidents, restricted records, personnel details, internal notes, precise sensitive locations, and non-public EOC information must never be exposed merely because related records exist. All public status data must be selected by an explicit server-side publication rule and carry source and freshness information.
- Configurable formal EOC operational-status model with a canonical, non-display severity rank and selectable terminology profiles. Administrators may select the standard NIMS three-level presentation—**3 Normal Operations/Steady State**, **2 Enhanced Steady-State/Partial Activation**, and **1 Full Activation**—or a local-agency profile with fully editable numbers, titles, descriptions, activities, colors, staffing expectations, and crosswalks. The initial optional local four-stage profile is: **Local Level 1 — Normal Operations / Steady State**; **Local Level 2 — Monitoring and Assessment / Enhanced Watch**; **Local Level 3 — Partial Activation**; and **Local Level 4 — Full Activation / Full-Scale**. Store profile identity, displayed level, canonical severity, and NIMS crosswalk separately so local numbering is never presented as the universal NIMS convention and historical records retain the terminology active when they were created.
- Keep internal EOC operational status separate from public status publication. Internal status may include activation level, staffing posture, facilities, virtual/physical mode, ESF participation, operational notes, effective time, review/expiration time, source/reason, authorizing official, manual override, revision history, and audit events. The public splash page receives no EOC status by default. Administrators may choose **Hidden**, **Manual public status**, or **Synchronized from internal status**, with a separately editable public label, summary, color, effective time, last-verified time, expiration, and disclosure notes. Synchronization uses an explicit internal-to-public mapping and may intentionally map multiple internal levels to one public status or suppress a level entirely.
- An authorized user may set internal or public status manually or approve a recommendation derived from EOC activation/staffing activity. A formally activated EOC record may synchronize its mapped internal and public statuses only when administrators enable those rules. Weather alerts, pager audio, incidents, damage assessments, and external feeds may create recommendations or notifications but must not independently declare an EOC activation or publish a higher public level. Show whether each status was manually set, approved from a recommendation, or synchronized; retain manual override precedence; and warn or fall back safely when automation or public verification becomes stale.
- Situational Awareness Dashboard module with portal and distraction-free wallboard modes; configurable image, animation, video, iframe, RSS, map, weather, utility, transportation, camera, scanner, ADS-B, and approved external-link tiles; independent refresh and rotation intervals; source attribution and failure fallbacks; responsive EOC, workstation, kiosk, and tablet layouts; database-backed dashboard profiles; organization-aware permissions; CSRF-protected administration; audit logging; source-domain validation; and module health checks. Adapt reusable concepts from the MIT-licensed HamDashboard project while preserving its required attribution. Keep the existing `/dashboard/v3/` installation available as a visual and configuration reference until the native module passes hosted acceptance; do not use a cross-origin full-page iframe as the permanent architecture.
- Email delivery and account messaging: Core 1.3.53 is released after hosted SMTP, delegated invitation, activation, recovery, verification, preferences, and queue acceptance. It provides provider-neutral encrypted SMTP settings, test-before-enable enforcement, a bounded retry queue, agency-scoped invitations, verified-address recovery, verification links, and per-user notification preferences. Optional incident, pager, EOC, weather, and reminder event producers remain follow-up work. Google Chat webhooks, outbound RSS/XML, external RSS sidebar, and SMS remain planned on the shared notification foundation.
- Contacts and operational Rolodex.
- Agency Document Library with hierarchical Policies, Procedures/SOPs, M.O.U.s and agreements, Forms, Plans, Checklists, Resource listings, Codes/references, Training, and After-action/improvement documents; see the planned hierarchy expansion above.
- Inventory Management.
- Expanded Incident and EOC operations.
- Incident analytics, activity heat maps, and graphical reports.
- Dedicated **Reports and Analytics** section for authorized users. Initial reports should include average dispatch-to-en-route, dispatch-to-arrival, on-scene duration, total incident duration, turnout and response-time distributions; incident volume by organization, unit, type, priority, status, date/time, station and geographic area; agency and unit activity; mutual-aid participation; principal Active911/CAD intake and incident-linkage outcomes; damage-assessment activity; EOC activation and staffing activity; road-closure duration; and other approved operational measures as their source modules mature. Pager Audio linkage metrics are a lower-priority fallback report.
- Provide organization, agency/unit, incident, date range, operational period, response category, status, priority, location and mutual-aid filters while enforcing the viewer's existing organization memberships, incident sharing, participating-agency access, restricted-record permissions and voided/deleted-record rules on the server. System-wide rankings or comparisons remain limited to specifically authorized roles.
- Present results as accessible tables and optional bar, line, area, pie/donut and trend charts. Every visualization must retain readable labels, totals, date range, timezone, units, source/freshness context and a table alternative; avoid misleading truncated axes or percentages without underlying counts.
- Support printable reports and CSV export first, with controlled PDF and spreadsheet export later. Report definitions should be saved as reusable templates with ownership and sharing scope, but generated snapshots should record who ran them, when, the filters/timezone used and whether the data was live or frozen.
- Define response-time calculations explicitly and handle missing, out-of-order, corrected and manually entered timestamps without silently substituting values. Show sample size and excluded/incomplete records so averages are not mistaken for complete performance statistics. Keep payroll, disciplinary evaluation, legal compliance and public reporting separate until locally approved definitions, retention and review requirements are established.
- Unit deployment, hours, and payroll-support exports.
- Cost recovery and controlled financial-record support.
- NIOSH chemical-hazard references integrated with controlled documents and authorized map layers.
- **Principal Active911/CAD dispatch intake and incident linking.** The `active911-cad` 0.1.0-alpha and 0.2.0-alpha offline milestones completed hosted acceptance on 2026-09-23. The accepted workflow includes the protected module boundary, raw/normalized records, documented-format fictional fixtures, agency and call-type/priority mappings, replay protection and revisions, scoped review, possible-duplicate acknowledgment, explicit incident creation/linking, multi-agency proposals, non-destructive update/cancellation timeline actions, dismissal, and audited unlink/relink. It makes no network request, installs no scheduled job, stores no credentials, sends no alert, and performs no automatic incident action. A future live read adapter requires an authoritative provider contract and approved safe test path; never enable or exercise production credentials, mailboxes, API traffic, or live alert actions during general development without that approval.
- **Pager Audio fallback and corroboration.** Retain the existing recording importer, playback, agency isolation, manual/automatic linking, retention, and filename-profile support as a secondary source for pages missing from Active911, dispatch-audio evidence, cross-checking timestamps/agencies, and continuity during provider outages. Pager Audio must not overwrite authoritative Active911 fields, create duplicate incidents for the same event, or receive feature priority over the principal CAD intake. Future decoder refinements, stacked-page handling, and transcription remain optional and should be driven by observed fallback needs.
- Add a reviewed **Link to existing incident** workflow that does not require creating a new incident. Authorized users may select one or multiple unlinked Pager Audio recordings from the review/list interface, search only incidents they are permitted to view and update, review the proposed associations, and attach every selected recording to the chosen incident in one confirmed operation. The incident detail page should list and play each linked recording independently. Prevent duplicate links, reject missing/removed/inaccessible recordings, preserve the recording's source agency and timestamp, and record actor, time, source and prior association in the audit trail. Keep the existing confirmed unlink/relink capability, including bulk-safe partial-failure feedback; linking audio must not change incident ownership, participating agencies, narrative, status or Active911-derived authoritative fields automatically.
- Optional late-project **Pager Audio transcription** module for converting TwoToneDetect/compatible-recorder MP3 files into reviewable draft text. Keep transcription provider-neutral so an authorized administrator may choose a separately operated local worker or explicitly configured cloud service. Preserve the original recording and file hash, processing status, timestamps, provider/model provenance, corrections, reviewer identity, and audit history. Transcripts must be labeled unverified until reviewed, must never silently populate or alter an incident narrative, and may be copied into an incident report only through an explicit authorized review action. The module remains optional and disabled by default; installing the core application must not require speech-recognition software, external credentials, or transmission of operational audio to a third party.
- Future optional **Ohio Fire Code reference and import** module for authorized fire-code research and future inspection workflows. Track the code edition, effective dates, official source URL, import date, revision/checksum, section hierarchy, locally adopted amendments, superseded material, and citation provenance. Provide searchable sections and controlled cross-references without silently changing an operational record when source material is updated. Imports must use legally distributable authoritative material, remain distinguishable from locally adopted requirements and agency guidance, and display that the reference library does not replace the official code, the authority having jurisdiction, or legal advice.

## Situational Awareness Dashboard progression

1. Preserve the existing `/dashboard/v3/` deployment during development and use it as the accepted visual and source-configuration reference. Do not replace or redirect it until the native module is separately installed, migrated, activated, and accepted.
2. Create a modular `situational-awareness` package with normal portal and full-screen wallboard routes, dedicated view and administration permissions, module health metadata, a responsive dark display, local and UTC clocks, dashboard selection, source-state indicators, and an explicit exit from wallboard mode.
3. Adapt the useful tile-grid, source rotation, independent refresh, full-screen viewing, image zoom, alternate-view menu, and feed concepts from HamDashboard. Preserve applicable MIT license and copyright notices and document the adapted components.
4. Replace executable `config.js` and browser-local setup as the production administration model with MySQL-backed dashboards, tiles, tile sources, menus, feeds, assignments, and source-check records. Keep harmless per-device display preferences separate from authoritative configuration.
5. Validate and normalize every configured source. Permit HTTPS by default; reject executable and local URL schemes; support an administrator-controlled domain allowlist; escape labels and descriptions; distinguish image, video, iframe, RSS, map, and external-link modes; and never deliver API credentials or private tokens to the browser.
6. Isolate third-party content with a module-specific Content Security Policy, restrictive iframe sandbox and permissions policies where compatible, and a conservative referrer policy. Respect provider embedding controls, licensing, rate limits, and terms; never proxy or strip protections merely to force a source to display.
7. Provide visible stale, blocked, unavailable, mixed-content, and provider-failure states. When embedding is prohibited, offer an attributed link to the official source in a new tab rather than leaving a broken tile.
8. Begin with a system-wide dashboard profile. Add organization, incident, and EOC-activation assignments only after the core display and administration workflow is stable and server-side authorization is verified.
9. Import a reviewed copy of the current operational source layout, then test 1080p and 4K wallboards, ordinary workstations, tablet landscape mode, click/tap/keyboard tile enlargement and return, source rotation and refresh, failed embeds, permission boundaries, configuration audit events, base-path installs, module health, and prolonged unattended display behavior.
10. Run the existing and native dashboards in parallel through hosted acceptance. Retire, archive, or redirect `/dashboard/v3/` only through a later explicit deployment decision.

## NIOSH documents and mapping continuation

The accepted Safety References and NIOSH NMAM framework establishes controlled source verification and incident linking. Continue that source-governed model for the NIOSH Pocket Guide to Chemical Hazards and future document/map use:

1. Treat the official NIOSH Pocket Guide as general industrial-hygiene reference material, not a replacement for DOT Emergency Response Guidebook guidance, local protocols, a safety officer, or medical direction.
2. Use reviewed local imports rather than depending on live CDC availability. Every imported release must retain its official source URL, retrieval date, release/version label when available, content hash, and administrative review state.
3. Normalize names, synonyms, CAS/RTECS/DOT identifiers, exposure limits, IDLH values, physical properties, incompatibilities, exposure routes, symptoms, target organs, first aid, PPE, and respirator guidance while preserving original wording and source links.
4. Add permission-controlled reference cards and appendices to the Document Library, incident documents, EOC products, and printable reports. Generated documents must show source version, retrieval date, limitations, and selected operational context.
5. Allow authorized associations with facilities, pre-plans, incidents, hazard areas, and damage assessments. Map endpoints must reuse server-side organization, classification, sharing, and visibility enforcement; sensitive chemical or facility details must never rely on client-only filtering.
6. Support offline lookup from an approved snapshot with visible provenance and stale-source warnings. Do not silently refresh or replace the field dataset during an incident.
7. Test chemical-name, synonym, CAS, and DOT searches; document citations; restricted map visibility; offline lookup; update rollback; audit history; and selected-record comparison against the official source.

Initial authoritative sources: [NIOSH Pocket Guide to Chemical Hazards](https://www.cdc.gov/niosh/npg/default.html) and its [scope and use guidance](https://www.cdc.gov/niosh/npg/pgintrod.html).

## NERIS progression

Obtain official Entity IDs, current schemas, controlled values, reporting-owner rules, state requirements, and sandbox credentials. Then implement authoritative validation, approval, submission attempts, acknowledgements, corrections, and amendments. Do not claim full NERIS compatibility until an authorized sandbox submission succeeds.

## FEMA, NIMS, and Situation Reports

1. Inventory the existing Incident, EOC, assignment, organization, facility, activity, narrative, damage-assessment, and operational-period fields against current authoritative FEMA/NIMS/ICS guidance.
2. Add configurable NIMS/ICS roles and terminology without forcing one command structure on every organization or incident size.
3. Introduce structured operational objectives, command and general staff assignments, resource-status categories, and operational-period handoff data while preserving the existing permission and audit model.
4. Build SITREP drafts from authorized incident, EOC, damage, resource, weather, mapping, and activity data. Administrators must review generated content; the system must not silently publish operational information.
5. Add approval status, version history, corrections, distribution classification, printable/PDF output, and export hooks for email, Google Chat, RSS/XML, and future authorized external systems.
6. Validate terminology, required fields, local/state reporting expectations, accessibility, record retention, and restricted-information handling with operational stakeholders before marking the workflow production-ready.

## Release hardening

Core 1.3.45 begins site-wide performance stabilization with request-local authorization, organization-scope and incident-access caching; shared module migration ledger loading; and throttled session activity writes. Core 1.3.46 moves dashboard counts and incident/map restriction filtering into indexed SQL and adds guarded operational indexes. Core 1.3.47 removes historical migration checksum hashing from ordinary navigation badges while retaining full verification for administrative workflows. Core 1.3.48 adds optional compression, bounded static-asset caching, versioned local stylesheet URLs, and CDN connection preparation. The next focused pass narrows ERG and NIOSH catalog rows, adds reference lookup indexes, and removes repeated organization queries from Guides and Procedures. Continue with hosted timing baselines and slow external-source isolation.

### Progressive county GIS snapshots — implementation pending hosted acceptance

Mapping 1.5.1-alpha adds a fixed county layer catalog, throttled resumable host-side imports, manual/quarterly/semiannual refresh, review comparisons, explicit approval, rollback, protected GeoJSON download, and an optional approved map overlay. Mapping 1.8.0-alpha locally replaces the original whole-snapshot preview cap with indexed viewport queries limited to 1,500 visible features and 5 MiB per request, automatic reload after map movement, and a 500-feature administrative index backfill for existing snapshots. Mapping 1.9.0-alpha adds guarded permanent cleanup of obsolete snapshots while protecting active and rollback data. Sources, scheduled downloads, and map overlay selection default off; reuse permission must be recorded. See `docs/GIS-SNAPSHOT-IMPORTER.md` and `docs/VIEWPORT-GIS-OVERLAYS.md`. Next phases: hosted performance acceptance, reviewed additional attributes/layers, and separate device-offline/basemap planning. No hosted bulk import or live viewport acceptance claimed.

Complete security, permission, session, upload, scheduled-job, backup/restore, retention, clean-install, upgrade, and extended offline acceptance testing. Produce verified clean-install and upgrade archives with checksums and provider-neutral deployment documentation.
