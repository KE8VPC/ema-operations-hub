<?php
declare(strict_types=1);
namespace App\Core {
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
 foreach(['index','action','download'] as $method)denied(fn()=>$controller->$method(),403);
 \App\Core\Auth::$admin=true;
 foreach(['index','action','download'] as $method)denied(fn()=>$controller->$method(),403);
 \App\Core\Auth::$allowed=true;denied(fn()=>$controller->action(),419);
 \App\Core\Csrf::$valid=true;denied(fn()=>$controller->action(),422);
 \App\Core\Auth::$admin=false;$nav=require $root.'/modules/operational-map/navigation.php';
 check(count($nav)===1&&$nav[0]['label']==='Maps','GIS navigation hidden from agency users');
 \App\Core\Auth::$admin=true;$nav=require $root.'/modules/operational-map/navigation.php';check(count($nav)===2,'System Administrator navigation present');
 $sources=[['id'=>1,'catalog_key'=>'roads','rights_note'=>'<script>alert(1)</script>','schedule'=>'manual','enabled'=>0,'next_due_at'=>null,'active_run_id'=>10,'previous_run_id'=>null]];
 $base=['source_id'=>1,'catalog_key'=>'roads','ids_json'=>'[]','cursor_position'=>0,'stored_bytes'=>0,'attempts'=>0,'created_at'=>'2026-09-19 12:00:00','completed_at'=>'2026-09-19 12:01:00','next_attempt_at'=>null,'last_error'=>null,'changes'=>null,'bounds_remaining'=>0,'active_run_id'=>10,'previous_run_id'=>null];
 $runs=[array_merge($base,['id'=>10,'state'=>'approved']),array_merge($base,['id'=>9,'state'=>'cancelled'])];
 ob_start();require $root.'/modules/operational-map/Views/gis.php';$html=ob_get_clean();
 check(!str_contains($html,'<script>alert(1)</script>')&&str_contains($html,'&lt;script&gt;'),'Permission reference escaped');
 check(str_contains($html,'/fixture/admin/operational-map/gis'),'Configurable base path retained');
 check(substr_count($html,'name="csrf"')===substr_count($html,'<form '),'Every rendered action has CSRF field');
 check(substr_count($html,'Delete obsolete snapshot')===2,'Only one unprotected snapshot exposes one cleanup label and button');
 check(str_contains($html,'Protected active/rollback snapshot'),'Active snapshot cleanup is not offered');
 echo "$count access and rendering checks passed. No live authentication or browser test performed.\n";
}
