# EMA Operations Hub project intent

## Purpose

EMA Operations Hub is intended to become a broad, practical EOC-style dashboard for emergency-management and public-safety coordination across local, county, regional, tribal, territorial, state, provincial, and other authorized jurisdictions. The platform should bring related work into one controlled environment for operations, monitoring, planning, coordination, documentation, situational awareness, exercises, planned events, incident response, recovery, and similar activities.

The system is not represented as an official platform of any government, emergency-management authority, or standards body. Optional jurisdiction-specific integrations, reference material, terminology, and acceptance exercises do not imply ownership, approval, endorsement, certification, or regulatory authority. Core ownership, access, workflow, mapping, reporting, and organization structures must remain jurisdiction-neutral.

## Affordability, expansion and integration

Ops Hub is intended to provide a lower-cost alternative to commercially available emergency-management and public-safety solutions, including ESO, Emergency Networking / Tyler, WebEOC and Station Boss, for the workflows each installation needs. This is a project goal, not a claim of equivalent features, certifications, support or proven cost savings. Cost should be assessed across hosting, setup, maintenance, integrations, training and support as well as software fees.

The platform should remain flexible enough to expand through optional modules and integrate with other applications using documented interfaces, supported APIs and portable import/export formats. Agencies should be able to adopt useful capabilities incrementally, connect existing tools and retain access to their data. Expansion should preserve agency ownership, permissions, source history and clear responsibility for synchronized records.

## Operating model

The platform should work as a catch-all operational hub while preserving clear boundaries between records, organizations, authorities, and external systems. It should support:

- Local agencies, county departments, emergency management, fire, EMS, law enforcement, public works, utilities, healthcare, volunteer organizations, private partners, regional participants, state partners, and federal partners when authorized.
- Daily monitoring, incident escalation, EOC activations, operational periods, assignments, resource and facility awareness, damage assessment, communications monitoring, planning products, controlled documents, mapping, reporting, exercises, and planned-event operations.
- Organization-owned records, explicit sharing, participating-organization access, classification, facility visibility, role-based permissions, audit history, and recoverable lifecycle controls.
- Intermittent-connectivity and shared-hosting environments without making cloud availability, a single mapping provider, or one external integration a condition of basic operations.

## Design principles

**Required reporting goal: NERIS compliance.** Future incident, workflow, and data-model design must follow the applicable authoritative NERIS structure, controlled values, field relationships, and validation requirements. Build toward verified reporting compliance through agency review, authorized integration, and production acceptance. Preserve source dispatch information and local operational labels separately from final reporting classifications, and continue supporting agencies and events outside NERIS reporting scope. Current readiness remains distinct from achieved compliance; see [NERIS compatibility architecture](NERIS-COMPATIBILITY.md).

1. **Jurisdiction-neutral core.** Core terminology, workflows, identity, access, mapping, and data structures must work without assuming a particular state, province, county, or country. Regional providers and regulatory references belong in optional modules or configurable integrations.
2. **One operational picture, bounded authority.** The dashboard may aggregate many operational domains, but access must be enforced by the server according to organization membership, incident sharing, classification, role, facility visibility, and record ownership.
3. **Modular breadth.** New operational capabilities should normally be isolated as modules or controlled integrations so the core remains maintainable and installations can enable only what they need.
4. **Authoritative-source discipline.** NIOSH, NERIS, CAD, Active911, GIS, weather, communications, and other external information must retain source, retrieval time, version, ownership, and limitations. The hub must not claim compliance, submission, endorsement, or authority that has not been verified.
5. **Operational continuity.** Critical workflows should degrade safely during internet or provider outages. Approved local snapshots, explicit stale-data warnings, durable queues, idempotency, and recovery procedures are preferred over silent failure.
6. **Human accountability.** Automation may collect, correlate, summarize, and prepare information, but consequential approvals, verified classifications, submissions, and corrections remain attributable to authorized users.
7. **Privacy and minimum necessary data.** Sensitive operational, facility, personnel, medical, and location information should be collected only when required, protected throughout its lifecycle, and excluded from public or client-only access controls.
8. **Traceable change.** Material actions, external imports, document revisions, lifecycle changes, permission changes, and integration decisions should be auditable and recoverable where practical.

9. **Affordable adoption.** Favor practical hosting requirements, reusable shared services and optional capabilities so smaller agencies can adopt the platform and grow without unnecessary cost or complexity.
10. **Extensible and interoperable.** Keep module boundaries and integration contracts clear; support documented APIs and portable data exchange so the hub can expand and work with other applications.

## Product boundary

The hub may coordinate information from many systems, but it should not silently replace authoritative CAD, records-management, medical, financial, GIS, state-reporting, or federal-reporting systems. Integrations should make ownership and synchronization direction explicit. When authoritative specifications, credentials, licensing, or approval are unavailable, the feature must remain clearly marked as local planning or readiness support.

## Success measure

The project succeeds when authorized users in a configured jurisdiction can open one secure dashboard and understand what is happening, what is planned, who is involved, what resources and hazards matter, which records require action, and what must be communicated or documented—while every participating organization retains appropriate control over its data and responsibilities.

Success also includes affordable adoption and sustainable operation, with the ability to add capabilities and connect other applications as agency needs grow.
