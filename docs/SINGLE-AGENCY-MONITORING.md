# Single-agency configuration and monitoring

New installations support one agency. The setup administrator manages application and agency configuration without switching workspaces. Existing multi-agency databases are preserved; replacing files does not convert or delete those records.

The installer enables the included sections of a selected parent module, using each component's own settings prefix. Selecting Weather makes Alerts, River gauges, Wind and conditions, and CoCoRaHS available. This does not enable polling. Select all available and Custom selection operate on compatible optional capabilities and preserve the core selection and dependency requirements.

For a single-agency administrator:

- Use **System > Modules** to enable or disable modules. The separate agency module-availability screen redirects there.
- Use **Module administration > Weather** for its section settings. Alerts includes the NWS contact, monitoring areas, interval, and public publication policy. CoCoRaHS includes its monitoring areas, station selection, and automatic checks. Wind and River gauges link to their monitoring configuration.
- Use the Utility outage administration page for providers, counties, and automatic checks.
- Saving automatic checks on the Wind, Utility outage, Alerts, or CoCoRaHS settings page also saves the scheduled-job switch. Wind and Utility outage saves are transactional with their monitoring preferences. A previous agency-level Wind or Utility pause is synchronized too. The River gauge automatic-check switch also synchronizes its agency automation preference.
- Automatic execution still requires hosting cron, or enabled global visitor-triggered scheduling plus permission for the individual job. Uploading files or opening settings does not start polling.
- Scheduled jobs for disabled modules are hidden. Paused jobs belonging to enabled modules remain listed with a settings link. Turning a module off retains its data and job history.
- Dashboard administration has one settings entry. Appearance uses one effective configuration for the installation and its agency. Lower-privilege users retain their existing permission restrictions.

After an update, review and explicitly save automatic checks where wanted. Legacy mismatched switches are shown as off until configured; the update does not turn polling on automatically. No new schema migration is required for these changes. Previously pending module migrations must still be applied through the normal update mechanism.

Local validation includes PHP syntax, isolated SQLite scheduler/permission tests, strict rendering of actual PHP templates with fictional data, and headless Chrome checks at desktop, tablet, and phone widths. These checks do not establish hosted MySQL installation, external-provider availability, or production scheduler acceptance. Complete those checks after an authorized upload or deployment.
