# Saved river gauge graphs

Extract this update into the site root. No new migration is required. The preceding River Gauge Data snapshot migration 005 must already be applied.

Open a gauge. Manual observations now display dots with dashed connecting lines for the same measurement and unit, including observations more than three hours apart. These connections are guides between reported observations, not continuous measurements. A single reading has no line. USGS lines still break across gaps over three hours.

Open Save a reporting snapshot. Select Include a saved graph for reports, choose 24 hours, 72 hours or 7 days, and optionally a historic start date. Otherwise the graph ends at capture time. The latest 1,000 saved readings in that period are copied into the snapshot, grouped by measurement, unit, source and USGS sensor. The selected period may contain no readings; that is shown explicitly.

The saved graph appears in the snapshot, linked incident and printed incident report, and in SITREPs when that snapshot is selected and the draft saved. Snapshot graph data, time window and timezone are frozen; subsequent imports, manual corrections and gauge deletion do not change it. SITREP copies still render with River Gauges disabled. Existing immutable snapshots are unchanged: create a new snapshot to include graphs. Automatic alert-created snapshots continue to capture their existing latest-reading facts; manually capture a graph snapshot for the reporting period desired.

Google Docs exports remain text copies. They identify saved graphs and direct readers to the Hub printable report rather than embedding graph images or exposing private data publicly.

Local validation: 14 chart grouping/line/escaping/SVG checks; 10 snapshot graph capture, historic period, preservation and report checks; 14 existing snapshot integrity/scope/persistence checks. Hosted acceptance is pending upload.
