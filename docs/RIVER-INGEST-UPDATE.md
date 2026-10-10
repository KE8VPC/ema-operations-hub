# River ingestion update

Extract into the site root. No new migration. Requires the installed River Gauges foundation and Weather navigation update.

Authorized agency users can Check this gauge now with river_gauges.manage and agency update access. It fetches latest USGS observations without enabling automatic polling. Site Administrator can continue shared scheduled polling.

Latest and historical ingestion share transactional storage and result counts: new, corrected, unchanged and skipped. Records from another station, invalid values, null readings, unsupported measurements and invalid times are skipped. Duplicate polling does not add rows. Corrections update the existing provider record; manual observations remain separate. A provider response with a next-page link is rejected rather than silently truncating data.

Per-gauge latest checks use a protected file lock and a one-minute cooldown. Provider failures retain saved readings and persist their error on the gauge. Historical imports are bounded to one day, two requests and existing response limits. Empty historical periods are reported with zero counts; latest checks with no usable readings report an error.

Observation timestamps remain site-local DATETIME under the current application policy. Last check indicates provider contact, not a new measurement. No incident thresholds or CoCoRaHS ingestion are enabled. Immutable incident/SITREP observation snapshots remain future work.

Hosted acceptance: check a real configured gauge as Site Administrator and agency manager; repeat to confirm cooldown; import a past day twice and inspect result counts and chart; confirm saved data remains when provider checks fail.

Validation: 13 ingestion checks, 20 river foundation/scope/scheduler checks (including live USGS metadata and reading storage), and 13 graph checks passed. PHP syntax and package UTF-8/file hashes verified. Hosted agency refresh and live correction acceptance remain pending.
