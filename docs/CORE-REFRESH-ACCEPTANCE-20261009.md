# Core Refresh acceptance — October 9, 2026

This is the final planned consistency/package pass. It does not certify all modules or declare a release milestone. Broader bulk purging, module ownership transfers and external NERIS submission remain separate work.

## Existing site

Upload the cumulative final update into the site root. It adds no migration. Previously included backup migration 103 and existing module migrations must already be applied.

With optional modules disabled, check that Home has only the compact Active incidents summary, old module-job failures do not appear as current failures, administration and Help hide module controls, and direct module/recovery URLs are unavailable. System Health should show module deactivation reasons, one expandable time summary and the latest site backup date.

With chosen modules active, check administrator correction/delete controls using fictional records only. Review counts, reasons and DELETE confirmation. Confirm source data retained by map/dashboard deletion is still present. Agency accounts must not receive Site Administrator recovery controls or another agency's edit scope.

Check horizontal permission-filtered administration sections, Account in the primary navigation, About branding/licensing, editable email templates and a test email. Existing queued emails are not rewritten. Check a narrow mobile screen for navigation and recovery form usability.

## Backup and fresh install

Download a full site backup and a separate encrypted configuration transfer with users/roles and, if needed, connection credentials. Follow PRECONFIGURED-FRESH-INSTALL-20261008.md. Use a new directory and empty database, with the selected modules installed before transfer. Verify retained accounts, custom roles, memberships, agency setup and paused services. Never replace the old database just to test the package.

The package includes protected empty storage subdirectories, TinyMCE runtime/license notices and the isolated site-backup recovery tool. No hosted credentials, local app configuration, uploaded files, operational records or fixture data are packaged.

## Completion

Record hosted desktop/mobile, backup transfer and provider/email results before finalizing the milestone. Commit/push and output cleanup follow the user's explicit finalization request. No new changelog release is created by this consistency pass.

## Local results for this package

Core-only and all-module installations completed against separate disposable MySQL 8.4 databases using PHP 8.5.11. Selected module migrations completed, jobs/pseudo-cron stayed off, fresh CAD intake was empty and a repeat installer attempt could not overwrite the setup administrator. PHP syntax checks passed for 609 runtime PHP files.

Rendered compact Home/System Health, grouped permission-aware navigation, module-job eligibility, disabled Help filtering, six backup-health checks, 36 email-template checks and 35 module recovery checks passed. A third fresh destination received an encrypted configuration transfer with custom roles, passwords, portable authenticator material, unused recovery hashes, membership restrictions and notification preferences. Its setup administrator credentials remained unchanged and jobs remained off. Tests sent no email or live provider requests.

These results are local. DreamHost installation, actual hosted backup transfer, email delivery, provider behavior and mobile/browser usability still require acceptance.
