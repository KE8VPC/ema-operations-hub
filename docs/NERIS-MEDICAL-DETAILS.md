# Medical response details

Open an incident, choose the reporting agency, save a Medical reporting type, then open Medical response details. Record this agency confirmed response outcome. Each responding unit keeps its separate tasks and actions.

The current official MedicalPayload provides four fields:

- Patient-care evaluation: required for a complete medical section.
- Patient status following arrival and intervention: optional.
- Transport outcome: optional.
- Patient-care report identification number: optional, up to 255 characters.

Unknown draft answers remain blank. Explicit No transport remains a recorded outcome. The report reference links the information conceptually to the agency separate patient-care reporting system; it does not upload clinical records or create an external link.

Keep source/review notes about how the facts were verified. Do not include patient names or clinical narratives. Check the review box and Save medical details. Saving resets local validation. Reopening displays the saved choices. If another person saved while you were editing, reopen before making changes.

The draft belongs to this incident and reporting agency. Removing all Medical reporting types retains the draft but excludes it from the active medical snapshot. Earlier report snapshots and unit entries are preserved.

This is local draft preparation. It does not submit NERIS or establish compliance. The current schema permits MedicalPayload only when a MEDICAL reporting type is present; full official-schema verification remains a later gate. Local completeness asks the agency to review the section when Medical applies.

Reference: official NERIS OpenAPI 1.5.1, retrieved October 7, 2026: https://api.neris.fsri.org/v1/openapi.json.
