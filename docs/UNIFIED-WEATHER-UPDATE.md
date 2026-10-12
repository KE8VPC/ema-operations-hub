# Unified Weather workspace update

This FTP overlay replaces the three module cards with one Weather module. Alerts, River gauges and CoCoRaHS remain independently selectable sections for each agency. Existing readings, provider settings, agency opt-outs and saved source snapshots are retained.

## Install on the current site

1. Download a current site/database backup.
2. Extract this package into the existing OPSHUB site root. The folders in the ZIP begin with app/, database/, modules/ and docs/. There is no enclosing project folder.
3. Open System Updates and apply 109_unified_weather_workspace.sql.
4. Open Module administration. Weather is now the single visible module. Apply its pending database update, normally 000_workspace_schema.sql on an already updated site. The migration transfers the old migration ledger, so previously applied provider schemas are not replayed. If a previous subsection was never installed, Weather will also show its missing schema migrations. Apply those through Weather.
5. Weather inherits whether any of the previous three sections was activated. If all were disabled, activate Weather after applying its database updates. Existing site and agency section choices are preserved.
6. Open Weather provider services to choose the site-wide sections. Open Agency administration, Module availability, Configure Weather sections to configure a specific agency. A Site Administrator can select an agency or use Assist agency.

Keep the weather-alerts, river-gauges and cocorahs folders. They are internal section implementations and their original SQL files preserve migration checksums. Do not remove these folders or edit applied SQL files.

## Agency monitoring

- Alerts: enable the section, enter a two-letter state code and optional full county or forecast-zone codes separated by commas. Blank area codes monitor the selected state. Choose whether the agency participates in automatic checks.
- CoCoRaHS: enable the section, enter the state and up to five county codes, save, discover each county, select stations, and save that county. Other agency choices and other counties remain unchanged. Removing a county from the agency settings removes that agency's selections in that county and retains shared saved readings.
- River gauges: enable the section and use gauge administration for agency-owned gauges, manual readings, thresholds and actions. USGS automatic checks still follow agency automatic-task settings and the shared provider service.
- Turning Weather off for an agency hides every Weather section. Turning a section off leaves other sections available. Site-wide deactivation pauses all three scheduled jobs. Saved evidence already attached to a record remains available through that record's permissions.

Provider downloads use the combined monitoring choices of active, opted-in agencies. NWS checks one configured state per run and rotates across states. CoCoRaHS processes at most five counties per run; remaining counties are scheduled to continue after one minute. The shared scheduler/cron must run for continuation and automatic checks. Provider errors retain saved data. A shared service pause affects every agency.

## Reporting evidence

Open Weather, Saved snapshots. Select the owning agency when using Site Administration.

- Save an NWS alert snapshot from alerts matching that agency's monitored area.
- Save a river or CoCoRaHS snapshot on its gauge/station page. New manually saved source snapshots also appear in the Weather library. Use Add an existing snapshot for older snapshots or snapshots created automatically by gauge alerts.
- Choose an incident, draft SITREP or EOC activation belonging to the same agency and attach the snapshot. The destination must be editable by your account.
- Snapshots retain the captured facts and graphs; later provider updates do not rewrite them. River graphs require choosing Include a saved graph when capturing the source snapshot. Older snapshots without a graph remain without one.
- Restricted evidence requires a restricted destination. Approved or in-review SITREPs must return to Draft before attachment changes. Each SITREP attachment change creates a prior revision and the report keeps its own frozen copy.
- Remove from this record corrects a mistaken attachment while preserving the library snapshot. Delete library snapshot requires typing DELETE and first removing any incident or EOC links. Existing SITREP copies/revisions, original source snapshots and readings remain intact.
- Report evidence prints at the end of SITREPs. Incident and EOC print views also include attached evidence. Standalone evidence printing uses the owning agency logo and report header/footer with the site's generated date/time.

Saving or attaching evidence does not issue a warning, send notifications, create an incident or activate an EOC. Existing river threshold actions retain their separate configuration.

## Local validation and hosted acceptance

The development test uses disposable MySQL databases, synthetic accounts and mocked CoCoRaHS responses. It checks migration preservation/repetition, fresh section schemas, exact county filtering, multi-county and multi-agency selection isolation, parent/section lifecycle, scheduled batch continuation, frozen graphs, destination permissions, restricted evidence, SITREP revisions and deletion protections. No live provider request or hosted user action is part of those checks.

After upload, verify the single Weather module card, agency section switches and direct links, station discovery/selections, an ordinary provider check, an evidence attachment to each destination type, and the printable reports. Recheck using an Agency Administrator and a Viewer before treating this candidate as accepted.
