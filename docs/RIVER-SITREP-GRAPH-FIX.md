# River alert SITREP graph fix

Extract into the existing site root. No migration is required.

New river-alert incidents now capture the saved 72-hour reading graph with their automatic reporting snapshot. SITREP snapshot selection includes an expandable preview of the frozen chart and reading data. A single observation appears as a point; a trend needs multiple observations in the same measurement series. No data in the capture window means no chart points.

Existing snapshots and saved SITREPs remain unchanged. For an older readings-only snapshot, open its gauge, save a new reporting snapshot with Include a saved graph checked, link it to the incident, and select that new snapshot in the SITREP. Historical graph dates can be selected when available, but a newly captured snapshot is not represented as an original alert-time snapshot.
