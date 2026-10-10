# River alert levels and monitoring tile

Extract into site root. Apply the River Gauges module migration `002_gauge_alert_rules.sql` through System Updates before opening gauge pages. No dashboard database migration is needed.

Open Weather > River gauges > a gauge title > Alert levels and monitoring. Add named Advisory, Warning or Critical levels, at-or-above or at-or-below thresholds, and freshness limits. Thresholds bind to a measurement code, source, USGS sensor, and unit. Lake elevation references stay separate. Manual feet thresholds allow additional inches. Saved levels can be edited, disabled or deleted; deleting a gauge also deletes its levels.

Status is calculated from the latest saved observation, using its observation time rather than import time. Equality triggers a level. Missing or stale measurements cannot establish a current normal state. Fresh triggered levels take precedence; missing/stale sibling measurements remain identified. These are local agency monitoring thresholds, not official flood warnings. Notifications, incident creation, and persistent crossing history are deferred.

Add a River gauge monitoring tile in Site Administrator or agency dashboard settings. Agency tiles are fixed to their agency; site tiles may select an agency or use each viewer's authorized agencies. The tile shows up to 50 gauges, latest measurements, observation dates, alert status and provider check issues. Gauge titles link to individual views. Refresh uses saved data only and respects automatic dashboard refresh settings; it does not make USGS requests. Each viewer must have river gauge view permission and matching agency access. Disabled River Gauges/Weather returns an unavailable tile. No external sources are needed.

Validation: PHP syntax, 22 alert/status/scope/disabled-module checks, actual threshold controller save with no incident or email side effects, actual site and agency tile controller saves/refreshes, 27 river foundation checks, 13 manual conversion checks and 13 graph checks passed locally. Hosted desktop/mobile acceptance follows upload.
