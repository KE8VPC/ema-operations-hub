const fs=require('node:fs'),assert=require('node:assert/strict'),cp=require('node:child_process');
const files=JSON.parse(fs.readFileSync('tools/dev/release-1.3.36-files.json','utf8'));
assert.equal(new Set(files).size,files.length);
for(const f of files){assert(!f.includes('..')&&!/^(config|storage|uploads|outputs)\//.test(f));assert(fs.statSync(f).size>0,f);}
const tracked=cp.execFileSync('git',['diff','--name-only','HEAD'],{encoding:'utf8'}).trim().split(/\r?\n/);
const added=cp.execFileSync('git',['ls-files','--others','--exclude-standard'],{encoding:'utf8'}).trim().split(/\r?\n/);
for(const f of [...tracked,...added].filter(f=>/^(app\/|database\/migrations\/)/.test(f)))assert(files.includes(f),'Missing runtime file: '+f);
const admin=fs.readFileSync('app/Controllers/AdminController.php','utf8');
assert(admin.indexOf('$deletedIds=')<admin.indexOf('UserDirectory::page('));
const history=fs.readFileSync('app/Controllers/UserLifecycleController.php','utf8').split('public function history(): void')[1].split('public function change(): void')[0];
assert(history.indexOf('$this->authorize();')<history.indexOf('Database::connection()'));
assert(history.includes('ORDER BY e.created_at DESC,e.id DESC LIMIT :limit OFFSET :offset'));
const roleView=fs.readFileSync('app/Views/admin/role-form.php','utf8');
new Function(roleView.match(/<script>([\s\S]*?)<\/script>/)[1]);
for(const id of ['permission-filter','permission-reset','permission-empty'])assert(roleView.includes(`id="${id}"`));
assert(fs.readFileSync('app/Views/layouts/app.php','utf8').includes(">Home</a>"));
console.log(`PASS: ${files.length} nonempty inventory files; changed runtime files covered; history guard and role JavaScript source checks. No ZIP generated; hosted tests deferred.`);
