<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{AgencyScope,Audit,Auth,Config,Database,HttpException,ModuleRegistry};
final class Snapshots
{
 private static bool $schemaReady=false;
 public static function ready():bool{if(self::$schemaReady)return true;return self::$schemaReady=(bool)Database::connection()->query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='river_gauge_snapshots'")->fetchColumn();}
 public static function capture(int $stationId,?int $incidentId,string $title,string $notes,int $user,bool $includeGraph=false,int $graphHours=72,string $graphDate=''):int
 {
  ModuleRegistry::requireActive('river-gauges');$pdo=Database::connection();$q=$pdo->prepare('SELECT s.*,o.name agency_name FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id WHERE s.id=?');$q->execute([$stationId]);$s=$q->fetch();if(!$s)throw new HttpException(404,'Gauge not found.');
  if(trim($title)===''||mb_strlen($title)>190||mb_strlen($notes)>2000)throw new HttpException(422,'Enter a snapshot title up to 190 characters and notes up to 2,000 characters.');
  $incident=null;if($incidentId){$q=$pdo->prepare('SELECT id,incident_number,name,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');$q->execute([$incidentId]);$incident=$q->fetch();if(!$incident)throw new HttpException(404,'Incident not found.');}
  $latest=AlertStatus::latest($stationId);if(!$latest)throw new HttpException(422,'Save or import a gauge reading before taking a snapshot.');$readings=[];
  foreach($latest as $r)$readings[]=['measurement'=>Measurements::label($r['parameter_code']),'parameter_code'=>$r['parameter_code'],'series_id'=>$r['series_id'],'value'=>$r['value_text'],'unit'=>$r['unit'],'observed_at'=>$r['observed_at'],'source'=>$r['source'],'quality'=>$r['quality'],'observer'=>$r['observer_name']??''];
  $data=['version'=>1,'station_id'=>$stationId,'gauge_name'=>$s['name'],'agency'=>$s['agency_name'],'reference'=>$s['reference_description'],'timezone'=>(string)Config::get('app.timezone','America/New_York'),'captured_at'=>date('Y-m-d H:i:s'),'incident'=>$incident,'readings'=>$readings,'status'=>AlertStatus::evaluate($s,$latest,AlertStatus::rules($stationId))];if($includeGraph){
   if(!in_array($graphHours,[24,72,168],true))throw new HttpException(422,'Choose a graph period of 24 hours, 72 hours or 7 days.');
   $zone=new \DateTimeZone($data['timezone']);$end=new \DateTimeImmutable('now',$zone);$start=$end->modify('-'.$graphHours.' hours');
   if($graphDate!==''){$day=\DateTimeImmutable::createFromFormat('!Y-m-d',$graphDate,$zone);if(!$day||$day->format('Y-m-d')!==$graphDate||$day>$end)throw new HttpException(422,'Choose a valid graph start date that is not in the future.');$start=$day;$candidate=$day->modify('+'.$graphHours.' hours');if($candidate<$end)$end=$candidate;}
   $q=$pdo->prepare('SELECT * FROM river_gauge_readings WHERE station_id=? AND observed_at BETWEEN ? AND ? ORDER BY observed_at DESC,id DESC LIMIT 1001');$q->execute([$stationId,$start->format('Y-m-d H:i:s'),$end->format('Y-m-d H:i:s')]);$history=$q->fetchAll();
   $data['graph']=['start'=>$start->getTimestamp(),'end'=>$end->getTimestamp(),'timezone'=>$data['timezone'],'limited'=>count($history)>1000,'groups'=>ReadingGraph::groups(array_slice($history,0,1000))];$data['version']=2;
  }$json=json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
  $pdo->prepare('INSERT INTO river_gauge_snapshots(organization_id,station_id,incident_id,title,notes,is_restricted,snapshot_json,snapshot_sha256,captured_by,captured_at) VALUES(?,?,?,?,?,?,?,?,?,?)')->execute([$s['organization_id'],$stationId,$incidentId,$title,$notes,(int)($incident['is_restricted']??0),$json,hash('sha256',$json),$user,$data['captured_at']]);return (int)$pdo->lastInsertId();
 }
 public static function canDelete(array $snapshot):bool{return Auth::can('river_gauges.manage')&&AgencyScope::ownsOrganization((int)$snapshot['organization_id'],'update');}
 public static function delete(int $id,string $expectedHash,string $confirmation):int
 {
  ModuleRegistry::requireActive('river-gauges');Auth::requirePermission('river_gauges.manage');$snapshot=self::find($id);if(!self::canDelete($snapshot))throw new HttpException(404,'Snapshot not found.');
  if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to remove this saved snapshot.');
  if(!hash_equals($snapshot['snapshot_sha256'],$expectedHash))throw new HttpException(409,'The snapshot changed. Reload it before deleting.');
  $pdo=Database::connection();$pdo->beginTransaction();try{$q=$pdo->prepare('DELETE FROM river_gauge_snapshots WHERE id=? AND organization_id=? AND snapshot_sha256=?');$q->execute([$id,$snapshot['organization_id'],$expectedHash]);if($q->rowCount()!==1)throw new HttpException(409,'This snapshot was already removed or changed.');Audit::log('river_gauge.snapshot_deleted','river_gauge_snapshot',$id,['organization_id'=>(int)$snapshot['organization_id'],'station_id'=>(int)$snapshot['station_id'],'title'=>$snapshot['title'],'snapshot_sha256'=>$expectedHash,'saved_sitrep_copies_preserved'=>true]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}return (int)$snapshot['station_id'];
 }
 private static function readable(array $row):bool
 {
  if(!Auth::can('river_gauges.view'))return false;
  if($row['incident_id']){
   if(!Auth::can('incidents.view')||!AgencyScope::incidentCan((int)$row['incident_id'],'view'))return false;
   [$where,$args]=AgencyScope::restrictionSql('i');$q=Database::connection()->prepare('SELECT i.id FROM incidents i WHERE i.id=? AND i.voided_at IS NULL AND '.$where);$q->execute([$row['incident_id'],...$args]);if(!$q->fetchColumn())return false;
  }elseif(!AgencyScope::ownsOrganization((int)$row['organization_id'],'view'))return false;
  return !$row['is_restricted']||AgencyScope::canViewRestricted((int)$row['organization_id']);
 }
 private static function unpack(array $row):array
 {
  if(!hash_equals($row['snapshot_sha256'],hash('sha256',$row['snapshot_json'])))throw new HttpException(409,'The saved gauge snapshot failed its integrity check.');
  $row['data']=json_decode($row['snapshot_json'],true,32,JSON_THROW_ON_ERROR);return $row;
 }
 public static function find(int $id):array
 {
  ModuleRegistry::requireActive('river-gauges');$q=Database::connection()->prepare('SELECT s.*,COALESCE(i.is_restricted,0) current_restricted FROM river_gauge_snapshots s LEFT JOIN incidents i ON i.id=s.incident_id WHERE s.id=?');$q->execute([$id]);$row=$q->fetch();if(!$row||!self::readable($row))throw new HttpException(404,'Gauge snapshot not found.');$row['is_restricted']=max((int)$row['is_restricted'],(int)$row['current_restricted']);return self::unpack($row);
 }
 public static function choices(?int $station=null,?int $incident=null):array
 {
  if(!isset(ModuleRegistry::enabled()['river-gauges'])||!Auth::can('river_gauges.view')||!self::ready())return [];
  $args=[];$where='1=1';if(!Auth::isSystemAdmin()){$ids=AgencyScope::organizationIds();[$incidentScope,$incidentArgs]=AgencyScope::incidentSql('i');$where='('.($ids?'s.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')':'0=1').' OR (s.incident_id IS NOT NULL AND '.$incidentScope.'))';$args=[...$ids,...$incidentArgs];}
  if($station){$where.=' AND s.station_id=?';$args[]=$station;}if($incident){$where.=' AND s.incident_id=?';$args[]=$incident;}
  $q=Database::connection()->prepare('SELECT s.*,COALESCE(i.is_restricted,0) current_restricted FROM river_gauge_snapshots s LEFT JOIN incidents i ON i.id=s.incident_id WHERE '.$where.' ORDER BY s.id DESC LIMIT 100');$q->execute($args);$rows=[];foreach($q->fetchAll() as $row)if(self::readable($row)){$row['is_restricted']=max((int)$row['is_restricted'],(int)$row['current_restricted']);$rows[]=self::unpack($row);}return $rows;
 }
 /** Copy trusted source records; never accept snapshot content posted by a client. */
 public static function copySelection(mixed $ids,array $previous,string $distribution):array
 {
  ModuleRegistry::requireActive('river-gauges');if(!is_array($ids)||count($ids)>20)throw new HttpException(422,'Select up to 20 river gauge snapshots.');$copies=[];
  foreach($ids as $value)if(!is_scalar($value)||!ctype_digit((string)$value)||(int)$value<1)throw new HttpException(422,'Choose valid gauge snapshots.');
  foreach(array_unique(array_map('intval',$ids)) as $id){$retained=null;foreach($previous as $old)if((int)$old['id']===(int)$id){$retained=$old;break;}
   if($retained)$copy=$retained;else{$row=self::find((int)$id);$copy=array_intersect_key($row,array_flip(['id','title','notes','is_restricted','snapshot_sha256','data']));}
   if(!empty($copy['is_restricted'])&&$distribution!=='restricted')throw new HttpException(422,'Restricted gauge snapshots require restricted SITREP distribution.');$copies[]=$copy;
  }
  return $copies;
 }
}
