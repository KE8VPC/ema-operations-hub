<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{AgencyAutomation,AgencyWorkspace,Auth,Config,Database,HttpException,Session,SessionRegistry};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only');
Session::start();$pdo=Database::connection();App\Core\ModuleRegistry::boot();$pdo->beginTransaction();$n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
try{
 Session::put('user_id',1);SessionRegistry::register(1);Auth::refresh();
 $ids=[];$suffix=bin2hex(random_bytes(4));foreach(['A','B'] as $label){$pdo->prepare("INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(?,?,'other',1,NOW(),NOW())")->execute(['Automation '.$label,'auto-'.$suffix.'-'.$label]);$ids[]=(int)$pdo->lastInsertId();}[$a,$b]=$ids;
 $check(AgencyAutomation::ready(),'Migration available');
 foreach(array_keys(AgencyAutomation::ITEMS) as $key){$check(AgencyAutomation::allows($key,$a),'Existing behavior enabled by default');$pdo->prepare('INSERT INTO agency_automation_preferences(organization_id,automation_key,is_enabled,updated_at) VALUES(?,?,0,NOW())')->execute([$a,$key]);}AgencyAutomation::reset();
 foreach(array_keys(AgencyAutomation::ITEMS) as $key){$check(!AgencyAutomation::allows($key,$a)&&AgencyAutomation::allows($key,$b)&&AgencyAutomation::allows($key,0),'Agency pause does not affect other agencies or site-owned tasks');}
 $pdo->exec('UPDATE river_gauge_stations SET is_enabled=0');
 foreach([$a,$b] as $org)$pdo->prepare('INSERT INTO river_gauge_stations(organization_id,name,usgs_id,reference_description,is_enabled,created_at) VALUES(?,?,?,?,?,NOW())')->execute([$org,'Automatic fixture','invalid-fixture','Test',1]);
 $q=$pdo->query('SELECT organization_id FROM river_gauge_stations s WHERE is_enabled=1 AND '.AgencyAutomation::sql('river','s.organization_id'));$check(array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN))===[$b],'Paused stations filtered before batch limit');
 $pdo->prepare('UPDATE river_gauge_stations SET is_enabled=0 WHERE organization_id=?')->execute([$b]);$result=(new Modules\RiverGauges\Poller())->poll();$check($result['scanned']===0&&$result['errors']===0,'Paused USGS station makes no provider call and no failure');
 AgencyWorkspace::switchTo($a,true);$_GET=['organization_id'=>$b];$controller=new App\Controllers\AgencyAutomationController();$agency=(new ReflectionMethod($controller,'agency'))->invoke($controller);$check((int)$agency['id']===$a,'Request cannot redirect controls to another agency');
 ob_start();$controller->index();$html=ob_get_clean();$check(str_contains($html,'Automation A')&&str_contains($html,'Paused by this agency')&&!str_contains($html,'Automation B'),'Page renders only current agency');
 $_POST=['automation_key'=>'river','is_enabled'=>'1','_csrf'=>'invalid'];try{$controller->save();throw new RuntimeException('CSRF accepted');}catch(HttpException $e){$check($e->status===419,'Saving requires valid session form token');}
 AgencyWorkspace::switchTo(0);try{(new ReflectionMethod($controller,'agency'))->invoke($controller);throw new RuntimeException('Platform wrote agency preferences');}catch(HttpException $e){$check($e->status===403,'Platform must explicitly enter agency workspace');}
 try{AgencyAutomation::sql('river','s.organization_id OR 1=1');throw new RuntimeException('Unsafe identifier accepted');}catch(LogicException){$check(true,'Unsafe filter rejected');}
 $check(isset(App\Core\ConfigurationBackup::schema()['agency_automation_preferences']),'Preferences included in portable configuration');
 $pdo->prepare('UPDATE agency_automation_preferences SET is_enabled=1 WHERE organization_id=?')->execute([$a]);AgencyAutomation::reset();$check(AgencyAutomation::allows('river',$a),'Re-enable restores automatic work');
}finally{$pdo->rollBack();AgencyAutomation::reset();}
echo "$n agency automation checks passed; no provider request or email sent.\n";
