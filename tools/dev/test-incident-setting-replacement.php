<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,HttpException,IncidentConfigurationRemoval};
set_exception_handler(static function(Throwable $error):void{fwrite(STDERR,$error->getMessage()."\n".$error->getTraceAsString()."\n");exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$pdo->query('SELECT * FROM users WHERE id=1')->fetch());$tag=bin2hex(random_bytes(5));$types=[];$statuses=[];$responses=[];$incident=0;$pager=0;$report=0;$count=0;
$originalOpen=0;
function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
try{
    foreach(['Bad','Good'] as $label){$pdo->prepare('INSERT INTO incident_types(name,color,is_active,sort_order) VALUES(?,?,1,999)')->execute([$label.$tag,'#333333']);$types[]=(int)$pdo->lastInsertId();}
    foreach([0,1] as $closed){$pdo->prepare('INSERT INTO incident_statuses(name,slug,color,is_closed,is_active,sort_order) VALUES(?,?,?,?,1,999)')->execute(['Status'.$closed.$tag,'fixture-'.$closed.$tag,'#333333',$closed]);$statuses[]=(int)$pdo->lastInsertId();}
    $pdo->prepare('INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,opened_at,created_by,updated_by,created_at,updated_at) VALUES(1,?,?,?,?,(SELECT MIN(id) FROM incident_priorities),NOW(),1,1,NOW(),NOW())')->execute(['REPLACE-'.$tag,'Fixture',$types[0],$statuses[0]]);$incident=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO neris_reports(incident_id,organization_id,workflow_status,validated_at,validated_by,approved_at,approved_by,created_by,updated_by,created_at,updated_at) VALUES(?,1,'validation_ready',NOW(),1,NOW(),1,1,1,NOW(),NOW())")->execute([$incident]);$report=(int)$pdo->lastInsertId();
    foreach($types as $index=>$type)$pdo->prepare('INSERT INTO neris_type_suggestions(organization_id,local_type_id,type_code,catalog_version,created_at,updated_at) VALUES(1,?,?,?,NOW(),NOW())')->execute([$type,$index?'keep-target':'remove-old','fixture']);
    $pdo->prepare('INSERT INTO pager_mp3_rules(filename_key,display_name,organization_id,default_type_id,created_by,updated_by,created_at,updated_at) VALUES(?,?,1,?,1,1,NOW(),NOW())')->execute(['fixture-'.$tag,'Fixture',$types[0]]);$pager=(int)$pdo->lastInsertId();
    $pdo->exec('CREATE TABLE removal_fixture_links(id INT PRIMARY KEY,type_id BIGINT UNSIGNED NOT NULL UNIQUE,CONSTRAINT removal_fixture_type_fk FOREIGN KEY(type_id) REFERENCES incident_types(id)) ENGINE=InnoDB');$pdo->exec('INSERT INTO removal_fixture_links VALUES(1,'.$types[0].'),(2,'.$types[1].')');
    $preview=IncidentConfigurationRemoval::preview('type',$types[0],$types[1]);check(count($preview['references'])>=4&&$preview['mergeCount']===1,'Preview includes incidents, disabled Pager defaults, extra foreign keys and duplicate NERIS suggestions');
    $blocked=false;try{IncidentConfigurationRemoval::remove('type',$types[0],0,'DELETE');}catch(HttpException $error){$blocked=$error->status===422;}check($blocked,'In-use deletion without replacement rejected');
    $blocked=false;try{IncidentConfigurationRemoval::remove('type',$types[0],$types[1],'');}catch(HttpException $error){$blocked=$error->status===422;}check($blocked,'Typed confirmation required');
    $blocked=false;try{IncidentConfigurationRemoval::remove('type',$types[0],$types[1],'DELETE');}catch(HttpException $error){$blocked=$error->status===409;}check($blocked&&(int)$pdo->query('SELECT type_id FROM incidents WHERE id='.$incident)->fetchColumn()===$types[0],'Dependent uniqueness conflict rolls back incident changes');
    check($pdo->query('SELECT workflow_status FROM neris_reports WHERE id='.$report)->fetchColumn()==='validation_ready','Conflict also rolls back NERIS invalidation');
    $pdo->exec('DELETE FROM removal_fixture_links WHERE id=2');IncidentConfigurationRemoval::remove('type',$types[0],$types[1],'DELETE');
    check((int)$pdo->query('SELECT type_id FROM incidents WHERE id='.$incident)->fetchColumn()===$types[1]&&(int)$pdo->query('SELECT default_type_id FROM pager_mp3_rules WHERE id='.$pager)->fetchColumn()===$types[1],'Incident and disabled module defaults replaced');
    check(!$pdo->query('SELECT id FROM incident_types WHERE id='.$types[0])->fetchColumn(),'Old type permanently deleted');
    check($pdo->query('SELECT type_code FROM neris_type_suggestions WHERE local_type_id='.$types[1])->fetchColumn()==='keep-target','Existing replacement NERIS suggestion retained');
    $row=$pdo->query('SELECT workflow_status,validated_at,approved_at FROM neris_reports WHERE id='.$report)->fetch();check($row['workflow_status']==='draft'&&$row['validated_at']===null&&$row['approved_at']===null,'Affected NERIS draft requires new validation and approval');
    $blocked=false;try{IncidentConfigurationRemoval::remove('status',$statuses[0],$statuses[1],'DELETE');}catch(HttpException $error){$blocked=$error->status===422;}check($blocked,'Active-to-closed replacement requires explicit acknowledgment');
    IncidentConfigurationRemoval::remove('status',$statuses[0],$statuses[1],'DELETE',true);check((int)$pdo->query('SELECT status_id FROM incidents WHERE id='.$incident)->fetchColumn()===$statuses[1]&&$pdo->query('SELECT closed_at FROM incidents WHERE id='.$incident)->fetchColumn()===null,'Confirmed status replacement retains existing timestamps');
    foreach(['Old','New'] as $label){$pdo->prepare('INSERT INTO incident_response_categories(name,color,is_active,sort_order) VALUES(?,?,1,999)')->execute([$label.$tag,'#333333']);$responses[]=(int)$pdo->lastInsertId();}
    $pdo->prepare('UPDATE pager_mp3_rules SET response_category=? WHERE id=?')->execute(['Old'.$tag,$pager]);IncidentConfigurationRemoval::remove('response',$responses[0],$responses[1],'DELETE');check($pdo->query('SELECT response_category FROM pager_mp3_rules WHERE id='.$pager)->fetchColumn()==='New'.$tag,'Text-based response category reference replaced');
    $originalOpen=(int)$pdo->query("SELECT id FROM incident_statuses WHERE slug='open'")->fetchColumn();if($originalOpen)$pdo->prepare('UPDATE incident_statuses SET slug=? WHERE id=?')->execute(['fixture-original-open-'.$tag,$originalOpen]);
    foreach(['open','fixture-replacement-open-'.$tag] as $slug){$pdo->prepare('INSERT INTO incident_statuses(name,slug,color,is_closed,is_active,sort_order) VALUES(?,?,?,0,1,999)')->execute(['Open fixture '.$slug,$slug,'#333333']);$statuses[]=(int)$pdo->lastInsertId();}
    $open=$statuses[count($statuses)-2];$openReplacement=$statuses[count($statuses)-1];
    $blocked=false;try{IncidentConfigurationRemoval::remove('status',$open,0,'DELETE');}catch(HttpException $error){$blocked=$error->status===422;}check($blocked,'Default Open key cannot be removed without replacement');
    $blocked=false;try{IncidentConfigurationRemoval::preview('status',$open,$statuses[1]);}catch(HttpException $error){$blocked=$error->status===422;}check($blocked,'Default Open replacement cannot be a closed status');
    IncidentConfigurationRemoval::remove('status',$open,$openReplacement,'DELETE');check($pdo->query('SELECT slug FROM incident_statuses WHERE id='.$openReplacement)->fetchColumn()==='open','Default Open key transferred to active replacement');
}finally{
    if($pdo->inTransaction())$pdo->rollBack();$pdo->exec('DROP TABLE IF EXISTS removal_fixture_links');if($pager)$pdo->exec('DELETE FROM pager_mp3_rules WHERE id='.$pager);if($report)$pdo->exec('DELETE FROM neris_reports WHERE id='.$report);if($incident)$pdo->exec('DELETE FROM incidents WHERE id='.$incident);
    foreach($types as $id){$pdo->exec('DELETE FROM neris_type_suggestions WHERE local_type_id='.$id);$pdo->exec('DELETE FROM incident_types WHERE id='.$id);}foreach($statuses as $id)$pdo->exec('DELETE FROM incident_statuses WHERE id='.$id);foreach($responses as $id)$pdo->exec('DELETE FROM incident_response_categories WHERE id='.$id);
    if($originalOpen)$pdo->prepare("UPDATE incident_statuses SET slug='open' WHERE id=?")->execute([$originalOpen]);
}
echo "$count configuration recovery checks passed.\n";
