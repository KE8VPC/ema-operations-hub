# Active911 / CAD Intake 0.1.0-alpha

This development candidate is a disabled-by-default, receive-only foundation. It does not contain a live Active911 API client, mailbox poller, webhook, SNPP sender, alert sender, production credentials, or automatic incident creation.

## Included

- Separate module permissions for viewing events, reviewing events, managing mappings/fixtures, and viewing restricted raw payloads.
- Protected raw payloads plus normalized dispatch fields and immutable payload revisions.
- Offline parsers for documented StandardA (`NATURE;ADDRESS;CITY;DETAILS`) and Cadpage-style fields.
- Payload-hash replay protection and CAD/event-ID update correlation.
- External-agency-to-organization mapping without automatic access grants.
- Organization-scoped event lists, review details, dismissal, and permission-checked links to existing incidents.
- Linked dispatch information on the incident page without overwriting authoritative incident fields.
- No scheduled job and no network request.

## Install and acceptance

1. Back up the application and database.
2. Upload the update with paths preserved.
3. Open System > Modules and apply `active911-cad/001_receive_only_foundation.sql`.
4. Activate **Active911 / CAD Intake**. Confirm version `0.1.0-alpha`, zero pending migrations, and healthy offline status.
5. Grant `active911.view` and, where appropriate, `active911.review` to a fictional test role. Keep `active911.raw` limited to trusted administrators.
6. Under Administration > Active911 / CAD settings, create a mapping for a fictional agency key.
7. Import a clearly fictional Cadpage payload. Confirm its normalized fields, mapped organization, pending review state, and protected raw-data boundary.
8. Import the exact fixture again and confirm it is rejected as a duplicate. Change its details while keeping the same fictional ID and confirm it updates the existing event and records a revision.
9. Link it to an authorized fictional incident. Confirm it appears on that incident without changing the incident owner, title, location, narrative, classification, or participants.
10. With a restricted account, confirm events outside its organization scope and raw payloads are unavailable.

Do not use real production messages, credentials, mailboxes, endpoints, or identifiers for this alpha. Hosted acceptance proves only the offline workflow; it does not prove Active911 API compatibility.
