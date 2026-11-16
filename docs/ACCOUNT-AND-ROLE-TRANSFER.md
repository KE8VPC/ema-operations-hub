# Configuration transfer with accounts and roles

Bring both installations to the same supported version before exporting and previewing. The encrypted configuration backup transfers administrative setup to a fresh installation. For a complete move, retain the source database, uploaded files and protected application configuration separately.

## Export

Open System, Configuration backup. Check Include users, roles and agency memberships. Enter the backup passphrase twice. Include protected connection credentials separately if provider tokens should transfer. Download and retain the encrypted .opshub file and its passphrase securely.

Account transfer includes users, active/inactive status, existing password hashes, verified-email state, password-change requirements, enrolled authenticator secrets, unused recovery-code hashes, roles and their named permissions, user role assignments, agency memberships and unit identifiers, and email notification preferences. Authenticator secrets are carried only inside the encrypted payload and re-encrypted with the destination key. Account material is independent of the provider-credentials checkbox. Sessions, pending login challenges, invitations, password-reset links, failed-login counters and operational records are not transferred.

The exporting administrator's account maps to the destination setup administrator. The destination administrator keeps its new email/login, password and authenticator. The source administrator's additional role assignments and memberships are transferred; the setup System Administrator assignment remains. Other administrators are imported as separate accounts according to their source roles. No plaintext passwords are needed or exported.

## Restore

Use a fresh installation with one setup administrator, one setup agency, no operational records and scheduled jobs off. Restore before creating any additional accounts. The setup administrator can sign in and enroll a passkey before previewing the backup. The destination passkeys and sign-in attempt records are preserved. Preview the file before confirming RESTORE. Agency IDs, user IDs and role IDs are remapped. Permissions are matched by their stable names. Older backups may contain retired permissions, including ePCR. Restore skips those grants and still requires every active permission. Incompatible storage, duplicate user emails and conflicting built-in/custom role identities block restore.

Accounts cannot be added retrospectively to an older configuration-only file. Re-export from the retained original site with Include users checked. Do not clear the current test site merely to try this update; preserve it and use a separate fresh test installation for acceptance. Restoration into an already configured/populated site remains blocked.

New configuration backups include river gauge stations and alert thresholds. To bring gauges over after restoring an older backup, open **Settings & Administration → River gauge alert levels → Transfer river gauge settings** on both installations. Download from the source and import on the destination. The transfer adds missing gauges and their thresholds. It skips existing USGS IDs and local gauges with a matching name and measurement reference. It does not copy reading history, snapshots, credentials, notification recipients, or automatic incident actions. A gauge-only import assigns destination IDs. Recheck any dashboard tiles that select specific gauges.

New backups also include CoCoRaHS station names and county details for the selected station IDs. If you already restored an older backup and the stations are missing, open **Module administration → Weather → CoCoRaHS** on the destination. Expand each configured county and use **Discover stations**. Discovery reconnects retained selections for stations returned by the provider. If a selection was cleared, select the station again after discovery. A station absent from the provider’s discovery results can transfer with a new backup from the updated source if its details still exist there. Use that backup for a fresh destination. Review and enable automatic checks when ready.

Account exports use payload version 2 so an older restore tool rejects rather than silently ignores the account section. Existing configuration-only version 1 exports remain readable by this update. The UI explicitly states when accounts are absent. Polling, scanning and outbound delivery remain off after restore.

## Module and plugin coverage

Select the required modules and plugins during setup. The destination needs compatible extension files and their applied migrations. If preview asks you to activate an extension, activate it in module administration before previewing again. Review imported settings and connections before enabling individual scheduled jobs. Job intervals and visitor-trigger options should be checked on the destination.

| Module or plugin | Configuration that transfers | Records or setup to handle separately |
| --- | --- | --- |
| Incidents | Types, statuses, priorities, response categories, facilities and participating-agency directory | Incident records, activity, participating-agency links on incidents and files |
| Agency Sharing | Prepared peer links | Cross-install exchange and credentials |
| Active911 CAD | Provider and connection definitions, mappings, keyword and routing rules. Protected credentials are optional | Calls and dispatch history. Verify credentials and enable polling intentionally |
| Pager Audio plugin | Ignore schedules, rules, filename profiles and preferences | Recordings, history, local audio path, service account and scan activation |
| Document Library (Agency Procedures) | Module availability and optional account permissions | Category tree, documents, approvals, agreements, revisions, acknowledgments and attachments |
| Help Center | Module availability. Built-in help ships with the application | Local procedures |
| EOC Coordination | Formal status profiles and levels | Current status, activations, SITREPs, approvals and supporting evidence |
| Damage Assessment | Device policy and Google connection configuration. Protected credentials are optional | Assessments, photos, enrolled devices and delivery history |
| NERIS Reporting | Reporting identifiers, facilities and type suggestions | Reports, exports and submission history |
| Reports and Analytics | Module availability and optional account permissions | Source records used to generate reports |
| GPIMS and GPIMS Inventory Connector plugin | Module and plugin availability | Configure the GPIMS endpoint and token and verify the connection. Saved inventory and sync state stay with the source |
| HazMat, ERG and Safety References | Module availability and ERG/NIOSH section switches. Bundled tools and catalogs come from the install package | Locally loaded catalog data and saved reference evidence |
| Operational Map | Basemap and OHGO settings, optional OHGO credential, GIS source definitions | Imported features, map workspaces and closure records. Export GIS snapshots separately |
| Situational Awareness | Dashboards, tiles, external sources and settings | Verify tile references and provider embeds after restore |
| Weather | Weather section settings, radar sources and monitoring preferences | Saved snapshots and provider polling state |
| NWS Alerts | State, monitored county codes and provider preferences | Alerts and alert history. Review polling and public alert display |
| CoCoRaHS | Monitoring preferences, selected stations and station details | Observations, revisions and snapshots |
| River Gauges | Stations, IDs and thresholds in the full configuration restore | USGS key, observations, snapshots, rule recipients and automatic incident actions |
| Wind and Conditions | Reference location, monitoring preferences, station catalog and selections | Observations, forecasts and snapshots |
| Utility Outages | Area, monitoring and stale-reading preferences | Provider readings, observations and snapshots |
| Developer Example and retired ePCR | Developer Example stays out of release packages. Retired ePCR grants are skipped | Historical ePCR records require separate handling if retained |

## Verification

The existing 29 configuration-backup checks and 13 controller authorization/CSRF/preview checks passed. Disposable local MySQL verification exercised a fresh restore, encrypted account material, missing-permission blocking, password preservation, authenticator portability between different installation keys, custom-role permission mapping, membership restrictions and identifiers, unused recovery codes, notification preferences, unchanged setup-administrator credentials and disabled jobs. Hosted transfer acceptance remains pending.
