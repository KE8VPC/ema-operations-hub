<?php
return [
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
      'Create one call rule for each page group, provider agency, unit, or call code that should go to a different local agency. Copy the matching value exactly from a saved call.',
      'Choose the agency that owns the call and optionally choose agencies that should also be able to review it. The owner remains the primary agency for any local incident.',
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
  ],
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
];
