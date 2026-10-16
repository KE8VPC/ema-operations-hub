<?php
declare(strict_types=1);
// Real SQL predicates on SQLite; archive generation/encryption are separate integration checks.
require dirname(__DIR__,2).'/app/Core/BackupVault.php';
use App\Core\BackupVault;
$pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$pdo->exec("CREATE TABLE organizations(id INTEGER PRIMARY KEY);INSERT INTO organizations VALUES(1),(2);
CREATE TABLE incidents(id INTEGER PRIMARY KEY,organization_id INTEGER);INSERT INTO incidents VALUES(10,1),(20,2);
CREATE TABLE reports(id INTEGER PRIMARY KEY,organization_id INTEGER,incident_id INTEGER);INSERT INTO reports VALUES(1,1,10),(2,2,20),(3,1,20),(4,1,NULL);
CREATE TABLE evidence(id INTEGER PRIMARY KEY,report_id INTEGER,incident_id INTEGER);INSERT INTO evidence VALUES(1,1,10),(2,2,20),(3,1,20),(4,1,NULL),(5,NULL,10),(6,NULL,NULL);
CREATE TABLE users(id INTEGER PRIMARY KEY,organization_id INTEGER);INSERT INTO users VALUES(1,1),(2,2);
CREATE TABLE app_sessions(session_id TEXT,user_id INTEGER);INSERT INTO app_sessions VALUES('session-never-export',1);
CREATE TABLE unknown_global(id INTEGER,note TEXT);INSERT INTO unknown_global VALUES(1,'private global data');
CREATE TABLE email_tokens(id INTEGER,organization_id INTEGER);INSERT INTO email_tokens VALUES(1,1);");
$tables=[];foreach(['organizations','incidents','reports','evidence','users','app_sessions','unknown_global','email_tokens'] as $table)$tables[$table]=array_column($pdo->query('PRAGMA table_info('.$table.')')->fetchAll(PDO::FETCH_ASSOC),'name');
$foreign=[];foreach([['reports','incident_id','incidents','id'],['evidence','report_id','reports','id'],['evidence','incident_id','incidents','id'],['app_sessions','user_id','users','id']] as [$table,$column,$parent,$key])$foreign[]=['TABLE_NAME'=>$table,'COLUMN_NAME'=>$column,'REFERENCED_TABLE_NAME'=>$parent,'REFERENCED_COLUMN_NAME'=>$key];
$checks=0;function check(bool $ok,string $label):void{global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
foreach([1=>['incidents'=>[10],'reports'=>[1,4],'evidence'=>[1,4,5]],2=>['incidents'=>[20],'reports'=>[2],'evidence'=>[2]]] as $agency=>$expected){
 $predicates=BackupVault::agencyPredicates($tables,$foreign,$agency);
 foreach($expected as $table=>$ids){$actual=array_map('intval',$pdo->query('SELECT x.id FROM '.$table.' x WHERE '.$predicates[$table].' ORDER BY x.id')->fetchAll(PDO::FETCH_COLUMN));check($actual===$ids,'Agency '.$agency.' isolated '.$table);}
 foreach(['app_sessions','unknown_global','email_tokens'] as $table)check(!isset($predicates[$table]),'Sensitive/global table excluded: '.$table);
 $actual=array_map('intval',$pdo->query('SELECT x.id FROM organizations x WHERE '.$predicates['organizations'])->fetchAll(PDO::FETCH_COLUMN));check($actual===[$agency],'Only owning organization exported');
}
echo "$checks backup scope SQL checks passed: agency ownership, conflicting parents, nullable links, orphan evidence, sessions and global tables.\n";
