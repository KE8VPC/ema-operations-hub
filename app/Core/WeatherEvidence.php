<?php
declare(strict_types=1);
namespace App\Core;
final class WeatherEvidence
{
 public static function label(string $kind):string{return match($kind){'nws'=>'NWS alert','river'=>'River gauge','cocorahs'=>'CoCoRaHS','wind'=>'Wind and conditions',default=>'Weather'};}
 public static function ready():bool{return ConfigurationBackup::exists(Database::connection(),'weather_snapshots');}
 public static function choices(?int $org=null):array
 {
  if(!self::ready())return [];$org??=WeatherPreferences::organization();if(!$org&&!Auth::isSystemAdmin())return [];if($org&&!AgencyScope::ownsOrganization($org))throw new HttpException(403,'Choose an authorized agency.');
  $q=Database::connection()->prepare('SELECT * FROM weather_snapshots'.($org?' WHERE organization_id=?':'').' ORDER BY id DESC LIMIT 200');$q->execute($org?[$org]:[]);$out=[];foreach($q->fetchAll() as $row){if($row['is_restricted']&&!AgencyScope::canViewRestricted((int)$row['organization_id']))continue;$out[]=self::decode($row);}return $out;
 }
 private static function decode(array $row):array
 {
  if(!hash_equals($row['snapshot_sha256'],hash('sha256',$row['snapshot_json'])))throw new HttpException(409,'Weather snapshot integrity check failed.');$row['data']=json_decode($row['snapshot_json'],true,64,JSON_THROW_ON_ERROR);return $row;
 }
 public static function find(int $id):array
 {
  $q=Database::connection()->prepare('SELECT * FROM weather_snapshots WHERE id=?');$q->execute([$id]);$row=$q->fetch();if(!$row||!AgencyScope::ownsOrganization((int)$row['organization_id'])||($row['is_restricted']&&!AgencyScope::canViewRestricted((int)$row['organization_id'])))throw new HttpException(404,'Weather snapshot not found.');return self::decode($row);
 }
 public static function archive(string $kind,?int $source,int $org,string $title,array $data,bool $restricted=false):int
 {
  if(!self::ready())throw new HttpException(409,'Apply the Weather workspace update first.');if(!in_array($kind,['nws','river','cocorahs','wind'],true)||trim($title)===''||mb_strlen($title)>190)throw new HttpException(422,'Choose a source and enter a title up to 190 characters.');if(!AgencyScope::ownsOrganization($org,'update')||($restricted&&!AgencyScope::canViewRestricted($org)))throw new HttpException(403,'Choose a snapshot agency you can manage.');
  $owner=Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$owner->execute([$org]);if(!$owner->fetchColumn())throw new HttpException(422,'Choose an active snapshot agency.');$json=json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);if(strlen($json)>2097152)throw new HttpException(422,'Reduce the snapshot period to keep evidence under 2 MiB.');$q=Database::connection()->prepare('INSERT INTO weather_snapshots(organization_id,source_kind,source_id,title,is_restricted,snapshot_json,snapshot_sha256,created_by,captured_at) VALUES(?,?,?,?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)');$q->execute([$org,$kind,$source,trim($title),$restricted?1:0,$json,hash('sha256',$json),(int)Auth::user()['id']]);$id=(int)Database::connection()->lastInsertId();Audit::log('weather.snapshot_saved','weather_snapshot',$id,['organization_id'=>$org,'source_kind'=>$kind]);return $id;
 }
 public static function importNative(string $kind,int $id):int
 {
  if($kind==='river'){Auth::requirePermission('river_gauges.view');$row=\Modules\RiverGauges\Snapshots::find($id);$d=$row['data'];$facts=['Gauge'=>$d['gauge_name'],'Reference'=>$d['reference'],'Captured'=>$d['captured_at'].' '.$d['timezone'],'Status'=>$d['status']['label']];$rows=[];foreach($d['readings'] as $r)$rows[]=['Measurement'=>$r['measurement'],'Value'=>$r['value'].' '.$r['unit'],'Observed'=>$r['observed_at'],'Source'=>$r['source'].' | '.$r['quality'],'Observer'=>$r['observer']??''];$graphs=[];if(isset($d['graph']))foreach($d['graph']['groups'] as $group)$graphs[]=TimeSeriesGraph::svg($group,(int)$d['graph']['start'],(int)$d['graph']['end'],$d['graph']['timezone']);}
  elseif($kind==='cocorahs'){Auth::requirePermission('cocorahs.view');$row=\Modules\CoCoRaHS\CoCoRaHSSnapshots::find($id);$d=$row['data'];$facts=['Station'=>$d['station']['station_name'].' | '.$d['station']['station_number'],'Period'=>$d['start'].' to '.$d['end'],'Captured'=>$d['captured_at'].' '.$d['timezone']];$rows=[];foreach($d['rows'] as $r)$rows[]=['Observed'=>$r['observed_at'],'Precipitation'=>\Modules\CoCoRaHS\CoCoRaHSReport::value($r,'TotalPrecipAmt').' provider units','New snow depth'=>\Modules\CoCoRaHS\CoCoRaHSReport::value($r,'NewSnowDepth'),'Total snow depth'=>\Modules\CoCoRaHS\CoCoRaHSReport::value($r,'TotalSnowDepth'),'Snow water equivalent'=>\Modules\CoCoRaHS\CoCoRaHSReport::value($r,'TotalSnowSWE')];$graphs=[\Modules\CoCoRaHS\CoCoRaHSReport::graph($d['rows'])];}
  else throw new HttpException(422,'Choose a river or precipitation snapshot.');
  return self::archive($kind,$id,(int)$row['organization_id'],$row['title'],['version'=>1,'facts'=>$facts,'rows'=>$rows,'graphs'=>$graphs],(bool)$row['is_restricted']);
 }
 public static function alert(int $id,int $org,string $title):int
 {
  ModuleRegistry::requireActive('weather-alerts');Auth::requirePermission('weather_alerts.view');if(!AgencyModules::allows('weather-alerts',$org))throw new HttpException(409,'Alerts are off for this agency.');$q=Database::connection()->prepare('SELECT w.* FROM weather_alerts w WHERE w.id=? AND '.WeatherPreferences::alertClause('w',$org));$q->execute([$id]);$r=$q->fetch();if(!$r)throw new HttpException(404,'Alert not found in this agency’s monitored area.');
  $facts=[];foreach(['event_name'=>'Event','headline'=>'Headline','area_description'=>'Area','severity'=>'Severity','certainty'=>'Certainty','urgency'=>'Urgency','provider_status'=>'Provider status','onset_at'=>'Onset','expires_at'=>'Expires','description'=>'Description','instruction'=>'Instructions','source_url'=>'Provider source'] as $key=>$label)$facts[$label]=(string)($r[$key]??'Not supplied');$facts['Captured']=date('Y-m-d H:i:s').' '.Config::get('app.timezone','America/New_York');$facts['Provider alert ID']=$r['provider_alert_id'];
  return self::archive('nws',null,$org,$title,['version'=>1,'facts'=>$facts,'rows'=>[],'graphs'=>[]]);
 }
 public static function target(string $type,int $id,bool $manage=false):array
 {
  $table=match($type){'incident'=>'incidents','sitrep'=>'situation_reports','eoc'=>'eoc_activations',default=>throw new HttpException(422,'Choose an incident, SITREP or EOC activation.')};$permission=match($type){'incident'=>$manage?'incidents.update':'incidents.view','sitrep'=>$manage?'sitreps.update':'sitreps.view','eoc'=>$manage?'eoc.manage':'eoc.view'};Auth::requirePermission($permission);$q=Database::connection()->prepare("SELECT * FROM $table WHERE id=?");$q->execute([$id]);$r=$q->fetch();if(!$r||!empty($r['voided_at']))throw new HttpException(404,'Destination record not found.');$org=(int)$r['organization_id'];
  $allowed=$type==='incident'?AgencyScope::incidentCan($id,$manage?'collaborate':'view'):($type==='eoc'&&$manage?AgencyScope::canManageEoc($org):AgencyScope::ownsOrganization($org,$manage?'update':'view'));if(!$allowed)throw new HttpException(404,'Destination record not found.');
  $restricted=!empty($r['is_restricted'])||strtolower((string)($r['record_classification']??''))==='restricted'||($r['distribution_classification']??'')==='restricted';if($restricted&&!AgencyScope::canViewRestricted($org))throw new HttpException(404,'Destination record not found.');$r['_restricted']=$restricted;return $r;
 }
 public static function attach(int $snapshot,string $type,int $id):void
 {
  $pdo=Database::connection();$pdo->beginTransaction();try{$table=match($type){'incident'=>'incidents','sitrep'=>'situation_reports','eoc'=>'eoc_activations',default=>throw new HttpException(422,'Choose a valid destination.')};$pdo->prepare("SELECT id FROM $table WHERE id=? FOR UPDATE")->execute([$id]);$target=self::target($type,$id,true);$row=self::find($snapshot);if((int)$row['organization_id']!==(int)$target['organization_id'])throw new HttpException(422,'Choose Weather evidence owned by the destination agency.');if($row['is_restricted']&&!$target['_restricted'])throw new HttpException(422,'Restricted evidence needs a restricted destination.');
   if($type==='sitrep'){$q=$pdo->prepare('SELECT * FROM situation_reports WHERE id=? FOR UPDATE');$q->execute([$id]);$target=$q->fetch();if(!$target||$target['workflow_status']!=='draft')throw new HttpException(409,'Return the SITREP to Draft before changing its evidence.');$details=SitrepDetails::decode($target['reporting_details_json']??null);$copies=$details['weather_snapshots']??[];if(!in_array($snapshot,array_column($copies,'id'),true)){$copies[]=array_intersect_key($row,array_flip(['id','organization_id','title','source_kind','source_id','is_restricted','captured_at','data','snapshot_sha256','snapshot_json']));$details['weather_snapshots']=$copies;$json=json_encode($details,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);if(strlen($json)>4194304)throw new HttpException(422,'Choose fewer attachments to keep the SITREP evidence under 4 MiB.');$old=json_encode($target,JSON_THROW_ON_ERROR);$pdo->prepare('INSERT INTO situation_report_revisions(situation_report_id,revision_number,snapshot_json,snapshot_sha256,change_reason,changed_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$id,$target['revision_number'],$old,hash('sha256',$old),'Weather evidence attached',(int)Auth::user()['id']]);$pdo->prepare('UPDATE situation_reports SET reporting_details_json=?,revision_number=revision_number+1,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$json,(int)Auth::user()['id'],$id]);}}
   else{$table=$type==='incident'?'incidents':'eoc_activations';$pdo->prepare("SELECT id FROM $table WHERE id=? FOR UPDATE")->execute([$id]);$pdo->prepare('INSERT IGNORE INTO weather_snapshot_links(snapshot_id,target_type,target_id,attached_by,attached_at) VALUES(?,?,?,?,NOW())')->execute([$snapshot,$type,$id,(int)Auth::user()['id']]);}$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}Audit::log('weather.evidence_attached',$type,$id,['snapshot_id'=>$snapshot]);
 }
 public static function detach(int $snapshot,string $type,int $id):void
 {
  $pdo=Database::connection();$pdo->beginTransaction();try{
   $table=match($type){'incident'=>'incidents','sitrep'=>'situation_reports','eoc'=>'eoc_activations',default=>throw new HttpException(422,'Choose a valid destination.')};$pdo->prepare("SELECT id FROM $table WHERE id=? FOR UPDATE")->execute([$id]);$target=self::target($type,$id,true);
   if($type==='sitrep'){
    if($target['workflow_status']!=='draft')throw new HttpException(409,'Return the SITREP to Draft before changing its evidence.');$details=SitrepDetails::decode($target['reporting_details_json']??null);$copies=$details['weather_snapshots']??[];$remaining=array_values(array_filter($copies,static fn($s)=>(int)$s['id']!==$snapshot));
    if(count($copies)!==count($remaining)){$details['weather_snapshots']=$remaining;$old=json_encode($target,JSON_THROW_ON_ERROR);$pdo->prepare('INSERT INTO situation_report_revisions(situation_report_id,revision_number,snapshot_json,snapshot_sha256,change_reason,changed_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$id,$target['revision_number'],$old,hash('sha256',$old),'Weather evidence removed',(int)Auth::user()['id']]);$pdo->prepare('UPDATE situation_reports SET reporting_details_json=?,revision_number=revision_number+1,updated_by=?,updated_at=NOW() WHERE id=?')->execute([json_encode($details,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),(int)Auth::user()['id'],$id]);}
   }else{$pdo->prepare('DELETE FROM weather_snapshot_links WHERE snapshot_id=? AND target_type=? AND target_id=?')->execute([$snapshot,$type,$id]);}$pdo->commit();
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}Audit::log('weather.evidence_removed',$type,$id,['snapshot_id'=>$snapshot]);
 }
 public static function delete(int $id,string $hash,string $confirmation):void
 {
  if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to remove this saved snapshot.');$pdo=Database::connection();$pdo->beginTransaction();try{$pdo->prepare('SELECT id FROM weather_snapshots WHERE id=? FOR UPDATE')->execute([$id]);$row=self::find($id);if(!AgencyScope::ownsOrganization((int)$row['organization_id'],'update'))throw new HttpException(403,'Choose a snapshot you can manage.');if(!hash_equals($row['snapshot_sha256'],$hash))throw new HttpException(409,'Reload this snapshot before deleting.');$q=$pdo->prepare('SELECT COUNT(*) FROM weather_snapshot_links WHERE snapshot_id=?');$q->execute([$id]);if((int)$q->fetchColumn())throw new HttpException(409,'Remove this snapshot from linked incidents or EOC activations first.');$pdo->prepare('DELETE FROM weather_snapshots WHERE id=?')->execute([$id]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}Audit::log('weather.snapshot_deleted','weather_snapshot',$id,['organization_id'=>$row['organization_id'],'saved_sitrep_copies_preserved'=>true]);
 }
 public static function forTarget(string $type,int $id):array
 {
  if(!self::ready())return [];$target=self::target($type,$id);if($type==='sitrep')return SitrepDetails::decode($target['reporting_details_json']??null)['weather_snapshots']??[];
  $q=Database::connection()->prepare('SELECT s.* FROM weather_snapshot_links l JOIN weather_snapshots s ON s.id=l.snapshot_id WHERE l.target_type=? AND l.target_id=? ORDER BY l.attached_at,s.id');$q->execute([$type,$id]);$out=[];foreach($q->fetchAll() as $row){if($row['is_restricted']&&!AgencyScope::canViewRestricted((int)$row['organization_id']))continue;$out[]=self::decode($row);}return $out;
 }
 private static function renderForecast(?array $forecast):void
 {
  if(!$forecast)return;
  echo '<section class="report-forecast border-top pt-3 mt-3"><h4 class="h5 print-keep-next">Forecast — not observed conditions</h4>';
  echo '<p>'.View::e($forecast['source']??'Forecast source not recorded').'<br>'.View::e($forecast['source_url']??'').'</p>';
  echo '<p>Issued (UTC): '.View::e($forecast['issued_at_utc']??'Not recorded').' | Retrieved (UTC): '.View::e($forecast['fetched_at_utc']??'Not recorded').'<br>Location: '.View::e(($forecast['latitude']??'Unknown').', '.($forecast['longitude']??'Unknown')).'</p>';
  if(!empty($forecast['stale_at_capture']))echo '<p class="alert alert-warning">This forecast was more than six hours old when the snapshot was captured.</p>';
  echo '<div class="print-table-flow table-responsive"><table class="table table-sm"><thead><tr><th>Forecast valid time (UTC)</th><th>Wind speed (provider value)</th><th>Wind from (provider value)</th></tr></thead><tbody>';
  foreach($forecast['periods']??[] as $period)echo '<tr><td>'.View::e($period['startTime']??'Not recorded').'</td><td>'.View::e($period['windSpeed']??'Unknown').'</td><td>'.View::e($period['windDirection']??'Unknown').'</td></tr>';
  echo '</tbody></table></div><p class="small text-secondary">Frozen forecast guidance; these are not measured conditions.</p></section>';
 }
 public static function render(array $rows):void
 {
  foreach($rows as $s){if(isset($s['snapshot_json'])&&!hash_equals($s['snapshot_sha256'],hash('sha256',$s['snapshot_json'])))throw new HttpException(409,'Saved Weather evidence failed its integrity check.');$d=$s['data'];echo '<section class="report-snapshot border rounded p-3 my-3"><h3 class="h5 print-keep-next">'.View::e($s['title']).'</h3><p class="small">'.View::e(self::label($s['source_kind']).' | Captured '.$s['captured_at']).'</p><dl>';foreach($d['facts']??[] as $key=>$value)echo '<dt>'.View::e($key).'</dt><dd>'.nl2br(View::e((string)$value)).'</dd>';echo '</dl>';if($d['rows']??[]){$keys=array_keys($d['rows'][0]);echo '<div class="print-table-flow table-responsive"><table class="table table-sm"><thead><tr>';foreach($keys as $key)echo '<th>'.View::e($key).'</th>';echo '</tr></thead><tbody>';foreach($d['rows'] as $r){echo '<tr>';foreach($keys as $key)echo '<td>'.View::e((string)($r[$key]??'')).'</td>';echo '</tr>';}echo '</tbody></table></div>';}foreach($d['graphs']??[] as $svg){if(str_starts_with(trim($svg),'<svg')&&!preg_match('/<\s*(script|foreignObject|iframe|image|use)\b|\bon[a-z]+\s*=|\bhref\s*=|url\s*\(/i',$svg))echo '<div class="avoid-break mb-3">'.$svg.'</div>';}self::renderForecast($d['forecast']??null);echo '<p class="small text-secondary">Saved evidence; later provider updates do not change this copy.</p></section>';}
 }
}
