# Agency-reviewed NERIS type suggestions

Built October 7, 2026. Hosted migration and acceptance pending. Suggestions help preparers select a final type; they never classify an incident automatically, change ownership or call routing, or submit data.

## Setup and use

Open Agency administration, then Suggested reporting types. Choose an active local label and search for a current NERIS type. Save the suggestion. Use Edit to replace it, or Remove to delete it. Each agency has independent mappings even when local call labels are shared across the site. Ownership is derived from the signed-in authorized agency, not submitted IDs.

Use narrow, meaningful local labels. For example, a Lift assist label can suggest the official Lift assist reporting type. A general EMS request label cannot reliably identify a medical outcome; leave broad labels unmapped unless the agency has a suitable reviewed choice. No example mappings are installed by default.

Open an incident's NERIS report readiness page. A configured suggestion from the incident-owning agency appears with its local label and agency name. Review the actual response and choose Review and use this suggestion if appropriate. This fills an empty reporting slot, preserves other choices, avoids duplicate additions and marks the first type primary when starting an empty classification. With all three slots filled, it keeps them unchanged and asks the preparer to choose manually. Save the draft to record the result. The reporting-entity selection remains independent; the suggestion's agency of origin is explicitly shown.

Saving an applied suggestion captures its mapping ID, agency, local type, official type, catalog version, mapping update time, reviewer and review time in the local classification provenance. Server-side lookup supplies these values; posted agency or mapping metadata is not trusted. If a mapping changed between opening and saving, the selected final type still remains a manual choice but is only attributed to a current matching suggestion. Existing provenance survives ordinary resaves and later mapping deletion; previous snapshots remain immutable. This metadata belongs to the local readiness artifact, not a verified external NERIS payload.

## Installation

The cumulative package includes the preceding incident foundation. Upload all contents directly into the site root, then apply pending Core updates **083_neris_incident_types.sql** and **084_neris_type_suggestions.sql** in System Updates. If 083 is already applied, only 084 remains. Migration 084 creates the scoped mapping table; it does not modify old incidents or reporting classifications. Without 084, the reporting page still works with 083, and agency setup displays a clear migration message.

## Verification

66 local controller/data checks passed across the foundation and suggestions, including saving/editing/removing mappings, missing migration handling, current catalog restrictions, agency separation, inactive labels, forged metadata, explicit application, preserved snapshots and provenance. Real Chrome checks passed for explicit use, retained/full selections, primary handling, editing/search and mobile width. Hosted MySQL migration and both-account acceptance remain to verify after upload.

On a fictional incident, configure a narrow local label, open the report, confirm no automatic choice, apply its suggestion, save and reopen. Change/remove the saved mapping and confirm old saved classifications remain. Verify another agency uses its own mappings. Existing Active911/pager source links and local type should be unchanged. Full official-schema validation and NERIS submission remain future development.

## Hosted check — October 7, 2026

Chrome System Updates reported the database current after upload. Site Admin saved and reopened a Lift Assist suggestion, used it explicitly on fictional Test incident INC-2026-00125, then saved three reporting types with the third primary. Reportability is Not reportable. The EMA Agency Administrator created fictional Test incident INC-2026-00126 and saved/reopened its own single-type draft. EMA's settings and report did not inherit the Site Admin suggestion. Direct agency access to the unshared Site Admin NERIS report returned a non-disclosing 404. The original local Lift Assist type remained intact, and contextual help showed both NERIS guides. No patch was needed.

The Site Admin-only Lift Assist mapping and both fictional Test/Not reportable drafts remain for inspection. EMA's reporting identifiers and mappings were not changed. Actual officially assigned identifier save/enrollment and a successful hosted completeness snapshot for an enrolled reporting entity remain separate checks; no identifiers were invented or reporting enabled for these fixtures. Provider/API submission and full-schema conformance are not covered by this acceptance.

Proof: outputs/neris-site-admin-hosted-verified-20261007.png and outputs/neris-agency-hosted-verified-20261007.png.
