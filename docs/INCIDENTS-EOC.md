# Incidents and EOC operations

Version 1.2.0 adds organization-scoped incident and EOC operations. Apply `002_incidents_eoc.sql` through **Updates** before using the module.

Incident ownership controls who may edit the incident record. Participating agencies with the appropriate role can view and contribute activity, assignments, and attachments. Restricted incidents additionally require `incidents.view_restricted`. Closed and archived incidents require `incidents.close` or System Administrator access for further changes.

Incident attachments remain in protected `storage/uploads/` and are downloaded only through an authenticated, incident-authorized controller. Do not move them into `public/`.

System Administrators can configure incident types, statuses, and priorities under **Incident Setup**. Built-in values are seeded by the migration and can coexist with locally added classifications.

EOC activations are separate from incidents. One activation may link multiple incidents and contain numbered operational periods. Deactivating an EOC records the deactivation timestamp without closing its linked incidents.

## Acceptance test

1. Create an incident and confirm its number begins `INC-`.
2. Add a participating agency, assignment, significant timeline entry, and attachment.
3. Sign in as a Viewer and confirm read-only access.
4. Confirm an Operator cannot view a restricted incident without the separate permission.
5. Close an incident as an Agency Administrator and confirm ordinary Operators cannot modify it.
6. Create an EOC activation, link the incident, and add an operational period.
7. Confirm dashboard metrics and recent activity update.
8. Confirm attachment URLs enforce sign-in and incident access.
