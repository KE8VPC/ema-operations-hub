# Incident navigation update

Extract this update into the site root. No database migration is required.

The Incidents menu now includes ePCR and NERIS only when their module is enabled and the account has epcr.view or neris_reports.view respectively. NERIS opens a searchable, paginated list of accessible incidents and links to their existing agency/unit reporting workflow. Incident sharing and restricted-record rules remain enforced.

Pager Audio is labeled Audio Intake in the primary menu and page heading. Its settings shortcut is labeled Audio Intake settings. Existing URLs, provider configuration, permission slugs, stored data and scheduled jobs are unchanged. ePCR remains an informational placeholder.

These navigation files can be uploaded before or after the separate River Gauge Data update. This ZIP does not contain that update or require its migration.
