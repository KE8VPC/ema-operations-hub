# Active911 / CAD Intake 0.4.0-alpha

This milestone adds a fictional/offline routing and cross-feed deduplication engine. It does not contact Active911, accept a live credential, schedule polling, send alerts, or create incidents automatically.

## Resolution order

1. Active exact-match agency, pagegroup, unit, or CAD-code rules in ascending priority order.
2. A matching shared-account catalog member with a default local organization.
3. The connection owning organization, when the connection is organization-specific.
4. The connection fallback rule.
5. Unmatched administrator review.

Every import records the evaluated context, selected organization, matching rule or member, resolution type, and plain-language explanation. The same provider event or CAD number seen through multiple fictional connections is consolidated into one CAD review record while retaining a source observation for each connection.

## Hosted acceptance

1. Upload the update and apply `005_offline_routing_decisions.sql` under **System > Modules**.
2. Confirm Active911 / CAD Intake reports `0.4.0-alpha`, zero pending migrations, zero failures, and Healthy status.
3. Open **Administration > Active911 / CAD settings** and confirm all connections remain Disabled with credential state `none`.
4. Import a unique fictional event through the shared connection with `AGENCY: EMA`; confirm the explicit EMA rule selects Auglaize All Call and records the reason.
5. Import a unique fictional event through the shared connection with pagegroup `CERT`; confirm the CERT rule selects CERT.
6. Import a unique fictional event with no specific match; confirm the fallback selects Dev Test.
7. Re-import the same fictional provider event ID through another fictional connection, if available; confirm it is consolidated with the existing review record and retains both source observations.
8. Confirm no incident is created until an authorized reviewer explicitly selects **Create and link incident**.
9. Confirm no provider request, mailbox poll, outbound alert, or automatic incident action occurs.

Use fictional values only. Live OAuth and polling remain deferred until an authoritative provider contract and approved safe test path are available.
