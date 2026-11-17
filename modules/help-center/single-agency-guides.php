<?php
return [
 ['title'=>'Weather radar viewing','module'=>'weather','permission'=>'weather.view','steps'=>[
  'Open Weather, Radar and choose a configured provider. View radar keeps your selected source; Open provider is available if embedding is blocked or you prefer the provider website.',
  'The panel fits the available page height. Weather pages is collapsible to leave more room for radar. Choose Expand radar to cover the application navigation while retaining source controls, then Restore view to return.',
  'Full screen asks the browser to use the entire display. If it is unavailable, expanded viewing remains available. Use Exit full screen or the browser Escape key, then Restore view if needed.',
  'Check the provider observation time. This is a live online provider display, not a saved Weather snapshot; changing viewing size does not fetch or archive OPSHUB observations.'
 ]],
 ['title'=>'Application release updates and uploaded packages','permission'=>'modules.manage','steps'=>[
  'Only the actual Site Administrator can install an application release. Open System, Updates, then Application release updates. Local development uses the signed ZIP in the updates folder. Prepare private update storage once using the existing signed-in administrator session; the bundled public key verifies releases. Release-server checks stay off until server mode is deliberately configured.',
  'Choose GitHub Preview or GitHub Stable as the release source and save. Enable Check automatically to check every 15 minutes using the scheduled-jobs dispatcher. Hosting cron should run the dispatcher every minute under the account that owns this installation, using the website PHP version. Visitor-triggered scheduling is an optional fallback that waits for site activity. The administrator update badge uses the last verified release check.',
  'For manual delivery, place publisher-signed numbered update ZIPs in the installation updates folder. The older release.zip name also works. Open Application updates to review the compatible sequence and choose one update or the complete sequence. Finish each update before the next begins. An installed, older, incompatible or invalid package is labeled in the list.',
  'Review the offered build, changed file count and listed database migrations. Use your existing signed-in administrator session and select the I have reviewed this update checkbox to approve. No updater-specific password or authenticator entry is required. Automatic checks only notify; a newly uploaded ZIP never installs automatically.',
  'Normal access pauses while the approved update runs. Database and site backups must verify before application files change. Keep the page open or resume the same approved run; completion still requires checking the affected workflows.',
  'A hosting operator can separately enable unattended installation of signed code updates. That worker requires the configured administrator account, compatible files and verified backups. Database changes require review. The scheduled-jobs dispatcher handles enabled data jobs and release checks; the automatic installation worker has its own hosting command.',
  'If the updater reports recovery required, stop and follow the operator recovery guide. Do not repeatedly apply a failed migration or blindly restore code over a changed database. Configuration, uploads and server rules remain protected.'
 ]],
 ['title'=>'GPIMS inventory, usage and checkout','module'=>'gpims','permission'=>'gpims.view','steps'=>[
  'Open GPIMS from the main navigation. Search the saved inventory and filter by item type or status. The saved list shows its refresh time. Administrators configure the connection, token and refresh schedule under Module administration, GPIMS inventory.',
  'Open an item to see the actions allowed by your OPSHUB permissions and the GPIMS token. Use or restock consumables, adjust a counted quantity, or check out and return supported gear. Checkout also requires the token permission to read GPIMS people.',
  'Review the current stock, quantity and selected person or checkout before choosing Save to GPIMS. GPIMS validates the movement and stores the inventory transaction. Refresh the item after an uncertain response and review GPIMS activity before submitting again.',
  'Open GPIMS activity to review submitted movements and their outcomes. Where Review undo is available, open the original transaction, give the required reason and request undo. GPIMS decides whether the original transaction is eligible. Existing checkouts and returns retain their provider identifiers.',
  'Automatic inventory refresh reads GPIMS on the configured schedule. It requires hosting cron or enabled visitor triggering. Token access and OPSHUB role permissions both control item actions.'
 ]],
 ['title'=>'Single-agency setup and administration','steps'=>[
  'Each OPSHUB installation serves one agency. Complete setup, sign in and create your agency. The setup administrator manages application and agency configuration without changing workspaces.',
  'Use Agency profile for identity and contact details, System for modules, scheduled jobs and backups, and Module administration for each enabled module. Member permissions still control individual access.',
  'Workspace switching, assistance sessions, member impersonation, additional local agencies and same-install cross-agency grants are retired. An ambiguous legacy database requires an explicit administrator choice; records are not automatically merged, moved or deleted.'
 ]],
 ['title'=>'Participating agencies and optional installation links','module'=>'incidents','permission'=>'incidents.view','steps'=>[
  'Record an outside agency manually on the incident. Choose a saved participating-agency record or enter a new name, then record participation type, status, role and known times. This creates neither an account nor incident access.',
  'Administrators can maintain the participating-agency directory. Inactivating a directory entry prevents new selection while retaining existing incident evidence and recorded names.',
  'The optional Agency API sharing preparation module stores a link to an independently hosted OPSHUB installation only. Data exchange is disabled: it does not contact the other installation, enroll credentials or send incident data. Working exchange requires a separately implemented and accepted mutual-authorization workflow.'
 ]],
 ['title'=>'Agency profile and capabilities','permission'=>'organizations.manage','steps'=>[
  'Configure the one agency that owns this installation: name, classification, jurisdiction, contacts and operational capabilities. Add confirmed facilities and reporting identifiers where applicable.',
  'Optional modules control operational features. Disabling Incidents prevents incident entry while allowing monitoring and dashboards to remain available.',
  'Use Participating agencies for manually entered outside-agency records. They are separate from the installation agency and do not have local accounts or configuration settings.'
 ]],
 ['title'=>'Users and roles','permission'=>'agency_admin.manage','steps'=>[
  'Users belong to the configured agency. Administrators manage accounts and roles; existing permission, restricted-record and authenticator requirements remain in force.',
  'The setup administrator has combined application and agency administration. This does not make every member an administrator or grant extra permissions to custom roles.',
  'Record a member number, badge number, call sign or another agency-assigned identifier as needed. Outside participating agencies do not receive local memberships.'
 ]],
 ['title'=>'Module configuration and automatic checks','steps'=>[
  'Use System, Modules to enable the capabilities needed by this installation. Module administration lists the available settings pages.',
  'Weather has one administration hub for Alerts, River gauges, Wind and conditions, and CoCoRaHS. Save monitoring areas, stations or gauges and explicitly enable automatic checks where wanted.',
  'Disabled-module tasks are hidden from Scheduled jobs. Paused tasks for enabled modules keep a settings link. Enabled jobs require hosting cron or enabled visitor-triggered scheduling; uploading files or opening settings does not start polling.'
 ]],
 ['title'=>'Single-agency search, maps and backups','steps'=>[
  'Search uses the configured agency and the signed-in user’s permissions. An agency selector or workspace change is not required. Restricted records and optional-module availability remain enforced.',
  'Maps belong to this installation. Users need the appropriate view, edit or print permission. Map workspace names are operational maps, not alternate agency tenants.',
  'Use Data backups to review the scope and included data before creating an encrypted archive. Full installation backups and operational-data backups serve different recovery purposes. Keep the passphrase private and verify restoration separately.',
  'Configuration transfer supports a single agency. A legacy multi-agency configuration backup is rejected rather than silently merging its records. Full-site backups retain original historical data; review any legacy database conversion separately.'
 ]],
 ['title'=>'Active911 setup for this installation','module'=>'active911-cad','permission'=>'agency_admin.manage','steps'=>[
  'Open Module administration, Active911 / CAD settings. Calls from the configured account belong to this installation. Local multi-agency routes and shared-dispatch opt-ins are retired.',
  'Save the account setup and its protected refresh token, then use the provided connection check and review queue. Never enter a token in a URL or send it to another agency.',
  'Choose automatic checks deliberately and configure classification rules for this agency. Manual participating-agency records do not route calls, create accounts or grant access.'
 ]],
];
