<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/bootstrap.php';
require ROOT_PATH.'/plugins/pager-audio/src/MissingEntryRemoval.php';
use Plugins\PagerAudio\MissingEntryRemoval as Removal;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname=ema_smoke_ny_a;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$ddl=$pdo->query('SHOW CREATE TABLE pager_audio_files')->fetch(PDO::FETCH_NUM)[1];
$ddl=preg_replace('/^CREATE TABLE/','CREATE TEMPORARY TABLE',$ddl);$ddl=preg_replace('/^\s*CONSTRAINT[^\n]+\n/m','',$ddl);$ddl=preg_replace('/,\n\)/',"\n)",$ddl);$pdo->exec($ddl);
$sql=file_get_contents(ROOT_PATH.'/plugins/pager-audio/migrations/005_removed_missing_entries.sql');$sql=str_replace('CREATE TABLE','CREATE TEMPORARY TABLE',$sql);$pdo->exec($sql);$pdo->exec($sql);
check(true,'Migration structure applies and retries in disposable temporary table');
$insert=$pdo->prepare('INSERT INTO pager_audio_files(id,file_name,source_fingerprint,file_size,file_modified_at,status,source_deleted_at,incident_id,detected_at,created_at,updated_at) VALUES(?,?,?,10,NOW(),?,?,?,NOW(),NOW(),NOW())');
foreach([[1,'missing','2026-09-14 12:00:00',null],[2,'linked',null,99],[3,'missing','2026-09-14 12:00:00',99],[4,'missing',null,null]] as [$id,$status,$deleted,$incident])$insert->execute([$id,'test'.$id.'.mp3',hash('sha256',(string)$id),$status,$deleted,$incident]);
check(Removal::change($pdo,1,7,false),'Missing unlinked entry removed');
check(!Removal::change($pdo,1,7,false),'Repeat removal is idempotent');
check((int)$pdo->query('SELECT COUNT(*) FROM pager_audio_files p WHERE NOT EXISTS(SELECT 1 FROM pager_audio_removed_entries r WHERE r.audio_id=p.id)')->fetchColumn()===3,'Normal listing and count exclude removed entry');
check((int)$pdo->query('SELECT COUNT(*) FROM pager_audio_files p WHERE EXISTS(SELECT 1 FROM pager_audio_removed_entries r WHERE r.audio_id=p.id)')->fetchColumn()===1,'Removed listing retains entry');
check((int)$pdo->query('SELECT removed_by FROM pager_audio_removed_entries WHERE audio_id=1')->fetchColumn()===7,'Removal actor recorded');
foreach([2,3,4,999] as $id){$status=0;try{Removal::change($pdo,$id,7,false);}catch(App\Core\HttpException $e){$status=$e->status;}check($status===($id===999?404:409)&&!$pdo->inTransaction(),'Reject ineligible or missing ID '.$id);}
check((int)$pdo->query('SELECT COUNT(*) FROM pager_audio_files')->fetchColumn()===4,'All import records and fingerprints retained');
check(Removal::change($pdo,1,7,true),'Entry restored');
check(!Removal::change($pdo,1,7,true),'Repeat restore is idempotent');
check($pdo->query('SELECT status FROM pager_audio_files WHERE id=1')->fetchColumn()==='missing','Restore does not pretend audio exists');
$controller=file_get_contents(ROOT_PATH.'/plugins/pager-audio/src/Controllers/MissingEntryController.php');
check(str_contains($controller,'Auth::isSystemAdmin()')&&str_contains($controller,"Auth::requirePermission('pager_audio.manage')"),'Controller requires system admin and manage permission');
check(str_contains($controller,'Csrf::verify()')&&str_contains($controller,"Request::input('confirm')!=='1'"),'Server requires CSRF and explicit confirmation');
$view=file_get_contents(ROOT_PATH.'/plugins/pager-audio/Views/index.php');
check(str_contains($view,'name="confirm" value="1" required')&&str_contains($view,"\$showRemoved?'removed=1&':''"),'UI confirmation and removed-view pagination present');
