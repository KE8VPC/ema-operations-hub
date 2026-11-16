<?php
declare(strict_types=1);
// Independent CLI inspection and code recovery; no application bootstrap.
if(PHP_SAPI!=='cli')exit(2);
$root=dirname(__DIR__);$args=getopt('',['work-dir:','run:','restore-code','finish-code-recovery','approval:']);
if(!isset($args['work-dir'],$args['run'])||!preg_match('/^[a-f0-9]{32}$/D',$args['run']))throw new RuntimeException('Supply --work-dir and --run.');
$work=realpath($args['work-dir']);if(!$work||is_link($args['work-dir'])||str_starts_with(strtolower(str_replace('\\','/',$work)).'/',strtolower(str_replace('\\','/',$root)).'/'))throw new RuntimeException('Use the original private update folder outside the application.');
require $root.'/app/Updates/Trust.php';require $root.'/app/Updates/Package.php';require $root.'/app/Updates/Engine.php';
$run=$work.'/'.$args['run'];if(is_link($run))throw new RuntimeException('Linked run directory.');$file=$run.'/state.json';
$readState=static function()use($file,$args):array{
    if(is_link($file)||!is_file($file))throw new RuntimeException('Recovery journal unavailable.');
    $state=App\Updates\Trust::json((string)file_get_contents($file));
    if(($state['id']??null)!==$args['run'])throw new RuntimeException('Recovery journal belongs to another run.');
    return $state;
};
$state=$readState();
echo 'Run '.$state['id'].'; phase '.$state['phase'].'; copied '.$state['copy_index'].'/'.count($state['manifest']['files']).'; completed migrations '.$state['migration_index']."\n";
echo 'Recovery files: '.$run."\n";
if(!isset($args['restore-code'])&&!isset($args['finish-code-recovery'])){echo "Read-only inspection. If any migration may have run, coordinate database restoration before code recovery.\n";exit;}
if(($args['approval']??'')!==(isset($args['finish-code-recovery'])?'CONFIRM RECOVERY':'RESTORE CODE'))throw new RuntimeException('Review the run, then explicitly pass --approval="RESTORE CODE".');
$worker=$work.'/worker.lock';if(is_link($worker))throw new RuntimeException('Linked worker lock.');$workerLock=fopen($worker,'c');if(!$workerLock||!flock($workerLock,LOCK_EX|LOCK_NB))throw new RuntimeException('An update action is running.');
$lock=null;
try{
    $global=$root.'/storage/cache/application-update.lock';if(is_link($global))throw new RuntimeException('Linked installation lock.');
    $lock=fopen($global,'c');if(!$lock||!flock($lock,LOCK_EX|LOCK_NB))throw new RuntimeException('Requests or jobs are still running.');
    $state=$readState();
    if($state['phase']==='complete')throw new RuntimeException('Completed installations require a separate recovery review.');
    if($state['migration_index']!==0||$state['inflight']!==null)throw new RuntimeException('Database changes may have run. Use the recovery guide before restoring code.');
    if($state['phase']==='health'||($state['failed_phase']??'')==='health'){
        $defaults=require $root.'/config/defaults.php';
        $local=require $root.'/config/app.php';
        $key=base64_decode((string)($local['updates']['public_key']??$defaults['updates']['public_key']??''),true);
        if($key===false||strlen($key)!==32)throw new RuntimeException('The trusted signing key is unavailable.');
        $manifest=App\Updates\Package::inspect($run.'/release.zip',$key,$state['offer']);
        if($state['migrations']!==[]||$manifest!==$state['manifest']
            ||array_filter($manifest['files'],static fn(array $file):bool=>str_ends_with(strtolower($file['path']),'.sql'))){
            throw new RuntimeException('Code-only recovery requires a verified release containing no migrations.');
        }
    }
    $marker=$root.'/storage/cache/application-update-maintenance.json';
    if(is_link($marker))throw new RuntimeException('Linked maintenance marker.');
    if(is_file($marker)){
        $value=json_decode((string)file_get_contents($marker),true,8,JSON_THROW_ON_ERROR);
        if(($value['run']??'')!==$state['id'])throw new RuntimeException('Maintenance belongs to another run.');
    }
    if(isset($args['finish-code-recovery'])){
        foreach($state['manifest']['files'] as $entry)if(!App\Updates\Package::matches(App\Updates\Package::destination($root,$entry['path']),$entry['previous_sha256']))throw new RuntimeException('Prior baseline is not fully restored; do not reopen yet.');
        $state['phase']='cancelled';$state['error']='Operator verified original code baseline; no migrations ran.';App\Updates\Engine::write($file,$state);if(is_file($marker)&&!unlink($marker))throw new RuntimeException('Maintenance marker could not be cleared.');echo "Original baseline verified; run cancelled and maintenance cleared.\n";exit;
    }
    $added=[];
    foreach($state['manifest']['files'] as $index=>$entry){$dest=App\Updates\Package::destination($root,$entry['path']);
        if($entry['previous_sha256']===null){if(file_exists($dest))$added[]=$entry['path'];continue;}
        $before=$run.'/before/'.$index;if(is_link($before)||!App\Updates\Package::matches($before,$entry['previous_sha256']))throw new RuntimeException('Recovery file is missing or damaged.');
        if(App\Updates\Package::matches($dest,$entry['previous_sha256']))continue;
        if(!App\Updates\Package::matches($dest,$entry['sha256']))throw new RuntimeException('Destination was changed outside this update.');
        $temp=dirname($dest).'/.opshub-recovery-'.$state['id'];if(is_link($temp)||!copy($before,$temp)||!chmod($temp,is_file($dest)?fileperms($dest)&0777:0644)||!rename($temp,$dest))throw new RuntimeException('Code recovery failed.');
    }
    $state['phase']='recovery_required';$state['error']=$added?'Prior files restored. Added files require manual inspection/removal before reopening: '.implode(', ',$added):'Prior files restored. Verify application and then deliberately remove the maintenance marker to reopen.';
    App\Updates\Engine::write($file,$state);echo $state['error']."\nMaintenance was not cleared. No operational data or new files were deleted.\n";
}finally{if(is_resource($lock)){flock($lock,LOCK_UN);fclose($lock);}flock($workerLock,LOCK_UN);fclose($workerLock);}
