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
      'Site Administrators oversee the shared background service and can help an agency with its connection when asked. Delete setup is only for a duplicate or abandoned connection. It removes that setup and its connection-only calls, but keeps existing Hub incidents.'
    ]
  ]
];
