# Standard hosting deployment

OPSHUB requires PHP 8.1 or newer, MySQL 8 or a compatible MariaDB release, Apache-compatible rewrite rules, HTTPS, PDO MySQL, Mbstring, OpenSSL, Sodium, JSON, and Fileinfo.

## Prepare hosting

1. Create a new, empty database and assign a database user with permission to create and modify tables.
2. Record the database hostname, port, database name, username, and password supplied by the hosting provider.
3. Choose the application location: the domain root, a subfolder, or a subdomain.
4. Upload the clean-install ZIP contents into that location using FTP, SFTP, a hosting file manager, or another supported deployment method.
5. Ensure PHP can write to `config/`, `storage/`, `storage/logs/`, `storage/cache/`, and `storage/uploads/`. Do not use world-writable permissions such as 777.
6. Enable HTTPS before creating the administrator account.

## Install

1. Visit the uploaded application URL.
2. Review every health check. Correct missing extensions or unwritable directories before continuing.
3. Confirm the detected base URL and base path. A root installation uses a blank base path; a subfolder installation uses a value such as `/opshub`.
4. Enter the database connection values assigned by the hosting provider.
5. Create the initial organization and administrator account.
6. Complete two-factor enrollment and save the recovery codes offline.
7. Sign in, open **System → System health**, and confirm database, storage, base-path, and module checks pass.

## Custom styling

A Site Administrator can open **Settings & Administration → Themes and branding → Custom CSS**. Paste the stylesheet, check **Enable custom CSS**, and select **Save custom CSS**. The installation stores the stylesheet in its database, so routine file updates preserve it. The stylesheet loads on signed-in application screens. Login, public pages, printed reports, and the Appearance editor use the built-in styling.

Use ordinary CSS rules such as `.app-shell .card { border-radius: .75rem; }`. The editor supports up to 16,000 bytes and common rules such as `@media`. Resource URLs, imports, and CSS escape sequences are unsupported. To switch back to the built-in styling, clear **Enable custom CSS** and save. The editor keeps the disabled stylesheet for later use.

## Scheduled tasks

Unhandled command-line failures exit with status 1 and write a short message to stderr pointing to `storage/logs/app-YYYY-MM-DD.log`. Detailed exceptions stay in the private application log; CLI failures do not render an HTML error page. Keep the hosting scheduler's error output observable and inspect that log when a command fails. A zero exit status only establishes that the command did not encounter an unhandled exception; job-specific skipped or partial results still need review. Web error-page behavior is unchanged.

The Pager Audio scanner can be invoked from the application directory with:

```text
php tools/scan-pager-audio.php
```

Keep scheduled execution disabled until the importer path, upload delay, filename rules, organization mapping, playback, incident behavior, and duplicate handling pass manual testing. The optional pseudo-cron feature is a fallback for hosting environments without a scheduled-task facility. Avoid aggressive overlapping triggers.

## Security

- Keep `config/app.php`, application logs, uploads, and database backups out of direct public access.
- Store Pager Audio outside the public web directory when possible. If it must be public-facing, deny direct access and serve it only through the authenticated application route.
- Preserve the root and storage `.htaccess` files.
- Back up files and the database before every update.
- Do not publish the installation until administrator login, 2FA, authorization boundaries, and error logging have been tested on the target host.
