# OPSHUB — condensed progress and roadmap

Updated October 10, 2026. This is the current short roadmap. Historical implementation notes and the larger backlog remain in [ROADMAP.md](ROADMAP.md) and the individual feature guides. Built and uploaded do not necessarily mean fully accepted on the host.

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

1. **Large GIS layer performance:** measure viewport query time, returned geometry size and browser rendering for parcels, floodplain and watersheds. Optimize the measured bottleneck while preserving original geometries, labels and permissions. Alternative snapshot storage is an investigation, not an approved rewrite.
2. **Release-candidate readiness:** focused mobile, two-factor recovery, agency access, module-off behavior, backup/restore and upgrade checks. Complete efficient PHP/MySQL/shared-hosting regression work; fix measured problems.
3. **NERIS completion and acceptance:** finish agency/unit reporting validation and authorized reporting-provider integration; verify schema/version mapping and submission lifecycle before claiming compliance.

## Later / blocked work

- **Utility outage feeds and optional SitRep dashboard tile:** earmarked October 12, 2026. AES Ohio XML and Midwest/Pioneer county JSON verified in a separate live sample. Plan 15-minute collection, partial-coverage totals and stale/unknown states; AEP/Mid-Ohio adapters and municipal coverage remain investigation. See [source registry and tile plan](UTILITY-OUTAGE-INTEGRATION-PLAN.md). OPSHUB implementation has not started.
- Active911 devices/responses and run-time ingestion after authorized access is available; continue live keyword acceptance meanwhile.
- CoCoRaHS weather ingestion; expanded state/territory county and zone selectors.
- Site-to-agency and agency-to-member email, maintenance/status banner and shared-dispatch opt-out.
- Installation profiles: IT administration, multi-agency and single-agency preconfiguration without invented credentials or automatic external actions.
- Standalone river gauges using SQLite/local execution; retain OPSHUB module support. Not built.
- Optional reviewed audio transcription, OpenFEMA data research and MARPLOT/CAMEO mapping integration.
- Ohio EOP/reporting guidance and sourced suggested next steps; ongoing plain-English help and About maintenance.

Cost principle: no approved development budget. Prioritize low-cost/open-source solutions, efficient PHP/MySQL, shared-hosting compatibility and existing functionality. Inventory Management, Building Inspections and Rig Checks remain outside the current scope.
