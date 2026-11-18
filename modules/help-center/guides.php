<?php
return [
 ['title'=>'Site Default Agency workspace','steps'=>['As Site Administrator, open Choose workspace. While in Site Administration, choose an existing active agency under Site Default Agency and save the designation. No agency or membership is created by saving this choice.','Select Enter default agency as Agency Administrator to add or enable your own administrative membership in that agency. The Agency Administrator and supplemental Weather, river and outage monitoring roles apply only to your membership in this agency. Existing roles are retained. This is a normal workspace without the 30-minute assistance expiry. Agency module choices still apply. The banner provides Return to Site Administration for platform settings.','Your primary agency and other users memberships stay unchanged. Clearing or changing the designation does not revoke a membership you already enabled. Use agency member administration to review those assignments. Other Site Administrators must explicitly enter for themselves.','Assist agency remains a temporary support session. View as a specific member remains a separate mode with that persons actual permissions and cannot configure or enter the Site Default Agency. The designation does not publish defaults, copy settings, enable modules or start jobs; configuration transfer is a later update.']],
 ['title'=>'Document Library sections','module'=>'agency-procedures','permission'=>'procedures.view','steps'=>['Open Document Library and choose Forms and templates, Plans, Policies and procedures, or Checklists. MOUs and agreements retain their existing page. Section shortcuts are also available on All documents.','Existing documents appear according to their saved document type; no re-entry is needed. Policies and procedures share one section, while their saved types remain separate. Managers can see drafts and review-stage entries; readers see approved or published versions. Restricted permissions and agency access still apply.','Search within a section and use Previous or Next for additional pages. Empty sections explain which document type to choose when adding a document. Use Add or manage documents to enter or correct records using the existing approval process.']],
 ['title'=>'Search OPSHUB','steps'=>['Choose Search in the main navigation. Enter at least two characters, choose a record category if needed, and select an owning agency to narrow the results. Only categories available to your current workspace and permissions are searched.','Search covers incident names and numbers, approved document titles/body/summary/tags/codes including policies and plans, EOC names and local chemical reference indexes. It does not read uploaded PDF or Word contents, private notes, or every module.','Shared incidents still require existing sharing and restricted-record access. Switching workspaces changes search access. Document matches use the approved revision, so unpublished edits do not appear. Each category shows up to 50 matches; refine the query if more matches exist. Agency filters hide global reference catalogs.']],
 ['title'=>'HazMat references and MARPLOT files','module'=>'hazmat','permission'=>'hazmat.view','steps'=>['Open HazMat in the main navigation. Search by chemical name, CAS number, UN/NA number, guide number or policy keyword. Approved documents and policies also appear when Document Library and its viewing permission are available. Document Library is a separate navigation entry with MOUs/agreements, forms, plans, policies, procedures and checklists. Local results require enabled ERG or NIOSH / safety reference modules, their viewing permissions and imported catalogs. Confirm each record source and edition on its detail page.','In the CAMEO section, enter a four-digit UN/NA number and choose View report to display its live printable UN/NA datasheet. Open separately / print is available if the viewer is blank or blocked. Only the number you submit is sent to CAMEO; it requires internet and is not saved into OPSHUB reports. Chemical-name/CAS searches and reactivity tools remain on the official CAMEO website. Other official reference links open separately.','MARPLOT exports DBZ, Shapefile (.shp) and KMZ. OPSHUB accepts a KMZ containing one KML document, as well as KML and GeoJSON, through its staged review workflow. Review geometry, labels, source and visibility before approval. Shapefile and native DBZ imports and live desktop synchronization are not supported.','This workspace does not calculate a chemical plume or safe boundary. Weather downwind arrows remain direction indicators only.']],
 ['title'=>'Wind and conditions monitoring','module'=>'wind-conditions','permission'=>'wind.view','steps'=>['Open Module administration > Weather > Wind and conditions. Find an approximate location by U.S. ZIP code (online), request your device location explicitly, or enter coordinates manually. Review the proposed result, choose Use this location, then Save location and settings. ZIP areas are approximate; device accuracy is shown when reported. No lookup saves settings or changes station selections. Choose Discover stations near saved location, then select up to 20 stations and save. Previously selected stations remain selected when discovering another location.','Observed NWS station readings and forecasts are labeled separately. Unknown wind is not zero. North is 0 degrees; the direction tells where wind comes FROM. A wind from 270 degrees travels toward 90 degrees. Downwind arrows require a known, non-calm bearing and valid speed/time. Gray dashed arrows identify older saved observations; they are not current conditions or chemical threat zones.','Checks use saved station selections. NWS can delay observations, and airport reports commonly update hourly. View the observation time, rather than assuming the check time is the measurement time. Enable automatic observation checks in Module administration, Weather, Wind and conditions, then save. In this single-agency installation the same save updates the scheduled job. Hosting cron runs enabled jobs; visitor-triggered checks are optional. Module deactivation or automatic-check pause stops checks.','Open Maps, Wind stations for the monitored station map and downwind arrows. The card is available when Wind is enabled, stations are selected, and your account has Wind viewing permission. The Wind page also links to this map. Opening it uses saved observations and does not contact NWS.','Forecast wind is requested for the saved monitoring location and shown separately with its issue time and valid periods. The forecast button preserves an earlier saved forecast if the request fails.','Save fixed wind evidence to the Weather snapshot library to attach station observations, optionally selected forecast periods and station graphs to an authorized incident, draft SITREP or EOC activation. Later data checks do not change saved evidence. No plume modeling, incident creation or email delivery occurs from these readings.']],
 ['title'=>'Utility power outage maps and monitoring','module'=>'utility-outages','permission'=>'utility_outages.view','steps'=>['Open Module administration, Utility outages. Use Find available counties for a provider, select the counties this installation should monitor, and save monitoring settings. No agency selector or workspace change is needed. No county is chosen automatically.','The map reads saved data. Check selected providers now requests approved public feeds, at most once per minute per provider. For automatic checks, enable automatic checks in Utility outage monitoring and save. The single-agency settings also update the scheduled job. Hosting cron runs enabled jobs; visitor-triggered checks are optional. Disabling the module or automatic checks pauses monitoring.','County totals cover only selected providers. Unknown, stale or failed readings are not counted as zero. AES locations require an explicit county match. Midwest and Pioneer totals link to their official maps rather than placing unverified locations on this map.','Manual observations use your agency only. Enter the source, location, observation time and expiry. Mark a report resolved when service returns. Manual counts are separate from utility totals. Download current provider snapshot saves the displayed facts as JSON. For reporting, open Saved report snapshots, enter a title, choose whether to include the provider count chart, and save a fixed snapshot. Attach it to an incident, draft SITREP or EOC activation owned by the same agency. Stale and unknown readings remain labeled; manual observations are separate. SITREP printouts place this evidence at the end. Deleting a library snapshot preserves embedded SITREP copies, but linked incidents and EOC activations must be detached first.','Add a Utility power outages tile in Module administration, Situation Dashboard Settings. It uses this installation and the viewer permissions. Dashboard display reads saved data and does not call the providers or grant configuration access.']],
 ['title'=>'SITREP photos and river gauge graph tiles','permission'=>'sitreps.view','steps'=>[
 'Upload JPEG or PNG photos to the incident or its damage assessments. Select the primary incident in a SITREP, save the draft, then reopen it. Open Include incident and damage assessment photos, select up to ten images, add captions and print order numbers, and save with a change reason.',
 'To remove an unwanted saved river snapshot, open it from Saved gauge snapshots, expand Delete saved snapshot, type DELETE and confirm. The owning agency manager or Site Administrator can remove it. Gauge readings and copies already saved in SITREPs and their revisions stay intact.',
 'Printable SITREPs place photo attachments at the end, after river charts. Saved report-sized copies are kept in the report and its prior revisions, even if source images change or are removed. Restricted photos require restricted report distribution. Google Docs exports include formatted tables and embedded saved charts/photos. They use the saved revision and exclude unsaved live briefing context. Google may paginate differently from the Hub print view.',
 'In Module administration, Situation Dashboard Settings, add a River gauge graph tile. Select one authorized gauge and choose the last 24 hours, 72 hours or 7 days. Dashboard refresh reads stored observations without requesting new USGS data. Manual observations show points connected by dashed lines. A tile does not grant gauge-management permission or bypass disabled-module settings.'
 ]],

 ['title'=>'Agency workspaces, member roles and administrator assistance','permission'=>'help-center.view','steps'=>[
 'Use Change workspace to choose the agency you are working for. The change applies to every tab in this browser session. Your account, password and memberships are not moved. Existing agency accounts initially open their primary active membership.',
 'Each agency has its own role assignments. Open Agency administration, Member roles to assign Agency Administrator, Operator or Viewer to an existing member. This changes only that agency. Existing incident creation, update and restricted-record membership limits still apply. New memberships and custom role definitions remain Site Administrator tasks in this first update.',
 'Agency administration controls your agency details, module choices, themes, logo, report header and footer, Google exports and Active911 setup. Modules must first be available at site level. Your report branding follows the agency owning the record, rather than the person printing it.',
 'Site Administrators normally work in Site Administration. Change workspace, Assist agency gives temporary agency administrator access for 30 minutes without creating a membership or signing in as another person. The banner identifies support access and audit entries identify the real administrator. Change workspace, Enter Site Administration ends support. Expired or revoked access blocks old forms; reload before saving.',
 'For an exact member access check, return to Site Administration and use View as agency user. This follows that member\'s agency roles; support mode instead uses the standard Agency Administrator permissions.',
 'Shared scheduled jobs still run from the platform scheduler. Active911 connections, gauge monitoring and agency module choices continue to control the work needed by your agency. Open My agency, Automatic tasks to pause or enable your own automatic intake and weekly backups. Manual actions remain available. The shared scheduler must be enabled by Site Administration. Pausing a shared Active911 account affects every agency receiving calls from that account. Connection intervals and results remain on the corresponding module pages.'
 ]],
 ['title'=>'Agency module availability: turn off modules your agency does not use','permission'=>'agency_admin.manage','steps'=>[
 'Open My agency, Module availability. Turn an optional module off for your agency or enable it again. Help and core account/agency administration remain available. Site Administrators control installation and site-wide activation; enabling an agency preference cannot activate a site-disabled module.',
 'Turning a module off hides its navigation, agency settings and related help, and blocks direct module URLs for your agency accounts. Your records, roles, saved settings and approved report copies remain intact. This does not change other agencies. Weather is one module. Agency Weather settings provide separate Alerts, River gauges and CoCoRaHS switches.',
 'Agency-owned river polling and alert actions pause. Audio intake skips matching rules for opted-out agencies without consuming the scan budget needed by other agencies. Shared Active911 connections continue when an enabled routed agency still needs them. Disabled agencies are excluded from new automatic ownership, participation and module-origin sharing. If a primary route agency opted out, only an enabled additional route participant with shared-dispatch creation consent can replace it.',
 'Shared site-wide NWS and GIS feeds continue for enabled agencies; they are not separate agency feeds. Module emails are filtered for opted-out recipient agencies, and pending module messages are cancelled when processed if they are no longer eligible. Existing incident records are retained.',
 'Re-enable to resume using saved settings. Pending audio files may be processed when intake resumes. Required module dependencies must also be available. A Site Administrator can inspect or repair configuration without changing your opt-out preference.'
 ]],
 ['title'=>'Site Administrator: temporarily view an agency user account','permission'=>'modules.manage','steps'=>[
 'Open System, View as agency user. Choose an active agency, press Show agency accounts, then choose an existing active account. Agency Administrators expose agency settings; other accounts let you inspect their own navigation and record access. Site Administrator accounts cannot be preview targets.',
 'Press Start agency access mode. You see the selected account permissions in its primary agency workspace, including authorized shared records. The account roles, memberships, password, two-factor settings and sessions are unchanged. A warning banner identifies the agency and account.',
 'Editing is enabled using the selected account permissions. Login-security routes and Google connection callbacks remain unavailable in this mode; return to Site Administrator for those actions. The preview does not run pseudo-cron background checks. Audit entries identify the actual administrator and include the preview context.',
 'Use Return to Site Administrator in the banner to end preview. It also ends after 30 minutes or when the target account or primary agency is deactivated. Preview applies to all tabs sharing the same browser session. Use a separate browser session for simultaneous administrator access.',
 'An existing agency account is required to show real permissions accurately. Preview is a view of account access, not a test of that user password, two-factor sign-in, browser device or Google authorization.'
 ]],
 ['title'=>'Agency Google exports: connect an account and choose folders','permission'=>'agency_admin.manage','steps'=>[
 'Open Agency administration, Google export settings. Each agency has its own connection and saved folders. Site Administrators can select an agency to assist it. These settings remain accessible when export modules are disabled; exporting is available only through an enabled module and its export permission.',
 'In Google Cloud, enable Google Drive API, Google Sheets API and Google Docs API. Create an OAuth client of type Web application and register the exact callback shown on the settings page. Enter Client ID and Client Secret, then press Save setup first. Leaving Client ID blank uses the shared site application if configured. An API key alone cannot authorize access to private documents.',
 'Next press Connect Google account and sign in with the account that should own exports. Approve access. This does not create a Hub login or allow uninvited users into the Hub. Changing the application requires reconnecting. Reconnecting clears saved folder choices.',
 'Create a new folder on this page, or enable Google Picker API in the same Cloud project, enter a browser API key and project number, save, then Browse Google folders. Restrict the browser key to this website and the Picker API. Choose a folder in which the Google account can create files. With the limited file permission used by OPSHUB, a folder must be created or selected through the application; it does not automatically see every folder.',
 'Save the default folder. On Street Sheets select Save to, then Create Google Sheet. On a saved SITREP select Save to, then Create Google Docs copy. Choose agency default, My Drive, or a saved folder. The owning agency connection is used. Folder access is checked and a failed check stops the export.',
 'SITREP Docs copies contain the saved report sections, reporting details and copied river snapshots in an editable text layout. They do not reproduce the exact printable page design. Google edits do not change the saved Hub report or approval. Street Sheet formatting is retained. Each export creates a new copy.',
 'If Google reports an API disabled error, enable that API in the OAuth application project and allow time for Google to apply the change. Reconnect if account authorization was revoked. Existing connections are retained by the update. Use Remove connection to remove local authorization and folder choices; it does not delete exported files.'
 ]],
 ['title'=>'River gauges and manual water-level reports','permission'=>'river_gauges.view','steps'=>[
 'Select a gauge title to view graphs, readings and alert history. To manage alert levels, open Settings & Administration and search for River gauge alert levels. Choose the gauge, expand Alert levels and monitoring, then select Add alert level to set a named Advisory, Warning or Critical level. Choose the measurement, sensor/reference, unit, at-or-above or at-or-below threshold, and the age after which readings become stale. Feet thresholds support additional inches. Edit, disable or delete saved levels there. These are local monitoring levels, not official flood warnings.',
 'Add a River gauge monitoring tile in an agency dashboard or Site Administrator dashboard. Select which gauges belong in each tile: one gauge per tile or a selected group. Existing tiles must have their gauges selected and saved. The tile shows latest saved readings and local alert status only for those selected gauges and authorized agencies. Site Administrators can also select an agency scope. Refreshing a tile does not poll USGS. Stale, missing or unavailable data must not be read as normal. To send emails or create incidents, enable the corresponding actions on the gauge alert level. Dashboard refresh only displays saved status. The Home Weather alerts box also shows current river gauge alerts for agencies you can view, with links to the individual gauges. It shows up to three alerts, highest level first, and identifies stale or missing readings. It does not fetch provider data or trigger messages.',
 'Use Graph period to choose 24 hours, 72 hours or 7 days, then Update graphs. Charts use saved data, so this does not call USGS. Water level, streamflow, individual USGS sensors, manual reports and different units have separate charts. Manual reports show points with dashed connecting lines; these do not represent continuous measurements. USGS lines break across gaps longer than three hours. Each chart has its own vertical scale. One reading cannot establish a trend, and history grows as new readings are saved. The latest 1,000 readings per gauge are used if the selected period contains more.',
 'Activate River Gauge Data after applying its module migration. Open River Gauges or its Home card. Your agency sees only gauges owned by agencies you can view. Site Administrators can see all agencies.',
 'With Manage river gauges permission, open Module administration, River gauge administration. Use Discover station to see measurements, units, collection types and support before adding a gauge. Add a gauge automatically discovers the station too. Select your agency. Enter a USGS station number, or leave it blank and enter a local gauge name. Explain the measurement reference, such as feet above the marked zero on a bridge staff gauge. A USGS listing does not guarantee current readings.',
 'The Site Administrator can save an api.data.gov key under USGS connection and automatic checks. A saved key is protected and is never displayed. Leave its field blank to keep it. Enable ten-minute checks and configure hosting cron or visitor triggering. One run checks five stations; larger lists take multiple runs. Opening the page reads saved data and does not fetch USGS data.',
 'To import historical manual data, open a local gauge and choose Import historical manual CSV. Select the separator, text encoding and whether the first row is headings. Upload, explicitly select each column meaning, choose the exact date/time format, and use a unit column or fixed unit. An observer/source column or fixed name is required. Optional additional inches and notes can be mapped too. Preview all records before confirming. Up to 5,000 readings, 30 columns and 2 MiB per file. Invalid records block import; identical existing readings are skipped and conflicting values stop the entire import. Historical CSV data does not send alerts or create incidents. It remains separate from USGS. Preview expires after 20 minutes. Use Graph period and Start date to view imported history.',
 'For a manual report, open the gauge, choose Add manual water-level report, and enter the measured value, unit, actual observation time, observer and notes. All times use the site timezone. Manual reports remain separate from USGS readings and do not overwrite them. Use the same marked reference for repeat measurements.',
 'The reading list identifies its source, measurement, observation time, sensor, quality and observer. Old readings are marked after two hours. Provider outages retain previous readings. A missing measurement is not zero. Gage height is relative to the station reference, not necessarily river depth. Alert levels can email subscribed users and create an incident for the gauge owner. From River gauge settings, edit a level, enable Email subscribers and/or Create an incident, select incident type, open status and priority, then save. Incident creation requires agency create permission. Each user must opt in under Account, Email and notifications, River gauge alerts. For people without OPSHUB accounts, add up to 20 Outside email recipients on the alert level, one address per line. They receive gauge alert details without private incident or dashboard links, even when Email subscribers is off. Remove addresses and save to stop future alerts; existing queued messages are not recalled. Registered accounts must use their notification preferences. Outbound email and email delivery must be enabled. A first current reading meeting the threshold starts an event, with one email per subscriber and one incident if enabled. Repeated high readings do not repeat actions. A fresh reading back within limits rearms the level; a later crossing starts a new event. Stale readings, corrections to the same observation, and historical imports do not create alerts. Saving settings does not replay a continuing alert. The latest 20 alert events are listed on the individual gauge page. When a gauge alert creates an incident, it also saves a fixed reporting snapshot of its readings and status. Open the gauge, Save a reporting snapshot, to capture later updates and optionally link them to an incident you can update. Select Include a saved graph for reports and choose 24 hours, 72 hours or 7 days, with an optional historic start date. The latest 1,000 readings in that period are frozen with the snapshot. Manual lines need at least two readings of the same measurement and unit. Existing snapshots retain their original content; create a new snapshot to include a graph. Saved snapshots and their graphs show on the incident and printable incident report. In a SITREP draft, open Include saved river gauge snapshots, select up to 20 and save. The SITREP keeps its own copies for review, approval and printing; later gauge readings or deletion do not alter them. Snapshots include source, observation time, unit, measurement reference and alert status. Recovery does not close incidents or send recovery emails. Each configured level is independent: crossing two levels can produce two incidents. No flood forecasts are generated.',
 'Delete this gauge requires DELETE and permanently removes its readings. Take a backup first if they must be retained. Deactivating the module preserves data but pauses its jobs and disables its routes. Manage river gauges and Configure USGS polling are separate role permissions; provider setup remains Site Administrator only.'
 ]],
 ['title'=>'Site Administrator document recovery','permission'=>'procedures.manage','steps'=>[
 'Activate Document Library, open Manage Document Library, select a document and choose Site Administrator recovery. Only Site Administrators can use it. Disabled modules have no recovery exception.',
 'Review the document, agency, current revision and retained records. Take a site backup and stop editing the document during recovery. Pending or authorized requests for this document will be cancelled and replaced by the Site Administrator decision; prior reviewer details remain.',
 'Start correction draft requires a reason and CORRECT. It creates a new working revision and normal revision authorization. Readers still see the last approved copy. Save changes, submit the replacement for review and approve it through the usual workflow. Another local user with Document approval permission reviews the replacement; the administrator override remains available.',
 'Remove from live library requires a reason and REMOVE. It immediately hides the document from the reader catalog, direct reader access and default management list. Use the removed-document status filter to inspect history. This retains snapshots and original files rather than permanently purging them.',
 'Dependent documents and relationships are not rewritten automatically. Review their hierarchy or references if a document is removed. Exports, downloaded copies and queued/sent emails remain unchanged.',
 'Recovery is limited to documents belonging to this installation. Normal revisions use another local approver. Previews expire after ten minutes and must be repeated if records change. Failed database operations roll back the action.'
 ]],
 ['title'=>'Site Administrator EOC recovery','permission'=>'eoc.manage','steps'=>[
 'Activate EOC Coordination, then open Module administration, EOC recovery. This Site Administrator cleanup list includes voided activations belonging to this installation. Recovery pages, routines and Help are unavailable while the module is disabled. Agency users cannot use this recovery action.',
 'Search by activation number or name, then choose Preview deletion. The list shows ten entries per page. When EOC Coordination is enabled, activation pages also offer Administrative delete.',
 'Create and download a site backup and stop editing the activation. Review linked items before typing DELETE and entering a reason. Needs correction blocks the deletion. The reviewed preview lasts ten minutes.',
 'Periods, objectives, information items, resources, staffing, activity logs and handoffs owned by the activation are removed. Linked incidents remain. Independent SITREPs remain with deleted activation/period links cleared; approved content and approval state stay intact.',
 'An operational status linked to the deleted activation stays internal, with public display hidden and a review date set. Review and publish a correct status through Operational status after enabling the normal EOC module pages. No replacement level is chosen automatically.',
 'Deletion has no Restore button. Void keeps history. Files, exported copies, queued/sent emails and audit history remain. A failed database operation rolls back deletion and public-status changes. This administrative cleanup does not turn on the module or change agency role permissions.'
 ]],
 ['title'=>'Correct the owning agency of an incident','permission'=>'incidents.update','steps'=>[
 'Site Administrators open the incident and choose Correct owning agency. Ordinary Edit incident keeps ownership fixed and links to this correction. Choose an active agency allowed to own incidents.',
 'Give the previous owning agency View access is off by default. Enable it only when that agency still needs to see the incident. Other agency memberships or site-wide administrator access may still allow a user to view it.',
 'Preview the access list. Old automatic shares are revoked and the new owner automatic-sharing rules apply. Deliberate shares and revocations for other agencies stay unchanged; automatic rules do not broaden an existing manual grant.',
 'The incident number, times, source links and unit work stay unchanged. Agency-specific NERIS reports, damage assessments, maps, uploads and participation keep their existing ownership. Review them separately if they were entered under the wrong agency.',
 'Take a site backup, stop editing the incident, enter a reason and type MOVE. The preview lasts ten minutes. Changes to the incident, agency or sharing details require another preview. Database failures roll back the correction.',
 'This moves one incident, not future calls. Fix its matching Active911 rule or pager setting separately if future calls should go to the new agency. Existing reporting packages, exports and queued or sent emails remain; the correction sends no new email.'
 ]],
 ['title'=>'Permanently delete an incorrect incident','permission'=>'incidents.update','steps'=>[
 'Site Administrators open the incident and choose Administrative delete. This is separate from Void and Restore, which keep the record. It works with closed, restricted or voided incidents and includes retained data from disabled modules.',
 'Create and download a site backup first, then stop editing the incident during cleanup. Check the incident number, name, agency and linked-item preview. Permanently removed rows are erased; Kept rows remain with the incident link cleared. Needs correction rows block deletion.',
 'Incident notes, assignments, sharing, damage-assessment records and NERIS drafts, unit entries, snapshots, reviews and prepared packages are removed. Independent maps, SITREPs, EOC activations, attachments and source recordings remain. EOC association links are removed.',
 'Uploaded files and original audio are not physically erased. Google Sheets, other exports, queued or sent emails and audit history remain. Review the email queue if the mistaken incident generated notifications. Removed photo metadata may leave protected files for later storage cleanup.',
 'Enter a reason and type DELETE. The preview lasts ten minutes and must be repeated if the incident or linked counts change. A failure rolls back the database changes; permanent deletion has no Restore button.',
 'Linked pager records become Ignored and candidate reprocessing skips this site correction. CAD calls without another linked incident become Dismissed; ordinary incoming updates keep that dismissal. Manual source review can still create or link a new incident. This does not delete anything in Active911.'
 ]],
 ['title'=>'Transfer records from an incorrect agency','permission'=>'organizations.manage','steps'=>[
 'This correction tool is for Site Administrators. Open Organizations, edit the incorrect agency, choose Delete, then Transfer records to another agency. Choose an active destination and Preview transfer.',
 'Take a site backup first. Ask both agencies to stop editing during the correction. Review the destination carefully: its members may gain access to moved records, and moved accounts may gain access to destination records according to their permissions.',
 'The preview lists affected records, overlapping links and conflicts. Existing destination permissions, sharing choices, appearance settings and reporting identities win where entries overlap. The destination profile stays unchanged. Other conflicting records must be corrected before the transfer can run.',
 'Enter the reason and type TRANSFER. A preview lasts ten minutes; changes to agency profiles or affected counts require a fresh preview. A failed transfer rolls back rather than leaving a partial move.',
 'Moved Active911 connections and pager rules are paused. Review their ownership and routes before enabling them again. NERIS drafts return to Draft and require ownership confirmation, validation and approval again. Historical snapshots, prepared packages and audit content are not rewritten.',
 'The old agency becomes inactive. Stored backups remain with the old agency and retain their password. Download and delete those copies if needed, then use the separate Delete page to permanently remove the old agency. Any remaining linked items must be resolved first. This moves owned records; it does not erase unwanted operational data.'
 ]],
 ['title'=>'Replace and delete incorrect incident settings','permission'=>'incident_config.manage','steps'=>[
 'Site Administrators open Module administration, Incident configuration. Expand a type, status, priority or response category and choose Delete / replace. Ordinary configuration users may delete unused values but cannot replace values across records.',
 'The review page shows affected incidents and linked defaults or rules, including disabled modules. Choose an active replacement and Review replacement before typing DELETE. Unused settings can be removed without a replacement, except the default Open status, which must keep a valid replacement.',
 'References move to the replacement before the old setting is deleted. If a dependency conflicts, the entire change is rolled back. At least one active value must remain. Disabled modules do not need activation for this administrative cleanup.',
 'A replacement with different active/closed meaning requires acknowledgment. Opening and closing timestamps stay unchanged and should be reviewed separately. Automatic incident creation keeps the Open internal key on a non-closed replacement.',
 'Affected NERIS drafts need new validation and approval. Historical reporting snapshots, packages and audit records keep their original content. If both types have an agency NERIS suggestion, the existing replacement-type suggestion wins, as shown before deletion.'
 ]],
 ['title'=>'Site and agency data backups','permission'=>'backups.manage_agency','steps'=>[
 'Site Administrators open System, Data backups. Agency Administrators open My agency, Agency data backups. Select the site or an agency you administer. Create backup now stores an encrypted copy; Download saves a separate copy to your computer.',
 'Choose Show backup password and keep the password securely, separately from the download. Use a ZIP utility supporting AES-256 encryption. The password is needed even if the Hub is unavailable. Only four newest stored copies remain per scope, including manual copies.',
 'Site archives include database records and structure, local uploads and Document Library files, and the original configuration/application key. Agency archives contain owned records and referenced local files; they exclude other agencies shared records and security/provider secrets. Agency backup permission includes restricted agency records, so assign it carefully.',
 'The Site Administrator enables weekly automatic copies. The scheduled dispatcher checks hourly and creates one overdue scope per run. Hosting cron is preferred; visitor-triggered copies also require global pseudo-cron. Disabled optional modules do not stop this core job.',
 'Read manifest.json for excluded tables and missing files. External pager audio folders, remote sources, logs and application code are not included. Keep the matching application installer separately. A warning about missing files means the copy needs review. Generation currently limits uncompressed contents to 512 MiB.',
 'Download copies somewhere outside the hosting account. A backup on the same account cannot protect against losing that account. Delete removes one stored copy after typing DELETE; downloaded copies remain.',
 'Site recovery must use an isolated installation and a new empty database with the original application key. The CLI-only tools/restore-site-backup.php tool imports the site database and local files and keeps jobs and email off. Follow docs/DATA-BACKUPS.md before restoring. Agency exports do not yet have automatic re-import.'
 ]],
 ['title'=>'Edit email subjects and message wording','permission'=>'email.manage','steps'=>[
 'Site Administrators open Email delivery, then Edit email templates. Choose an email type to see its existing default subject and message. Defaults work without saving or creating a template.',
 'Edit the subject and message wording. Double-brace placeholders become real details when a message is queued. Each screen lists the placeholders it supports. For example, {{agency}} becomes the detected agency name in a pager notification.',
 'Keep {{action_link}} as ordinary text wherever the incident, audio or account link should appear. The Hub creates the actual link and includes its URL in plain-text emails. Required links cannot be removed. Other system messages keep {{original_message}} for their original information.',
 'Preview without sending uses fictional sample details and sends no email. Save template applies the wording to new messages. Already queued messages are unchanged. Restore default restores the original subject and body and removes optional additions for that email type.',
 'Invitations, verification and password recovery have separate templates. Previously saved introductions and footers carry forward. SMTP connection tests remain fixed diagnostic messages. Confirm real notification formatting after a normal test event; preview alone does not prove email delivery.'
 ]],
 ['title'=>'Configuration backup and preconfigured fresh installation','permission'=>'system.update','steps'=>[
 'Site Administrators open Administration, Configuration backup. Download the backup before replacing any installation files or database. This is a configuration backup, not a full copy of the site.',
 'Choose a passphrase of at least 16 characters and keep it separately. Check Include protected connection credentials if Active911, Google or SMTP/API credentials should survive the reset. Download the encrypted .opshub file and keep a second safe copy.',
 'Select Include users, roles and agency memberships to carry accounts, password hashes, enrolled authenticators and access settings. Without this option they are excluded. Incidents, CAD calls, audio recordings, reports, documents, imported GIS features, logos and uploaded files remain excluded. Export approved GIS snapshots separately and reupload files afterward.',
 'Extract the fresh-install ZIP into an empty site root and use a new empty database. Keep the old installation as a recovery copy until the backup preview and restored settings have been checked. Do not unzip a fresh-install package over a live installation as a cleanup method.',
 'During setup, select the modules used by the backup. Sign in as the new setup administrator, open Configuration backup, choose the encrypted file and enter its passphrase. Preview the sections and resolve missing module or migration items.',
 'The source administrator agency replaces the setup agency. Other agencies and their configuration links are recreated. Type RESTORE to apply the preview. The passphrase is not retained. A preview expires after 10 minutes and a completed restore cannot be repeated on the same installation.',
 'Polling, pager scanning and email delivery remain off. Check saved credentials, file paths and connection settings, review transferred users and permissions (or recreate them if excluded), and enable only the jobs you are ready to test. The tool does not contact Active911 or Google during restore.'
 ]],
 ['title'=>'Core features and optional reporting modules','permission'=>'modules.manage','steps'=>[
 'Help and How-To is a core component. It is included in setup and cannot be deactivated. Guides still follow your account permissions.',
 'NERIS Reporting and EOC Coordination are optional modules. EOC Coordination includes activations, staffing, objectives, resources, logs, handoffs and situation reports.',
 'Situational Awareness and Weather and Alerts are separate optional modules. Choose the capabilities needed during setup or use Administration, Modules afterward.',
 'Deactivating a module hides its pages and controls and preserves stored records. Reactivating makes those records available again. Existing agency permissions still apply.',
 'After uploading this conversion into the site root, apply System Updates 101 and 102. Historical database migrations are preserved; do not replay them manually.'
 ]],
  [
    'title' => 'Primary location use',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open Primary location use from the agency NERIS response. The reporting location appears for reference. Use Reporting location to change or review its address and coordinates; this page describes how that site was used.',
      'Choose Not applicable for this report or Record known location-use facts. Unknown optional answers may stay blank. Choose the primary use and any secondary use affecting the response. The old free-text Location use code working note is not automatically converted into these structured choices.',
      'Record the reason for vacancy when applicable and whether the location was in use. Vacant does not automatically mean unoccupied or not in use. If it was in use, record whether it was used as intended when known.',
      'Select any known modifiers, such as short-term rental, excessive fuel or hoarding. Exposure locations keep their own use details; these facts describe the primary incident location.',
      'Review the decision, check the agency review box and save. Hidden answers remain in the draft but inapplicable ones stay out of the active snapshot. Saving resets local validation and makes earlier agency review out of date.',
      'Confirmed coordinate pairs are prepared as WGS84 NERIS points with longitude before latitude. Unreviewed, missing or invalid coordinate pairs are omitted. This does not move map features or create polygons. Full external mapping, verification and submission remain pending.'
    ]
  ],
  [
    'title' => 'Additional hazard facts',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open Additional hazard facts from the agency NERIS response. Review the electrical/stored-energy, power-generation, CSST and medical oxygen decisions separately. Not yet reviewed stays unknown; it is not automatically treated as none.',
      'For electrical hazards, confirm no entries or add each known equipment type, such as an electric vehicle, battery-powered item or energy-storage system. Record whether it was the source or affected equipment. Crash involvement applies only to Electric vehicle types. Reignition and suppression methods are optional facts when fire was involved.',
      'For power generation, confirm no entries or add the known equipment. Solar/photovoltaic equipment has its own source/target and equipment-type questions. Wind turbines and other equipment do not use solar-only answers.',
      'CSST means corrugated stainless steel tubing used for gas piping. Record no CSST hazard, Not applicable or the known hazard facts. The questions separately ask suspected ignition source, suspected lightning and grounding. Do not infer grounding from whether lightning was suspected.',
      'For medical oxygen, choose Present, Not present or Not applicable. If present, record whether it contributed to flame spread when known. This does not replace medical patient-care documentation or change the incident type.',
      'Review the decisions, check the agency review box and save. Unknown optional follow-up facts can remain blank. Hidden draft answers are retained but excluded from active reporting when inapplicable. Removing a list row removes it from the current draft when saved. Saving resets validation and makes earlier agency review out of date. Full official validation and external submission remain pending.'
    ]
  ],
  [
    'title' => 'Exposure entries',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open Exposure entries from the agency NERIS response. Confirm No exposure entries when none are needed, or select Record exposure entries and Add exposure. Make a separate entry for each additional affected location; do not copy the primary incident into every entry.',
      'Choose Internal or External exposure. External exposure also needs the type of property affected, such as a structure, vehicle, outdoor environment or other object. Select the damage rating for each exposure.',
      'Enter and review the exposure location. Use its street, named site or a complete latitude/longitude pair. City or village and township are separate fields. Check the location review box. Unknown optional address details may stay blank.',
      'Record people present and the displacement count for this exposure if known. No and 0 are recorded answers; blank is unknown. Select apparent displacement causes. Exposure displacement is separate from primary-incident displacement and evacuation counts.',
      'Optionally record primary/secondary location use, vacancy reason and modifiers. Vacant does not automatically mean unoccupied or not in use. Intended-use questions apply only when the location was in use. Hidden draft answers are retained but inapplicable ones are excluded from the active snapshot.',
      'Review the entries, check the agency review box and Save exposure entries. Remove entry removes that exposure from the current draft when saved. Saving resets local validation and makes earlier agency review out of date. Old snapshots and unit/shared incident records remain unchanged. Full official mapping and external submission remain pending.'
    ]
  ],
  [
    'title' => 'Casualty and rescue entries',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open Casualty and rescue entries from the agency NERIS response. Confirm No casualty or rescue entries when none are needed, or choose Record person entries and Add person entry. Do not invent a person entry to complete a checklist.',
      'Make one entry per person. Choose Firefighter or Non-firefighter for the person injured or rescued. This is separate from who performed the rescue. Record the casualty outcome, rescue details, or both.',
      'Casualty choices distinguish uninjured, nonfatal injury and fatal injury. Injury cause and firefighter injury details are optional when applicable. Firefighter entries can include rank, years of service and mayday information; occupant presence-known details apply to non-firefighters.',
      'Choose the rescue method. A rescue or assisted evacuation performed by firefighters also needs its primary rescue action. Removal from a structure allows room, elevation, rescue path, isolation and suppression-relative details. Check only known rescue actions or impediments. None must be selected alone.',
      'Birth month/year, gender and race are optional schema fields. Use MM/YYYY for birth month/year and leave unknown facts blank. Do not put names or personal identifiers into review notes. These entries do not replace the agency patient-care records.',
      'Review the entries, check the agency review box and save. Remove entry removes that person from the current draft when saved. Earlier snapshots stay unchanged. Changing the person type or casualty/rescue choices saves only applicable follow-up answers. Saving resets local validation and makes previous review out of date. Full official validation and external submission remain pending.'
    ]
  ],
  [
    'title' => 'Incident-base facts',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open Incident-base facts from the agency NERIS response. Confirm the agency internal incident number. The shared Hub number is shown initially; change it if the agency uses a different number. This does not rename the shared incident.',
      'Choose Yes or No for people present and whether the response involved a person experiencing homelessness. Leave the answer blank if unknown. Enter whole counts for animals rescued and occupants or businesses displaced; 0 means none and blank means unknown.',
      'Check any known displacement causes. Displacement describes loss of use of the primary incident location; it is not automatically copied from hazardous-situation evacuation counts.',
      'Describe obstacles that affected the response and the final outcome, if known. Avoid personal identifying information. Leave optional facts blank while drafting; do not invent answers to fill the page.',
      'Review the incident number and facts, check the agency review box and save. Saving resets validation and makes an earlier agency review out of date. Reporting identity and reporting location are reviewed on their existing pages. Full official payload mapping and submission remain pending.'
    ]
  ],
  [
    'title' => 'Agency report review',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Save the reporting agency facts and each responding unit entry. Use Local completeness validation and resolve its findings. A passing check creates a local draft snapshot; it does not mean the report meets every external NERIS requirement.',
      'In Agency review, check the confirmation box and choose Request agency review. This records the request against the current snapshot. The reviewer needs reporting validation permission and permission to edit this agency response.',
      'The reviewer can Mark reviewed locally after confirming the facts, or Return for changes. Returning requires notes explaining what needs changing. Review history records the person, time, action, notes and snapshot.',
      'Reopen draft review allows another local review cycle. Editing any agency section or unit, or changing relevant incident facts or agency reporting settings, makes the earlier review out of date. Validate again and request review for the new snapshot.',
      'Older snapshots without a review fingerprint need a new local validation before review. No enrollment or identity checks are bypassed. Reviewed locally is an internal agency status, not external submission or NERIS acceptance.'
    ]
  ],
  [
    'title' => 'Hazardous-situation details',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Save a Hazardous situation reporting type for the reporting agency. Open Hazardous-situation details from its response page.',
      'Enter the estimated number of occupants or businesses evacuated. Enter 0 if none were evacuated; leave it blank if unknown. Select the incident outcome, including completed by fire service or handed over to another agency or property owner.',
      'Use Add material only for known materials involved. Enter the material name, DOT hazard class and whether a release occurred. Material rows are optional; an entered row needs those facts before local validation can complete.',
      'Yes reveals release questions for quantity, unit, physical state, affected environment and cause. Unknown release facts may stay blank. If you switch to No or unknown, the release draft is retained but excluded from the active snapshot.',
      'Remove material deletes that row when you save. Check the agency review box and Save hazardous-situation details. Saving returns the report to Draft. Each unit tasks remain on its own response page. Full official validation and external submission remain pending.'
    ]
  ],
  [
    'title' => 'Medical response details',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Choose the reporting agency on the incident. Save a Medical reporting type, then open Medical response details from the agency response.',
      'Choose the patient-care evaluation outcome confirmed by your agency. Examples include evaluated and care provided, no care required, declined care, or patient support services provided. Leave the choice blank while it is unknown.',
      'Record the patient status after arrival and intervention if known. Choose the transport outcome, including no transport, declined transport, another agency transport, EMS transport, or transport without a patient.',
      'Enter a patient-care report number only when available. This is a reference to your separate reporting system. Do not enter patient names or clinical narratives into the review notes.',
      'Check the agency review box and Save medical details. Saving returns the agency report to Draft. Unit tasks and actions stay on each unit page. Full official validation and external submission are still pending.'
    ]
  ],
  [
    'title' => 'Alarm and suppression details',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Save a structure-fire reporting type for the agency, then open Alarms and installed suppression on the agency response. Each agency reviews its own facts.',
      'Choose Present, Not present, or Not applicable for smoke alarms, building fire alarms, other alarms and installed suppression. Leave unknown choices blank while preparing a draft. Present shows the follow-up questions.',
      'For smoke alarms, record testing, operation, occupant response or failure reasons when known. For building and other alarms, select the installed types. For suppression, enter each known system and its coverage, operation, failure reason and number of sprinkler heads activated. Leave unused system rows blank.',
      'Cooking-fire protection applies to the confined cooking-appliance fire reporting type. Portable tools and each unit actions are recorded on their separate response pages.',
      'Review the facts, check the review box, and save. Saving returns the agency report to Draft. Reopen the page if another user saved while you were editing. The full NERIS verification and submission work is still pending.'
    ]
  ],
  [
    'title' => 'NERIS fire response details',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Select and save the applicable Fire reporting type on the agency response. Then open Edit fire details. These are agency-wide facts; record each unit task and action on its own unit page.',
      'Record water supply, the formal investigation decision, who investigated and suppression tools used. Leave unknown information blank. None is an explicit decision and cannot be combined with other choices in that list.',
      'Choose Structure fire or Outside fire after checking the actual location detail. For a structure, record the floor, arrival conditions, building damage, origin room and presumed cause. Ground floor is 1, negative numbers are below ground, and 0 means the floor is unknown.',
      'For an outside fire, record its presumed cause and any known acreage or ordinance decision. Zero acreage and No answers are kept. Switching the location choice preserves the other draft values.',
      'Review the agency facts, check the review box and Save fire details. Reopen to confirm the entries. An older fire draft is kept if Fire reporting types are removed, but stays inactive for reporting until a Fire type is selected again.',
      'Alarms and installed suppression systems have a separate page on the agency response. This page saves core fire details and does not submit an external report. Earlier snapshots remain unchanged.'
    ]
  ],
  [
    'title' => 'NERIS reporting location and dispatch address',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open an incident, choose NERIS report readiness, then Edit reporting location. The shared incident address appears for reference. Enter the reporting address parts yourself; the Hub does not guess how to split dispatch text.',
      'Enter the street number as written, street name, road type, city or village, township, county, state, country and ZIP or postal code. Leave unknown fields blank. Township is a separate local jurisdiction field. More building, room, rural marker and cross-street fields are available when needed.',
      'Enter both latitude and longitude or leave both blank. Use existing incident coordinates copies the map values only when you click it. Review the location and check its confirmation box.',
      'Choose whether dispatch used this same location, a different location, or whether that is still unknown. A different dispatch address has its own fields and confirmation. Its previous entries are kept if you switch to Same.',
      'Save reporting locations and reopen to check your entries. Saving resets local validation. The shared incident address and earlier snapshots remain as they were. Official mapping and full verification are completed in a later NERIS integration pass.'
    ]
  ],
  [
    'title' => 'NERIS units, actions taken and aid',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open an incident and choose NERIS report readiness. Shared facts such as incident name and location stay on the incident page. Choose the reporting agency whose response you are recording; each agency keeps a separate draft.',
      'Add a separate page for every unit that responded for that agency. Enter the unit local name or number, then record its staffing, response times, assigned task, actions and notes. The official NERIS Unit ID is separate from a department Entity ID and FDID. Leave an unknown official ID or staffing number blank.',
      'Enter known dispatch, en route, on scene, canceled en route and unit clear times on that unit page. Leave unknown times blank. Times must follow the response sequence. A canceled-en-route unit cannot also have an on-scene time, and a unit unable to dispatch should not have response times.',
      'Choose whether this unit took action. Actions taken shows a search box, suggested shortcuts and this unit’s selected actions. Search by name or click a suggestion to add an action. Remove corrects a choice. All actions opens the complete searchable picker, full-screen on phones. Done returns to the form; Save unit response keeps the changes.',
      'Suggested actions follow the final reporting types currently selected above, including changes not yet saved. Multiple types combine suggestions without duplicates; no selected type gives general shortcuts. Nothing is selected automatically. Record only what was actually done, regardless of what is suggested.',
      'No action taken shows reason choices. Not yet confirmed leaves the decision open. Switching away from Actions taken keeps its selections temporarily on this page; saving that new decision clears them from the draft. A no-action reason is saved only when No action taken is chosen.',
      'Confirm whether aid was given or received. Hub incident sharing alone is not aid. For each aid entry, enter the other agency, its official NERIS Entity ID when known, the direction relative to the selected reporting agency, and the official nature of aid agreed by the agency.',
      'Unknown agency IDs can stay blank in a draft. Local completeness requires official IDs, type and direction for recorded aid. No aid given or received is an explicit decision; Not yet confirmed remains incomplete.',
      'Agency-wide actions and aid stay in the agency response. Review confirmed unit actions before adding them to the agency summary; this does not happen automatically. Hub incident sharing alone is not aid. Record what the agencies actually agreed happened.',
      'Reopen a saved unit page to correct its entry, then save again. Previous snapshots keep earlier values. Each agency can keep up to 50 unit pages and 25 aid entries.',
      'Save before reviewing Next steps or validating. Local completeness checks that the reporting owner, unit pages, agency actions and aid have been reviewed. Full official-schema mapping, conditional validation, agency approval and external submission remain future work.'
    ]
  ],
  [
    'title' => 'NERIS readiness checklist and dispatch times',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open NERIS report readiness from an incident. Next steps describes the saved draft, so save your edits before using the checklist. Recorded means information is present locally; it does not mean a complete report can be submitted.',
      'If the agency marks the incident Not reportable, keep the operational record and revisit that decision if circumstances change. The page does not require a final reporting snapshot for that draft.',
      'Under Confirmed dispatch information, enter the dispatch run or call-for-service number separately from the provider event ID. Keep leading zeros. Record call received, call answered and dispatch-record creation times from a confirmed source.',
      'Choose the timezone used by dispatch for those three call times. Received must be no later than answered, and answered no later than dispatch-record creation. Do not substitute the Hub incident opening time or a unit dispatch time. Leave unknown times blank.',
      'Save source notes explaining where the times came from. Drafts can be incomplete. A local completeness snapshot needs the three call times and the existing reporting owner, type, location and response-time checks. Invalid dates or reversed times are rejected before saving.',
      'Use Edit incident to correct a missing location. A local address or complete valid coordinate pair passes the local check, but structured NERIS location mapping remains a later reporting requirement.',
      'Expand Additional reporting sections to review for applicable fire, alarm/suppression, medical or hazardous-situation topics. Requirements depend on saved final types and verified circumstances, including aid exceptions. These prompts do not replace full official-schema validation or a patient-care report.'
    ]
  ],
  [
    'title' => 'Agency NERIS reporting suggestions',
    'module' => 'neris-reporting',
    'permission' => 'agency_admin.manage',
    'steps' => [
      'Open Agency administration and find Suggested reporting types. These settings belong only to your signed-in agency. Apply Core update 084 if the page asks for it.',
      'Choose a local call label, search for a NERIS type and save. Start with specific labels such as Lift assist. Broad labels such as Fire or EMS request may not describe the confirmed response; leave them without a suggestion when unsure.',
      'Use Edit to change a saved suggestion, or Remove to delete a bad setting. These changes do not update existing incidents, dispatch rules or provider connections. No example mappings are installed automatically.',
      'On an incident, open NERIS report readiness. A suggestion from the incident-owning agency is shown for review. Check the actual response, then choose Review and use this suggestion if appropriate. It fills an empty type choice and preserves existing choices. If all three are filled, choose manually.',
      'Save the reporting draft to record the final choice and its reviewed suggestion source. The local incident type and original CAD or audio information remain separate. A suggestion does not establish a diagnosis, reporting compliance or an approved submission.'
    ]
  ],
  [
    'title' => 'NERIS report readiness and reporting identifiers',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open an incident and choose NERIS report readiness. The incident must be accessible to your account. Viewing a shared incident does not automatically give you permission to edit its report.',
      'Decide whether this incident needs a NERIS report. Leave Not evaluated or Undetermined while checking. EMA events, exercises and other coordination records do not automatically require fire-service reporting.',
      'Select the reporting agency associated with this incident. Its NERIS Entity ID identifies the reporting owner. A state-issued FDID is a separate identifier and must not be entered in the NERIS Entity ID field.',
      'Agency Administrators can enter their own officially assigned identifiers in Agency administration, under Agency reporting identifiers. Preserve all five FDID digits, including zeros. Enter the ten-character NERIS Entity ID only if it has been assigned. A changed Entity ID resets local enrollment and reporting enablement; a Site Administrator confirms enrollment separately.',
      'Search Final reporting types using words such as lift assist, breathing or smoke. Choose up to three different types based on the confirmed response outcome and mark one as primary. Leave all three blank if the outcome is not known yet. Saving a draft does not require a complete final report.',
      'Your local call type and original Active911 or pager information remain separate. Selecting a NERIS type does not reroute the call or rename its operational type. The catalog version and selected identifiers are saved with the reporting draft.',
      'Older free-text classifications are retained for inspection. Replace unknown or retired values with current selections before local validation. Saving resets earlier local validation; existing snapshots remain unchanged.',
      'Save draft, then reopen it to check your selections. Local completeness validation checks the reporting owner, types, location and basic times. A passing check creates a local snapshot only. It does not validate the complete official schema, submit data or establish NERIS compliance.'
    ]
  ],
  [
    'title' => 'Pager Audio and incident links',
    'permission' => 'pager_audio.view',
    'steps' => [
      'Open Pager Audio to review a recording before it is relied on. Check the agency, page time, filename, audio, and any incident link together.',
      'Listen to the recording when possible. A filename rule helps sort pages, but the recording is the best way to confirm what actually happened.',
      'Use the incident link only after the page belongs with that incident. Authorized users can link or unlink a recording, then confirm the attachment on the incident page.',
      'If the agency is wrong, the page is missing, or the recording cannot play, do not guess. Ask an administrator to check the source folder, importer settings, and filename rules.'
    ]
  ],
  [
    'title' => 'Pager Audio importer settings and rules',
    'permission' => 'pager_audio.manage',
    'steps' => [
      'Start by naming the recorder and choosing its timezone. The source identifier should stay the same when you only rename or move a working recorder.',
      'Enter the server folder where the recorder places finished MP3 files. This is a folder path on the server, not a website address. Use Run scanner now to check the folder once before relying on a scheduled job.',
      'Create one filename rule for each agency key used by the recorder. Choose Always hold for review while testing. After several correct results, choose a more automatic action only if the agency is comfortable with it.',
      'Set the default incident details and matching windows in the rule. Shorter windows reduce accidental matches; leave active incidents available only when that fits the agency workflow.',
      'Add a recurring pager-test schedule for routine tests. Choose Ignore for tests that need no record, or Keep for review when staff should be able to confirm the test arrived. A schedule temporarily overrides the normal rule.',
      'Retention can permanently delete source MP3 files. Back up recordings first when records policy requires it. Missing-file checks only mark missing recordings unavailable; they do not delete incident history.'
    ]
  ],
  [
    'title' => 'Using the operational map',
    'permission' => 'mapping.view',
    'steps' => [
      'Open Map and use the available selectors to narrow stations, facilities, hydrants, incidents, or damage assessments.',
      'Select a point and review its description and source context.',
      'A point using the agency primary facility as a fallback is not a verified incident location.',
      'Missing points may reflect filters, permissions, or missing location data. Confirm the underlying record before changing a location.'
    ]
  ],
  [
    'title' => 'Weather alerts and freshness',
    'permission' => 'weather_alerts.view',
    'steps' => [
      'Open Weather & Alerts and read the provider status before relying on a displayed alert. A delayed provider check means the list may not contain the latest change.',
      'Open the alert and review the official event name, affected area, sent time, effective time, ending or expiration time, and provider details. The Hub stores and displays official NWS information; it does not issue a warning.',
      'An acknowledgment records that you reviewed an alert. It does not cancel the alert, notify the public, create an incident, or activate the EOC.',
      'Use History for alerts that are no longer active. If an alert is stale, unavailable, or differs from current official information, check the official NWS source and ask an administrator to review polling health.'
    ]
  ],
  [
    'title' => 'Field assessments and offline work',
    'permission' => 'damage_assessment.view',
    'steps' => [
      'After an offline-field software update, save any unsaved form work to the local queue and close every pre-update Field assessment tab before changing users. Reopen online after upload. Old running tabs cannot acquire the new context checks in place; do not clear browser storage or delete pending work.',
      'Offline drafts are separated by the signed-in user and active agency. Open the field page online in the correct workspace before leaving connectivity. Switching accounts or agencies locks older field tabs without deleting pending drafts or photos. Reopen the matching account and agency to continue.',
      'Older unassigned drafts stay outside the normal queue. Use Review recovery while online: OPSHUB checks currently active device enrollment for your account and agency. Confirm ownership before moving matching drafts; other drafts remain untouched. Recovery keeps photos, timestamps and retry identifiers. A duplicate destination stops the move without overwriting either copy.',
      'Queue separation is not encryption. Use an agency-controlled, screen-locked device and separate browser profiles for different operators when practical. Clearing the current workspace queue removes only its local copies; never clear pending work before successful synchronization.',
      'Choose the incident first. Every assessment belongs to that incident and remains visible only to people allowed to work with that incident and its agency.',
      'Start as Draft while collecting observations. Choose Submit for review only when the address, location, damage details, and notes are ready for an authorized reviewer.',
      'Enter the location that was observed or confirmed. GPS coordinates can help, but a missing coordinate, a broad address, or a map fallback is not a verified location.',
      'Record property use, occupancy, access, hazards, utility conditions, affected people or units, referrals, and field notes only when you know them. Leave an unknown value blank instead of guessing.',
      'Upload only relevant protected photos. Confirm the picture, date, and location before saving. Reviewers can correct photo details and recover deleted records when authorized.',
      'For offline work, keep the browser open and the device protected until the queue reports that every assessment and photo synchronized. Then open the server record and confirm the saved information before deleting local device data.'
    ]
  ],
  [
    'title' => 'Organizations, capabilities, and sharing relationships',
    'permission' => 'organizations.manage',
    'steps' => [
      'An organization identifies the agency or partner accountable for its records. Set its name, type, jurisdiction, normal response scope, contacts, and active status before creating operational records.',
      'May own incidents, May participate in incidents, and May have user accounts are separate choices. A capability or a sharing relationship does not grant any of those rights by itself.',
      'Add every operational capability the organization can provide, then choose one primary capability. Capabilities describe services; they do not grant application permissions or incident access.',
      'Add facilities only for confirmed stations, offices, posts, or partner locations. Review address and map position before saving because a facility is not proof of an incident location.',
      'A sharing relationship is directional. A rule from Agency A to Agency B does not create a rule from Agency B to Agency A. Review the scope and purpose before saving.',
      'Deactivate an organization when it should no longer be offered. To correct a capability, use Organization capabilities, then Review deletion. The Site Administrator can move assigned agencies to another active capability before deleting the incorrect entry. Duplicate assignments are combined and primary status is retained. Review Fire Suppression changes for their effect on NERIS readiness.'
    ]
  ],
  [
    'title' => 'Account security and recovery',
    'permission' => '',
    'steps' => [
      'Open Account, My security to manage passkeys, security keys and an optional authenticator app. Use a unique password for the fallback sign-in workflow.',
      'Register a passkey or FIDO2 security key using the device PIN or biometrics. OPSHUB stores the public credential; biometric data stays on the device. Registration is tied to this site hostname.',
      'On the sign-in page choose Sign in with a passkey or security key. Existing email/password sign-in remains available, but a password alone does not bypass the enrolled verification policy.',
      'Keep a second passkey or an authenticator and private recovery codes before relying on one device. Revoke lost passkeys and sessions from account security; contact an administrator if you cannot complete recovery.',
      'Never put passwords, setup keys, recovery codes or sign-in codes in operational records or messages. Signing out and revoking sessions are separate from deleting a passkey.'
    ]
  ],
  [
    'title' => 'Roles, audit history, and public settings',
    'permission' => 'roles.manage',
    'steps' => ['Roles determine what a person may do within this installation. Outside participating agencies have no local accounts or record access. Give the smallest role that supports the person’s job.','Audit history records actions after they occur. Use filters to investigate a record or configuration change; do not rely on it as permission to make a change.','Public-home settings control only specifically approved public information. Review every public label, filter, and source before publishing.']
  ],
  [
    'title' => 'Operational maps and local closures',
    'permission' => 'mapping.view',
    'steps' => ['Use map filters to narrow authorized information. A mapped point is useful context, but verify the record before using it operationally.','Create a road closure only when you can confirm its location, reason, timing, ownership, and visibility. Use Add road closure on the Incident or Public Conditions map. Publishing or withdrawing a public notice requires Manage public road closures permission in addition to the normal editing permission. With that permission, check Make this closure public when saved to publish it, or uncheck it to withdraw it. Only the public note is released, not operational notes.','External sources such as OHGO remain provider information until a person deliberately creates a local record. Do not assume a provider item is an approved local closure.']
  ],
  [
    'title' => 'Reference lookup',
    'modules_any' => ['safety-references'=>'safety_references.view','emergency-response-guidebook'=>'erg.view'],
    'permission' => '',
    'steps' => ['Use NIOSH and ERG references as lookup aids and verify the source, edition, and operational context.','Reference entries do not replace current agency procedures, command direction, medical direction, or the official source material.','Administrators should keep approved reference content, source dates, and access restrictions current.']
  ],
  [
    'title' => 'Site Administrator dashboard deletion',
    'permission' => 'situational_awareness.manage',
    'steps' => ['Activate Situational Awareness, open Situation Dashboard Settings, select the incorrect dashboard, then choose Review dashboard deletion. Only the Site Administrator can delete an entire dashboard through this recovery tool.','Review the owner and counts of tiles, external-source configurations, shares and display settings. Enter a reason and type DELETE. If the dashboard changed, refresh and review again.','Deletion preserves underlying incidents, weather alerts, road closures and external content. Saved dashboard links stop working. After deleting a default dashboard, select another default if needed.']
  ],
  [
    'title' => 'Situational dashboards',
    'permission' => 'situational_awareness.view',
    'steps' => ['Open a dashboard only for information your account is authorized to view. A tile can show stale, unavailable, or blocked source status.','Agency administrators manage their agency dashboard; Site Administrators may manage shared dashboards. Review ownership and sharing before changing tiles.','Keep wallboard layouts readable on mobile and tablet screens. External sources remain subject to their own availability and display rules.']
  ],
  [
    'title'=> "Getting started and account security",
    'permission'=> "",
    'steps'=> [
      "Sign in with a registered passkey, or use your assigned email and password and complete the required verification or enrollment. Passkey registration and authenticator setup are under Account, My security.",
      "Use the navigation to open the features available to your role. Contact your agency administrator if access is missing.",
      "Keep recovery codes in a secure location. Never include passwords or recovery codes in incident narratives.",
      "Sign out when finished on a shared device."
    ]
  ],
  [
    'title'=> "Organizations, agencies, and record access",
    'permission'=> "",
    'steps'=> [
      "This installation has one configured agency that owns its operational records.",
      "Your visible records depend on your local account permissions, enabled modules and restricted-record controls.",
      "Manually entered participating agencies record outside involvement only. They receive no local accounts or record access; optional cross-install data exchange remains disabled.",
      "Ask an administrator to correct your local account or role rather than creating duplicate accounts. Workspace switching and additional local agencies are retired."
    ]
  ],
  [
    'title' => 'Situation reports: draft, review, and approval',
    'permission' => 'sitreps.view',
    'steps' => [
      'Create a Situation Report for the correct reporting agency and reporting period. Use Operational for real events and Exercise, Training, or Test for practice records.',
      'Link an EOC activation, operational period, or primary incident only when it belongs to the same agency and is the right source context. Linked records are not copied automatically; review them before writing the report.',
      'Write only information that has been observed, confirmed, or approved for distribution. Use Internal or Restricted distribution deliberately, then review each section, map link, and distribution note before saving.',
      'Saving creates or updates a draft. Submit for review when it is ready; an authorized approver approves the exact revision or returns it to draft. A change reason preserves why a later revision differs.',
      'In Reporting details and next steps, name the person who prepared the report, their title and agency. This is separate from the account that created the draft. Record the jurisdiction, threat level and EOC level using your locally approved names.',
      'Choose Yes, No, Unknown or Not reported for the local emergency declaration. Yes requires its date. For the other choices, leave the date blank. A declaration entry documents a decision; saving a report does not declare an emergency.',
      'Record water, communications, roads, bridges and transit impacts, plus human-service notes. Include the sources and when the information was current. For power outages, fatalities, injuries and shelter counts, select Estimated or Confirmed and enter a whole number. Zero is valid. Unknown, Not reported and Not applicable require an empty count.',
      'Record critical resource shortfalls, outstanding State EOC or regional coordinator requests, and allocation or fulfillment status. Write next-period priorities and their intended timeframe. Review linked information before incorporating it; it is never copied automatically.',
      'The expanded details appear in saved reports, review and printing. Older reports show Not recorded until someone deliberately updates a draft. Approved reports remain locked; returning to draft and editing retains the prior revision. If saving asks for System Updates, an administrator must apply the pending SITREP reporting-details migration first.',
      'Use the printable report as a final review copy before distribution. Approval does not itself send the report externally.'
    ]
  ],
  [
    'title' => 'Reports and Analytics: safe use of results',
    'permission' => 'reports.view',
    'steps' => [
      'Reports include only records your account is allowed to see. Counts can differ between users because agency membership, incident sharing, restricted-record access, and submitted-record rules still apply.',
      'Set the date range and available filters before drawing conclusions. Read the displayed sample and excluded or incomplete counts with the results.',
      'Use Quick period for Last 7 days, Last 30 days, This month, Previous month or Year to date. Dates follow the installation timezone and include today where applicable. These buttons submit the current filters and replace both dates; Run report uses the dates you enter. Print and CSV links retain the dates used to generate the displayed results.',
      'Response-time results use available recorded timestamps. Missing, corrected, or out-of-order times can reduce the sample, so do not treat an average as a complete performance record.',
      'Choose a chart only to help read the data. Tables retain the exact values. Print and CSV export use the current authorized filter scope and must be handled through the agency approved distribution process.',
      'With EOC Coordination enabled and EOC viewing permission, Reports also offers an activation register. It selects activations by their start date and shows their current status, not historical status as of the report end. All classifications are included unless filtered. Only deactivated records with valid recorded times contribute to the duration average; active durations are not estimated. Staffing and private logs are outside this report.',
      'Damage-assessment activity requires the Damage Assessment and Incidents modules plus their existing viewing scope. It counts server-created assessment records in the selected period, including drafts and all incident classifications unless filtered. Workflow and severity are current values; only currently Verified records contribute to verified severity. Output excludes location, photos, people counts and private notes. Printing and CSV each require both reporting and Damage Assessment output permission.'
    ]
  ],
  [
    'title'=> "Incident workflow",
    'permission'=> "incidents.view",
    'steps'=> [
      "The incident list starts with 10 records per page. Choose 25, 50, or 100 under Per page and press Apply to see more. Previous, Next, and page numbers keep your search and filters; applying new filters starts at page one.",
      "Search by incident number, name, agency, or address. Use Source to show All, Audio, or Active911. All includes manually created incidents and every other incident you can access. The Source column identifies the origin or linked dispatch records; it does not grant permission to listen to audio or open CAD details.",
      "Choose the agency carefully when creating an incident. The owning agency controls the normal record scope; creating an incident does not automatically give every agency access.",
      "Use the correct classification. Operational records are for real events; Exercise, Training, and Test records keep practice work separate from real operations.",
      "Record the actual address, location description, coordinates, reported time, opened time, commander, and initial report when they are known. Leave an unknown value blank rather than guessing.",
      "Open the incident before adding narratives, documents, assessments, shared agencies, or other linked operational data. Confirm the status, priority, location, and visibility first.",
      "Restricted incidents need the additional restricted-record permission. Sharing an incident gives only the access you explicitly grant; it does not change ownership or grant agency-wide administration.",
      "Use the printable report as a review copy before distribution. Correct the record itself when a material field is wrong so later reports use the same reviewed information."
    ]
  ],
  [
    'title'=> "EOC operational-period handoffs",
    'permission'=> "eoc.view",
    'steps'=> [
      "Create an EOC activation for the correct agency and choose the appropriate level, status, classification, activated time, location, and EOC Manager. An activation is not created by a weather alert or a page automatically.",
      "Keep objectives, priorities, current situation, unmet needs, and planned actions specific to the activation. Update the activation as the situation changes so the next shift sees the current record.",
      "Use staffing and activity areas for operational work that belongs to this activation. Check the activation number and agency before adding material to avoid placing it on the wrong record.",
      "For an operational-period handoff, record the outgoing and incoming supervisors, current situation, priorities, safety concerns, outstanding needs, resources, staffing changes, and assigned follow-up actions.",
      "Choose Activation-wide only when the handoff applies to the whole activation. Otherwise choose the correct operational period. A manager can acknowledge a draft; superseding preserves the old handoff and requires a replacement record.",
      "Use printable activation, staffing, activity, and handoff reports as review copies before distribution through the agency's approved process."
    ]
  ],
  [
    'title'=> "System updates and modules",
    'permission'=> "modules.manage",
    'steps'=> [
      "Back up the application files and database before any update, migration, module activation, deactivation, or retention change.",
      "Extract a trusted release package directly into the application root so its folders merge with app, modules, plugins, and other existing site-root folders.",
      "Apply pending Core updates first, then required module migrations. A migration changes database structure or saved data; it is not undone by refreshing the browser.",
      "Activate a module only after its dependencies and migrations show ready. Deactivation preserves stored data and history but stops the module routes and jobs from being available.",
      "Use real hosting cron for regular jobs whenever possible. Pseudo-cron needs visitor traffic and can run late. Job enabled means it may run; it does not itself create a hosting cron task.",
      "Security policy sets whether each role must enroll in two-factor sign-in. Resetting a user two-factor setup requires them to enroll again and should be used only with a recorded reason."
    ]
  ],
  [
    'title' => 'Home dashboard and latest activity',
    'permission' => '',
    'steps' => [
      'Home shows the operational records and tools your account is allowed to see. The active operational incident count includes non-closed Operational records, including drafts. Test, Training and Exercise records are excluded. Configured-agency and restricted-record permissions still apply.',
      'Latest operational incident activity shows up to three recent timeline entries and newly created Operational incidents. Test, Training and Exercise records are excluded. Select an item to open the incident record.',
      'A new Operational incident can appear before anyone adds a narrative or other timeline entry. A record may be absent from Home because it has a different classification or your account cannot view it.',
      'Use Create incident only when your role is authorized to create records for this installation.'
    ]
  ],
  [
    'title' => 'Email notification settings',
    'permission' => '',
    'steps' => [
      'Open Account, then Email and notifications. Your verified email address is required before optional operational notifications can be delivered.',
      'Turn on only the notices you want. New incident, Pager Audio, failed sign-in, and incident-sharing notices are separate choices for your account.',
      'Messages enter the Hub email queue. Delivery depends on the Site Administrator enabling and maintaining outbound email; a saved choice does not send messages directly from the page.',
      'You receive only notices for records you are authorized to view. Site Administrators may receive notices across agencies they are authorized to oversee. Security, invitation, verification, and recovery messages remain available even when optional notices are off.'
    ]
  ],
  [
    'title' => 'Users, roles, and agency memberships',
    'permission' => 'users.manage',
    'steps' => [
      'A global application role controls which kinds of tools an account can use. An agency membership controls which agency records that person can see or work with.',
      'Set one primary agency for every account. Add an additional membership only when that person actually represents another agency; do not create a second account for the same person.',
      'Use the membership checkboxes to grant narrowly scoped incident creation, updates, restricted-record viewing, or delegated user administration for that agency. These choices do not change the global role.',
      'Agency Administrators can manage only eligible Operator and Viewer accounts within their own authorized agencies. Site Administrators manage system roles and cross-agency memberships.',
      'Revoke sessions after a suspected device loss, password exposure, or role change. Deactivating an account prevents sign-in but keeps historical record attribution.'
    ]
  ],
  [
    'title' => 'Agency Administration',
    'permission' => 'agency_admin.manage',
    'steps' => [
      'Agency Administration is limited to the agencies your account is authorized to manage. It does not grant access to site-wide settings or another agency’s records.',
      'Use the cards to manage your agency profile, users, documents, maps, dashboards, and any enabled agency-specific integrations.',
      'Changes made there affect the selected agency. Review names, ownership, sharing, and visibility before saving.',
      'Ask a Site Administrator for help with shared scheduled services, global email delivery, module activation, or a setting that is not shown in Agency Administration.'
    ]
  ],
  [
    'title' => 'Active911 call intake: agency setup and review',
    'permission' => 'active911.view',
    'steps' => [
      'Active911 in Operations Hub is read only. It brings calls into the Hub for review; it never sends a page, acknowledgment, or update back to Active911.',
      'For normal setup, an Agency Administrator opens Agency Admin, then Active911 call intake. Save the refresh token once for the agency account, select how often to check for calls, and save the setup. The token is protected and is never displayed again.',
      'If one Active911 account carries calls for more than one local agency, check This is a shared dispatch account. Save that account only once. Do not copy the same refresh token into a separate setup for every receiving agency.',
      'After saving a token, choose Test connection. This confirms that the saved account can be read and does not import calls. Then choose Check Active911 now for a one-time read-only import, or leave automatic checks on for scheduled checks.',
      'In dispatch details, WS: identifies the page group that was paged. It is a routing group, not the incident type or an official agency identifier. For example, WS: TEAM_A means the page group value is TEAM_A; choose Page group and enter TEAM_A in the call rule. Group names and meanings depend on the dispatch account.',
      'Create a call rule for each group that needs a different destination. Choose Page group, Provider agency, Unit, Call code, or All other calls. Enter the exact value shown in a real call, then choose the local agency that should own matching calls.',
      'For a shared account, use Also share this call with when another agency needs to see the same call. The agency selected as the destination remains the primary owner. Use Edit or Delete beside a saved rule to correct it later.',
      'Choose an incident type such as EMS REQUEST or Fire when a matching rule should support development automatic incident creation. Without a rule and incident type, the call remains in the review queue for a person to decide.',
      'Open CAD intake to review imported calls. Check the agency, location, dispatch time, and details. An authorized reviewer can link an existing incident, create and link a new incident, or dismiss an invalid call. Older incidents keep their original titles and types.',
      'Site Administrators can open API field inspector from Active911 settings to see live response fields, examples, and current importer uses. Read API sample uses the saved Access Token without importing or renewing tokens. Inspect stored call makes no API request and shows only the normalized fields already retained. Download inspection JSON saves credential-redacted data for authorized development reference.',
      'Site Administrators oversee the shared background service and can help an agency with its connection when asked. Delete setup is only for a duplicate or abandoned connection. It removes that setup and its connection-only calls, but keeps existing Hub incidents.'
    ]
  ],
  [
    'title' => 'Active911 shared dispatch routing',
    'permission' => 'active911.manage',
    'steps' => [
      'Use a shared dispatch account only once, under the agency that owns the Active911 credentials. Do not paste the same refresh token into a second connection.',
      'WS: in the call details means page group. A single page group can include more than one agency. Confirm its membership with the dispatch account owner; do not assume the letters describe only one department or that they identify Fire versus EMS.',
      'Create one call rule for each page group, provider agency, unit, or call code that should go to a different local agency. Copy the matching value exactly from a saved call.',
      'For a page group covering multiple agencies, choose one primary receiving agency and add the others under Also share this call with. If a receiving agency is missing, create its agency record first. The owner remains the primary agency for the local incident. Use call details and classification rules to decide the call type separately from its page group.',
      'If a saved call was routed incorrectly, correct the rule first. A Site Administrator can then use Recheck routing on that saved call. This is a local operation and does not contact Active911.',
      'Open Which agency owns each unit? to add an exact identifier or a numeric range. Choose the local agency, or leave it as Outside agency and enter its name. Outside agencies do not need an account. Edit and Delete controls are available on each saved assignment.',
      'In saved-call review, Agency participation and reporting separates the routing, dispatched participation, incident access and agency draft. New shared-route incidents grant configured participants participation access if no share already exists. Existing revoked, expired or limited shares are preserved. An incident manager with assignment and sharing permissions can use Review / add participation for a routed agency; it does not create or submit a report. Restricted incidents use the normal sharing controls.',
      'A receiving agency must enable shared dispatch incident creation before another agency account can create its incidents automatically. Each agency retains its own reporting draft and unit entries. Separate provider alerts remain separate even when their run numbers match. Link related calls to an authorized existing incident, or use Related incidents and Same event for separate incident records; arrival order does not choose their agency.',
      'For explicit response times, link the call to the incident and open the reporting agency individual unit page. On a new unit page, Use explicit unit times from a linked Active911 call offers only units mapped to that agency. Select the source, review the editable dates and times, confirm actual response separately, then save. The source block is retained. Existing unit entries are not overwritten.',
      'Only Dispatched, Enroute and On Scene directly below a standalone bracketed unit heading are used. Metadata or narrative ends the block. Repeated conflicting times stay blank. ACK/ONS shorthand is not parsed. Dates come from the saved call dispatch date; check midnight transitions yourself. Missing dates cannot be guessed.',
      'Exact unit assignments override numeric ranges. Overlapping ranges that identify different agencies are flagged rather than guessed. These assignments do not route calls automatically. Call review shows dispatched units, their identified agencies, unresolved assignments, and agencies missing from the current routing. Dispatched does not mean the unit responded or arrived.',
      'Use Delete setup only for a duplicate or abandoned connection. It removes connection-only call records and protected credentials, while existing Hub incidents remain.'
    ]
  ],
  [
    'title' => 'Weather alert settings and monitored areas',
    'permission' => 'weather_alerts.manage',
    'steps' => [
      'Open Module administration, Weather, then Alerts settings. Enable Alerts for your agency, enter the state code and the official county or forecast-zone codes separated by commas, then save. Blank county or zone codes monitor the whole selected state.',
      'Each agency owns its monitored areas and automatic-check choice. Other agencies are unchanged. Site Administration supplies the NWS contact email and controls the shared polling interval and scheduled job.',
      'Open Weather, Alerts for the saved alerts matching your agency area. Use Saved snapshots to freeze an alert under your agency and attach it to an incident, draft SITREP or EOC activation. Saved evidence includes the provider ID, alert details, instructions and capture time.',
      'A snapshot does not issue a warning, send a notification, create an incident or activate an EOC. Return a SITREP to Draft before attaching or removing evidence. Removing an attachment leaves the original Weather snapshot available.',
      'Site-wide public-home publication settings are separate from agency monitoring. Site Administration controls qualifying alerts on the public page.'

    ]
  ],
  [
    'title' => 'Reviewing KML map imports',
    'permission' => 'mapping.import',
    'steps' => [
      'Stage a KML file first. Staging parses the features for review; it does not publish the layer or keep the original file as a public download.',
      'Set the owning agency, intended visibility, and optional incident carefully. An incident layer is visible only to people who already have access to that incident.',
      'On the review page, inspect valid rows and leave parsing-error rows out. Choose the primary map label and an optional secondary label from the imported fields. The feature-card preview shows what map users will see.',
      'Use Preview locations and labels on the map to click the actual area, line or point. Orange highlights identify the selected feature. Change its manual names and watch the card update, or use Find a feature and Go to this row to inspect missing source data. The same visual review is available for staged KML and GeoJSON in agency map workspaces.',
      'Use the Add missing source data area when the import has no necessary value. Those values are kept as reviewer-supplied data and do not overwrite the original source properties.',
      'Use a manual primary or secondary label only for that one feature. Uncheck records that should not be published, then approve the selected features. The chosen access rules remain in effect after import.'
    ]
  ],
  [
    'title' => 'County GIS snapshot review',
    'permission' => 'mapping.import',
    'steps' => [
      'Add only an approved county ArcGIS layer URL and record the applicable permission or reuse terms. Adding a source creates an option; it does not download data.',
      'Enable a source only when it is ready to be refreshed. Use one batch or the configured schedule to download a bounded snapshot, then wait for the review state before publishing anything.',
      'During review, choose meaningful source fields for the primary and secondary map labels and inspect the previews. Add reviewer-supplied values only for missing data; they remain separate from the original source fields.',
      'Approve only after checking the new, changed, and removed counts and the map preview. If a published snapshot is wrong, roll back to the previous approved version instead of editing the source data in place.',
      'Disable a source to pause downloads while retaining its approved map layer. Remove source and snapshots permanently deletes every stored snapshot for that source and removes its layer from maps.',
      'For a bad active or previous snapshot, open Delete this protected snapshot. Download a backup first if needed, enter a reason, type DELETE, and check the run number. Deleting an active snapshot removes that layer from maps and pauses source downloads. Deleting only the previous copy keeps the active layer. Other snapshots remain; use Restore previous snapshot or approve a reviewed replacement before re-enabling downloads.'
    ]
  ],
  [
    'title' => 'Site Administrator agency-map recovery',
    'permission' => 'mapping.workspaces.create',
    'steps' => ['Operational Mapping must be active. Open Agency maps and choose the incorrect map. Site Administrators can edit maps for inactive agencies; ownership stays unchanged.','Choose Review deletion to see the owner and counts of map features, shares, references, import rows and activity history. Enter a reason and type DELETE. If the map changed, refresh and review again.','Deleting this map preserves original referenced map layers, GIS snapshots, incidents, weather records and other agency maps. Its own features, imports, sharing and activity history are removed. Additional or cross-map dependencies block deletion. Saved map links stop working.']
  ],
  [
    'title' => 'Agency maps: ownership and sharing',
    'permission' => 'mapping.workspaces.view',
    'steps' => [
      'Create an agency map only for an agency you are allowed to manage. The owner cannot be changed later, so choose the agency before saving.',
      'Set a clear map name, description, and optional starting location. Add features or import sources only after the workspace ownership is correct.',
      'The owning agency can share a map with another agency as View only or Collaborate. Use the shortest useful expiration and include a reason so staff understand why access was granted.',
      'Review the shared-agency list regularly and revoke access when the operational need ends. Revoking access does not delete the map or its history.',
      'A shared map does not grant broader incident, document, or organization access. Each linked source still enforces its own permissions.'
    ]
  ],
  [
    'title' => 'Document Library: controlled documents and agreements',
    'permission' => 'procedures.view',
    'steps' => [
      'Use the Document Library to search approved agency policies, procedures, forms, plans, agreements, and references that your account is authorized to read.',
      'Use type and section filters to narrow results. A restricted document may be hidden even when you can see its agency name elsewhere in the Hub.',
      'Managers create or edit drafts for their own agency. Saving a draft does not replace the current approved document.',
      'Submit a completed draft for review. An authorized approver approves the exact revision or returns it to draft with a reason. Once approved, use a change request before revising or deleting it. Readers continue to see the approved revision while a replacement is being prepared.',
      'PDF and image attachments offer View to open a preview inside the Hub and Download to save a copy. Word, Excel, and CSV attachments offer Download. If a PDF does not display on your device, use the new-tab link or Download. Managers can preview authorized draft attachments; readers receive files available to the approved revision.',
      'When approving a document under review, enter Approval authority in the approval section. This is the authorized official, role, or approving body, such as the agency chief or director. Your signed-in account is recorded separately as the approver. You can supply this required authority at approval without returning the document to draft.',
      'To change an approved document, open Manage documents, select it, and request a revision or deletion with a reason. An authorized local approver or Site Administrator reviews the request. Open Change requests to follow the decision or cancel a pending request.',
      'A revision authorization opens a replacement draft. Edit and submit it for another authorized local approver to review. The Site Administrator can use the existing override.',
      'After reading the current approved or published revision, select I have read this revision and acknowledge it. In Manage Document Library, select the document and open Acknowledgments to see who has responded and which eligible readers are pending. A replacement draft keeps the existing approved revision available. Once a new revision is approved, its report starts with that revision’s own acknowledgments.',
      'Approved deletion removes the document from the reader library and reader downloads while retaining its attachments, revisions, request, and approval history for authorized management. Rejected or cancelled requests leave the approved copy available.',
      'Add protected attachments only when they belong with the controlled document. Keep revision notes, effective dates, review dates, and approval authority accurate so staff know which version is current.'
    ]
  ],
  [
    'title' => 'Individual Assistance Street Sheets',
    'permission' => 'damage_assessment.view',
    'steps' => [
      'Choose the incident first. The page groups up to five approved assessment records on each printable Individual Assistance Street Sheet.',
      'Enter the county, jurisdiction, assessor contact, structure, ownership, water depth, insurance, preliminary determination, and comments that were actually observed or confirmed.',
      'Use the print view to review the completed five-record form before distributing it. Blank values remain blank rather than being guessed.',
      'When the agency Google connection is available, Create Google Sheet exports the same reviewed street-sheet information to that agency destination.'
    ]
  ]
,
  [
    'title' => 'Active911 keyword rules and incident classification',
    'permission' => 'active911.view',
    'steps' => [
      'Open Active911 settings and choose Keyword rules. Site Administrators choose the receiving agency; agency administrators manage their own agency. A shared account uses the rules of the agency receiving the call, not necessarily the account owner.',
      'Name the rule, enter matching phrases one per line, and choose an incident type. Capitalization and punctuation do not matter; complete words are matched. Choose whether to search call details, provider call type, or both.',
      'Add phrases that should skip the whole rule, such as no smoke showing or smoke detector test for a smoke rule. Exclusions are literal wording, not a guarantee that every possible negative phrase will be understood.',
      'Lower Rule order numbers run first. The first matching enabled rule wins. Equal numbers use the older rule first. A winning Suggest only rule also stops later automatic rules, so put specific rules before broad ones.',
      'Start with Suggest only, save, and use Preview classification with a saved call. Preview explains the matching phrase, exclusions, other matches and the type automatic creation would use. It does not call Active911, refresh tokens, change routing or create incidents.',
      'After testing, choose automatic use if desired. A winning automatic keyword rule overrides the call routing default type, while a suggestion-only match or no match keeps that default. Existing automatic creation settings still need to be enabled separately.',
      'The call review page shows the suggestion and allows a reviewer to choose another type. Existing automatically created calls show the saved creation explanation when available. Changing or deleting rules does not change existing incidents.',
      'If no keyword rule or routing default supplies an active type, the call remains in review. Edit or Delete beside a saved rule corrects the configuration. The rule does not select an agency, publish data or send anything to Active911.'
    ]
  ]
,
  [
    'title' => 'Unit medical response and transport',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Save the unit response first, then open Medical response and transport details on that unit page. Each unit has its own entries; these do not replace agency medical outcomes or unit tasks and actions.',
      'Choose No medical response entries when that is confirmed, or Entries to record known events. Leave an unknown decision unconfirmed rather than guessing.',
      'Transport mode describes the trip to the destination and is separate from the unit response mode. Enter a hospital destination and known patient-side, departure, hospital arrival, handoff and hospital-clear times. Leave unavailable times blank. Do not enter patient names or clinical narratives here.',
      'Choose the timezone that applies to the times you enter. Changing the timezone does not convert existing values. For a time that occurs twice when clocks move back, choose UTC and enter the corresponding UTC times. Invalid dates and times during the spring clock change are rejected.',
      'Confirm that you reviewed the medical entries and save. If another person changed the unit, reload it before saving again. Saving preserves the unit tasks and actions, but returns the agency reporting draft to draft and makes previous local review outdated.',
      'These are manual local reporting details. They do not fetch Active911 devices or responses and do not send a NERIS report. Full hosted and official-schema verification remains pending.'
    ]
  ]
,
  [
    'title' => 'NERIS field mapping preview',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Save an agency reporting draft, then choose Preview NERIS field mapping at the bottom of the reporting page. The preview belongs to the selected agency and does not change the draft or its review status.',
      'Mapped fields currently cover incident-base facts, confirmed primary addresses and coordinate points, location use, selected incident types, dispatch call times and individual unit responses with reviewed medical/transport details, agency actions or a no-action reason, aid given or received, and reviewed fire, medical and hazardous-situation details where the selected incident types apply, plus reviewed structure-fire alarms and suppression systems, casualty/rescue people, exposures and additional hazards. The agency incident number is used; the shared incident number is not substituted.',
      'Review Details to review for missing identity or unconfirmed information. Unknown facts stay absent. Coordinates use longitude first, latitude second, as required by the official point structure.',
      'Dispatch uses the saved call-for-service number and dispatch timezone. Units use their own saved response timezone. Medical times use their separately reviewed medical timezone. Missing numbers and times are not invented. Ambiguous clock-change times need review. Dispatch unit entries come from agency records, not a separate provider feed.',
      'Agency actions use the saved agency summary, not unit tasks. Aid requires the other agency official ID, aid type and direction. The other ID cannot match the reporting agency and cannot appear twice. If any aid entry needs correction, the aid list is omitted from the preview until corrected.',
      'Fire, medical and hazardous-situation sections appear only when the selected reporting types make them applicable and their local review checks pass. Incomplete sections are omitted with details to review. Removing a reporting type keeps its saved draft but removes its active mapping.',
      'Structure-fire protection mapping includes smoke, building and other alarms, installed suppression, and cooking-fire suppression for the cooking-fire reporting type. Review presence and any required follow-up questions. Support aid given only to other agencies can exempt required protection entry; any optional reviewed protection details still undergo local checks.',
      'Reviewed casualty and rescue entries map as one entry per person. Exposures map their own address, point, damage and location-use facts. Local exposure labels and township notes stay outside official fields. Additional hazards map reviewed electrical, power-generation, CSST and medical-oxygen facts. Confirmed no entries leaves optional lists absent; an unknown decision produces review concerns.',
      'Official-reference structural checks compare prepared fields with the included NERIS 1.5.1 schema. They identify missing required fields, wrong data types, invalid choices, unexpected fields, format problems and list limits. A clean result is not full reporting approval: provider semantic rules, enrollment and submission acceptance remain separate.',
      'Township and verification notes remain local information; the preview does not guess which official address field they represent. Mapping still to complete lists the other reporting sections.',
      'This development preview is incomplete and cannot be submitted. It is not a passing official-schema check or a NERIS compliance claim.'
    ]
  ]
,
  [
    'title' => 'Additional NERIS reporting details',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Open an agency reporting draft and choose Additional reporting details. This page holds optional dispatch codes, automatic-alarm information, dispatch comments, agency and dispatch operational times, non-fire-agency aid and special circumstances.',
      'Choose the timezone for every time entered on this page. Leave unknown times blank. Changing timezone does not convert values. During the repeated fall clock-change hour, choose UTC and enter the corresponding UTC times.',
      'Confirm whether non-fire-agency aid was involved. Select the actual services, such as EMS, law enforcement or utilities. This is separate from fire-agency aid with official department IDs.',
      'Add alternate addresses or extra named address attributes only when confirmed. Choose whether each belongs to the primary incident, dispatch location or an exposure. Primary addresses remain on Reporting location and Exposure entries.',
      'A boundary is optional. Export one Polygon or MultiPolygon feature in WGS84 from a GIS tool and upload its GeoJSON file. The file limit is 256 KiB and 10,000 vertices. Rings must close. Existing boundaries remain until replaced or explicitly removed. If exposure entries change, review their address and boundary assignments again.',
      'Review this page and save even when no optional details apply. Saving resets earlier local validation. Reopen if another person changed these details before you saved.',
      'Each unit page now also supports staging time and a confirmed latitude/longitude pair. Unit details stay with that unit and agency. They are not fetched from Active911 devices or responses.'
    ]
  ],
  [
    'title' => 'Prepare an agency NERIS report package',
    'permission' => 'neris_reports.view',
    'steps' => [
      'Save the agency reporting draft and its individual unit entries, then choose Prepare agency report. The page groups check results into Details to complete, Official-reference structure, Reporting rules and Agency review.',
      'Work through Details to complete first. Confirm reportability, agency enrollment and official identifiers, dispatch numbers and times, locations, unit ownership and applicable reporting sections. Unknown facts stay unknown and may prevent readiness.',
      'Structural checks use the bundled official NERIS 1.5.1 reference. Reporting rules check incident-type applicability, structure-fire protection, aid identity, unit identity, response and medical time relationships, reporting date bounds and conflicting answers.',
      'Complete local validation, request agency review and have the current draft marked Reviewed locally. Changes to reporting facts or units make prior review outdated. Reopening or returning review also makes earlier preparation outdated.',
      'Choose Save local report package to retain the exact prepared report and its checks. A blocked package can be saved for inspection; it is clearly marked Blocked. Locally ready means the implemented local checks and current agency review passed.',
      'Saved packages appear with their local result and whether they match the current draft and review. Download local JSON package saves the report plus check results and preparation metadata. Old packages are preserved. They are protected by agency and incident access.',
      'This workflow does not send information to NERIS. Locally ready is not provider acceptance or a compliance claim. Hosted verification, provider onboarding, authorized submission and receipts remain separate work.'
    ]
  ]
,
  [
    'title'=>'Weather - CoCoRaHS',
    'permission'=>'cocorahs.view',
    'steps'=>[
      'Open Weather in the main navigation. Alerts shows official NWS alerts; River gauges shows USGS and manual observations when enabled and your role permits access.',
      'Open Weather, CoCoRaHS for saved volunteer daily precipitation observations, the latest report per station, history and recent import results. Missing readings stay separate from zero and trace readings. Values remain in the units supplied by the provider. The current XML export does not declare its units.',
      'Open Module administration, Weather, then CoCoRaHS settings. Enable CoCoRaHS, enter your state and up to five county codes from provider export links, then save. Discover each county, choose stations and save that county. Selections in other configured counties are retained. Unchecking a station stops your monitoring and retains history. Removing a county from your saved list removes its selections for your agency. Station discovery lists recent reports; a station with no recent report may not appear. Automatic checks request today and the previous nine days and preserve corrections. Enable automatic checks in the same CoCoRaHS settings page. Hosting cron or visitor-triggered scheduling runs the enabled job. Click a station for saved history, graph, printing or a fixed reporting snapshot.',
      'Weather is one module with independent section choices. Turning CoCoRaHS off preserves history and snapshots; Alerts and River gauges remain available when enabled. Choose Saved snapshots to attach a frozen copy to an incident, draft SITREP or EOC activation owned by that agency. Approved SITREPs require a return to Draft before evidence changes.'
    ]
  ]
,
  [
    'title'=>'Check and ingest river gauge observations',
    'permission'=>'river_gauges.view',
    'steps'=>[
      'Open Weather, then River Gauges. Select a gauge title to open its individual page. For a USGS station you can manage, choose Check this gauge now. Agency users need Manage river gauges permission and agency update access. This does not enable shared automatic polling.',
      'The result separates new readings, provider corrections, unchanged readings and skipped records. A repeated observation is not a new historical reading. Manual reports remain separate.',
      'Last check is when OPSHUB contacted the provider; Observed is when the gauge measured the value. A successful check may still return an older observation. Check the freshness badge and observation time.',
      'One latest check is permitted per gauge per minute, and simultaneous checks are blocked. Provider errors retain saved readings and are shown on the gauge. A USGS rate-limit response temporarily pauses requests.',
      'Import older USGS readings fetches one selected day and reports the same result counts. Historical imports do not change the latest-check time or automatic polling settings.',
      'Configure gauge monitoring and automatic checks under Module administration, Weather, River gauges. Review the scheduled job status and each gauge alert level/action separately; opening a monitoring page does not enable polling. Provider checks update saved observations without automatically creating incidents.'
    ]
  ]
,
  [
    'title'=>'Choose a USGS or local manual gauge',
    'permission'=>'river_gauges.view',
    'steps'=>[
      'For automated provider data, add a gauge with its USGS station number. This gauge accepts imported USGS observations only; manual entry is unavailable.',
      'For a gauge not on USGS, leave the station number blank and enter a local name and measurement reference. Open that local gauge and choose Add manual water-level report.',
      'If a separate manual observation point is near a USGS station, create it as its own local gauge with a clear name and reference. Do not mix it with the automated station.',
      'Previously saved manual observations are retained for history. New manual observations cannot be added to a USGS gauge.'
    ]
  ]
];
