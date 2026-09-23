# Active911 / CAD Intake 0.2.0-alpha

This cumulative offline candidate adds reviewed operational workflows to the accepted 0.1.0-alpha foundation. It still contains no live Active911 adapter, credentials, network request, scheduled job, automatic incident creation, SNPP, or outbound alert action.

## Added

- Exact external call-type and priority mappings with reviewer override.
- Parsed owner/participant proposals for multi-agency fictional fixtures.
- Possible-duplicate review using matching CAD number or same organization/address within twelve hours.
- Explicit creation of a locally controlled incident after review and permission checks.
- Optional accepted mutual-aid proposals without automatic incident sharing.
- Reviewed CAD update/cancellation append to incident activity; authoritative incident fields are never silently overwritten.
- Confirmed unlink/relink with retained action history.
- Immutable review actions and revision counts on the event page.

## Hosted acceptance

1. Upload the cumulative FTP package, then apply module migration `002_reviewed_incident_workflow.sql` and reactivate the module.
2. Confirm module version `0.2.0-alpha`, zero pending migrations, and healthy offline status.
3. Create fictional agency, call-type, and priority mappings.
4. Import an initial fictional event and confirm mapped defaults can be overridden before incident creation.
5. Create and link the incident. Confirm the CAD panel appears and the event cannot silently change incident ownership, type, priority, location, narrative, status, classification, participants, or access after creation.
6. Import a changed fixture with the same fictional ID. Confirm it becomes a revision of the existing event.
7. Explicitly append the reviewed update and confirm a timeline entry appears.
8. Import a fictional cancellation and confirm it does not close or void the incident; appending it creates a significant timeline entry only.
9. Create a possible duplicate fixture and confirm the candidate warning and acknowledgment are required before creating another incident.
10. Test a stacked fictional agency value such as `FICTIONAL_FIRE+FICTIONAL_EMS`; confirm mapped participant proposals appear and unmapped values remain clearly unresolved.
11. Unlink and relink the event, supplying a reason, and confirm history remains visible.
12. Verify a restricted account cannot see events or incidents outside its authorized organizations and cannot view raw payloads without `active911.raw`.

All fixtures must remain fictional. Hosted acceptance establishes only the offline reviewed workflow, not compatibility with an Active911 production API or message stream.

## Acceptance result

Hosted acceptance completed on 2026-09-23. The operator confirmed the cumulative `0.2.0-alpha` workflow passed after the PHP syntax hotfix. This acceptance covers the fictional offline workflow only; it does not establish live Active911 API, mailbox, webhook, credential, provider-rate-limit, or outbound-alert compatibility.
