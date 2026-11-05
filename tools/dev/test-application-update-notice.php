<?php
declare(strict_types=1);
namespace App\Core {
    class Session {
        public static array $values=[];
        public static function get($key){return self::$values[$key]??null;}
        public static function put($key,$value){self::$values[$key]=$value;}
    }
    class UploadedUpdateStatus {
        public static int $calls=0;
        public static array $status=['state'=>'available','build'=>2];
        public static function describe(...$args){self::$calls++;return self::$status;}
    }
}
namespace App\Updates {
    class Trust {public static function json($raw){return json_decode($raw,true,16,JSON_THROW_ON_ERROR);}}
    class Service {
        public static bool $configured=true,$remote=false;
        public static ?array $run=null,$offer=null;
        public static int $floor=0;
        public static string $key='test';
        public static function configured(){return self::$configured;}
        public static function active(){return self::$run;}
        public static function key(){return self::$key;}
        public static function floor(){return self::$floor;}
        public static function remoteEnabled(){return self::$remote;}
        public static function offer(){return self::$offer;}
    }
}
namespace {
    use App\Core\{ApplicationUpdateNotice as Notice,Session,UploadedUpdateStatus as Uploaded};
    use App\Updates\Service;
    require dirname(__DIR__,2).'/app/Core/ApplicationUpdateNotice.php';
    $temp=sys_get_temp_dir().'/opshub-notice-'.bin2hex(random_bytes(6));
    mkdir($temp);mkdir($temp.'/app');mkdir($temp.'/updates');define('ROOT_PATH',$temp);
    file_put_contents($temp.'/app/release.json','{"build":1,"version":"1.3.57"}');
    $count=0;
    function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);$count++;}
    try {
        check(Notice::current(1)===['available'=>true,'build'=>2],'Compatible upload advertised');
        Notice::current(1);check(Uploaded::$calls===1,'Unchanged upload uses session cache');
        file_put_contents($temp.'/updates/release.zip','new upload');Notice::current(1);
        check(Uploaded::$calls===2,'New upload invalidates cached absence');
        Notice::current(2);check(Uploaded::$calls===3,'User-bound cache');
        Service::$key='changed';Notice::current(2);check(Uploaded::$calls===4,'Signing key invalidation');
        Service::$floor=2;Notice::current(2);check(Uploaded::$calls===5,'Replay floor invalidation');
        file_put_contents($temp.'/app/release.json','{"build":2,"version":"1.3.57"}');
        Uploaded::$status=['state'=>'installed'];check(!Notice::current(2)['available']&&Uploaded::$calls===6,'Installed identity invalidates old availability');
        foreach(['absent','installed','older','incompatible','invalid','unavailable'] as $state){
            Session::$values=[];Uploaded::$status=['state'=>$state];check(!Notice::current(2)['available'],'No badge for '.$state);
        }
        Uploaded::$status=['state'=>'available','build'=>3];
        $before=Uploaded::$calls;Session::$values['application_update_notice']['expires']=time()-1;Notice::current(2);
        check(Uploaded::$calls===$before+1,'Expiry revalidates same metadata');
        unlink($temp.'/updates/release.zip');Notice::current(2);check(Uploaded::$calls===$before+2,'Deleted upload invalidates cache');
        foreach(['staged','backup','copy','migrate','health','recovery_required'] as $phase){
            Service::$run=['phase'=>$phase];check(!Notice::current(2)['available'],'Pending run hides notice '.$phase);
        }
        Service::$run=null;Service::$configured=false;check(!Notice::current(2)['available'],'Unconfigured updater hidden');
        Service::$configured=true;Service::$remote=true;Uploaded::$status=['state'=>'absent'];Session::$values=[];
        $offer=['build'=>3,'base_build'=>2,'version'=>'1.3.57','expires'=>time()+3600,'sequence'=>3];
        Service::$offer=$offer;check(Notice::current(2)['build']===3,'Saved compatible server offer advertised');
        foreach(['expired','wrong-base','installed','downgrade','replay'] as $case){
            Service::$offer=$offer;
            if($case==='expired')Service::$offer['expires']=time()-1;
            if($case==='wrong-base')Service::$offer['base_build']=1;
            if($case==='installed')Service::$offer['build']=2;
            if($case==='downgrade')Service::$offer['version']='1.0.0';
            if($case==='replay')Service::$offer['sequence']=1;
            check(!Notice::current(2)['available'],'Hide server offer '.$case);
        }
        echo "PASS $count notifier cache, compatibility and pending-run checks (synthetic).\n";
    } finally {
        foreach(glob($temp.'/updates/*') as $file)unlink($file);
        unlink($temp.'/app/release.json');rmdir($temp.'/updates');rmdir($temp.'/app');rmdir($temp);
    }
}
