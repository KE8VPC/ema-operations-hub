# Wind and conditions

This is an agency-controlled subsection of Weather. It uses the free NWS API
for nearby station discovery, saved station observations and hourly forecasts.
Manual readings remain separate. It does not calculate chemical dispersion,
hazard distances or evacuation zones.

## Install and configure

1. Extract the update ZIP into the existing site root.
2. Open System Updates and apply the **Weather** module migration
   wind-conditions--001_wind_conditions.sql.
3. Enable Weather at site level and for the agency. Wind and conditions is a
   Weather subsection, not a separate top-level module card.
4. Open Module administration, Weather, choose the agency if needed, and open
   Wind and conditions. Save its agency availability.
5. Open Monitoring location and station settings. Enter latitude and longitude
   from a known location or incident map. Save the location before discovery.
6. Discover stations. Select up to 20 and save selections. Previously selected
   stations remain selected when discovering another location.
7. Open Wind and conditions and check individual stations. Forecast wind has
   its own check button and is displayed separately.
8. For automatic observations, enable agency monitoring, the shared
   **NWS wind observation checks** job, and hosting cron or pseudo-cron.
   The job starts disabled and checks two stations per run, every five minutes.
   Larger lists take more runs. Shared stations are fetched once and may
   continue updating when another active agency monitors them.
9. Assign wind.view and wind.manage to appropriate agency roles. Existing
   Agency Administrator and System Administrator role templates receive both.
   Fixed snapshots also require the existing weather.snapshots permission.

## Reading the display

- Speed and gust are displayed in mph. NWS units are converted before saving.
- Wind direction is **where wind comes from**. A west wind travels east.
- Downwind arrows appear only for current, known, non-calm station readings
  and recent known manual readings. Dots identify other selected stations.
- Current means within the agency's configured age limit; it is not a claim
  that a measurement was taken at the moment the page was opened.
- Missing fields remain Unknown. Calm, Variable and Unknown are distinct.
- Provider failures retain earlier readings and label the failed check.
- Station timestamps and coordinates remain visible. A nearby station may
  not represent wind at the incident, particularly around terrain/buildings.
- NWS can delay observations; airport reporting intervals vary. Frequent
  checking does not guarantee a newer measurement.
- Forecasts retain their update time, valid periods and location. They are
  never stored as station observations. Failed checks preserve earlier
  forecasts, and older forecasts remain labeled.

## Manual readings, dashboards and reports

Enter speed, optional gust, direction status, location, observation time and
observer/instrument. Use Calm only for zero wind speed; Variable or Unknown
does not establish a downwind bearing. Managers can delete invalid manual
readings by typing DELETE. This does not alter already saved evidence.

Add a Wind and conditions dashboard tile for an authorized agency. It displays
up to five of that agency's selected stations. Automatic tile refresh reads
cached observations, never the external NWS feed. Shared dashboard access
does not grant another agency's wind configuration access.

Save fixed wind evidence into the Weather snapshot library. It includes
station readings, the 20 latest manual measurements, forecast periods and
station speed/gust graphs. Review locations and timestamps before attaching
the copy to an incident, draft SITREP or EOC activation. Snapshot charts cover
up to 100 latest readings per station within 72 hours to keep report size
bounded; the live page graphs use up to 500. Gaps over three hours break lines.
Later feed checks and manual deletions do not change saved copies.

## Source and verification

NWS API documentation: https://www.weather.gov/documentation/services-web-api

The identifying User-Agent is OPSHUB Wind Conditions. Requests use fixed
HTTPS NWS endpoints, verified TLS, validated links, public-address DNS
pinning, no redirects, an eight-second timeout and a two-MiB response limit.
Station refresh is throttled to once per minute across agencies.

Local parser/MySQL tests cover unit conversion, missing/calm/variable wind,
unsafe links, time validation, agency isolation, failure retention, deletion,
history and fixed evidence. Weather regression tests cover actual component
inheritance, agency opt-out and scheduler pause behavior. Their temporary
test copy matches the byte endings of older copied Weather migrations; no
previously applied repository SQL was changed.

Read-only live checks successfully discovered stations, parsed an observed
wind measurement and parsed 24 hourly forecast periods. A station with missing
wind data remained Unknown. Desktop and phone layouts and map initialization
passed local headless Chrome checks. Hosted role, cron, dashboard refresh and
report-print acceptance remain after upload.
