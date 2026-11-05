<?php
declare(strict_types=1);
namespace App\Core {
    class Session {public static array $values=[];public static function get($key){return self::$values[$key]??null;}public static function put($key,$value){self::$values[$key]=$value;}}
    class Config {public static function installed(){return true;}}
    class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    class Audit {public static function log(...$args){}}
    class Migrations {public static function pending(){return [];}}
    class ModuleRegistry {public static function enabled(){return [];}}
    class BackupVault {public static function inventory($pdo){}}
    class Database {public static \PDO $pdo;public static function connection(){return self::$pdo;}}
}
namespace App\Updates {
    class Service {
        public static string $dir,$key;
        public static int $backups=0,$health=0,$migrations=0,$failBackup=0;
        public static bool $failMigration=false;
        public static function configured(){return true;}
        public static function remoteEnabled(){return false;}
        public static function directory(){return self::$dir;}
        public static function key(){return self::$key;}
        public static function floor(){return is_file(self::$dir.'/highest.json')?Trust::json(file_get_contents(self::$dir.'/highest.json'))['sequence']:0;}
        public static function lock(){$h=fopen(self::$dir.'/worker.lock','c');if(!flock($h,LOCK_EX|LOCK_NB))throw new \RuntimeException('Busy');return $h;}
        public static function preflightModules(...$args){}
        public static function moduleOrder($modules){return $modules;}
        public static function active(){return is_file(self::$dir.'/active.json')?self::engine()->state(Trust::json(file_get_contents(self::$dir.'/active.json'))['id']):null;}
        public static function engine(){return new Engine(ROOT_PATH,self::$dir,static function($dir){
            self::$backups++;if(self::$backups===self::$failBackup)throw new \RuntimeException('Injected backup failure');
            file_put_contents($dir.'/database-recovery.zip','synthetic SQL recovery');file_put_contents($dir.'/site-before.zip','synthetic site backup');
            return ['verified'=>true,'database_backup_id'=>self::$backups,'database_sha256'=>hash_file('sha256',$dir.'/database-recovery.zip'),'database_bytes'=>filesize($dir.'/database-recovery.zip'),'site_sha256'=>hash_file('sha256',$dir.'/site-before.zip'),'site_bytes'=>filesize($dir.'/site-before.zip')];
        },static function(){self::$migrations++;if(self::$failMigration)throw new \RuntimeException('Injected migration uncertainty');},static function(){self::$health++;});}
        public static function action($action,$id,$owner){
            $lock=self::lock();try{
                if(self::active()['id']!==$id)throw new \RuntimeException('Changed run');
                if($action==='begin'&&self::active()['offer']['sequence']<self::floor())throw new \RuntimeException('Replay floor');
                $engine=self::engine();$state=match($action){'begin'=>$engine->begin($id,$owner,self::$key),'step'=>$engine->step($id,self::$key),'cancel'=>$engine->cancel($id)};
                return $state;
            }finally{flock($lock,LOCK_UN);fclose($lock);}
        }
    }
}
namespace {
    use App\Core\{ApplicationUpdateQueue as Queue,LocalUpdateCatalog as Catalog,ApplicationUpdateNotice as Notice,Database,Session};
    use App\Updates\{Service,Trust,Package,Engine};
    $source=dirname(__DIR__,2);$temp=sys_get_temp_dir().'/opshub-queue-'.bin2hex(random_bytes(6));mkdir($temp,0700);define('ROOT_PATH',$temp.'/site');mkdir(ROOT_PATH,0700);Service::$dir=$temp.'/private';mkdir(Service::$dir,0700);
    foreach(['Trust','Package','Engine','Gate'] as $class)require $source.'/app/Updates/'.$class.'.php';
    foreach(['LocalUpdateCatalog','ApplicationUpdateQueue','UploadedUpdateStatus','ApplicationUpdateNotice'] as $class)require $source.'/app/Core/'.$class.'.php';
    Database::$pdo=new PDO('sqlite::memory:');Database::$pdo->sqliteCreateFunction('VERSION',static fn()=>'8.4.0');
    $pair=sodium_crypto_sign_keypair();$secret=sodium_crypto_sign_secretkey($pair);Service::$key=sodium_crypto_sign_publickey($pair);$count=0;
    function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);$count++;}
    function fails(callable $call,string $label):void{try{$call();}catch(Throwable){check(true,$label);return;}throw new RuntimeException('Expected failure: '.$label);}
    function clean(string $path):void{global $temp;$real=realpath($path);if(!$real||!str_starts_with(str_replace('\\','/',$real),str_replace('\\','/',realpath($temp))))throw new RuntimeException('Unsafe fixture cleanup');foreach(new DirectoryIterator($path) as $file){if($file->isDot())continue;if($file->isDir()&&!$file->isLink())clean($file->getPathname());else unlink($file->getPathname());}rmdir($path);}
    function resetCase():void{
        clean(ROOT_PATH);mkdir(ROOT_PATH,0700);clean(Service::$dir);mkdir(Service::$dir,0700);mkdir(ROOT_PATH.'/app');mkdir(ROOT_PATH.'/updates');mkdir(ROOT_PATH.'/storage');mkdir(ROOT_PATH.'/storage/cache');
        file_put_contents(ROOT_PATH.'/app/release.json','{"build":1,"version":"1.3.57"}');file_put_contents(ROOT_PATH.'/app/example.php','old');Service::$backups=Service::$health=Service::$migrations=Service::$failBackup=0;Service::$failMigration=false;Session::$values=[];
    }
    function release(int $base,int $build,string $before,string $after,?string $filename=null,bool $sql=false):array{
        global $secret;$name=$filename??'opshub-update-'.$base.'-to-'.$build.'.zip';$payload=['app/example.php'=>$after,'app/release.json'=>json_encode(['build'=>$build,'version'=>'1.3.57'])];if($sql)$payload['database/migrations/999_queue_test.sql']='CREATE TABLE queue_fixture(id INT);';
        $files=[];foreach($payload as $path=>$data){$previous=$path==='app/release.json'?json_encode(['build'=>$base,'version'=>'1.3.57']):($path==='app/example.php'?$before:null);$files[]=['path'=>$path,'size'=>strlen($data),'sha256'=>hash('sha256',$data),'previous_sha256'=>$previous===null?null:hash('sha256',$previous)];}
        $manifest=['format'=>'opshub-release-v1','base_build'=>$base,'build'=>$build,'version'=>'1.3.57','min_php'=>'8.2','min_mysql'=>'8.0','migrations_reviewed_additive'=>$sql,'files'=>$files];$raw=json_encode($manifest,JSON_UNESCAPED_SLASHES);$z=new ZipArchive();$archive=ROOT_PATH.'/updates/'.$name;$z->open($archive,ZipArchive::CREATE|ZipArchive::OVERWRITE);$entries=['manifest.json'=>$raw,'manifest.sig'=>sodium_crypto_sign_detached($raw,$secret)];foreach($payload as $path=>$data)$entries['payload/'.$path]=$data;foreach($entries as $path=>$data){$z->addFromString($path,$data);$z->setExternalAttributesName($path,ZipArchive::OPSYS_UNIX,0100644<<16);}$z->close();return $manifest;
    }
    function catalog(bool $cached=false):array{return Catalog::scan(ROOT_PATH,Service::engine()->identity(),Service::$key,Service::floor(),$cached);}
    function complete(string $id):array{for($i=0;$i<30;$i++){$state=Queue::step($id,7);if($state['phase']==='complete')return $state;}throw new RuntimeException('Queue did not finish');}
    try {
        resetCase();release(2,3,'middle','new','release-3.zip');release(1,2,'old','middle','release.zip');
        $c=catalog();check(count($c['chain'])===2&&$c['target']===3&&!$c['problem'],'Out-of-order numbered and legacy uploads form ordered chain');
        $notice=Notice::current(7);check($notice['available']&&$notice['count']===2,'Notifier counts reachable releases');
        $q=Queue::stage('all',$c['plan']);check(file_get_contents(ROOT_PATH.'/app/example.php')==='old'&&Service::$backups===0,'Preparation changes no application files and runs no backups');
        check(!Notice::current(7)['available'],'Pending queue hides availability badge');
        file_put_contents(ROOT_PATH.'/updates/release.zip','replaced public upload');unlink(ROOT_PATH.'/updates/release-3.zip');
        fails(fn()=>Queue::step($q['id'],7),'Unapproved queue cannot advance');check(Queue::active()['phase']==='staged','Rejected step leaves prepared queue intact');
        Queue::begin($q['id'],7);$first=Queue::step($q['id'],7);check(Service::$backups===1&&file_get_contents(ROOT_PATH.'/app/example.php')==='old','First backup completes before copying');
        fails(fn()=>Queue::step($q['id'],8),'Different owner cannot advance');check(Queue::active()['phase']==='running','Wrong owner does not poison valid queue');
        complete($q['id']);check(Service::engine()->identity()['build']===3&&file_get_contents(ROOT_PATH.'/app/example.php')==='new','Private packages complete despite public replacement/removal');
        check(Service::$backups===2&&Service::$health===2,'Each release has separate backup and health checks');
        fails(fn()=>Queue::step($q['id'],7),'Completed queue never reruns');check(Queue::active()['phase']==='complete','Completion preserved after stale step');
        check(!Notice::current(7)['available'],'Installed releases no longer advertised');
        fails(fn()=>Queue::cancel($q['id'],7),'Completed queue cannot cancel an unrelated later run');

        resetCase();release(1,2,'old','middle');release(2,3,'middle','new');$q=Queue::stage('all',catalog()['plan']);Queue::begin($q['id'],7);
        $run=Service::active();for($i=0;$i<8&&$run['phase']!=='complete';$i++)$run=Service::action('step',$run['id'],7);
        $reconciled=Queue::step($q['id'],7);check($reconciled['phase']==='next'&&Service::$backups===1,'Lost completion response reconciles without repeating release');
        Queue::step($q['id'],7);$journal=Queue::active();$journal['phase']='next';unset($journal['runs'][1]);Engine::write(Service::$dir.'/queue-'.$q['id'].'/state.json',$journal);
        complete($q['id']);check(Service::$backups===2&&Service::$health===2,'Lost next-release checkpoint adopts recorded engine run without new backups');

        resetCase();release(1,2,'old','middle');$c=catalog();$h=fopen(Service::$dir.'/queue-worker.lock','c');flock($h,LOCK_EX);
        fails(fn()=>Queue::stage('all',$c['plan']),'Concurrent queue worker rejected');flock($h,LOCK_UN);fclose($h);check(Service::$backups===0,'Rejected concurrent action has no side effects');

        resetCase();release(1,2,'old','middle');release(3,4,'new','latest');$c=catalog();check(count($c['chain'])===1&&str_contains($c['problem'],'Missing intermediate'),'Missing step explained');fails(fn()=>Queue::stage('all',$c['plan']),'All refuses incomplete path');$q=Queue::stage('next',$c['plan']);check(count($q['items'])===1,'Next prepares only available release');Queue::cancel($q['id'],7);check(!Queue::pending()&&Service::$backups===0,'Prepared cancellation writes no live files');
        resetCase();release(1,2,'old','middle');release(1,3,'old','new');$c=catalog();check(!$c['chain']&&str_contains($c['problem'],'Conflicting'),'Ambiguous branch never chosen silently');
        resetCase();release(1,2,'old','middle');copy(ROOT_PATH.'/updates/opshub-update-1-to-2.zip',ROOT_PATH.'/updates/release.zip');check(count(catalog()['chain'])===1,'Identical ZIP copies deduplicated');
        resetCase();release(1,2,'old','middle');$c=catalog();release(2,3,'middle','new');fails(fn()=>Queue::stage('all',$c['plan']),'Changed plan requires refreshed review');
        resetCase();release(1,2,'old','middle');release(2,3,'wrong-before-hash','new');$c=catalog();fails(fn()=>Queue::stage('all',$c['plan']),'Future before-hash conflict caught before installation');check(Service::$backups===0&&Service::engine()->identity()['build']===1,'Chain conflict leaves site unchanged');
        resetCase();release(1,2,'old','middle');release(2,3,'middle','new');$q=Queue::stage('all',catalog()['plan']);Service::$failBackup=2;Queue::begin($q['id'],7);fails(fn()=>complete($q['id']),'Second backup failure stops queue');check(Service::engine()->identity()['build']===2&&file_get_contents(ROOT_PATH.'/app/example.php')==='middle','Second release never copies after backup failure');check(Queue::active()['phase']==='blocked','Failure is persisted for review');fails(fn()=>Queue::cancel($q['id'],7),'Recovery-required release cannot be hidden by queue cancellation');
        resetCase();release(1,2,'old','middle');release(2,3,'middle','new');$q=Queue::stage('all',catalog()['plan']);file_put_contents(Service::$dir.'/queue-'.$q['id'].'/1.zip','tampered');Queue::begin($q['id'],7);fails(fn()=>complete($q['id']),'Private queued package tampering stops sequence');check(Service::$backups===1&&Service::engine()->identity()['build']===2,'Tampered second package never reaches backup or copying');
        resetCase();mkdir(ROOT_PATH.'/database');mkdir(ROOT_PATH.'/database/migrations');release(1,2,'old','middle',null,true);release(2,3,'middle','new');$q=Queue::stage('all',catalog()['plan']);Service::$failMigration=true;Queue::begin($q['id'],7);fails(fn()=>complete($q['id']),'Migration uncertainty stops sequence');check(Service::$migrations===1&&Service::$backups===1&&Service::engine()->identity()['build']===1,'No next release or blind migration retry');fails(fn()=>Queue::step($q['id'],7),'Blocked queue cannot automatically retry migration');
        resetCase();release(1,2,'old','middle');$c=catalog(true);file_put_contents(ROOT_PATH.'/updates/release-9.zip','incomplete upload');check(count(catalog(true)['entries'])===2,'New file invalidates catalog cache');check(count(catalog()['chain'])===1,'Invalid ZIP never enters chain');
        Engine::write(Service::$dir.'/highest.json',['sequence'=>3]);check(!catalog()['chain'],'Release floor cannot be bypassed by queue');
        check(catalog()['entries'][0]['status']==='Incompatible release floor or version','Future release below the replay floor remains incompatible');
        file_put_contents(ROOT_PATH.'/app/release.json','{"build":3,"version":"1.3.57"}');
        $older=catalog();check($older['entries'][0]['status']==='Installed or older'&&!$older['chain'],'Verified older release is described as installed, not an incompatible upgrade');
        $notice=Notice::current(7);check(!$notice['available'],'Retained old packages do not create a new-update notification');
        file_put_contents(ROOT_PATH.'/updates/opshub-update-1-to-2.zip','invalid old package');
        check(catalog()['entries'][0]['status']==='Signature or package verification failed','Old filename does not bypass package verification');
        echo "PASS $count queue/catalog/notifier checks with real signatures, private files and update engine; backup/health/migration adapters are synthetic. No hosted or MySQL changes.\n";
    } finally {clean(ROOT_PATH);clean(Service::$dir);rmdir($temp);}
}
