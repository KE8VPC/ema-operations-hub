# EMA Operations Hub 1.3.2 release and acceptance

## Included changes

- Consolidated permission-aware responsive navigation.
- Editable incident types, statuses, priorities, and Pager Audio response categories.
- Safe deletion checks for values referenced by incidents or Pager Audio rules.
- Printable incident and EOC report links open in a separate browser tab.
- Pager Audio importer wording distinguishes importer state from scheduling.
- Pager Audio scan-status timestamps are converted from the database server offset to the configured application timezone.
- Provider-neutral interface and shared-hosting instructions.
- Secure periodic session-ID rotation preserves the registered active session.
- The configured idle timeout remains based on the most recent authenticated request.

## Upgrade

1. Back up the database and application files.
2. Disable scheduled and pseudo-cron scans during the upload.
3. Upload the upgrade package without deleting `config/app.php`, `storage/`, or the external Pager Audio directory.
4. Sign in and open **System → System updates**.
5. Apply `012_release_1_3_2.sql`.
6. Confirm the application version reports 1.3.2.
7. Complete the checks below before re-enabling scheduled scans.

## Acceptance checks

1. Open **Administration → Incident configuration** and add, rename, recolor, deactivate, reactivate, and delete an unused test value in each category.
2. Confirm deletion is refused when an incident or Pager Audio rule references the value.
3. Open Pager Audio rules and confirm only active response categories appear.
4. Rename a response category and confirm existing Pager Audio rules retain the renamed value.
5. Confirm printable incident and EOC links open in a new tab and the print controls work.
6. Keep an authenticated session active for more than 30 minutes, navigating shortly before and after the 30-minute point. Confirm it remains signed in.
7. Leave a separate session idle beyond the configured session lifetime. On its next request, confirm it is asked to sign in.
8. Run Pager Audio manually and confirm the importer-enabled explanation, upload delay, mapping, playback, linking, and duplicate protection remain correct.
9. Review `storage/logs/` after testing and confirm there are no new session, migration, or Pager Audio errors.

## Hosting compatibility

The application targets standard Apache-compatible PHP/MySQL hosting. It supports installation at a domain root, a subfolder, or a subdomain through the configured base URL and base path. Provider-specific control-panel steps may be kept in separate optional guides, but they are not requirements of the application.

Runtime acceptance must be completed on the target hosting environment. Local structural checks and ZIP verification do not replace PHP syntax checks, migration execution, authentication testing, or operational acceptance.
