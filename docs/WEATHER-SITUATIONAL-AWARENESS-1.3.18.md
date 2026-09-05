# Weather Situational Awareness 1.3.18

Core 1.3.18 connects the stored internal NWS alert lifecycle to configured Situational Awareness profiles. Weather and Alerts 0.3.0-alpha provides the permission-aware data contract. Situational Awareness 0.4.0-alpha adds an Internal Weather & Alerts tile type.

The integration is read-only. It does not create incidents, change EOC activation or public-home settings, publish alerts, update maps, or send email, SMS, or webhook notifications.

## Upgrade

1. Back up the application and database.
2. Deactivate Weather and Alerts and Situational Awareness.
3. Upload the package with paths preserved.
4. Apply pending Core migration `030_finalize_weather_alerts_0_2_0.sql`, which was intentionally held for this combined update.
5. Apply Core migration `031_weather_situational_awareness.sql`.
6. Under Modules, apply Situational Awareness migration `003_internal_weather_alert_tile.sql`.
7. Reactivate Weather and Alerts, then Situational Awareness.
8. Confirm Core `1.3.18`, Weather and Alerts `0.3.0-alpha`, Situational Awareness `0.4.0-alpha`, zero pending migrations, zero failures, and healthy module status.

## Acceptance

1. Open Situation Dashboard Settings and add an `Internal Weather & Alerts` tile to one profile.
2. Confirm existing external tiles, sources, order, rotation, refresh, and enlargement behavior remain intact.
3. With a user who has both dashboard and weather viewing permissions, confirm the portal and wallboard show active alert count, highest severity, summaries, and the internal Weather & Alerts link.
4. Confirm the tile shows a normal state when no current alerts exist.
5. In a test condition, disable polling and confirm the tile reports unavailable without exposing an exception.
6. In a test condition, make the last successful poll stale and confirm the tile reports stale and withholds alert details.
7. Use an account that can view the dashboard but lacks `weather_alerts.view`; confirm the tile shows a restricted state and no alert details or internal link.
8. Deactivate Weather and Alerts and confirm the dashboard remains usable while the tile reports unavailable.
9. Confirm no incident, EOC activation, public notice, map record, webhook, email, or SMS is created.

## Acceptance result

Initial hosted acceptance completed on 2026-09-04. Core 1.3.18, Weather and Alerts 0.3.0-alpha, and Situational Awareness 0.4.0-alpha uploaded, migrated, activated, and displayed the internal weather tile as intended. The current layout was accepted as a functional checkpoint; visual refinements may be made in a later non-foundational update. Apply Core migration `032_finalize_weather_situational_awareness.sql` to publish the 1.3.18 changelog entry as Released.
