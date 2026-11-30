# NERIS coverage audit — October 8, 2026

## Current scope — operator decision November 30

Incident Reporting **1.0.0** supports local drafts, structured reference fields, local checks, agency review and saved non-submittable packages. Component release is limited to these workflows. It does not certify the pinned references as current provider requirements. The field-mapping screen is a reference view with explicit mapping limits. No provider enrollment, official reporting, network submission or automatic module activation is included. Six PHP suites plus foundation/preparation browser suites passed during graduation; remaining independent-user hosted acceptance is not represented as completed.

The later operator decision supersedes the submission decision below: official reporting will not be used. The existing module is relabeled **Incident Reporting** for local preparation and review. Official submission/authentication/provider enrollment work is removed from the active roadmap. Technical NERIS reference names and existing identifiers remain for compatibility and provenance; packages remain non-submittable. This is a naming/scope change, not a claim of official compliance or a version graduation.

## November 30 scope decision

The operator selected **official submission when provider access is available**, rather than graduating local-only preparation as the finished module. Retain Alpha status and `submittable=false` until integration authentication, authorized department identity, current provider schema/mapping, submission receipts, uncertain outcomes/reconciliation and independent hosted roles pass acceptance. Foundation (44 checks) and readiness (37 additional checks) passed again locally November 30; SQLite adapters are not provider acceptance.

Authoritative starting points: [technical references](https://neris.atlassian.net/wiki/spaces/NKB/pages/152109057/Article+NERIS+Technical+References), [official API documentation](https://api.neris.fsri.org/v1/docs), and [official client](https://github.com/ulfsri/neris-api-client). The client documents a separate test endpoint and warns that test credentials cannot authenticate against other environments. Confirm provider access and department scope before introducing submission transport; do not assume personal login credentials are integration credentials or transmit operational records during development.

This is an implementation inventory against the pinned official OpenAPI 1.5.1. It is not a compliance finding or provider acceptance result. Core 100 adds offline structural and local semantic checks plus a prepared report package. Source: https://api.neris.fsri.org/v1/openapi.json.

| Area | Local implementation | Remaining work |
| --- | --- | --- |
| Agency ownership / identity | Separate agency drafts, official Entity ID and enrollment checks | Hosted official-identity acceptance and provider enrollment |
| Incident types | Versioned catalog, primary type, reviewed suggestions | Mapped and locally checked; hosted/provider acceptance pending |
| Dispatch | Reviewed call times, timezone and run number | Core 100 adds optional dispatch fields/comments/tactic times; hosted/provider time acceptance pending |
| Locations | Structured incident/dispatch addresses, reviewed coordinate pairs, WGS84 GeoPoint preparation and primary location use (Core 098) | Core 100 adds address fields, aliases/attributes and WGS84 boundary entry; hosted geometry acceptance pending |
| Unit responses | Separate unit entries, staffing, times, local tasks/actions and medical/transport timelines (Core 099) | Official IDs still require agency confirmation; staging/point mapping and local date/identity/time checks built in Core 100; hosted/provider acceptance pending |
| Actions / aid | Agency actions and aid entries | Distinct IDs, self-aid exclusion, non-fire-agency aid entry and local rules built; hosted/provider acceptance pending |
| Fire | Core fire location/origin, water and investigation facts | Offline nested structural checks and local rules built; hosted/provider acceptance pending |
| Alarms / suppression | Five protection groups, conditional questions | Offline structural and applicability checks built; hosted/provider acceptance pending |
| Medical | MedicalPayload care evaluation, status, transport, report reference | Mapped with local structure/time/applicability checks; hosted/provider acceptance pending |
| Hazardous situations | HazsitPayload evacuation/outcome, ChemicalPayload and ReleasePayload | Mapped with local structure/release/applicability checks; hosted/provider acceptance pending |
| Incident base | Agency incident number, people present, animals rescued, displacement counts/causes, narratives and homelessness response (Core 094); primary location use and point preparation (Core 098) | Mapped with optional boundary entry and local checks; hosted/provider acceptance pending |
| Casualties / rescues | Structured person entries, casualty/rescue branches, firefighter-only details and explicit none decision (Core 095); old working text remains separate | Mapped with local structure/person-branch checks; hosted/provider acceptance pending |
| Exposures | Agency entries with internal/external detail, reviewed locations, damage, displacement and location use (Core 096) | Mapped locations/points/optional boundaries; hosted/provider acceptance pending |
| Additional hazards | Electrical/stored-energy and power-generation lists, CSST facts and medical-oxygen presence branches (Core 097) | Mapped with local conditional checks; hosted/provider acceptance pending |
| Review | Snapshot-bound local request/review/return/reopen history | Hosted agency-role acceptance and any separately requested reviewer-separation policy |
| Submission | No transmission; snapshots explicitly non-submittable | Read-only base/location/type/dispatch/unit/actions/aid/fire/medical/hazsit/protection/casualty/exposure/hazards preview built; remaining canonical IncidentPayload builder, offline official-reference structural checker built; remaining semantic validation, mapping coverage, submission/authentication, receipts, retry/idempotency and reconciliation |

IncidentPayload requires base, incident_types and dispatch. The required base fields are department_neris_id, incident_number and location. Optional modules still have required nested fields when present, and conditional requirements apply. Local completeness does not establish whole-schema validity.

Actual 1.5.1 properties include fire_detail and hazsit_detail (singular), while the embedded source prose calls them fire_details and hazsit_details. A future external builder must follow the actual property definitions. Current confirmed_* snapshot keys are local evidence, not a submission envelope.

Next: complete deferred hosted agency/site checks, then separately authorized provider submission lifecycle work. Core 100 is included in the current clean-install baseline; it is no longer a pending local installation prerequisite. Immutable local packages include the canonical incident payload, structural/local-rule blockers, current review state and preparation fingerprints; submittable and schema_verified remain false. Local readiness does not establish official reporting compliance. IncidentAnalysisPayload and provider CRUD/entity management are outside this report-preparation increment.

## November 19, 2026 local acceptance refresh

- All 35 non-native NERIS PHP suites passed, covering actual controller paths, agency boundaries, draft versioning, structured sections, readiness, local review, mapping and package preparation. These use isolated fixtures, including SQLite adaptations and dependency stubs; repeated foundation assertions are not counted as independent coverage.
- A fresh all-module installation of source `150faec`, with 116 core migrations, passed 33 native MySQL 8.4.13 main-draft checks. These include simultaneous first-create workers, stale drafts, CSRF and forged ownership rejection. Scheduled jobs and pseudo-cron remained disabled. The test injects a synthetic administrator identity and intercepts redirects; it is not login or provider acceptance.
- The native-rendered main form passed 18 checks after correcting its viewport setup to call `page.setViewportSize` explicitly and asserting the actual width. The earlier 15-check run passed viewport arguments to `context.newPage`, which did not apply them; that earlier run alone did not establish mobile coverage. Foundation, readiness, response, suggestions and preparation browser suites also passed after repairing two outdated fixture routers. Those routers previously returned HTML for the newer action/response JavaScript requests, producing `Unexpected token '<'`. The repaired foundation/readiness fixtures serve explicit local assets, use bundled Bootstrap, block unexpected requests and check desktop/tablet/phone widths.
- No application runtime, database schema or module release status changed in this refresh. NERIS remains Alpha. Official identity/enrollment, independent hosted role checks, current provider-schema compatibility, submission/authentication, receipts and retry/reconciliation remain separate gates. No report was transmitted to NERIS.

Reproduce the fixture checks with `php -d extension=pdo_sqlite -d extension=mbstring tools/dev/test-neris-foundation.php` and `tools/dev/test-neris-readiness.php`, followed by their matching `test-neris-*-ui.cjs` Node scripts. Native checks require a disposable all-module installation and the stage path argument to `tools/dev/test-neris-main-workflow.php`; its generated HTML is consumed by `tools/dev/test-neris-main-ui.cjs`. Never point these native fixture tools at operational data.
