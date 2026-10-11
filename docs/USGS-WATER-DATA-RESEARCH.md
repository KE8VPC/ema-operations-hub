# USGS river and water data research

Researched October 9, 2026. Research and proposed design only; the River Gauge Data module remains an informational placeholder.

## Recommended provider

Use the modern USGS Water Data API at `https://api.waterdata.usgs.gov/ogcapi/v1/`. USGS plans to retire legacy WaterServices in the first quarter of 2027. Do not build new integration against `waterservices.usgs.gov`.

Sources: [USGS API documentation](https://api.waterdata.usgs.gov/docs/ogcapi/) and [retirement announcement](https://waterdata.usgs.gov/blog/api-waterservices-decom).

## Useful collections

| Collection | Intended OPSHUB use |
| --- | --- |
| monitoring-locations | Discover stations by location, name and geographic filters; obtain IDs and map coordinates. |
| latest-continuous | Latest readings for each selected sensor/time series. |
| continuous | Recent readings for trend charts. |
| daily | Longer-term daily summaries. |
| time-series-metadata | Determine sensor identity, units and available period of record. |
| parameter-codes | Resolve measurement codes to authoritative names and units. |

Request JSON explicitly with `f=json`. Read current schemas rather than assuming older examples match v1. Follow bounded pagination and request only needed fields and time ranges. [Migration guide](https://api.waterdata.usgs.gov/docs/ogcapi/migration/), [efficient queries](https://api.waterdata.usgs.gov/docs/ogcapi/efficiency/).

Priority measurements: `00065` gage height, normally feet; `00060` discharge, normally cubic feet per second. Other possible measurements include temperature, precipitation and water quality; availability varies by station. Use returned units. Gage height is relative to the station datum, not water depth or a height directly comparable between stations. [USGS parameter reference](https://pubs.usgs.gov/tm/04/a10/pdf/tm4A10_appendix_1.pdf).

## Access and polling

USGS uses api.data.gov keys. Register a site-owned key and send it from PHP using `X-Api-Key`; avoid exposing it in browser requests or logged URLs. The documented flow requires no Google-style OAuth connection. A key permits higher request limits. Read actual `X-RateLimit-Limit` and `X-RateLimit-Remaining` headers when present; the documentation's example is not a guaranteed quota. Handle HTTP 429 with delayed retries. [Key instructions](https://api.waterdata.usgs.gov/docs/ogcapi/keys/), [signup](https://api.waterdata.usgs.gov/signup/).

Many continuous observations are collected at 15-minute intervals, with transmission delays possible. Preserve observation time separately from fetch time and provider last-modified time. Display provisional/approved status and qualifiers such as estimated or ice-affected readings. Store absent values as missing, never zero. Select a specific time series when several sensors provide the same parameter. [Latest readings](https://api.waterdata.usgs.gov/ogcapi/v1/collections/latest-continuous?f=html), [current response schema](https://api.waterdata.usgs.gov/ogcapi/v1/collections/latest-continuous/schema?f=html).

## Proposed first implementation

These are OPSHUB design recommendations, not provider requirements:

1. Site Administrator configures one shared provider key. Agencies select gauges using plain-English station names, state/county search and a map. Allow upstream gauges outside the agency county.
2. Share a server-side cache across agencies. Start with a configurable 10-minute scheduled check; refresh history less often. Viewing a dashboard does not make a provider request.
3. Show station name, water level, streamflow, observation time, rising/falling trend and data-quality status. Provide map pins and 24/48/72-hour charts.
4. Retain the last successful reading during outages, visibly marked stale. Bound request time, response size, station batches, pagination and retry frequency for shared hosting.
5. Allow optional agency thresholds with notification deduplication and reset rules. Clearly identify locally configured thresholds. Do not automatically create incidents by default.
6. Stop polling, notifications, routes and administration when the module is disabled. Include its checks under module health.

For official forecasts and flood categories, add an optional NOAA National Water Prediction Service adapter later. Its API includes NWS streamflow forecasts, flood category levels and flood impacts. Do not treat USGS sensor operating limits as official flood stages. [NOAA API overview](https://water.noaa.gov/about/api).

## Read-only checks performed

- Anonymous v1 request for `USGS-04193500`, parameter `00065`, returned HTTP 200 and a provisional reading with `time_series_id`, observation time, value, units and coordinates. This confirms the current response format, not long-running integration reliability.
- Parameter-codes query filtered by `id=00065` returned Gage height and feet. This collection uses `id` for that lookup.
- Latest-continuous query for `USGS-04185800` returned HTTP 200 with zero features. A listed station must not be assumed to have current automated readings; discovery should check sensor availability before offering it as a live gauge.

No key was submitted, no hosted OPSHUB settings were changed, and no live ingestion was implemented. Implementation acceptance must include station discovery, pagination, stale/missing readings, quality flags, rate limiting, disabled-module behavior, agency permissions and mobile display.
