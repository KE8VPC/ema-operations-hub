<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,HttpException,ModuleRegistry,Scheduler};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable database only');
$pdo=Database::connection();$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);
$original=$pdo->query("SELECT module_id,is_enabled FROM modules WHERE module_id IN ('weather-alerts','river-gauges')")->fetchAll(PDO::FETCH_KEY_PAIR);
$count=0;$check=static function(bool $ok)use(&$count):void{if(!$ok)throw new RuntimeException('Check '.($count+1).' failed');$count++;};
$render=static function(array $permissions):DOMXPath{(new ReflectionProperty(Auth::class,'user'))->setValue(null,['id'=>999999999,'name'=>'Fixture','organization_id'=>999999999]);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,array_fill_keys($permissions,true));$content='';ob_start();require ROOT_PATH.'/app/Views/layouts/app.php';$html=ob_get_clean();$dom=new DOMDocument();libxml_use_internal_errors(true);$dom->loadHTML($html);libxml_clear_errors();return new DOMXPath($dom);};
try{
 ModuleRegistry::activate('weather-alerts',1);ModuleRegistry::activate('river-gauges',1);ModuleRegistry::boot();
 $check(ModuleRegistry::get('weather-alerts')['name']==='Weather');$check(Scheduler::pauseReason('river_gauge_poll')===null);
 $xp=$render(['weather_alerts.view','river_gauges.view']);foreach(['Alerts','CoCoRaHS','River Gauges'] as $label){$check($xp->query("//nav[@aria-label='Primary navigation']//a[normalize-space(.)='$label']")->length===1);$check($xp->query("//a[normalize-space(.)='$label']/ancestor::li[contains(@class,'dropdown')]/a[normalize-space(.)='Weather']")->length===1);}
 $xp=$render(['weather_alerts.view']);$check($xp->query("//nav[@aria-label='Primary navigation']//a[normalize-space(.)='River Gauges']")->length===0);
 $xp=$render([]);$check($xp->query("//nav[@aria-label='Primary navigation']//a[normalize-space(.)='CoCoRaHS' or normalize-space(.)='Weather']")->length===0);
 $render(['weather_alerts.view']);ob_start();(new Modules\WeatherAlerts\Controllers\CoCoRaHSController())->index();$html=ob_get_clean();$check(str_contains($html,'Planned integration')&&str_contains($html,'not importing CoCoRaHS'));
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);try{ModuleRegistry::deactivate('weather-alerts',1,'Fixture');$check(false);}catch(HttpException $e){$check($e->status===409);}
 $pdo->exec("UPDATE modules SET is_enabled=0 WHERE module_id='weather-alerts'");(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);
 $check(!isset(ModuleRegistry::enabled()['river-gauges']));$check(Scheduler::pauseReason('river_gauge_poll')!==null);$check(Scheduler::run('river_gauge_poll','manual',1)['status']==='skipped');
 try{new Modules\RiverGauges\Controllers\GaugeController();$check(false);}catch(HttpException $e){$check($e->status===409);}
 try{new Modules\WeatherAlerts\Controllers\CoCoRaHSController();$check(false);}catch(HttpException $e){$check($e->status===409);}
 $xp=$render(['weather_alerts.view','river_gauges.view']);$check($xp->query("//nav[@aria-label='Primary navigation']//a[normalize-space(.)='CoCoRaHS' or normalize-space(.)='River Gauges' or normalize-space(.)='Weather']")->length===0);
 echo "$count Weather grouping, placeholder, permissions, dependency and disabled-job checks passed.\n";
}finally{foreach(['weather-alerts','river-gauges'] as $id){if(array_key_exists($id,$original))$pdo->prepare('UPDATE modules SET is_enabled=? WHERE module_id=?')->execute([$original[$id],$id]);else $pdo->prepare('DELETE FROM modules WHERE module_id=?')->execute([$id]);}}
