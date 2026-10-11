# NERIS dispatch facts and readiness checklist

Built October 7, 2026. Hosted migration and draft save/reopen acceptance passed under Site Administrator and EMA Agency Administrator accounts. This extends the local reporting foundation; complete official-schema validation and submission remain future work.

## What changes

The reporting page has a saved-draft Next steps checklist for reporting decision, agency identity/enrollment, final types, dispatch call times, incident location and response times. Not reportable drafts show a short explanation instead of demands to finish a final report. Recorded means a local check passed, not full NERIS readiness.

Confirmed dispatch information captures a call-for-service/run number, call received, call answered, dispatch-record creation, their explicit timezone and source notes. The call number stays separate from provider event IDs and reporting types. Call and response times are not filled from the Hub incident opening time. Unknown values stay blank. Existing call times and snapshots are not backfilled or changed by installation.

Save rejects invalid dates, nonexistent local times during a daylight-saving jump, invalid timezones, and received/answered/created times in the wrong order. Drafts may remain incomplete. Local completeness snapshots now require all three confirmed call times, alongside the existing local identity/type/location checks. An address or both valid coordinates satisfy the local location check; zero latitude/longitude is valid. This does not validate the structured external location payload. Local snapshots include the captured dispatch facts/timezone and remain non-submittable.

Based on saved final types, the page prompts review of applicable fire, structure-fire alarm/suppression, cooking-fire, medical and hazardous-situation sections. The structure-fire support-aid-given exception is shown for review, not automatically assumed from free-text aid codes. Required structured dispatch/unit/location sections and other incomplete mappings are explicitly identified as remaining work.

## Source and boundaries

Production OpenAPI API 1.5.1 was checked October 7, 2026: IncidentPayload requires base, incident_types and dispatch; IncidentBasePayload requires department_neris_id, incident_number and location; DispatchPayload requires incident_number, call_arrival, call_answered, call_create, location and unit_responses, with the three call timestamps ordered. Module review prompts are derived from the same API descriptions. The pinned excerpt with source/hash is modules/neris-reporting/data/readiness-reference-1.5.1.json. Official reference: https://api.neris.fsri.org/v1/docs.

This is a focused readiness guide, not a complete conditional-field validator. Structured unit responses, locations, actions/tactics, aid, clinical/fire/hazard modules, approval and submission still need implementation. A source timezone is retained with local minute-resolution inputs; full external timestamp precision/offset and daylight-saving ambiguity handling remain an export-validation requirement. No provider calls or credentials are used by the new form.

## Install and verify

Upload the cumulative ZIP contents directly into the site root. Apply **085_neris_dispatch_details.sql** in System Updates. If earlier foundation migrations 083/084 are pending, apply those as well. Migration 085 adds one nullable JSON-text column and is safe to retry before ledger recording. Without it, the new reporting page displays a clear Core-update message.

Open a fictional draft, enter confirmed example call times/timezone and a leading-zero run number, save and reopen, then check the saved-draft checklist. Try an invalid date or reversed call times; the old saved draft must remain unchanged. Not reportable drafts should not be pressured to complete a report. On an authorized enrolled test entity only, check that missing call times prevent a local snapshot. Review multiple saved types for applicable module prompts. Existing dispatch/source routing and operational classifications should be unchanged.

Local validation covers actual save/reopen/snapshot paths, strict dates/order/timezone, preserved blank times/identifiers, zero/partial/invalid coordinates, mixed type prompts and support-aid exception visibility, non-reportable behavior, old snapshot preservation and migration guard. Desktop/mobile form checks cover saved dispatch facts, readable checklist cards and expandable remaining-reporting sections. Hosted MySQL and enrolled-entity acceptance remain separate.

## Hosted acceptance — October 7, 2026

System Updates showed the database current. Fictional Test incidents 125 (Site Admin) and 126 (EMA) saved and reopened leading-zero run numbers, three ordered call times, America/New_York and source notes. Previously unknown call times initially remained blank. Existing final reporting types and primary choices remained intact. Both drafts stayed Not reportable and showed the concise explanation.

The EMA draft rejected an answered time earlier than receipt with a clear 422 message. Reopening confirmed the prior saved time was unchanged. The EMA account received 404 when opening the unshared Site Admin test draft, then returned successfully to its own draft. Proof: outputs/neris-dispatch-agency-hosted-verified-20261007.png.

No actual response data, official agency identifiers, enrollment, credentials, routing or external submissions were changed. Positive hosted snapshot acceptance for an officially enrolled entity remains pending; neither fictional test owner has the required official identity/enrollment.
