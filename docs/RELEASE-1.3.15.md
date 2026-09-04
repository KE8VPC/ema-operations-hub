# EMA Operations Hub 1.3.15 organization branding

Status: Accepted on the hosted test installation on 2026-09-03.

This update adds secure organization logos and optional report identity text. The selected public organization may display its logo on the public home page. Incident, EOC Activation, and Damage Assessment reports use the organization that owns the record.

## Installation

1. Back up the application files, database, and `storage/uploads` directory.
2. Upload the extracted FTP package over the application root with paths preserved. Do not delete configuration, storage, module data, or Pager Audio recordings.
3. Open System, then System updates, and apply `026_organization_branding.sql`.
4. Confirm Core reports 1.3.15 with no pending Core migration.
5. Open Organizations and agencies, edit an organization, and locate Logo and printable report identity.

## Acceptance

1. Upload a disposable PNG, JPEG, or WebP logo smaller than 2 MB and 4,000 by 4,000 pixels. Confirm it previews on the organization page.
2. Attempt an unsupported or oversized file and confirm it is rejected without replacing the accepted logo.
3. Enter optional report header and footer text and save.
4. Print or preview an Incident report owned by that organization. Confirm its logo, name, contact line, header text, and footer text appear clearly.
5. Repeat with an EOC Activation report and Damage Assessment report.
6. Open Administration, then Public home page. Select the organization and enable its public logo. Confirm the logo appears at the configured installation root while signed out.
7. Select an organization without a logo and confirm the public page remains usable without a broken image.
8. While signed out, request another organization's logo by changing the numeric `id` in `/organization-logo?id=...`. Confirm it returns Not Found unless it is the explicitly selected public logo.
9. Upload a replacement and confirm the new image appears. Remove it and confirm report and public layouts fall back cleanly.
10. Review the protected log for errors and remove disposable test branding before acceptance.

Logo files are stored under protected application storage with randomized names. SVG and executable formats are not accepted. Database identity and report history remain intact when a logo is replaced or removed.
