# Agency administration layout

Extract into the site root. No migration required.

Themes and branding and Google exports now use the same responsive card grid as agency maps, documents, call intake and dashboards. Cards stack on small screens, use three columns on wider screens, and align their action buttons.

Agency reporting identifiers includes an optional ePCR agency/service ID while ePCR is active. This is a local reference assigned by a provider or reporting authority, not an API key, patient report ID, enrollment confirmation or claim of external reporting support. It is stored in the existing reporting_system_entities row for epcr, state_reporting_id, scoped to the administrator's own agency. Blank clears the value; other reporting metadata is preserved. FDID and NERIS retain their current validation and enrollment behavior. Disabled modules hide their identifier fields and reject saves.

Suggested reporting types has moved to NERIS → Agency reporting suggestions. Existing mappings remain intact and are still used by NERIS reporting forms. Agency management and NERIS view permissions are required to open its settings page.
