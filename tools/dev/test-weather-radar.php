<?php
declare(strict_types=1);
namespace App\Core {
    class HttpException extends \RuntimeException {public function __construct($status,$message=""){parent::__construct(is_string($status)?$status:$message);}}
    class WeatherPreferences {
        public static array $saved=[];
        public static function settings($org,$section):array{return self::$saved;}
        public static function save($org,$section,$data,$user):void{if($org!==7||$section!=='radar')throw new \RuntimeException('Wrong agency');self::$saved=$data;}
    }
    class Auth {
        public static bool $allow=true;
        public static function requirePermission($p):void{if(!self::$allow)throw new HttpException('Denied');}
        public static function realUser():array{return ['id'=>8];}
        public static function can($p):bool{return true;}
    }
    class AgencyModules {public static bool $allow=true;public static function requireForUser($m):void{if(!self::$allow)throw new HttpException('Disabled');}public static function allows($m,$o):bool{return self::$allow;}}
    class AgencyWorkspace {public static bool $allow=true;public static function canManage($o):bool{return self::$allow;}}
    class SingleAgencyMode {public static int $org=7;public static function organizationId():int{return self::$org;}public static function requireOrganization($o):void{if($o!==7)throw new HttpException('Wrong agency');}}
    class ModuleRegistry {public static bool $allow=true;public static function requireActive($m):void{if(!self::$allow)throw new HttpException('Inactive');}public static function available():array{return ['weather'=>[]];}}
    class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException('CSRF');}public static function field():string{return '<input type="hidden" name="csrf" value="fixture">';}}
    class Request {public static array $values=[];public static function input($k,$d=null){return self::$values[$k]??$d;}public static function path():string{return '/weather/radar';}}
    class Url {public static function to($p):string{return '/hub/'.$p;}public static function redirect($p):void{}}
    class Session {public static function flash($a,$b):void{}}
    class Audit {public static array $events=[];public static function log(...$a):void{self::$events[]=$a;}}
    class View {public static array $data=[];public static function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}public static function renderModule($m,$v,$data=[]):void{self::$data=$data;}}
}
namespace {
    if(PHP_SAPI!=='cli')throw new RuntimeException('CLI only');
    define('ROOT_PATH',dirname(__DIR__,2));
    require ROOT_PATH.'/modules/weather/src/RadarSources.php';
    require ROOT_PATH.'/modules/weather/src/Controllers/RadarController.php';
    use Modules\Weather\{RadarSources};
    use Modules\Weather\Controllers\RadarController;
    use App\Core\{Auth,AgencyModules,AgencyWorkspace,SingleAgencyMode,ModuleRegistry,Csrf,Request,View,WeatherPreferences};
    $checks=0;
    function check($ok,$label):void{global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
    function rejected(callable $fn):bool{try{$fn();return false;}catch(App\Core\HttpException){return true;}}
    $sources=[['label'=>'NWS Radar','url'=>'https://radar.weather.gov/','mode'=>'iframe'],['label'=>'Other provider','url'=>'https://radar.provider.org/image.png','mode'=>'image'],['label'=>'Website only','url'=>'https://radar.provider.org/','mode'=>'link']];
    if(isset($argv[1])){
        $sources=isset($argv[3])&&$argv[3]==='empty'?[]:$sources;$radarSelection=(int)($argv[2]??0);
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body><main class="p-3">';
        require ROOT_PATH.'/modules/weather/Views/'.($argv[1]==='admin'?'radar-settings':'radar').'.php';
        echo '</main></body></html>';exit;
    }
    check(RadarSources::forOrganization(7)===RadarSources::defaults(),'Initial default');
    check(RadarSources::validate($sources)===$sources,'Provider modes');
    check(RadarSources::validate([['label'=>'','url'=>'','mode'=>'iframe']])===[],'Empty rows');
    foreach(['http://radar.weather.gov/','javascript:alert(1)','https://user:password@radar.weather.gov/','https://127.0.0.1/','https://[::1]/','https://server.local/','https://localhost/','https://radar.weather.gov:8443/','https://radar.weather.gov/\\evil','https://radar.weather.gov/ bad'] as $url){$bad=$sources[0];$bad['url']=$url;check(rejected(fn()=>RadarSources::validate([$bad])),'Reject unsafe URL '.$url);}
    check(rejected(fn()=>RadarSources::validate(array_fill(0,11,$sources[0]))),'Source limit');
    check(rejected(fn()=>RadarSources::validate([['label'=>[],'url'=>'','mode'=>'iframe']])),'Malformed input');
    $controller=new RadarController();
    Request::$values=['organization_id'=>'999'];$controller->index();check(count(View::$data['sources'])===1,'Ignores injected agency');
    WeatherPreferences::$saved=['sources'=>$sources];Request::$values=['source'=>'99'];$controller->index();check(View::$data['radarSelection']===0,'Out of range selection');
    Request::$values=['source'=>'1'];$controller->index();check(View::$data['radarSelection']===1,'Source selection');
    foreach(['auth','module','agency','manager','scope','csrf'] as $case){
        Auth::$allow=$case!=='auth';ModuleRegistry::$allow=$case!=='module';AgencyModules::$allow=$case!=='agency';AgencyWorkspace::$allow=$case!=='manager';SingleAgencyMode::$org=$case==='scope'?99:7;Csrf::$valid=$case!=='csrf';
        Request::$values=['sources'=>$sources];check(rejected(fn()=>(new RadarController())->save()),'Save boundary '.$case);
    }
    Auth::$allow=ModuleRegistry::$allow=AgencyModules::$allow=AgencyWorkspace::$allow=Csrf::$valid=true;SingleAgencyMode::$org=7;
    Request::$values=['sources'=>$sources];$controller->save();check(WeatherPreferences::$saved['sources']===$sources,'Save sources');check(count(App\Core\Audit::$events)===1,'Audit event');
    Request::$values=['sources'=>[]];$controller->save();check(RadarSources::forOrganization(7)===[],'Explicit empty configuration stays empty');
    echo "PASS $checks radar validation and controller checks (isolated services; no hosted database).\n";
}
