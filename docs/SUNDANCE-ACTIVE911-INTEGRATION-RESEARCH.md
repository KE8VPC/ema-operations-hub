# Sundance dispatch and Active911 integration research

Reviewed October 7, 2026. Research only; no runtime or hosted settings changed.

## Confirmed vendor capabilities

Sundance lists Active911 on its official interfaces page:
https://www.sundance-sys.com/general-5

Sundance CAD supports call-taking, dispatch, call histories, unit logs, priorities, cross streets, geographic references, caller information, paging and multiple jurisdictions. Its regional dispatch product handles multiple agencies. These are product capabilities, not proof that every field reaches this county's Active911 feed:
https://www.sundance-sys.com/sundance-cad

Sundance MDT supports unit status timestamps such as en route, on scene and clear. Full CAD unit timestamps and Active911 device responses should remain distinct in Ops Hub:
https://www.sundance-sys.com/sundance-mdt

## Why county-specific interpretation matters

Active911 documents dispatch-specific message parsing. Therefore the received API fields reflect both the CAD output and Active911's parsing/configuration. A null API field does not establish that Sundance lacks the underlying information:
https://active911.atlassian.net/wiki/spaces/AED/pages/160956457

The county's export template, Sundance version and exact transport have not been independently verified. No public Sundance-to-Active911 field dictionary, export template or documented direct Sundance API suitable for Ops Hub was found in this review.

## User-confirmed observations to preserve

These meanings come from the user's examination of this county's live records; they are not established as universal vendor defaults:

- message.alert.cad_code: dispatch run / call-for-service number. Preserve as text, independently from the Active911 alert ID and Hub incident number. Scope future matching by source dispatch system and relevant date/time; a number alone may not be globally unique.
- Details XSTREET: cross streets; ignore an empty slash value. Prefer a populated dedicated cross-street field if confirmed in live samples, otherwise use the narrative label.
- Details WS: a routing/page-group indicator already used locally. Alias mappings must remain configurable.
- Details TOT: turned over to; parse as a handoff event, retain the original narrative line, and do not substitute it for unit dispatch/arrival time. Narrative timestamps without dates need date/overnight handling.
- place: may be a facility, owner or resident name. Keep it separate from address and city; do not assume it is safe or appropriate for titles, public summaries or notification subjects.
- Missing priority: local incident default Normal, preserving the empty source value. Implemented locally in the current priority patch; hosted acceptance remains separate.
- Keyword classification: configurable agency-owned phrase rules, exclusions, precedence, previews and automatic selection are now implemented locally. Hosted migration and acceptance remain separate; see ACTIVE911-KEYWORD-CLASSIFICATION.md.

## Updates and run reports

Active911 can discard duplicate messages, update an alert or pass each message through as a new alert. CAD-number matching is configurable. Its default update behavior can place changed information in notes rather than replacing structured fields. Account-specific support settings can change that behavior:
https://active911.atlassian.net/wiki/spaces/AED/pages/234324240/Duplicate%2BAlert%2BOptions

Run reports can contain additional information and can be delivered as separate alerts with distinct Active911 IDs. Updating the original call requires a CAD identifier and appropriate account settings. This is a possibility to inspect, not a confirmed cause of duplicates on the county installation:
https://active911.com/documentation/run-report/

## Recommended next investigation

1. Retain credential-redacted inspector samples for an initial call and later update/run report on the same dispatch reference.
2. Compare description, CAD code, cross streets, page groups, sent/received timestamps and response data across samples. Verify availability and meaning before mapping them.
3. Compare authorized Active911 response samples with the normalized records retained by Ops Hub to identify fields omitted or transformed during ingestion.
4. Keep extraction rules specific to a connection/dispatch format. Expose plain-English labels and previews to administrators.
5. If future reports need call-taking or unit-status times absent from Active911, keep those values unknown and investigate only authorized Active911 fields or responses. Direct Sundance access is outside the confirmed project boundary.

The Sundance CAD Bridge page describes other CAD systems feeding Sundance RMS; it does not document a Sundance-to-Ops-Hub export:
https://www.sundance-sys.com/sundance-cad-bridge

The official Active911 GitHub open-api wiki is archived and describes a 2013 API design. It should not be used to replace the functioning current OAuth flow:
https://github.com/active911/open-api/wiki

## Confirmed integration boundary

The project has no access to Sundance data and cannot obtain direct access. All call ingestion, incident creation and reporting must use authorized Active911 data. Sundance research is background context for interpreting dispatch messages, not a plan for a direct connector. Missing provider fields remain unknown until confirmed in Active911 responses.
