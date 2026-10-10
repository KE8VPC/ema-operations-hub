# Agency module availability

Extract this package into the site root and apply core migration **105_agency_module_preferences.sql** through System Updates. Existing agencies default to their current availability; no module is automatically disabled.

Open **My agency → Module availability**. Agency Administrators with an active management membership may change only their current owning agency. Site Administrators can select an agency to assist it. Site-wide module activation is still the outer limit; agency enablement cannot activate a site-disabled module. Core Help cannot be opted out. Module dependencies also respect agency preferences.

Disabled optional modules disappear from agency navigation, landing-page settings tiles, reporting identifier fields, and relevant Help. Direct module URLs are blocked and module permissions are suppressed without editing roles. Themes and agency management remain core. Google export settings hide when both supported export modules are off. Normal Site Administrator access can still inspect and repair settings; assuming an agency account follows that agency's preferences.

Records and settings are retained, including approved report copies. Configuration backups preserve preferences; agency deletion removes them. Re-enable restores current role permissions and existing configuration. Pending audio files can be processed when intake resumes.

Agency-owned USGS gauge polling and alert actions skip opted-out agencies. Audio intake skips matching opted-out agency rules without using the scan budget for enabled agencies. Shared Active911 polling continues when an enabled agency is still configured on a route; when all configured agencies opted out it skips without provider calls or errors. New decisions exclude disabled participants. If a primary route agency opted out, only an enabled additional participant with shared-dispatch creation consent can be chosen as owner. Module-origin automatic incident sharing excludes opted-out recipients. Previously shared/core incident records remain accessible according to normal incident permissions.

NWS and GIS feeds are site-wide shared datasets: they continue for enabled agencies, and are skipped when all active agencies opt out. NWS Weather and River Gauge Data are separate switches. Module notification recipients are filtered by their owning agency, and pending source-module messages are cancelled at delivery if no longer eligible. Core incident notification preferences remain separate. No SMTP or provider requests were sent by local acceptance tests.

Local validation covers agency isolation, role permissions, direct access, navigation, real preference saves, SQL polling scope, shared connection behavior, consenting additional route participants, and notifications. The user confirmed this package was uploaded and migration 105 was applied on October 10, 2026. Browser acceptance of the agency switches remains pending.
