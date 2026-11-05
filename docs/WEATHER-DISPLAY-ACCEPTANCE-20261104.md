# Weather display checks — November 4, 2026

Performed through the Chrome extension in the existing signed-in administrator
session at https://www.auglaize.co/hub/. This was a bounded hosted display check,
not a renewed security audit or full provider/permission acceptance pass.

| Area | Hosted observation |
| --- | --- |
| Maps | The Maps landing page includes Wind stations and Open wind station map for this configured account and its monitored stations. |
| Wind station map | The map rendered its basemap and station arrows. The legend distinguishes current blue arrows, historical gray/dashed arrows, and withheld bearings. |
| Wind readings | The page displayed selected-station names, observed times, speeds, FROM and downwind directions, temperatures in degrees Fahrenheit, and distinct current/stale/unknown states. The station with unavailable direction displayed a reason instead of an arrow. No manual wind-entry or manual-reading-list controls were present. |
| River Gauges | The configured gauges and saved readings rendered. The Owning agency label was absent. |
| Radar | The configured NWS source loaded its provider map and observation time. Expand radar covered the application navigation while retaining provider controls and Restore view. Full screen changed to Exit full screen. Exiting full screen and restoring the normal view returned the application navigation and Expand radar control. |
| Updater checkpoint | The preceding Chrome check confirmed build 2026110409, completed update 2026110408 to 2026110409, retained backups with database backup ID 5, and the uploaded ZIP identified as targeting the already installed build. No prepare button was offered for that installed package. |

No settings or operational records were submitted. No manual station check,
forecast refresh, snapshot save, import, deletion or update installation was
triggered. Normal page loads may use the application's existing background-job
behavior; these observations do not establish cron or polling correctness.
The browser was returned to the normal Radar layout after the view controls
were checked.

Remaining separate checks include other account roles/module-off visibility,
device GPS, station-selection changes, notifications and long-running polling,
snapshot capture/printing, and other radar providers. Only NWS Radar was
configured in this session. The wind-map observation confirms rendering, not
station accuracy at an incident or chemical-dispersion modeling. Updater backup
restoration, interrupted recovery and release-server downloads remain open.
