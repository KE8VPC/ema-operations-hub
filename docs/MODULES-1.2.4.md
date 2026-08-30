# Module foundation 1.2.4

EMA Operations Hub remains one PHP application, one MySQL database, and one security boundary. Version 1.2.4 adds controlled business-module and integration-plugin organization without introducing microservices.

## Security boundary

Modules are trusted PHP code, not sandboxes. Installation is SFTP-only. Core does not accept module ZIP uploads or install executable code from URLs. Only a System Administrator with `modules.manage` and a confirmed current password can migrate, activate, or deactivate a detected module.

Direct HTTP access to `modules/`, `plugins/`, and `themes/` is denied by the root `.htaccess`. Module pages run only through registered front-controller routes and normal authentication, CSRF, and permission controls.

## Required structure

```text
modules/example/
├── module.json
├── bootstrap.php            optional
├── routes.php               optional
├── navigation.php           optional
├── src/Controllers/
├── Views/
├── migrations/
└── README.md
```

Integration plugins use the same contract under `plugins/plugin-id/`, with a file named `plugin.json` and `"type": "plugin"`. Business features belong in `modules/`; external-service adapters and integration hooks belong in `plugins/`.

The folder name must exactly match the lowercase manifest ID. IDs may contain lowercase letters, numbers, and hyphens, must begin with a letter, and may not exceed 100 characters.

## Manifest example

```json
{
  "id": "contacts",
  "name": "Contacts and Rolodex",
  "version": "1.0.0",
  "type": "module",
  "description": "Operational contacts and outside-agency directory.",
  "minimum_core_version": "1.2.4",
  "namespace": "Modules\\Contacts\\",
  "dependencies": [],
  "permissions": [
    {"name": "View contacts", "slug": "contacts.view", "description": "View authorized contacts"}
  ]
}
```

## Routes and navigation

`routes.php` returns route arrays:

```php
<?php
return [['GET','/contacts',Modules\Contacts\Controllers\ContactController::class,'index','contacts.view']];
```

Core rejects duplicate module routes and collisions with Core routes. The optional fifth value is a permission enforced before controller execution.

`navigation.php` returns items:

```php
<?php
return [['label'=>'Contacts','url'=>'contacts','permission'=>'contacts.view','order'=>40]];
```

Only enabled, healthy modules contribute navigation, and users see only entries allowed by their permissions.

## Views and migrations

Module controllers render owned views with `View::renderModule('contacts','index',$data)`. The renderer rejects traversal outside the module’s `Views/` directory.

SQL files belong in `migrations/` and are applied in filename order. Core records module ID, filename, SHA-256 checksum, administrator, and application time. Changed checksums for applied migrations are rejected; add a new migration instead. MySQL DDL is not transactionally rolled back, so module migrations must be idempotent and safe to retry after partial failure.

## Failure isolation and recovery

Manifest, bootstrap, route, and navigation failures are written to protected module-specific logs. The failing extension is omitted from the current request. After three recorded startup failures, Core disables it so login, 2FA, health, updates, and module administration remain available.

```text
php tools/modules.php list
php tools/modules.php disable module-id "reason for emergency disable"
```

Disabling preserves records, migrations, configuration, and audit history.

## Acceptance test

1. Apply `006_module_foundation.sql` from **Updates**.
2. Confirm System Health reports Core 1.2.4, the default theme, and the detected Developer Example.
3. Open **Modules** and activate Developer Example with the administrator password.
4. Confirm **Example Module** appears and opens.
5. Deactivate it with a reason; confirm its route/navigation disappear while login, 2FA, Incidents, and EOC still work.
6. From SSH, run `php tools/modules.php list`.
7. Complete fresh login, 2FA, Incident, EOC, System Health, and update-page regression checks.

Developer Example contains no operational data and may remain disabled after testing.
