<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Csrf,Database,HttpException,ModuleMigrator,ModuleRegistry,Session};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable database only');
$pdo=Database::connection();$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);$wasEnabled=(int)$pdo->query("SELECT is_enabled FROM modules WHERE module_id='epcr'")->fetchColumn();ModuleMigrator::apply(ModuleRegistry::get('epcr'),1);ModuleRegistry::activate('epcr',1);ModuleRegistry::boot();$count=0;$id=0;
$check=static function(bool $ok)use(&$count):void{if(!$ok)throw new RuntimeException('Check '.($count+1).' failed');$count++;};
$mode=$argv[2]??'read';$run='TEST EPCR '.bin2hex(random_bytes(5));
if($mode!=='create'){$pdo->prepare("INSERT INTO epcr_drafts(organization_id,run_number,unit_name,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,1,1,NOW(),NOW())")->execute([$admin['organization_id'],$run,'UNIT <test>']);$id=(int)$pdo->lastInsertId();}
$cleanup=static function()use($pdo,$run,$wasEnabled):void{$pdo->prepare('DELETE FROM epcr_drafts WHERE run_number=?')->execute([$run]);$pdo->prepare("UPDATE modules SET is_enabled=? WHERE module_id='epcr'")->execute([$wasEnabled]);};
if($mode!=='read'){
 register_shutdown_function(static function()use($pdo,$run,$mode,$cleanup):void{$q=$pdo->prepare('SELECT * FROM epcr_drafts WHERE run_number=?');$q->execute([$run]);$row=$q->fetch();$ok=$mode==='delete'?!$row:($row&&$row['unit_name']==='Medic 1'&&$row['response_started_at']==='2020-01-01 12:00:00'&&($mode!=='edit'||(int)$row['revision']===2));$cleanup();if(!$ok){fwrite(STDERR,'Actual controller '.$mode.' failed');exit(1);}echo 'Actual ePCR controller '.$mode.' and stored-state check passed.\n';});
 Session::put('_csrf','fixture');$_POST=['_csrf'=>'fixture','id'=>$id,'organization_id'=>$admin['organization_id'],'run_number'=>$run,'unit_name'=>'Medic 1','response_started_at'=>'2020-01-01T12:00','response_ended_at'=>'2020-01-01T13:00','disposition'=>'transported','external_reference'=>'REF-TEST','revision'=>1,'confirmation'=>'DELETE'];$controller=new Modules\Epcr\Controllers\DraftController();if($mode==='delete')$controller->delete();else $controller->save();exit;
}
try{
 $controller=new Modules\Epcr\Controllers\DraftController();$_GET=['id'=>$id];ob_start();$controller->show();$html=ob_get_clean();$check(str_contains($html,'UNIT &lt;test&gt;')&&!str_contains($html,'UNIT <test>'));$check(str_contains($html,'Draft - not submitted'));$check(str_contains($html,'Edit draft'));
 $_GET=['q'=>$run];ob_start();$controller->index();$html=ob_get_clean();$check(str_contains($html,$run));$_GET=['id'=>$id];ob_start();$controller->edit();$html=ob_get_clean();$check(str_contains($html,'name="revision"'));$check(str_contains($html,'Existing patient-care system report number'));
 Session::put('_csrf','fixture');$input=['_csrf'=>'fixture','id'=>$id,'revision'=>1,'run_number'=>$run,'unit_name'=>'Unit 1','disposition'=>'transported'];
 foreach([['unit_name'=>''],['disposition'=>'invalid'],['response_started_at'=>'bad'],['response_started_at'=>'2020-01-01T13:00','response_ended_at'=>'2020-01-01T12:00']] as $invalid){$_POST=array_replace($input,$invalid);try{$controller->save();$check(false);}catch(HttpException $e){$check($e->status===422);}}
 $_POST=array_replace($input,['revision'=>0]);try{$controller->save();$check(false);}catch(HttpException $e){$check($e->status===409);}
 $_POST=['_csrf'=>'fixture','id'=>$id,'revision'=>1,'confirmation'=>'wrong'];try{$controller->delete();$check(false);}catch(HttpException $e){$check($e->status===422);}
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,['id'=>999999999,'organization_id'=>999999999,'name'=>'Unrelated']);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,['epcr.view'=>true,'epcr.manage'=>true]);$_POST=[];$_GET=['id'=>$id];try{$controller->show();$check(false);}catch(HttpException $e){$check($e->status===404);}try{$controller->edit();$check(false);}catch(HttpException $e){$check($e->status===404);}
 $_GET=[];ob_start();$controller->index();$html=ob_get_clean();$check(!str_contains($html,$run));(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,[]);try{$controller->create();$check(false);}catch(HttpException $e){$check($e->status===403);}
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);ModuleRegistry::deactivate('epcr',1,'Fixture');try{new Modules\Epcr\Controllers\DraftController();$check(false);}catch(HttpException $e){$check($e->status===409);}
 ob_start();require ROOT_PATH.'/app/Views/future-module-cards.php';$home=ob_get_clean();$check(trim($home)==='');echo "$count ePCR scope, views, validation, conflicts, permissions, disabled-module and Home-card checks passed.\n";
}finally{$cleanup();}
