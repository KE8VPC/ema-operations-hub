# Consolidated Navigation Update

This interface-only update groups signed-in navigation into Organizations, Administration, System, and Account dropdowns while keeping Dashboard, Incidents, EOC, and enabled operational plugin links directly accessible.

All links remain permission-aware and use the configured URL helper, so domain-root, subfolder, and subdomain installations remain supported. The current page and its parent dropdown are highlighted. The Account menu contains the current organization, account security, and CSRF-protected sign out.

System Health now includes permission-aware shortcuts to Scheduled Jobs, System Updates, and Modules.

## FTP installation

Upload the package contents over the matching paths under the application root. For the current staging installation, overwrite:

```text
/emaops/app/Views/layouts/app.php
/emaops/app/Views/health.php
```

No database migration, configuration edit, cron change, cache reset, or sign-out is required. Refresh the browser after FTP completes. Keep a copy of the two replaced files for an immediate rollback.
