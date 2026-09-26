# Active911 / CAD Intake 0.5.0-alpha

This candidate defines the offline provider-adapter boundary. It does not contact Active911, accept a credential, schedule or execute polling, import a preview, send an alert, or create an incident.

## Included

- `cad-envelope-v1` normalized JSON contract for provider event identity, lifecycle, agency, pagegroup, units, CAD code, call type, priority, location, dispatch time, and details.
- Bounded validation for JSON shape, text lengths, coordinates, timestamps, and lifecycle values.
- Recursive removal of common credential-like keys before preview storage.
- Per-connection readiness state, future polling interval, checkpoint hash, backoff, failure, and next-run fields. Polling is hard-disabled in this milestone.
- Offline diagnostics that require a disabled credential-free connection and make no network request.
- Sanitized dry-run previews that evaluate existing connection routing without creating a CAD event.
- Audit records for diagnostics and previews without storing raw credentials.

## Fictional envelope example

```json
{
  "event": {
    "provider_event_id": "TEST-ADAPTER-1",
    "lifecycle_state": "new",
    "agency": "EMA",
    "pagegroup": "CERT",
    "cad_code": "TRAINING",
    "call_type": "TRAINING ALARM",
    "priority": "ROUTINE",
    "address": "100 TEST ST",
    "city": "EXAMPLE",
    "units": ["TEST1"],
    "dispatched_at": "2026-09-25T19:00:00-04:00"
  }
}
```

Use fictional or fully sanitized data only.

## Hosted acceptance

1. Upload the update and apply module migration `006_provider_adapter_contract.sql`.
2. Confirm Active911 / CAD Intake reports `0.5.0-alpha`, Healthy, zero pending migrations, and zero failures.
3. Confirm every connection remains Disabled with credential state `none`.
4. Run **Offline adapter diagnostic** for a disabled fictional connection. Confirm status `offline ready`, polling `Disabled`, contract `cad-envelope-v1`, and a message stating no network request occurred.
5. Submit the fictional envelope above through **Sanitized provider-envelope dry run**. Confirm the recent preview shows its provider event ID and the expected routing explanation, but the CAD review queue count does not increase.
6. Repeat with a fictional `access_token` property. Confirm the preview lists that field as removed and does not display or store its value.
7. Submit malformed JSON, an unsupported lifecycle, an invalid coordinate, and a missing provider event ID. Confirm each is rejected without a 500 error or preview record.
8. Confirm no scheduled Active911 job is registered or enabled, no next poll is assigned, and no provider request, outbound alert, or incident action occurs.
