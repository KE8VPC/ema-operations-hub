<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;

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

final class WorkspaceFeatureController
{
    private const CATEGORIES=['reference'=>'Reference point','staging'=>'Staging area','command'=>'Command point','resource'=>'Resource','hazard'=>'Hazard','access'=>'Access point','closure'=>'Closure point','other'=>'Other'];

    public function form():void
    {
        $workspaceId=(int)Request::input('workspace_id');$workspace=$this->workspace($workspaceId,'collaborate');$id=(int)Request::input('id');$feature=$id?$this->feature($id,$workspaceId):['id'=>0,'workspace_id'=>$workspaceId,'name'=>'','category'=>'reference','description'=>'','geometry_type'=>'Point','geometry_json'=>'','color'=>'#0d6efd'];$categories=self::CATEGORIES;View::renderModule('operational-map','workspace-feature-form',compact('workspace','feature','categories'));
    }

    public function save():void
    {
        Csrf::verify();$workspaceId=(int)Request::input('workspace_id');$workspace=$this->workspace($workspaceId,'collaborate');$id=(int)Request::input('id');$existing=$id?$this->feature($id,$workspaceId):null;$name=trim((string)Request::input('name'));$description=trim((string)Request::input('description'));$category=(string)Request::input('category');$color=strtolower(trim((string)Request::input('color')));$geometry=$this->geometry((string)Request::input('geometry_json'));
        if($name===''||mb_strlen($name)>190||mb_strlen($description)>2000||!isset(self::CATEGORIES[$category])||!preg_match('/^#[0-9a-f]{6}$/',$color))throw new HttpException(422,'Enter valid map feature details within the field limits.');$geometryType=(string)$geometry['type'];$geometryJson=json_encode($geometry,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$userId=(int)Auth::user()['id'];$pdo=Database::connection();
        if($existing){$pdo->prepare("UPDATE operational_map_workspace_features SET name=?,category=?,description=?,geometry_type=?,geometry_json=?,color=?,updated_by=?,updated_at=NOW() WHERE id=? AND workspace_id=? AND removed_at IS NULL")->execute([$name,$category,$description?:null,$geometryType,$geometryJson,$color,$userId,$id,$workspaceId]);$event='feature_updated';}
        else{$pdo->prepare("INSERT INTO operational_map_workspace_features(feature_uuid,workspace_id,name,category,description,geometry_type,geometry_json,color,is_active,created_by,updated_by,removed_by,removed_at,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,1,?,?,NULL,NULL,NOW(),NOW())")->execute([MapData::uuid(),$workspaceId,$name,$category,$description?:null,$geometryType,$geometryJson,$color,$userId,$userId]);$id=(int)$pdo->lastInsertId();$event='feature_created';}
        $this->event($workspaceId,$event,['feature_id'=>$id,'name'=>$name,'category'=>$category]);Audit::log('mapping.workspace_'.$event,'operational_map_workspace_feature',$id,['workspace_id'=>$workspaceId,'owner_organization_id'=>(int)$workspace['owner_organization_id']]);Session::flash('success',$existing?'Map point updated.':'Map point added.');Url::redirect('operational-map/workspaces/view?id='.$workspaceId);
    }

    public function remove():void
    {
        Csrf::verify();$workspaceId=(int)Request::input('workspace_id');$workspace=$this->workspace($workspaceId,'collaborate');$feature=$this->feature((int)Request::input('id'),$workspaceId);$userId=(int)Auth::user()['id'];Database::connection()->prepare('UPDATE operational_map_workspace_features SET is_active=0,removed_by=?,removed_at=NOW(),updated_by=?,updated_at=NOW() WHERE id=? AND workspace_id=? AND removed_at IS NULL')->execute([$userId,$userId,(int)$feature['id'],$workspaceId]);$this->event($workspaceId,'feature_removed',['feature_id'=>(int)$feature['id'],'name'=>$feature['name']]);Audit::log('mapping.workspace_feature_removed','operational_map_workspace_feature',(int)$feature['id'],['workspace_id'=>$workspaceId,'owner_organization_id'=>(int)$workspace['owner_organization_id']]);Session::flash('success','Map point removed from the active workspace.');Url::redirect('operational-map/workspaces/view?id='.$workspaceId);
    }

    private function workspace(int $id,string $required):array{$statement=Database::connection()->prepare('SELECT w.*,o.name owner_name FROM operational_map_workspaces w JOIN organizations o ON o.id=w.owner_organization_id WHERE w.id=? AND w.is_active=1');$statement->execute([$id]);$row=$statement->fetch();if(!$row||!WorkspaceAccess::can($id,$required))throw new HttpException(404,'Editable agency map workspace not found.');return$row;}
    private function feature(int $id,int $workspaceId):array{$statement=Database::connection()->prepare("SELECT * FROM operational_map_workspace_features WHERE id=? AND workspace_id=? AND geometry_type IN ('Point','LineString') AND removed_at IS NULL");$statement->execute([$id,$workspaceId]);$row=$statement->fetch();if(!$row)throw new HttpException(404,'Editable workspace feature not found.');try{$this->geometry((string)$row['geometry_json']);}catch(\Throwable){throw new HttpException(422,'This workspace feature has invalid geometry.');}return$row;}
    private function geometry(string $json):array{try{$geometry=json_decode($json,true,32,JSON_THROW_ON_ERROR);MapData::validateGeometry($geometry);}catch(\Throwable){throw new HttpException(422,'Place a valid point or line on the map.');}$type=$geometry['type']??'';if(!in_array($type,['Point','LineString'],true))throw new HttpException(422,'Only point and line features are supported.');$coordinates=$geometry['coordinates']??[];if($type==='Point'&&count($coordinates)<2)throw new HttpException(422,'Place a point on the map.');if($type==='LineString'&&(count($coordinates)<2||count($coordinates)>500))throw new HttpException(422,'A line requires 2 to 500 vertices.');return['type'=>$type,'coordinates'=>$coordinates];}
    private function event(int $workspaceId,string $type,array $details):void{Database::connection()->prepare('INSERT INTO operational_map_workspace_events(workspace_id,event_type,actor_user_id,subject_organization_id,details_json,created_at) VALUES(?,?,?,NULL,?,NOW())')->execute([$workspaceId,$type,(int)Auth::user()['id'],json_encode($details,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)]);}
}
