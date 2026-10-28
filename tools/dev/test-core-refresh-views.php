<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,ModuleRegistry};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$_SESSION=['user_id'=>1];$_SERVER['REQUEST_METHOD']='GET';$_SERVER['REQUEST_URI']='/OPSHUB/health';$_SERVER['SCRIPT_NAME']='/OPSHUB/index.php';
(new ReflectionProperty(Auth::class,'user'))->setValue(null,$pdo->query('SELECT * FROM users WHERE id=1')->fetch());
$originalModules=$pdo->query('SELECT module_id,is_enabled FROM modules')->fetchAll(PDO::FETCH_KEY_PAIR);$pdo->beginTransaction();
try{
    $pdo->exec("UPDATE modules SET is_enabled=0 WHERE module_id<>'help-center'");(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);
    ob_start();(new App\Controllers\HomeController())->health();$html=ob_get_clean();
    $core=explode('Module health',$html)[0];
    foreach(['NERIS readiness level','EOC staffing and assignments','Formal EOC status model'] as $label)if(str_contains($core,$label))throw new RuntimeException('Module check still in core: '.$label);
    if(!str_contains($html,'Time synchronization')||!str_contains($html,'checks and scheduled jobs paused'))throw new RuntimeException('Health summaries missing');
    ob_start();(new App\Controllers\HomeController())->dashboard();$home=ob_get_clean();
    if(!str_contains($home,'Active operational incidents')||str_contains($home,'Critical incidents')||str_contains($home,'Significant events (24h)'))throw new RuntimeException('Home summary incorrect');
    try{(new App\Controllers\PagerConfigController())->index();throw new RuntimeException('Disabled pager route accessible');}catch(App\Core\HttpException $e){if($e->status!==409)throw $e;}
    echo "PASS rendered core health; disabled-module explanations; compact Home; disabled Pager rules route blocked\n";
}finally{if(ob_get_level())ob_end_clean();if($pdo->inTransaction())$pdo->rollBack();foreach($originalModules as $id=>$enabled)$pdo->prepare('UPDATE modules SET is_enabled=? WHERE module_id=?')->execute([$enabled,$id]);}
