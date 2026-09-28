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
- **County GIS:** verify bulk snapshot imports, viewport loading, performance, rollback, and hosted operating limits.
- **Active911/CAD:** offline routing, review, deduplication, and normalized adapter milestones accepted. Live provider integration is not enabled or accepted; it requires an authoritative contract and approved test environment.
- **Browser updater:** local validation foundation exists; safe staging, preview, backup/recovery, and installation remain unfinished.
- **Release readiness:** broader role/access, restore, retention, offline, mobile, performance, and clean-install/upgrade exercises remain. Accepted modules do not imply every permutation has been tested.
- **Drop-in installation:** keep the shared-host root layout, build an allowlisted release ZIP with checksum, and redesign first-run setup so Core is installed first and each trusted module/plugin can be selected, deferred, or reported unavailable. External integrations and scheduled jobs remain disabled by default.
- **Damage Assessment street sheets:** add an incident-scoped, permission-controlled export that groups up to five assessments per Individual Assistance Street Sheet and can create a corresponding Google Sheet. Include a separately captured jurisdiction field for city or township. Approved GIS boundary layers may suggest the jurisdiction from a captured coordinate, with visible source/version and assessor confirmation or override. Map only captured or confirmed values; expose unavailable structure, occupancy, water-depth, insurance, and local-preliminary-determination fields for review rather than guessing them.

## Recommended next sequence

1. **Close verification gaps:** confirm the final Core 1.3.55 changelog migration, reconcile older pending notes, then run the outstanding Home/Situational Awareness checks. Fix findings before adding another large feature.
2. **Continue operational integration:** choose a focused slice, such as referencing OHGO events on incidents or improving reviewed cross-module information flow. Preserve ownership, source history, and explicit review.
3. **Advance CAD when prerequisites are available:** prepare provider-backed acceptance after the approved contract/test path exists. Keep live traffic disabled meanwhile.
4. **Harden for routine field use:** GIS scale checks, restore/recovery, deployment/updater safety, permissions, and longer mobile/offline exercises.
5. **Make deployment repeatable:** build and accept the drop-in installation package and installer capability-selection flow described in [Drop-in installation design](DROP-IN-INSTALLATION-DESIGN.md).

This is a proposed order, not a new implementation authorization. Items 1 and 4 can proceed while external CAD prerequisites are unavailable.

## Later in the project

- Selectable themes under **Site & Agency Admin**, optional site/agency logos, and previews before selection. Every theme must work well on phones/tablets; touch, navigation, forms, tables, maps, readability, and contrast are acceptance requirements.
- Additional notifications, public-information polish, reports, contacts, NIOSH/document/map integration, and route-impact planning.
- Damage Assessment Street Sheet output from the supplied Individual Assistance template: field mapping, reviewable omissions, printable five-record pages, and an authorized Google Sheets destination with a durable export/audit record.
- NERIS submission only after authoritative schemas, reporting rules, credentials, and successful authorized sandbox testing.
- Optional licensing/activation, Cloudflare/IP/country controls, and audio transcription through separately designed and approved workflows.

**Outside this project:** Inventory Management, Building Inspections, and Rig Checks belong to a separate project.
