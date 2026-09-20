<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);
$migrator=(string)file_get_contents($root.'/app/Core/ModuleMigrator.php');
$layout=(string)file_get_contents($root.'/app/Views/layouts/app.php');
$home=(string)file_get_contents($root.'/app/Controllers/HomeController.php');
$modules=(string)file_get_contents($root.'/app/Controllers/ModuleController.php');
$registry=(string)file_get_contents($root.'/app/Core/ModuleRegistry.php');
$count=0;
function checkUpdate(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
checkUpdate(str_contains($migrator,'bool $verifyChecksums=true'),'Full checksum verification remains the default');
checkUpdate(str_contains($migrator,'$verifyChecksums&&!hash_equals'),'Fast mode skips hashing but not ledger comparison');
checkUpdate(str_contains($layout,'ModuleMigrator::pending($module,false)'),'Global administrator badge uses fast pending mode');
checkUpdate(str_contains($home,'ModuleMigrator::pending($module,false)'),'Dashboard administrative notice uses fast pending mode');
checkUpdate(str_contains($modules,'ModuleMigrator::pending($module)'),'Modules administration uses full checksum verification');
checkUpdate(str_contains($registry,'ModuleMigrator::pending($module)'),'Module activation uses full checksum verification');
checkUpdate(str_contains($migrator,"Applied module migration is missing from disk"),'Fast and full modes reject missing applied migrations');
echo "$count update-status performance checks passed. Static evidence; hosted timing remains required.\n";
