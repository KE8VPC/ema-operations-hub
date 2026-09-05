# Weather and Alerts 0.2.0-alpha

This release adds a controlled path from the accepted internal NWS feed to the public home and adds per-user internal acknowledgment. Publication remains disabled by default.

## Upgrade

1. Back up the application and database.
2. Deactivate Weather and Alerts.
3. Upload the update with paths preserved.
4. Apply Core migration `029_weather_alert_publication.sql`.
5. Apply module migration `002_publication_and_acknowledgments.sql`.
6. Reactivate Weather and Alerts and confirm version `0.2.0-alpha`, zero pending migrations, zero failures, and healthy status.
7. Open Weather and Alerts Settings and review the Public-home alert publication card. Keep publication disabled for the first test.

## Acceptance

1. Confirm internal Active and History views still load and NWS polling remains successful.
2. Acknowledge one stored alert and confirm the acknowledgment is shown only for the current user and creates an audit event.
3. Confirm the public home has no NWS alert section while publication is disabled.
4. Configure minimum severity `Extreme`, a maximum of 3, and enable publication. Confirm only qualifying active, unexpired alerts appear.
5. Change the minimum to `Minor` and confirm the result remains bounded by the configured maximum.
6. Add an exact NWS event name to the exclusion list and confirm it is withheld. Confirm the same event in both lists is rejected.
7. Confirm official links open `api.weather.gov` in a new tab.
8. Disable the polling job or allow the successful-poll timestamp to become stale in a test environment. Confirm alerts are withheld and the configured unavailable notice appears.
9. Disable the unavailable notice and confirm stale alerts remain withheld without exposing a provider error.
10. Confirm no incident, EOC activation, public local notice, map record, webhook, email, or SMS is created.

Situational Awareness tiles, map polygons, incident/EOC/SITREP relationships, and outbound notifications remain deferred.

## Acceptance result

Hosted acceptance completed on 2026-09-04. Core 1.3.17 and Weather and Alerts 0.2.0-alpha were uploaded and migrated successfully. Internal acknowledgment, disabled-by-default public publication, severity and exact-event filters, bounded output, stale and expired alert withholding, public provider messaging, official NWS links, audit logging, and module health checks operated as intended. No incident, EOC, map, or outbound-notification action was introduced.

Apply Core migration `030_finalize_weather_alerts_0_2_0.sql` to publish the accepted 1.3.17 changelog entry as Released.
