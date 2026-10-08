# Additional hazard facts

Open the agency NERIS response and select Additional hazard facts. Review four groups independently. Each has an explicit no-entry, presence or not-applicable decision. Unknown is not silently changed to none. The decisions and facts belong to this incident and reporting agency and do not change operational call classification.

## Electrical / stored energy

Record each known equipment hazard (up to 25 entries). Types follow the current official electrification enum, including consumer battery products, electric vehicles, energy storage and electric mobility. Source/target, reignition and suppression approaches are optional. Crash involvement is active only for types beginning ELECTRIC_VEHICLE. A hidden crash answer is retained in the local draft but excluded for other types.

## Power generation

Record each known equipment hazard (up to 25 entries), or confirm none. Photovoltaics are labeled Solar / photovoltaic equipment. Source/target and PV equipment type are active only for that branch. Wind, other and Not applicable branches omit those PV-only fields from active snapshots. Older PV answers remain in the retained draft.

## CSST gas tubing

CSST means corrugated stainless steel tubing used for gas piping. A local decision records no hazard, not applicable or reviewed facts. The official CsstHazardPayload has no presence discriminator; local no-hazard and not-applicable decisions omit that active module. Optional fields record suspected ignition source, suspected lightning and grounding. No or Unknown are deliberate answers; blank is not recorded.

The pinned 1.5.1 source has swapped x-ui-label captions for lightning_suspected and grounded. The Hub labels follow the property names and descriptions. These are distinct facts and are not inferred from one another. A reviewed CSST module with all optional facts unknown remains an empty object, not fabricated answers.

## Medical oxygen

Use Present, Not present or Not applicable. The contributed-to-flame-spread answer is active only when oxygen is Present. No is retained as false; blank is unknown. An inactive contribution answer remains in the draft but is omitted from the active presence branch.

## Save and review

Review the four decisions, check the agency review box and save. Unknown optional follow-up facts can stay blank. Local completeness requires reviewed group decisions and a type for each added list entry. Remove list rows before selecting No entries. Saving resets validation and the JSON participates in review fingerprints. Prior snapshots, shared incidents and unit entries remain unchanged. Stale and truncated form submissions are rejected before updating data.

Install Core migration 097 after extracting the package into the site root. Core updates 083–096 must be installed. Existing drafts need this new section reviewed before the next passing local validation. Full hosted verification remains deferred.

The confirmed_additional_hazards snapshot is local evidence. Complete external IncidentPayload mapping and whole-payload semantic validation are still pending. No external report is transmitted.

Reference: official NERIS OpenAPI 1.5.1 ElectricHazardPayload, PowergenHazardPayload, CsstHazardPayload and MedicalOxygenHazardPayload, retrieved October 7, 2026: https://api.neris.fsri.org/v1/openapi.json.
