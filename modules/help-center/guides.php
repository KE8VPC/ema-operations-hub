<?php
return [
 ['title'=>'Configuration backup and preconfigured fresh installation','permission'=>'system.update','steps'=>[
 'Site Administrators open Administration, Configuration backup. Download the backup before replacing any installation files or database. This is a configuration backup, not a full copy of the site.',
 'Choose a passphrase of at least 16 characters and keep it separately. Check Include protected connection credentials if Active911, Google or SMTP/API credentials should survive the reset. Download the encrypted .opshub file and keep a second safe copy.',
 'Accounts, passwords, role assignments, incidents, CAD calls, audio recordings, reports, documents, imported GIS features, logos and uploaded files are excluded. Export approved GIS snapshots separately. Reinvite users and reupload logos afterward.',
 'Extract the fresh-install ZIP into an empty site root and use a new empty database. Keep the old installation as a recovery copy until the backup preview and restored settings have been checked. Do not unzip a fresh-install package over a live installation as a cleanup method.',
 'During setup, select the modules used by the backup. Sign in as the new setup administrator, open Configuration backup, choose the encrypted file and enter its passphrase. Preview the sections and resolve missing module or migration items.',
 'The source administrator agency replaces the setup agency. Other agencies and their configuration links are recreated. Type RESTORE to apply the preview. The passphrase is not retained. A preview expires after 10 minutes and a completed restore cannot be repeated on the same installation.',
 'Polling, pager scanning and email delivery remain off. Check saved credentials, file paths and connection settings, recreate agency users and permissions, and enable only the jobs you are ready to test. The tool does not contact Active911 or Google during restore.'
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
      'Deactivate an organization or unused capability when it should no longer be offered. Historical records remain associated with their original owner.'
    ]
  ],
  [
    'title' => 'Account security and recovery',
    'permission' => '',
    'steps' => ['Use a unique password and enroll an authenticator app when prompted. Store recovery codes offline in a secure place.','Change your password or revoke sessions if a device is lost, shared improperly, or you suspect account access.','Email and optional operational notices are controlled separately from login security. Contact an administrator when you cannot complete two-factor sign-in.']
  ],
  [
    'title' => 'Roles, audit history, and public settings',
    'permission' => 'roles.manage',
    'steps' => ['Roles determine what a person may do; agency memberships determine which agency records they may reach. Give the smallest role that supports the person’s job.','Audit history records actions after they occur. Use filters to investigate a record or configuration change; do not rely on it as permission to make a change.','Public-home settings control only specifically approved public information. Review every public label, filter, and source before publishing.']
  ],
  [
    'title' => 'Operational maps and local closures',
    'permission' => 'mapping.view',
    'steps' => ['Use map filters to narrow authorized information. A mapped point is useful context, but verify the record before using it operationally.','Create a road closure only when you can confirm its location, reason, timing, ownership, and visibility. Use Add road closure on the Incident or Public Conditions map. Check Make this closure public when saved to publish it immediately; no separate approval is needed. Only the public note is released, not operational notes. Uncheck it or clear the closure to withdraw the public notice.','External sources such as OHGO remain provider information until a person deliberately creates a local record. Do not assume a provider item is an approved local closure.']
  ],
  [
    'title' => 'Reference lookup',
    'permission' => '',
    'steps' => ['Use NIOSH and ERG references as lookup aids and verify the source, edition, and operational context.','Reference entries do not replace current agency procedures, command direction, medical direction, or the official source material.','Administrators should keep approved reference content, source dates, and access restrictions current.']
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
      "Sign in with your assigned account and complete required two-factor verification or enrollment.",
      "Use the navigation to open the features available to your role. Contact your agency administrator if access is missing.",
      "Keep recovery codes in a secure location. Never include passwords or recovery codes in incident narratives.",
      "Sign out when finished on a shared device."
    ]
  ],
  [
    'title'=> "Organizations, agencies, and record access",
    'permission'=> "",
    'steps'=> [
      "An organization identifies the agency associated with records and memberships.",
      "Your visible records depend on agency memberships, sharing, and role permissions.",
      "Participating agencies and explicit sharing may grant additional access; restricted records have additional controls.",
      "Ask an administrator to correct agency membership rather than creating duplicate accounts."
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
      'Response-time results use available recorded timestamps. Missing, corrected, or out-of-order times can reduce the sample, so do not treat an average as a complete performance record.',
      'Choose a chart only to help read the data. Tables retain the exact values. Print and CSV export use the current authorized filter scope and must be handled through the agency approved distribution process.'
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
      'Home shows the operational records and tools your account is allowed to see. Totals and activity can differ between users because agency membership, incident sharing, and restricted-record access are checked on every request.',
      'Latest activity shows up to three recent incident timeline entries and newly created incidents. Select an item to open the incident record.',
      'A new incident can appear before anyone adds a narrative or other timeline entry. A record that is not visible may be outside your agency scope, shared access, or restricted-record permission.',
      'Use Create incident only when your role is authorized to create records for the selected agency.'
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
      'Use Delete setup only for a duplicate or abandoned connection. It removes connection-only call records and protected credentials, while existing Hub incidents remain.'
    ]
  ],
  [
    'title' => 'Weather alert settings and monitored areas',
    'permission' => 'weather_alerts.manage',
    'steps' => [
      'Choose the state or territory first. Then select a listed county or forecast zone, or type one official NWS code, and choose Add area. The selected code should appear as a blue tag before you save.',
      'Keep only the counties and forecast zones the agency actually monitors. An empty list retains every active alert for the selected state, so it is usually better to add the specific areas you need.',
      'Use the administrative contact email required by NWS. It identifies the application to the provider and is not shown to the public.',
      'Enable polling only after the selected areas are correct. Run now performs one read-only provider check; it cannot issue a warning, create an incident, or activate the EOC.',
      'Public-home settings are separate. Turn them on only when the agency deliberately wants qualifying active alerts on the public page. Expired alerts and stale provider data are never published.'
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
      'Disable or remove a source option when it is no longer authorized or useful. Removing an option does not silently change an already approved snapshot.'
    ]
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
      'To change an approved document, open Manage documents, select it, and queue a revision or deletion request with a reason. Choose Site Administrator or another agency to review. Open Change requests to follow the decision or cancel a pending request.',
      'A revision authorization opens a replacement draft. Edit and submit it, then the assigned external agency or Site Administrator must approve the replacement. Members of the owning agency cannot approve their own request or replacement, even if they also belong to the reviewing agency. Site Administrators may review any agency request.',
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
];
