<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,AgencyScope,Config,Database,OrganizationTransfer,OrganizationDeletion,HttpException};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$tag=bin2hex(random_bytes(6));$orgs=[];$uid=0;$inc=0;$report=0;$rule=0;$connection=0;
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function actor(array $user):void{\App\Core\AgencyWorkspace::reset();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$user);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,null);(new ReflectionProperty(AgencyScope::class,'organizationCache'))->setValue(null,[]);}
function rejected(callable $action,int $status,string $label):void{try{$action();throw new RuntimeException($label);}catch(HttpException $e){check($e->status===$status,$label);}}
$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();actor($admin);
$table='transfer_fixture_'.$tag;
try{
 foreach(['source','destination','partner'] as $name){$pdo->prepare("INSERT INTO organizations(name,slug,type,is_active,allows_user_accounts,can_own_incidents,created_at,updated_at) VALUES(?,?,'Other',1,1,1,NOW(),NOW())")->execute([$name,$name.$tag]);$orgs[]=(int)$pdo->lastInsertId();}[$source,$dest,$partner]=$orgs;
 $pdo->exec("CREATE TABLE `$table` (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,organization_id BIGINT UNSIGNED NOT NULL,label VARCHAR(50), UNIQUE KEY fixture_unique(organization_id,label)) ENGINE=InnoDB");
 $pdo->prepare("INSERT INTO `$table`(organization_id,label) VALUES(?,'same'),(?,'same')")->execute([$source,$dest]);
 check((bool)OrganizationTransfer::preview($source,$dest)['errors'],'conflicting custom records block preview');
 rejected(fn()=>OrganizationTransfer::transfer($source,$dest,'TRANSFER','Fixture'),409,'conflict blocks all changes');
 $pdo->prepare("DELETE FROM `$table` WHERE organization_id=?")->execute([$dest]);
 $pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,created_at,updated_at) VALUES(?,?,?,?,1,NOW(),NOW())')->execute([$source,'Transfer fixture',$tag.'@example.invalid','stable-hash']);$uid=(int)$pdo->lastInsertId();
 $pdo->prepare('INSERT INTO user_organizations(user_id,organization_id,is_primary,is_active,can_view_incidents,can_update_incidents,created_at,updated_at) VALUES(?,?,1,1,1,1,NOW(),NOW()),(?,?,0,1,1,0,NOW(),NOW())')->execute([$uid,$source,$uid,$dest]);
 $pdo->prepare("INSERT INTO agency_relationships(owner_organization_id,partner_organization_id,automatic_share,is_active,created_at,updated_at) VALUES(?,?,1,1,NOW(),NOW()),(?,?,0,1,NOW(),NOW()),(?,?,1,1,NOW(),NOW())")->execute([$source,$partner,$dest,$partner,$source,$dest]);
 $pdo->prepare("INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,(SELECT MIN(id) FROM incident_types),(SELECT MIN(id) FROM incident_statuses),(SELECT MIN(id) FROM incident_priorities),NOW(),1,1,NOW(),NOW())")->execute([$source,'TRANSFER-'.$tag,'Transfer fixture']);$inc=(int)$pdo->lastInsertId();
 $entities=[];foreach([$source,$dest] as $id){$pdo->prepare("INSERT INTO reporting_system_entities(organization_id,reporting_system,external_entity_id,created_at,updated_at) VALUES(?,'neris',?,NOW(),NOW())")->execute([$id,$tag.'-'.$id]);$entities[]=(int)$pdo->lastInsertId();}
 $pdo->prepare("INSERT INTO neris_reports(incident_id,organization_id,reporting_entity_id,workflow_status,validated_at,validated_by,approved_at,approved_by,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,'approved',NOW(),1,NOW(),1,1,1,NOW(),NOW())")->execute([$inc,$source,$entities[0]]);$report=(int)$pdo->lastInsertId();
 $pdo->prepare("INSERT INTO pager_mp3_rules(filename_key,display_name,organization_id,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,1,1,1,NOW(),NOW())")->execute([$tag,'Transfer fixture',$source]);$rule=(int)$pdo->lastInsertId();
 $pdo->prepare("INSERT INTO cad_provider_connections(provider_profile_id,organization_id,connection_name,is_enabled,encrypted_refresh_token,created_by,updated_by,created_at,updated_at) VALUES((SELECT MIN(id) FROM cad_provider_profiles),?,?,1,'stable-encrypted-fixture',1,1,NOW(),NOW())")->execute([$source,$tag]);$connection=(int)$pdo->lastInsertId();
 $pdo->prepare('INSERT INTO cad_provider_adapter_states(connection_id,polling_enabled,updated_by,updated_at) VALUES(?,1,1,NOW())')->execute([$connection]);
 $pdo->prepare("INSERT INTO core_backups(organization_id,scope,file_token,byte_size,sha256,summary_json,created_at) VALUES(?,'agency',?,0,?,'{}',NOW())")->execute([$source,bin2hex(random_bytes(16)),str_repeat('0',64)]);
 foreach([$source=>'old',$dest=>'existing'] as $id=>$value)$pdo->prepare('INSERT INTO app_settings(setting_key,setting_value,updated_at) VALUES(?,?,NOW())')->execute(['appearance.agency.'.$id.'.theme',$value]);
 check(OrganizationDeletion::preview($source)['blocked'],'unconstrained module ownership blocks deletion');
 $preview=OrganizationTransfer::preview($source,$dest);check(!$preview['errors'],'complete populated transfer previews without errors');
 $organization=$preview['source'];$destinations=[['id'=>$dest,'name'=>'Destination']];$destinationId=$dest;$html=(static function(array $preview,int $dest,string $stage):string{$organization=$preview['source'];$destinations=[['id'=>$dest,'name'=>'Destination']];$destinationId=$dest;ob_start();require $stage.'/app/Views/admin/organization-transfer.php';return ob_get_clean();})($preview,$dest,$argv[1]);check(str_contains($html,'Transfer reviewed data')&&str_contains($html,'Duplicate links combined'),'preview and confirmation view renders');
 rejected(fn()=>OrganizationTransfer::transfer($source,$dest,'','Fixture'),422,'typed confirmation required');
 rejected(fn()=>OrganizationTransfer::transfer($source,$dest,'TRANSFER',''),422,'correction reason required');
 $pdo->prepare("INSERT INTO `$table`(organization_id,label) VALUES(?,'new')")->execute([$source]);
 rejected(fn()=>OrganizationTransfer::transfer($source,$dest,'TRANSFER','Fixture',$preview['fingerprint']),409,'changed preview rejected before writes');
 $preview=OrganizationTransfer::preview($source,$dest);OrganizationTransfer::transfer($source,$dest,'TRANSFER','Disposable fixture',$preview['fingerprint']);
 check((int)$pdo->query("SELECT is_active FROM organizations WHERE id=$source")->fetchColumn()===0,'source retained inactive');
 check((int)$pdo->query("SELECT organization_id FROM incidents WHERE id=$inc")->fetchColumn()===$dest,'incident ownership moved');
 check((int)$pdo->query("SELECT COUNT(*) FROM `$table` WHERE organization_id=$dest")->fetchColumn()===2,'ownership without foreign keys moved');
 $membership=$pdo->query("SELECT * FROM user_organizations WHERE user_id=$uid")->fetch();check((int)$membership['organization_id']===$dest&&(int)$membership['can_update_incidents']===0&&(int)$membership['is_primary']===1,'destination access preserved and primary membership moved');
 $user=$pdo->query("SELECT * FROM users WHERE id=$uid")->fetch();check($user['password_hash']==='stable-hash'&&(int)$user['organization_id']===$dest,'account login unchanged');actor($user);check(AgencyScope::organizationIds($uid,'update')===[],'explicit denied membership cannot use legacy fallback');actor($admin);
 $r=$pdo->query("SELECT * FROM neris_reports WHERE id=$report")->fetch();check((int)$r['organization_id']===$dest&&(int)$r['reporting_entity_id']===$entities[1]&&$r['workflow_status']==='draft'&&$r['approved_at']===null&&$r['validated_at']===null,'reporting entity remapped and approval reset');
 check((int)$pdo->query("SELECT is_active FROM pager_mp3_rules WHERE id=$rule")->fetchColumn()===0,'moved pager rule paused');
 $c=$pdo->query("SELECT * FROM cad_provider_connections WHERE id=$connection")->fetch();check(!(bool)$c['is_enabled']&&$c['encrypted_refresh_token']==='stable-encrypted-fixture','moved Active911 connection paused without credential changes');
 check((int)$pdo->query("SELECT polling_enabled FROM cad_provider_adapter_states WHERE connection_id=$connection")->fetchColumn()===0,'adapter polling paused');
 check((int)$pdo->query("SELECT automatic_share FROM agency_relationships WHERE owner_organization_id=$dest AND partner_organization_id=$partner")->fetchColumn()===0,'destination sharing policy wins');
 check((int)$pdo->query("SELECT COUNT(*) FROM agency_relationships WHERE owner_organization_id=partner_organization_id AND owner_organization_id=$dest")->fetchColumn()===0,'self sharing removed');
 $q=$pdo->prepare('SELECT setting_value FROM app_settings WHERE setting_key=?');$q->execute(['appearance.agency.'.$dest.'.theme']);check($q->fetchColumn()==='existing','destination theme preserved');
 check(OrganizationDeletion::preview($source)['blocked']&&(int)$pdo->query("SELECT COUNT(*) FROM core_backups WHERE organization_id=$source")->fetchColumn()===1,'source backups retained and block deletion');$pdo->prepare('DELETE FROM core_backups WHERE organization_id=?')->execute([$source]);
 check(!OrganizationDeletion::preview($source)['blocked'],'source eligible for separate deletion');OrganizationDeletion::delete($source,'DELETE');check((int)$pdo->query("SELECT COUNT(*) FROM organizations WHERE id=$source")->fetchColumn()===0,'source permanently deleted separately');
 actor($user);rejected(fn()=>OrganizationTransfer::preview($dest,$partner),403,'non-site-admin transfer denied');
}finally{
 actor($admin);$pdo->exec("DROP TABLE IF EXISTS `$table`");
 if($report)$pdo->prepare('DELETE FROM neris_reports WHERE id=?')->execute([$report]);if($connection)$pdo->prepare('DELETE FROM cad_provider_connections WHERE id=?')->execute([$connection]);if($rule)$pdo->prepare('DELETE FROM pager_mp3_rules WHERE id=?')->execute([$rule]);if($inc)$pdo->prepare('DELETE FROM incidents WHERE id=?')->execute([$inc]);if($uid)$pdo->prepare('DELETE FROM users WHERE id=?')->execute([$uid]);
 foreach($orgs as $id){$pdo->prepare('DELETE FROM agency_relationships WHERE owner_organization_id=? OR partner_organization_id=?')->execute([$id,$id]);$pdo->prepare('DELETE FROM app_settings WHERE setting_key LIKE ?')->execute(['appearance.agency.'.$id.'.%']);$pdo->prepare('DELETE FROM organizations WHERE id=?')->execute([$id]);}
}
