<?php
declare(strict_types=1);
define('OPSHUB_CLEANUP_TEST',true);
require dirname(__DIR__,2).'/opshub-cleanup-once-20261010.php';
$root=sys_get_temp_dir().'/opshub-cleanup-'.bin2hex(random_bytes(6));
mkdir($root.'/public/assets/vendor/tinymce',0777,true);mkdir($root.'/storage/cache',0777,true);mkdir($root.'/config',0777,true);
$a='public/assets/vendor/tinymce/old.ts';$b='public/assets/vendor/tinymce/other.ts';
file_put_contents($root.'/'.$a,'original A');file_put_contents($root.'/'.$b,'original B');file_put_contents($root.'/config/app.php','retain secret');
$manifest=[$a=>hash('sha256','original A'),$b=>hash('sha256','original B')];$marker=$root.'/storage/cache/obsolete-source-cleanup-20261010.done';
$n=0;function check(bool $ok,string $message):void{global $n;if(!$ok)throw new RuntimeException($message);$n++;}
function blocked(callable $work):bool{try{$work();return false;}catch(RuntimeException){return true;}}
try{
$x=OpshubObsoleteFileCleanup::inspect($root,$manifest);check(count($x['files'])===2&&!$x['blocked'],'Originals ready');check(is_file($root.'/'.$a),'Preview cannot delete');
file_put_contents($root.'/'.$b,'modified');check(blocked(fn()=>OpshubObsoleteFileCleanup::run($root,$manifest,$marker)),'Changed file blocked');check(is_file($root.'/'.$a)&&!is_file($marker),'Preflight avoids partial deletion');
check(blocked(fn()=>OpshubObsoleteFileCleanup::inspect($root,['config/app.php'=>hash('sha256','retain secret')])),'Config path blocked');
check(blocked(fn()=>OpshubObsoleteFileCleanup::inspect($root,['public/assets/vendor/tinymce/../old.ts'=>hash('sha256','original A')])),'Traversal blocked');
check(blocked(fn()=>OpshubObsoleteFileCleanup::run($root,$manifest,$root.'/wrong.done')),'Marker scope blocked');
file_put_contents($root.'/'.$b,'original B');unlink($root.'/'.$b);
$x=OpshubObsoleteFileCleanup::inspect($root,$manifest);check($x['missing']===1,'Missing file tolerated');
$x=OpshubObsoleteFileCleanup::run($root,$manifest,$marker);check($x['deleted']===1&&$x['already_absent']===1,'Exact cleanup succeeded');check(!file_exists($root.'/'.$a)&&is_file($marker),'Completion marker saved');check(file_get_contents($root.'/config/app.php')==='retain secret','Unrelated data retained');
check(blocked(fn()=>OpshubObsoleteFileCleanup::run($root,$manifest,$marker)),'Second run blocked');
echo "$n obsolete cleanup checks passed.\n";
}finally{
foreach([$root.'/'.$a,$root.'/'.$b,$root.'/config/app.php',$marker,$marker.'.lock'] as $p)if(is_file($p))unlink($p);
foreach(['/public/assets/vendor/tinymce','/public/assets/vendor','/public/assets','/public','/storage/cache','/storage','/config',''] as $p)rmdir($root.$p);
}
