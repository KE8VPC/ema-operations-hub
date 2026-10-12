# Active911 explicit unit-time prefilling

Extract this cumulative update into the existing site root. No new migration is added. Earlier Active911 migrations 015, 016 and 017 must already be applied.

## Review and use times

Open a saved Active911 call. **Explicit unit response blocks** shows Dispatched, Enroute and On Scene times directly below standalone unit headings. Metadata or narrative ends the block. Timestamped narrative is never treated as a unit heading; ACK/ONS shorthand remains excluded.

Link the call to an authorized incident. In the NERIS reporting agency response, select **Add unit**. If the user can edit that agency report and view the Active911 source, **Use explicit unit times from a linked Active911 call** offers blocks mapped to that agency through the unit directory. Select a source to fill a new, editable form. Only local mapped units are offered; outside agencies, unresolved assignments, other agencies and unlinked calls are excluded.

Check the date and times. Time-only entries use the saved call dispatch date in the site timezone. No current-date fallback or automatic midnight rollover is inferred. Missing dates prevent prefilling. Correct dates manually for responses across midnight. Repeated conflicting fields remain blank and are identified in the source panel.

Confirm whether the unit actually responded and enter its actions separately. Prefilling does not save or confirm a response, choose actions, set reportability or send a report. Saving uses the existing agency/unit workflow and duplicate-unit protection. Existing entries are not automatically prefilled or overwritten.

The source block and source-call identity are saved with the unit entry. Later unit edits preserve that source while allowing reviewed time corrections. If linked-call data or its agency mapping changes after loading, reload the source before saving. If an entry already exists, open that entry and review any new times manually.

For the mixed CERT example, only its first clearly associated Dispatched time is used. The following LATITUDE line ends the block; repeated summary dispatch, WS, ACK, Enroute and On Scene text is not assigned to CERT or inferred to belong to another unit.

## Validation and remaining work

19 local checks cover structured blocks, mixed summaries, ignored shorthand, conflicting values, dates, linked sources, agency filtering and stale-source hashes. Six MySQL temporary-table checks cover source retention, corrected fields, optimistic revisions and report ownership. PHP syntax and package hashes passed. Hosted acceptance remains pending.

Remaining work includes final agency participation/report-ownership clarity and routing acceptance with related dispatch payloads. No automatic reporting submission or outside-agency report is created by this update.
