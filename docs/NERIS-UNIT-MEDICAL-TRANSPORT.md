# Unit medical response and transport

Core 099 adds a separate medical page to each saved agency unit response. Install the package into the site root and apply `099_neris_unit_medical_transport.sql` through System Updates after Core 083–098.

Open a saved unit and choose **Medical response and transport details**. Confirm no entries or add known medical responses. Each entry can record hospital destination, at-patient time, departure for hospital, hospital arrival, transfer to another agency, transfer to a facility and hospital-clear time. Transport mode is separate from response mode. Unknown facts remain blank. Do not include patient names or clinical narratives.

Select the timezone for the entered values. Seconds are retained and prepared times include their UTC offset. Changing the timezone requires entering the corresponding values; it does not convert them. Invalid dates, spring clock-change gaps and ambiguous fall clock-change times are rejected. Use UTC and corresponding UTC times for ambiguous occurrences.

Saving preserves unit tasks/actions and the original response data. A stale unit revision cannot overwrite a newer edit. Medical events cannot precede confirmed dispatch/on-scene facts where applicable, and an unable-to-dispatch or cancelled-enroute unit cannot carry medical entries. Saving invalidates agency validation and earlier local review. Earlier snapshots remain unchanged.

The local snapshot retains medical drafts and prepared per-unit medical response details. These are not a canonical submission envelope. Official identifiers, date-bound and complete schema/semantic validation, hosted acceptance and submission remain pending. No Active911 device/response ingestion is added.

Reference: official NERIS OpenAPI 1.5.1, IncidentUnitResponsePayload, MedResponsePayload and TypeResponseModeValue, checked October 7, 2026: https://api.neris.fsri.org/v1/openapi.json.
