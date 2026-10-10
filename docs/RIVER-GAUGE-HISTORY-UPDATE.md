# River gauge history

Extract into the site root. No new migration is required; the River Gauges foundation must already be installed.

Choose a Start date and a 24-hour, 72-hour or seven-day period to view older saved observations. Leave the date blank for recent readings.

For a USGS gauge you can manage, open Import older USGS readings, choose a date, and press Import day and view graph. Each import retrieves one local calendar day of water level and streamflow. Repeat for additional dates. Existing USGS readings are refreshed without duplicates; manual observations remain separate.

Requests are bounded to two provider calls, 1,000 observations per measurement and 2 MiB per response. Oversized results fail without saving a partial day. Graphs display the newest 1,000 saved observations per gauge in the selected period; choose a shorter window when the limit notice appears. Historical import does not change scheduled polling settings or its latest-check status.

Agency update scope, module activation, manage permission and CSRF protection apply. No USGS data is modified.

Validation: PHP syntax and 13 graph checks passed. A live historical API query returned 97 stage observations for USGS-04193500 on October 1, 2026, with the expected station and parameter and no next page. Hosted import/save acceptance remains to be checked after upload.

Official API: https://api.waterdata.usgs.gov/ogcapi/v1/collections/continuous/schema?f=html
