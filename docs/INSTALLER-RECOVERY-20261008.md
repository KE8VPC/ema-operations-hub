# Fresh installer correction and recovery

The first database access failure (MySQL 1044) happened before table creation. Assign the installer database user to the exact database in the hosting control panel.

The later failure in 080_reset_active911_beta_testing.sql occurred after core tables had been created. This historical beta reset referenced optional CAD tables that had not yet been installed. Migration 081 had the same dependency. Fresh setup now accounts for these two historical migrations without executing them: there is no imported CAD data to reset, and the selected Active911 module supplies the credential fingerprint schema through its own migration 011. Existing-site migration behavior and historical SQL files remain unchanged.

## Recover the failed OPSHUB test installation

1. Extract installer-fresh-setup-fix-20261008.zip into the OPSHUB site root. It contains app/Controllers/InstallerController.php; no System Updates migration is needed.
2. The failed setup left partial tables. Prefer a new empty database with the database user assigned to it. Alternatively, if opshub1 is exclusively the new failed test installation and contains nothing to retain, clear its tables using the hosting database tool. Do not clear the existing EOCHUB database.
3. Return to /OPSHUB/install and enter the empty database details. Use https://www.auglaize.co/OPSHUB as Base URL and /OPSHUB as Base path. Select the desired modules and run setup again.
4. Sign in and restore the previously exported configuration backup after checking the preview. Scheduled polling and delivery remain off until explicitly enabled.

The corrected full package is ema-operations-hub-1.3.55-fresh-install-20261008-r2.zip. Existing uploaded files require only the small installer correction above. Never upload a local test config/app.php file.

## Verification

Disposable local MySQL 8.4.11 with PHP 8.5.11 completed both minimum-core setup and setup with all 13 bundled modules selected. Verification checked activated configuration, one administrator, the full core migration ledger, module selection and completed module migrations, the Active911 fingerprint column only when the module was selected, empty CAD intake, and disabled scheduled jobs and pseudo-cron. These checks do not replace hosted installation acceptance.
