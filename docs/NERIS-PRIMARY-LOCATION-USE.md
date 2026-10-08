# Primary location use and reviewed point preparation

Open Primary location use from the reporting agency NERIS response. The existing reviewed incident location is shown for reference. Its address is still edited on Reporting location. Exposure location-use facts remain on their separate entries.

Choose Not applicable or Record known location-use facts. Optional facts include primary/secondary use, vacancy reason, modifiers and whether the site was in use. Intended use applies only when in-use is Yes. Vacant does not mean unoccupied or not in use. Unknown remains blank. Deprecated misspelled DETATCHED use codes are not offered for new entries.

Hidden draft answers remain stored. Not applicable makes the active location-use module null. Recorded facts create a schema-shaped LocationUsePayload draft; unknown optional fields are omitted. If in-use is No, false is retained and intended is omitted. If in-use is unknown, the in_use object is absent. An all-unknown but explicitly reviewed Recorded decision yields an empty object because the official module has no required properties; no facts are invented.

The old location_use_code working note is retained and not automatically parsed. Saving this new section resets local validation and is included in the agency review fingerprint. Prior snapshots, shared incident fields, unit responses and existing reporting-address JSON remain unchanged. Stale edits are rejected.

## Points

New snapshots prepare GeoPoint-shaped evidence for the incident, effective dispatch location and each reviewed exposure coordinate pair. crs is 4326. geometry is a Point with exactly two coordinates in longitude, latitude order. Explicit zero coordinates remain valid; they are not treated as missing.

A point is prepared only when its location is confirmed and the complete pair is numeric, finite and in valid WGS84 bounds. No geocoding, map movement, coordinate correction, alias expansion or polygon creation occurs. Same dispatch location uses the reviewed incident point; a separate dispatch location needs its own review and coordinates.

These prepared fields remain inside the local snapshot. Complete canonical IncidentPayload location/geometry mapping, whole-schema validation and external submission remain pending. Full hosted verification remains deferred.

Install Core migration 098 after extracting into the site root. Core updates 083–097 must already be installed. Existing drafts need this location-use decision reviewed before the next passing local completeness check.

Reference: official NERIS OpenAPI 1.5.1 LocationUsePayload, GeoPoint and GeoJsonPoint, retrieved October 7, 2026: https://api.neris.fsri.org/v1/openapi.json.
