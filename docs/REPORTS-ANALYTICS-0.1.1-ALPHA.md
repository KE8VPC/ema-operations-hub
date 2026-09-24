# Reports and Analytics 0.1.1-alpha — accepted 2026-09-23

This incremental candidate corrects organization identity on the printable Incident Volume and Response-Time report.

## Behavior

- A report filtered to one organization uses that organization's configured logo, name, printable header, printable footer, address, non-emergency phone, contact email, and website.
- An unfiltered result containing incidents from exactly one organization uses that organization's identity.
- A result containing multiple organizations uses the configured application name and a neutral multi-organization label. It never chooses an arbitrary agency logo.
- Missing logos fall back to text without leaving a broken image.
- Existing report authorization, organization scope, restricted-record filtering, date filters, calculations, and CSV output are unchanged.

## Hosted acceptance

1. Confirm the module shows version `0.1.1-alpha`, zero pending migrations, and healthy status. No new migration is required.
2. In Organization settings, confirm the test agency has a logo and printable report information configured.
3. Run Reports > Incident volume and response times for that organization and open **Print**.
4. Confirm the logo, organization name, header text, available contact information, and footer text are displayed without distortion.
5. Run an all-authorized-organizations report containing more than one organization and confirm it uses neutral application branding and no agency logo.
6. Confirm print preview remains readable and no unauthorized organization information is shown.

Hosted Chrome acceptance confirmed Reports and Analytics `0.1.1-alpha`, zero pending migrations, zero failures, a configured logo and report-header identity on the Dev Test organization report, organization-name fallback on an agency without additional branding, and neutral application identity on an eight-organization report. This correction is not a separate milestone changelog entry.
