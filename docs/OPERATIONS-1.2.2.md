# Operational records release 1.2.2

Version 1.2.2 adds the record-quality foundation needed before automated pager and Active911 ingestion.

## Included

- Durable `event_outbox` and delivery-attempt tables for later Google Chat, RSS, Active911, and pager integrations. This release records events; it does not send Google Chat messages or scan the audio folder yet.
- Administrator-editable footer text, copyright credit, and displayed revision.
- Incident unit narratives with draft/submitted states and preserved amendment history.
- Correctable activity entries with the original text and reason retained in revision history.
- Assignment completion with an end time.
- Operational, Exercise, Training, and Test classifications. Only Operational records appear in live dashboard metrics.
- Audited void and restore workflow for incidents and EOC activations. Records are never hard-deleted.
- Printable incident report containing the initial report, timeline, and submitted unit narratives.

## Acceptance check

1. Apply `004_operational_records.sql` from **System → Updates**.
2. Confirm **System Health** reports version 1.2.2 and zero pending updates.
3. Open **Footer settings**, save a revision label and copyright line, and confirm they appear at the bottom of authenticated pages.
4. Create a Test incident and confirm it is absent from operational dashboard counts.
5. Add and submit a unit narrative, amend it with a reason, and print the incident report.
6. Correct an activity entry and complete an assignment.
7. Void a test incident and test EOC activation. Confirm both leave normal lists and can be restored from their direct record pages by an authorized administrator.

## Event outbox boundary

Application actions publish structured events into `event_outbox` in the same database. Future delivery workers will claim pending events, write attempts to `event_deliveries`, retry transient failures, and mark successful deliveries. Sensitive events carry an internal or restricted visibility value so future integrations cannot export them without an explicit policy.
