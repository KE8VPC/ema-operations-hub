<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,HttpException,ModuleRegistry,Session};
use Plugins\PagerAudio\FilenameProfiles;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable database only');
$pdo=Database::connection();$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);ModuleRegistry::activate('pager-audio',1);ModuleRegistry::boot();
foreach(['pager_audio_files','pager_mp3_rules','app_settings','audit_logs'] as $table){$ddl=$pdo->query('SHOW CREATE TABLE `'.$table.'`')->fetch(PDO::FETCH_NUM)[1];$ddl=preg_replace('/^CREATE TABLE/','CREATE TEMPORARY TABLE',$ddl);$ddl=preg_replace('/^\s*CONSTRAINT[^\n]+\n/m','',$ddl);$ddl=preg_replace('/,\n\)/',"\n)",$ddl);$pdo->exec($ddl);}
$profiles=FilenameProfiles::defaults();$profiles[0]['enabled']=0;$profiles[1]['enabled']=1;$profiles[1]['receiver']='Testtop';$pdo->prepare('INSERT INTO app_settings(setting_key,setting_value,updated_at) VALUES(?,?,NOW())')->execute([FilenameProfiles::KEY,json_encode($profiles)]);
$pdo->prepare("INSERT INTO pager_mp3_rules(filename_key,display_name,organization_id,page_action,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,'auto_create',1,1,NOW(),NOW())")->execute(['Wayne Twp FD-EMS','Wayne fixture',$admin['organization_id']]);
$pdo->prepare("INSERT INTO pager_audio_files(file_name,source_fingerprint,file_size,file_modified_at,status,detected_at,created_at,updated_at) VALUES(?,?,100,NOW(),'malformed',NOW(),NOW(),NOW())")->execute(['Wayne_Twp_FD-EMS_2026-10-09_19-23-51_Testtop_c872c5.mp3',str_repeat('a',64)]);$id=(int)$pdo->lastInsertId();$before=(int)$pdo->query('SELECT COUNT(*) FROM incidents')->fetchColumn();
register_shutdown_function(static function()use($pdo,$id,$before):void{$row=$pdo->query('SELECT * FROM pager_audio_files WHERE id='.$id)->fetch();if(!$row||$row['status']!=='review'||$row['paged_at']!=='2026-10-09 19:23:51'||!$row['organization_id']||$row['incident_id']!==null||$row['source_fingerprint']!==str_repeat('a',64)||(int)$pdo->query('SELECT COUNT(*) FROM incidents')->fetchColumn()!==$before||(int)$pdo->query('SELECT COUNT(*) FROM pager_audio_files')->fetchColumn()!==1){fwrite(STDERR,'Recovery state check failed');exit(1);}echo 'Recovery restored agency and time, preserved identity, and created no incident or duplicate recording.\n';});
Session::put('_csrf','fixture');$_POST=['_csrf'=>'fixture','id'=>$id];(new Plugins\PagerAudio\Controllers\FilenameRecoveryController())->repair();
