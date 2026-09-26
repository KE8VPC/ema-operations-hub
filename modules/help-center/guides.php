<?php
return [
  [
    'title' => 'Pager Audio and incident links',
    'permission' => 'pager_audio.view',
    'steps' => [
      'Open Pager Audio and review the agency, page time, recording, and incident link.',
      'Play the recording and confirm its context before relying on the filename or assigning it to an incident.',
      'Authorized users can link or unlink recordings. Review the incident page to confirm its attached recording.',
      'If a recording is missing or an agency mapping is pending, ask the administrator to check the source folder, importer settings, and mapping rules.'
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
      'Open Weather & Alerts and check the monitored area and provider status.',
      'Review the source timestamps, expiration, and update or cancellation status of an alert.',
      'An acknowledgment records that you reviewed an alert; it does not cancel the alert or activate the EOC.',
      'If information is stale or unavailable, check the official source and ask the administrator to review polling status.'
    ]
  ],
  [
    'title' => 'Field assessments and offline work',
    'permission' => 'damage_assessment.view',
    'steps' => [
      'Before deployment, open Damage Assessments while connected and confirm your device and account are ready for the planned workflow.',
      'Capture location, observations, and supported evidence using the permissions assigned to your account.',
      'Review GPS or image-derived coordinates and their provenance. A missing location must not be treated as a verified coordinate.',
      'After reconnecting, verify that the assessment and evidence appear on the server. Keep local work until successful synchronization has been confirmed.',
      'Ask an authorized reviewer to check submitted records and review printed output before distribution.'
    ]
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
    'title'=> "Incident workflow",
    'permission'=> "incidents.view",
    'steps'=> [
      "Open Incidents and select the relevant incident.",
      "Review the agency, status, location, narrative, and linked evidence before adding information.",
      "Users with editing permissions can update the incident and attach supported evidence.",
      "Review printable output before distributing it through your agency's approved process."
    ]
  ],
  [
    'title'=> "EOC operational-period handoffs",
    'permission'=> "eoc.view",
    'steps'=> [
      "Open the relevant EOC activation and locate Operational-period handoffs.",
      "Managers record outgoing and incoming supervisors, the situation, priorities, safety concerns, and follow-up ownership.",
      "Choose Activation-wide or the relevant operational period. Review times and sensitivity before saving.",
      "A manager can acknowledge a draft. Supersede marks an outdated record while preserving it in history; create a separate record for replacement information.",
      "Use Printable handoffs to review the detailed report."
    ]
  ],
  [
    'title'=> "System updates and modules",
    'permission'=> "modules.manage",
    'steps'=> [
      "Back up application files and the database before applying an update.",
      "Upload extracted FTP package contents to the installed application root with paths preserved.",
      "Apply pending core and module migrations through System administration.",
      "Activate the intended module and check System health. Review the release acceptance checklist before marking a release accepted."
    ]
  ],
  [
    'title'=> "Active911 / CAD setup, subgroups, and review workflow",
    'permission'=> "active911.manage",
    'steps'=> [
      "Open Administration > Active911 / CAD settings. During the alpha phase, keep every connection disabled, leave its credential state as none, and use only fictional offline fixtures. Live OAuth, polling, device codes, and production traffic are not enabled yet.",
      "Create one connection record for each independent Active911 account or dispatch feed. Choose One organization when the account belongs to one local agency, or Multi-agency or dispatch feed when one account exposes several agencies, pagegroups, teams, or units.",
      "For a shared account, add every visible provider identity to the membership catalog. Use Agency for a top-level department, Pagegroup for a dispatch group, Sub-team for a child team, and Unit for a specific provider unit. Select the correct parent so teams such as CERT North remain grouped beneath their parent agency or pagegroup.",
      "A catalog member's default local organization is used only when that exact member is recognized and no higher-priority explicit routing rule wins. Leave it set to Use routing rules when assignment should be controlled entirely by the routing plan.",
      "Add exact routing rules for agency, pagegroup, unit, or CAD-code values received from the provider. Lower priority numbers run first. Use a fallback only as the final destination for otherwise unmatched events; do not use a fallback to conceal incomplete subgroup mappings.",
      "Test the routing plan with unique fictional event IDs. Confirm that the decision table records the connection, selected organization, resolution type, and plain-language reason. Replay the same fictional provider event ID to confirm it is consolidated instead of creating a duplicate review event.",
      "Use Offline adapter diagnostic to validate the local connection and future polling contract without contacting the provider. Use Sanitized provider-envelope dry run with fictional JSON to preview normalized fields and routing; credential-like keys are removed, polling stays disabled, and the preview is not imported into the CAD queue.",
      "New dispatch data enters the protected CAD Intake review queue. An authorized reviewer checks normalized details, restricted raw data when permitted, agency proposals, and possible duplicates before linking an existing incident, explicitly creating and linking an incident, or dismissing the event.",
      "Receiving or routing an event does not grant record access to an organization and does not automatically create an incident. Visibility continues to follow organization membership and sharing permissions, and automatic incident creation and outbound alerting remain off.",
      "Before a future live connection is enabled, obtain an approved provider integration method and test environment, document the provider agency/pagegroup identifiers, verify least-privilege read scopes, back up the application, and repeat routing, duplicate, cancellation, update, and access-isolation acceptance tests without triggering operational alerts."
    ]
  ]
];
