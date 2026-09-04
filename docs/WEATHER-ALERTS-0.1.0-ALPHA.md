# Weather and Alerts 0.1.0-alpha

Status: Accepted on the hosted test installation on 2026-09-04.

Hosted verification confirmed Core 1.3.16, an enabled and compatible Weather and Alerts 0.1.0-alpha module, zero pending migrations, zero module failures, healthy status, functional settings and active/history views, successful manual and pseudo-cron NWS polling, UGC filtering, duplicate suppression, lifecycle expiration, and application-timezone display. The initial alert-list template parse error was corrected before acceptance.

This foundation reads active alerts from the official National Weather Service API and stores their lifecycle and revisions for authenticated operational users. It does not publish warnings, create incidents, alter EOC status, or send notifications.

## Installation

1. Back up the application and database.
2. Upload the update with paths preserved.
3. Apply Core migration `027_weather_alerts_foundation.sql`.
4. In System, Modules, apply Weather and Alerts migration `001_weather_alert_foundation.sql`.
5. Activate Weather and Alerts.
6. Grant its view or manage permissions to any appropriate non-system roles.
7. Open Weather and Alerts Settings. Enter the two-letter state or territory code and a monitored administrative email address.
8. Optionally enter six-character UGC county or forecast-zone codes. Leave this blank to retain all active alerts for the selected state.
9. Choose a polling interval of 120 to 3,600 seconds. Enable polling only after reviewing the scope.

For a real server cron job, run `php tools/poll-weather-alerts.php` on a schedule at least as frequent as the configured interval. The application scheduler prevents early or overlapping execution. Pseudo-cron can be enabled as a fallback from Scheduled Jobs.

## Hosted acceptance

1. Confirm Core shows 1.3.16 and has no pending Core migrations.
2. Confirm Weather and Alerts shows 0.1.0-alpha, has no pending module migrations, and is healthy.
3. Confirm a user without either module permission cannot open its routes.
4. Save an invalid state code, email, and UGC code separately; confirm each is rejected.
5. Save the real scope while polling remains disabled; confirm Run now is unavailable.
6. Enable polling and Run now. Confirm the provider result records a successful check without a 500 error.
7. Confirm active alerts match the configured scope and each official-source link opens `api.weather.gov`.
8. Run again and confirm identical alerts are counted as unchanged rather than duplicated.
9. If an alert update occurs, confirm its current record changes and a revision is retained.
10. Confirm Weather and Alerts appears under Scheduled Jobs and can be run by authorized administrators.
11. If pseudo-cron is enabled, confirm a later ordinary GET request can run a due job without delaying or breaking the page.
12. Review audit and protected application logs, module health, mobile layout, and subfolder URLs.

Public-home publication, map overlays, incident/EOC/SITREP linking, and outbound notifications are intentionally deferred until explicit publication and automation policies are implemented.
