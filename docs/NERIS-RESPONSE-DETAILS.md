# NERIS agency and unit response workflow

Updated October 7, 2026. Each reporting agency now keeps a separate draft for a shared incident, and every responding unit has its own page for times, staffing, task, actions and notes. This is reviewed local reporting data, not an external submission or a compliance claim.

## Using the form

Open an incident and choose NERIS report readiness. Shared incident facts remain on the incident page. Choose the reporting agency, then create one unit page for every unit that responded for that agency. Each agency keeps its own report and its own unit entries. Unit IDs are separate from department Entity IDs and state FDIDs. The official NERIS Unit ID and staffing can stay blank when unknown; staffing zero is retained.

Enter confirmed dispatch, en-route, on-scene, cancellation and clear times. Leave missing values blank. A canceled-en-route unit cannot also have an on-scene time. A unit unable to dispatch should have no response times. Draft saves allow incomplete response facts; local completeness requires an identified unit with dispatch time or explicit unable-to-dispatch status.

Each unit records its own assigned task and actions. Choose Actions taken, No action taken, or leave Not yet confirmed using the radio buttons. Actions taken uses search-and-add, suggestions based on the agency's saved reporting types, a Selected actions list with Remove controls, and an All actions picker that fills the screen on phones. Suggestions are shortcuts, never automatically selected facts. No action taken requires a reason for local completeness. Agency-wide actions remain a separate summary. Review confirmed unit actions before optionally adding them to that summary; the software does not assume every unit action is automatically an agency-level reporting fact. The NERIS schema carries actions/tactics at the incident/report level, so the Hub's per-unit action records are operational detail that requires review before any future schema mapping. See docs/NERIS-ACTIONS-ENTRY.md for picker behavior and type-based shortcuts.

Choose No aid given or received, Aid given or received, or Not yet confirmed. For aid, enter the other agency, direction relative to the selected reporting agency, and the official aid type. Use the nature of aid agreed by the reporting agency; do not infer it from incident sharing or matching dispatch groups. Other agency names can be saved without an official ID while researching it. Local completeness needs FD/FM Entity ID, direction and type for each recorded aid entry. These entries do not create agencies, change sharing, or route calls.

For agency-wide mutual aid, enter each other agency, direction relative to the reporting agency, and aid type on the agency response page. A unit page supports one identified unit. Correct a unit by opening its page and saving the revision. The agency supports up to 50 unit entries and 25 aid entries. Saved immutable snapshots retain earlier facts. With JavaScript unavailable, saved unit pages can still be opened and edited; the form does not silently discard saved entries.

## Installation and boundaries

Upload the package contents directly to the site root. Apply any missing Core updates **083–087 in order** from System Updates. Update 087 creates agency-scoped report ownership and unit-response records. Existing reports are retained and associated with their reporting agency where possible, otherwise with the incident's owning agency. Older unit data is copied to separate unit pages only when an administrator/editor chooses **Move these entries to unit pages**. The copy keeps saved times, leaves actions unassigned, and clears the duplicated legacy unit list only after the copy succeeds. Earlier immutable snapshots remain unchanged.

The existing agency/incident manager permissions, CSRF checks and audit logging apply. A unit entry is limited to its agency's report. A stale edit is rejected if another user saved a newer revision. Saves reset local validation. Passing local checks captures the agency response and its separately stored unit entries in an immutable JSON snapshot, which remains schema-unverified and non-submittable.

Pinned production OpenAPI 1.5.1 checked October 7, 2026: DispatchUnitResponsePayload / IncidentUnitResponsePayload, ActionTacticPayload / ActionPayload, AidPayload and related enums. Reference excerpt/provenance: modules/neris-reporting/data/response-reference-1.5.1.json. Official source: https://api.neris.fsri.org/v1/docs.

Only a subset of the official unit fields is captured. Staging, transport, patient/medical response details, geographic points, full action union mapping, external timestamp offsets/seconds/DST ambiguity, full schema/conditional validation, department/unit registry verification, approval and external submission remain future work. No Active911 device/response requests or credentials are used. Existing free-text aid and action summaries remain working notes and are not silently converted into official structured facts.

## Verification

Local checks exercise actual save/reopen and snapshot paths, rejected-save preservation, leading zeros, staffing zero, unknown facts, exact enum membership, official ID shape, malformed input, duplicate/oversized entries, dates and time ordering, cancellation contradictions, incomplete aid, stale forms, migration guards, and unchanged prior snapshots. Existing foundation, suggestion and readiness checks also run. SQLite adapts MySQL upsert syntax for local testing; hosted MySQL migration acceptance remains separate.

Desktop/mobile browser checks cover saved fields, add/remove entries without reused indexes, unique labels, responsive width and script errors. After upload, verify the fictional Site Admin and EMA test drafts save/reopen and agency isolation remains intact. Positive hosted completeness still needs an officially enrolled reporting entity.

## Hosted verification — October 7, 2026

Chrome on LaptopX showed System Updates current and the new response form under both accounts. Fictional Test incident 125 saved/reopened a unit timeline, zero staffing, non-emergency response, selected action and explicit no aid. Fictional Test incident 126 saved/reopened a canceled-en-route unit, no-action reason, and aid from a named fictional partner with the official ID left unknown. Existing call numbers/times and final types were preserved.

The agency account received 422 for a canceled unit with an on-scene time, then reopening showed the prior facts unchanged. Opening the unshared Site Admin test report returned 404. No enrollment, official identifiers, external provider calls or submissions were changed.

Hosted testing found the response script requested from assets instead of public/assets, so add/remove buttons did not execute. The corrected view uses public/assets/neris-response.js?v=2. Upload the script-path patch directly to site root; no migration is needed for this correction. Local actual-render coverage now checks that prefix. Hosted add/remove verification remains pending until the corrected view is uploaded. Proof: outputs/neris-response-agency-hosted-verified-20261007.png.

The compact-actions patch includes that same script-path correction. Local UI checks verify directly visible single-action checkboxes, radio selection, unchanged submitted action codes, saved selections, multi-column desktop rendering and phone width. Hosted layout acceptance remains pending after upload.
