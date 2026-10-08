# Casualty and rescue entries

Open the reporting agency NERIS response and choose Casualty and rescue entries. Explicitly confirm no entries, or add one entry per person (up to 25 in this local draft page). Do not derive person records from the existing text summary or medical dispatch narrative.

The person type is Firefighter or Non-firefighter. This describes the injured/rescued person, not the rescuer. Each entry can record a casualty outcome, rescue facts, or both. Local completeness asks for a person type and at least one casualty or rescue detail, plus required nested fields for any selected branch.

Casualties distinguish uninjured, nonfatal injury and fatal injury. Optional injury causes and firefighter injury details follow the pinned schema. Rescue choices distinguish firefighter rescue/RIT/assisted evacuation, non-firefighter rescue, self-evacuation and no rescue needed. Firefighter-performed rescue branches require their primary action, with optional action/impediment checkboxes. None must be the only selection. Removal from a structure can record room, elevation, path, heat/gas isolation and relative suppression timing.

Rank, years of service, firefighter injury details and mayday apply only when the person is a firefighter. Presence-known rescue information applies only to non-firefighters. Inapplicable person-type fields are hidden and excluded on save. Changing a discriminated outcome saves only the active branch; reopening displays saved active facts. Review before switching choices if older branch facts are still needed elsewhere.

Optional birth month/year uses MM/YYYY; gender and race remain unknown unless deliberately entered. No person-name field is added. Keep identifying and clinical narratives out of review notes. These entries do not replace patient-care records.

Explicit No and zero values are retained. Remove entry deletes the row from the current draft on save. Older snapshots remain unchanged. Agency and unit records stay separate. Saving resets validation and the casualty JSON is included in the review fingerprint.

Install Core migration 095 after extracting the package into the site root. Existing drafts must review this new section before their next passing local completeness check. Full hosted verification remains deferred. This page is local preparation; it does not establish whole-payload compliance or submit an external report.

Reference: official NERIS OpenAPI 1.5.1 CasualtyRescuePayload and referenced nested schemas, retrieved October 7, 2026: https://api.neris.fsri.org/v1/openapi.json.
