# OPSHUB — first installation

Use this guide for a new, empty installation. Do not use it to overwrite an existing site.

1. Create a new empty MySQL/MariaDB database and database user at the host.
2. Upload the contents of this release into the final website folder. That folder may be the domain document root or a subfolder such as `public_html/opshub`. Preserve `.htaccess` files and the directory structure.
3. Make `config/`, `storage/`, `storage/cache/`, `storage/logs/`, and `storage/uploads/` writable by the PHP process. Do not use world-writable permissions.
4. Visit the final HTTPS site URL. The installer detects whether the installation is at the domain root or in a subfolder.
5. Complete server checks, application/database details, and the first System Administrator account.
6. Under **Optional capabilities**, select only the modules and integrations needed now. Leave unrelated capabilities unchecked. Deferred capabilities remain inactive until a System Administrator applies their database updates and enables them later from **System > Modules**. Core may contain shared support tables used by optional capabilities.
7. Sign in, complete authenticator setup if required, then open **System > System Health**. Confirm Core, storage, URL/base path, and selected-module checks are healthy.

Fresh installations never start scheduled jobs, pseudo-cron, polling, provider delivery, or Audio Intake imports. Configure and test those functions deliberately after installation.

Weather is one optional module containing Alerts, River gauges and CoCoRaHS. After installation, each agency chooses its sections and monitoring areas. Provider connections and automatic checks must be configured separately.

The generated `config/app.php` contains the site database credentials and encryption key. Keep it private, back it up securely, and do not place it in a release ZIP or source-control repository.

For hosting details and later upgrades, see [docs/HOSTING.md](docs/HOSTING.md) and [docs/UPGRADING.md](docs/UPGRADING.md).
