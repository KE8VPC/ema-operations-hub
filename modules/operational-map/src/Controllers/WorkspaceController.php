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
use Modules\OperationalMap\WorkspaceAccess;

final class WorkspaceController
{
    public function __construct(){\App\Core\ModuleRegistry::requireActive('operational-map');}

    public function reviewDeletion():void{$preview=\Modules\OperationalMap\WorkspaceRemoval::preview((int)Request::input('id'));View::renderModule('operational-map','workspace-delete',compact('preview'));}
    public function deleteWorkspace():void{\Modules\OperationalMap\WorkspaceRemoval::guard();Csrf::verify();\Modules\OperationalMap\WorkspaceRemoval::remove((int)Request::input('id'),(string)Request::input('fingerprint'),(string)Request::input('confirmation'),(string)Request::input('reason'));Session::flash('success','Agency map deleted. Original reference layers and operational records remain.');Url::redirect('operational-map/workspaces');}

    public function index():void
    {
        $pdo=Database::connection();$userId=(int)Auth::user()['id'];
        if(Auth::isSystemAdmin()&&\App\Core\SingleAgencyMode::enabled()){$id=\App\Core\SingleAgencyMode::organizationId();$statement=$pdo->prepare("SELECT w.*,o.name owner_name FROM operational_map_workspaces w JOIN organizations o ON o.id=w.owner_organization_id WHERE w.owner_organization_id=? ORDER BY w.is_active DESC,w.updated_at DESC");$statement->execute([$id]);}
        elseif(Auth::isSystemAdmin()){$statement=$pdo->query("SELECT w.*,o.name owner_name FROM operational_map_workspaces w JOIN organizations o ON o.id=w.owner_organization_id ORDER BY w.is_active DESC,w.updated_at DESC");}
        elseif(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active()){$ids=AgencyScope::organizationIds();$org=(int)($ids[0]??0);$statement=$pdo->prepare("SELECT w.*,o.name owner_name FROM operational_map_workspaces w JOIN organizations o ON o.id=w.owner_organization_id WHERE w.owner_organization_id=? OR (w.is_active=1 AND EXISTS(SELECT 1 FROM operational_map_workspace_shares s WHERE s.workspace_id=w.id AND s.organization_id=? AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW()))) ORDER BY w.is_active DESC,w.updated_at DESC");$statement->execute([$org,$org]);}
        else{$statement=$pdo->prepare("SELECT DISTINCT w.*,o.name owner_name FROM operational_map_workspaces w JOIN organizations o ON o.id=w.owner_organization_id WHERE EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.organization_id=w.owner_organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1) OR (w.is_active=1 AND EXISTS(SELECT 1 FROM operational_map_workspace_shares s JOIN user_organizations uo ON uo.organization_id=s.organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE s.workspace_id=w.id AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW()))) ORDER BY w.is_active DESC,w.updated_at DESC");$statement->execute([$userId,$userId]);}
        $workspaces=$statement->fetchAll();foreach($workspaces as &$workspace)$workspace['access_level']=WorkspaceAccess::access((int)$workspace['id'])??'view';unset($workspace);View::renderModule('operational-map','workspaces',compact('workspaces'));
    }

    public function show():void
    {
        $workspace=$this->workspace((int)Request::input('id'),'view');$shares=$this->shares((int)$workspace['id']);$events=$this->events((int)$workspace['id']);$access=WorkspaceAccess::access((int)$workspace['id']);$features=$this->features((int)$workspace['id']);$referencedFeatures=$this->referencedFeatures((int)$workspace['id']);$removedFeatures=in_array($access,['owner','collaborate'],true)&&Auth::can('mapping.workspaces.collaborate')?$this->removedFeatures((int)$workspace['id']):[];View::renderModule('operational-map','workspace-view',compact('workspace','shares','events','access','features','referencedFeatures','removedFeatures'));
    }

    public function print():void
    {
        Auth::requirePermission('mapping.workspaces.print');$workspace=$this->workspace((int)Request::input('id'),'view');$features=array_merge($this->features((int)$workspace['id']),$this->referencedFeatures((int)$workspace['id']));$statement=Database::connection()->prepare('SELECT id,name,logo_file,report_header_text,report_footer_text,physical_address,non_emergency_phone,contact_email,website FROM organizations WHERE id=?');$statement->execute([(int)$workspace['owner_organization_id']]);$branding=$statement->fetch()?:null;Audit::log('mapping.workspace_printed','operational_map_workspace',(int)$workspace['id'],['owner_organization_id'=>(int)$workspace['owner_organization_id'],'features'=>count($features)]);View::renderModule('operational-map','workspace-print',compact('workspace','features','branding'),'print');
    }

    public function form():void
    {
        $id=(int)Request::input('id');$workspace=$id?$this->workspace($id,'owner'):['id'=>0,'owner_organization_id'=>(int)(Auth::user()['organization_id']??0),'name'=>'','description'=>'','default_latitude'=>'','default_longitude'=>'','default_zoom'=>'','is_active'=>1];$organizations=$this->ownedOrganizations();View::renderModule('operational-map','workspace-form',compact('workspace','organizations'));
    }

    public function save():void
    {
        Csrf::verify();$id=(int)Request::input('id');$existing=$id?$this->workspace($id,'owner'):null;$organizationId=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int)Request::input('owner_organization_id');if(!WorkspaceAccess::canOwn($organizationId))throw new HttpException(403,'You cannot own a map workspace for that organization.');if($existing&&$organizationId!==(int)$existing['owner_organization_id'])throw new HttpException(422,'Workspace ownership cannot be changed.');
        $name=trim((string)Request::input('name'));$description=trim((string)Request::input('description'));if($name===''||mb_strlen($name)>190||mb_strlen($description)>2000)throw new HttpException(422,'Enter a valid workspace name and description.');$latitude=$this->number('default_latitude',-90,90,true);$longitude=$this->number('default_longitude',-180,180,true);if(($latitude===null)!==($longitude===null))throw new HttpException(422,'Enter both default coordinates or leave both blank.');$zoom=$this->number('default_zoom',1,20,true);$active=Request::input('is_active')?1:0;$userId=(int)Auth::user()['id'];$pdo=Database::connection();
        if($existing){$pdo->prepare('UPDATE operational_map_workspaces SET name=?,description=?,default_latitude=?,default_longitude=?,default_zoom=?,is_active=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$name,$description?:null,$latitude,$longitude,$zoom,$active,$userId,$id]);$event='updated';}
        else{$pdo->prepare('INSERT INTO operational_map_workspaces(workspace_uuid,owner_organization_id,name,description,default_latitude,default_longitude,default_zoom,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([MapData::uuid(),$organizationId,$name,$description?:null,$latitude,$longitude,$zoom,$active,$userId,$userId]);$id=(int)$pdo->lastInsertId();$event='created';}
        $this->event($id,'workspace_'.$event,$organizationId,['name'=>$name,'active'=>(bool)$active]);Audit::log('mapping.workspace_'.$event,'operational_map_workspace',$id,['owner_organization_id'=>$organizationId]);Session::flash('success',$existing?'Agency map workspace updated.':'Agency map workspace created.');Url::redirect('operational-map/workspaces/view?id='.$id);
    }

    public function sharing():void
    {
        $this->requireMultiAgencySharing();$workspace=$this->workspace((int)Request::input('id'),'owner');$shares=$this->shares((int)$workspace['id']);$organizations=\App\Core\SingleAgencyMode::organizations();View::renderModule('operational-map','workspace-sharing',compact('workspace','shares','organizations'));
    }

    public function saveShare():void
    {
        $this->requireMultiAgencySharing();Csrf::verify();$workspace=$this->workspace((int)Request::input('workspace_id'),'owner');$organizationId=(int)Request::input('organization_id');$access=(string)Request::input('access_level');$reason=trim((string)Request::input('reason'));$expires=$this->dateTime((string)Request::input('expires_at'));
        if($organizationId<1||$organizationId===(int)$workspace['owner_organization_id']||!in_array($access,['view','collaborate'],true)||mb_strlen($reason)>500)throw new HttpException(422,'Select a different organization and a valid sharing level.');$exists=Database::connection()->prepare('SELECT COUNT(*) FROM organizations WHERE id=? AND is_active=1');$exists->execute([$organizationId]);if(!(int)$exists->fetchColumn())throw new HttpException(422,'The selected organization is unavailable.');$userId=(int)Auth::user()['id'];
        Database::connection()->prepare("INSERT INTO operational_map_workspace_shares(workspace_id,organization_id,access_level,reason,expires_at,shared_by,shared_at,updated_by,updated_at,revoked_by,revoked_at,revoked_reason) VALUES(?,?,?,?,?,?,NOW(),?,NOW(),NULL,NULL,NULL) ON DUPLICATE KEY UPDATE access_level=VALUES(access_level),reason=VALUES(reason),expires_at=VALUES(expires_at),shared_by=VALUES(shared_by),shared_at=NOW(),updated_by=VALUES(updated_by),updated_at=NOW(),revoked_by=NULL,revoked_at=NULL,revoked_reason=NULL")->execute([(int)$workspace['id'],$organizationId,$access,$reason?:null,$expires,$userId,$userId]);$this->event((int)$workspace['id'],'share_granted',$organizationId,['access_level'=>$access,'expires_at'=>$expires]);Audit::log('mapping.workspace_share_granted','operational_map_workspace',(int)$workspace['id'],['organization_id'=>$organizationId,'access_level'=>$access,'expires_at'=>$expires]);Session::flash('success','Workspace sharing updated.');Url::redirect('operational-map/workspaces/sharing?id='.$workspace['id']);
    }

    public function revokeShare():void
    {
        $this->requireMultiAgencySharing();Csrf::verify();$workspace=$this->workspace((int)Request::input('workspace_id'),'owner');$organizationId=(int)Request::input('organization_id');$reason=trim((string)Request::input('revoked_reason'));if($organizationId<1||mb_strlen($reason)>500)throw new HttpException(422,'Enter a valid revocation.');$userId=(int)Auth::user()['id'];$statement=Database::connection()->prepare('UPDATE operational_map_workspace_shares SET revoked_by=?,revoked_at=NOW(),revoked_reason=?,updated_by=?,updated_at=NOW() WHERE workspace_id=? AND organization_id=? AND revoked_at IS NULL');$statement->execute([$userId,$reason?:null,$userId,(int)$workspace['id'],$organizationId]);if(!$statement->rowCount())throw new HttpException(409,'That active workspace share was not found.');$this->event((int)$workspace['id'],'share_revoked',$organizationId,['reason'=>$reason]);Audit::log('mapping.workspace_share_revoked','operational_map_workspace',(int)$workspace['id'],['organization_id'=>$organizationId]);Session::flash('success','Workspace access revoked.');Url::redirect('operational-map/workspaces/sharing?id='.$workspace['id']);
    }

    private function workspace(int $id,string $required):array{$statement=Database::connection()->prepare('SELECT w.*,o.name owner_name FROM operational_map_workspaces w JOIN organizations o ON o.id=w.owner_organization_id WHERE w.id=?');$statement->execute([$id]);$row=$statement->fetch();if(!$row||!WorkspaceAccess::can($id,$required))throw new HttpException(404,'Authorized agency map workspace not found.');return$row;}
    private function requireMultiAgencySharing():void{if(\App\Core\SingleAgencyMode::enabled())throw new HttpException(409,'Workspace sharing is unavailable in a single-agency installation.');}
    private function shares(int $id):array{$statement=Database::connection()->prepare('SELECT s.*,o.name organization_name,u.name shared_by_name FROM operational_map_workspace_shares s JOIN organizations o ON o.id=s.organization_id JOIN users u ON u.id=s.shared_by WHERE s.workspace_id=? ORDER BY s.revoked_at IS NULL DESC,o.name');$statement->execute([$id]);return$statement->fetchAll();}
    private function events(int $id):array{$statement=Database::connection()->prepare('SELECT e.*,u.name actor_name,o.name subject_organization_name FROM operational_map_workspace_events e JOIN users u ON u.id=e.actor_user_id LEFT JOIN organizations o ON o.id=e.subject_organization_id WHERE e.workspace_id=? ORDER BY e.created_at DESC,e.id DESC LIMIT 100');$statement->execute([$id]);return$statement->fetchAll();}
    private function features(int $id):array{$statement=Database::connection()->prepare('SELECT f.*,u.name updated_by_name,wi.source_name import_source_name,wi.source_format import_source_format,wi.source_sha256 import_source_sha256,wi.created_at import_staged_at,wi.reviewed_at import_reviewed_at,wir.source_row_number import_source_row_number,wir.name import_original_name FROM operational_map_workspace_features f JOIN users u ON u.id=f.updated_by LEFT JOIN operational_map_workspace_import_rows wir ON wir.workspace_feature_id=f.id LEFT JOIN operational_map_workspace_imports wi ON wi.id=wir.import_id WHERE f.workspace_id=? AND f.is_active=1 AND f.removed_at IS NULL ORDER BY f.category,f.name');$statement->execute([$id]);$features=$statement->fetchAll();foreach($features as &$feature){try{$geometry=json_decode((string)$feature['geometry_json'],true,32,JSON_THROW_ON_ERROR);MapData::validateGeometry($geometry);$feature['geometry']=$geometry;}catch(\Throwable){$feature['geometry']=null;}}unset($feature);return$features;}
    private function removedFeatures(int $id):array{$statement=Database::connection()->prepare('SELECT f.id,f.name,f.category,f.geometry_type,f.removed_at,u.name removed_by_name,wi.source_name import_source_name FROM operational_map_workspace_features f LEFT JOIN users u ON u.id=f.removed_by LEFT JOIN operational_map_workspace_import_rows wir ON wir.workspace_feature_id=f.id LEFT JOIN operational_map_workspace_imports wi ON wi.id=wir.import_id WHERE f.workspace_id=? AND f.removed_at IS NOT NULL ORDER BY f.removed_at DESC,f.id DESC LIMIT 50');$statement->execute([$id]);return$statement->fetchAll();}
    private function referencedFeatures(int $id):array{$statement=Database::connection()->prepare('SELECT source_feature_id FROM operational_map_workspace_references WHERE workspace_id=? AND removed_at IS NULL');$statement->execute([$id]);$wanted=array_fill_keys(array_map('intval',$statement->fetchAll(\PDO::FETCH_COLUMN)),true);if(!$wanted)return[];$result=[];foreach(MapData::features() as $source){$sourceId=(int)$source['id'];if(!isset($wanted[$sourceId]))continue;$properties=$source['properties'];$result[]=['id'=>'source-'.$sourceId,'name'=>(string)$properties['name'],'category'=>(string)$properties['category'],'description'=>trim(implode(' · ',array_filter([(string)($properties['organization']??''),(string)($properties['collection']??''),'Live reference']))),'geometry_type'=>(string)$source['geometry']['type'],'geometry'=>$source['geometry'],'color'=>(string)$properties['color'],'source_reference'=>true];}return$result;}
    private function ownedOrganizations():array{if(Auth::isSystemAdmin())return \App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizations():Database::connection()->query("SELECT id,IF(is_active=1,name,CONCAT(name,' (inactive)')) name FROM organizations ORDER BY name")->fetchAll();$ids=AgencyScope::organizationIds(null,'update');if(!$ids)return[];$statement=Database::connection()->prepare('SELECT id,name FROM organizations WHERE is_active=1 AND id IN ('.implode(',',array_fill(0,count($ids),'?')).') ORDER BY name');$statement->execute($ids);return$statement->fetchAll();}
    private function event(int $workspaceId,string $type,?int $organizationId,array $details):void{Database::connection()->prepare('INSERT INTO operational_map_workspace_events(workspace_id,event_type,actor_user_id,subject_organization_id,details_json,created_at) VALUES(?,?,?,?,?,NOW())')->execute([$workspaceId,$type,(int)Auth::user()['id'],$organizationId,json_encode($details,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)]);}
    private function number(string $field,float $min,float $max,bool $optional=false):?float{$value=trim((string)Request::input($field));if($value===''&&$optional)return null;if(!is_numeric($value)||($number=(float)$value)<$min||$number>$max)throw new HttpException(422,'Enter a valid '.str_replace('_',' ',$field).'.');return round($number,7);}
    private function dateTime(string $value):?string{if(trim($value)==='')return null;$date=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',trim($value));$errors=\DateTimeImmutable::getLastErrors();if(!$date||is_array($errors)&&($errors['warning_count']||$errors['error_count'])||$date<=new \DateTimeImmutable())throw new HttpException(422,'Expiration must be a valid future date and time.');return$date->format('Y-m-d H:i:s');}
}
