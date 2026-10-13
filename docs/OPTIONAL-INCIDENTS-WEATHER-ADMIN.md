# Optional Incidents and Weather administration

Upload the update into the site root, then apply `110_optional_incidents_module.sql` through System updates. No existing incident data is moved or removed. The update retains Incidents enabled on existing sites; each agency can then turn it off under Agency module availability.

## Agencies that only need monitoring

In the agency workspace, open Agency module availability and turn off Incidents. Incident navigation, entry, configuration, activity and related help are unavailable for that agency. Manual submissions and automatic incident creation from Active911, Audio Intake and river alerts are blocked. Audio and provider readings remain available when their own modules are enabled. River alert status and email actions can continue without creating an incident.

Existing incident records remain stored. Re-enabling restores normal access subject to the user's permissions. NERIS and ePCR rely on Incidents and become unavailable for an agency that disables it. Weather, dashboards, EOC activations and standalone situation reports retain their independent module controls.

Site Administration can disable the platform module under Modules. Enabled NERIS/ePCR must be disabled first because they depend on Incidents. Site defaults and agency preferences are retained. The Site Administrator must enable Incidents for a destination agency before creating or moving an incident into it.

Historical incident tables remain in the shared schema for existing record references and backups. Disabling is not database uninstallation. Earlier migration files remain necessary for a fresh installation.

## Weather settings

Open Module administration, Weather. The agency landing page offers separate Alerts settings, River gauge settings and CoCoRaHS settings pages, depending on assigned manage permissions.

Alerts settings contain the agency's monitoring areas and automatic checks. CoCoRaHS settings contain that agency's counties, station discovery and station selection. River gauge settings link to gauge creation/discovery and agency automatic checks; thresholds and readings are managed on individual gauges. The former separate River gauge administration menu entry has been removed.

Site-wide provider services and optional Alerts/CoCoRaHS defaults remain Site Administrator controls. Copying defaults is explicit and only affects the chosen agency. No example state, county or notification message is entered automatically.

## Acceptance after upload

Use two agency workspaces. Disable Incidents in one and verify that it has Weather/dashboard access but no incident entry. Verify that the second agency can still use Incidents. Check the three Weather administration subpages and their permissions. Existing records must survive disabling and re-enabling. Live provider and hosted account checks remain separate from local synthetic tests.
