<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{BackupVault,Config,Database,Scheduler};
set_exception_handler(static function(Throwable $error):void{fwrite(STDERR,$error->getMessage()."\n");exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$tag=bin2hex(random_bytes(5));$file='fixture-'.$tag.'.txt';$root=ROOT_PATH.'/storage/document-library';if(!is_dir($root))mkdir($root,0700,true);file_put_contents($root.'/'.$file,'Document recovery fixture');$doc=0;
try{
    $pdo->prepare("INSERT INTO help_local_procedures(organization_id,title,body,status,updated_by,created_at,updated_at) VALUES(1,?,?,'draft',1,NOW(),NOW())")->execute(['Backup document '.$tag,'Fixture body']);$doc=(int)$pdo->lastInsertId();
    $q=$pdo->prepare('INSERT INTO document_library_files(document_id,organization_id,original_name,stored_name,mime_type,size_bytes,sha256,uploaded_by,created_at) VALUES(?,1,?,?,?,24,?,1,NOW())');$q->execute([$doc,'fixture.txt',$file,'text/plain',hash('sha256','Document recovery fixture')]);$q->execute([$doc,'missing.txt','missing-'.$tag.'.txt','text/plain',str_repeat('0',64)]);
    $result=BackupVault::create(1);$row=$pdo->query('SELECT * FROM core_backups WHERE id='.$result['id'])->fetch();$zip=new ZipArchive();$zip->open(BackupVault::path($row['file_token']));$zip->setPassword(BackupVault::password(1));if($zip->getFromName('storage/document-library/'.$file)!=='Document recovery fixture')throw new RuntimeException('Agency document file missing.');echo "PASS Agency archive includes owned Document Library attachment\n";
    $manifest=json_decode($zip->getFromName('manifest.json'),true,512,JSON_THROW_ON_ERROR);if(!in_array('storage/document-library/missing-'.$tag.'.txt',$manifest['missing_files'],true))throw new RuntimeException('Missing file not reported.');echo "PASS Missing referenced document reported in manifest\n";$zip->close();
    $pdo->exec("UPDATE scheduled_jobs SET is_enabled=1 WHERE job_key='core_weekly_backup'");$result=Scheduler::run('core_weekly_backup','manual',1);if(!in_array($result['status'],['success','completed_with_errors'],true))throw new RuntimeException('Core scheduler did not dispatch backup job.');echo "PASS Core backup dispatch works through existing scheduler\n";
}finally{if($doc)$pdo->exec('DELETE FROM help_local_procedures WHERE id='.$doc);unlink($root.'/'.$file);$pdo->exec("UPDATE scheduled_jobs SET is_enabled=0,allow_pseudo_cron=0 WHERE job_key='core_weekly_backup'");}
