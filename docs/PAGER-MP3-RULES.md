# Pager MP3 configuration rules

Version 1.2.1 introduced the administrator configuration consumed by the optional Pager Audio plugin released with 1.3.0. Rules alone do not scan files; the plugin must be migrated, activated, configured, enabled, and invoked through its protected CLI scanner.

Each filename rule maps the prefix before `_YYYY_MM_DD_HH_MM_SS.mp3` to an organization and one action: automatically create an incident, create a review candidate, match existing incidents only, always review, or ignore. Rules also store response category, defaults, immediate and extended correlation windows, and whether active incidents remain candidates without a time cutoff.

Recurring schedules override a rule during known test windows. A schedule can apply to every page or any selected set of agency rules. Use one Wednesday schedule for that half of the county and a separate Saturday schedule for the other half. `ignore` suppresses operational intake; `review_only` preserves the file for review but prohibits incident generation. Times use `America/New_York`, and an end time earlier than the start time represents a window crossing midnight.

The importer will always register a minimal deduplication/audit result before applying ignore behavior so administrators can confirm the schedule operated without exposing or promoting routine test audio as an incident.
