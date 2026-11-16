# ToltHawk river reference

Under **River gauge administration → ToltHawk reference**, a system administrator can enable the **Auglaize County Camera 1** card for the configured agency. The card appears in **Weather → River gauges** for staff with access to the agency's gauges.

The public ToltHawk record for region 60, location 614 reports a last level of 15.31 ft and a falling trend at 2024-04-30 18:47:17 UTC. The camera image was captured separately at 2024-04-30 18:39:40 UTC. The card displays both source timestamps in the installation timezone and links to the public page and JPEG.

Use `tzOffset=0` when verifying the map's `lastReading` field. ToltHawk applied the requested offset to that field while keeping its `Z` suffix. For the active Fort Wayne gauge (region 5, location 136), the zero-offset map timestamp matched the chart's Unix timestamp. The archived Auglaize image timestamp was identical at both offsets.

The bundled reference records the provider's offline status when verified. It does not poll the provider, add gauge-readings records, backfill a chart, or feed alert rules. The externally hosted image requires internet access to display. The level and its timestamp are bundled locally.
