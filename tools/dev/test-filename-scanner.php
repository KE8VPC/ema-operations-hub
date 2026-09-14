<?php
declare(strict_types=1);
// Disposable local MySQL only; temporary tables shadow all mutated application tables.
require dirname(__DIR__,2).'/app/bootstrap.php';
foreach(['FilenameDecoder','FilenameProfiles','PagerScanner'] as $class)require ROOT_PATH.'/plugins/pager-audio/src/'.$class.'.php';
use App\Core\{Config,Database};
use Plugins\PagerAudio\{FilenameProfiles,PagerScanner};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname=ema_smoke_ny_a;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
Config::merge(['app'=>['timezone'=>'America/New_York','clock_policy'=>'application-local-v1']]);Database::useConnection($pdo);
$settings=$pdo->query('SELECT * FROM pager_audio_settings WHERE id=1')->fetch();
foreach(['pager_audio_settings','pager_audio_files','pager_mp3_rules','pager_ignore_schedules','pager_ignore_schedule_rules','app_settings','audit_logs','event_outbox','changelog_releases'] as $table){
 $ddl=$pdo->query('SHOW CREATE TABLE `'.$table.'`')->fetch(PDO::FETCH_NUM)[1];
 $ddl=preg_replace('/^CREATE TABLE/','CREATE TEMPORARY TABLE',$ddl);
 $ddl=preg_replace('/^\s*CONSTRAINT[^\n]+\n/m','',$ddl);$ddl=preg_replace('/,\n\)/',"\n)",$ddl);$pdo->exec($ddl);
}
$folder=sys_get_temp_dir().'/ema-decoder-fixtures-'.bin2hex(random_bytes(6));mkdir($folder,0700);
$settings['enabled']=1;$settings['audio_path']=$folder;$settings['minimum_file_age_seconds']=10;$settings['scan_limit']=100;$settings['source_timezone']='America/New_York';
$pdo->prepare('INSERT INTO pager_audio_settings (`'.implode('`,`',array_keys($settings)).'`) VALUES ('.implode(',',array_fill(0,count($settings),'?')).')')->execute(array_values($settings));
$profiles=FilenameProfiles::defaults();$profiles[1]['enabled']=1;
$pdo->prepare('INSERT INTO app_settings(setting_key,setting_value,updated_at) VALUES(?,?,NOW())')->execute([FilenameProfiles::KEY,json_encode($profiles)]);
foreach(['Wapak FD EMS','Clash_FD','Clash FD'] as $key)$pdo->prepare("INSERT INTO pager_mp3_rules(filename_key,display_name,organization_id,page_action,created_by,updated_by,created_at,updated_at) VALUES(?,?,1,'ignore',1,1,NOW(),NOW())")->execute([$key,$key]);
$names=['Wapak_FD_EMS_2026-09-11_22-37-53_Laptop2_980c0f.mp3','Wapak_FD_EMS_2026_09_11_22_38_53.mp3','Clash_FD_2026-09-11_22-39-53.mp3','Wapak_FD_EMS_2026-11-01_01-30-00.mp3'];
foreach($names as $name){file_put_contents($folder.'/'.$name,'SYNTHETIC TEST CONTENT - NOT PLAYABLE AUDIO: '.$name);touch($folder.'/'.$name,time()-120);}
try{
 $result=(new PagerScanner())->scan();check($result['errors']===0&&$result['imported']===4,'Scanner imports synthetic legacy and Tone Sentry fixtures');
 $get=$pdo->prepare('SELECT * FROM pager_audio_files WHERE file_name=?');$get->execute([$names[0]]);$row=$get->fetch();
 check($row['status']==='ignored'&&(int)$row['organization_id']===1&&$row['paged_at']==='2026-09-11 22:37:53','Normalized rule mapping and recording timestamp reach database');
 check($row['file_name']===$names[0],'Stored filename retains receiver and recording ID');
 $get->execute([$names[2]]);$row=$get->fetch();check($row['status']==='review'&&$row['organization_id']===null,'Ambiguous agency cannot choose organization');
 $get->execute([$names[3]]);$row=$get->fetch();check($row['status']==='review'&&$row['incident_id']===null,'Repeated DST hour cannot create incident');
 $again=(new PagerScanner())->scan();check($again['errors']===0&&$again['imported']===0,'Fingerprint rescan does not duplicate imports');
 check((int)$pdo->query("SELECT COUNT(*) FROM event_outbox WHERE event_type='pager.audio_detected'")->fetchColumn()===4,'Detection events retained in local outbox without delivery');
 $duplicate='Wapak_FD_EMS_2026-09-11_22-37-53_Laptop3_112233.mp3';$names[]=$duplicate;
 copy($folder.'/'.$names[0],$folder.'/'.$duplicate);touch($folder.'/'.$duplicate,time()-120);
 $duplicateScan=(new PagerScanner())->scan();$get->execute([$duplicate]);$row=$get->fetch();
 check($duplicateScan['errors']===0&&$row['status']==='duplicate'&&$row['incident_id']===null,'Same content from another receiver stays duplicate');
 $distinct='Wapak_FD_EMS_2026-09-11_22-37-53_Laptop4_445566.mp3';$names[]=$distinct;
 file_put_contents($folder.'/'.$distinct,'DISTINCT SYNTHETIC CONTENT');touch($folder.'/'.$distinct,time()-120);
 $distinctScan=(new PagerScanner())->scan();$get->execute([$distinct]);$row=$get->fetch();
 check($distinctScan['errors']===0&&$row['status']==='ignored','Same-second different content is not falsely deduplicated');
 $overlap=$profiles[1];$overlap['name']='Laptop2 specific';$overlap['receiver']='Laptop2';$profiles[]=$overlap;
 $pdo->prepare('UPDATE app_settings SET setting_value=? WHERE setting_key=?')->execute([json_encode($profiles),FilenameProfiles::KEY]);
 $ambiguous='Wapak_FD_EMS_2026-09-11_22-40-53_Laptop2_778899.mp3';$names[]=$ambiguous;
 file_put_contents($folder.'/'.$ambiguous,'AMBIGUOUS SYNTHETIC CONTENT');touch($folder.'/'.$ambiguous,time()-120);
 $ambiguousScan=(new PagerScanner())->scan();$get->execute([$ambiguous]);$row=$get->fetch();
 check($ambiguousScan['errors']===0&&$row['status']==='review'&&$row['organization_id']===null&&$row['incident_id']===null,'Overlapping enabled profiles reach unassigned review in actual scanner');
 $before=(int)$pdo->query('SELECT COUNT(*) FROM pager_audio_files')->fetchColumn();
 $pdo->prepare('UPDATE app_settings SET setting_value=? WHERE setting_key=?')->execute(['broken JSON',FilenameProfiles::KEY]);
 $failedClosed=false;try{(new PagerScanner())->scan();}catch(JsonException){$failedClosed=true;}
 check($failedClosed&&(int)$pdo->query('SELECT COUNT(*) FROM pager_audio_files')->fetchColumn()===$before,'Corrupt profile configuration fails closed without new imports');
 Database::executeScript($pdo,file_get_contents(ROOT_PATH.'/database/migrations/054_filename_decoder_profiles.sql'));
 Database::executeScript($pdo,file_get_contents(ROOT_PATH.'/database/migrations/054_filename_decoder_profiles.sql'));
 check((int)$pdo->query("SELECT COUNT(*) FROM changelog_releases WHERE version='1.3.41' AND is_public=0")->fetchColumn()===1,'Release migration applies and retries safely');
}finally{foreach($names as $name)unlink($folder.'/'.$name);rmdir($folder);}
