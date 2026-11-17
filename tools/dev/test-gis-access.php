<?php
declare(strict_types=1);
namespace App\Core {
 class ModuleRegistry {public static bool $active=true;public static function available():array{return [];}public static function enabled():array{return [];}public static function requireActive(string $id):void{if(!self::$active)throw new HttpException(409,'Disabled');}}
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
 class Auth {public static bool $admin=false;public static bool $allowed=false;public static function isSystemAdmin():bool{return self::$admin;}public static function requirePermission(string $slug):void{if(!self::$allowed)throw new HttpException(403,'Denied');}}
 class Csrf {public static bool $valid=false;public static function verify():void{if(!self::$valid)throw new HttpException(419,'CSRF');}public static function field():string{return '<input name="csrf" value="fixture">';}}
 class Request {public static function input(string $key):?string{return null;}}
 class Url {public static function to(string $path):string{return '/fixture/'.$path;}}
 class View {public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}}
}
namespace {
 $root=dirname(__DIR__,2);
 require $root.'/modules/operational-map/src/GisCatalog.php';
 require $root.'/modules/operational-map/src/Controllers/GisController.php';
 $controller=new \Modules\OperationalMap\Controllers\GisController();$count=0;
 function check(bool $ok,string $name):void{global $count;if(!$ok)throw new \RuntimeException($name);++$count;}
 function denied(callable $call,int $status):void{try{$call();}catch(\App\Core\HttpException $e){check($e->status===$status,'Expected access status');return;}throw new \RuntimeException('Guard did not deny');}
 foreach(['index','action','download','backup','review','reviewData'] as $method)denied(fn()=>$controller->$method(),403);
 \App\Core\ModuleRegistry::$active=false;denied(fn()=>$controller->index(),409);\App\Core\ModuleRegistry::$active=true;
 \App\Core\Auth::$admin=true;
 foreach(['index','action','download','backup','review','reviewData'] as $method)denied(fn()=>$controller->$method(),403);
 \App\Core\Auth::$allowed=true;denied(fn()=>$controller->action(),419);
 \App\Core\Csrf::$valid=true;denied(fn()=>$controller->action(),422);
 \App\Core\Auth::$admin=false;$nav=require $root.'/modules/operational-map/navigation.php';
 check(count($nav)===1&&$nav[0]['label']==='Maps','GIS navigation hidden from agency users');
 \App\Core\Auth::$admin=true;$nav=require $root.'/modules/operational-map/navigation.php';check(count($nav)===3,'System Administrator navigation present');
 $discovery=[];$discoveryUrl='';$discoveryError=null;$batchSize=250;
 $sources=[['id'=>1,'catalog_key'=>'roads','display_name'=>'Roads','service_url'=>'https://gis.example.org/arcgis/rest/services/Test/MapServer/0','rights_note'=>'<script>alert(1)</script>','schedule'=>'manual','enabled'=>0,'next_due_at'=>null,'active_run_id'=>10,'previous_run_id'=>null]];
 $base=['source_id'=>1,'catalog_key'=>'roads','display_name'=>'Roads','service_url'=>'https://gis.example.org/arcgis/rest/services/Test/MapServer/0','ids_json'=>'[]','cursor_position'=>0,'stored_bytes'=>0,'attempts'=>0,'created_at'=>'2026-09-19 12:00:00','completed_at'=>'2026-09-19 12:01:00','next_attempt_at'=>null,'last_error'=>null,'changes'=>null,'bounds_remaining'=>0,'active_run_id'=>10,'previous_run_id'=>null];
 $runs=[array_merge($base,['id'=>10,'state'=>'approved']),array_merge($base,['id'=>9,'state'=>'cancelled'])];
 $storageInventory=['stored_bytes'=>0,'feature_count'=>0,'candidate_bytes'=>0,'runs'=>[]];
 ob_start();require $root.'/modules/operational-map/Views/gis.php';$html=ob_get_clean();
 check(!str_contains($html,'<script>alert(1)</script>')&&str_contains($html,'&lt;script&gt;'),'Permission reference escaped');
 check(str_contains($html,'/fixture/admin/operational-map/gis'),'Configurable base path retained');
 check(substr_count($html,'name="csrf"')===substr_count($html,'method="post"'),'Every rendered action has CSRF field');
 check(substr_count($html,'Delete obsolete snapshot')===1,'Only one unprotected snapshot exposes one cleanup label and button');
 check(str_contains($html,'Delete this protected snapshot')&&str_contains($html,'name="delete_confirmation"'),'Protected snapshot deletion requires its dedicated confirmation form');
 check(str_contains($html,'Save backup for a fresh install'),'Completed snapshot offers backup download');
 echo "$count access and rendering checks passed. No live authentication or browser test performed.\n";
}
