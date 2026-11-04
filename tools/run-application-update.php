<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit(2);
define('OPSHUB_UPDATE_WORKER',true);
require dirname(__DIR__).'/app/bootstrap.php';
$options=getopt('',['run:','continue-approved','approval:']);
$run=App\Updates\Service::active();if(!$run||($options['run']??'')!==$run['id'])throw new RuntimeException('Supply the current approved run ID.');
echo 'Phase: '.$run['phase'].'; files '.$run['copy_index'].'/'.count($run['manifest']['files']).'; migrations '.$run['migration_index']."\n";
if(!isset($options['continue-approved'])){echo "Read-only status. This tool cannot approve a prepared release.\n";exit;}
if(($options['approval']??'')!=='CONTINUE APPROVED UPDATE'||empty($run['owner'])||empty($run['approved_at'])||!in_array($run['phase'],['backup','copy','migrate','health'],true))throw new RuntimeException('Only a previously approved active run can continue, with --approval="CONTINUE APPROVED UPDATE".');
if(function_exists('set_time_limit'))set_time_limit(0);
while(in_array($run['phase'],['backup','copy','migrate','health'],true)){$run=App\Updates\Service::action('step',$run['id'],(int)$run['owner']);echo $run['phase'].'; files '.$run['copy_index'].'; migrations '.$run['migration_index']."\n";}
