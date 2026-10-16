<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static bool $view=true;public static bool $incidents=true;public static function can(string $p):bool{return $p==='river_gauges.view'?self::$view:($p==='incidents.view'&&self::$incidents);}}
 final class ModuleRegistry {public static function requireActive(string $id):void{}}
 final class AgencyScope {
  public static bool $linked=true;public static bool $restricted=false;
  public static function ownsOrganization(int $id,string $mode):bool{return $id===1;}
  public static function incidentCan(int $id,string $mode):bool{return self::$linked;}
  public static function restrictionSql(string $alias):array{return [self::$restricted?'1=1':"$alias.is_restricted=0",[]];}
  public static function canViewRestricted(int $id):bool{return self::$restricted;}
 }
}
namespace {
 use App\Core\{AgencyScope,Auth,Database,HttpException};
 use Modules\RiverGauges\Snapshots;
 $root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/modules/river-gauges/src/Snapshots.php';
 $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec('CREATE TABLE incidents(id INTEGER PRIMARY KEY,is_restricted INT,voided_at TEXT);INSERT INTO incidents VALUES(10,0,NULL),(11,1,NULL),(12,0,\'2026-10-16\');CREATE TABLE river_gauge_snapshots(id INTEGER PRIMARY KEY,organization_id INT,incident_id INT,is_restricted INT,snapshot_json TEXT,snapshot_sha256 TEXT)');
 $insert=$pdo->prepare('INSERT INTO river_gauge_snapshots VALUES(?,?,?,?,?,?)');
 foreach([[1,1,null,0],[2,2,null,0],[3,2,10,0],[4,1,11,0],[5,1,12,0],[6,1,999,0],[7,1,null,1]] as $row)$insert->execute([...$row,'{"value":4}',hash('sha256','{"value":4}')]);
 $n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
 $deny=static function(int $id,int $status=404)use($check):void{try{Snapshots::find($id);throw new RuntimeException('Snapshot unexpectedly readable');}catch(HttpException $e){$check($e->status===$status,'Expected snapshot rejection');}};
 $check(Snapshots::find(1)['data']['value']===4,'Owned snapshot readable');$deny(2);
 $check(Snapshots::find(3)['organization_id']===2,'Explicit accessible incident permits linked evidence');
 AgencyScope::$linked=false;$deny(3);AgencyScope::$linked=true;
 Auth::$incidents=false;$deny(3);Auth::$incidents=true;
 foreach([4,5,6,7,999] as $id)$deny($id);
 AgencyScope::$restricted=true;$check(Snapshots::find(4)['is_restricted']===1,'Current incident restriction propagated');$check(Snapshots::find(7)['is_restricted']===1,'Captured restriction retained');AgencyScope::$restricted=false;
 Auth::$view=false;$deny(1);$deny(3);Auth::$view=true;
 $pdo->exec("UPDATE river_gauge_snapshots SET snapshot_json='{}' WHERE id=1");$deny(1,409);
 echo "$n river snapshot read-boundary checks passed (real helper and SQLite; identity/agency permission adapters; no provider).\n";
}
