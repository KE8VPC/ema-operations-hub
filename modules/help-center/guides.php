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
  ]
];
