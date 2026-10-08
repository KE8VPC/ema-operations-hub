# Exposure entries

Open the agency NERIS response and choose Exposure entries. Confirm none or add each known exposure, up to 25 local draft entries. The primary incident and its counts remain separate. A short reference label is local-only and does not replace the location.

Each entry records Internal or External exposure, a separate confirmed location, and a damage rating. External exposure requires its item type (structure, vehicle, outdoor environment or other object). Local completeness requires these facts and a reviewed address/location. Unknown optional details remain blank.

The location fields use the same local structured-location normalizer as the reporting-location page. Street numbers remain text so leading zeros and suffixes are preserved. City/village, township and county remain separate. Latitude and longitude must both be present or both blank and must be valid WGS84 coordinates. A street, named site or coordinate pair is needed for local location completeness. This page exposes the common address/building/unit fields; additional official address aliases and polygon mapping remain later work.

Optional people-present and displacement facts preserve explicit No and zero. Exposure displacement does not change primary-location displacement or hazard evacuation counts. Causes use the official exposure displacement enum.

Optional location use includes primary and secondary use, vacancy cause, modifiers, in-use decision and intended use. Vacant does not mean not in use. Deprecated misspelled DETATCHED use codes are not offered for new entries. External item type is inactive for Internal exposure; intended use is inactive unless in-use is Yes. Those draft choices remain stored but are excluded from active snapshots where inapplicable.

Check the agency review box and save. Removing a row deletes it from the current draft on save. Older snapshots remain unchanged. Saving resets validation and is included in the review fingerprint. Stale edits and incomplete/truncated form submissions are rejected before updates. Unit responses and shared incident data remain unchanged.

Install Core migration 096 after extracting the update into the site root. Core 083–095 must be installed. This new section needs review before the next passing local validation. Full hosted verification remains deferred.

The confirmed_exposures snapshot is local evidence, including confirmed_location and local labels. It is not yet a canonical ExposurePayload envelope. Complete location/point/polygon mapping and whole-payload semantic validation remain pending. No external report is sent.

Reference: official NERIS OpenAPI 1.5.1 ExposurePayload, ExternalExposurePayload, InternalExposurePayload and LocationUsePayload, retrieved October 7, 2026: https://api.neris.fsri.org/v1/openapi.json.
