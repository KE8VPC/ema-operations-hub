# Operations Hub — progress and next steps

Updated October 8, 2026. This is the condensed working roadmap. The [detailed roadmap](ROADMAP.md) retains the full backlog and history. Built features may still need hosted or live-data testing.

## Current progress

| Area | Current status |
| --- | --- |
| Core operations | Incidents, EOC coordination, agency access, documents, agreements, reports and field damage assessments are established. |
| Bootstrap and print footer | Bootstrap 5.3.8 installed and operator confirmed. Standard print footer confirmed; dates and times remain. |
| Expanded SITREP | Built. Site Admin create/revise/review/approve and agency create/revise/print checks passed on the host. Cross-agency access was denied correctly. Operator confirmed print layout is acceptable. |
| Active911 | Read-only intake, routing and keyword classification built. Waiting for more live calls to finish keyword acceptance. Devices/responses need additional authorized API access. |
| GIS imports | Discovery and backups confirmed by operator. County imports and large-layer acceptance remain in progress. |
| Visual map review | GIS label editing and staged KML/GeoJSON map review built. GIS parcel labels and KML/GeoJSON label/missing-data approval and saved-result checks confirmed by operator. |
| Themes | Seven themes, site defaults, agency overrides and branding built. Theme saving confirmed; broader mobile testing remains. |
| NERIS incident foundation | Built: official versioned type selectors, up to three final types/primary, agency reporting identifiers and local snapshot provenance. Agency-reviewed local-label suggestions also built. Hosted Site Admin/EMA draft saves, primary selection, suggestion isolation and cross-agency denial passed; enrolled-entity/identifier and full submission checks remain. Complete reporting compliance/submission is later work. |
| NERIS readiness checklist | Built: confirmed call times/timezone/run number, saved-draft next steps and applicable module prompts. Hosted Site Admin/EMA save/reopen, rejected-save preservation and agency isolation passed after migration 085. |
| NERIS reporting location | Core update 088 uploaded and migrated per operator. Separate incident and dispatch location review, structured addresses/cross streets, township detail and coordinate pairs are built. Full hosted verification remains deferred until NERIS is complete. |
| NERIS core fire details | Built in Core update 089: water supply, investigation, suppression tools and separate structure/outside origin details, with retained drafts and agency review. Uploaded and migrated by the operator. |
| NERIS units, actions and aid | Agency-owned reporting drafts and separate per-unit pages are prepared in Core update 087. Each unit has its own dispatch times, staffing, task, actions and notes; agency actions and aid stay at agency level. Legacy unit entries are copied only by an explicit action and existing summaries are not assigned to units. Uploaded and migrated per operator; hosted acceptance remains deferred. No provider device/response calls or external submission. |
| About page | Updated for current capabilities, project intent, credits, Bootstrap 5.3.8 and the planned NERIS requirement. Refresh during release preparation and when capabilities change. |

## Next checks

NERIS verification is deferred by the operator until the reporting implementation is complete. The fictional Site Admin draft's ownership, unit confirmation/actions and local location were saved and checked in Chrome. Official reporting identity/enrollment and a passing reporting snapshot remain pending; validation rules have not been bypassed.

1. NERIS Core updates through 099 are uploaded and migrated per operator. Core 100 combines remaining optional fields, reporting rules and local report-package preparation into one upload. Next: install Core 100, then the deferred hosted agency/site verification. Provider onboarding and submission acceptance follow separately.
2. Continue county GIS scale testing for any layers still importing. Parcel approval/map/backup and file-import review checks are complete per operator.
3. Resume Active911 keyword acceptance when suitable live calls arrive. Device/response work still requires additional authorized access.

## Next development priorities

- **Field and mobile reliability:** broader phone/tablet workflows, recovery, restore, permissions and performance checks.
- **Repeatable deployment:** finish clean-install and upgrade acceptance, module selection during setup, safe update staging and recovery.
- **NERIS structure and compliance:** extend the built type/identity foundation with required/conditional reporting information and agency approval, then validate authorized sandbox and production submissions. Compliance is a future required outcome, not a current claim. See [NERIS research](NERIS-INCIDENT-TYPE-RESEARCH.md).

## Later work

- **River gauge data module:** USGS/manual reports and saved-reading graphs built; hosted acceptance pending. Agency gauges, official station-number lookup, cached water levels/streamflow, scheduled checks, separate manual observations and 24-hour/72-hour/7-day charts. Geographic discovery, historical backfill, maps and notifications remain planned. See [installation and acceptance](RIVER-GAUGES-FIRST-UPDATE.md), [graph update](RIVER-GAUGE-GRAPHS-UPDATE.md) and [USGS research](USGS-WATER-DATA-RESEARCH.md).
- **ePCR module:** initial agency-scoped non-clinical response draft pages built: run number, unit, times, outcome and external report reference; list, create, detail, edit and delete. Module migration required; hosted acceptance pending. Clinical patient-care records, signatures, reporting standards and authorized provider submission remain planned. No clinical reporting compliance is claimed.

- **OpenWhispr pager-audio transcription:** evaluate OpenWhispr for turning audio pages into reviewable transcripts and suggested incident information. Confirm integration, deployment and licensing options first; preserve original audio and timestamps, agency access and reviewer corrections. Optional and disabled by default; reviewed suggestions must not silently replace CAD facts or create duplicate incidents.

- Research OpenFEMA datasets and API access: useful Ohio/county datasets, access requirements, filtering, pagination, usage limits, caching and possible Hub integrations.

- Road closures: **Automatically expire closure** on by default, with **Use expected reopening time** to use the entered estimate. Remove expired closures from active maps and withdraw public notices while retaining history; no expiration is scheduled without a time, and users can turn automatic expiration off.
- Site Administrator messages to agencies and Agency Administrator group email, using scoped recipients and the existing delivery queue.
- Site Administrator email announcements to all site users for system updates, planned outages, maintenance and other service notices.
- Agency opt-out from incident creation through another agency's shared dispatch account.
- Remaining weather states/territories and state-filtered county/zone choices.
- Ohio EOP reviews, preparedness/reporting checklists and sourced suggested next steps.
- MARPLOT/CAMEO mapping research, additional reports/integrations and broader notifications.
- Site-wide help maintenance and plain-English guidance as workflows change.

Inventory Management, Building Inspections and Rig Checks remain outside this project. Detailed plans and older acceptance notes remain in the full roadmap; this summary supersedes stale progress descriptions there without deleting their history.

NERIS protection details: Core update 090 uploaded and migrated by the operator; hosted verification remains deferred. See [Alarm and suppression guide](NERIS-PROTECTION-DETAILS.md).

NERIS medical response: Core update 091 uploaded and migrated by the operator, with care evaluation, patient status, transport outcome and patient-care report reference. Full hosted verification remains deferred.

NERIS hazardous-situation details: Core update 092 uploaded and migrated by the operator; evacuation count, outcome, optional materials and release facts. Full hosted verification remains deferred.

NERIS local review: Core update 093 uploaded and migrated by the operator. Request, return, local review and reopen are tied to a current snapshot. The [coverage audit](NERIS-COVERAGE-AUDIT.md) identifies remaining structured base, casualty/rescue, exposure, hazard and mapping work.

NERIS incident-base facts: Core update 094 uploaded and migrated by the operator. Agency incident number, people present, animals rescued, displacement causes/counts and narratives. Full hosted verification remains deferred.

NERIS casualty and rescue entries: Core update 095 uploaded and migrated by the operator. One entry per person, conditional firefighter/rescue facts and explicit no-entry review. Full hosted verification remains deferred.

NERIS exposure entries: Core update 096 uploaded and migrated by the operator. Separate affected locations, internal/external details, damage, displacement and optional location use. Full hosted verification remains deferred.

NERIS additional hazards: Core update 097 uploaded and migrated by the operator. Electrical/stored-energy equipment, power generation, CSST gas tubing and medical oxygen decisions. Full hosted verification remains deferred.

NERIS primary location use: Core update 098 uploaded and migrated by the operator. Primary/secondary use, vacancy and intended-use facts, plus reviewed WGS84 point preparation. Full hosted verification remains deferred.

NERIS unit medical and transport: Core update 099 uploaded and migrated by the operator. Per-unit destinations, transport mode and reviewed timelines preserve existing unit actions. Full hosted verification remains deferred.

NERIS mapping and preparation: mapping updates and structural checking uploaded by the operator. Core update 100 installed and Site Administrator save/download/outdated-package paths verified in Chrome: optional dispatch codes/comments, non-fire-agency aid, operational times, alternate addresses/attributes, boundary files, unit staging/points, local reporting rules and immutable JSON packages. Local automated checks passed; hosted verification and authorized provider submission remain pending.

NERIS suggestion provenance fix uploaded and verified in Chrome: local review metadata is excluded from official incident-type fields. Agency-only, complete locally-ready and provider acceptance remain pending.


### Next: preconfigured fresh testing installation

After core/module cleanup acceptance, build an administrative configuration backup and restore workflow, then commit/push and generate one fresh-install package. Preserve selected site settings, agencies, agency Active911 connections/call rules/sharing settings and other administrative configuration. Exclude imported incidents, CAD call history and pager-audio operational records. Protect credential backups and make restore agency-aware, versioned and reviewable. Keep external polling and delivery off until explicitly enabled after restore. Verify the backup before replacing or removing hosted files/data. Use a preconfigured fresh installation for the next test cycle.


### Planned Weather expansion

Rename Weather and Alerts to Weather, consolidate existing USGS/manual river gauges, and add CoCoRaHS rainfall/snow observations. Confirm supported external access first, with previewed export-file import as a fallback. Preserve agency scope, existing data, permissions and disabled-job behavior. See [Weather / CoCoRaHS research](WEATHER-COCORAHS-RESEARCH.md). Research saved October 9, 2026; implementation pending.

Weather navigation and CoCoRaHS placeholder built October 9, 2026. Alerts, river gauges and CoCoRaHS are grouped under Weather with permission-aware links. River Gauges is retained as a dependent optional component; automatic CoCoRaHS ingestion remains planned. Local grouping, dependency, scheduler and river regression checks passed; hosted acceptance pending.

ePCR initial non-clinical response draft pages built October 9, 2026: scoped list, create, detail, edit and delete; module migration required. Clinical charting remains planned. ePCR, River Gauges and CoCoRaHS Home cards removed; navigation retained. Hosted acceptance pending.


### Planned river-level incidents and situation reports

User clarification, October 9, 2026: Weather river monitoring must support agency-configured alert levels that can generate incident records, support situation reports and retain historical data. Planning only; not implemented.

- Configure levels per gauge, with explicit units and measurement reference, responsible agency, trigger direction and notification/incident behavior. Local thresholds must be identified separately from official provider flood categories.
- Detect threshold crossings from eligible observations. Preserve observed time, received time, source, quality, value, units and the threshold configuration used. Handle missing, stale and corrected readings explicitly.
- Create or update an agency-owned river event incident according to the configured policy. Prevent repeated polling or sustained high water from creating duplicate incidents; use recovery thresholds and explicit reopening rules. Sharing follows agency permissions.
- Allow operators to review incidents and create situation reports with gauge location, current level, trend, crossed thresholds, impacts and actions. Keep approval workflows intact and distinguish measured conditions from forecasts.
- Retain gauge observations, threshold revisions, event transitions, incident references and immutable readings cited by approved situation reports. Changes to settings or later provider corrections must not silently rewrite previously issued reports.
- Decide automatic versus operator-confirmed incident creation, incident grouping across gauges, retention periods and notification behavior during implementation.

River ingestion update built October 9, 2026: agency-scoped individual USGS refresh, shared transactional reading storage, separate new/corrected/unchanged/skipped counts, bounded provider responses and per-gauge concurrency/cooldown. Threshold incidents and immutable SITREP snapshots remain planned. Hosted acceptance pending.

River source separation clarified October 9, 2026: USGS gauges are import-only; local gauges without a USGS identifier accept manual readings. UI and server-side enforcement implemented. Existing observations retained. Hosted acceptance pending.

River graph filter alignment fixed in source for the next update: labels and controls use a responsive grid; date helper text sits below the control row. Packaging deferred as requested.
