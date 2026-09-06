<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;
use App\Core\AgencyScope;use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Database;use App\Core\HttpException;use App\Core\Request;use App\Core\Session;use App\Core\Url;use App\Core\View;
final class HydrantController
{
 public function form():void
 {
  Auth::requirePermission('mapping.import');$hydrant=$this->hydrant((int)Request::input('id'));$geometry=$this->geometry($hydrant);
  $properties=$hydrant['properties_json']?json_decode((string)$hydrant['properties_json'],true):[];if(!is_array($properties))$properties=[];
  $hydrant['latitude']=$geometry['coordinates'][1];$hydrant['longitude']=$geometry['coordinates'][0];$hydrant['description']=(string)($properties['description']??'');
  View::renderModule('operational-map','hydrant-form',compact('hydrant'));
 }
 public function save():void
 {
  Auth::requirePermission('mapping.import');Csrf::verify();$id=(int)Request::input('id');$hydrant=$this->hydrant($id);$name=trim((string)Request::input('name'));$description=trim((string)Request::input('description'));$externalId=trim((string)Request::input('external_id'));
  $latitude=$this->coordinate(Request::input('latitude'),-90,90,'latitude');$longitude=$this->coordinate(Request::input('longitude'),-180,180,'longitude');$active=Request::input('is_active')?1:0;
  if($name===''||mb_strlen($name)>190||mb_strlen($description)>2000||mb_strlen($externalId)>190)throw new HttpException(422,'Enter valid hydrant details within the field limits.');
  $properties=$hydrant['properties_json']?json_decode((string)$hydrant['properties_json'],true):[];if(!is_array($properties))$properties=[];$properties['description']=$description;unset($properties['name']);
  $geometry=json_encode(['type'=>'Point','coordinates'=>[$longitude,$latitude]],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$propertiesJson=json_encode($properties,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
  Database::connection()->prepare('UPDATE operational_map_features SET name=?,geometry_type=\'Point\',geometry_json=?,properties_json=?,external_id=?,is_active=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$name,$geometry,$propertiesJson,$externalId?:null,$active,(int)Auth::user()['id'],$id]);
  Audit::log('mapping.hydrant_updated','operational_map_feature',$id,['organization_id'=>(int)$hydrant['organization_id'],'active'=>(bool)$active]);Session::flash('success','Hydrant map point updated.');Url::redirect('operational-map');
 }
 private function hydrant(int $id):array
 {
  $stmt=Database::connection()->prepare("SELECT f.*,o.name organization_name,c.name collection_name FROM operational_map_features f JOIN organizations o ON o.id=f.organization_id JOIN operational_map_collections c ON c.id=f.collection_id WHERE f.id=? AND f.category='hydrant'");$stmt->execute([$id]);$hydrant=$stmt->fetch();
  if(!$hydrant||!AgencyScope::ownsOrganization((int)$hydrant['organization_id'],'update'))throw new HttpException(404,'Editable hydrant not found.');return $hydrant;
 }
 private function geometry(array $hydrant):array
 {
  try{$geometry=json_decode((string)$hydrant['geometry_json'],true,32,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new HttpException(422,'This hydrant has invalid map geometry.');}
  if(($geometry['type']??'')!=='Point'||!isset($geometry['coordinates'][0],$geometry['coordinates'][1])||!is_numeric($geometry['coordinates'][0])||!is_numeric($geometry['coordinates'][1]))throw new HttpException(422,'Only point hydrants can be edited here.');return $geometry;
 }
 private function coordinate(mixed $value,float $minimum,float $maximum,string $label):float
 {
  $value=trim((string)$value);if($value===''||!is_numeric($value))throw new HttpException(422,'Enter a numeric '.$label.'.');$coordinate=(float)$value;if(!is_finite($coordinate)||$coordinate<$minimum||$coordinate>$maximum)throw new HttpException(422,'The '.$label.' is outside the permitted range.');return round($coordinate,7);
 }
}
