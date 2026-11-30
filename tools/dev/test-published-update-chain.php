<?php
declare(strict_types=1);
// Actual signed artifacts and filesystem engine; backup/HTTP adapters are explicitly synthetic.
if(PHP_SAPI!=='cli'||$argc<3)throw new RuntimeException('Usage: php test-published-update-chain.php CLEAN.zip RELEASE_DIRECTORY [RELEASE_DIRECTORY ...]');
$source=dirname(__DIR__,2);
foreach(['Trust','Package','Engine'] as $class)require $source.'/app/Updates/'.$class.'.php';
use App\Updates\{Engine,Package,Trust};
$defaults=require $source.'/config/defaults.php';$key=base64_decode($defaults['updates']['public_key'],true);
if($key===false)throw new RuntimeException('Invalid public key');
$out=$source.'/outputs/published-chain-'.bin2hex(random_bytes(6));mkdir($out,0700);$root=$out.'/site';$work=$out.'/private';mkdir($root,0700);mkdir($work,0700);
$archive=new ZipArchive();if($archive->open($argv[1])!==true)throw new RuntimeException('Clean archive unavailable');
for($i=0;$i<$archive->numFiles;$i++){
 $name=$archive->getNameIndex($i);$parts=explode('/',str_replace('\\','/',$name));
 if(str_starts_with($name,'/')||str_contains($name,':')||in_array('..',$parts,true))throw new RuntimeException('Unsafe clean archive path');
}
if(!$archive->extractTo($root))throw new RuntimeException('Cannot extract isolated clean archive');$archive->close();
file_put_contents($root.'/config/app.php','<?php return ["synthetic"=>true];');
if(!is_dir($root.'/storage/uploads'))mkdir($root.'/storage/uploads',0700,true);
file_put_contents($root.'/storage/uploads/preserved.txt','Synthetic evidence preserved');
$protected=['config/app.php'=>hash_file('sha256',$root.'/config/app.php'),'storage/uploads/preserved.txt'=>hash_file('sha256',$root.'/storage/uploads/preserved.txt')];
if(is_file($root.'/.htaccess'))$protected['.htaccess']=hash_file('sha256',$root.'/.htaccess');
$backups=$health=0;$checks=0;
$engine=new Engine($root,$work,static function(string $dir)use(&$backups):array{
 ++$backups;$result=['verified'=>true];
 foreach(['database'=>'database-recovery.zip','site'=>'site-before.zip'] as $kind=>$name){file_put_contents($dir.'/'.$name,'SYNTHETIC adapter receipt only — not a database/site backup');$result[$kind.'_bytes']=filesize($dir.'/'.$name);$result[$kind.'_sha256']=hash_file('sha256',$dir.'/'.$name);}
 return $result;
},static function():never{throw new RuntimeException('This code-only chain test cannot apply SQL');},static function()use(&$health):void{++$health;});
$check=static function(bool $ok,string $why)use(&$checks):void{if(!$ok)throw new RuntimeException($why);++$checks;};
$offers=[];foreach(array_slice($argv,2) as $folder){$offer=Trust::feed((string)file_get_contents($folder.'/stable.json'),$key,0,time());$manifest=Package::inspect($folder.'/release.zip',$key,$offer);foreach($manifest['files'] as $file)if(str_ends_with($file['path'],'.sql'))throw new RuntimeException('Code-only test refuses SQL');$offers[]=[$folder,$offer,$manifest];}
if(count($offers)>1){try{$engine->stage($offers[1][0].'/release.zip',$offers[1][1],$key,[]);throw new LogicException('Expected exact-base rejection');}catch(RuntimeException $error){$check(!$error instanceof LogicException&&str_contains($error->getMessage(),'does not start'),'Cannot skip a required predecessor');}}
foreach($offers as [$folder,$offer,$manifest]){
 $check($engine->identity()['build']===$offer['base_build'],'Exact base before each package');
 $state=$engine->stage($folder.'/release.zip',$offer,$key,[]);$check($state['phase']==='staged','Signed package staged');
 $state=$engine->begin($state['id'],1,$key);
 for($step=0;$step<100&&$state['phase']!=='complete';$step++)$state=$engine->step($state['id'],$key);
 $check($state['phase']==='complete'&&$state['migrations']===[],'Code-only update completed');
 foreach($manifest['files'] as $file)$check(hash_file('sha256',$root.'/'.$file['path'])===$file['sha256'],'Final signed file hash: '.$file['path']);
 $check($engine->identity()['build']===$offer['build'],'Installed build advances only after health adapter');
 foreach($protected as $path=>$hash)$check(hash_file('sha256',$root.'/'.$path)===$hash,'Protected file preserved');
}
$check($backups===count($offers)&&$health===count($offers),'Separate backup and health adapter for every package');
$sourceZip=$out.'/committed-source.zip';$command=['git','-C',$source,'archive','--format=zip','--output='.$sourceZip,$manifest['source_commit']];
$process=proc_open($command,[['pipe','r'],['pipe','w'],['pipe','w']],$pipes);fclose($pipes[0]);$stdout=stream_get_contents($pipes[1]);$stderr=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);if(proc_close($process)!==0)throw new RuntimeException('Cannot verify target source: '.$stderr);
$committed=new ZipArchive();if($committed->open($sourceZip)!==true)throw new RuntimeException('Target archive invalid');
for($i=0;$i<$committed->numFiles;$i++){
 $name=$committed->getNameIndex($i);
 if($name==='app/release.json'||!Package::path($name)||str_ends_with(strtolower($name),'.sql')||preg_match('#^(?:modules/(?:epcr|developer-example)/|public/neris-actions-preview\.html$)#D',$name)||str_ends_with(strtolower($name),'.md')&&!preg_match('/^(?:licen[sc]e|notice|copying)(?:[-.]|$)/i',basename($name)))continue;
 $check(Package::matches($root.'/'.$name,hash('sha256',$committed->getFromIndex($i))),'Full committed distribution convergence: '.$name);
}
$committed->close();
echo "$checks published-artifact exact-base/filesystem chain checks passed. Backup and HTTP adapters are synthetic; no database, provider, hosting or production apply. Retained isolated fixtures: $out\n";
