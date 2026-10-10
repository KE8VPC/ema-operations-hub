# Agency workspace hosted checks - October 10, 2026

Verified in the existing Chrome Site Administrator and incognito Agency Administrator sessions after the user confirmed upload and migration 106.

Passed:
- Site Administrator starts in Site Administration; System Updates reports the database current.
- Assist agency enters Auglaize County EMA without using an agency user. The header retains the Admin identity and shows the 30-minute support banner. Platform System/Core settings menus disappear.
- Agency member roles, report branding, Google export settings and Active911 setup load in support context without a 500. EMA's existing connection displays Connected. No provider test or poll was initiated by this verification.
- Incognito agency account sees only its existing membership workspaces, with no Site Administration or Assist agency choices.
- Switching incognito from EMA to Test Agency changes agency details and connection count: EMA has one connection, Test Agency has none.
- Test Agency's dashboard shows one active incident and its test gauge incident, compared with eleven accessible incidents in EMA. Its incident page identifies Test Agency as owner and limits assignment choices to that agency. Existing frozen snapshot source identity remains intact.
- Test Agency module availability page loads with agency-scoped controls.
- Direct Agency Administrator navigation to System Updates returns 403. Returning Site Administrator to Site Administration restores platform menus and access.

Both sessions were restored: normal Chrome in Site Administration; incognito in Auglaize County EMA. No roles, connections, module preferences, branding text or operational records were changed. Workspace changes create normal audit entries.

Not exercised live: role assignment writes, module toggle writes, custom header/footer saves and print output, Google authorization/export, provider polling, a distinct Viewer role membership, and 30-minute expiry. Relevant local tests cover role isolation, saved role behavior, revoked/expired support access and transfer behavior; hosted checks are limited to the flows above.

## Agency automation hosted page checks

After upload and migration 107, Chrome agency account Michael Beam in Auglaize County EMA loaded Automatic tasks without an error. All four task cards showed enabled, with scoped last-check/audio/backup timestamps. My agency included the Automatic tasks link. Raw Site Administration direct access returned 403 requiring an agency workspace. The agency account currently offered only EMA as a workspace choice. Restored the Site Administrator to its original organization form and left the agency tab on Automatic tasks. No intake switches, provider checks, credentials or operational records were changed. Hosted pause/save/re-enable and scheduled skip behavior remain untested; local automation tests cover those filtering boundaries.
