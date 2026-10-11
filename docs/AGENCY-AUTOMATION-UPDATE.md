# Agency automatic tasks

Extract this package into the existing site root, then apply 107_agency_automation_preferences.sql through System Updates. It requires the previously installed agency workspace update (106). No fresh installation is needed.

Choose an agency workspace, then My agency > Automatic tasks. Agency administrators can pause Active911 automatic intake, USGS checks, audio automatic intake and weekly agency backups. Site Administrators can assist from that agency workspace. Manual work remains available. Tasks already running may finish. Disabled modules are omitted. The shared scheduler must still be enabled by Site Administration.

Pausing a shared Active911 connection owner pauses that account for all receiving agencies. This control does not change individual connection intervals, credentials, routes, shared source folders, retention or shared NWS/GIS feeds. Existing settings default to enabled. Paused sources are skipped without failures. Settings are included in configuration backup and agency transfers; destination settings take precedence in a transfer conflict.

Hosted acceptance: pause one agency task, run its shared job, confirm no new intake for that agency and no pause-related failure; confirm another agency continues. Re-enable afterward. Check manual operations still work. Do not use real alert generation just to test this switch.

Local verification: 18 agency automation checks, 17 agency module checks and 25 organization transfer checks passed using a disposable database. No provider requests or email were sent. Hosted scheduler behavior remains to be checked after upload.
