# EMA Operations Hub roadmap

## Current baseline

- Core 1.3.7 organization directory and structured incident participation released after hosted migration and acceptance over the accepted 1.3.6 baseline.
- Core 1.3.6 delegated organization user administration accepted on the hosted installation over the accepted 1.3.5 baseline.
- Core 1.3.5 incident media and printable-photo update accepted on the hosted environment on 2026-08-30.
- Grouped Role Permissions 1.3.4c accepted on the hosted environment on 2026-08-30.
- Safety References and NIOSH NMAM 1.0.0-beta framework installed and acceptance-tested on the hosted environment; no unverified method records are preloaded.
- Pager Audio operational through manual scanning and live observation.
- Damage Assessment and Field Operations 1.1.0-beta accepted on the hosted environment on 2026-08-30, including mobile GPS normalization, repeated multi-photo offline capture and reconnect synchronization, address-based display names, recoverable deletion/restoration, and configurable device authorization with renewal.
- Damage Assessment and Field Operations 1.2.0-beta installed and interface-verified on the hosted environment on 2026-08-30, with zero pending migrations and healthy status.
- Damage Assessment and Field Operations 1.4.0-beta GPS/EXIF provenance update accepted on the hosted environment on 2026-08-30.
- Local NERIS report-readiness foundation implemented; official submission remains gated on authoritative specifications, enrollment, and sandbox access.

## Near term

1. Continue monitoring delegated organization administration with real operational roles.
2. Add reviewed Safety References records or offline documents only through an approved curation workflow.
3. Continue Pager Audio live testing and enable scheduled execution when operational behavior is accepted.
4. Implement an authorized Active911 or CAD intake and incident-linking workflow.
5. Design the FEMA/NIMS-aligned incident, EOC, operational-period, and SITREP foundation against authoritative guidance.

## Mapping plan

1. Operational Mapping 1.0.1-beta accepted: authenticated facility markers, server-enforced visibility, OpenFreeMap vector maps, selectable styles, and provider-neutral continuity fallback.
2. Add authorized incident, EOC, shelter, staging, hazard, and participating-agency layers.
3. Add Damage Assessment markers, severity, review status, clustering, photos, and offline coordinate capture.
4. Add historical activity reports and heat maps after enough reliable operational data exists.
5. Add regional mutual-aid facilities, hospitals, utilities, specialized resources, and out-of-county assets.
6. Integrate inventory and apparatus availability after those modules are implemented.
7. Add configurable GIS layers and offline/local map services after provider, licensing, privacy, and continuity requirements are defined.

All map-data endpoints must enforce organization membership, record sharing, incident classification, and facility visibility on the server. OpenFreeMap is the sole basemap source for the current beta and MapLibre is the client renderer; geocoding remains disabled and future provider changes require a new licensing and privacy review.

## Planned modules and integrations

- FEMA/NIMS-aligned incident and EOC workflows, including configurable ICS terminology, organizational assignments, operational periods, objectives, resource-status concepts, and role-aware access. Treat alignment as an implementation target; do not claim FEMA certification or formal compliance without an authoritative review.
- Situation Report (SITREP) functionality with configurable reporting periods, incident/EOC linkage, executive summary, current situation, impacts, actions completed, planned actions, resource status, unmet needs, weather and map references, approvals, revision history, printable/PDF output, and controlled distribution/export.
- Google Chat webhooks, outbound RSS/XML, external RSS sidebar, email, and SMS.
- Contacts and operational Rolodex.
- Document Library.
- Inventory Management.
- Apparatus and monthly Rig Checks.
- Building Inspections and Pre-Plans.
- Expanded Incident and EOC operations.
- Incident analytics, activity heat maps, and graphical reports.
- Unit deployment, hours, and payroll-support exports.
- Cost recovery and controlled financial-record support.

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

Complete security, permission, session, upload, scheduled-job, backup/restore, retention, clean-install, upgrade, and extended offline acceptance testing. Produce verified clean-install and upgrade archives with checksums and provider-neutral deployment documentation.
