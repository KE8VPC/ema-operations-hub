<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,ModuleRegistry,HttpException};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only');
$pdo=Database::connection();$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);$count=0;
$check=static function(bool $ok)use(&$count){if(!$ok)throw new RuntimeException('Check '.($count+1).' failed');$count++;};
$cards=static function():string{ob_start();require ROOT_PATH.'/app/Views/future-module-cards.php';return ob_get_clean();};
$jobs=(int)$pdo->query('SELECT COUNT(*) FROM scheduled_jobs')->fetchColumn();
try{
 foreach(['river-gauges','epcr'] as $id){$module=ModuleRegistry::get($id);$check($module&&!$module['enabled']);$check(App\Core\ModuleMigrator::pending($module)===[]);}
 $check(!str_contains($cards(),'Planned'));$check(!isset(ModuleRegistry::routes()['GET /river-gauges']));
 ModuleRegistry::activate('river-gauges',1);ModuleRegistry::activate('epcr',1);ModuleRegistry::boot();$html=$cards();$check(str_contains($html,'River Gauge Data')&&str_contains($html,'ePCR'));$check(str_contains($html,'No live gauge data yet')&&str_contains($html,'Patient entry is not available'));
 $check(isset(ModuleRegistry::routes()['GET /river-gauges'])&&isset(ModuleRegistry::routes()['GET /epcr']));$check((int)$pdo->query('SELECT COUNT(*) FROM scheduled_jobs')->fetchColumn()===$jobs);
 ob_start();(new Modules\Epcr\Controllers\InfoController())->index();$info=ob_get_clean();$check(str_contains($info,'Planned feature - information only.')&&!str_contains($info,'name="patient'));
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,['id'=>999999999,'name'=>'Permission fixture']);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,['river_gauges.view'=>true]);$html=$cards();$check(str_contains($html,'River Gauge Data')&&!str_contains($html,'>ePCR<'));
 try{(new Modules\Epcr\Controllers\InfoController())->index();$check(false);}catch(HttpException $e){$check($e->status===403);}
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);ModuleRegistry::deactivate('river-gauges',1,'fixture cleanup');ModuleRegistry::deactivate('epcr',1,'fixture cleanup');$check(!str_contains($cards(),'Planned'));try{(new Modules\RiverGauges\Controllers\InfoController())->index();$check(false);}catch(HttpException $e){$check($e->status===409);}
 echo "$count placeholder module discovery, activation, permission and display checks passed. No provider requests.\n";
}finally{foreach(['river-gauges','epcr'] as $id)$pdo->prepare('DELETE FROM modules WHERE module_id=?')->execute([$id]);foreach(['river_gauges.view','epcr.view'] as $permission){$q=$pdo->prepare('DELETE rp FROM role_permissions rp JOIN permissions p ON p.id=rp.permission_id WHERE p.slug=?');$q->execute([$permission]);$pdo->prepare('DELETE FROM permissions WHERE slug=?')->execute([$permission]);}}
