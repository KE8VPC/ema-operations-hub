# EOC Coordination

Optional module using the existing incident/agency scope and saved records. Current URLs are preserved. Routes are registered only when enabled. Deactivation retains tables, identities, units, review history and packages.

Implementation: src/Core, src/Controllers, Views. Small files at the original app paths are compatibility bridges for deployed upgrades and existing integrations. They do not register routes or enable the module. NERIS pinned references are owned by modules/neris-reporting/data; legacy app/data copies remain for compatibility.

Historical schema migrations remain immutable in database/migrations so existing applied ledgers and fresh installation order remain valid. Do not copy or replay them as module migrations. New module-specific schema increments belong in this module's migrations directory and use ModuleMigrator. The adoption migration only registers module state; it does not move or clear records.

Help and How-To is a protected core component. Situational Awareness and Weather and Alerts remain independently optional.
