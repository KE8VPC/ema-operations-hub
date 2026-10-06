# EMA Operations Hub — progress and next steps

Updated September 26, 2026. Core checkpoint: **1.3.55**. This is the short working overview; [the detailed roadmap](ROADMAP.md) retains history and acceptance limits. Newer accepted milestones supersede older planned entries. Progress is described by capability, not an artificial overall percentage.

## Completed and accepted foundations

| Area | Progress |
| --- | --- |
| Incidents and EOC | Operational records, activity, objectives, resources, staffing, handoffs, and formal status workflows established. |
| SITREP | Latest accepted milestone: linked damage, closures, weather, controlled review/approval, revision history, and incident-reference access filtering. |
| Maps | Focused maps, agency workspaces, drawing, controlled sharing, source references/imports, weather/traffic context, and local closure workflows accepted. |
| Damage Assessment | Stable online/offline field workflow with evidence, review, recovery, printing, and export boundaries. |
| Document Library | Controlled documents, revisions, approvals, and agreement lifecycle management accepted. |
| Reports | Accepted incident/response-time and agency/unit activity reporting foundation, charts, printing, and CSV. Further report types remain planned. |
| Accounts and email | Organization/role access and accepted SMTP, invitations, recovery, verification, preferences, and queue foundation. |
| Pager Audio | Stable fallback recording/import/playback workflow; additional decoding and transcription are later enhancements. |
| Navigation | Nested Agreements and Agency Maps tiles, search-first library, and direct NIOSH/weather/damage links verified on host. |

## Built, but more work or verification remains

- **Situational Awareness / Home:** finish hosted checks of incident summaries, dashboard profiles, refresh/stale-display preferences, and condensed Home. Older pending notes need reconciliation with the deployed behavior.
- **Agency situational dashboards:** let an authorized agency create and manage dashboards owned by that agency, while Site Administrators can create shared dashboards and assign permitted agencies. Preserve ownership, explicit sharing/revocation, source-level permissions, mobile layouts, and a clear distinction between agency-owned and site-shared dashboards.
- **Weather monitoring-area selector:** hosted verification completed for the Ohio county and forecast-zone catalogs and adding selected areas. Later, add the remaining states and territories, then filter the county and forecast-zone choices to the currently selected state or territory. Retain the actual codes as configuration data and show the human-readable place/zone label alongside each code.
- **County GIS:** verify bulk snapshot imports, viewport loading, performance, rollback, and hosted operating limits.
- **Map import review and labels:** redesign GIS-service and KML/GeoJSON import previews so an administrator can inspect candidate fields, choose the map label and optional secondary label, preview the resulting feature cards, and confirm the choices before the imported snapshot is published. During review, allow an administrator to add a missing value for an imported feature when the source fields do not contain it; retain the original source fields, the reviewer-supplied value, and the chosen label mapping as provenance. Do not silently use opaque provider field names or overwrite the source value.
- **Contextual help and how-to guides:** add a page-level Help link to settings and operational workflow screens. Each guide should explain the controls on that page, safe defaults, required permissions, data ownership/scope, what saving or running an action does, and the next practical step. Keep the link close to the page heading and make guides usable on phones.
- **User notification settings:** the opt-in controls and queue-backed event producers for incident creation, pager-audio detection, failed sign-ins, and incident sharing are built. Confirm hosted delivery and role/scope behavior before acceptance. Later add EOC, weather, and reminder events.
- **Site Administrator messages to agencies:** add an auditable, queue-backed administrator message tool for selected agencies. It needs subject/body composition, recipient-count preview, active verified membership filtering, per-user eligibility/opt-out handling, delivery results, and no attachments or unrestricted external recipient lists in the first version.
- **Agency Administrator group email:** let an authorized agency administrator send queued, auditable messages to selected or all eligible members of their own agency. Enforce agency scope on recipient previews, delivery, and message history; exclude external and cross-agency addresses; respect opt-outs for nonessential notices; and reuse the Site Administrator delivery foundation.
- **Mobile two-factor sign-in recovery:** when valid credentials lead to the two-factor challenge, provide a clear mobile-friendly way to cancel that pending sign-in and return to the standard login screen. Clearing the pending two-factor session must let the user choose different account credentials without waiting for the original challenge to expire.
- **Shared-dispatch agency opt-out:** let an agency administrator decide whether another agency's shared-dispatch connection may create an event or incident owned by that agency. Default to no cross-agency creation until the agency explicitly opts in; allow review-only routing proposals, show the connection and rule that requested the creation, enforce the choice server-side for automatic and manual paths, retain audit history, and let System Administrators assist without silently bypassing the agency choice.
- **Active911/CAD:** offline routing, review, deduplication, and normalized adapter milestones accepted. Read-only OAuth alert ingestion is now being exercised with authorized agency credentials; retain review-only intake and complete hosted provider acceptance before treating it as operational.
- **Pager Audio / incident time alignment:** the new-record path preserves the original recorder filename time and timezone alongside the application-local operational time used for matching and incident creation. Complete a real hosted example across the recorder, import queue, and resulting incident before treating the correction as accepted; historical records remain unchanged because their source timezone was not captured.
- **Browser updater:** local validation foundation exists; safe staging, preview, backup/recovery, and installation remain unfinished.
- **Release readiness:** broader role/access, restore, retention, offline, mobile, performance, and clean-install/upgrade exercises remain. Accepted modules do not imply every permutation has been tested.
- **Drop-in installation:** keep the shared-host root layout, build an allowlisted release ZIP with checksum, and redesign first-run setup so Core is installed first and each trusted module/plugin can be selected, deferred, or reported unavailable. External integrations and scheduled jobs remain disabled by default.
- **Damage Assessment street sheets:** add an incident-scoped, permission-controlled export that groups up to five assessments per Individual Assistance Street Sheet and can create a corresponding Google Sheet. Include a separately captured jurisdiction field for city or township. Approved GIS boundary layers may suggest the jurisdiction from a captured coordinate, with visible source/version and assessor confirmation or override. Map only captured or confirmed values; expose unavailable structure, occupancy, water-depth, insurance, and local-preliminary-determination fields for review rather than guessing them.
- **Agency Google connection:** replace the routine per-agency client-ID, secret, and refresh-token form with an Agency Administrator **Connect Google account** flow. A Site Administrator configures the shared Hub OAuth application once; each agency administrator signs in, authorizes the agency destination, and chooses or creates its own Drive folder. Store the agency connection encrypted, keep connection health and disconnect controls, use the narrowest practical Google Drive/Sheets permissions, and retain manual credentials only as an advanced IT-managed option.
- **Agency administration:** create a clearly scoped Agency Administration area for authorized agency administrators. It should allow editing their agency details and controlled branding, administering that agency’s maps, Active911 connection/routing settings, Document Library content, and future agency-specific settings without exposing global site configuration, other agencies’ records, provider credentials, or scheduled-job control. Each administration area needs its own permission, organization membership/scope checks, audit trail, and explicit System Administrator override. Surface direct **NIOSH** and **ERG** reference links in the main navigation when the corresponding module and permission are available.

## Recommended next sequence

1. **Close verification gaps:** confirm the final Core 1.3.55 changelog migration, reconcile older pending notes, then run the outstanding Home/Situational Awareness checks. Fix findings before adding another large feature.
2. **Continue operational integration:** choose a focused slice, such as referencing OHGO events on incidents or improving reviewed cross-module information flow. Preserve ownership, source history, and explicit review.
3. **Advance CAD when prerequisites are available:** prepare provider-backed acceptance after the approved contract/test path exists. Keep live traffic disabled meanwhile.
4. **Harden for routine field use:** GIS scale checks, restore/recovery, deployment/updater safety, permissions, and longer mobile/offline exercises.
5. **Make deployment repeatable:** build and accept the drop-in installation package and installer capability-selection flow described in [Drop-in installation design](DROP-IN-INSTALLATION-DESIGN.md).

This is a proposed order, not a new implementation authorization. Items 1 and 4 can proceed while external CAD prerequisites are unavailable.

## Later in the project

- **Themes and branding — ready for hosted testing (2026-10-06):** Classic Blue, Slate & Teal, Field Green, High Contrast, Midnight, Modern Indigo and Crimson; left/top navigation; Site Admin defaults and agency overrides; sample previews at phone/tablet/desktop widths; optional site logo and existing agency logo upload. Signed-in members use their primary agency settings; Site Administrators also follow their primary agency appearance. Hosted theme saving was verified; broader mobile acceptance remains pending. Hosted saves, logo upload and real mobile workflows remain acceptance requirements.
- Additional notifications, public-information polish, reports, contacts, NIOSH/document/map integration, and route-impact planning.
- Damage Assessment Street Sheet output from the supplied Individual Assistance template: field mapping, reviewable omissions, printable five-record pages, and an authorized Google Sheets destination with a durable export/audit record.
- NERIS submission only after authoritative schemas, reporting rules, credentials, and successful authorized sandbox testing.
- Optional licensing/activation, Cloudflare/IP/country controls, and audio transcription through separately designed and approved workflows.

**Outside this project:** Inventory Management, Building Inspections, and Rig Checks belong to a separate project.
