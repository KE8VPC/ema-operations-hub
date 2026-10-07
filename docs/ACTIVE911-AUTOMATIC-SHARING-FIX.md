# Active911 automatic agency sharing repair

Upload this package directly into the site root. Open Administration → Modules and plugins. Find Active911 call intake (version 0.8.10-alpha), then select Apply module migrations to run 013_repair_automatic_incident_sharing.sql. Then refresh the EMA Incidents page.

Both automatic and reviewed Active911 creation now apply the same automatic agency relationships as pager audio. The share is created inside the incident transaction, so failed sharing does not leave an incident without its configured access.

The migration fills missing shares for existing non-voided incidents with a current Active911 link, using currently active automatic relationships that were already in effect when the incident was created. It respects restricted-incident settings, skips inactive recipients, and preserves every existing share, including manual access, expired access and revoked access. Participation by itself still does not grant access.

The repair creates no incidents, changes no routing or credentials, and sends no retrospective notification emails. New incidents use the existing sharing notification behavior. Calls created before a relationship began require explicit sharing through the incident workflow.
