# Road closure visibility workflow

Updated October 25, 2026. Revised permission policy built locally; hosted acceptance pending.

Operational road-closure editing requires `mapping.import` and update access to the owning agency. Every public-notice mutation also requires `mapping.public_closures.manage` (Manage public road closures), whether initiated from the ordinary editor or the advanced publication page. This replaces the earlier quick-publication policy that allowed publication with mapping.import alone.

Public-closure managers can explicitly publish from the ordinary editor, update public details, withdraw by unchecking public visibility, or clear the operational closure and withdraw its public notice together. New closures default to internal. Operational editors without public permission can create internal closures and edit active operational records; those edits preserve the saved public projection exactly. They cannot submit public settings or clear an operational closure while its notice remains published. A public-closure manager must withdraw it first. The editor explains this rule and omits publication controls for those users. In single-agency mode the owning agency is fixed rather than selectable.

Only closure name/road name, geometry, normalized reason, effective/expected reopening times and the separately entered public note are projected. Internal descriptions, incident links and responder information are not copied. Advanced limits, direction and detour fields are retained. Operational save and publication are atomic; clear/publish/withdraw serialize on the feature row. Advanced publication reads current geometry under that lock. Changes remain audited and agency-scoped.

This uses existing Operational Mapping migration 031 storage. No new migration is introduced. Missing public-closure schema disables publication while internal closure entry remains available.

Local fixtures cover permitted publication, forged publication intent, a direct writer bypass attempt, internal-only edits preserving public data, clearing published records, scope denial, safe public fields and rollback. SQLite adapts MySQL row-lock and upsert syntax; these checks do not establish hosted transaction/concurrency acceptance. Rendered-view checks cover publication controls and the fixed single-agency owner.

After upload, verify a fictional closure using accounts with and without Manage public road closures permission. Check the public no-login conditions map, then withdraw the test notice. Do not publish real operational information as a test.
