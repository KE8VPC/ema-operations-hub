<?php
declare(strict_types=1);
namespace App\Core {
    class Csrf {public static function field():string{return '<input type="hidden" name="_csrf" value="fixture">';}}
    class Url {public static function to($path):string{return '/hub/'.$path;}}
    class View {public static function e($value):string{return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
    class Config {public static function get($key,$default=null){return $default;}}
    class Session {public static function pullFlash($key){return null;}}
}
namespace {
    if(PHP_SAPI!=='cli')exit(2);define('ROOT_PATH',dirname(__DIR__,2));$mode=$argv[1]??'staged';$configured=$mode!=='unconfigured';$error=null;$automatic=false;$identity=['build'=>1,'version'=>'1.3.57'];$offer=['build'=>2,'base_build'=>1,'version'=>'1.3.57','expires'=>time()+3600,'notes'=>'Synthetic release <script>alert(1)</script>'];
    $run=['id'=>str_repeat('a',32),'offer'=>$offer,'phase'=>$mode,'manifest'=>['files'=>[['path'=>'app/example.php']]],'migrations'=>['database/migrations/999_synthetic.sql'],'backups'=>null,'error'=>'Synthetic migration uncertainty'];
    if($mode==='unconfigured')$run=null;if($mode==='complete')$run['backups']=['database_backup_id'=>7];$canContinue=$mode==='copy';
    if($mode==='copy-no-migrations'){$mode='copy';$run['phase']='copy';$run['migrations']=[];$canContinue=true;}
    if($mode==='copy-review'){$mode='copy';$run['phase']='copy';$canContinue=false;}
    $uploaded=['state'=>'available','base_build'=>1,'build'=>2];
    if(str_starts_with($mode,'upload-')){$uploaded=['state'=>substr($mode,7),'base_build'=>1,'build'=>2];$mode='local';}
    $fixture=$mode;$mode=$fixture==='local'||$fixture==='setup'?'local':'server';$remoteEnabled=$configured&&$mode==='server';$setupPlan=null;$setupError=null;
    if($fixture==='local'){$run=null;$offer=null;}
    if($fixture==='setup'){$configured=false;$run=null;$setupPlan=['work_dir'=>'/private/fictional-updater/site-test'];}
    if(str_starts_with($fixture,'queue-')){
        $mode='local';$remoteEnabled=false;$offer=null;$queueCanContinue=false;
        $item=['name'=>'opshub-update-1-to-2.zip','offer'=>['base_build'=>1,'build'=>2],'manifest'=>['notes'=>'Fixture update <script>bad</script>','files'=>[['path'=>'app/LongFixturePath'.str_repeat('Token',30).'.php'],['path'=>'database/migrations/999_fixture.sql']]]];
        $second=$item;$second['name']='opshub-update-2-to-3.zip';$second['offer']=['base_build'=>2,'build'=>3];
        if(in_array($fixture,['queue-catalog','queue-gap'],true)){$run=null;$catalog=['entries'=>[$item+['status'=>'Ready in sequence'],$second+['status'=>'Waiting for starting build']],'chain'=>[$item,$second],'target'=>3,'plan'=>str_repeat('b',64),'problem'=>$fixture==='queue-gap'?'Missing intermediate update.':null];}
        else{$phase=substr($fixture,6);$queue=['id'=>str_repeat('c',32),'phase'=>$phase,'index'=>in_array($phase,['next','complete'],true)?($phase==='complete'?2:1):0,'items'=>[$item,$second],'error'=>'Injected failure; later updates untouched.'];$queueCanContinue=in_array($phase,['running','next'],true);$run['phase']=match($phase){'running'=>'copy','next','complete'=>'complete','blocked'=>'recovery_required',default=>'staged'};}
    }
    ob_start();require ROOT_PATH.'/app/Views/admin/application-updates.php';$content=ob_get_clean();require ROOT_PATH.'/app/Views/layouts/updater.php';
}
