# Home weather alerts — Weather and Alerts 0.3.1-alpha

The authenticated Home dashboard now displays a compact summary from the existing Weather and Alerts module. It does not contact NWS when Home is opened. The scheduled importer remains responsible for refreshing the locally stored alert table.

The panel shows up to three highest-priority active `Actual` NWS alerts, their severity, affected area and expiration, plus the full active count and a link to Weather & Alerts. It distinguishes no active alerts, stale data, disabled polling, unavailable data and accounts without `weather_alerts.view`. Stale data is not listed as if current. Provider text is escaped.

This update does not change public alert publication, acknowledgment, polling frequency, incident creation, EOC status or notification behavior.

## FTP update

1. Back up the application and database.
2. Deactivate Weather and Alerts, upload the extracted ZIP contents over the application root with paths preserved, and apply module migration `003_home_dashboard_alerts_changelog.sql`.
3. Reactivate Weather and Alerts and confirm version 0.3.1-alpha, zero pending migrations and healthy status.
4. Confirm the ready-for-testing changelog entry. It may be released after hosted acceptance.

## Acceptance

With a role that has `weather_alerts.view`, verify Home when there are active alerts, no alerts and stale data. The Home count must match the complete Weather & Alerts active list; only the three highest-priority alerts appear on Home. Confirm area, expiration and subfolder-safe full-list link. Verify a role without the permission sees no alert details. Confirm loading Home does not update the provider check time or create a scheduled-job run. Test desktop and mobile layouts. Use official NWS information for comparison; local synthetic checks are not proof of live provider accuracy.
