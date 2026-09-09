<?php
return [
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

