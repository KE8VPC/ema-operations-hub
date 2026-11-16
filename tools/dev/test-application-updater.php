<?php
declare(strict_types=1);
namespace App\Core {final class Config {public static array $values=[];public static function get($key,$default=null){return self::$values[$key]??$default;}}}
namespace {
    if(PHP_SAPI!=='cli')exit(2);$source=dirname(__DIR__,2);$temp=sys_get_temp_dir().'/opshub-update-test-'.bin2hex(random_bytes(6));mkdir($temp,0700);define('ROOT_PATH',$temp.'/site');mkdir(ROOT_PATH,0700);mkdir(ROOT_PATH.'/app',0700);
    foreach(['Trust','Package','Engine','Service','Backups','Gate'] as $class)require $source.'/app/Updates/'.$class.'.php';
    require $source.'/app/Core/UploadedUpdateStatus.php';
    use App\Updates\{Trust,Package,Engine,Service,Backups};
    $checks=0;$case=0;$pair=sodium_crypto_sign_keypair();$public=sodium_crypto_sign_publickey($pair);$secret=sodium_crypto_sign_secretkey($pair);
    function check(bool $ok,string $name):void{global $checks;if(!$ok)throw new RuntimeException($name);$checks++;}
    function fails(callable $fn,string $label):void{$failed=false;try{$fn();}catch(Throwable){$failed=true;}check($failed,$label);}
    function canonical(array $v):string{return json_encode($v,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}
    function fixture(int $extra=0,bool $migration=false):array{
        global $temp,$case,$secret;$dir=$temp.'/case'.(++$case);mkdir($dir,0700);$root=$dir.'/site';$work=$dir.'/private';mkdir($root,0700);mkdir($root.'/app',0700);mkdir($work,0700);file_put_contents($root.'/app/release.json',canonical(['build'=>1,'version'=>'1.3.57']));file_put_contents($root.'/app/example.php','old');
        $payload=['app/example.php'=>'new','app/release.json'=>canonical(['build'=>2,'version'=>'1.3.57'])];for($i=0;$i<$extra;$i++)$payload['public/file'.$i.'.txt']='new-'.$i;if($migration)$payload['database/migrations/999_test.sql']='CREATE TABLE updater_test(id INT);';
        $files=[];foreach($payload as $name=>$data){$prev=is_file($root.'/'.$name)?hash_file('sha256',$root.'/'.$name):null;$files[]=['path'=>$name,'size'=>strlen($data),'sha256'=>hash('sha256',$data),'previous_sha256'=>$prev];}
        $manifest=['format'=>'opshub-release-v1','base_build'=>1,'build'=>2,'version'=>'1.3.57','min_php'=>'8.2','min_mysql'=>'8.0','migrations_reviewed_additive'=>true,'files'=>$files];$zip=$dir.'/release.zip';$offer=makeZip($zip,$manifest,$payload);return [$root,$work,$zip,$offer,$manifest,$payload];
    }
    function makeZip(string $path,array $manifest,array $payload,array $extras=[]):array{
        global $secret;$raw=canonical($manifest);$z=new ZipArchive();$z->open($path,ZipArchive::CREATE|ZipArchive::OVERWRITE);$entries=['manifest.json'=>$raw,'manifest.sig'=>sodium_crypto_sign_detached($raw,$secret)];foreach($payload as $name=>$data)$entries['payload/'.$name]=$data;$entries+=$extras;
        foreach($entries as $name=>$data){$z->addFromString($name,$data);$z->setExternalAttributesName($name,ZipArchive::OPSYS_UNIX,0100644<<16);}$z->close();return ['format'=>'opshub-feed-v1','base_build'=>1,'build'=>2,'version'=>'1.3.57','sequence'=>2,'expires'=>time()+3600,'package_url'=>'https://updates.provider.org/release.zip','package_bytes'=>filesize($path),'package_sha256'=>hash_file('sha256',$path),'manifest_sha256'=>hash('sha256',$raw)];
    }
    function syntheticBackup(string $dir):array{file_put_contents($dir.'/database-recovery.zip','synthetic database backup');file_put_contents($dir.'/site-before.zip','synthetic site backup');return ['verified'=>true,'database_sha256'=>hash_file('sha256',$dir.'/database-recovery.zip'),'database_bytes'=>filesize($dir.'/database-recovery.zip'),'site_sha256'=>hash_file('sha256',$dir.'/site-before.zip'),'site_bytes'=>filesize($dir.'/site-before.zip')];}
    function engine(string $root,string $work,?Closure $backup=null,?Closure $migration=null,?Closure $health=null):Engine{return new Engine($root,$work,$backup??syntheticBackup(...),$migration??static function(){},$health??static function(){});}
    function recoveryTool(string $root,string $work,string $id):Closure{
        global $source,$public;
        foreach(['tools','config','app/Updates','storage/cache'] as $directory)mkdir($root.'/'.$directory,0700,true);
        foreach(['Trust','Package','Engine'] as $class)copy($source.'/app/Updates/'.$class.'.php',$root.'/app/Updates/'.$class.'.php');
        copy($source.'/tools/recover-application-update.php',$root.'/tools/recover-application-update.php');
        file_put_contents($root.'/config/defaults.php','<?php return [];');
        file_put_contents($root.'/config/app.php','<?php return '.var_export(['updates'=>['public_key'=>base64_encode($public)]],true).';');
        return static function(string $action,string $approval)use($root,$work,$id):array{
            $extensions=DIRECTORY_SEPARATOR==='\\'?['-d','extension=zip','-d','extension=sodium']:[];
            $process=proc_open([PHP_BINARY,...$extensions,$root.'/tools/recover-application-update.php','--work-dir='.$work,'--run='.$id,$action,'--approval='.$approval],
                [['pipe','r'],['pipe','w'],['pipe','w']],$pipes,$root);
            if(!is_resource($process))throw new RuntimeException('Could not start recovery fixture.');
            fclose($pipes[0]);$stdout=stream_get_contents($pipes[1]);$stderr=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);
            return ['status'=>proc_close($process),'output'=>$stdout.$stderr];
        };
    }
    try{
        [$root,$work,$zip,$offer,$manifest,$payload]=fixture(45,true);$envelope=canonical(['payload'=>base64_encode(canonical($offer)),'signature'=>base64_encode(sodium_crypto_sign_detached(canonical($offer),$secret))]);
        check(Trust::feed($envelope,$public,0,time())['build']===2,'Signed offer');fails(fn()=>Trust::feed($envelope,str_repeat('x',32),0,time()),'Wrong signing key');fails(fn()=>Trust::feed($envelope,$public,3,time()),'Replay floor');fails(fn()=>Trust::feed($envelope,$public,0,time()+7200),'Expired offer');fails(fn()=>Trust::json('{"x":1,"x":1}'),'Duplicate JSON keys');
        foreach(['http://updates.provider.org/','https://user:pass@updates.provider.org/','https://127.0.0.1/','https://[::1]/','https://updates.provider.org:8443/','https://updates.provider.org/?token=secret','https://updates.provider.org/#x','file:///etc/passwd'] as $url)fails(fn()=>Trust::url($url),'Unsafe feed URL');
        foreach(['../app/x.php','app/../x.php','config/app.php','storage/uploads/x.php','app/Updates/Trust.php','app/updates/Trust.php','app/BOOTSTRAP.php','public/.htaccess','public/CON.txt','public/name.','/app/x.php','C:/app/x.php','app/a\\x.php'] as $path)check(!Package::path($path),'Reject protected path '.$path);
        check(count(Package::inspect($zip,$public,$offer)['files'])===48,'Signed ZIP inspection');
        $localOffer=Package::localOffer($zip,$public,0);check($localOffer['source']==='local'&&$localOffer['build']===2,'Local uploaded signed release');fails(fn()=>Package::localOffer($zip,$public,3),'Local upload replay floor');fails(fn()=>Package::localOffer($zip,str_repeat('x',32),0),'Untrusted local upload');
        $status=\App\Core\UploadedUpdateStatus::class;$identity=['build'=>1,'version'=>'1.3.57'];
        check($status::describe($root,$identity,$public)['state']==='absent','No upload is not an available update');
        mkdir($root.'/updates',0700);$uploaded=$root.'/updates/release.zip';copy($zip,$uploaded);$before=hash_file('sha256',$uploaded);
        check($status::describe($root,$identity,$public)['state']==='available','Verified compatible upload detected');
        check($status::describe($root,['build'=>2,'version'=>'1.3.57'],$public)['state']==='installed','Installed ZIP is not a new update');
        check($status::describe($root,['build'=>2,'version'=>'9.0.0'],$public)['state']==='incompatible','Same build with different version is not identified as installed');
        check($status::describe($root,['build'=>3,'version'=>'1.3.57'],$public)['state']==='older','Old uploaded ZIP identified');
        check($status::describe($root,$identity,$public,3)['state']==='incompatible','Observed release floor retained');
        check($status::describe($root,['build'=>1,'version'=>'9.0.0'],$public)['state']==='incompatible','Version downgrade not advertised');
        check($status::describe($root,$identity,str_repeat('x',32))['state']==='invalid','Untrusted upload not advertised');
        check(hash_file('sha256',$uploaded)===$before&&file_get_contents($root.'/app/example.php')==='old'&&!is_file($work.'/active.json'),'Status neither deletes ZIP nor stages or installs it');
        $wrong=$manifest;$wrong['base_build']=3;$wrong['build']=4;$wrongPayload=$payload;$wrongPayload['app/release.json']=canonical(['build'=>4,'version'=>'1.3.57']);foreach($wrong['files'] as &$entry)if($entry['path']==='app/release.json'){$entry['size']=strlen($wrongPayload['app/release.json']);$entry['sha256']=hash('sha256',$wrongPayload['app/release.json']);}unset($entry);
        makeZip($uploaded,$wrong,$wrongPayload);clearstatcache();check($status::describe($root,$identity,$public)['state']==='incompatible','Wrong base identified without staging');
        copy($zip,$uploaded);$damaged=new ZipArchive();$damaged->open($uploaded);$damaged->addFromString('payload/app/example.php','tampered');$damaged->setExternalAttributesName('payload/app/example.php',ZipArchive::OPSYS_UNIX,0100644<<16);$damaged->close();clearstatcache();check($status::describe($root,$identity,$public)['state']==='invalid','Signed manifest with damaged payload is not available');
        file_put_contents($uploaded,'incomplete upload');clearstatcache();check($status::describe($root,$identity,$public)['state']==='invalid','Partial upload is not an available update');

        $backups=0;$migrations=0;$health=0;$e=engine($root,$work,static function($dir)use(&$backups){$backups++;return syntheticBackup($dir);},static function()use(&$migrations){$migrations++;},static function()use(&$health){$health++;});
        $s=$e->stage($zip,$offer,$public,[]);check($s['phase']==='staged'&&file_get_contents($root.'/app/example.php')==='old','Stage never changes live files');$s=$e->begin($s['id'],7,$public);check($s['phase']==='backup'&&$backups===0,'Approval precedes backups');
        $s=$e->step($s['id'],$public);check($s['phase']==='copy'&&$backups===1&&file_get_contents($root.'/app/example.php')==='old','Verified backup precedes copy');
        $s=$e->step($s['id'],$public);check($s['copy_index']===20&&$e->identity()['build']===1,'Bounded copy keeps old build identity');
        // Simulate interruption after replacing a file but before its checkpoint.
        $s['copy_index']=0;Engine::write($work.'/'.$s['id'].'/state.json',$s);$iterations=0;while($s['phase']!=='complete'&&$iterations++<12)$s=$e->step($s['id'],$public);
        check($s['phase']==='complete'&&$migrations===1&&$health===1&&$e->identity()['build']===2,'Resume, migrate, verify, finalize');check(file_get_contents($root.'/app/example.php')==='new','Updated bytes');fails(fn()=>$e->step($s['id'],$public),'Completed runs cannot run again');fails(fn()=>$e->cancel($s['id']),'No cancellation after approval');
        [$root,$work,$zip,$offer]=fixture();$e=engine($root,$work,static function(){throw new RuntimeException('Injected backup failure');});$s=$e->stage($zip,$offer,$public,[]);$e->begin($s['id'],7,$public);fails(fn()=>$e->step($s['id'],$public),'Backup failure stops update');check(file_get_contents($root.'/app/example.php')==='old'&&$e->state($s['id'])['phase']==='recovery_required','Backup failure preserves live bytes');
        [$root,$work,$zip,$offer]=fixture();$e=engine($root,$work);$s=$e->stage($zip,$offer,$public,[]);$e->begin($s['id'],7,$public);$e->step($s['id'],$public);unlink($work.'/'.$s['id'].'/database-recovery.zip');fails(fn()=>$e->step($s['id'],$public),'Missing backup prevents first copy');check(file_get_contents($root.'/app/example.php')==='old','Backup disappearance leaves live bytes unchanged');
        [$root,$work,$zip,$offer]=fixture();$e=engine($root,$work);file_put_contents($root.'/app/example.php','custom');fails(fn()=>$e->stage($zip,$offer,$public,[]),'Local modification prevents staging');
        [$root,$work,$zip,$offer]=fixture();$e=engine($root,$work);$s=$e->stage($zip,$offer,$public,[]);file_put_contents($root.'/app/example.php','custom');fails(fn()=>$e->begin($s['id'],7,$public),'Recheck baseline at approval');
        [$root,$work,$zip,$offer]=fixture();$e=engine($root,$work);$s=$e->stage($zip,$offer,$public,[]);$e->begin($s['id'],7,$public);file_put_contents($work.'/'.$s['id'].'/release.zip','bad');fails(fn()=>$e->step($s['id'],$public),'Staged archive tampering stops update');check(file_get_contents($root.'/app/example.php')==='old','Tampering preserves live code');
        [$root,$work,$zip,$offer]=fixture(0,true);$called=0;$e=engine($root,$work,null,static function()use(&$called){$called++;throw new RuntimeException('Injected migration uncertainty');});$s=$e->stage($zip,$offer,$public,[]);$e->begin($s['id'],7,$public);$e->step($s['id'],$public);$e->step($s['id'],$public);fails(fn()=>$e->step($s['id'],$public),'Migration failure');check($e->state($s['id'])['inflight']!==null&&$e->state($s['id'])['phase']==='recovery_required','Migration journal retained');fails(fn()=>$e->step($s['id'],$public),'No migration blind retry');check($called===1,'Migration executed once');check($e->identity()['build']===1,'Failed update not advertised installed');
        [$root,$work,$zip,$offer]=fixture(0,true);$called=0;$e=engine($root,$work,null,static function()use(&$called){$called++;});$s=$e->stage($zip,$offer,$public,[]);$e->begin($s['id'],7,$public);$e->step($s['id'],$public);$e->step($s['id'],$public);file_put_contents($root.'/database/migrations/999_test.sql','CREATE TABLE modified(id INT);');fails(fn()=>$e->step($s['id'],$public),'Changed live SQL is rejected before execution');check($called===0,'Changed SQL never executes');
        foreach([false,true] as $includesSql){
            [$root,$work,$zip,$offer]=fixture(0,$includesSql);
            $e=engine($root,$work,null,null,static function(){throw new RuntimeException('Synthetic failed login health check');});
            $s=$e->stage($zip,$offer,$public,[]);$id=$s['id'];$s=$e->begin($id,7,$public);
            for($step=0;$step<6&&$s['phase']!=='health';$step++)$s=$e->step($id,$public);
            check($s['phase']==='health','Recovery fixture entered health phase');
            fails(fn()=>$e->step($id,$public),'Injected health failure');
            $recover=recoveryTool($root,$work,$id);
            $marker=$root.'/storage/cache/application-update-maintenance.json';
            file_put_contents($marker,canonical(['run'=>$id]));
            file_put_contents($root.'/storage/upload-fixture.txt','operational data');
            if($includesSql){
                $result=$recover('--restore-code','RESTORE CODE');
                check($result['status']!==0&&str_contains($result['output'],'Database changes may have run')&&file_get_contents($root.'/app/example.php')==='new',
                    'CLI refused independent rollback after a completed migration.');
                // Even an inconsistent local journal must not make a signed SQL release eligible.
                $s=$e->state($id);$s['migration_index']=0;$s['migrations']=[];Engine::write($work.'/'.$id.'/state.json',$s);
                $result=$recover('--restore-code','RESTORE CODE');
                check($result['status']!==0&&str_contains($result['output'],'containing no migrations'),'CLI rejected SQL in the signed package.');
                continue;
            }
            $result=$recover('--restore-code','WRONG APPROVAL');
            check($result['status']!==0&&file_get_contents($root.'/app/example.php')==='new','Recovery still requires deliberate approval.');
            file_put_contents($marker,canonical(['run'=>str_repeat('0',32)]));
            $result=$recover('--restore-code','RESTORE CODE');
            check($result['status']!==0&&str_contains($result['output'],'another run')&&file_get_contents($root.'/app/example.php')==='new','Recovery rejects another run’s maintenance marker.');
            file_put_contents($marker,canonical(['run'=>$id]));
            $archive=$work.'/'.$id.'/release.zip';file_put_contents($archive,'tampered');
            $result=$recover('--restore-code','RESTORE CODE');
            check($result['status']!==0&&str_contains($result['output'],'does not match')&&file_get_contents($root.'/app/example.php')==='new','Recovery refuses an unverified package.');
            copy($zip,$archive);
            $result=$recover('--restore-code','RESTORE CODE');
            check($result['status']===0&&file_get_contents($root.'/app/example.php')==='old'&&is_file($marker),'Code-only health failure recovered prior code while retaining maintenance.');
            $result=$recover('--finish-code-recovery','CONFIRM RECOVERY');
            clearstatcache();
            check($result['status']===0&&!is_file($marker)&&$e->state($id)['phase']==='cancelled'&&$e->identity()['build']===1
                &&file_get_contents($root.'/storage/upload-fixture.txt')==='operational data','Recovery finalized the old build and preserved operational files.');
        }
        [$root,$work,$zip,$offer]=fixture();$e=engine($root,$work);$s=$e->stage($zip,$offer,$public,[]);$e->begin($s['id'],7,$public);$s=$e->state($s['id']);$s['migrations'][]='database/migrations/unsigned.sql';Engine::write($work.'/'.$s['id'].'/state.json',$s);fails(fn()=>$e->step($s['id'],$public),'Unsigned migration plan rejected');
        [$root,$work,$zip,$offer,$manifest,$payload]=fixture();$payload['app/example.php']='bad';$offer=makeZip($zip,$manifest,$payload);fails(fn()=>Package::inspect($zip,$public,$offer),'Signed manifest detects altered same-size payload');
        [$root,$work,$zip,$offer,$manifest,$payload]=fixture();$offer=makeZip($zip,$manifest,$payload,['payload/public/extra.txt'=>'unexpected']);fails(fn()=>Package::inspect($zip,$public,$offer),'Unlisted payload');
        [$root,$work,$zip,$offer,$manifest,$payload]=fixture(0,true);$payload['database/migrations/999_test.sql']='DROP TABLE incidents;';foreach($manifest['files'] as &$f)if(str_ends_with($f['path'],'.sql')){$f['size']=strlen($payload[$f['path']]);$f['sha256']=hash('sha256',$payload[$f['path']]);}unset($f);$offer=makeZip($zip,$manifest,$payload);fails(fn()=>Package::inspect($zip,$public,$offer),'Destructive migration requires manual workflow');
        [$root,$work,$zip,$offer]=fixture();$e=engine($root,$work);$s=$e->stage($zip,$offer,$public,[]);check($e->cancel($s['id'])['phase']==='cancelled'&&file_get_contents($root.'/app/example.php')==='old','Prepared update can be cancelled');fails(fn()=>$e->runPath('../escape'),'Run path containment');
        $encrypted=$temp.'/encrypted.zip';$z=new ZipArchive();$z->open($encrypted,ZipArchive::CREATE);$z->addFromString('database.sql','synthetic only');$z->setEncryptionName('database.sql',ZipArchive::EM_AES_256,'test-password');$z->close();Backups::verify($encrypted,'test-password');check(true,'Encrypted backup decrypt/CRC verification');fails(fn()=>Backups::verify($encrypted,'wrong'),'Wrong recovery password');
        $_SERVER['DOCUMENT_ROOT']=ROOT_PATH;App\Core\Config::$values=['updates.work_dir'=>$temp,'updates.public_root'=>ROOT_PATH];check(Service::directory()===realpath($temp),'Private work folder');App\Core\Config::$values['updates.work_dir']=ROOT_PATH;fails(fn()=>Service::directory(),'Public staging forbidden');
        echo "PASS $checks updater contract, filesystem, signature, backup-verification and recovery-state checks; no hosted writes or MySQL migration acceptance.\n";
    }finally{
        // Delete only the independently created disposable test directory.
        $real=realpath($temp);if($real&&str_starts_with($real,realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR.'opshub-update-test-')){$items=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($real,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);foreach($items as $item){if($item->isDir()&&!$item->isLink())rmdir($item->getPathname());else unlink($item->getPathname());}rmdir($real);}
    }
}
