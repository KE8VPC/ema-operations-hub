# NERIS core fire response details

Built October 7, 2026 from the official OpenAPI 1.5.1 FirePayload and structure/outside location-detail schemas. The checked reference and source checksum are in modules/neris-reporting/data/fire-reference-1.5.1.json.

After selecting and saving a Fire reporting type on an agency response, open Edit fire details. Record the agency's water supply, formal-investigation decision, investigation participants and suppression tools. Choose Structure fire or Outside fire only after confirming the appropriate fire-location detail.

Structure details include origin floor, conditions on arrival, building damage, origin room, presumed cause and whether the fire progressed after arrival. Ground floor is 1, lower floors are negative, and 0 means the origin floor is unknown per the official reference. A blank floor remains an incomplete draft. Outside details include presumed cause, estimated acres and the local-ordinance/burn-ban decision. Zero acres and explicit No answers are preserved.

None must be the only choice in its investigation or suppression-tools list. The browser helps manage those selections and the server rejects conflicting lists. Unknown details remain blank rather than becoming No or None automatically. Local completeness needs the selected location branch, general fire fields and review confirmation; optional suppression tools and outside acreage may stay unknown.

Both structure and outside drafts are retained when the selected location changes. If Fire reporting types are removed, the existing fire draft is kept and marked inactive. Its facts are not used as active fire details in a snapshot until a Fire type is selected again. Unit tasks/actions, shared incident data and earlier snapshots are independent. Saves are agency-scoped, audited, protected from stale edits and reset local validation.

The official IncidentPayload permits fire_details only with a FIRE reporting type. Structure fires also have separate alarm and installed suppression-system requirements, with a documented support-aid-given exception. This update captures core FirePayload detail; smoke alarms, fire alarms, other alarms, installed suppression systems and cooking-fire suppression are next sections. The software does not infer or apply the aid exception from incident sharing. Full conditional/schema verification and external submission remain later work.

Upload the package directly into the site root and apply Core 089_neris_fire_details.sql through System Updates. It checks column existence and follows the migration runner's one-statement-per-line convention. Existing reports and snapshots are preserved, and no historical fire facts are inferred or backfilled. Local implementation checks passed; full hosted NERIS verification remains deferred until implementation is complete.
