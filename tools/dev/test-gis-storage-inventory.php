<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/operational-map/src/GisStorageInventory.php';
use Modules\OperationalMap\GisStorageInventory;
$p=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$fixtureSchema='ema_gis_acceptance_'.bin2hex(random_bytes(6));$p->exec('CREATE DATABASE `'.$fixtureSchema.'`');$p->exec('USE `'.$fixtureSchema.'`');
try{
$p->exec('CREATE TEMPORARY TABLE gis_snapshot_sources(id INT PRIMARY KEY,display_name VARCHAR(30),active_run_id INT,previous_run_id INT)');
$p->exec('CREATE TEMPORARY TABLE gis_snapshot_runs(id INT PRIMARY KEY,source_id INT,state VARCHAR(25),stored_bytes INT,created_at DATETIME,completed_at DATETIME)');
$p->exec('CREATE TEMPORARY TABLE gis_snapshot_features(run_id INT,object_id INT)');
$p->exec('CREATE TEMPORARY TABLE gis_snapshot_feature_label_overrides(run_id INT,object_id INT)');
$p->exec("INSERT INTO gis_snapshot_sources VALUES(1,'Test layer',1,2)");
foreach([1=>'approved',2=>'approved',3=>'cancelled',4=>'cancelled',5=>'review',6=>'approved',7=>'features'] as $id=>$state)$p->prepare('INSERT INTO gis_snapshot_runs VALUES(?,1,?,100,NOW(),NULL)')->execute([$id,$state]);
$p->exec('INSERT INTO gis_snapshot_features VALUES(1,1),(1,2),(3,1)');$p->exec('INSERT INTO gis_snapshot_feature_label_overrides VALUES(4,1)');
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Inventory check failed');$n++;}
$r=GisStorageInventory::read($p);check(count($r['runs'])===7&&$r['stored_bytes']===700&&$r['feature_count']===3);check($r['candidate_bytes']===100);
$by=array_column($r['runs'],null,'id');check($by[1]['status']==='Active map snapshot'&&!$by[1]['candidate']);check($by[2]['status']==='Rollback snapshot'&&!$by[2]['candidate']);check($by[3]['candidate']);check(!$by[4]['candidate']&&!$by[5]['candidate']&&!$by[6]['candidate']&&!$by[7]['candidate']);
$p->beginTransaction();GisStorageInventory::assertCandidate($p,3);$p->rollBack();check(true);
foreach([1,2,4,5,6,7,999] as $id){$blocked=false;$p->beginTransaction();try{GisStorageInventory::assertCandidate($p,$id);}catch(RuntimeException){$blocked=true;}finally{$p->rollBack();}check($blocked);}
$p->exec('UPDATE gis_snapshot_sources SET active_run_id=3');$blocked=false;$p->beginTransaction();try{GisStorageInventory::assertCandidate($p,3);}catch(RuntimeException){$blocked=true;}finally{$p->rollBack();}check($blocked);
check((int)$p->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn()===7);echo "$n GIS inventory and stale cleanup checks passed; temporary tables only.\n";

}finally{$p->exec('DROP DATABASE `'.$fixtureSchema.'`');}
