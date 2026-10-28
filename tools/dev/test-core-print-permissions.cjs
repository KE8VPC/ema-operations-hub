const fs=require('node:fs');
const assert=require('node:assert/strict');
const app=fs.readFileSync('app/Core/App.php','utf8');
const eocRoutes=fs.readFileSync('modules/eoc-coordination/routes.php','utf8');
const checks=[
 ['incidents/report','incidents.print','app/Views/incidents/show.php'],
 ['eoc/report','eoc.print','app/Views/eoc/show.php'],
 ['eoc/log-report','eoc.print','app/Views/eoc/activity-log.php'],
 ['eoc/staffing-report','eoc.print','app/Views/eoc/staffing.php'],
 ['eoc/handoff-report','eoc.print','app/Views/eoc/handoffs.php'],
 ['sitreps/report','sitreps.print','app/Views/sitreps/show.php'],
];
for(const [route,permission,file] of checks){
 if(route.startsWith('incidents/'))assert(app.includes(`'GET /${route}' => '${permission}'`),route);
 else assert(eocRoutes.split('\n').some(line=>line.includes(`['GET','/${route}',`)&&line.includes(`'${permission}']`)),route);
 const currentFile=route.startsWith('incidents/')?file:file.replace('app/Views/','modules/eoc-coordination/Views/');
 const view=fs.readFileSync(currentFile,'utf8');
 const anchor=view.match(new RegExp(`<a\\b(?:(?!<\\/a>)[\\s\\S])*?Url::to\\('${route}\\?[^]*?<\\/a>`));
 assert(anchor,route+' link');
 const prefix=view.slice(0,anchor.index);
 assert(prefix.endsWith(`<?php if(\\App\\Core\\Auth::can('${permission}')): ?>`),route+' guard');
 assert(view.slice(anchor.index+anchor[0].length).startsWith('<?php endif; ?>'),route+' closing guard');
}
assert(app.indexOf('Auth::requirePermission($printPermissions[$key])')<app.indexOf('(new $class())->$method()'));
const reports=fs.readFileSync('app/Controllers/ReportController.php','utf8');
assert(reports.includes("Auth::requirePermission('incidents.view')"));
assert(fs.readFileSync('modules/eoc-coordination/src/Controllers/EocReportController.php','utf8').includes("Auth::requirePermission('eoc.view')"));
assert(fs.readFileSync('modules/eoc-coordination/src/Controllers/SitrepController.php','utf8').includes("public function print():void{Auth::requirePermission('sitreps.view')"));
assert(app.indexOf('if($permission)Auth::requirePermission((string)$permission)')<app.indexOf('(new $class())->$method()'));
const migration=fs.readFileSync('database/migrations/047_report_print_permissions.sql','utf8');
assert(migration.includes("WHERE r.slug='system-admin'"));
assert(migration.includes('ON DUPLICATE KEY UPDATE version=version'));
console.log('PASS: six report-route gates, six matching link guards, retained view gates and migration defaults. Static checks only; hosted acceptance required.');
