<?php
// Bundled reference material; these examples are displayed, never executed by Help.
return [
 [
  'title'=>'1. Start here: what a module or plugin does',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'A module or plugin adds a feature to the Hub without placing all of its code in the main application. Examples already in the Hub include the Document Library module and Pager Audio Importer plugin. Both use the same extension loader.',
   'Use a module for a feature with its own pages and records. Use a plugin for an added connection or supporting function, such as importing recordings. This is a naming and packaging choice: the current loader handles both similarly.',
   'Adding an extension is software development. A developer needs to understand PHP, basic HTML, JSON settings files, and SQL when storing records. An agency administrator can install a prepared package and configure it without writing its code.',
   'Begin with a small written goal: who will use it, what they can read or change, which agency owns each record, and what happens when it is disabled. For example: Agency members can view their own equipment; agency managers can update it; other agencies cannot see it unless an explicit sharing policy allows access.',
   'Build and test on a separate test installation first. Installed extension code runs on the server with the application and is not isolated in a protective sandbox. Only install code from a source the Site Administrator trusts.',
   'This guide describes the Hub structure checked against Core 1.3.55. If working on a newer version, compare the loader and an existing extension before assuming that its interfaces are unchanged.'
  ]
 ],
 [
  'title'=>'2. Plan the feature before creating files',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Give the feature a short, unique ID using lowercase letters, numbers, and hyphens. Start with a letter and use at least two characters. The folder must have exactly the same name as the ID. Check both modules and plugins because IDs must be unique across both.',
   'Choose separate permissions for reading, editing, approving, and printing when those actions need different access. A permission is permission to perform an action; it does not by itself prove that a user owns or may view a particular agency record.',
   'List the pages, inputs, outputs, and records the feature needs. Decide whether it uses existing incidents or creates its own agency records. Record any external service, account, license, or API permission it needs.',
   'Decide which work is manual and which is automatic. Start an importer with manual review and explicit settings. Automatic incident creation, public publication, emails, deletion, and scheduled work should each have a clearly explained setting when applicable.',
   'Agree on success checks before coding: a manager can save valid data, a reader cannot change it, a different agency cannot access it by changing a URL, the page works on a phone, and disabling the extension removes its pages while preserving its records.'
  ]
 ],
 [
  'title'=>'3. Understand the extension folder',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Place a module in modules/your-feature and a plugin in plugins/your-feature. Keep its controllers and supporting PHP classes in src, its page templates in Views, and database updates in migrations. File and folder capitalization matters on the hosted Linux server.',
   'The manifest is the extension description file. Modules use module.json; plugins use plugin.json. The loader looks for these files one directory below modules or plugins. An extra ZIP wrapper folder prevents discovery.',
   'routes.php lists page addresses and the controller methods that open them. navigation.php lists menu links. health.php optionally checks whether the extension is ready. bootstrap.php is optional startup code and should be omitted unless genuinely needed.',
   'A controller receives the request, checks access and inputs, obtains data, and opens a view. A view displays that data. A supporting service class handles reusable operations such as importing records or calculating a report.',
   'Keep PHP classes under the namespace declared in the manifest. The loader converts the class name after that namespace into a file path beneath src. For example, Controllers\ExampleController is loaded from src/Controllers/ExampleController.php.'
  ],
  'examples'=>[[ 'title'=>'Minimal read-only module folder','language'=>'text','content'=><<<'TREE'
modules/
  example-tool/
    module.json
    routes.php
    navigation.php
    health.php
    src/
      Controllers/
        ExampleController.php
    Views/
      index.php
TREE
  ]]
 ],
 [
  'title'=>'4. Create the manifest: the Hub description card',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Create valid JSON with double quotes and no comments or trailing commas. The required fields are id, name, and version. Include description so Modules and plugins can explain what the extension does.',
   'The ID must match the folder. Set type to module for modules or plugin for plugins. Use a version such as 0.1.0 and increase it when publishing a changed package. A version number alone does not run a database update.',
   'minimum_core_version means the oldest Hub Core version you have actually tested and support. The example uses 1.3.55. Do not claim compatibility with an older version merely to make activation work. maximum_core_version can also be supplied when an upper limit is known.',
   'namespace tells the loader where your classes belong. JSON writes each backslash twice. PHP class declarations use a single backslash. A module commonly uses Modules\ExampleTool\ and a plugin Plugins\ExampleTool\.',
   'dependencies lists the IDs of other extensions that must already be enabled. Use an empty list when there are none. Do not declare an optional feature as a required dependency unless the extension cannot work without it.',
   'permissions lists named actions for the Site Administrator to grant. Activation registers them and gives them to the system-admin role. Agency and custom roles are not automatically granted these new permissions; the Site Administrator must assign them explicitly.',
   'routes and navigation name the files shown in the next steps. health optionally names a readiness-check file. These files use the default names shown here unless the manifest supplies another name.'
  ],
  'examples'=>[[ 'title'=>'modules/example-tool/module.json','language'=>'json','content'=><<<'JSON'
{
  "id": "example-tool",
  "name": "Example Tool",
  "version": "0.1.0",
  "type": "module",
  "description": "A small read-only example showing a protected Hub page.",
  "minimum_core_version": "1.3.55",
  "namespace": "Modules\\ExampleTool\\",
  "dependencies": [],
  "permissions": [
    {
      "name": "View example tool",
      "slug": "example_tool.view",
      "description": "Open the example tool page"
    }
  ],
  "routes": "routes.php",
  "navigation": "navigation.php",
  "health": "health.php"
}
JSON
  ]]
 ],
 [
  'title'=>'5. Add a protected page address',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Create routes.php and return a list of routes. Each route contains the request method, path, controller class, method name, and permission. GET opens a page. POST should be used for saving or other changes.',
   'Choose a path that is not already used by Core or another extension. The loader rejects duplicate method-and-path combinations. Use a short feature prefix such as /example-tool.',
   'Write the path relative to the Hub. Do not include the domain or /EOCHUB in routes.php. The Hub removes its configured installation path before matching a route.',
   'The permission on a route is a first check. Also check the required permission in the controller, especially for changes and protected downloads. Hiding a menu button does not protect the address from someone entering it directly.',
   'For a plugin, use the same route structure with the matching Plugins namespace. A plugin does not need routes when it has no pages.'
  ],
  'examples'=>[[ 'title'=>'modules/example-tool/routes.php','language'=>'php','content'=><<<'PHP'
<?php
return [
    ['GET', '/example-tool',
        Modules\ExampleTool\Controllers\ExampleController::class,
        'index', 'example_tool.view'],
];
PHP
  ]]
 ],
 [
  'title'=>'6. Create the controller and page template',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Create the controller below in src/Controllers. Its namespace, class name, and public method must match routes.php. Auth::requirePermission refuses access when the signed-in account lacks the required action.',
   'View::renderModule opens the extension template and uses the normal Hub layout. Its first argument is the extension ID, including for a plugin. Its second is the view filename without .php. The third is the data to display.',
   'Create Views/index.php. Use View::e for text so a title or imported value cannot become HTML or browser code. Use Url::to for links so the feature works in a subfolder such as EOCHUB and at a domain root.',
   'Keep database queries and imports in the controller or service, not the page template. Pass only data the current user is allowed to receive. Avoid renderer-reserved data names such as file, view, module, data, layout, root, parent, relative, and content. Use clear names such as attachment or exampleTitle.',
   'Use the existing layout instead of creating another top navigation bar or loading another copy of the Hub styles. Give controls visible labels. Use flexible rows and columns so forms stack on phones rather than forcing a wide page.',
   'A printable view can use the print layout with View::renderModule, but it still needs its own permission checks and the same record-access checks as the normal page. Test it with real-shaped populated sample data and empty results.'
  ],
  'examples'=>[
   ['title'=>'modules/example-tool/src/Controllers/ExampleController.php','language'=>'php','content'=><<<'PHP'
<?php
declare(strict_types=1);
namespace Modules\ExampleTool\Controllers;

use App\Core\Auth;
use App\Core\View;

final class ExampleController
{
    public function index(): void
    {
        Auth::requirePermission('example_tool.view');
        $exampleTitle = 'Example Tool';
        View::renderModule('example-tool', 'index', compact('exampleTitle'));
    }
}
PHP
   ],
   ['title'=>'modules/example-tool/Views/index.php','language'=>'php','content'=><<<'PHP'
<?php use App\Core\{Url, View}; ?>
<h1 class="h2"><?=View::e($exampleTitle)?></h1>
<div class="card shadow-sm">
    <div class="card-body">
        <p>This protected example does not create or change records.</p>
        <a class="btn btn-outline-secondary" href="<?=Url::to('help?section=integration')?>">
            Module and plugin guide
        </a>
    </div>
</div>
PHP
   ]
  ]
 ],
 [
  'title'=>'7. Add navigation and a readiness check',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Return a list of menu entries from navigation.php. Each entry needs label and url. Add permission so only the intended users see it. order is a number used to sort extension entries; it is not a promise of an exact position in every menu.',
   'Use example-tool, not a domain or /EOCHUB/example-tool, as the navigation URL. The normal layout builds the full link. The current layout collects links beginning with admin/ into Administration and groups some existing extensions into Resources and Incidents.',
   'A new extension receives a normal extension link. Putting it inside a particular existing dropdown may require a deliberate layout integration change; adding an invented group field to the manifest does not create that behavior.',
   'An optional health.php returns status and message. Use it to check required tables, storage, or configuration without changing operational data. The small example needs none of those, so it reports that its page is available.',
   'Do not put an API call, file import, email, or token refresh in a health check merely to open the administration page. Use an explicit test action for provider calls and explain what it does.',
   'If several load or runtime registration checks fail, the registry records failures and may disable the extension. Correct the reported problem and reactivate it; do not keep retrying a broken live importer.'
  ],
  'examples'=>[
   ['title'=>'modules/example-tool/navigation.php','language'=>'php','content'=><<<'PHP'
<?php
return [
    ['label'=>'Example Tool', 'url'=>'example-tool',
        'permission'=>'example_tool.view', 'order'=>700],
];
PHP
   ],
   ['title'=>'modules/example-tool/health.php','language'=>'php','content'=><<<'PHP'
<?php
return ['status'=>'healthy', 'message'=>'Read-only example page ready'];
PHP
   ]
  ]
 ],
 [
  'title'=>'8. Add database tables and safe updates',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'The read-only example above needs no database update. When the feature stores its own records, add a migrations folder and a numbered SQL file such as 001_create_example_records.sql. Give your tables a distinctive feature prefix.',
   'A migration is a recorded database update. The module migrator sorts SQL filenames, runs only updates not already recorded for that extension, and stores their checksums in module_migrations.',
   'Never edit, rename, or delete a migration that has been applied on a site. The Hub checks its checksum and will report a mismatch. Add the next numbered migration for a later change instead.',
   'Keep migration SQL compatible with the supported MySQL environment. The current script runner separates statements at semicolons followed by a line ending or the end of the file. Do not assume that stored-procedure DELIMITER scripts or a different database engine will work.',
   'Apply migrations using Administration → Modules and plugins before activation. Updates to an already enabled extension can also have pending migrations; uploading files alone does not apply them.',
   'Back up the database and uploaded files before an update. Some MySQL schema changes cannot be rolled back as one transaction. Test both a fresh install and an upgrade containing existing records.',
   'Use Database::connection and prepared statements for data queries. Never paste user text into SQL. When several related records must change together, use a transaction and check whether the record changed since the form was opened.',
   'Include agency ownership and, where appropriate, an incident reference in your record design. Plan retention, revision history, approval and deletion behavior before storing operational data. Disabling a module is not permission to erase its tables.'
  ]
 ],
 [
  'title'=>'9. Protect agency records and saving forms',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Check both the action permission and access to the individual record. A user with an edit permission must not be able to change another agency record just by changing document_id, organization_id, or incident_id in a request.',
   'For incident-based features, use the current AgencyScope incident checks. incidentCan checks view, participate, collaborate, or manager access. incidentSql and restrictionSql are useful for scoped lists. Global incident permissions and restricted-record rules must also be enforced by your controller.',
   'AgencyScope organization capability checks describe incident rights; they are not a universal permission system for every document or inventory feature. For non-incident records, verify active agency membership, the feature permission, and any explicitly supported sharing or external-review assignment.',
   'Saving forms need POST, a CSRF field in the form, and Csrf::verify in the controller. CSRF is a check that the save request came from the signed-in Hub session. It does not replace record ownership or permission checks.',
   'Validate input type, length, allowed choices, dates and record IDs on the server. A browser required field is useful guidance, but a request can be submitted without using the normal form.',
   'Store protected attachments outside direct public download paths. Serve them through a controller that checks access to the parent record before returning the file. Validate file type and size; a filename extension alone is not enough.',
   'Record important changes with Audit::log. Record useful action details and the affected record, but do not log passwords, access tokens, refresh tokens, or full confidential payloads unnecessarily.',
   'Keep Site Administrator and agency administrator roles distinct. A settings page available to one agency should not silently grant control over other agencies, shared credentials, public publishing, or EOC activations.'
  ],
  'examples'=>[[ 'title'=>'Incident access check inside an incident-based controller method','language'=>'php','content'=><<<'PHP'
// Fragment: add this inside your controller method before loading its record.
// This assumes the incident ID has already been validated as a positive integer.
Auth::requirePermission('example_tool.view');
if (!\App\Core\AgencyScope::incidentCan($incidentId, 'view')) {
    throw new \App\Core\HttpException(404, 'Incident not found.');
}
// Also enforce the incident's restricted-record rules and your feature's rules.
PHP
  ]]
 ],
 [
  'title'=>'10. Connect APIs, scheduled jobs and notifications',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'An API is another application supplying data or accepting a request. Before connecting it, identify the documented endpoints, required permissions, account owner, provider limits, timezone, and whether the connection is read-only or may change data.',
   'Keep credentials in the Hub protected settings or approved encrypted storage, never in module.json, a public file, a Help example, source control, or a downloadable package. Mask saved secrets in forms and redact logs and diagnostic downloads.',
   'Use bounded requests: a timeout, an allowed destination, a response-size limit, and checks for status and content type. A successful HTTP status can still contain an error or unexpected HTML. Treat unavailable data as unavailable rather than silently inventing a value.',
   'Give imported records a stable provider identity so a repeated poll updates or ignores the same record rather than creating duplicate incidents. Keep the provider event time, receipt time, and local display timezone clear. Do not relabel a missing call type as fire or severe weather without evidence.',
   'Use a small manual test first. Explain Save setup, Test connection, Run import, and automatic polling as separate actions where they are separate. A test must use the saved setup or clearly state otherwise.',
   'The current loader discovers routes, navigation, migrations, health and optional bootstrap code. It does not automatically discover a jobs.json file or schedule a task because the manifest contains an invented cron field. Scheduled jobs need deliberate integration with the current Scheduler and its job definitions.',
   'The current EventBus writes events to the event outbox. Publishing an event does not by itself create a subscription, email template, or notification. Notification delivery requires an explicitly supported event and integration with the Hub delivery workflow.',
   'Avoid long polling, imports, or token renewal in bootstrap.php: startup code can run on normal page requests. Use explicit jobs with locking, bounded batches, retry limits, saved progress and understandable results. Ensure they stop safely when the extension is disabled.',
   'For any external integration, document the allowed data use, provider attribution, licensing, and who pays for or controls the provider account. Keep read access separate from permission to send messages or change provider records.'
  ]
 ],
 [
  'title'=>'11. Turn the example into a plugin',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Use either the module example or the plugin conversion, not both with the same ID on one site. Both share the same extension ID registry.',
   'Move the example-tool folder beneath plugins. Rename module.json to plugin.json and change type from module to plugin.',
   'Change the manifest namespace to Plugins\ExampleTool\. Change the controller namespace and the controller class referenced in routes.php to match. Leave the feature ID, permission, and View::renderModule call as example-tool unless you intentionally rename the whole feature.',
   'Keep src, Views, routes.php, navigation.php, health.php, and any migrations inside the plugin folder. The activation and migration steps are the same as for a module.',
   'If you rename the extension ID after it has stored records or applied migrations, the loader sees a different extension identity. Plan a proper data and migration-history transition rather than renaming a working installation in place.'
  ],
  'examples'=>[[ 'title'=>'Plugin conversion: values that change','language'=>'text','content'=><<<'TEXT'
Folder: plugins/example-tool/
Manifest filename: plugin.json
Manifest type: "plugin"
Manifest namespace JSON: "Plugins\\ExampleTool\\"
Controller namespace PHP: namespace Plugins\ExampleTool\Controllers;
Route class: Plugins\ExampleTool\Controllers\ExampleController::class

Extension ID remains: example-tool
View call remains: View::renderModule('example-tool', 'index', ...)
TEXT
  ]]
 ],
 [
  'title'=>'12. Test the feature before giving it to agencies',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Check JSON validity and PHP syntax. Confirm that every route names a real class and public method, every view exists, and folder capitalization matches the hosted server.',
   'Install on an empty test site, apply migrations, activate, assign permissions and open the page. Then test an upgrade on a copy containing sample records. Never use a live call or a real provider message just to fill a test chart.',
   'Test as Site Administrator, owning-agency administrator, ordinary reader, and another agency. Try direct page and download URLs with another agency record ID. A hidden button is not sufficient proof that access is denied.',
   'Test valid, empty, unusually long, malformed and missing inputs. Confirm errors explain what to correct. Double-submit a save or repeat an import and confirm it does not create duplicate records.',
   'On a phone-sized screen, check navigation, labels, forms, long titles, tables, attachments and errors. Confirm that the whole page does not require sideways scrolling. Test print views separately with both populated and empty results.',
   'Disable the extension. Confirm its routes and menu links disappear, its records and files remain, and its scheduled work stops. Re-enable it and confirm the retained data is still usable.',
   'For a provider connection, use an authorized test account or documented sample payload. Local sample checks do not prove hosted credentials, network access, real provider compatibility or long-running polling. Record those as separate acceptance checks.',
   'Keep a short test record listing what passed, what remains unverified, the tested Core and extension versions, and the package checksum. Do not label a feature production-ready based only on syntax checks.'
  ]
 ],
 [
  'title'=>'13. Package, upload and activate the extension',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Prepare a ZIP with paths beginning modules/your-feature or plugins/your-feature. The user uploads into the site root, the folder already containing app, modules, plugins and storage. Do not add an outer release folder.',
   'Include the manifest, required PHP classes and views, routes, navigation, readiness checks, unchanged previously applied migrations, and any new migration. Include installation instructions and the supported Core version.',
   'Exclude live configuration, secrets, database exports, user uploads, recordings, generated caches, logs, and development tests. Never package someone else\'s agency records. Provide a SHA-256 checksum so the downloaded ZIP can be checked.',
   'As Site Administrator, upload the files to the test site root. Open Administration → Modules and plugins. If the extension is absent, check that the manifest is exactly one folder below modules or plugins.',
   'Review compatibility, dependencies, health and pending migrations. Enable required dependencies, apply the new extension migrations, then activate it. Do not disable a dependency while an enabled extension still requires it.',
   'Assign the new read and management permissions to the intended roles. Agency users do not automatically inherit a new feature because the Site Administrator can open it. Refresh or sign in again if needed after permission changes.',
   'For the small example, the new Example Tool link opens a read-only page and no migration is required. For a real feature, follow its setup instructions and complete hosted acceptance before enabling automatic imports or public outputs.',
   'For later releases, replace the feature files, retain applied migration files with unchanged contents, apply new migrations and verify the feature again. Keep a backup plan that includes the database and files; reverting PHP alone may not reverse a database change.'
  ],
  'examples'=>[[ 'title'=>'Correct upload ZIP contents','language'=>'text','content'=><<<'ZIP'
modules/example-tool/module.json
modules/example-tool/routes.php
modules/example-tool/navigation.php
modules/example-tool/health.php
modules/example-tool/src/Controllers/ExampleController.php
modules/example-tool/Views/index.php

Extract these paths into the site root, not into modules/example-tool.
Do not use: release-folder/modules/example-tool/...
ZIP
  ]]
 ],
 [
  'title'=>'14. Troubleshoot common integration problems',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Not detected: check the upload location, module.json or plugin.json filename, valid JSON, and the rule that the folder name equals the ID. An extra ZIP wrapper is a common cause.',
   'No description defined: add a plain-English description field to the manifest. This is a description problem, not a database migration.',
   'Incompatible or missing dependency: compare the running Core version with the supported manifest versions and enable the listed dependency. Do not edit compatibility numbers without testing.',
   'Route conflict: another route already uses the same method and path. Choose a unique feature prefix rather than overriding the existing page.',
   'Permission denied: check both the route permission and controller permission, then the role assignment and record ownership or sharing policy. Do not fix an agency denial by removing its access checks.',
   'Page not found: confirm the extension is enabled, routes.php has the intended address, and the class, method and view paths exist with exact capitalization. Use Url::to to avoid duplicated installation paths.',
   'Migration checksum changed: restore the original applied migration and place the new change in the next numbered file. Do not clear migration history just to silence the message.',
   'Error 500: review the protected application error log and the extension health result. Common causes include missing tables, incorrect class paths, a data variable colliding with the view renderer, or assumptions that only work with empty data. Give users a useful error message without exposing database passwords or provider secrets.',
   'Works for Site Administrator but not agency users: confirm permissions were granted, settings and queries use the intended agency, and the feature does not depend on system-only actions. Test the agency workflow directly.',
   'Nothing happens automatically: a manifest entry alone does not create a scheduled job or email workflow. Verify the scheduler integration, enabled settings, saved credentials and last job result.'
  ]
 ],
 [
  'title'=>'15. Keep integration documentation current',
  'permission'=>'','section'=>'integration',
  'steps'=>[
   'Every feature should explain its purpose, user permissions, setup fields, normal workflow, provider requirements, troubleshooting, disable behavior and data retention. Use ordinary words in the user interface even when the internal code uses technical terms.',
   'The current Help Center reads its own bundled guide arrays. Installing a module does not automatically load a help.php file from that extension. To include a new operational guide, add a permitted guide entry to the Help Center or build and test a deliberate help-registration integration.',
   'A guide entry contains title, permission and steps. Ordinary guides belong in the operations section. The integration reference uses section integration and can also contain escaped code examples. The guide permission should match the audience; the Help page still requires help-center.view.',
   'Keep examples clearly identified as examples. Do not pre-fill agency-specific dispatch codes, real credentials or local agency names into a generic install guide.',
   'When a feature changes, update its Help wording, manifest description, setup instructions and applicable About-page capabilities. Describe implemented behavior separately from planned features.',
   'Useful source references for developers are app/Core/ModuleRegistry.php for discovery and loading; ModuleMigrator.php for schema updates; View.php for rendering; AgencyScope.php for incident access; Scheduler.php for jobs; EventBus.php for the outbox; and modules/help-center for guide formatting. Read their current implementations before expanding the example.'
  ]
 ]
];
