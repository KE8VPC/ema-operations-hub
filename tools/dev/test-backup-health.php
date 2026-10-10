<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{BackupHealth,Config,Database};
set_exception_handler(static function(Throwable $error):void{fwrite(STDERR,$error->getMessage()."\n");exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$token=bin2hex(random_bytes(16));$path=ROOT_PATH.'/storage/backups/'.$token.'.zip';file_put_contents($path,'fixture');$count=0;
function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
$pdo->beginTransaction();try{
    $pdo->exec('DELETE FROM core_backups');$row=BackupHealth::check($pdo);check($row[1]==='No backup yet'&&!$row[2],'Health shows no backup without a saved copy');
    $pdo->prepare("INSERT INTO core_backups(scope,file_token,byte_size,sha256,summary_json,created_at) VALUES('site',?,7,?,'{}',NOW())")->execute([$token,hash('sha256','fixture')]);$id=(int)$pdo->lastInsertId();check(BackupHealth::check($pdo)[2],'Health shows saved backup date');
    $pdo->exec("UPDATE core_backups SET summary_json='{\"missing_files\":[\"missing.pdf\"]}' WHERE id=$id");check(!BackupHealth::check($pdo)[2],'Referenced missing files need review');
    $pdo->exec("UPDATE core_backups SET summary_json='{}',created_at=DATE_SUB(NOW(),INTERVAL 8 DAY) WHERE id=$id");$pdo->exec("UPDATE scheduled_jobs SET is_enabled=1 WHERE job_key='core_weekly_backup'");check(!BackupHealth::check($pdo)[2],'Enabled weekly backup overdue needs attention');
    $pdo->exec("UPDATE scheduled_jobs SET is_enabled=0 WHERE job_key='core_weekly_backup'");check(BackupHealth::check($pdo)[2],'Manual backup date does not imply automatic scheduling enabled');
    unlink($path);check(!BackupHealth::check($pdo)[2],'Missing stored archive needs attention');
}finally{$pdo->rollBack();if(is_file($path))unlink($path);}
echo "$count backup health checks passed.\n";
