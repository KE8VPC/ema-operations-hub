# Incident-base facts

Open the agency NERIS response and select Incident-base facts. This page stores agency-owned reporting facts separately from the shared operational incident.

Confirm the agency internal incident number. The Hub number is initially displayed for convenience, but is not saved as a confirmed agency number until the user saves. Use letters, numbers, underscores, colons or hyphens. This local field has a 255-character limit. The shared Hub incident number remains unchanged.

Record people present and whether the response involved a person experiencing homelessness as Yes, No or unknown. Record animals rescued and occupants/businesses displaced as whole non-negative counts. Zero is a confirmed count of none; blank is unknown. Select apparent displacement causes when known.

Displacement is separate from the hazard evacuation count. Counts are not copied automatically. Optional obstacles and outcome narratives follow the current schema maximum of 100,000 characters each. Avoid personal identifying information. Source/review notes have a local 1,000-character limit.

Review and save. Unknown optional facts can remain blank. Local completeness requires a reviewed base draft and confirmed agency incident number, not fabricated optional answers. Existing drafts need this new section reviewed before their next passing local validation. Saving resets validation and makes earlier review stale. Old snapshots, unit entries and shared incident fields remain unchanged.

The saved draft and its fingerprint participate in the local review workflow. Reporting entity identity and location are retained on their existing pages. This package covers base incident reference, people/animals/displacement and narratives; complete location-use and point/polygon mapping remain future work. The confirmed_base snapshot is local evidence, not a canonical IncidentBasePayload submission.

Install Core migration 094 after extracting the package into the site root. Core updates 083–093 must already be installed. Full hosted verification remains deferred.

Reference: official NERIS OpenAPI 1.5.1 IncidentBasePayload, retrieved October 7, 2026, https://api.neris.fsri.org/v1/openapi.json.
