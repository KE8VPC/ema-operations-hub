# Standard hosting deployment

EMA Operations Hub requires PHP 8.1 or newer, MySQL 8 or a compatible MariaDB release, Apache-compatible rewrite rules, HTTPS, PDO MySQL, Mbstring, OpenSSL, Sodium, JSON, and Fileinfo.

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
3. Confirm the detected base URL and base path. A root installation uses a blank base path; a subfolder installation uses a value such as `/ema`.
4. Enter the database connection values assigned by the hosting provider.
5. Create the initial organization and administrator account.
6. Complete two-factor enrollment and save the recovery codes offline.
7. Sign in, open **System → System health**, and confirm database, storage, base-path, and module checks pass.

## Scheduled tasks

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
