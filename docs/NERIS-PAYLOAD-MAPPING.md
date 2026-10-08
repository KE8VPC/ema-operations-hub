# NERIS field mapping and preparation

Core 100 combines the optional-field completion, reporting rules and local report-package work. Install into the site root and apply `100_neris_report_preparation.sql`. Core 083–099 and earlier mapping updates must already be installed.

The read-only **Preview NERIS field mapping** shows prepared official fields and offline structural concerns. **Prepare agency report** combines missing local facts, structural checks, reporting rules and current agency review, and can save an immutable local JSON package. See [Report preparation guide](NERIS-REPORT-PREPARATION.md).

## Mapping

Prepared sections cover agency incident-base facts and identity, primary location/use/point/boundary, final incident types and special modifiers; dispatch number/call times/location/point/optional codes/comments/operational times; individual unit identity/staffing/response times/modes/point/medical timelines; agency actions or no-action reason, fire-agency and non-fire-agency aid; applicable fire, medical, hazardous-situation and alarm/suppression sections; casualty/rescue entries, exposures with their own locations/use/geometry, and additional hazards.

Unknown facts remain absent. False and zero values are retained. Agency and dispatch numbers are separate. Only reviewed active conditional sections are included; omitted sections produce local concerns when required. Legacy summary units are not silently copied. Local unit tasks/notes remain outside official unit objects. Dispatch unit lists are derived from agency-entered unit records, not a new provider feed.

Primary/dispatch addresses preserve available official components. Alternate addresses and named attributes are separate additions. Township and verification notes stay local rather than being assigned to an unrelated official field. Exposure additions are bound to the reviewed exposure draft; later changes require another review. WGS84 coordinates use longitude first. Boundary upload checks size, closed rings, coordinate ranges and vertex limits; hosted/provider geometry acceptance remains pending.

## Checks

The included official OpenAPI 1.5.1 reference supplies schema references, required properties, scalar/object/array types, allowed/constant values, unexpected-field restrictions, unions, list/string limits, formats and numeric bounds. Local rules add applicable incident-section requirements, aid/unit identity relationships, call/response/medical chronology, provider date bounds, None-only choices and conditional firefighter/release/use facts. A complete local fixture passes these checks; blocked drafts retain explicit concerns.

Saved packages contain the incident payload, preparation metadata, check results and source/preparation fingerprints. Draft, unit, review, reference or rule-version changes make earlier preparation outdated. Downloaded copies are local review artifacts; schema_verified and submittable remain false. No authentication, submission or provider acceptance is performed. Hosted verification, onboarding/conformance and the submission lifecycle remain separate work.

Official reference: https://api.neris.fsri.org/v1/openapi.json (pinned 1.5.1). IncidentAnalysisPayload and entity-management APIs are separate from this incident-report preparation increment.
