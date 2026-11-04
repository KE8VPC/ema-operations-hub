<?php
declare(strict_types=1);
namespace App\Core {
    final class Auth {public static bool $allowed=true;public static function requirePermission(string $permission):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function isSystemAdmin():bool{return true;}}
    final class ModuleRegistry {public static bool $active=true;public static function requireActive(string $id):void{if(!self::$active)throw new HttpException(409,'Disabled');}}
    final class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{return true;}}
    final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    final class SingleAgencyMode {public static function enabled():bool{return true;}public static function organizationId():int{return 1;}}
    final class AgencyScope {public static bool $owns=true;public static function ownsOrganization(int $org):bool{return self::$owns;}}
    final class AgencyModules {public static bool $allows=true;public static function allows(string $module,int $org):bool{return self::$allows;}}
    final class Csrf {public static function verify():void{if(($_POST['_csrf']??'')!=='fixture')throw new HttpException(419,'CSRF');}}
    final class Session {public static array $data=[];public static function get(string $key,mixed $default=null):mixed{return self::$data[$key]??$default;}public static function put(string $key,mixed $value):void{self::$data[$key]=$value;}}
}
namespace {
    if(PHP_SAPI!=='cli')exit(2);$root=dirname(__DIR__,2);
    require $root.'/app/Core/HttpException.php';require $root.'/app/Core/Request.php';
    foreach(['Client','PostalLocation','Controller'] as $name)require $root.'/modules/wind-conditions/src/'.$name.'.php';
    use Modules\WindConditions\{PostalLocation,Controller};use App\Core\{Auth,AgencyScope,AgencyModules,Database,HttpException,ModuleRegistry,Session};
    $checks=0;$check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
    $denied=static function(callable $call,?int $status=null)use($check):void{try{$call();throw new LogicException('Operation was accepted');}catch(RuntimeException $error){$check(!$error instanceof LogicException&&($status===null||$error instanceof HttpException&&$error->status===$status),'Expected rejection');}};
    $check(PostalLocation::zip(' 00501 ')==='00501','Leading zeros retained');
    foreach(['4589','458950','45895-0001','../45895','4589A','https://example.org',45895,null,[]] as $zip)$denied(static fn()=>PostalLocation::zip($zip),422);
    $data=['country abbreviation'=>'US','post code'=>'45895','places'=>[['place name'=>'Wapakoneta','state abbreviation'=>'OH','latitude'=>'40.57','longitude'=>'-84.19']]];
    $places=PostalLocation::places($data,'45895');$check($places[0]['label']==='Wapakoneta, OH 45895'&&$places[0]['latitude']===40.57,'Provider place parsed as approximate numeric location');
    $multiple=$data;$multiple['places'][]=$data['places'][0];$check(count(PostalLocation::places($multiple,'45895'))===2,'All places retained for selection');
    foreach(['country','zip','missing','large','lat','lon','name','state'] as $case){$bad=$data;switch($case){case 'country':$bad['country abbreviation']='CA';break;case 'zip':$bad['post code']='99999';break;case 'missing':$bad['places']=[];break;case 'large':$bad['places']=array_fill(0,31,$bad['places'][0]);break;case 'lat':$bad['places'][0]['latitude']='91';break;case 'lon':unset($bad['places'][0]['longitude']);break;case 'name':$bad['places'][0]['place name']="bad\nlabel";break;case 'state':$bad['places'][0]['state abbreviation']='Ohio';break;}$denied(static fn()=>PostalLocation::places($bad,'45895'));}
    $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);Database::$pdo=$pdo;$pdo->exec('CREATE TABLE organizations(id INT,is_active INT);INSERT INTO organizations VALUES(1,1)');
    $controller=new Controller();$_POST=['_csrf'=>'fixture','zip'=>'45895','organization_id'=>999];
    Auth::$allowed=false;$denied(static fn()=>$controller->postalLookup(),403);Auth::$allowed=true;
    $_POST['_csrf']='bad';$denied(static fn()=>$controller->postalLookup(),419);$_POST['_csrf']='fixture';
    AgencyScope::$owns=false;$denied(static fn()=>$controller->postalLookup(),403);AgencyScope::$owns=true;
    AgencyModules::$allows=false;$denied(static fn()=>$controller->postalLookup(),403);AgencyModules::$allows=true;
    $_POST['zip']='bad';$denied(static fn()=>$controller->postalLookup(),422);$_POST['zip']='45895';
    // A throttled lookup does not call the external provider or mutate saved settings.
    Session::$data['wind_zip_lookup_at']=time();ob_start();$controller->postalLookup();$response=json_decode(ob_get_clean(),true,16,JSON_THROW_ON_ERROR);$check(http_response_code()===429&&isset($response['error']),'Repeated lookup throttled');
    $check((int)$pdo->query('SELECT COUNT(*) FROM organizations')->fetchColumn()===1,'Lookup leaves stored agency data intact');
    ModuleRegistry::$active=false;$denied(static fn()=>new Controller(),409);
    $routes=require $root.'/modules/wind-conditions/routes.php';$matches=array_values(array_filter($routes,static fn($route)=>$route[1]==='/agency-admin/weather/wind-monitoring/zip'));$check(count($matches)===1&&$matches[0][0]==='POST'&&$matches[0][4]==='wind.manage','Lookup is permission-gated POST only');
    echo "PASS $checks ZIP parsing, provider-response validation, real-controller permission/CSRF/agency/module rejection and throttle checks. No provider calls or hosted writes.\n";
}
