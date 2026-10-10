# Home river gauge alerts

Extract opshub-home-river-alerts-update-20261009.zip into the site root.
No database migration is needed.

The signed-in Home Weather alerts box previously summarized NWS alerts only.
It now includes current local river gauge alert levels and links to their gauges.
The three highest gauge alerts are shown. Counts refer to gauges at a configured
level, not the number of alert rules. Missing or stale observations are identified
separately and cannot establish a current normal status.

River Gauges and its Weather dependency must be enabled, and the signed-in user
needs River gauge view permission and agency view access. Site Administrators with
that permission see all active agencies. Other users see authorized agencies only.
Dashboard tile gauge selections do not restrict this Home warning summary.
The public Home page is unchanged; internal gauge data is not published.

Home reads saved current observations and enabled alert levels. It does not poll
USGS, send emails or create incidents. Reload Home after entering a measurement or
a successful gauge check. NWS polling may be off while river monitoring still works.
The summary checks up to 100 enabled gauges with enabled levels; additional gauges
are explicitly flagged for review instead of reporting the whole site as normal.

Local tests passed for the actual Home controller/view, alert links and escaping,
current and stale readings, agency scope and disabled modules. PHP syntax and ZIP
contents were verified. Hosted acceptance remains to be checked after upload.
