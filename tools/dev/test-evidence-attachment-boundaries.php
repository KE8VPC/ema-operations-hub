<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static bool $site=false,$allowed=true;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function user():array{return ['id'=>7,'organization_id'=>1];}}
 final class AgencyScope {public static bool $collaborate=true,$restricted=false;public static function ownsOrganization(int $id,string $cap='update'):bool{return Auth::$site||$id===1;}public static function canManageEoc(int $id):bool{return self::ownsOrganization($id);}public static function canViewRestricted(int $id):bool{return self::$restricted;}public static function incidentCan(int $id,string $cap):bool{return $id===12&&($cap==='view'||self::$collaborate);}}
 final class ModuleRegistry {public static function requireActive(string $id):void{}}
 final class AgencyModules {public static function allows(string $id,int $org):bool{return true;}}
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Audit {public static function log(...$args):void{}}
 final class SitrepDetails {public static function decode(?string $json):array{return json_decode($json??'{}',true)??[];}}
}
namespace {
 use App\Core\{Auth,AgencyScope,Database,HttpException,UtilityEvidence,WeatherEvidence};
 $root=dirname(__DIR__,2);foreach(['HttpException','UtilityEvidence','WeatherEvidence'] as $class)require $root.'/app/Core/'.$class.'.php';
 class FixturePdo extends \Pdo\Sqlite {public function prepare(string $sql,array $options=[]):PDOStatement|false{return parent::prepare(str_replace([' FOR UPDATE','INSERT IGNORE'],['','INSERT OR IGNORE'],$sql),$options);}}
 $pdo=new FixturePdo('sqlite::memory:');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);$pdo->createFunction('NOW',static fn()=>'2026-10-17 12:00:00',0);Database::$pdo=$pdo;
 foreach(['incidents','eoc_activations','situation_reports'] as $table){$pdo->exec("CREATE TABLE $table(id INTEGER,organization_id INT,is_restricted INT,voided_at TEXT,workflow_status TEXT,reporting_details_json TEXT,revision_number INT,updated_by INT,updated_at TEXT);INSERT INTO $table VALUES(12,1,0,NULL,'draft','{}',1,NULL,NULL),(22,2,0,NULL,'draft','{}',1,NULL,NULL)");}
 $pdo->exec('CREATE TABLE situation_report_revisions(situation_report_id INT,revision_number INT,snapshot_json TEXT,snapshot_sha256 TEXT,change_reason TEXT,changed_by INT,created_at TEXT)');
 foreach(['utility','weather'] as $prefix){
  $pdo->exec("CREATE TABLE {$prefix}_snapshots(id INTEGER,organization_id INT,title TEXT,source_kind TEXT,source_id INT,is_restricted INT,captured_at TEXT,snapshot_json TEXT,snapshot_sha256 TEXT);CREATE TABLE {$prefix}_snapshot_links(snapshot_id INT,target_type TEXT,target_id INT,attached_by INT,attached_at TEXT,UNIQUE(snapshot_id,target_type,target_id))");
  $q=$pdo->prepare("INSERT INTO {$prefix}_snapshots VALUES(?,?,'Fixture',?,NULL,?,'2026-10-17',?,?)");
  foreach([[1,1,0],[2,2,0],[3,1,1],[4,1,0]] as [$id,$org,$restricted]){$json='{"facts":{"Level":"4 ft"}}';$q->execute([$id,$org,$prefix,$restricted,$json,$id===4?str_repeat('0',64):hash('sha256',$json)]);}
 }
 $checks=0;$check=static function(bool $ok)use(&$checks):void{if(!$ok)throw new RuntimeException('Boundary assertion failed');$checks++;};
 $deny=static function(callable $fn,int $status)use($check,$pdo):void{try{$fn();}catch(HttpException $e){$check($e->status===$status);$check(!$pdo->inTransaction());return;}throw new RuntimeException('Unexpected evidence access');};
 foreach([UtilityEvidence::class=>'utility',WeatherEvidence::class=>'weather'] as $class=>$prefix){
  AgencyScope::$restricted=false;
  $class::attach(1,'incident',12);$check((int)$pdo->query("SELECT COUNT(*) FROM {$prefix}_snapshot_links")->fetchColumn()===1);
  $class::detach(1,'incident',12);$check((int)$pdo->query("SELECT COUNT(*) FROM {$prefix}_snapshot_links")->fetchColumn()===0);
  $deny(fn()=>$class::attach(2,'incident',12),404);
  Auth::$site=true;$deny(fn()=>$class::attach(2,'incident',12),422);Auth::$site=false;
  $deny(fn()=>$class::attach(3,'incident',12),404);AgencyScope::$restricted=true;$deny(fn()=>$class::attach(3,'incident',12),422);
  $pdo->exec('UPDATE incidents SET is_restricted=1 WHERE id=12');$class::attach(3,'incident',12);$check((int)$pdo->query("SELECT COUNT(*) FROM {$prefix}_snapshot_links")->fetchColumn()===1);$class::detach(3,'incident',12);$check((int)$pdo->query("SELECT COUNT(*) FROM {$prefix}_snapshot_links")->fetchColumn()===0);$pdo->exec('UPDATE incidents SET is_restricted=0');
  $deny(fn()=>$class::attach(4,'incident',12),409);
  AgencyScope::$collaborate=false;$deny(fn()=>$class::attach(1,'incident',12),404);$deny(fn()=>$class::detach(1,'incident',12),404);AgencyScope::$collaborate=true;
  $pdo->exec("UPDATE incidents SET voided_at='2026-10-17' WHERE id=12");$deny(fn()=>$class::attach(1,'incident',12),404);$pdo->exec('UPDATE incidents SET voided_at=NULL');
  $deny(fn()=>$class::attach(1,'eoc',22),404);
  $class::attach(1,'eoc',12);$check((int)$pdo->query("SELECT COUNT(*) FROM {$prefix}_snapshot_links")->fetchColumn()===1);$class::detach(1,'eoc',12);$check((int)$pdo->query("SELECT COUNT(*) FROM {$prefix}_snapshot_links")->fetchColumn()===0);
  $pdo->exec("UPDATE situation_reports SET workflow_status='approved' WHERE id=12");$deny(fn()=>$class::attach(1,'sitrep',12),409);$deny(fn()=>$class::detach(1,'sitrep',12),409);
  $pdo->exec("UPDATE situation_reports SET workflow_status='draft' WHERE id=12");$class::attach(1,'sitrep',12);$details=json_decode($pdo->query('SELECT reporting_details_json FROM situation_reports WHERE id=12')->fetchColumn(),true);$check(count($details[$prefix.'_snapshots'])===1);
  $class::detach(1,'sitrep',12);$details=json_decode($pdo->query('SELECT reporting_details_json FROM situation_reports WHERE id=12')->fetchColumn(),true);$check($details[$prefix.'_snapshots']===[]);
  Auth::$allowed=false;$deny(fn()=>$class::attach(1,'incident',12),403);Auth::$allowed=true;
  $check((int)$pdo->query("SELECT COUNT(*) FROM {$prefix}_snapshot_links")->fetchColumn()===0);
 }
 $check((int)$pdo->query('SELECT COUNT(*) FROM situation_report_revisions')->fetchColumn()===4);
 echo "$checks evidence attachment boundary checks passed (actual services/SQL; identity and module adapters).\n";
}
