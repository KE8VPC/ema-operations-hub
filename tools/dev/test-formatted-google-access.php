<?php
declare(strict_types=1);
namespace App\Core {
    class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    class Auth {public static array $permissions=['sitreps.print','sitreps.view'];public static bool $admin=false;public static function requirePermission($permission){if(!in_array($permission,self::$permissions,true))throw new HttpException(403,'Denied');}public static function isSystemAdmin(){return self::$admin;}public static function user(){return ['id'=>1,'organization_id'=>1];}}
    class Csrf {public static bool $valid=true;public static function verify(){if(!self::$valid)throw new HttpException(419,'CSRF');}}
    class SingleAgencyMode {public static function enabled(){return true;}}
    class AgencyScope {public static bool $owns=true,$restricted=false;public static function ownsOrganization(...$args){return self::$owns;}public static function canViewRestricted(...$args){return self::$restricted;}}
    class Request {public static function input($key,$default=null){return $key==='id'?1:$default;}}
    class Database {public static ?array $report=null;public static function connection(){return new class {public function prepare($sql){return new class {public function execute($args){}public function fetch(){return Database::$report;}};}};}}
    class GoogleExports {public static int $connections=0;public static function connection($id){self::$connections++;return null;}}
}
namespace {
    use App\Core\{Auth,Csrf,AgencyScope,Database,GoogleExports,HttpException};
    require dirname(__DIR__,2).'/modules/eoc-coordination/src/Controllers/SitrepController.php';$count=0;
    foreach(['no-print','no-view','csrf','missing','foreign','restricted','admin-foreign','owner-only','disconnected'] as $case){
        Auth::$permissions=['sitreps.print','sitreps.view'];Auth::$admin=false;Csrf::$valid=true;AgencyScope::$owns=true;AgencyScope::$restricted=false;Database::$report=['organization_id'=>1,'distribution_classification'=>'internal'];GoogleExports::$connections=0;
        if($case==='no-print')Auth::$permissions=['sitreps.view'];if($case==='no-view')Auth::$permissions=['sitreps.print'];if($case==='csrf')Csrf::$valid=false;if($case==='missing')Database::$report=null;
        if(in_array($case,['foreign','admin-foreign'],true)){Database::$report['organization_id']=2;AgencyScope::$owns=false;Auth::$admin=$case==='admin-foreign';}
        if($case==='restricted')Database::$report['distribution_classification']='restricted';if($case==='owner-only')Database::$report['organization_id']=2;
        try{(new \Modules\EocCoordination\Controllers\SitrepController())->exportGoogle();throw new RuntimeException('Export unexpectedly allowed: '.$case);}catch(HttpException $e){if(!in_array($e->status,[403,404,409,419],true))throw $e;$count++;}
        if(GoogleExports::$connections!==($case==='disconnected'?1:0))throw new RuntimeException('Google connection accessed before report authorization: '.$case);$count++;
    }
    $source=file_get_contents(dirname(__DIR__,2).'/modules/eoc-coordination/src/Controllers/SitrepController.php');
    $start=strpos($source,'public function exportGoogle');$end=strpos($source,'public function print', $start);$export=substr($source,$start,$end-$start);
    if(!str_contains($export,"'/Views/sitreps/report.php'")||str_contains($export,'linkedContext(')||!str_contains($export,'visibleIncidentReference'))throw new RuntimeException('Export must use scoped saved-report template, not live briefing');$count++;
    echo "PASS $count actual SITREP export permission/CSRF/ownership/restriction guards and saved-template checks. Scope/database services are synthetic; no Google request made.\n";
}
