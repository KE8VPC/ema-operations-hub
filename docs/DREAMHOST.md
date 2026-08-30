# DreamHost deployment

## 1. Prepare DreamHost

1. In the DreamHost panel, select PHP 8.2 or newer for the domain. Confirm the Sodium extension is available; version 1.2.3 requires it for encrypted authenticator secrets.
2. Create a new, empty MySQL database and database user. Record the database hostname shown by DreamHost; it is usually not `localhost`. The clean installer refuses databases that already contain tables and never erases an existing database.
3. Choose the target:
   - Domain root: upload package contents to the domain web directory.
   - Subfolder: create (for example) `ema` inside the existing web directory and upload package contents there.
   - Subdomain: create the subdomain in DreamHost, then upload package contents to its assigned web directory.

Upload the **contents** of the ZIP so `index.php` and `.htaccess` are together at the chosen public location. Enable “show hidden files” in FTP/SFTP tools so `.htaccess` files are transferred.

## 2. Permissions

The web/PHP user must be able to write to `config/` during installation and to `storage/`, `storage/logs/`, `storage/uploads/`, and `storage/cache/` during operation. Start with directories at `755`. On DreamHost, files owned by the same account are normally writable without `777`; never use `777` unless support explicitly requires it.

## 3. Run first-use setup

Visit the final address over HTTPS. Until configuration exists, the application displays the installer for the site and accepts setup only at the installation endpoint.

- Confirm every system check passes.
- Check the detected base URL and base path. At the domain root, base path is blank. At `https://example.org/ema/`, it is `/ema`.
- Enter the DreamHost MySQL hostname, port, database, user, and password.
- Create the initial system administrator with a unique password of at least 12 characters.

The installer validates the connection; creates the base schema and every Core 1.3.1 migration; installs and enables the Pager Audio plugin schema in a disabled-import state; creates the initial organization, administrator, and membership; and writes `config/app.php` only after setup succeeds. MySQL may commit schema statements individually. If setup is interrupted after schema creation begins, create another new empty database before retrying. The completed configuration disables the installer. Do not copy that generated configuration into source control or share it; it contains database credentials and an application key.

For a full reset with a clean MP3 intake, follow [CLEAN-INSTALL-1.3.1.md](CLEAN-INSTALL-1.3.1.md).

After installation, remove write permission from the `config/` directory if your account layout permits it. Keep `storage/` writable.

## 4. Verify

Sign in and open **System**. Confirm PHP/extensions, Sodium, the encryption key, HTTPS, database, storage permissions, and configured/detected base paths all pass. Test sign out and sign in again. Check that direct requests to `/config/app.php`, `/database/schema.sql`, and `/storage/` return forbidden responses.

## Moving later

To move between the root, a subfolder, or a subdomain, transfer the same files and update only `app.base_url` and `app.base_path` in `config/app.php`. The base URL has no trailing slash; the base path is blank for root or begins with `/` (for example `/ema`). No PHP source changes are needed.

## Troubleshooting

- A 500 error before setup commonly means the selected PHP version is too old or Apache disallows a directive. Inspect `storage/logs/` and the DreamHost error log.
- If every route except the home page is 404, confirm `.htaccess` uploaded and `mod_rewrite` is active.
- If assets or redirects omit `/ema`, confirm `base_path` is `/ema` in `config/app.php`. The application accepts either the origin (`https://example.org`) or full application address (`https://example.org/ema`) as `base_url` and safely combines it with the configured path.
- If database connection fails, use the exact DreamHost database hostname and ensure the database user is assigned to the database.
- If setup cannot write configuration, temporarily make `config/` owner-writable, finish setup, then reduce permission again.
