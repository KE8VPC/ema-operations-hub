# Active911 / CAD Intake 0.3.1-alpha

This milestone adds a disabled-by-default multi-organization connection model. It does not contact Active911, perform OAuth, accept device codes, poll a mailbox, create incidents automatically, or send alerts.

## Included

- Organization-owned and dispatch-wide connection records.
- Multiple agencies, pagegroups, teams, and units under one shared provider account, including optional parent-child relationships and local-organization defaults.
- Fixed least-privilege scope declaration: `read_agency read_alert`.
- Explicit agency, pagegroup, unit, CAD-code, and fallback routing rules.
- Source-observation tables for associating one reviewed event with multiple feeds.
- Duplicate-proposal storage for future cross-feed deduplication review.
- Connection health/status fields and a credential-clearing disable action.
- Existing fictional fixture, review, agency isolation, and incident-link workflow remains intact.

## Hosted acceptance

1. Upload the update with paths preserved.
2. Open **System > Modules**, apply `003_multi_organization_connections.sql` and `004_shared_account_members.sql`, and reactivate Active911 / CAD Intake if necessary.
3. Confirm the module reports version `0.3.1-alpha`, zero pending migrations, and Healthy status.
4. Open **Administration > Active911 / CAD settings**.
5. Create one disabled organization connection with a fictional external agency ID. Confirm it displays Disabled, credential state `none`, adapter `offline_fixture`, and scopes `read_agency read_alert`.
6. Create one disabled dispatch-wide connection with no owning organization.
7. Add fictional agency and pagegroup routes to two different organizations, plus a fallback route. Confirm lower priority numbers are displayed first.
8. Under the shared connection, add a fictional EMA agency, CERT pagegroup, and CERT sub-team. Confirm the catalog shows their hierarchy and optional local organization.
9. Use **Disable and clear credential** and confirm the connection remains disabled without an error.
10. Import a fictional offline fixture and confirm the accepted review/link workflow still works.
11. Confirm no provider request, email poll, outbound alert, or automatic incident occurs.

Live OAuth and provider polling require a separately approved provider contract and safe acceptance plan. Do not enter production credentials during this milestone.
