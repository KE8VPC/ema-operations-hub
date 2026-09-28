# Drop-in installation and module selection design

## Goal

Make EMA Operations Hub practical to copy into a hosting directory, visit once, configure, and begin using without manually editing PHP files, running SQL by hand, or activating unwanted capabilities. This is a future implementation design; it does not alter the installed application yet.

The current root-based structure remains the supported shared-host layout:

```text
EMA-Operations-Hub/
  index.php              front controller
  .htaccess              rewrite and direct-access protections
  app/                   Core PHP, controllers, and views
  config/                generated local configuration; never shipped with app.php
  database/              schema and Core migrations
  modules/               optional business capabilities
  plugins/               optional integration adapters
  public/                browser assets only
  storage/               writable private runtime files
  docs/                  operator and deployment documentation
  tools/                 CLI-only recovery and maintenance tools
```

This is suitable for common shared hosting where the host requires the web root to be the uploaded application folder. Root `.htaccess` must continue to deny direct access to `app`, `config`, `database`, `docs`, `modules`, `plugins`, `storage`, `themes`, and `tools`; `config`, `database`, and `storage` also retain their own deny rules. A clean distribution must omit generated configuration, logs, uploads, caches, output ZIPs, temporary files, Git metadata, and local Codex state.

## Two distribution profiles

1. **Drop-in shared-host ZIP** is the default. It contains the complete protected root layout, placeholder writable directories, installer, modules, plugins, and one short `INSTALL.md`. Upload its contents to the final document root or subfolder, preserve dotfiles, make only the documented folders writable, and visit the URL. No Apache virtual-host configuration is required.
2. **Hardened public-root package** is optional for managed hosting or VPS deployments that can point the web root at `public/`. It must be generated from the same source release, never maintained as a second application tree. Its front controller and asset paths need an explicit, separately tested bootstrap boundary before it is offered. It is not a prerequisite for the shared-host ZIP.

The project should not move the live source tree wholesale merely to appear conventional. That would add deployment risk without helping the shared-host installation path. The release builder should instead produce an allowlisted ZIP, manifest of every included file and SHA-256 checksum, and a local installation checklist.

## First-run setup: capability selection

The current installer now includes the first-pass module selection section. A later refinement may separate it into server checks, application/database/administrator details, module selection, and a review/confirm page. It must still require an empty database and must never overwrite an installed site.

The module page shows every detected trusted module and plugin with its name, description, version, dependencies, required PHP capabilities, and whether it can make external calls. It offers the following states:

- **Core foundation** is mandatory and not shown as removable.
- **Selected for setup** installs the module schema, registers permissions, and activates the module after confirmation.
- **Available later** creates no module tables and leaves the module disabled. A System Administrator can apply its migrations and activate it later through System > Modules.
- **Unavailable** is shown with a specific compatibility or dependency reason and cannot be selected.

Dependency selections are made explicit: choosing a module selects its required dependencies; deselecting a dependency deselects its dependents after a clear review. No hidden enablement occurs. Initial permissions remain granted only to the first System Administrator, following the current module activation behavior.

Pager Audio and other provider/integration plugins must be **Available later** by default. Setup must not enable imports, polling, delivery, pseudo-cron, or destructive scheduled jobs. Existing explicit service configuration and post-install tests remain required before any background work can run.

## Installer transaction and recovery rules

Core schema and Core migrations run first. The installer then creates the organization and first administrator. It applies selected module migrations in dependency order, registers their permissions, and activates only selected modules. It writes `config/app.php` last through the existing temporary-file validation and rename process.

MySQL DDL is not fully transactional, so a failed selected module migration must leave `app.installed` false, report the failed module and SQL filename, preserve the database for diagnosis, and never silently mark the module enabled. The next attempt must be safe only after the administrator chooses a new empty database or follows a documented recovery procedure. It must not casually rerun an ambiguous partial install.

The installer records the selected capability IDs and source release manifest in the installation audit entry. System Health presents detected, selected, enabled, disabled, pending-migration, and failed module states. The normal Module Administration screen remains the later enable/disable path and continues to preserve disabled-module data and migration history.

## Acceptance criteria

- A freshly extracted default ZIP exposes no source, configuration, database, logs, uploads, tools, or module files directly over HTTP.
- Root and subfolder installations both detect the correct base URL/path and load the installer.
- A clean database with only Core selected results in no optional module tables, routes, navigation, permissions, external jobs, or provider activity.
- Selecting a module applies only that module and its explicitly selected dependencies, then makes its routes and navigation available after first login.
- An unselected module can be migrated and enabled later by an authorized System Administrator; a selected module can be disabled later with the existing reason/audit path, without data deletion.
- A failed module migration leaves no false success state, the application remains uninstalled, and the installer provides a specific recovery message.
- The generated ZIP manifest and SHA-256 checksum match the release contents; deployment instructions work for a standard shared host without hand-editing application code.
