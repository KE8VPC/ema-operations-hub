# Active911 unit agency directory

Extract into the existing site root and apply **017_unit_agency_directory.sql** in System Updates. This package includes the earlier routing and coordinate changes; migrations 015 and 016 need not be reapplied if already installed.

In agency or site Active911 settings, expand **Which agency owns each unit?** for the connection. Add an exact unit identifier or an inclusive whole-number range. Use only Exact unit for an exact assignment, or Range from/Range through for a range. Choose the owning local agency. For an outside mutual-aid agency, select Outside agency and enter its name; no account or organization is created. Names and ranges start blank and must be configured by the administrator.

Exact assignments override ranges. Ranges can overlap, but a unit matching different agencies is shown as conflicting until corrected. Edit or delete saved assignments directly. Shared dispatch setups can assign units across local agencies; ordinary agency setups can assign units only to their own local agency, with outside-agency references also allowed. Each connection has its own directory, limited to 500 assignments.

Open a saved call to see **Dispatched units — agency check**. It identifies each unit in the stored unit list, unresolved or conflicting assignments, outside mutual-aid agencies, and local agencies absent from the current routing/proposals. This is a review aid, not proof of response. Assignments do not automatically change routing, incident ownership, sharing or reports. The review uses current assignments and is not an immutable historical report snapshot.

Unit assignments are included in administrative configuration backups. Deleting a connection or a local agency removes its applicable directory assignments; it does not delete existing incident reports. Individual assignment deletion affects future review results.

Local checks: 20 unit ownership/range/outside-agency/edit/delete assertions. A disposable MySQL database verified migration repeatability, matching, and agency/connection deletion cascades. PHP syntax and package hash checks passed. Hosted acceptance remains pending.

Next work: explicit structured unit-time prefilling and clearer agency participation/report ownership. Timestamped ACK/ONS shorthand remains excluded.
