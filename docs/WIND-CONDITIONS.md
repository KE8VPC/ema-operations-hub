# Wind and conditions

This is an agency-controlled subsection of Weather. It uses the free NWS API
for nearby station discovery, saved station observations and hourly forecasts.
Manual entry controls are retired; historical records are retained. It does not calculate chemical dispersion,
hazard distances or evacuation zones.

## Install and configure

1. Extract the update ZIP into the existing site root.
2. Open System Updates and apply the **Weather** module migration
   wind-conditions--001_wind_conditions.sql.
3. Enable Weather and its Wind and conditions section. Wind and conditions is a
   Weather subsection, not a separate top-level module card.
4. Open Module administration, Weather, then Wind and conditions. Settings use
   the installation's configured agency without an agency selector.
5. Open Monitoring location and station settings. Find a U.S. ZIP code, use
   the device-location button with browser permission, or enter latitude and
   longitude manually. Save the location before discovery.
6. Discover stations. Select up to 20 and save selections. Previously selected
   stations remain selected when discovering another location.
7. Open Wind and conditions and check individual stations. Forecast wind has
   its own check button and is displayed separately.
8. For automatic observations, save automatic monitoring and its job controls
   in Weather administration, and configure hosting cron or pseudo-cron.
   The job checks two stations per run, every five minutes by default.
   Larger lists take more runs. Disabled Weather/Wind monitoring does not poll.
9. Assign wind.view and wind.manage to appropriate agency roles. Existing
   Agency Administrator and System Administrator role templates receive both.
   Fixed snapshots also require the existing weather.snapshots permission.

## Reading the display

- Speed and gust are displayed in mph. NWS units are converted before saving.
- Wind direction is **where wind comes from**. A west wind travels east.
- Downwind arrows identify known, non-calm station readings. Current arrows
  are blue; historical bearings are gray/dashed and explicitly labeled.
  Dots identify readings whose bearing is withheld, with the reason shown.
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

## Maps, dashboards and reports

Maps includes Wind stations when the user can view Wind and monitored stations
are configured. It opens the same selected-station map available from Wind and
conditions. Opening either page does not poll NWS. Manual entry, deletion and
reading-list controls are removed; historical rows and saved evidence remain.

Add a Wind and conditions dashboard tile for the configured agency. It displays
up to five selected stations. Automatic tile refresh reads cached observations,
never the external NWS feed. Existing permissions and agency boundaries apply.

Save fixed wind evidence into the Weather snapshot library. It includes
station readings and speed/gust graphs. Forecasts are excluded unless Include
forecast is selected. New snapshots exclude historical manual measurements.
Review locations and timestamps before attaching
the copy to an incident, draft SITREP or EOC activation. Snapshot charts cover
up to 100 latest readings per station within 72 hours to keep report size
bounded; the live page graphs use up to 500. Gaps over three hours break lines.
Later feed checks do not change saved copies.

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
