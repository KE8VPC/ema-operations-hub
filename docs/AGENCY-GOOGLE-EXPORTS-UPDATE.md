# Agency Google exports

Upload this package into the site root, then apply core migration **104_agency_google_exports.sql** in System Updates. This package also includes the preceding river reporting snapshot update so the SITREP dependencies arrive together. Apply River Gauge Data migration **005_gauge_snapshots.sql** if prompted (and older pending module updates first). Existing Google connections are preserved. No new module migration is required for this update; existing Damage Assessment and EOC migrations must already be applied.

Open **Agency administration → Google export settings**. Site Administrators can select an agency. Agency Administrators can manage only their own active agency with an active management membership.

1. Enable Google Drive API, Google Sheets API, and Google Docs API in Google Cloud. Create a Web application OAuth client. Register the exact callback URL displayed by the settings page. The new callback ends in `/agency-admin/google/callback`; retain an old callback registration if an existing setup uses it.
2. Enter your agency Client ID and Client Secret, then **Save setup first**. Leave Client ID blank to use the site's existing shared Google application. The secret is stored encrypted and is never prefilled or sent to the browser.
3. **Connect Google account**. This account will own exported files. This is an export authorization, not a new Hub login or invitation.
4. Create an export folder on this page, or enable Google Picker API and save a browser API key and numeric Google Cloud project number to browse existing folders. Restrict the key to your website and Picker API. Choose an accessible folder and save it as default.
5. On Street Sheets use **Save to → Create Google Sheet**. On a SITREP use **Save to → Create Google Docs copy**. Exports use the report's owning agency connection, never a different agency's connection.

Only Google `drive.file` access is requested by the new sign-in flow. This supports files created by the application and folders selected through Google Picker; it does not grant general access to all Drive files. A manual API key alone is insufficient for private exports. Shared Drives are not required. Folder access is checked before creation, and exports stop on failure rather than silently choosing another folder. A partially created file is deleted if formatting or folder placement fails; if provider cleanup also fails, the protected PHP error log notes it.

Google Docs copies contain saved SITREP content, reporting details, and retained river snapshots in a readable editable text layout. They do not duplicate the exact printable layout. Editing a Google copy does not modify Hub approval or saved revisions. Street Sheet generation retains its existing formatting.

Reconnecting clears saved folders because the Google account may have changed. Remove connection removes local credentials and folder choices, not exported files. Google API limits and OAuth testing-mode token expiration remain controlled by Google. Configuration backups include agency setup and folder choices; credentials follow the backup's existing include-credentials choice.

Validation: migration and mocked Google calls tested against disposable local MySQL. Real Google OAuth, folder-picker interaction, and live exports need hosted acceptance after upload. No live Google files or emails were created during local testing.

References:
- https://developers.google.com/workspace/drive/api/guides/api-specific-auth
- https://developers.google.com/workspace/drive/picker/guides/overview
- https://developers.google.com/workspace/docs/api/auth
