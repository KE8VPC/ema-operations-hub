# Agency workspace hierarchy - first update

Extract the ZIP directly into the existing site root. Apply **106_agency_workspace_roles.sql** in System Updates. No fresh installation is required. Migration 105 must already be installed.

## What changes

- An explicit **Change workspace** control separates Site Administration from an agency workspace. Switching rotates the form token and applies across tabs in this browser session.
- Site Administrators open Site Administration by default. Existing primary agency IDs and memberships are retained; this update does not remove them. New setup administrators have no agency membership, and the user form supports No agency for Site Administrators.
- **Assist agency** gives 30-minute agency administrator support access without requiring a target account or adding a permanent membership. The real administrator remains the record/audit actor. Platform controls are unavailable in this context. Agency module preferences apply. Account security changes require returning to Site Administration.
- Agency roles belong to memberships. Migration 106 copies existing non-platform role assignments into each existing membership to preserve access. **Agency administration > Member roles** can independently choose Agency Administrator, Operator or Viewer for existing members. Existing custom assignments are preserved. Incident membership limits remain an additional boundary. Custom role authoring and membership creation remain platform tasks in this first update.
- Incident/EOC scopes, maps, agency settings, NERIS response choices, backups and document ownership use the working agency. Authorized shares remain available. A member administrator in agency A can be a Viewer in agency B.
- Agency **Report branding** edits existing organization-owned header and footer fields. Printable views with one known owning agency use these fields, and generated time remains. Mixed-agency aggregate reports do not take branding from the viewer. Existing approved document snapshots are not rewritten.
- Account/configuration transfers preserve agency roles using portable role slugs and remapped agency/user IDs. Older account backups inherit their existing non-platform roles. Organization transfers preserve agency roles without broadening an existing destination role.

## Remaining hierarchy work

This is the workspace and role foundation, not the completed redesign. Next: a unified agency automation page and per-agency scheduling preferences, consistent settings access across every module, agency custom role management, broader report/export branding, and optional site-wide setup with no initial agency. Google and Active911 remain agency-owned; shared scheduler execution and provider limits remain platform responsibilities.

## Hosted checks

1. Site Administrator signs in and sees Site Administration. Change workspace > Assist agency opens the selected agency settings without a second user.
2. Confirm module choices, Google/Active911 and branding refer to that agency. Platform updates, global module settings and global jobs are absent during support.
3. Return to Site Administration. Confirm full platform access is restored.
4. With a multi-agency member, choose each workspace and confirm the assigned role and record scope. Do not change your own administrator role while testing.
5. Print one agency-owned report and confirm its header/footer and generated time. Test protected settings using the hosted Google setup only when ready.

Local checks cover identity separation, support expiration/revocation, membership/role isolation, module opt-outs, actual agency settings views, scoped background permissions, encrypted account transfer, source/destination role handling, and fresh installation with a platform-only administrator. Hosted browser and provider acceptance remain pending.
