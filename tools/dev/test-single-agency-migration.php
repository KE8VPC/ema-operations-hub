<?php
declare(strict_types=1);
// DDL/seed semantics with an explicit SQLite dialect adapter, not MySQL acceptance.
$root=dirname(__DIR__,2);$sql=file_get_contents($root.'/database/migrations/113_single_agency_participation.sql');
$adapt=static function(string $text):string{
    $text=str_replace(['INSERT IGNORE','BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY','BIGINT UNSIGNED','TINYINT(1)','UNIQUE KEY uq_incident_participating_agency','UNIQUE KEY uq_prepared_agency_link'],['INSERT OR IGNORE','INTEGER PRIMARY KEY AUTOINCREMENT','INTEGER','INTEGER','UNIQUE','UNIQUE'],$text);
    $text=preg_replace('/^\s*KEY idx_[^\n]+,\s*$/m','',$text);
    $text=str_replace('ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci','',$text);
    return str_replace('ON DUPLICATE KEY UPDATE','ON CONFLICT(setting_key) DO UPDATE SET',$text);
};
$n=0;$check=static function(bool $ok,string $message)use(&$n):void{if(!$ok)throw new RuntimeException($message);$n++;};
foreach(['fresh','one','ambiguous','explicit','legacy_default','malformed_default'] as $case){
    $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$pdo->sqliteCreateFunction('NOW',fn()=>'2026-10-26 15:00:00');$pdo->sqliteCreateFunction('regexp',fn($pattern,$value)=>preg_match('/'.$pattern.'/',(string)$value));$pdo->exec('PRAGMA foreign_keys=ON');
    $pdo->exec("CREATE TABLE app_settings(setting_key TEXT PRIMARY KEY,setting_value TEXT,updated_by INT,updated_at TEXT);INSERT INTO app_settings VALUES('installation.mode','multi_agency',NULL,NULL);
        CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INT);CREATE TABLE incidents(id INTEGER PRIMARY KEY,organization_id INT);
        CREATE TABLE incident_shares(incident_id INT,organization_id INT);");
    if($case!=='fresh')$pdo->exec("INSERT INTO organizations VALUES(7,'Original owner',1);INSERT INTO incidents VALUES(42,7)");
    if(in_array($case,['ambiguous','explicit','legacy_default','malformed_default'],true))$pdo->exec("INSERT INTO organizations VALUES(9,'Other legacy tenant',1);INSERT INTO incidents VALUES(43,9);INSERT INTO incident_shares VALUES(42,9)");
    if($case==='explicit')$pdo->exec("INSERT INTO app_settings VALUES('installation.agency_id','9',NULL,NULL)");
    if($case==='legacy_default')$pdo->exec("INSERT INTO app_settings VALUES('administration.default_agency_id','7',NULL,NULL)");
    if($case==='malformed_default')$pdo->exec("INSERT INTO app_settings VALUES('administration.default_agency_id','7-not-an-id',NULL,NULL)");
    $before=$pdo->query('SELECT id,organization_id FROM incidents ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);$shares=$pdo->query('SELECT * FROM incident_shares')->fetchAll(PDO::FETCH_ASSOC);
    $pdo->exec($adapt($sql));$pdo->exec($adapt($sql));
    $check($pdo->query("SELECT setting_value FROM app_settings WHERE setting_key='installation.mode'")->fetchColumn()==='single_agency','Single agency recorded '.$case);
    $owner=$pdo->query("SELECT setting_value FROM app_settings WHERE setting_key='installation.agency_id'")->fetchColumn();$expected=match($case){'one','legacy_default'=>'7','explicit'=>'9',default=>false};
    $check($owner===$expected,'Only unambiguous identity selected '.$case);
    $check($before===$pdo->query('SELECT id,organization_id FROM incidents ORDER BY id')->fetchAll(PDO::FETCH_ASSOC),'Existing owners and identifiers preserved '.$case);
    $check($shares===$pdo->query('SELECT * FROM incident_shares')->fetchAll(PDO::FETCH_ASSOC),'Old share evidence preserved '.$case);
    $check((int)$pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name IN ('participating_agencies','incident_participating_agencies')")->fetchColumn()===2,'Participation tables available '.$case);
    $pdo->exec($adapt(file_get_contents($root.'/modules/agency-sharing/migrations/001_prepared_links.sql')));
    $check((int)$pdo->query('SELECT COUNT(*) FROM agency_peer_links')->fetchColumn()===0,'Optional link storage has no seeded peers '.$case);
}
echo "$n additive migration/retry checks passed (SQLite dialect adapter; native MySQL execution not verified).\n";
