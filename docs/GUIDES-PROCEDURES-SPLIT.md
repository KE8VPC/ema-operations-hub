# Guides menu and separate Procedures module — accepted 2026-09-09

The operator reported acceptance passed for the cumulative Procedures 0.1.1-alpha package with Help Center 0.3.1-alpha. The checklist below is retained for regression testing; this is operator-confirmed hosted acceptance, not local PHP/MySQL runtime validation.

This package supersedes the combined Help 0.3.0 test package. Help Center 0.3.1-alpha supplies system guides. Procedures 0.1.0-alpha independently supplies agency-authored procedures. Guides contains Help and Procedures when enabled and authorized. The modules can be activated independently.

## FTP installation

1. Back up application files and database. Deactivate Help Center and Procedures if already active.
2. Upload the extracted app, modules, and docs folders over the application root, preserving paths.
3. Under System > Modules apply Procedures migration 001_local_procedures.sql. If Help shows its legacy 001 migration pending, apply it as well. Both use the same CREATE TABLE IF NOT EXISTS statement; neither deletes records. Retaining the Help migration avoids checksum failures on sites that applied 0.3.0.
4. Activate Help Center and Procedures. Confirm versions 0.3.1-alpha and 0.1.0-alpha and healthy state.
5. Grant View procedures, Manage procedures, and Print procedures to intended roles. Activation grants these to System Administrator. Previous help-center.manage grants are not automatically converted.

The table keeps its historical help_local_procedures name to preserve existing data. Help no longer reads it or exposes procedure routes. Any older uploaded Help procedure controller/view files are unused because their routes were removed; no FTP deletion is required. Close old edit forms and use Guides > Procedures > Manage procedures.

## Acceptance

- Guides displays Help and Procedures, with no duplicate standalone Help item.
- Disable either module: the other remains usable. With both disabled, Guides disappears. Re-enable after testing.
- Procedure editors require procedures.view and procedures.manage plus active membership in the owning agency; System Administrator may manage all active agencies. Readers see only published procedures in their active agencies. Print also requires procedures.print.
- Test create draft, publish, search, edit, archive, print, and preservation of any records from Help 0.3.0. Confirm restricted membership access and concurrent edit rejection using the 0.3.0 checklist.
- Help search and printing continue to work independently. Test the menu on a narrow/mobile viewport.

Core remains 1.3.33. Update the changelog manually to record the accepted cumulative package. No clean-install package is included.
