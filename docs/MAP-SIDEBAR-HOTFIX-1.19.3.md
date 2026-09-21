# Operational Mapping 1.19.3-alpha sidebar hotfix

This file-only hotfix corrects a shared map-view rendering failure after provider records adopted expiration-based lifecycle handling. Current weather and OHGO records no longer need a per-record `is_stale` property, while the map sidebar had continued reading that optional property as required. On PHP installations that promote warnings to exceptions, rendering stopped inside the first affected sidebar item and placed the standard 500 response inside the unfinished map layout.

The view now treats the compatibility field as optional. Public Conditions Preview, Incident & Damage, and Combined Operations use the repaired shared view. No schema migration, module migration, data change, or module reactivation is required. Refreshing the Modules page should show Operational Mapping 1.19.3-alpha.

## Hosted acceptance

1. Open Public Conditions Preview and confirm the map, complete sidebar, normal navigation, and footer render without an embedded 500 response.
2. Repeat on Incident & Damage and Combined Operations.
3. Confirm current weather and OHGO sidebar records appear without a stale badge merely because provider synchronization is delayed.
4. Confirm the map-layer selectors and sidebar item actions still operate.

## Hosted result

Accepted on the hosted test installation on 2026-09-20 as part of the cumulative Core 1.3.52 package. Public Conditions Preview, Incident & Damage, and the related shared map layout were accepted after the optional provider-staleness field was handled safely.
