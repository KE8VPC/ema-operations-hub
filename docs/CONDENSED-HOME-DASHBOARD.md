# Condensed Home dashboard — Core 1.3.44

This update follows hosted acceptance of Core 1.3.43. It removes the Quick Actions card because those destinations already exist in permission-filtered navigation. It also replaces the full-width Weather Alerts panel with a compact right-column status card beside Latest Activity.

The compact Weather card retains the active count, highest severity, freshness/availability state, and link to the full Weather & Alerts page. Individual alert descriptions, areas, and expiration times remain on that full page. Needs Attention stays below the weather card. EOC status and clickable authorized metric cards are unchanged. Mobile continues to stack the cards vertically.

## FTP installation

1. Back up the application and database and confirm Core 1.3.43 is already installed.
2. Upload the extracted ZIP contents over the application root with paths preserved.
3. Apply Core migration `057_condensed_home_dashboard.sql` through System Updates.
4. Confirm Core 1.3.44 and zero pending Core migrations.

## Acceptance

On a desktop, verify there is no full-width weather panel and no Quick Actions card. Confirm Weather Alerts appears in the right column, with the correct count/highest severity or no-alert/stale/unavailable state, and opens the full page. Confirm Needs Attention remains below it and Latest Activity retains the wider left column. Verify metric links, EOC status, restricted-role visibility, and mobile stacking. This release changes layout only and must not alter permissions, poll NWS, or mutate operational records.
