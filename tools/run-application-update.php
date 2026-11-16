<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit(2);
define('OPSHUB_UPDATE_WORKER',true);
require dirname(__DIR__).'/app/bootstrap.php';
$options=getopt('',['run:','continue-approved','approval:','automatic']);
if(isset($options['automatic'])){
    if(count($options)!==1)throw new RuntimeException('Use --automatic by itself.');
    if(!App\Updates\Service::automaticEnabled())throw new RuntimeException('Automatic code updates are off in local configuration.');
    App\Core\ApplicationUpdateQueue::assertNoPending();
    $owner=App\Core\Config::get('updates.automatic_owner_id',0);
    if(!is_int($owner)||$owner<1)throw new RuntimeException('Configure the account ID responsible for automatic updates.');
    $admin=App\Core\Database::connection()->prepare("SELECT 1 FROM users u JOIN user_roles ur ON ur.user_id=u.id JOIN roles r ON r.id=ur.role_id WHERE u.id=? AND u.is_active=1 AND r.slug='system-admin'");
    $admin->execute([$owner]);
    if(!$admin->fetchColumn())throw new RuntimeException('The configured automatic update account must be an active Site Administrator.');
    $run=App\Updates\Service::active();
    if(!$run||in_array($run['phase'],['complete','cancelled'],true)){
        $offer=App\Updates\Service::check();
        $installed=App\Updates\Service::engine()->identity()['build'];
        if($offer['build']<=$installed){echo "No newer release.\n";exit;}
        if($offer['base_build']!==$installed)throw new RuntimeException('This release requires an intermediate build.');
        $run=App\Updates\Service::stage(true);
    }
    if(empty($run['automatic'])||!in_array($run['phase'],['staged','backup','copy','migrate','health'],true))throw new RuntimeException('Review the active update on the Application updates page.');
    if(function_exists('set_time_limit'))set_time_limit(0);
    if($run['phase']==='staged'){
        if($run['offer']['expires']<time()){
            App\Updates\Service::action('cancel',$run['id'],$owner,true);
            echo "Expired automatic preview cancelled. The next run will check again.\n";exit;
        }
        $run=App\Updates\Service::action('begin',$run['id'],$owner,true);
    }
    while(in_array($run['phase'],['backup','copy','migrate','health'],true)){
        $run=App\Updates\Service::action('step',$run['id'],$owner,true);
    }
    echo 'Installed build '.$run['offer']['build']." with verified backups.\n";
    exit;
}
$run=App\Updates\Service::active();if(!$run||($options['run']??'')!==$run['id'])throw new RuntimeException('Supply the current approved run ID.');
echo 'Phase: '.$run['phase'].'; files '.$run['copy_index'].'/'.count($run['manifest']['files']).'; migrations '.$run['migration_index']."\n";
if(!isset($options['continue-approved'])){echo "Read-only status. This tool cannot approve a prepared release.\n";exit;}
if(($options['approval']??'')!=='CONTINUE APPROVED UPDATE'||empty($run['owner'])||empty($run['approved_at'])||!in_array($run['phase'],['backup','copy','migrate','health'],true))throw new RuntimeException('Only a previously approved active run can continue, with --approval="CONTINUE APPROVED UPDATE".');
if(function_exists('set_time_limit'))set_time_limit(0);
while(in_array($run['phase'],['backup','copy','migrate','health'],true)){$run=App\Updates\Service::action('step',$run['id'],(int)$run['owner']);echo $run['phase'].'; files '.$run['copy_index'].'; migrations '.$run['migration_index']."\n";}
