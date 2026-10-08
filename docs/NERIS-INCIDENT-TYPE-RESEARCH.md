# NERIS incident types and Hub call classification

Research checked October 7, 2026. This is a reference and proposed workflow, not a reporting integration release.

## Verified sources and supplied workbooks

Production and test OpenAPI both identify API version **1.5.1** and expose identical TypeIncidentValue enums:

- https://api.neris.fsri.org/v1/openapi.json
- https://api-test.neris.fsri.org/v1/openapi.json
- Human-readable API: https://api.neris.fsri.org/v1/docs
- Framework descriptions: https://github.com/ulfsri/neris-framework/blob/60c29410761eebdfe693c193c1838a2055f054af/core_schemas/value_sets/csv/type_incident.csv
- Maintainer explanation of dispatch mapping: https://github.com/ulfsri/neris-framework/discussions/33

All three supplied workbooks identify version 1.5.1, generated October 6, 2026 from the test API. The incident workbook's `incident_types!F5` list exactly matches the production enum. Its `D2` identifies the incident-types field as required, `C4:E4` describes the primary flag, and `C7:E7` describes the CAD-specific UNDETERMINED choice. The department workbook describes DepartmentPayload. Incident analysis describes IncidentAnalysisPayload and supplemental analysis fields. They are useful references but do not independently define the entire reporting workflow or Ohio filing obligations.

The framework table is descriptive and currently differs from the API: 13 API values lack exact table matches and one framework spelling is absent from the API. Use the API for valid identifiers and payload structure. Use available framework labels for display, with provenance. Derived labels in the attached catalog are expressly marked and are not official definitions.

## Code list

The API enum has **140 entries: 139 current values and one explicitly deprecated value**. A separate CAD payload permits UNDETERMINED. Some identifiers have only one or two levels; do not require every identifier to contain three parts.

Catalog files:

- [CSV code list](reference/neris/incident-types-1.5.1.csv)
- [JSON code list and source metadata](reference/neris/incident-types-1.5.1.json)

The seven top categories are FIRE, HAZSIT, MEDICAL, NOEMERG, PUBSERV, RESCUE, and LAWENFORCE. Their enum counts, including the deprecated HAZSIT entry, are 25, 16, 50, 10, 15, 23, and 1 respectively. Swagger list numbers are not incident codes. NFIRS numeric codes must not be stored as NERIS identifiers. The framework's broad NFIRS crosswalk is not a deterministic final classification rule.

Deprecated: `HAZSIT||HAZARD_NONCHEM||ELEC_POWER_LINE_DOWN_ARCHING_MALFUNC`. Use `HAZSIT||HAZARD_NONCHEM||ELEC_POWER_LINE_DOWN_ARCING_MALFUNC` for new records. Retain the original value and version on historical records rather than silently rewriting history.

## Relevant examples

| Call or confirmed condition | Official identifier | Workflow note |
| --- | --- | --- |
| Lift assist | PUBSERV\|\|CITIZEN_ASSIST\|\|LIFT_ASSIST | Confirm whether medical care or injury also occurred. |
| Breathing problems | MEDICAL\|\|ILLNESS\|\|BREATHING_PROBLEMS | A dispatch suggestion does not establish a diagnosis. |
| General illness, details not yet known | MEDICAL\|\|ILLNESS | Allowed broad value; later refinement may be possible. |
| Vegetation / grass fire | FIRE\|\|OUTSIDE_FIRE\|\|VEGETATION_GRASS_FIRE | Distinguish from wildland or urban-interface wildfire. |
| Structural involvement fire | FIRE\|\|STRUCTURE_FIRE\|\|STRUCTURAL_INVOLVEMENT_FIRE | The word house alone does not establish this outcome. |
| Smoke investigation | HAZSIT\|\|INVESTIGATION\|\|SMOKE_INVESTIGATION | Smoke wording alone must not finalize a structure fire. |
| Fire alarm | PUBSERV\|\|ALARMS_NONMED\|\|FIRE_ALARM | Do not assume false alarm at dispatch. |
| Weather response | PUBSERV\|\|DISASTER_WEATHER\|\|WEATHER_RESPONSE | Keep separate from medical calls on the same account. |
| Damage assessment | PUBSERV\|\|DISASTER_WEATHER\|\|DAMAGE_ASSESSMENT | An operational assessment does not automatically require a NERIS report. |
| Motor vehicle collision hazard | HAZSIT\|\|HAZARD_NONCHEM\|\|MOTOR_VEHICLE_COLLISION | Injury and extrication have separate choices when applicable. |

Examples illustrate available codes, not mandatory mapping instructions for every dispatch narrative.

## Payload rules verified in the API

IncidentPayload.incident_types accepts one to three IncidentTypePayload items, or exactly one IncidentTypeCadPayload item. A normal item requires `type`; its optional nullable `primary` boolean flags the primary classification. The description permits only one True flag. Do not infer that the optional flag must always be supplied or that every accepted draft is a complete final report. UNDETERMINED is explicitly for CAD integrations with an unknown incident type; verify lifecycle requirements before final submission.

DispatchPayload.incident_code is an optional department-specific dispatch code, distinct from final incident_types. DispatchPayload.determinant_code represents a dispatch protocol output. The county call-for-service/run number observed in Active911 cad_code is an identifier; it must not be treated as a NERIS incident type or determinant code merely because its provider field contains the word code.

Incident type is only one reporting element. Base, dispatch, reporting entity, units, actions/tactics, location, times, aid, and conditional fire/medical/hazard details still need complete schema and lifecycle validation before transmission.

## Proposed Hub workflow

1. Receive Active911, pager audio, or a manual entry. Preserve the source narrative, provider identity, and initial local call label.
2. Route to the correct agency using the existing routing rules. Classification must not change agency ownership.
3. Apply that agency's keyword rules to suggest a plain-English local call type and a mapped NERIS candidate. Save the matched rule/phrase and catalog version. Keep uncertain matches for review.
4. Let the agency confirm the actual outcome after response, selecting up to three final reporting types and one primary where used. Display plain labels and optional code details, with searchable category/subcategory choices.
5. Validate all required and conditional fields against a pinned official schema, then follow authorized approval and submission. Do not automatically submit from dispatch keywords.

Keep three separate values: original dispatch label, operational Hub type, and final NERIS type(s). A local label such as EMS request can remain useful while the reporting record becomes breathing problems or lift assist. Multiple local labels can map to one NERIS value. A broad local Fire label may need case-specific refinement. Use suggested mappings and manual confirmation for ambiguous categories.

Retain local categories for EMA, CERT, exercises, and other workflows. Not every agency or operational incident is a NERIS reporting entity or reportable incident. NERIS is not a replacement for NEMSIS patient-care reporting.

## Existing implementation and next build

The current local NERIS form stores a single free-text incident type code. Local completeness validation checks presence but does not enforce this official enum. Its snapshots are explicitly schema-unverified and non-submittable. Existing Active911 keyword rules select local incident_types records. Researching this list does not change those settings.

Recommended next implementation: versioned official catalog with deprecated values disabled for new selection; searchable plain-English selector; local-type-to-NERIS suggestion mappings; separate final classification records supporting up to three types and primary selection; agency review and provenance. Full API integration remains a later gate described in NERIS-COMPATIBILITY.md.

Research verification: exact uploaded enum versus production; production versus test enum; uniqueness/count checks on saved catalog; framework differences recorded; original spreadsheets unchanged. No live data, routing rules, database schema, or runtime code changed.
