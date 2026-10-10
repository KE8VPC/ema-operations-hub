<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,HttpException,ModuleRegistry};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable database only');
$pdo=Database::connection();$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);
foreach(['epcr','neris-reporting','pager-audio'] as $id)ModuleRegistry::activate($id,1);ModuleRegistry::boot();$count=0;
$check=static function(bool $ok)use(&$count):void{if(!$ok)throw new RuntimeException('Check '.($count+1).' failed');$count++;};
$render=static function(array $permissions):DOMXPath{
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,['id'=>999999999,'name'=>'Fixture','organization_id'=>999999999]);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,array_fill_keys($permissions,true));$content='';ob_start();require ROOT_PATH.'/app/Views/layouts/app.php';$html=ob_get_clean();$dom=new DOMDocument();libxml_use_internal_errors(true);$dom->loadHTML($html);libxml_clear_errors();return new DOMXPath($dom);
};
$xpath=$render(['epcr.view','neris_reports.view','pager_audio.view']);
foreach(['ePCR','NERIS','Audio Intake'] as $label){$check($xpath->query("//nav[@aria-label='Primary navigation']//a[normalize-space(.)='$label']")->length===1);$check($xpath->query("//a[normalize-space(.)='$label']/ancestor::li[contains(@class,'dropdown')]/a[normalize-space(.)='Incidents']")->length===1);}
$xpath=$render([]);$check($xpath->query("//a[normalize-space(.)='ePCR' or normalize-space(.)='NERIS' or normalize-space(.)='Audio Intake' or normalize-space(.)='Incidents']")->length===0);
$xpath=$render(['epcr.view']);$check($xpath->query("//a[normalize-space(.)='ePCR']")->length===1);$check($xpath->query("//a[normalize-space(.)='NERIS' or normalize-space(.)='Audio Intake']")->length===0);
try{(new Modules\NerisReporting\Controllers\NerisListController())->index();$check(false);}catch(HttpException $e){$check($e->status===403);}
$render(['neris_reports.view']);ob_start();(new Modules\NerisReporting\Controllers\NerisListController())->index();$html=ob_get_clean();$check(str_contains($html,'No accessible incidents match this search.'));
(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);ModuleRegistry::deactivate('epcr',1,'Fixture');ModuleRegistry::deactivate('neris-reporting',1,'Fixture');$xpath=$render(['epcr.view','neris_reports.view']);$check($xpath->query("//nav[@aria-label='Primary navigation']//a[normalize-space(.)='ePCR' or normalize-space(.)='NERIS']")->length===0);
echo "$count module-aware navigation and NERIS access checks passed.\n";
