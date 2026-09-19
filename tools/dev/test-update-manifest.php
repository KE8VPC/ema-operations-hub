<?php
declare(strict_types=1);
require __DIR__.'/UpdateManifest.php';
use Ema\Development\UpdateManifest;
$count = 0;
function check(bool $ok, string $name): void { global $count; if (!$ok) throw new RuntimeException($name); ++$count; echo "PASS $name\n"; }
$base = ['format'=>'ema-development-update-v1','base_version'=>'1.3.42','target_version'=>'1.3.43',
    'files'=>[['path'=>'app/Core/Example.php','size'=>100,'sha256'=>str_repeat('a',64),'previous_sha256'=>null]]];
check(UpdateManifest::validate($base,'1.3.42')['file_count'] === 1, 'Valid new-file manifest');
$overwrite=$base; $overwrite['files'][0]['previous_sha256']=str_repeat('b',64);
check(UpdateManifest::validate($overwrite,'1.3.42')['expanded_bytes']===100,'Overwrite carries previous hash');
$cases=[];
foreach (['../app/a.php','/app/a.php','C:/app/a.php','app\\a.php','app/../a.php','config/app.php','storage/a.php','app/storage/a.php','app/CON.php','app/a.php.','app/.env','app/a.php:stream'] as $path) {
    $m=$base; $m['files'][0]['path']=$path; $cases['Reject '.$path]=$m;
}
foreach (['format'=>'zip','base_version'=>'1.3.41','target_version'=>'1.3.42'] as $key=>$value) { $m=$base; $m[$key]=$value; $cases['Reject '.$key]=$m; }
$m=$base; $m['delete']=['app/a.php']; $cases['Reject deletion directive']=$m;
$m=$base; $m['files']=[]; $cases['Reject empty manifest']=$m;
$m=$base; $m['files'][]=$m['files'][0]; $m['files'][1]['path']='app/core/example.php'; $cases['Reject case collision']=$m;
foreach (['size'=>-1,'sha256'=>'bad','previous_sha256'=>'','extra'=>'script'] as $key=>$value) { $m=$base; $m['files'][0][$key]=$value; $cases['Reject file '.$key]=$m; }
$m=$base; $m['files'][0]['size']=21*1024*1024; $cases['Reject large file']=$m;
$m=$base; $m['files']=array_fill(0,2001,$base['files'][0]); $cases['Reject file count']=$m;
$m=$base; $m['files']=[]; for($i=0;$i<6;$i++) {$f=$base['files'][0];$f['path']="assets/file$i.bin";$f['size']=20*1024*1024;$m['files'][]=$f;} $cases['Reject expanded size']=$m;
foreach($cases as $label=>$manifest) { $rejected=false; try {UpdateManifest::validate($manifest,'1.3.42');} catch(InvalidArgumentException){$rejected=true;} check($rejected,$label); }
echo "$count checks passed. No archives extracted or application files changed.\n";
