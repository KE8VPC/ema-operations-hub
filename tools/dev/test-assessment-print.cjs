const assert = require('node:assert/strict');
const fs = require('node:fs');
const root = 'modules/damage-assessment/';
const controller = fs.readFileSync(root+'src/Controllers/DamageAssessmentController.php','utf8');
const report = controller.split('public function report(): void')[1].split('public function export(): void')[0];
for (const permission of ['damage_assessment.view','damage_assessment.print']) {
  assert(report.includes(`Auth::requirePermission('${permission}');`));
  assert(report.indexOf(`Auth::requirePermission('${permission}');`) < report.indexOf('Database::connection()'));
}
assert(report.includes("AgencyScope::incidentCan((int) $assessment['incident_id'], 'view')"));
assert(report.includes("Auth::can('damage_assessment.restore')"));
const view = fs.readFileSync(root+'Views/form.php','utf8');
assert(view.includes("if ($editing && Auth::can('damage_assessment.print'))"));
const manifest=JSON.parse(fs.readFileSync(root+'module.json','utf8'));
assert(manifest.permissions.some(p=>p.slug==='damage_assessment.print'));
const sql=fs.readFileSync(root+'migrations/007_print_permission.sql','utf8');
assert(sql.includes("WHERE r.slug='system-admin'"));
assert(sql.includes('ON DUPLICATE KEY UPDATE version=version'));
console.log('PASS: static report permission ordering, existing scope checks, button, manifest and migration. Hosted route tests still required.');
