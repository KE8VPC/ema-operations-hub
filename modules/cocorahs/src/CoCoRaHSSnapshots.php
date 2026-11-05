<?php
declare(strict_types=1);
namespace Modules\CoCoRaHS;
use App\Core\{AgencyScope,Audit,Auth,Database,HttpException,ModuleRegistry};
final class CoCoRaHSSnapshots
{
 public static function ready():bool{return (bool)Database::connection()->query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='cocorahs_snapshots'")->fetchColumn();}
 public static function capture(array $data,int $organization,?int $incident,string $title):int
 {
  ModuleRegistry::requireActive('cocorahs');\App\Core\AgencyModules::requireForUser('cocorahs');Auth::requirePermission('cocorahs.manage');
  if(!self::ready())throw new HttpException(409,'Apply CoCoRaHS migrations before saving reporting snapshots.');
  if(!AgencyScope::ownsOrganization($organization,'update'))throw new HttpException(403,'Choose an agency you can manage.');
  if(trim($title)===''||mb_strlen($title)>190)throw new HttpException(422,'Enter a snapshot title up to 190 characters.');
  if(!$data['rows'])throw new HttpException(422,'There are no saved reports in this period to capture.');
  $pdo=Database::connection();$restricted=0;$owner=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$owner->execute([$organization]);if(!$owner->fetchColumn())throw new HttpException(422,'Choose an active reporting agency.');
  if($incident){if(!Auth::can('incidents.view')||!Auth::can('incidents.update')||!AgencyScope::incidentCan($incident,'collaborate'))throw new HttpException(404,'Incident not found.');$q=$pdo->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');$q->execute([$incident]);$row=$q->fetch();if(!$row||(int)$row['organization_id']!==$organization)throw new HttpException(422,'The linked incident must belong to the selected agency.');$restricted=(int)$row['is_restricted'];if($restricted&&!AgencyScope::canViewRestricted($organization))throw new HttpException(404,'Incident not found.');}
  $data['captured_at']=date('Y-m-d H:i:s');$json=json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
  if(strlen($json)>524288)throw new HttpException(422,'Choose a shorter period to keep this reporting snapshot under 512 KiB.');
  $pdo->prepare('INSERT INTO cocorahs_snapshots(organization_id,incident_id,station_number,title,is_restricted,snapshot_json,snapshot_sha256,captured_by,captured_at) VALUES(?,?,?,?,?,?,?,?,NOW())')->execute([$organization,$incident,$data['station']['station_number'],trim($title),$restricted,$json,hash('sha256',$json),(int)Auth::user()['id']]);$id=(int)$pdo->lastInsertId();Audit::log('cocorahs.snapshot_saved','cocorahs_snapshot',$id,['organization_id'=>$organization,'incident_id'=>$incident]);return $id;
 }
 public static function find(int $id):array
 {
  ModuleRegistry::requireActive('cocorahs');\App\Core\AgencyModules::requireForUser('cocorahs');Auth::requirePermission('cocorahs.view');if(!self::ready())throw new HttpException(409,'Apply CoCoRaHS migrations before viewing reporting snapshots.');$q=Database::connection()->prepare('SELECT s.*,COALESCE(i.is_restricted,0) current_restricted FROM cocorahs_snapshots s LEFT JOIN incidents i ON i.id=s.incident_id WHERE s.id=?');$q->execute([$id]);$row=$q->fetch();
  if(!$row||!AgencyScope::ownsOrganization((int)$row['organization_id'],'view'))throw new HttpException(404,'Snapshot not found.');
  if($row['incident_id']&&(!Auth::can('incidents.view')||!AgencyScope::incidentCan((int)$row['incident_id'],'view')))throw new HttpException(404,'Snapshot not found.');
  $row['is_restricted']=max((int)$row['is_restricted'],(int)$row['current_restricted']);if($row['is_restricted']&&!AgencyScope::canViewRestricted((int)$row['organization_id']))throw new HttpException(404,'Snapshot not found.');
  if(!hash_equals($row['snapshot_sha256'],hash('sha256',$row['snapshot_json'])))throw new HttpException(409,'Snapshot integrity check failed.');$row['data']=json_decode($row['snapshot_json'],true,32,JSON_THROW_ON_ERROR);return $row;
 }
 public static function choices(?int $incident=null):array
 {
  if(!isset(ModuleRegistry::available()['cocorahs'])||!Auth::can('cocorahs.view')||!self::ready())return [];
  $pdo=Database::connection();$args=[];$where='1=1';if(Auth::isSystemAdmin()&&\App\Core\SingleAgencyMode::enabled()){$id=\App\Core\SingleAgencyMode::organizationId();if($id<1)return [];$where='organization_id=?';$args=[$id];}elseif(!Auth::isSystemAdmin()){$ids=AgencyScope::organizationIds();if(!$ids)return [];$where='organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;}
  if($incident){$where.=' AND incident_id=?';$args[]=$incident;}$q=$pdo->prepare('SELECT id FROM cocorahs_snapshots WHERE '.$where.' ORDER BY id DESC LIMIT 100');$q->execute($args);$out=[];foreach($q->fetchAll(\PDO::FETCH_COLUMN) as $id){try{$out[]=self::find((int)$id);}catch(HttpException $e){if($e->status!==404)throw $e;}}return $out;
 }
 public static function copySelection(mixed $ids,array $previous,string $distribution,int $organization):array
 {
  ModuleRegistry::requireActive('cocorahs');\App\Core\AgencyModules::requireForUser('cocorahs');if(!is_array($ids)||count($ids)>20)throw new HttpException(422,'Select up to 20 CoCoRaHS snapshots.');$copies=[];
  foreach(array_unique($ids,SORT_REGULAR) as $id){if(!is_scalar($id)||!ctype_digit((string)$id)||(int)$id<1)throw new HttpException(422,'Select valid snapshot IDs.');$copy=null;foreach($previous as $old)if((int)$old['id']===(int)$id)$copy=$old;
   if(!$copy){$row=self::find((int)$id);$copy=array_intersect_key($row,array_flip(['id','organization_id','title','is_restricted','snapshot_sha256','data']));}
   if((int)$copy['organization_id']!==$organization)throw new HttpException(422,'Choose CoCoRaHS snapshots owned by the reporting agency.');
   if($copy['is_restricted']&&$distribution!=='restricted')throw new HttpException(422,'Restricted CoCoRaHS snapshots require restricted report distribution.');$copies[]=$copy;
  }if(strlen(json_encode($copies,JSON_THROW_ON_ERROR))>2097152)throw new HttpException(422,'Choose fewer CoCoRaHS snapshots to keep the report copy under 2 MiB.');return $copies;
 }
}
