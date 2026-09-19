# Current weather alerts on the Operational Map

Weather and Alerts 0.4.0-alpha stores validated current NWS Polygon and MultiPolygon geometry. Operational Mapping 1.6.0-alpha can display that locally stored geometry without contacting NWS when a user opens the map.

The **Current weather alerts** selector supports all mappable alerts, Extreme and Severe alerts, warnings, watches, advisories, or a hidden layer. Polygon fill and outline colors follow severity. Clicking a polygon shows the alert name, severity, headline, affected area, expiration, freshness warning when applicable, and a link to Weather & Alerts.

Both `mapping.view` and `weather_alerts.view` are required. If Weather & Alerts is disabled, its geometry migration is pending, or the reader lacks permission, the weather selector is disabled. Alerts with missing, unsupported, invalid, or oversized geometry remain available in Weather & Alerts but are not guessed or mapped. The layer never creates an incident or changes EOC status.

## Upgrade order

1. Upload both module updates with paths preserved.
2. Apply Weather and Alerts migration `005_map_geometry.sql` and reactivate Weather and Alerts.
3. Apply Operational Mapping migration `006_weather_alert_layer_changelog.sql` and reactivate Operational Mapping.
4. Run the Weather & Alerts poll once so existing active alerts receive current geometry.

## Hosted acceptance

1. Verify users with both permissions see the selector and users without `weather_alerts.view` do not receive alert geometry.
2. Confirm All, Extreme and Severe, Warnings, Watches, Advisories, and Hide behave correctly.
3. Open a polygon and confirm escaped provider text, expiration, area, and internal detail link.
4. Confirm stale data displays a warning and opening the map makes no NWS request.
5. Confirm an active alert with null geometry remains on Weather & Alerts but does not appear on the map.
