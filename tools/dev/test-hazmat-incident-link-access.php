<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static bool $allowed=true;public static function requirePermission(string $permission):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function user():array{return ['id'=>7];}}
 final class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'Expired');}}
 final class AgencyScope {public static string $access='view';public static bool $restricted=false;public static function incidentCan(int $id,string $level):bool{return (['view'=>1,'participate'=>2,'collaborate'=>3,'manager'=>4][self::$access]??0)>=(['view'=>1,'collaborate'=>3][$level]??99);}public static function canViewRestricted(int $id):bool{return self::$restricted;}}
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Audit {public static function log(...$args):void{}}
 final class Session {public static function flash(...$args):void{}}
 final class Redirect extends \RuntimeException {}
 final class Url {public static function redirect(string $url):never{throw new Redirect($url);}}
}
namespace {
 use App\Core\{Auth,Csrf,AgencyScope,Database,HttpException,Redirect};
 $root=dirname(__DIR__,2);foreach(['app/Core/HttpException.php','app/Core/Request.php','modules/emergency-response-guidebook/src/Controllers/ErgController.php','modules/safety-references/src/Controllers/SafetyReferenceController.php'] as $f)require $root.'/'.$f;
 class FixturePdo extends \Pdo\Sqlite {
  public function prepare(string $sql,array $options=[]):PDOStatement|false {
   if(str_contains($sql,'ON DUPLICATE KEY UPDATE'))$sql=preg_replace('/ON DUPLICATE KEY UPDATE.*/','ON CONFLICT DO NOTHING',$sql);
   return parent::prepare($sql,$options);
  }
 }
 $pdo=new FixturePdo('sqlite::memory:');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);$pdo->createFunction('NOW',static fn()=>'2026-10-17 12:00:00',0);Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE incidents(id INT,organization_id INT,is_restricted INT,voided_at TEXT);INSERT INTO incidents VALUES(12,1,0,NULL);
 CREATE TABLE erg_editions(id INT,title TEXT,source_status TEXT,is_enabled INT);INSERT INTO erg_editions VALUES(1,'Fixture','current',1);
 CREATE TABLE erg_materials(id INT,edition_id INT,material_name TEXT,un_na_number TEXT,guide_number INT,is_enabled INT);INSERT INTO erg_materials VALUES(1,1,'Fixture','0000',1,1);
 CREATE TABLE erg_incident_links(material_id INT,incident_id INT,edition_label TEXT,guide_number INT,material_snapshot TEXT,un_na_snapshot TEXT,operational_notes TEXT,linked_by INT,linked_at TEXT,UNIQUE(material_id,incident_id));
 CREATE TABLE safety_reference_catalogs(id INT,is_enabled INT);INSERT INTO safety_reference_catalogs VALUES(1,1);
 CREATE TABLE safety_references(id INT,catalog_id INT,is_enabled INT,source_status TEXT);INSERT INTO safety_references VALUES(1,1,1,'current');
 CREATE TABLE safety_reference_incidents(safety_reference_id INT,incident_id INT,linked_by INT,link_note TEXT,linked_at TEXT,UNIQUE(safety_reference_id,incident_id));");
 $checks=0;$check=static function(bool $ok)use(&$checks):void{if(!$ok)throw new RuntimeException('Boundary assertion failed');$checks++;};
 $deny=static function(callable $fn,int $status)use($check):void{try{$fn();}catch(HttpException $e){$check($e->status===$status);return;}throw new RuntimeException('Mutation unexpectedly accepted');};
 $_GET=[];$_POST=['incident_id'=>12,'material_id'=>1,'reference_id'=>1,'operational_notes'=>'Fixture','link_note'=>'Fixture'];
 foreach([[new Modules\EmergencyResponseGuidebook\Controllers\ErgController(),'erg_incident_links','requireIncident'],[new Modules\SafetyReferences\Controllers\SafetyReferenceController(),'safety_reference_incidents','requireVisibleIncident']] as [$controller,$table,$helper]){
  foreach(['view','participate'] as $level){AgencyScope::$access=$level;(new ReflectionMethod($controller,$helper))->invoke($controller,12);$check(true);foreach(['link','unlink'] as $method)$deny([$controller,$method],403);$check((int)$pdo->query('SELECT COUNT(*) FROM '.$table)->fetchColumn()===0);}
  foreach(['collaborate','manager'] as $level){AgencyScope::$access=$level;foreach(['link'=>1,'unlink'=>0] as $method=>$expected){try{$controller->$method();}catch(Redirect){}$check((int)$pdo->query('SELECT COUNT(*) FROM '.$table)->fetchColumn()===$expected);}}
  Auth::$allowed=false;foreach(['link','unlink'] as $method)$deny([$controller,$method],403);Auth::$allowed=true;
  Csrf::$valid=false;foreach(['link','unlink'] as $method)$deny([$controller,$method],419);Csrf::$valid=true;
  $pdo->exec('UPDATE incidents SET is_restricted=1');foreach(['link','unlink'] as $method)$deny([$controller,$method],404);$pdo->exec('UPDATE incidents SET is_restricted=0');
 }
 echo "$checks HazMat incident-link access checks passed (real controllers/SQL; identity and CSRF adapters).\n";
}
