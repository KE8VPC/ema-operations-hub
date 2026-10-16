<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\View;
use Modules\OperationalMap\MapData;

final class OhgoReviewController
{
    public function index(): void
    {
        Auth::requirePermission('mapping.import');
        $resource=trim((string)Request::input('resource'));if(!in_array($resource,['incidents','construction'],true))$resource='';
        $status=trim((string)Request::input('status'));if(!in_array($status,['pending','converted'],true))$status='pending';
        $where=['r.is_active=1'];$params=[];
        if($resource!==''){$where[]='r.resource_type=?';$params[]=$resource;}
        $where[]=$status==='converted'?'a.id IS NOT NULL':'a.id IS NULL';
        $statement=Database::connection()->prepare("SELECT r.id,r.resource_type,r.provider_id,r.title,r.description,r.category,r.route_name,r.direction,r.road_status,r.start_at,r.end_at,r.provider_updated_at,r.last_seen_at,a.id action_id,a.feature_id,a.acted_at,u.name acted_by_name,f.name local_feature_name,f.organization_id,f.incident_id,c.visibility,i.is_restricted incident_restricted,i.organization_id incident_organization_id FROM ohgo_provider_records r LEFT JOIN ohgo_provider_actions a ON a.provider_record_id=r.id LEFT JOIN users u ON u.id=a.acted_by LEFT JOIN operational_map_features f ON f.id=a.feature_id LEFT JOIN operational_map_collections c ON c.id=f.collection_id LEFT JOIN incidents i ON i.id=f.incident_id WHERE ".implode(' AND ',$where)." ORDER BY COALESCE(r.start_at,r.last_seen_at) DESC,r.id DESC LIMIT 500");
        $statement->execute($params);$records=$statement->fetchAll();
        foreach($records as &$record){
            $record['local_details_visible']=$record['feature_id']!==null&&$record['visibility']!==null&&MapData::featureMetadataVisible($record);
            if(!$record['local_details_visible'])foreach(['feature_id','local_feature_name','acted_by_name','acted_at','organization_id','incident_id','visibility','incident_restricted','incident_organization_id'] as $key)$record[$key]=null;
        }
        unset($record);
        View::renderModule('operational-map','ohgo-review',compact('records','resource','status'));
    }
}
