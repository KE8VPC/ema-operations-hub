# USGS station discovery update

Extract into site root. No migration required. Includes the compact river gauge pages update.

Module administration > River gauge administration > Discover station previews the official name, measurement codes and descriptions, units, collection type, latest returned reading/date, and OPSHUB support. This preview does not save a station or readings. Adding a USGS gauge runs discovery automatically. Unsupported measurements and daily summaries remain visible in discovery but are not imported into continuous graphs.

Supported continuous measurements now include gauge height, streamflow, reservoir elevation, lake elevation/stage, and stream elevation using the explicit supported code catalog. NGVD 1929 and NAVD 1988 remain separately labeled. Elevation is not water depth. Latest polling already retrieves all station measurements, and now accepts the supported lake codes. Existing saved gauges require no re-creation: open the gauge and check it again.

Historical imports discover supported station codes before retrieving the selected day. Provider responses remain bounded; oversized/paginated discovery fails clearly rather than presenting a partial inventory. No global claim that all USGS measurements are supported. Metadata dates and latest readings may differ; a listed series does not promise fresh observations.

Local verification: 14 discovery and live-USGS lake ingestion/duplicate/datum checks; 27 controller, scope and page checks; 13 graph checks. PHP syntax passed. Hosted acceptance follows upload.

Sources:
- https://api.waterdata.usgs.gov/ogcapi/v1/collections/latest-continuous/schema?f=html
- https://api.waterdata.usgs.gov/ogcapi/v1/collections/time-series-metadata/items?f=json&monitoring_location_id=USGS-403204084342601&limit=100
