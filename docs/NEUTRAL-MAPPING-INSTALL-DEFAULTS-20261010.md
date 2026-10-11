# Neutral mapping installation defaults

Upload into existing site root, then apply Operational Mapping module migration 000_neutral_traffic_bounds_defaults.sql from module administration. No fresh installation required. The new migration intentionally sorts before the old provider migration on a fresh module install. Existing installations see it as a newly pending migration regardless of its lower filename number.

The migration inserts blank OHGO southwest/northeast boundary settings only if missing. Its duplicate-key update changes neither existing values nor saved update metadata. This prevents older migration 016 from seeding a specific local monitoring boundary in new installations, without modifying its historical checksum. The OHGO controller also defaults missing settings to blank. Setup explains that administrators must choose their monitoring area before saving. Provider polling still starts disabled and validates boundaries before use.

Existing custom bounds and old local bounds are preserved. No API key, source, snapshot, agency record, or current schedule is changed. Historical GIS source conversion migration 038 remains: it upgrades old known local sources and does not create GIS sources on an empty new installation. Official Ohio regional catalogs/providers and accurate selected-source attribution remain.

Validation: two PHP files linted and 10 local MySQL temporary-table checks passed for fresh ordering, old provider seed behavior, custom/default preservation, repeated application and partially missing settings. This is not full hosted installer acceptance; the operator does not need to reinstall to apply the update.
