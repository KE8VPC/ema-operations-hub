# Incident location beneath the title

The incident list and detail pages display its saved address and location description beneath the title. If the saved address is blank, users allowed to view linked CAD information receive the current linked CAD address and city instead. This supports older records without recreating or reprocessing incidents. Primary links are preferred; removed links are excluded. No records are modified.

The text is escaped and wraps on mobile screens. An empty location produces no extra line. Saved address corrections take precedence. No database migration is required.

Upload all package files directly into the site root, then refresh the incident detail page.

List locations appear beneath the incident name, without adding another table column. Linked CAD locations are loaded together for the authorized page of incidents.
