# Installer module-selection repair - November 2, 2026

Before configuration exists, Url::to uses the unconfigured default base path. The installer therefore loaded its selection script from /public/assets/installer.js when the application was actually under /hub. Buttons were rendered but their handlers never loaded. The installer CSS and form action already used the detected path.

The script URL now uses the detected installation path too, with a content-hash cache version. No module-selection policy, credential handling, schema, or installation submission logic changed.

Verified through the existing Chrome extension: the hosted pre-fix screen requested the root-level script and Select all left 0 of 15 available optional modules selected. No installation was submitted and no credential values were inspected or entered.

Local regression reproduced the failure with the actual installer view and layout at /hub, while the root install worked. After the repair, 78 browser checks pass across root and /hub at 1366, 768 and 390 pixels. They cover Select all, Custom, required/disabled capabilities, dependency selection/removal, form submission values, asset paths, install action, overflow and JS errors. PHP syntax checks pass. Fixture services do not connect to a database; these are real rendered templates with synthetic capabilities, not hosted acceptance or full MySQL install acceptance.

For an open unconfigured installation, replace app/Views/installer.php and reload the setup page; unsaved form entries may need to be reentered. No database reset or migration is needed. A refreshed complete clean-install ZIP also contains the repair. Hosted retesting remains after upload.
