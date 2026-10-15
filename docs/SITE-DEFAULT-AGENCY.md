# Site Default Agency - first implementation

Built October 15, 2026. Local verification only; hosted acceptance remains pending. No core or module migration is added. Existing agency-workspace schema (migration 106 and its predecessors) is required.

## Setup

1. Upload the update into the existing site root and refresh.
2. Open Choose workspace and enter Site Administration.
3. Under Site Default Agency, choose an existing active agency and Save designation. No agency, records or membership is created by designation alone.
4. Select Enter default agency as Agency Administrator. This explicitly adds/reactivates only your own agency membership, grants the Agency Administrator and supplemental monitoring roles, incident view/create/update/restricted rights and agency member-management capability, retaining existing agency roles and primary membership. The page explains the grant before submission.
5. Use normal agency Weather, river gauges, utility outage and other settings subject to the agency module choices and Agency Administrator permission template. The workspace has no assistance timer. Return to Site Administration in the banner for platform services, updates and global provider controls.

A direct Enter button is available in the Site Administration workspace banner once an active default is designated. Other Site Administrators must explicitly enter for themselves. No credentials, operational records, module settings or permissions for another user are transferred.

## Boundaries

This increment deliberately preserves the existing separation: effective Site Administrator bypass is suppressed inside normal agency/member workspaces. It does not grant unscoped cross-agency writes or modify module controllers. The existing Agency Administrator template applies to ordinary agency functions. A reserved Site Default Agency monitoring role supplements Weather/river/outage view and management permissions for the explicitly entering administrator in that agency only; no shared agency role template is changed. Site-wide provider credentials and platform permission bypass remain excluded. Customized non-monitoring role permissions may still need review. Temporary assistance and its expiry remain unchanged. View-as-member cannot access the default-agency enrollment/configuration tools or see the real administrator's agency choices.

Changing/clearing the designation does not delete records, remove prior memberships or switch active browser sessions. Review memberships deliberately when retiring a test agency. Deactivated/deleted agencies are unavailable as defaults. An invalidated current workspace continues to fail closed through the existing guard.

The designation is stored in app_settings as administration.default_agency_id. Full database backups retain it. It is intentionally not added to portable configuration transfer yet because destination organization-ID mapping needs the planned settings-transfer design. Membership/agency roles continue through existing account-transfer rules. No private default is assigned during installation or login, no settings are published to other agencies, no module/job is enabled and no account primary agency is rewritten.

## Verification

43 disposable MySQL checks pass. The test exercises real Auth, AgencyWorkspace, AgencyScope, AgencyPreview, Settings, CSRF and controller/view logic with fixture sessions/modules. Checks cover explicit enrollment, ownership scoping, required operational permissions, other-account isolation, platform separation, module-off behavior, idempotent entry, real audit identity, inactive/missing/cleared defaults, CSRF and preview denials. Session registry transport itself is stubbed and still requires hosted acceptance. Desktop/mobile previews check the workspace setup page. The existing 31 workspace regression checks and controller role-save regression pass. An isolated all-module installation also confirms the installed permission templates, operational monitoring grants and return to platform context.

## Next increment

Review remaining module-specific Site Administrator viewing/correction obstacles and validate this workspace on the host. Publishing selected module defaults and source/destination settings comparison/transfer with restore points remains separate work. The full audit/optimization review remains planned; this update is not its completion.
