<?php
 declare(strict_types=1);
 namespace App\Core {
 class Auth {public static bool $admin=false;public static bool $incidents=true;public static function isSystemAdmin():bool{return self::$admin;}public static function user():array{return ['id'=>10,'organization_id'=>1];}public static function can(string $permission):bool{return $permission==='incidents.view'&&self::$incidents;}}
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 }
 namespace {
 require __DIR__.'/../../app/Core/AgencyScope.php';require __DIR__.'/../../plugins/pager-audio/src/AudioAccess.php';
 use App\Core\{Auth,Database};use Plugins\PagerAudio\AudioAccess;
 $pdo=new \Pdo\Sqlite('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);Database::$pdo=$pdo;$pdo->createFunction('NOW',fn()=>'2026-10-06 12:00:00');
 $pdo->exec("CREATE TABLE organizations(id INTEGER,is_active INTEGER);CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER,can_view_incidents INTEGER);CREATE TABLE incidents(id INTEGER,organization_id INTEGER,is_restricted INTEGER);CREATE TABLE incident_shares(incident_id INTEGER,organization_id INTEGER,revoked_at TEXT,expires_at TEXT);CREATE TABLE pager_audio_files(id INTEGER,organization_id INTEGER,incident_id INTEGER);
 INSERT INTO organizations VALUES(1,1),(2,1);INSERT INTO user_organizations VALUES(10,1,1,1);
 INSERT INTO incidents VALUES(100,2,0),(101,2,1),(102,2,0),(103,2,0);
 INSERT INTO incident_shares VALUES(100,1,NULL,NULL),(101,1,NULL,NULL),(103,1,NULL,'2026-10-05 12:00:00');
 INSERT INTO pager_audio_files VALUES(1,1,NULL),(2,2,100),(3,2,101),(4,2,NULL),(5,2,102),(6,2,103);");
 function ids(bool $playback):array{global $pdo;[$sql,$args]=$playback?AudioAccess::playbackSql():AudioAccess::sql();$q=$pdo->prepare('SELECT p.id FROM pager_audio_files p WHERE '.$sql.' ORDER BY p.id');$q->execute($args);return array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN));}
 function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);}
 check(ids(false)===[1],'Standalone queue remains owner scoped');check(ids(true)===[1,2],'Shared linked audio plays; restricted, unlinked, unrelated and expired denied');
 $pdo->exec("UPDATE incident_shares SET revoked_at='2026-10-06 11:00:00' WHERE incident_id=100");check(ids(true)===[1],'Revoked incident share immediately denies playback');
 $pdo->exec('UPDATE incident_shares SET revoked_at=NULL WHERE incident_id=100;UPDATE user_organizations SET is_active=0');check(ids(true)===[],'Inactive membership denied');
 $pdo->exec('UPDATE user_organizations SET is_active=1');Auth::$incidents=false;check(ids(true)===[1],'Incident permission required for shared playback');Auth::$admin=true;check(count(ids(true))===6,'Site administrator access preserved');
 echo "Shared pager playback, revocation, restriction and owner-management scope checks passed.\n";
 }
