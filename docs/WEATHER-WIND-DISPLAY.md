# Wind station display — October 29, 2026

Station temperatures display in Fahrenheit, rounded to one decimal place. Provider normalization and existing `temperature_c` storage remain Celsius. Missing or invalid temperatures display as Unknown, never a default 32 °F. No stored observations or saved evidence are rewritten.

Previously, both cards and the station map suppressed arrows unless the entire station status was Current, the direction status was Known and speed was positive. The text could still show a reported bearing for Stale or Check failed stations, leaving the missing arrow unexplained.

The card and map now share one direction-display rule:

- Current known, valid, non-calm readings show the downwind arrow.
- Stale readings and failed checks retain a muted **Last reported** arrow when the saved direction and positive speed are valid. Map markers use gray dashed outlines, and card/map text retains the actual status and observation time. These arrows do not assert current conditions.
- Calm, variable or unavailable direction, missing/invalid speed, invalid observation time and missing observations withhold an arrow and state why. A valid north bearing of zero degrees remains valid; it is not treated as missing.
- Recent manual map readings remain labeled as manual and use the same known-direction/non-calm validation. Existing age filtering remains in place.

Wind FROM bearings are converted to their opposite downwind bearing by adding 180 degrees modulo 360. These indicators do not calculate chemical plumes or threat zones.

The local `wind-conditions.js` URL carries its content hash so browsers receive the marker update without waiting for an old cached script to expire.

Validation uses synthetic observations, parser checks, real view rendering and local Chrome fixtures on phone/tablet/desktop sizes. MapLibre is replaced by a controlled adapter for marker assertions. No database, live provider, map-tile acceptance or hosted session was used. No schema migration is required.
