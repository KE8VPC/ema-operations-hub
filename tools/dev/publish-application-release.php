<?php
declare(strict_types=1);
// Offline release publisher. No network, application bootstrap, database or deployment.
if(PHP_SAPI!=='cli')exit(2);
define('ROOT_PATH',dirname(__DIR__,2));
require ROOT_PATH.'/app/Updates/Trust.php';require ROOT_PATH.'/app/Updates/Package.php';
use App\Updates\{Trust,Package};
$options=getopt('',['key:','local','feed-for:','refresh-feed:','create-key:','base-ref:','target-ref:','base-build:','base-version:','baseline-manifest:','reconcile-baseline','build:','version:','package-url:','output:','notes:','reviewed-additive','expires:']);
if(isset($options['local'])&&(isset($options['package-url'])||isset($options['feed-for'])||isset($options['refresh-feed'])))throw new RuntimeException('Local packages do not use a package URL or feed action.');
$outside=static function(string $path):void{$parent=realpath(dirname($path));if(!$parent||str_starts_with(strtolower(str_replace('\\','/',$parent)).'/',strtolower(str_replace('\\','/',ROOT_PATH)).'/'))throw new RuntimeException('Keep signing keys outside the repository.');};
if(isset($options['create-key'])){$path=$options['create-key'];$outside($path);$keypair=sodium_crypto_sign_keypair();$secret=base64_encode(sodium_crypto_sign_secretkey($keypair));$handle=fopen($path,'xb');if(!$handle)throw new RuntimeException('Signing key target already exists.');chmod($path,0600);fwrite($handle,$secret);fclose($handle);echo 'Public key: '.base64_encode(sodium_crypto_sign_publickey($keypair))."\nPrivate key saved outside the repository; store it offline.\n";exit;}
if(isset($options['refresh-feed'])){
    if(!isset($options['key'],$options['output']))throw new RuntimeException('Supply --key and a new --output folder.');$outside($options['key']);
    $key=base64_decode(trim((string)file_get_contents($options['key'])),true);if($key===false||strlen($key)!==64)throw new RuntimeException('Invalid signing key.');$public=sodium_crypto_sign_publickey_from_secretkey($key);
    $old=Trust::json((string)file_get_contents($options['refresh-feed']));$feed=Trust::signed(base64_decode($old['payload'],true),base64_decode($old['signature'],true),$public);$feed['expires']=time()+604800;
    $payload=json_encode($feed,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$envelope=json_encode(['payload'=>base64_encode($payload),'signature'=>base64_encode(sodium_crypto_sign_detached($payload,$key))],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);Trust::feed($envelope,$public,0,time());
    if(file_exists($options['output'])||!mkdir($options['output'],0700,true))throw new RuntimeException('Choose a new output folder.');file_put_contents($options['output'].'/stable.json',$envelope);sodium_memzero($key);echo "Refreshed signed feed only; package URL and hash preserved. No upload performed.\n";exit;
}
if(isset($options['feed-for'])){
    foreach(['key','package-url','output'] as $field)if(!isset($options[$field])||!is_string($options[$field]))throw new RuntimeException('Missing --'.$field);
    $outside($options['key']);$key=base64_decode(trim((string)file_get_contents($options['key'])),true);if($key===false||strlen($key)!==64)throw new RuntimeException('Invalid signing key.');$public=sodium_crypto_sign_publickey_from_secretkey($key);
    $feed=Package::localOffer($options['feed-for'],$public,0);unset($feed['source']);$feed['package_url']=$options['package-url'];$feed['expires']=time()+604800;$feed['notes']=(string)($options['notes']??'');Trust::offer($feed,0,time());
    $payload=json_encode($feed,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$envelope=json_encode(['payload'=>base64_encode($payload),'signature'=>base64_encode(sodium_crypto_sign_detached($payload,$key))],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);Trust::feed($envelope,$public,0,time());
    if(file_exists($options['output'])||!mkdir($options['output'],0700,true))throw new RuntimeException('Choose a new output folder.');file_put_contents($options['output'].'/stable.json',$envelope);sodium_memzero($key);echo "Verified release-server feed for the existing signed ZIP; package bytes unchanged. No upload or deployment performed.\n";exit;
}
if(isset($options['local']))$options['package-url']='https://local-upload.invalid/release.zip';
foreach(['key','base-ref','base-build','base-version','build','version','package-url','output'] as $field)if(!isset($options[$field])||!is_string($options[$field]))throw new RuntimeException('Missing --'.$field);
$outside($options['key']);$key=base64_decode(trim((string)file_get_contents($options['key'])),true);if($key===false||strlen($key)!==64)throw new RuntimeException('Invalid signing key.');
$public=sodium_crypto_sign_publickey_from_secretkey($key);
$base=$options['base-ref'];$target=$options['target-ref']??'HEAD';foreach([$base,$target] as $ref)if(!preg_match('/^(?:HEAD|[a-f0-9]{7,40})$/D',$ref))throw new RuntimeException('Use commit hashes or HEAD.');
$git=static function(array $args,bool $allowMissing=false):?string{$pipes=[];$p=proc_open(array_merge(['git','-C',ROOT_PATH],$args),[['pipe','r'],['pipe','w'],['pipe','w']],$pipes);if(!is_resource($p))throw new RuntimeException('Git could not start.');fclose($pipes[0]);$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$status=proc_close($p);if($status!==0){if($allowMissing)return null;throw new RuntimeException('Git source operation failed.');}return $out;};
$base=trim($git(['rev-parse','--verify',$base.'^{commit}']));$target=trim($git(['rev-parse','--verify',$target.'^{commit}']));
$baseline=[];$baselinePaths=(array)($options['baseline-manifest']??[]);
foreach($baselinePaths as $baselinePath){$inventory=json_decode((string)file_get_contents($baselinePath),true,32,JSON_THROW_ON_ERROR);$entries=$inventory['files']??$inventory;if(!is_array($entries)||!array_is_list($entries))throw new RuntimeException('Invalid deployed baseline inventory.');foreach($entries as $entry){$knownAbsent=is_array($entry)&&isset($options['reconcile-baseline'])&&array_key_exists('sha256',$entry)&&$entry['sha256']===null;if(!is_array($entry)||!is_string($entry['path']??null)||(!$knownAbsent&&(!is_string($entry['sha256']??null)||!preg_match('/^[a-f0-9]{64}$/D',$entry['sha256']))))throw new RuntimeException('Invalid deployed baseline digest.');$baseline[$entry['path']]=$entry['sha256'];}}
$baseBuild=filter_var($options['base-build'],FILTER_VALIDATE_INT);$build=filter_var($options['build'],FILTER_VALIDATE_INT);if(!$baseBuild||!$build||$build<=$baseBuild)throw new RuntimeException('Build IDs must increase.');
foreach(['base-version','version'] as $field)if(!preg_match('/^\d+\.\d+\.\d+$/D',$options[$field]))throw new RuntimeException('Numeric versions required.');
if(version_compare($options['version'],$options['base-version'],'<'))throw new RuntimeException('Do not publish version downgrades.');
Trust::url($options['package-url']);
$sourceArchives=[];$sourceTemporary=[];
register_shutdown_function(static function()use(&$sourceArchives,&$sourceTemporary):void{foreach($sourceArchives as $zip)$zip->close();foreach($sourceTemporary as $path)if(is_file($path))unlink($path);});
$sourceArchive=static function(string $ref)use(&$sourceArchives,&$sourceTemporary,$git):ZipArchive{
    if(isset($sourceArchives[$ref]))return $sourceArchives[$ref];
    $path=tempnam(sys_get_temp_dir(),'opshub-source-');if($path===false)throw new RuntimeException('Source archive unavailable.');$sourceTemporary[]=$path;chmod($path,0600);
    $git(['archive','--format=zip','--output='.$path,$ref]);$zip=new ZipArchive();if($zip->open($path)!==true)throw new RuntimeException('Source archive invalid.');return $sourceArchives[$ref]=$zip;
};
$readSource=static function(string $ref,string $name,bool $optional=false)use($sourceArchive):?string{
    $zip=$sourceArchive($ref);$index=$zip->locateName($name);
    if($index===false){if($optional)return null;throw new RuntimeException('Committed file unavailable: '.$name);}
    $zip->getExternalAttributesIndex($index,$system,$attributes);$kind=($attributes>>16)&0170000;if(!in_array($kind,[0,0100000],true))throw new RuntimeException('Source is not a regular file: '.$name);
    $data=$zip->getFromIndex($index);if(!is_string($data))throw new RuntimeException('Source file unavailable.');return $data;
};
$coreSource=$readSource($target,'app/Core/Migrations.php');if(!preg_match("/APP_VERSION\\s*=\\s*'([^']+)'/",$coreSource,$versionMatch)||$versionMatch[1]!==$options['version'])throw new RuntimeException('Release version must match the target application source.');
$distributionPath=static function(string $name):bool{
    return Package::path($name)&&!preg_match('#^(?:modules/(?:epcr|developer-example)/|public/neris-actions-preview\.html$)#D',$name)
        &&(!str_ends_with(strtolower($name),'.md')||preg_match('/^(?:licen[sc]e|notice|copying)(?:[-.]|$)/i',basename($name)));
};
$files=[];$payload=[];$reconciledPayload=[];$changes=trim($git(['diff','--no-renames','--name-status',$base,$target]));
if(isset($options['reconcile-baseline'])){
    if(!$baselinePaths)throw new RuntimeException('Baseline reconciliation requires an explicit reviewed inventory.');
    foreach(explode("\n",trim($git(['diff','--name-only',$base,$target]))) as $changedPath)if(preg_match('#^(?:database/migrations/|(?:modules|plugins)/[^/]+/migrations/).+\.sql$#iD',$changedPath))throw new RuntimeException('Code-only reconciliation cannot change SQL migrations. Use a separately reviewed schema release.');
    $changes=[];
        $zip=$sourceArchive($target);$baseArchive=$sourceArchive($base);
        for($i=0;$i<$zip->numFiles;$i++){
            $name=$zip->getNameIndex($i);
            if($name==='app/release.json'||!$distributionPath($name)||str_ends_with(strtolower($name),'.sql'))continue;
            $zip->getExternalAttributesIndex($i,$system,$attributes);$kind=($attributes>>16)&0170000;if(!in_array($kind,[0,0100000],true))throw new RuntimeException('Source is not a regular file: '.$name);
            if(!array_key_exists($name,$baseline)&&$baseArchive->locateName($name)!==false)throw new RuntimeException('Reviewed baseline does not cover: '.$name);
            $data=$readSource($target,$name);$before=$baseline[$name]??null;
            if($before!==hash('sha256',$data)){$changes[]='M'."\t".$name;$reconciledPayload[$name]=$data;}
        }
    $changes=implode("\n",$changes);
}
foreach($changes===''?[]:explode("\n",$changes) as $line){$parts=explode("\t",$line);if(count($parts)!==2)throw new RuntimeException('Unsupported Git filename.');[$status,$name]=$parts;
    if($name==='app/release.json')continue;
    $runtime=preg_match('#^(?:app|modules|plugins|public|themes|config)/|^database/migrations/|^(?:index\.php|robots\.txt|site\.webmanifest)$#D',$name);
    if(!$runtime)continue;
    if(preg_match('#^(?:modules/(?:epcr|developer-example)/|public/neris-actions-preview\.html$)#D',$name)||str_ends_with(strtolower($name),'.md')&&!preg_match('/^(?:licen[sc]e|notice|copying)(?:[-.]|$)/i',basename($name)))continue;
    if(!$distributionPath($name)||$status==='D')throw new RuntimeException('This change requires a manual update: '.$name);
    if(isset($options['reconcile-baseline'])){$data=$reconciledPayload[$name];$before=$baseline[$name]??null;}
    else{$data=$readSource($target,$name);$previous=$readSource($base,$name,true);$before=$previous===null?null:($baseline[$name]??hash('sha256',$previous));}
    $payload[$name]=$data;$files[]=['path'=>$name,'size'=>strlen($data),'sha256'=>hash('sha256',$data),'previous_sha256'=>$before];
}
$name='app/release.json';$previous=json_encode(['build'=>$baseBuild,'version'=>$options['base-version']],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$data=json_encode(['build'=>$build,'version'=>$options['version']],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$payload[$name]=$data;$files[]=['path'=>$name,'size'=>strlen($data),'sha256'=>hash('sha256',$data),'previous_sha256'=>hash('sha256',$previous)];
// Install new dependencies before replacing controllers that may need them to resume.
usort($files,static fn($a,$b)=>(int)($a['previous_sha256']!==null)<=>(int)($b['previous_sha256']!==null)?:strcmp($a['path'],$b['path']));
$manifest=['format'=>'opshub-release-v1','base_build'=>$baseBuild,'build'=>$build,'version'=>$options['version'],'source_commit'=>$target,'notes'=>(string)($options['notes']??''),'min_php'=>'8.2','min_mysql'=>'8.0','migrations_reviewed_additive'=>isset($options['reviewed-additive']),'files'=>$files];
foreach($payload as $name=>$data)if(str_ends_with(strtolower($name),'.php')){
    $pipes=[];$process=proc_open([PHP_BINARY,'-n','-l'],[['pipe','r'],['pipe','w'],['pipe','w']],$pipes);if(!is_resource($process))throw new RuntimeException('PHP syntax checking is unavailable.');fwrite($pipes[0],$data);fclose($pipes[0]);$lint=stream_get_contents($pipes[1]);$lintError=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);if(proc_close($process)!==0)throw new RuntimeException('Release PHP syntax failed: '.$name);
}
$raw=json_encode($manifest,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$out=$options['output'];if(file_exists($out)||!mkdir($out,0700,true))throw new RuntimeException('Choose a new output directory.');
$path=$out.'/release.zip';$zip=new ZipArchive();if($zip->open($path,ZipArchive::CREATE|ZipArchive::EXCL)!==true)throw new RuntimeException('Cannot create release ZIP.');
$entries=['manifest.json'=>$raw,'manifest.sig'=>sodium_crypto_sign_detached($raw,$key)];foreach($payload as $name=>$data)$entries['payload/'.$name]=$data;
foreach($entries as $name=>$data){if(!$zip->addFromString($name,$data)||!$zip->setExternalAttributesName($name,ZipArchive::OPSYS_UNIX,0100644<<16))throw new RuntimeException('Cannot add signed release entry.');}if(!$zip->close())throw new RuntimeException('Cannot finalize release.');
$now=time();$expires=isset($options['expires'])?(int)$options['expires']:$now+604800;
$feed=['format'=>'opshub-feed-v1','base_build'=>$baseBuild,'build'=>$build,'version'=>$options['version'],'sequence'=>$build,'expires'=>$expires,'package_url'=>$options['package-url'],'package_bytes'=>filesize($path),'package_sha256'=>hash_file('sha256',$path),'manifest_sha256'=>hash('sha256',$raw),'notes'=>(string)($options['notes']??'')];
$feedPayload=json_encode($feed,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$envelope=json_encode(['payload'=>base64_encode($feedPayload),'signature'=>base64_encode(sodium_crypto_sign_detached($feedPayload,$key))],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
Trust::feed($envelope,$public,0,$now);Package::inspect($path,$public,$feed);
$numberedName='opshub-update-'.$baseBuild.'-to-'.$build.'.zip';
if(!copy($path,$out.'/'.$numberedName)||!hash_equals($feed['package_sha256'],hash_file('sha256',$out.'/'.$numberedName)))throw new RuntimeException('Numbered release copy failed.');
if(!isset($options['local']))file_put_contents($out.'/stable.json',$envelope);file_put_contents($out.'/manifest.json',$raw);file_put_contents($out.'/publication.json',json_encode(['source_commit'=>$target,'base_commit'=>$base,'base_build'=>$baseBuild,'build'=>$build,'workflow'=>isset($options['local'])?'local':'server','public_key'=>base64_encode($public),'zip_sha256'=>$feed['package_sha256']],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));sodium_memzero($key);
echo 'Verified signed release: '.$out.(isset($options['local'])?"\nPlace release.zip in the installation /updates folder and inspect it in Application updates. No feed was created.":"\nPublish release.zip at the specified HTTPS URL, then publish stable.json last.")." No upload or deployment performed.\n";
