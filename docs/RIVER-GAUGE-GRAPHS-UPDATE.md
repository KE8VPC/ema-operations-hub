# River-gauge graphs

Extract into the site root over the installed River Gauge Data update. No new migration is required. The earlier module foundation migration 001_river_gauges.sql must already be applied.

Open River Gauges and select Last 24 hours, Last 72 hours or Last 7 days, then Update graphs. The default is 72 hours. Graphs use saved observations only; this button does not fetch USGS data or enable polling. Existing scheduled checks collect readings for future history. Historical USGS backfill remains future work.

Each gauge displays separate charts for water level and streamflow, USGS sensors, manual observations and differing units. Manual reports are points. Provider lines break across gaps greater than three hours. Tooltips identify observation time, value and quality/observer. Chart scales fit their own data and should not be compared as identical scales. One point is visible but does not establish a trend. Empty periods explain that no saved data is available.

Graphs are responsive SVG, have accessible titles/descriptions and require no additional JavaScript library or external chart service. The existing recent-readings table remains available. Each station is bounded to its latest 1,000 observations within the selected period; a notice appears when truncated. Agency/module permissions continue to come from the existing protected gauge query.

Local tests cover grouping, distinct units/sensors, source separation, zero/missing values, constant values, long gaps, HTML escaping, valid SVG and rendering. Hosted acceptance remains pending upload.
