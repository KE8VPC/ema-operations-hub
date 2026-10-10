<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,HttpException,CapabilityRemoval};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable database only');
$pdo=Database::connection();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$pdo->query('SELECT * FROM users WHERE id=1')->fetch());$ids=[];$fixtureOrg=0;$checks=0;$tag=bin2hex(random_bytes(5));
$assert=static function(bool $ok)use(&$checks){if(!$ok)throw new RuntimeException('Check '.($checks+1).' failed');$checks++;};
$reject=static function(callable $f)use($assert){try{$f();}catch(HttpException){$assert(true);return;}$assert(false);};
try{
 foreach(['old','new','inactive','unused'] as $name){$pdo->prepare('INSERT INTO organization_capabilities(name,slug,is_active) VALUES(?,?,?)')->execute([$name.$tag,$name.$tag,$name==='inactive'?0:1]);$ids[]=(int)$pdo->lastInsertId();}
 [$old,$new,$inactive,$unused]=$ids;
 $pdo->prepare("INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(?,?,'other',1,NOW(),NOW())")->execute(['Capability test '.$tag,'capability-test-'.$tag]);$fixtureOrg=(int)$pdo->lastInsertId();
 $orgs=$pdo->query('SELECT id FROM organizations ORDER BY id LIMIT 2')->fetchAll(PDO::FETCH_COLUMN);if(count($orgs)<2)throw new RuntimeException('Need two local agencies');
 $pdo->prepare('INSERT INTO organization_capability_assignments VALUES(?,?,?,1,NOW())')->execute([$orgs[0],$old,1]);
 $pdo->prepare('INSERT INTO organization_capability_assignments VALUES(?,?,?,1,NOW())')->execute([$orgs[0],$new,0]);
 $pdo->prepare('INSERT INTO organization_capability_assignments VALUES(?,?,?,1,NOW())')->execute([$orgs[1],$old,0]);
 $assert(count(CapabilityRemoval::preview($old)['assignments'])===2);
 $reject(fn()=>CapabilityRemoval::remove($old,$new,'NO','reason'));$reject(fn()=>CapabilityRemoval::remove($old,$new,'DELETE',''));$reject(fn()=>CapabilityRemoval::remove($old,0,'DELETE','reason'));$reject(fn()=>CapabilityRemoval::remove($old,$inactive,'DELETE','reason'));$reject(fn()=>CapabilityRemoval::remove($old,$old,'DELETE','reason'));
 $pdo->exec('CREATE TABLE capability_recovery_fixture(id INT PRIMARY KEY,capability_id BIGINT UNSIGNED,FOREIGN KEY(capability_id) REFERENCES organization_capabilities(id))');
 $reject(fn()=>CapabilityRemoval::remove($old,$new,'DELETE','reason'));$assert((int)$pdo->query('SELECT COUNT(*) FROM organization_capability_assignments WHERE capability_id='.$old)->fetchColumn()===2);$pdo->exec('DROP TABLE capability_recovery_fixture');
 $pdo->exec("CREATE TRIGGER capability_recovery_fail BEFORE DELETE ON organization_capabilities FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='fixture rollback'");
 try{CapabilityRemoval::remove($old,$new,'DELETE','reason');$assert(false);}catch(PDOException){$assert(true);}
 $pdo->exec('DROP TRIGGER capability_recovery_fail');$assert((int)$pdo->query('SELECT COUNT(*) FROM organization_capability_assignments WHERE capability_id='.$old)->fetchColumn()===2);$assert((int)$pdo->query('SELECT is_primary FROM organization_capability_assignments WHERE organization_id='.(int)$orgs[0].' AND capability_id='.$new)->fetchColumn()===0);
 CapabilityRemoval::remove($old,$new,'DELETE','correct mistaken capability');$assert(!CapabilityRemoval::preview($new)['unknown']);$assert((int)$pdo->query('SELECT COUNT(*) FROM organization_capabilities WHERE id='.$old)->fetchColumn()===0);$assert((int)$pdo->query('SELECT COUNT(*) FROM organization_capability_assignments WHERE capability_id='.$new)->fetchColumn()===2);$assert((int)$pdo->query('SELECT is_primary FROM organization_capability_assignments WHERE organization_id='.(int)$orgs[0].' AND capability_id='.$new)->fetchColumn()===1);
 CapabilityRemoval::remove($unused,0,'DELETE','unused setup entry');$assert((int)$pdo->query('SELECT COUNT(*) FROM organization_capabilities WHERE id='.$unused)->fetchColumn()===0);
 echo "Capability recovery: $checks database checks passed.\n";
}finally{if($pdo->inTransaction())$pdo->rollBack();$pdo->exec('DROP TRIGGER IF EXISTS capability_recovery_fail');$pdo->exec('DROP TABLE IF EXISTS capability_recovery_fixture');if($fixtureOrg)$pdo->exec('DELETE FROM organizations WHERE id='.$fixtureOrg);foreach($ids as $id){$pdo->exec('DELETE FROM organization_capability_assignments WHERE capability_id='.$id);$pdo->exec('DELETE FROM organization_capabilities WHERE id='.$id);}}
