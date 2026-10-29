<?php
declare(strict_types=1);

// Isolated public-data/controller fixtures: never bootstrap or connect to an agency database.
namespace App\Core {
    final class HttpException extends \RuntimeException { public function __construct(public int $status, string $message) { parent::__construct($message); } }
    final class Auth { public static bool $allowed=true; public static function requirePermission(string $permission):void { if(!self::$allowed)throw new HttpException(403,'Denied'); } }
    final class ModuleRegistry {
        public static bool $active=true; public static bool $available=true;
        public static function requireActive(string $id):void { if(!self::$active)throw new HttpException(404,'Disabled'); }
        public static function available():array { return self::$available?['hazmat'=>[]]:[]; }
    }
    final class Request { public static function input(string $name,mixed $default=null):mixed { return $_GET[$name]??$default; } }
    final class HubSearch { public static function search(...$args):array { return []; } public static function available(...$args):bool { return false; } }
    final class ErrorHandler { public static function log(\Throwable $e,string $channel='app'):void {} }
    final class View {
        public static array $last=[];
        public static function renderModule(string $module,string $view,array $data=[],string $layout='app'):void { self::$last=compact('module','view','data','layout'); }
        public static function e(mixed $value):string { return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
    }
    final class Url { public static function to(string $path):string { return str_starts_with($path,'public/')?'file:///'.str_replace('\\','/',ROOT_PATH.'/'.$path):'/hub/'.$path; } }
    final class Config { public static function get(string $name,mixed $default=null):mixed { return $name==='app.name'?'Synthetic HazMat fixture':$default; } }
    final class AgencyPreview { public static function active():bool { return false; } }
}
namespace {
    define('ROOT_PATH',dirname(__DIR__,2));
    require ROOT_PATH.'/modules/hazmat/src/RegulatoryCatalog.php';
    require ROOT_PATH.'/modules/hazmat/src/Controller.php';
    require ROOT_PATH.'/app/Core/ReportBranding.php';
    use Modules\Hazmat\RegulatoryCatalog;
    use App\Core\{Auth,ModuleRegistry,View,HttpException};
    $checks=0;
    function check(bool $value,string $message):void { global $checks; $checks++;if(!$value)throw new \RuntimeException($message); }
    function status(callable $action,int $expected):void { try{$action();throw new \RuntimeException('Expected denial.');}catch(HttpException $e){check($e->status===$expected,'Wrong denial status.');} }
    $json=new RegulatoryCatalog(null,false);$sql=new RegulatoryCatalog();
    check($json->metadata()['count']===1934,'Wrong source count.');
    if(in_array('sqlite',PDO::getAvailableDrivers(),true))check($sql->metadata()['backend']==='Read-only SQLite','SQLite was not exercised.');
    $queries=['chlorine','CHLORINE','7782-50-5','lead','zinc','71751-41-2','DTXSID8023892','N270','100','500/10000','unlikely-not-a-real-chemical','!!','%','_','% OR 1=1 --','chlorine gas','  zinc  '];
    foreach($queries as $query)check($json->search($query)===$sql->search($query),'SQLite/JSON mismatch: '.$query);
    check(count($json->search('7782-50-5'))===1,'Chlorine CAS lookup failed.');
    check(!$json->search("' OR 1=1 --"),'SQL-like input broadened lookup.');
    check(!$json->search('%')&&!$json->search('_'),'Wildcard input broadened lookup.');
    check(!$json->find('oldedition00-11')&&!$json->find('../../config/app.php'),'Unknown edition/path accepted.');
    $record=$json->search('7782-50-5')[0];
    check($json->find($record['id'])===$record,'Pinned row lookup differs.');
    $copy=$json->export($record);$hash=$copy['copy_sha256'];unset($copy['copy_sha256']);
    check(hash('sha256',json_encode($copy,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR))===$hash,'Export content hash differs.');
    check($copy['notes']===$json->metadata()['notes'],'Export lost code notes.');
    $changed=$record;$changed['fields']['cercla_rq']='changed';
    try{$json->export($changed);throw new RuntimeException('Altered reference exported.');}catch(InvalidArgumentException){check(true,'Altered reference rejected.');}
    if(in_array('sqlite',PDO::getAvailableDrivers(),true)){
        $pdo=(new ReflectionProperty(RegulatoryCatalog::class,'sqlite'))->getValue($sql);
        try{$pdo->exec("INSERT INTO catalog_meta VALUES ('test','no')");throw new RuntimeException('Catalog accepted writes.');}catch(PDOException){check(true,'Read-only rejection');}
    }
    $fixture=sys_get_temp_dir().'/opshub-hazmat-'.bin2hex(random_bytes(6));mkdir($fixture);
    try{
        foreach(['manifest.json','epa-list-of-lists.json'] as $name)copy(ROOT_PATH.'/modules/hazmat/data/'.$name,$fixture.'/'.$name);
        check((new RegulatoryCatalog($fixture))->search('chlorine')===$json->search('chlorine'),'Missing SQLite fallback differs.');
        file_put_contents($fixture.'/epa-list-of-lists.sqlite','corrupt');
        check((new RegulatoryCatalog($fixture))->metadata()['backend']==='Read-only JSON fallback','Corrupt SQLite did not fall back.');
        file_put_contents($fixture.'/epa-list-of-lists.json','corrupt');
        try{new RegulatoryCatalog($fixture);throw new LogicException('Corrupt JSON accepted.');}catch(RuntimeException $e){check(!$e instanceof LogicException,'Corrupt JSON accepted.');}
    }finally{foreach(glob($fixture.'/*') as $file)unlink($file);rmdir($fixture);}
    $controller=new Modules\Hazmat\Controller();
    $methods=['index','epa','regulatory','regulatoryPrint','regulatoryDownload','manage'];
    $_GET=['id'=>$record['id'],'q'=>'chlorine'];
    foreach($methods as $method){Auth::$allowed=false;status(fn()=>$controller->$method(),403);Auth::$allowed=true;ModuleRegistry::$active=false;status(fn()=>$controller->$method(),404);ModuleRegistry::$active=true;ModuleRegistry::$available=false;status(fn()=>$controller->$method(),403);ModuleRegistry::$available=true;}
    foreach(['regulatory','regulatoryPrint','regulatoryDownload'] as $method){$_GET=['id'=>['bad']];status(fn()=>$controller->$method(),404);$_GET=['id'=>'aaaaaaaaaaaa-11'];status(fn()=>$controller->$method(),404);}
    $_GET=['id'=>$record['id'],'q'=>'chlorine'];$controller->index();check(count(View::$last['data']['regulatoryResults'])>0,'Index omitted catalog results.');
    $controller->regulatory();check(View::$last['view']==='regulatory','Detail did not render.');
    $controller->regulatoryPrint();check(View::$last['layout']==='print','Print uses wrong layout.');
    ob_start();$controller->regulatoryDownload();$download=json_decode(ob_get_clean(),true,32,JSON_THROW_ON_ERROR);check($download['record']===$record,'Download differs from reference.');
    $controller->manage();check(View::$last['data']['metadata']['count']===1934,'Administration missing catalog status.');
    $_GET=[];$controller->epa();check(View::$last['data']['query']===''&&View::$last['data']['listing']['total']===1934,'EPA entry did not start with a blank search and all entries.');
    $ids=[];for($page=1;$page<=39;$page++){$slice=$json->browse('', $page);check($slice===$sql->browse('', $page),'Reader browse mismatch.');array_push($ids,...array_column($slice['rows'],'id'));}
    check(count($ids)===1934&&count(array_unique($ids))===1934,'Pagination lost or duplicated catalog rows.');
    check($json->browse('',999999)['page']===39&&count($json->browse('',39)['rows'])===34,'Last page bounds differ.');
    check($json->browse('7782-50-5')['total']===1&&$json->browse('7782-50-5')['rows'][0]['id']===$record['id'],'EPA CAS filter did not select the exact source row.');
    check(!$json->browse('%%')['rows'],'EPA filter treated literal characters as wildcards.');
    foreach([['q'=>['bad']],['page'=>'0'],['page'=>'1 OR 1=1'],['q'=>'x'],['q'=>"\xff"]] as $bad){$_GET=$bad;status(fn()=>$controller->epa(),422);}
    $output=ROOT_PATH.'/outputs/hazmat-catalog-checks';if(!is_dir($output))mkdir($output,0750,true);
    $metadata=$json->metadata();ob_start();require ROOT_PATH.'/modules/hazmat/Views/regulatory.php';$content=ob_get_clean();
    check(str_contains($content,'Blank in source'),'Blank source cells not identified.');
    check(str_contains($content,'Workbook codes and notes'),'Rendered reference lost notes.');
    $data=[];ob_start();require ROOT_PATH.'/app/Views/layouts/print.php';$html=ob_get_clean();file_put_contents($output.'/reference.html',$html);
    $query='chlorine';$results=[];$number='';$reportUrl=null;$pubchemRequested=false;$pubchemResults=[];$pubchemError='';$regulatoryResults=$json->search($query);$regulatoryMeta=$metadata;$regulatoryUnavailable=false;
    ob_start();require ROOT_PATH.'/modules/hazmat/Views/index.php';$content=ob_get_clean();
    check(!str_contains($content,'Manage NIOSH'),'Operational page contains admin controls.');
    file_put_contents($output.'/search.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css').'"></head><body><main class="container py-3">'.$content.'</main></body></html>');
    $unavailable=false;ob_start();require ROOT_PATH.'/modules/hazmat/Views/manage.php';$content=ob_get_clean();
    check(str_contains($content,'1934')&&str_contains($content,'April 2025'),'Administration status did not render.');
    file_put_contents($output.'/manage.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css').'"></head><body><main class="container py-3">'.$content.'</main></body></html>');
    foreach(['first'=>['q'=>'','page'=>'1'],'last'=>['q'=>'','page'=>'39'],'filtered'=>['q'=>'chlorine'],'empty'=>['q'=>'unlikely-not-a-chemical']] as $name=>$request){$_GET=$request;$controller->epa();$values=View::$last['data'];$content=(static function(array $values):string{extract($values);ob_start();require ROOT_PATH.'/modules/hazmat/Views/epa-list.php';return ob_get_clean();})($values);file_put_contents($output.'/epa-'.$name.'.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css').'"></head><body><main class="container py-3">'.$content.'</main></body></html>');}
    $record['fields']['name']='<script>unexpected()</script>';ob_start();require ROOT_PATH.'/modules/hazmat/Views/regulatory.php';$escaped=ob_get_clean();
    check(!str_contains($escaped,'<script>unexpected()')&&str_contains($escaped,'&lt;script&gt;unexpected()'),'Reference name was not escaped.');
    echo "HazMat catalog: $checks checks passed; isolated public-data fixtures only.\n";
}
