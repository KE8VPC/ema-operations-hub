# NERIS compatibility architecture

## Current claim

**Governing target added October 7, 2026:** NERIS compliance is a required future project outcome. Use the authoritative NERIS structure to guide incident data, workflows, field relationships, controlled classifications, and related module design. Preserve original dispatch information, local operational call types, and confirmed NERIS classifications separately, with agency review, provenance, and schema versions. Keep organizations and events outside NERIS reporting scope supported.

Progress through official catalogs and plain-English selectors, schema-aligned data and conditional fields, complete payload validation, enrolled sandbox lifecycle testing, then authorized production acceptance. Verify provider onboarding/conformance requirements and applicable state reporting rules before claiming compliance. Sandbox success alone is an integration gate, not proof of complete production compliance. See [incident-type research](NERIS-INCIDENT-TYPE-RESEARCH.md). This target does not change the current readiness claim below.

Version 1.3.3 provides a **Level 1 NERIS-readiness foundation**. Version 1.3.4 adds a **Level 2 local reporting workflow foundation**: reportability, reporting ownership, version-labelled working fields, local completeness checks, and immutable non-submittable snapshots.

Core update 100 adds canonical report preparation, offline structural checking against the pinned official 1.5.1 reference, local reporting-rule checks and immutable packages with explicit blockers. Optional dispatch, non-fire aid, operational times, address aliases/attributes and geometry entry are available. Local automated checks do not establish provider conformance. The report remains non-submittable until the separate hosted verification and authorized provider lifecycle work is accepted.

It does not authenticate to the NERIS API, transmit information, reconcile receipts or establish production compatibility. Product pages must not describe the Hub as NERIS certified, approved, compliant or production-integrated.

Official references:

- USFA NERIS overview and transition: https://www.usfa.fema.gov/nfirs/neris/
- Data and Entity ID FAQ: https://www.usfa.fema.gov/nfirs/neris/faq/data/
- CAD/RMS integration FAQ: https://www.usfa.fema.gov/nfirs/neris/faq/integrations/

## Domain boundary

An internal organization is the broad accountable party used for membership, incident ownership, participation, mutual aid, and access control. Only eligible enrolled organizations receive a NERIS reporting identity. EMA, CERT, EMS-only, utility, railroad, towing, private, nonprofit, and other assisting organizations remain valid participants without being forced into the NERIS entity model.

A state-issued Fire Department Identification Number is stored separately from the national NERIS Entity ID. For Ohio organizations, FDID is a five-digit state reporting identifier; it must not be copied into the ten-character NERIS Entity ID field or treated as proof of NERIS enrollment.

NERIS and NEMSIS are independent. This application must not represent NERIS as a replacement for EMS patient-care reporting, and it must not copy protected patient information merely to link operational records.

## Record boundary

Pager Audio, Active911, CAD, and manual entry may create or enrich an internal operational incident. An operational incident is not automatically an official NERIS submission. A later NERIS report record must retain its reporting owner, provenance, required details, validation results, approval, payload version, submission attempts, acknowledgement, rejection, correction, and amendment history.

No automated source may submit an official record without the configured validation and authorization workflow.

## Compatibility levels

1. **Data-model foundation:** external entity and station crosswalks, enrollment state, and internal organization/facility separation.
2. **Schema-ready reporting:** versioned official references, crosswalks from editable internal values, required-field validation, and deterministic payload generation.
3. **Sandbox integration:** official test enrollment, OAuth credentials, queued submissions, acknowledgements, errors, retries, and duplicate protection.
4. **Production integration:** enrolled production entities, secure credential isolation, authorized approval/submission, monitoring, and target-host acceptance.
5. **Full lifecycle:** corrections, amendments, status reconciliation, no-activity reports, schema upgrades, and preserved historical payload versions.

## Planned architecture

- Stable internal UUIDs and source-system identifiers for incidents, organizations, facilities, and future units.
- Versioned NERIS controlled values; administrators may edit internal labels and colors but not rewrite official external codes.
- Separate report owner and participating/mutual-aid organizations.
- Unit responses, aid, actions/tactics, locations, casualties, and incident-type-specific detail records.
- A transactional outbox and scheduled worker; remote calls never occur inside the ordinary incident-save request.
- Immutable sanitized payload snapshots, hashes, submission attempts, and response history.
- Explicit permissions for preparation, validation, approval, submission, amendment, integration administration, and restricted-data access.
- Encrypted credentials excluded from logs, ordinary exports, and unprotected backup output.

## Enrollment prerequisites

Before sandbox implementation, obtain the official Entity ID for each reporting fire department, determine the official report owner for shared responses, enroll the integration through the authorized process, obtain test credentials, acquire the current official schema and controlled values, and document applicable state reporting requirements. Test and production credentials must remain separate.

## Release gate

Level 2 requires fixture-based schema validation. Level 3 requires successful sandbox submission, rejection, correction, duplicate, authorization, timeout, and retry tests. Level 4 requires production enrollment and an approved operational acceptance record. Until those gates pass, system health must report only the achieved readiness level.
