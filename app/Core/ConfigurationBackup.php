<?php
declare(strict_types=1);
namespace App\Core;

/** Portable administrative configuration only. No SQL or executable files are accepted. */
final class ConfigurationBackup
{
 public const MAX_BYTES=16777216;
 private const SECRETS=[
  'cad_provider_connections.encrypted_refresh_token'=>'active911-refresh-token',
  'cad_provider_adapter_states.encrypted_access_token'=>'active911-access-token',
  'agency_google_export_settings.encrypted_client_secret'=>'google-sheets-client-secret',
  'agency_google_sheets_connections.encrypted_client_secret'=>'google-sheets-client-secret',
  'agency_google_sheets_connections.encrypted_refresh_token'=>'google-sheets-refresh-token',
 ];
 private const SETTING_SECRETS=['email.smtp_password_encrypted'=>'smtp-password','mapping.ohgo.api_key'=>'ohgo-api-key','damage_street_sheets.google_client_secret'=>'damage-street-sheets-google-client-secret'];
 private const POLL_CURSORS=['weather.cocorahs.region_cursor','weather.nws.region_cursor'];
 // The sole setup administrator and its host-bound passkeys stay on the target.
 // Sign-in rate-limit records are local security state and are never restored.
 private const OPERATIONAL=['hazmat_reference_copies','participating_agencies','incident_participating_agencies','agency_peer_links','incidents','eoc_activations','situation_reports','cad_events','pager_audio_files','neris_reports','damage_assessments','field_devices','help_local_procedures','document_library_files','uploads','event_outbox','email_messages','operational_map_features','gis_snapshot_runs','weather_alerts','river_gauge_stations','eoc_status_states','email_queue'];
 public static function label(string $table):string {return ['organizations'=>'Agencies','organization_capabilities'=>'Agency capabilities','organization_capability_assignments'=>'Assigned agency capabilities','organization_facilities'=>'Agency facilities','reporting_system_entities'=>'Agency reporting identifiers','reporting_system_facilities'=>'Reporting facility identifiers','agency_relationships'=>'Agency sharing relationships','cad_provider_profiles'=>'Dispatch provider definitions','cad_agency_mappings'=>'Active911 agency mappings','cad_provider_connections'=>'Active911 connections','cad_connection_members'=>'Active911 groups and sub-teams','cad_connection_routes'=>'Saved call rules','cad_connection_route_participants'=>'Additional agencies for call rules','cad_keyword_rules'=>'Call keyword rules','cad_provider_adapter_states'=>'Active911 polling preferences and cached credentials','cad_value_mappings'=>'Dispatch call label mappings','pager_mp3_rules'=>'Pager audio agency rules','pager_ignore_schedules'=>'Recurring pager ignore schedules','pager_ignore_schedule_rules'=>'Pager rules linked to schedules','pager_audio_settings'=>'Pager audio preferences','agency_google_sheets_connections'=>'Agency Google connections','neris_type_suggestions'=>'Agency NERIS type suggestions','gis_snapshot_sources'=>'GIS source definitions','situational_dashboards'=>'Dashboard definitions','situational_dashboard_tiles'=>'Dashboard tiles','situational_dashboard_sources'=>'External dashboard sources','situational_dashboard_agency_shares'=>'Dashboard sharing settings'][$table]??ucwords(str_replace('_',' ',$table));}
 public static function schema():array{return json_decode((string)file_get_contents(ROOT_PATH.'/app/data/configuration-backup-tables.json'),true,64,JSON_THROW_ON_ERROR);}
 public static function exists(\PDO $pdo,string $table):bool {
  if($pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='sqlite'){$q=$pdo->prepare("SELECT 1 FROM sqlite_master WHERE type='table' AND name=?");$q->execute([$table]);}
  else{$q=$pdo->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute([$table]);}
  return (bool)$q->fetchColumn();
 }
 private static function columns(\PDO $pdo,string $table):array {
  if($pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='sqlite')return array_column($pdo->query('PRAGMA table_info(`'.$table.'`)')->fetchAll(\PDO::FETCH_ASSOC),'name');
  return array_column($pdo->query('SHOW COLUMNS FROM `'.$table.'`')->fetchAll(\PDO::FETCH_ASSOC),'Field');
 }
 private static function settingAllowed(string $key):bool {
  return (bool)preg_match('/^(appearance\.|footer\.|public_home\.|email\.|security\.2fa\.|mapping\.|weather_alerts\.|weather\.|utility_outages\.defaults$|situational_awareness\.|active911\.|damage_assessment\.|damage_street_sheets\.|gis\.|scheduler\.check_interval_seconds$|pager_audio\.filename_profiles\.v1$|hazmat\.sections\.(?:emergency-response-guidebook|safety-references)\.enabled$)/',$key)
   &&!preg_match('/(?:^|\.)(last_|next_|lease_|checkpoint|backoff|eoc_verified|weather_updated)/',$key)
   &&$key!=='appearance.site.logo_file';
 }
 private static function exportScope(string $table,array $columns,int $owner):string {
  if(in_array($table,['agency_relationships','cad_connection_route_participants','situational_dashboard_agency_shares'],true))return '1=0';
  if($table==='organizations')return 'id='.$owner;
  $where=[];
  foreach(['owner_organization_id','organization_id'] as $column)if(in_array($column,$columns,true))$where[]=in_array($table,['situational_dashboards','situational_dashboard_tiles'],true)?'('.$column.' IS NULL OR '.$column.'='.$owner.')':$column.'='.$owner;
  if(in_array('connection_id',$columns,true))$where[]='connection_id IN (SELECT id FROM cad_provider_connections WHERE organization_id='.$owner.')';
  if($table==='reporting_system_facilities')$where[]='facility_id IN (SELECT id FROM organization_facilities WHERE organization_id='.$owner.')';
  if($table==='pager_ignore_schedule_rules')$where[]='pager_rule_id IN (SELECT id FROM pager_mp3_rules WHERE organization_id='.$owner.')';
  if($table==='river_gauge_alert_rules')$where[]='station_id IN (SELECT id FROM river_gauge_stations WHERE organization_id='.$owner.')';
  if($table==='cocorahs_stations')$where[]='station_number IN (SELECT station_number FROM weather_station_selections WHERE organization_id='.$owner.')';
  $dashboards='SELECT id FROM situational_dashboards WHERE owner_organization_id IS NULL OR owner_organization_id='.$owner;
  if(in_array('dashboard_id',$columns,true))$where[]='dashboard_id IN ('.$dashboards.')';
  if($table==='situational_dashboard_sources')$where[]='tile_id IN (SELECT id FROM situational_dashboard_tiles WHERE (organization_id IS NULL OR organization_id='.$owner.') AND dashboard_id IN ('.$dashboards.'))';
  return $where?'('.implode(' AND ',$where).')':'1=1';
 }
 public static function export(\PDO $pdo,int $adminOrganization,bool $credentials,bool $accounts=false,int $adminId=0):array {
  if(!extension_loaded('sodium'))throw new HttpException(503,'PHP Sodium is required for protected configuration backups.');
  $owner=SingleAgencyMode::organizationId();SingleAgencyMode::requireOrganization($owner);if($adminOrganization>0)SingleAgencyMode::requireOrganization($adminOrganization);$adminOrganization=$owner;
  $tables=[];
  $pdo->beginTransaction();
  try{
   foreach(self::schema() as $table=>$allowed){
    if(!self::exists($pdo,$table))continue;
    if($table==='cocorahs_stations'&&!self::exists($pdo,'weather_station_selections'))continue;
    $cols=array_values(array_intersect($allowed,self::columns($pdo,$table)));
    if(!$cols)continue;
    $rows=$pdo->query('SELECT `'.implode('`,`',$cols).'` FROM `'.$table.'` WHERE '.self::exportScope($table,$cols,$owner).' LIMIT 10001')->fetchAll(\PDO::FETCH_ASSOC);
    if(count($rows)>10000)throw new HttpException(422,'Too many configuration entries in '.$table.'.');
    foreach($rows as &$row){foreach($row as $field=>&$value){$purpose=self::SECRETS[$table.'.'.$field]??null;if($purpose&&$value!==null&&$value!=='')$value=$credentials?SecretBox::decrypt((string)$value,$purpose):null;}unset($value);if($table==='cad_provider_connections'&&!$credentials){$row['credential_state']='none';$row['credential_fingerprint']=null;}if($table==='cad_connection_members'&&($row['discovery_source']??'')==='provider')$row['discovery_source']='manual';}unset($row);
    // Parent members are inserted before children; invalid cycles are rejected by the preview.
    if($table==='cad_connection_members')usort($rows,fn($a,$b)=>(int)$a['id']<=>(int)$b['id']);
    $tables[$table]=$rows;
   }
   $settings=[];foreach($pdo->query('SELECT setting_key,setting_value FROM app_settings')->fetchAll(\PDO::FETCH_ASSOC) as $row){$key=(string)$row['setting_key'];if(!self::settingAllowed($key)||in_array($key,self::POLL_CURSORS,true))continue;if(preg_match('/^appearance\.agency\.(\d+)\./',$key,$agencyMatch)&&(int)$agencyMatch[1]!==$owner)continue;$value=$row['setting_value'];$purpose=self::SETTING_SECRETS[$key]??null;if($purpose){if(!$credentials)continue;if($value)$value=SecretBox::decrypt((string)$value,$purpose);}elseif(is_string($value)&&str_starts_with($value,'v1:'))continue;$settings[$key]=$value;}
   $modules=array_map(static fn($m)=>['id'=>$m['id'],'enabled'=>(bool)$m['enabled']],array_values(ModuleRegistry::catalog()));
   $access=$accounts?AccessTransfer::export($pdo,$adminId):null;
   if($accounts)AccessTransfer::validate($access,array_column($tables['organizations']??[],'id'));
   $pdo->commit();
   $backup=['format'=>'opshub-configuration','version'=>$accounts?2:1,'core_version'=>Migrations::APP_VERSION,'created_at'=>date(DATE_ATOM),'source_admin_organization_id'=>$adminOrganization,'credentials_included'=>$credentials,'tables'=>$tables,'settings'=>$settings,'modules'=>$modules];
   if($accounts)$backup['access']=$access;return $backup;
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 }
 public static function seal(array $backup,string $passphrase):string {
  self::password($passphrase);$json=json_encode($backup,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);if(strlen($json)>self::MAX_BYTES/2)throw new HttpException(422,'The administrative backup exceeds the size limit.');
  $salt=random_bytes(SODIUM_CRYPTO_PWHASH_SALTBYTES);$nonce=random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);$key=self::key($passphrase,$salt);
  try{$cipher=sodium_crypto_secretbox($json,$nonce,$key);}finally{sodium_memzero($key);}
  return json_encode(['format'=>'opshub-encrypted-configuration','version'=>1,'salt'=>base64_encode($salt),'nonce'=>base64_encode($nonce),'ciphertext'=>base64_encode($cipher)],JSON_THROW_ON_ERROR);
 }
 public static function open(string $file,string $passphrase):array {
  self::password($passphrase);if(strlen($file)>self::MAX_BYTES)throw new HttpException(422,'Backup exceeds the 16 MiB limit.');
  try{$envelope=json_decode($file,true,8,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new HttpException(422,'Choose an Ops Hub encrypted configuration backup.');}
  if(!is_array($envelope)||!is_string($envelope['salt']??null)||!is_string($envelope['nonce']??null)||!is_string($envelope['ciphertext']??null)||($envelope['format']??'')!=='opshub-encrypted-configuration'||($envelope['version']??0)!==1)throw new HttpException(422,'This is not a supported configuration backup.');
  $salt=base64_decode((string)($envelope['salt']??''),true);$nonce=base64_decode((string)($envelope['nonce']??''),true);$cipher=base64_decode((string)($envelope['ciphertext']??''),true);
  if($salt===false||strlen($salt)!==SODIUM_CRYPTO_PWHASH_SALTBYTES||$nonce===false||strlen($nonce)!==SODIUM_CRYPTO_SECRETBOX_NONCEBYTES||$cipher===false)throw new HttpException(422,'The backup file is damaged.');
  $key=self::key($passphrase,$salt);try{$json=sodium_crypto_secretbox_open($cipher,$nonce,$key);}finally{sodium_memzero($key);}
  if($json===false)throw new HttpException(422,'The passphrase is incorrect or the backup file is damaged.');
  try{$backup=json_decode($json,true,64,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new HttpException(422,'The backup contents could not be read.');}
  self::validate($backup);return $backup;
 }
 private static function password(string $password):void {if(!extension_loaded('sodium'))throw new HttpException(503,'PHP Sodium is required.');if(strlen($password)<16||strlen($password)>256)throw new HttpException(422,'Use a backup passphrase of 16 to 256 characters.');}
 private static function key(string $password,string $salt):string{return sodium_crypto_pwhash(SODIUM_CRYPTO_SECRETBOX_KEYBYTES,$password,$salt,SODIUM_CRYPTO_PWHASH_OPSLIMIT_INTERACTIVE,SODIUM_CRYPTO_PWHASH_MEMLIMIT_INTERACTIVE,SODIUM_CRYPTO_PWHASH_ALG_ARGON2ID13);}
 public static function validate(mixed $b):void {
  if(!is_array($b)||($b['format']??'')!=='opshub-configuration'||!in_array($b['version']??0,[1,2],true)||($b['core_version']??'')!==Migrations::APP_VERSION||!is_array($b['tables']??null)||!is_array($b['settings']??null)||!is_array($b['modules']??null))throw new HttpException(422,'This backup format or Core version is not supported by this installation.');
  if(count($b['tables']['organizations']??[])!==1)throw new HttpException(422,'Configuration restore supports one agency. Split a legacy multi-agency backup through a separately reviewed migration; no records were restored.');
  $schema=self::schema();$count=0;
  foreach($b['tables'] as $table=>$rows){if(!isset($schema[$table])||!is_array($rows)||!array_is_list($rows)||count($rows)>10000)throw new HttpException(422,'Invalid configuration section.');$ids=[];foreach($rows as $row){if(!is_array($row)||array_diff(array_keys($row),$schema[$table]))throw new HttpException(422,'Unsupported fields in '.$table.'.');foreach(['source_url','service_url','source_public_url','website'] as $urlField)if(!empty($row[$urlField])&&(!filter_var($row[$urlField],FILTER_VALIDATE_URL)||!in_array(strtolower((string)parse_url($row[$urlField],PHP_URL_SCHEME)),['http','https'],true)))throw new HttpException(422,'Invalid configured web URL.');foreach($row as $value)if(!is_scalar($value)&&$value!==null||is_string($value)&&strlen($value)>100000)throw new HttpException(422,'Invalid configuration value.');if(isset($row['id'])){if(!ctype_digit((string)$row['id'])||(int)$row['id']<1||isset($ids[(int)$row['id']]))throw new HttpException(422,'Invalid or duplicate configuration ID.');$ids[(int)$row['id']]=true;}$count++;}}
  if($count>50000||!isset($b['tables']['organizations']))throw new HttpException(422,'The backup has no agency configuration or exceeds the entry limit.');
  foreach($b['settings'] as $key=>$value)if(!is_string($key)||!self::settingAllowed($key)||(!is_scalar($value)&&$value!==null)||strlen((string)$value)>100000)throw new HttpException(422,'Unsupported site setting.');
  $seen=[];foreach($b['modules'] as $module)if(!is_array($module)||!is_string($module['id']??null)||!is_bool($module['enabled']??null)||isset($seen[$module['id']]))throw new HttpException(422,'Invalid module configuration.');else $seen[$module['id']]=true;
  $orgIds=array_column($b['tables']['organizations'],'id');if((int)($b['source_admin_organization_id']??0)>0&&!in_array($b['source_admin_organization_id'],$orgIds))throw new HttpException(422,'The source administrator agency is missing.');
  $gaugeIds=array_fill_keys(array_map('intval',array_column($b['tables']['river_gauge_stations']??[],'id')),true);
  foreach($b['tables']['river_gauge_alert_rules']??[] as $rule)if(!isset($gaugeIds[(int)($rule['station_id']??0)]))throw new HttpException(422,'A river gauge alert level refers to a gauge outside the backup.');
  if(($b['version']===2)!==isset($b['access']))throw new HttpException(422,'The account transfer section does not match this backup version.');
  if(isset($b['access'])){if(!is_array($b['access']))throw new HttpException(422,'Invalid account transfer.');AccessTransfer::validate($b['access'],$orgIds);}
 }
 public static function preview(\PDO $pdo,array $backup):array {
  self::validate($backup);$errors=self::freshErrors($pdo);$summary=[];
  foreach($backup['tables'] as $table=>$rows){$summary[$table]=count($rows);if(!self::exists($pdo,$table)){if($rows)$errors[]='Install the module storage required for '.$table.'.';continue;}$target=self::columns($pdo,$table);foreach($rows as $row)if(array_diff(array_keys($row),$target)){$errors[]='Apply pending migrations for '.$table.'.';break;}}
  foreach($backup['modules'] as $m){
   if(!$m['enabled']||ModuleRegistry::retired($m['id']))continue;
   $target=ModuleRegistry::get($m['id']);
   if(!$target)$errors[]='Upload the required extension '.$m['id'].'.';
   elseif(!$target['compatible'])$errors[]='Upload a compatible version of '.$target['name'].'.';
   elseif(array_filter(ModuleMigrator::pendingWithComponents($target)))$errors[]='Apply pending module migrations for '.$target['name'].'.';
   elseif(!isset($target['installed_version'])&&empty($target['component_of']))$errors[]='Activate '.$target['name'].' on this installation before restoring.';
  }
  if(isset($backup['access']))$errors=array_merge($errors,AccessTransfer::preview($pdo,$backup['access']));
  $missingStations=array_diff(array_column($backup['tables']['weather_station_selections']??[],'station_number'),array_column($backup['tables']['cocorahs_stations']??[],'station_number'));
  return ['counts'=>$summary,'settings'=>count(array_diff_key($backup['settings'],array_flip(self::POLL_CURSORS))),'agencies'=>array_column($backup['tables']['organizations'],'name'),'credentials'=>(bool)($backup['credentials_included']??false),'access'=>isset($backup['access'])?['users'=>count($backup['access']['users']),'roles'=>count($backup['access']['roles']),'memberships'=>count($backup['access']['memberships'])]:null,'errors'=>array_values(array_unique($errors)),'cocorahs_missing_stations'=>count($missingStations)];
 }
 private static function freshErrors(\PDO $pdo):array {
  $errors=[];$restored=$pdo->prepare("SELECT 1 FROM app_settings WHERE setting_key='configuration_backup.restored_at'");$restored->execute();if($restored->fetchColumn())$errors[]='Configuration was already restored to this installation.';if((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()!==1||(int)$pdo->query('SELECT COUNT(*) FROM organizations')->fetchColumn()!==1)$errors[]='Restore requires one setup administrator and one setup agency on the destination. Restore before adding other accounts.';
  foreach(self::OPERATIONAL as $table)if(self::exists($pdo,$table)&&(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'`')->fetchColumn()>0)$errors[]='This installation already has operational records in '.$table.'. Use a new empty installation.';
  if(self::exists($pdo,'cad_provider_connections')&&(int)$pdo->query('SELECT COUNT(*) FROM cad_provider_connections')->fetchColumn()>0)$errors[]='This installation already has Active911 connections. Restore into a new installation.';
  if(self::exists($pdo,'scheduled_jobs')&&(int)$pdo->query('SELECT COUNT(*) FROM scheduled_jobs WHERE is_enabled=1 OR lease_token IS NOT NULL')->fetchColumn()>0)$errors[]='Disable scheduled jobs before restoring configuration.';
  return $errors;
 }
 public static function restore(\PDO $pdo,array $backup,int $adminId,int $adminOrganization):array {
  $preview=self::preview($pdo,$backup);if($preview['errors'])throw new HttpException(409,implode(' ',$preview['errors']));
  $pdo->beginTransaction();
  try{
   // Lock the sole administrator row so concurrent restore attempts recheck after waiting.
   $q=$pdo->prepare('SELECT id FROM users WHERE id=?'.($pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='mysql'?' FOR UPDATE':''));$q->execute([$adminId]);if(!$q->fetchColumn())throw new HttpException(403,'The setup administrator was not found.');
   if(self::freshErrors($pdo))throw new HttpException(409,'The installation changed after preview. Preview again.');
   foreach(array_reverse(array_keys($backup['tables'])) as $table)if(!in_array($table,['organizations','cocorahs_stations'],true)&&self::exists($pdo,$table))$pdo->exec('DELETE FROM `'.$table.'`');
   $orgMap=[];$now=date('Y-m-d H:i:s');if(!$adminOrganization)$adminOrganization=(int)$pdo->query('SELECT id FROM organizations LIMIT 1')->fetchColumn();$sourceSetup=(int)($backup['source_admin_organization_id']?:($backup['tables']['organizations'][0]['id']??0));
   $agencyRows=$backup['tables']['organizations'];usort($agencyRows,fn($a,$b)=>((int)$b['id']===(int)$backup['source_admin_organization_id'])<=>((int)$a['id']===(int)$backup['source_admin_organization_id']));
   foreach($agencyRows as $row){$source=(int)$row['id'];unset($row['id']);$row['created_at']=$now;$row['updated_at']=$now;
    if($adminOrganization>0&&$source===$sourceSetup){$cols=array_keys($row);$pdo->prepare('UPDATE organizations SET '.implode(',',array_map(fn($c)=>'`'.$c.'`=?',$cols)).' WHERE id=?')->execute([...array_values($row),$adminOrganization]);$orgMap[$source]=$adminOrganization;}
    else{$orgMap[$source]=self::insert($pdo,'organizations',$row);}
   }
   foreach($backup['tables'] as $table=>$rows){if($table==='organizations'||!self::exists($pdo,$table))continue;
    if($table==='cad_connection_members')$rows=self::sortMembers($rows);
    foreach($rows as $row){
     foreach($row as $field=>&$value){
      if(in_array($field,['organization_id','owner_organization_id','partner_organization_id'],true)&&$value!==null){if(!isset($orgMap[(int)$value]))throw new HttpException(422,'A configuration row refers to a missing agency.');$value=$orgMap[(int)$value];}
      if(in_array($field,['created_by','updated_by','shared_by','rights_confirmed_by'],true))$value=$adminId;
      if(in_array($field,['created_at','updated_at','shared_at'],true))$value=$now;
      $purpose=self::SECRETS[$table.'.'.$field]??null;if($purpose&&$value!==null&&$value!=='')$value=SecretBox::encrypt((string)$value,$purpose);
     }unset($value);
     if($table==='pager_audio_settings'){$row['enabled']=0;$row['audio_path']='';$row['service_user_id']=null;}
     if($table==='cad_provider_adapter_states')$row['polling_enabled']=0;
     if($table==='gis_snapshot_sources')$row['enabled']=0;
     if($table==='agency_google_export_settings'&&empty($row['encrypted_client_secret'])){$row['encrypted_client_secret']='';$row['client_id']='';}
     if($table==='agency_google_sheets_connections'&&empty($row['encrypted_refresh_token'])){$row['encrypted_client_secret']='';$row['encrypted_refresh_token']='';$row['is_enabled']=0;}
     self::insert($pdo,$table,$row);
    }
   }
   if(isset($backup['access']))AccessTransfer::restore($pdo,$backup['access'],$orgMap,$adminId);
   foreach($backup['settings'] as $key=>$value){if(in_array($key,self::POLL_CURSORS,true))continue;if(preg_match('/^appearance\.agency\.(\d+)\.(.+)$/',$key,$m)){$source=(int)$m[1];if(!isset($orgMap[$source]))throw new HttpException(422,'Agency appearance refers to a missing agency.');$key='appearance.agency.'.$orgMap[$source].'.'.$m[2];}if($key==='public_home.organization_id'&&$value)$value=$orgMap[(int)$value]??throw new HttpException(422,'Public home refers to a missing agency.');$purpose=self::SETTING_SECRETS[$key]??null;if($purpose&&$value)$value=SecretBox::encrypt((string)$value,$purpose);Settings::set($key,(string)$value,$adminId);}
   foreach(['scheduler.pseudo_cron_enabled','email.enabled','weather_alerts.enabled','mapping.ohgo.enabled','active911.outbound_enabled'] as $key)Settings::set($key,'0',$adminId);
   if(self::exists($pdo,'scheduled_jobs'))$pdo->exec('UPDATE scheduled_jobs SET is_enabled=0,allow_pseudo_cron=0,next_run_at=NULL,lease_token=NULL,lease_expires_at=NULL');
   foreach($backup['modules'] as $state){$module=ModuleRegistry::get($state['id']);if(!$module)continue;$enabled=!empty($module['core'])||$state['enabled'];$pdo->prepare('UPDATE modules SET is_enabled=?,updated_at=? WHERE module_id=?')->execute([$enabled?1:0,$now,$state['id']]);}
   Settings::set('configuration_backup.restored_at',$now,$adminId);
   Settings::set(SingleAgencyMode::KEY,(string)($orgMap[$sourceSetup]??$adminOrganization),$adminId);
   $pdo->commit();return $orgMap;
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 }
 private static function insert(\PDO $pdo,string $table,array $row):int {
  $columns=array_keys($row);
  if(!$columns)throw new HttpException(422,'An empty configuration row cannot be restored.');
  $sql='INSERT INTO `'.$table.'` (`'.implode('`,`',$columns).'`) VALUES('.implode(',',array_fill(0,count($columns),'?')).')';
  // Station discovery is local provider data. Keep existing metadata when a selection refers to it.
  if($table==='cocorahs_stations')$sql.=' ON DUPLICATE KEY UPDATE station_number=cocorahs_stations.station_number';
  $pdo->prepare($sql)->execute(array_values($row));
  return (int)$pdo->lastInsertId();
 }
 private static function sortMembers(array $rows):array {$ordered=[];$done=[];while($rows){$progress=false;foreach($rows as $k=>$row){$parent=$row['parent_member_id']??null;if($parent!==null&&!isset($done[(int)$parent]))continue;$ordered[]=$row;$done[(int)$row['id']]=true;unset($rows[$k]);$progress=true;}if(!$progress)throw new HttpException(422,'Active911 subgroup references are missing or circular.');}return $ordered;}
}
