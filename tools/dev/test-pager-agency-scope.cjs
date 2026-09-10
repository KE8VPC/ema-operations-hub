// Execute the actual portable scope SQL against isolated synthetic fixtures.
// This does not replace PHP/MySQL or hosted route acceptance.
const {DatabaseSync}=require('node:sqlite');
const {readFileSync}=require('node:fs');
const {resolve}=require('node:path');
const assert=require('node:assert/strict');
const root=resolve(__dirname,'../..');
const helper=readFileSync(resolve(root,'plugins/pager-audio/src/AudioAccess.php'),'utf8');
const scope=helper.match(/return \['(EXISTS[^']+)'/)[1];
const db=new DatabaseSync(':memory:');
db.exec(`CREATE TABLE organizations(id INTEGER,is_active INTEGER);
CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER);
CREATE TABLE pager_audio_files(id INTEGER,organization_id INTEGER,incident_id INTEGER);
INSERT INTO organizations VALUES(1,1),(2,1),(3,0);
INSERT INTO user_organizations VALUES(10,1,1),(10,2,0),(10,3,1),(20,1,1),(20,2,1);
INSERT INTO pager_audio_files VALUES(1,1,100),(2,2,100),(3,3,100),(4,NULL,100);`);
const ids=user=>db.prepare('SELECT p.id FROM pager_audio_files p WHERE '+scope+' ORDER BY p.id').all({audio_user:user}).map(r=>r.id);
assert.deepEqual(ids(10),[1]); // foreign shared incident, revoked membership, inactive agency and unmapped denied
assert.deepEqual(ids(20),[1,2]); // multiple active agencies
assert.deepEqual(ids(30),[]); // no membership, regardless of any legacy primary organization
db.exec('UPDATE user_organizations SET is_active=0 WHERE user_id=10');
assert.deepEqual(ids(10),[]); // revocation takes effect
assert.deepEqual(db.prepare('SELECT p.id FROM pager_audio_files p WHERE 1=1 ORDER BY p.id').all().map(r=>r.id),[1,2,3,4]);
const controller=readFileSync(resolve(root,'plugins/pager-audio/src/Controllers/PagerAudioController.php'),'utf8');
for(const method of ['index','incidentLinks','visibleRecord']) {
 const start=controller.indexOf('function '+method+'(');
 const end=controller.indexOf('\n    }',start);
 assert(controller.slice(start,end).includes('AudioAccess::sql()'),method+' must use scope');
}
assert(!controller.includes('$incidentAccess ='),'No shared-incident playback fallback');
for(const method of ['settings','saveSettings','scanNow','purgeNow','reconcileNow']) {
 const start=controller.indexOf('function '+method+'(');
 assert(controller.slice(start,controller.indexOf('\n    }',start)).includes('!Auth::isSystemAdmin()'),method+' must guard global administration');
}
db.close();
const system=readFileSync(resolve(root,'app/Controllers/SystemController.php'),'utf8');
for(const method of ['scheduler','saveScheduler','runJob']) {
 const start=system.indexOf('function '+method+'(');
 assert(system.slice(start,system.indexOf('\n',start)).includes('!Auth::isSystemAdmin()'),method+' must guard global scheduler');
}
const unlink=controller.slice(controller.indexOf('function unlink('),controller.indexOf('function createIncident('));
assert(unlink.includes("$incident['is_restricted']") && unlink.includes('AgencyScope::canViewRestricted'), 'restricted unlink guard');
console.log('PASS: active/multiple/revoked/missing memberships, inactive agencies, shared incident and unmapped fixtures; scope and global-route wiring. PHP/MySQL acceptance pending.');
