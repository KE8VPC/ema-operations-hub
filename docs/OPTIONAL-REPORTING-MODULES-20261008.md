# Optional reporting and EOC modules

Upload the entire ZIP into the site root, preserving all paths. Then apply 101_neris_reporting_module.sql and 102_eoc_coordination_module.sql in Administration > System Updates. Refresh the page after updates.

Existing installations start with NERIS Reporting and EOC Coordination enabled to preserve their current workflows. Both appear under Modules and can be deactivated independently. Existing explicit module state is preserved on migration recovery. Agency enrollment and reporting enablement remain separate from site-wide module availability.

NERIS Reporting owns reporting classes, controllers, views and official-reference files. EOC Coordination owns EOC activations, operational periods, objectives, resources, staffing, logs, handoffs, operational status and situation reports. Existing URLs, permissions, agency access checks, printable layouts and saved records are retained. Core retains shared incidents, agency and user administration, access controls and shared platform services.

Help and How-To is a protected core component. It is always selected in setup and cannot be deactivated. Its existing help-center ID and folder remain stable for existing page links and guide integrations; Modules labels it Core component. Existing guide permission filtering remains enforced. Situational Awareness and Weather and Alerts were already optional modules and remain so.

Fresh setup automatically includes core Help. NERIS, EOC, Situational Awareness and Weather remain optional setup choices. Legacy core schema migrations remain immutable, so historical reporting tables can still exist even when their optional module is deferred. No legacy migration is copied into the module ledger or replayed. Future module schema changes use module migrations.

The old app class and view paths contain compatibility bridges so FTP uploads do not need to delete old files. Implementation lives in the module folders. Disabling removes module routes and operational entry points; saved records remain available when re-enabled. Normal agency profile saves while NERIS is disabled preserve reporting identities.

Local verification: route enable/disable and re-enable, all route handlers, core Help protection, setup selections, retained records, agency disabled-action guards, NERIS preparation and SITREP validation/access/history checks. Hosted MySQL migration and browser acceptance must be verified after upload. This release does not add NERIS provider submission.

Verification note: the older test-neris-fire.php snapshot assertion fails identically on the unchanged committed baseline and on this conversion because its fixture does not satisfy the current combined readiness workflow. It is not counted as a passing conversion check. The modern combined preparation fixture and scoped SITREP tests pass. No hosted MySQL server was available for this local pass.

## Hosted acceptance after upload — October 8, 2026

Operator confirmed upload and migrations. Chrome normal Site Administrator and incognito EMA agency sessions verified NERIS Reporting and EOC Coordination enabled/compatible with zero pending module migrations and zero recorded failures. Help is Enabled, labeled Core component and has no Deactivate control. Weather and Alerts and Situational Awareness remain separate enabled modules.

Existing agency incident 126 reporting draft, unit 2 and package 2 remain accessible. The package retains its prior Blocked/Outdated state and download link; incomplete reporting facts were not changed. The agency SITREP 2 remains revision 2 Draft with Edit draft, Submit for review and Printable report controls. Site Administrator sees both agency and site SITREPs and the EOC list. NERIS header separator and About punctuation render correctly.

Agency access to separate Site Admin incident 125 reporting and Site Admin SITREP 1 is denied with not-found responses. Core Help loads for the agency; administrator-only module guide remains filtered. No records, enrollment, credentials, scheduled jobs or hosted module state were changed in this pass. Hosted deactivation/re-activation was not exercised; those state transitions were verified locally. No provider submission occurred.
