<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;
use Modules\OperationalMap\MapData;
use Modules\OperationalMap\RoadClosurePublication;

final class RoadClosureController
{
    public function index(): void
    {
        Auth::requirePermission('mapping.import');
        [$where,$params]=$this->ownedOrganizationCondition('f.organization_id');
        $publicationJoin=$this->publicationTableAvailable()?"LEFT JOIN operational_map_public_closures p ON p.feature_id=f.id":"";$publicationColumns=$this->publicationTableAvailable()?"p.status publication_status,p.last_verified_at,p.updated_at publication_updated_at":"NULL publication_status,NULL last_verified_at,NULL publication_updated_at";
        $statement=Database::connection()->prepare("SELECT f.id,f.name,f.organization_id,f.incident_id,f.geometry_type,f.properties_json,f.is_active,f.updated_at,o.name organization_name,i.incident_number,i.name incident_name,$publicationColumns FROM operational_map_features f JOIN organizations o ON o.id=f.organization_id LEFT JOIN incidents i ON i.id=f.incident_id $publicationJoin WHERE f.category='road_closure' AND $where ORDER BY f.is_active DESC,f.updated_at DESC,f.name");
        $statement->execute($params);
        $rows=array_values(array_filter($statement->fetchAll(),static fn(array $row):bool=>$row['incident_id']===null||AgencyScope::incidentCan((int)$row['incident_id'],'view')));
        $closures=array_map(function(array $row):array{$properties=$this->properties($row);return array_merge($row,['description'=>(string)($properties['description']??''),'reason'=>(string)($properties['reason']??''),'effective_at'=>(string)($properties['effective_at']??''),'expected_reopen_at'=>(string)($properties['expected_reopen_at']??'')]);},$rows);
        View::renderModule('operational-map','road-closures',compact('closures'));
    }

    public function form(): void
    {
        Auth::requirePermission('mapping.import');
        $id=(int)Request::input('id');
        $ohgoId=$id===0?(int)Request::input('ohgo_id'):0;
        $closure=$id>0?$this->closure($id):($ohgoId>0?$this->closureFromOhgo($ohgoId):$this->blankClosure());
        $organizations=$this->organizations();
        $incidents=$this->incidents();
        $settings=MapData::displaySettings();$publicAvailable=$this->publicationTableAvailable();$publication=$publicAvailable&&$id>0?$this->publication($id):null;
        View::renderModule('operational-map','road-closure-form',compact('closure','organizations','incidents','settings','publicAvailable','publication'));
    }

    public function save(): void
    {
        Auth::requirePermission('mapping.import');Csrf::verify();
        $id=(int)Request::input('id');$existing=$id>0?$this->closure($id):null;$ohgoId=$existing?0:(int)Request::input('ohgo_id');$ohgo=$ohgoId>0?$this->ohgoRecord($ohgoId,true):null;
        $organizationId=(int)Request::input('organization_id');
        if(!$this->canUpdateOrganization($organizationId))throw new HttpException(403,'You cannot create a closure for that organization.');
        if($existing&&$organizationId!==(int)$existing['organization_id'])throw new HttpException(422,'The owning organization cannot be changed after a closure is created.');
        $name=trim((string)Request::input('name'));$description=trim((string)Request::input('description'));$reason=trim((string)Request::input('reason'));
        if($name===''||mb_strlen($name)>190||mb_strlen($description)>2000||mb_strlen($reason)>100)throw new HttpException(422,'Enter valid closure details within the field limits.');
        $start=[$this->coordinate(Request::input('start_longitude'),-180,180,'start longitude'),$this->coordinate(Request::input('start_latitude'),-90,90,'start latitude')];
        $endLatitude=trim((string)Request::input('end_latitude'));$endLongitude=trim((string)Request::input('end_longitude'));
        if(($endLatitude==='')!==($endLongitude===''))throw new HttpException(422,'Enter both ending coordinates, or leave both blank for a single-point closure.');
        $geometry=$endLatitude===''?['type'=>'Point','coordinates'=>$start]:['type'=>'LineString','coordinates'=>[$start,[$this->coordinate($endLongitude,-180,180,'end longitude'),$this->coordinate($endLatitude,-90,90,'end latitude')]]];
        $incidentId=(int)Request::input('incident_id');if($incidentId>0)$this->requireIncidentAccess($incidentId);
        $effectiveAt=$this->dateTime(Request::input('effective_at'),'effective time');$expectedReopenAt=$this->dateTime(Request::input('expected_reopen_at'),'expected reopening time',true);
        if($expectedReopenAt!==null&&$effectiveAt!==null&&$expectedReopenAt<$effectiveAt)throw new HttpException(422,'Expected reopening cannot be before the effective time.');
        $active=Request::input('is_active')?1:0;$userId=(int)Auth::user()['id'];
        $canPublish=Auth::can('mapping.public_closures.manage');
        $publicSettingsPresent=Request::input('publication_settings_present')==='1';
        $publicRequested=Request::input('make_public')==='1';
        if(!$canPublish&&($publicSettingsPresent||$publicRequested))throw new HttpException(403,'Managing public road-closure notices requires Manage public road closures permission.');
        if(!$canPublish&&!$active&&$existing&&$this->publicationTableAvailable()&&($this->publication($id)['status']??'')==='published')throw new HttpException(403,'A public-closure manager must withdraw the public notice before this closure can be cleared.');$publicDescription=trim((string)Request::input('public_description'));
        if(mb_strlen($publicDescription)>1000)throw new HttpException(422,'The public note must be 1000 characters or fewer.');
        if($publicRequested&&!$this->publicationTableAvailable())throw new HttpException(409,'Apply the pending Operational Mapping database update before making a closure public.');
        $properties=$existing?$this->properties($existing):[];$properties=array_merge($properties,['description'=>$description,'reason'=>$reason,'effective_at'=>$effectiveAt?->format('Y-m-d H:i:s'),'expected_reopen_at'=>$expectedReopenAt?->format('Y-m-d H:i:s'),'entry_method'=>$ohgo?'ohgo_review':'manual']);
        if($ohgo){$properties['source_provider']='OHGO';$properties['source_record_id']=(int)$ohgo['id'];$properties['source_provider_id']=(string)$ohgo['provider_id'];$properties['source_resource_type']=(string)$ohgo['resource_type'];$properties['source_last_seen_at']=(string)$ohgo['last_seen_at'];}
        $geometryJson=json_encode($geometry,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$propertiesJson=json_encode($properties,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        $pdo=Database::connection();$autoWithdrawn=false;$publicChange=null;$pdo->beginTransaction();
        try{
            if($existing){
                $lock=$pdo->prepare('SELECT id FROM operational_map_features WHERE id=? FOR UPDATE');$lock->execute([$id]);$lock->fetchAll();
                if(!$canPublish&&!$active&&$this->publicationTableAvailable()&&($this->publication($id)['status']??'')==='published')throw new HttpException(403,'A public-closure manager must withdraw the public notice before this closure can be cleared.');
                $statement=$pdo->prepare("UPDATE operational_map_features SET incident_id=?,name=?,geometry_type=?,geometry_json=?,properties_json=?,is_active=?,updated_by=?,updated_at=NOW() WHERE id=? AND category='road_closure'");
                $statement->execute([$incidentId?:null,$name,$geometry['type'],$geometryJson,$propertiesJson,$active,$userId,$id]);

            }else{
                $collectionId=$this->manualCollection($pdo,$organizationId,$userId);
                $statement=$pdo->prepare("INSERT INTO operational_map_features(feature_uuid,collection_id,organization_id,incident_id,name,category,geometry_type,geometry_json,properties_json,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,'road_closure',?,?,?,?,?,?,NOW(),NOW())");
                $statement->execute([MapData::uuid(),$collectionId,$organizationId,$incidentId?:null,$name,$geometry['type'],$geometryJson,$propertiesJson,$active,$userId,$userId]);$id=(int)$pdo->lastInsertId();
                if($ohgo){$action=$pdo->prepare("INSERT INTO ohgo_provider_actions(provider_record_id,action_type,feature_id,acted_by,acted_at,notes) VALUES(?,'created_local_closure',?,?,NOW(),'Created through explicit OHGO review.')");$action->execute([$ohgoId,$id,$userId]);}
            }
            if($canPublish&&$this->publicationTableAvailable()&&($publicSettingsPresent||$publicRequested||!$active))$publicChange=RoadClosurePublication::save($pdo,$id,$publicRequested&&(bool)$active,['name'=>$name,'public_description'=>$publicDescription,'reason_category'=>$this->publicReason($reason),'effective_at'=>$effectiveAt?->format('Y-m-d H:i:s'),'expected_reopen_at'=>$expectedReopenAt?->format('Y-m-d H:i:s'),'geometry_json'=>$geometryJson],$userId);
            $pdo->commit();
        }catch(\Throwable $exception){if($pdo->inTransaction())$pdo->rollBack();throw $exception;}
        Audit::log($existing?'mapping.road_closure_updated':'mapping.road_closure_created','operational_map_feature',$id,['organization_id'=>$organizationId,'incident_id'=>$incidentId?:null,'active'=>(bool)$active,'geometry_type'=>$geometry['type'],'source'=>$ohgo?'ohgo_review':'manual','ohgo_record_id'=>$ohgoId?:null]);
        if($publicChange!==null)Audit::log('mapping.public_closure_'.$publicChange,'operational_map_feature',$id,['organization_id'=>$organizationId,'source'=>'closure_save_checkbox']);
        if($autoWithdrawn)Audit::log('mapping.public_closure_withdrawn','operational_map_feature',$id,['organization_id'=>$organizationId,'reason'=>'operational_closure_cleared']);
        Session::flash('success',in_array($publicChange,['published','updated'],true)?'Road closure saved and published on the public conditions map.':($publicChange==='withdrawn'?'Road closure saved and its public notice withdrawn.':($autoWithdrawn?'Road closure cleared and its public notice withdrawn.':($existing?'Road closure updated.':'Road closure added to the authorized maps.'))));Url::redirect('operational-map/road-closures');
    }

    public function publicationForm(): void
    {
        Auth::requirePermission('mapping.import');Auth::requirePermission('mapping.public_closures.manage');
        $closure=$this->closure((int)Request::input('id'));$publication=$this->publication((int)$closure['id']);$properties=$this->properties($closure);
        if(!$publication)$publication=['status'=>'draft','public_title'=>$closure['name'],'public_description'=>'','road_name'=>$closure['name'],'closure_limits'=>'','direction'=>'','reason_category'=>$this->publicReason((string)($properties['reason']??'')),'detour_text'=>'','effective_at'=>$this->inputDate((string)($properties['effective_at']??''))?:date('Y-m-d\TH:i'),'expected_reopen_at'=>$this->inputDate((string)($properties['expected_reopen_at']??'')),'expires_at'=>'','last_verified_at'=>date('Y-m-d\TH:i')];
        else foreach(['effective_at','expected_reopen_at','expires_at','last_verified_at'] as $field)$publication[$field]=$this->inputDate((string)($publication[$field]??''));
        View::renderModule('operational-map','road-closure-publication',compact('closure','publication'));
    }

    public function publish(): void
    {
        Auth::requirePermission('mapping.import');Auth::requirePermission('mapping.public_closures.manage');Csrf::verify();
        $featureId=(int)Request::input('feature_id');$closure=$this->closure($featureId);if(!(int)$closure['is_active'])throw new HttpException(422,'Reactivate the operational closure before publishing it.');
        $title=trim((string)Request::input('public_title'));$description=trim((string)Request::input('public_description'));$road=trim((string)Request::input('road_name'));$limits=trim((string)Request::input('closure_limits'));$direction=trim((string)Request::input('direction'));$reason=trim((string)Request::input('reason_category'));$detour=trim((string)Request::input('detour_text'));
        $reasons=['Flooding','Crash','Construction','Debris','Utility emergency','Public safety','Other'];$directions=['','Both directions','Northbound','Southbound','Eastbound','Westbound','Partial closure'];
        if($title===''||$road===''||mb_strlen($title)>190||mb_strlen($road)>190||mb_strlen($description)>1000||mb_strlen($limits)>500||mb_strlen($detour)>1000||!in_array($reason,$reasons,true)||!in_array($direction,$directions,true))throw new HttpException(422,'Enter valid public closure details within the field limits.');
        $effective=$this->dateTime(Request::input('effective_at'),'effective time');$reopen=$this->dateTime(Request::input('expected_reopen_at'),'expected reopening time',true);$expires=$this->dateTime(Request::input('expires_at'),'expiration time',true);$verified=$this->dateTime(Request::input('last_verified_at'),'last verification time');
        if($reopen&&$reopen<$effective)throw new HttpException(422,'Expected reopening cannot be before the effective time.');if($expires&&$expires<$effective)throw new HttpException(422,'Expiration cannot be before the effective time.');
        $pdo=Database::connection();$pdo->beginTransaction();try{$lock=$pdo->prepare('SELECT is_active FROM operational_map_features WHERE id=? FOR UPDATE');$lock->execute([$featureId]);if(!(int)$lock->fetchColumn())throw new HttpException(422,'Reactivate the operational closure before publishing it.');
        $closure=$this->closure($featureId);
        try{$geometry=json_decode((string)$closure['geometry_json'],true,32,JSON_THROW_ON_ERROR);MapData::validateGeometry($geometry);}catch(\Throwable){throw new HttpException(422,'This closure does not have publishable map geometry.');}
        if(!in_array($geometry['type']??'', ['Point','LineString'],true))throw new HttpException(422,'Only point and line closures can be published.');
        $userId=(int)Auth::user()['id'];$existing=$this->publication($featureId);$sql="INSERT INTO operational_map_public_closures(feature_id,status,public_title,public_description,road_name,closure_limits,direction,reason_category,detour_text,effective_at,expected_reopen_at,expires_at,last_verified_at,geometry_json,published_by,published_at,updated_by,updated_at,withdrawn_by,withdrawn_at) VALUES(:feature_id,'published',:public_title,:public_description,:road_name,:closure_limits,:direction,:reason_category,:detour_text,:effective_at,:expected_reopen_at,:expires_at,:last_verified_at,:geometry_json,:published_by,NOW(),:updated_by,NOW(),NULL,NULL) ON DUPLICATE KEY UPDATE status='published',public_title=VALUES(public_title),public_description=VALUES(public_description),road_name=VALUES(road_name),closure_limits=VALUES(closure_limits),direction=VALUES(direction),reason_category=VALUES(reason_category),detour_text=VALUES(detour_text),effective_at=VALUES(effective_at),expected_reopen_at=VALUES(expected_reopen_at),expires_at=VALUES(expires_at),last_verified_at=VALUES(last_verified_at),geometry_json=VALUES(geometry_json),updated_by=VALUES(updated_by),updated_at=NOW(),withdrawn_by=NULL,withdrawn_at=NULL";
        Database::connection()->prepare($sql)->execute(['feature_id'=>$featureId,'public_title'=>$title,'public_description'=>$description?:null,'road_name'=>$road,'closure_limits'=>$limits?:null,'direction'=>$direction?:null,'reason_category'=>$reason,'detour_text'=>$detour?:null,'effective_at'=>$effective->format('Y-m-d H:i:s'),'expected_reopen_at'=>$reopen?->format('Y-m-d H:i:s'),'expires_at'=>$expires?->format('Y-m-d H:i:s'),'last_verified_at'=>$verified->format('Y-m-d H:i:s'),'geometry_json'=>json_encode($geometry,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),'published_by'=>$userId,'updated_by'=>$userId]);
        $pdo->commit();}catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log($existing?'mapping.public_closure_updated':'mapping.public_closure_published','operational_map_feature',$featureId,['organization_id'=>(int)$closure['organization_id'],'reason_category'=>$reason,'expires_at'=>$expires?->format('Y-m-d H:i:s')]);Session::flash('success',$existing?'Public road-closure notice updated.':'Road closure published to the public conditions map.');Url::redirect('operational-map/road-closures');
    }

    public function withdraw(): void
    {
        Auth::requirePermission('mapping.import');Auth::requirePermission('mapping.public_closures.manage');Csrf::verify();$featureId=(int)Request::input('feature_id');$closure=$this->closure($featureId);$pdo=Database::connection();$pdo->beginTransaction();try{$lock=$pdo->prepare('SELECT id FROM operational_map_features WHERE id=? FOR UPDATE');$lock->execute([$featureId]);$lock->fetchAll();$publication=$this->publication($featureId);if(!$publication||$publication['status']!=='published')throw new HttpException(409,'This closure is not currently published.');$userId=(int)Auth::user()['id'];Database::connection()->prepare("UPDATE operational_map_public_closures SET status='withdrawn',withdrawn_by=?,withdrawn_at=NOW(),updated_by=?,updated_at=NOW() WHERE feature_id=?")->execute([$userId,$userId,$featureId]);$pdo->commit();}catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}Audit::log('mapping.public_closure_withdrawn','operational_map_feature',$featureId,['organization_id'=>(int)$closure['organization_id']]);Session::flash('success','Public road-closure notice withdrawn. The internal closure was retained.');Url::redirect('operational-map/road-closures');
    }

    private function blankClosure(): array{return ['id'=>0,'ohgo_id'=>0,'organization_id'=>Auth::user()['organization_id']??0,'incident_id'=>null,'name'=>'','description'=>'','reason'=>'','effective_at'=>date('Y-m-d\TH:i'),'expected_reopen_at'=>'','start_latitude'=>'','start_longitude'=>'','end_latitude'=>'','end_longitude'=>'','is_active'=>1];}
    private function closureFromOhgo(int $ohgoId): array
    {
        $record=$this->ohgoRecord($ohgoId,true);try{$geometry=json_decode((string)$record['geometry_json'],true,64,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new HttpException(422,'The selected OHGO record has invalid map geometry.');}
        if(($geometry['type']??'')==='MultiLineString')$geometry=['type'=>'LineString','coordinates'=>$geometry['coordinates'][0]??[]];
        if(!in_array($geometry['type']??'', ['Point','LineString'],true))throw new HttpException(422,'The selected OHGO record cannot be converted to an editable closure.');
        $coordinates=$geometry['coordinates'];$start=$geometry['type']==='Point'?$coordinates:($coordinates[0]??[]);$end=$geometry['type']==='LineString'?($coordinates[count($coordinates)-1]??[]):[];if(!isset($start[0],$start[1]))throw new HttpException(422,'The selected OHGO record has incomplete coordinates.');
        $closure=$this->blankClosure();return array_merge($closure,['ohgo_id'=>$ohgoId,'name'=>mb_substr((string)$record['title'],0,190),'description'=>mb_substr((string)($record['description']??''),0,2000),'reason'=>mb_substr(trim('OHGO '.($record['category']?:$record['resource_type'])),0,100),'effective_at'=>$this->inputDate((string)($record['start_at']??''))?:date('Y-m-d\TH:i'),'expected_reopen_at'=>$this->inputDate((string)($record['end_at']??'')),'start_longitude'=>$start[0],'start_latitude'=>$start[1],'end_longitude'=>$end[0]??'','end_latitude'=>$end[1]??'']);
    }
    private function ohgoRecord(int $id,bool $requirePending=false): array
    {
        $statement=Database::connection()->prepare('SELECT r.*,a.id action_id FROM ohgo_provider_records r LEFT JOIN ohgo_provider_actions a ON a.provider_record_id=r.id WHERE r.id=? AND r.is_active=1');$statement->execute([$id]);$record=$statement->fetch();if(!$record)throw new HttpException(404,'Active OHGO record not found.');if($requirePending&&!empty($record['action_id']))throw new HttpException(409,'This OHGO record has already been converted to a local record.');return $record;
    }
    private function closure(int $id): array
    {
        $statement=Database::connection()->prepare("SELECT * FROM operational_map_features WHERE id=? AND category='road_closure'");$statement->execute([$id]);$row=$statement->fetch();
        if(!$row||!$this->canUpdateOrganization((int)$row['organization_id'])||($row['incident_id']!==null&&!AgencyScope::incidentCan((int)$row['incident_id'],'view')))throw new HttpException(404,'Editable road closure not found.');
        try{$geometry=json_decode((string)$row['geometry_json'],true,32,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new HttpException(422,'This closure has invalid map geometry.');}
        if(!in_array($geometry['type']??'', ['Point','LineString'],true))throw new HttpException(422,'Only point and line closures can be edited here.');
        $coordinates=$geometry['coordinates'];$start=$geometry['type']==='Point'?$coordinates:($coordinates[0]??[]);$end=$geometry['type']==='LineString'?($coordinates[count($coordinates)-1]??[]):[];
        if(!isset($start[0],$start[1]))throw new HttpException(422,'This closure has incomplete coordinates.');$properties=$this->properties($row);
        return array_merge($row,['description'=>(string)($properties['description']??''),'reason'=>(string)($properties['reason']??''),'effective_at'=>$this->inputDate((string)($properties['effective_at']??'')),'expected_reopen_at'=>$this->inputDate((string)($properties['expected_reopen_at']??'')),'start_longitude'=>$start[0],'start_latitude'=>$start[1],'end_longitude'=>$end[0]??'','end_latitude'=>$end[1]??'']);
    }
    private function organizations(): array
    {
        [$where,$params]=$this->ownedOrganizationCondition('id');$statement=Database::connection()->prepare("SELECT id,name FROM organizations WHERE is_active=1 AND $where ORDER BY name");$statement->execute($params);return $statement->fetchAll();
    }
    private function incidents(): array
    {
        [$scope,$scopeParams]=AgencyScope::incidentSql('i');[$restricted,$restrictedParams]=AgencyScope::restrictionSql('i');$statement=Database::connection()->prepare("SELECT i.id,i.organization_id,i.incident_number,i.name,o.name organization_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE $scope AND $restricted ORDER BY i.opened_at DESC LIMIT 500");$statement->execute(array_merge($scopeParams,$restrictedParams));return $statement->fetchAll();
    }
    private function requireIncidentAccess(int $incidentId): void{if(!AgencyScope::incidentCan($incidentId,'collaborate'))throw new HttpException(403,'You cannot link this closure to that incident.');}
    private function canUpdateOrganization(int $organizationId): bool{return $organizationId>0&&AgencyScope::ownsOrganization($organizationId,'update');}
    private function ownedOrganizationCondition(string $column): array{if(Auth::isSystemAdmin()){if(!\App\Core\SingleAgencyMode::enabled())return ['1=1',[]];$id=\App\Core\SingleAgencyMode::organizationId();return $id>0?[$column.'=?',[$id]]:['1=0',[]];}$ids=AgencyScope::organizationIds(null,'update');if(!$ids)return ['1=0',[]];return [$column.' IN ('.implode(',',array_fill(0,count($ids),'?')).')',$ids];}
    private function manualCollection(\PDO $pdo,int $organizationId,int $userId): int
    {
        $statement=$pdo->prepare("SELECT id FROM operational_map_collections WHERE organization_id=? AND source_import_id IS NULL AND incident_id IS NULL AND category='road_closure' AND name='Manual road closures' LIMIT 1");$statement->execute([$organizationId]);$id=(int)$statement->fetchColumn();if($id)return $id;
        $statement=$pdo->prepare("INSERT INTO operational_map_collections(collection_uuid,organization_id,incident_id,source_import_id,name,category,visibility,description,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,NULL,NULL,'Manual road closures','road_closure','authorized','Road closures entered directly by authorized staff.',1,?,?,NOW(),NOW())");$statement->execute([MapData::uuid(),$organizationId,$userId,$userId]);return (int)$pdo->lastInsertId();
    }
    private function properties(array $row): array{try{$value=$row['properties_json']?json_decode((string)$row['properties_json'],true,32,JSON_THROW_ON_ERROR):[];return is_array($value)?$value:[];}catch(\Throwable){return [];}}
    private function publication(int $featureId): ?array{if(!$this->publicationTableAvailable())throw new HttpException(409,'Apply the pending Operational Mapping database update before managing public notices.');$statement=Database::connection()->prepare('SELECT * FROM operational_map_public_closures WHERE feature_id=?');$statement->execute([$featureId]);$row=$statement->fetch();return $row?:null;}
    private function publicationTableAvailable(): bool{static $available=null;if($available!==null)return$available;$statement=Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='operational_map_public_closures'");return$available=(int)$statement->fetchColumn()===1;}
    private function publicReason(string $reason): string{$value=strtolower($reason);return str_contains($value,'flood')?'Flooding':(str_contains($value,'crash')||str_contains($value,'accident')?'Crash':(str_contains($value,'construct')?'Construction':(str_contains($value,'debris')?'Debris':(str_contains($value,'utility')?'Utility emergency':'Other'))));}
    private function coordinate(mixed $value,float $minimum,float $maximum,string $label): float{$value=trim((string)$value);if($value===''||!is_numeric($value))throw new HttpException(422,'Enter a numeric '.$label.'.');$number=(float)$value;if(!is_finite($number)||$number<$minimum||$number>$maximum)throw new HttpException(422,'The '.$label.' is outside the permitted range.');return round($number,7);}
    private function dateTime(mixed $value,string $label,bool $optional=false): ?\DateTimeImmutable{$value=trim((string)$value);if($value===''&&$optional)return null;$date=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value);$errors=\DateTimeImmutable::getLastErrors();if(!$date||is_array($errors)&&($errors['warning_count']||$errors['error_count']))throw new HttpException(422,'Enter a valid '.$label.'.');return $date;}
    private function inputDate(string $value): string{if($value==='')return '';try{return (new \DateTimeImmutable($value))->format('Y-m-d\TH:i');}catch(\Throwable){return '';}}
}
