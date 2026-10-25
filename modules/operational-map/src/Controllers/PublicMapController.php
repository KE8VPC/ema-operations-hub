<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;

use App\Core\Database;
use App\Core\Settings;
use App\Core\Request;
use App\Core\View;
use Modules\OperationalMap\MapData;

final class PublicMapController
{
    public function index():void
    {
        $ohgo=['available'=>false,'stale'=>false,'sync_delayed'=>false,'last_success_at'=>'','features'=>[]];
        if(Settings::get('mapping.ohgo.public_enabled','0')==='1')$ohgo=MapData::ohgoTraffic();
        $weather=$this->weather();$closures=$this->closures();$settings=MapData::displaySettings();
        // Keep the complete county visible even when current conditions are
        // clustered in only one part of it.
        // The public frame intentionally includes the full north-to-south
        // county extent plus a small context margin around Minster and the
        // southern mutual-aid area.
        $settings['public_bounds']=[[-84.55,40.28],[-83.80,40.84]];
        $embedded=Request::input('embed')==='1';View::renderModule('operational-map','public-map',compact('ohgo','weather','closures','settings','embedded'),$embedded?'embed':'public');
    }

    private function closures():array
    {
        $result=['available'=>false,'features'=>[],'stale_count'=>0];$exists=(int)Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='operational_map_public_closures'")->fetchColumn()===1;if(!$exists)return$result;$result['available']=true;$statement=Database::connection()->query("SELECT id,public_title,public_description,road_name,closure_limits,direction,reason_category,detour_text,effective_at,expected_reopen_at,expires_at,last_verified_at,geometry_json FROM operational_map_public_closures WHERE status='published' AND (expires_at IS NULL OR expires_at>NOW())".(\App\Core\SingleAgencyMode::enabled()?' AND feature_id IN (SELECT id FROM operational_map_features WHERE organization_id='.(int)\App\Core\SingleAgencyMode::organizationId().')':'')." ORDER BY effective_at DESC,id DESC LIMIT 250");
        foreach($statement->fetchAll() as $row){try{$geometry=json_decode((string)$row['geometry_json'],true,64,JSON_THROW_ON_ERROR);MapData::validateGeometry($geometry);if(!in_array($geometry['type']??'', ['Point','LineString'],true))continue;}catch(\Throwable){continue;}$stale=time()-(int)strtotime((string)$row['last_verified_at'])>86400;if($stale)$result['stale_count']++;$result['features'][]=['type'=>'Feature','id'=>'local-closure-'.(int)$row['id'],'geometry'=>$geometry,'properties'=>['kind'=>'local_closure','title'=>$row['public_title'],'description'=>$row['public_description'],'road_name'=>$row['road_name'],'limits'=>$row['closure_limits'],'direction'=>$row['direction'],'reason'=>$row['reason_category'],'detour'=>$row['detour_text'],'effective_at'=>$row['effective_at'],'expected_reopen_at'=>$row['expected_reopen_at'],'last_verified_at'=>$row['last_verified_at'],'stale'=>$stale,'color'=>$stale?'#6c757d':'#b02a37']];}
        return$result;
    }

    private function weather():array
    {
        $result=['available'=>false,'stale'=>false,'sync_delayed'=>false,'features'=>[]];
        if(Settings::get('weather_alerts.public_enabled','0')!=='1'||Settings::get('weather_alerts.enabled','0')!=='1')return$result;
        $pdo=Database::connection();$column=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='weather_alerts' AND COLUMN_NAME='geometry_json'")->fetchColumn();if($column!==1)return$result;
        $last=(string)Settings::get('weather_alerts.last_success_at','');$interval=(int)($pdo->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn()?:300);$result['sync_delayed']=$last===''||time()-(int)strtotime($last)>max(900,$interval*3);
        $rank=['Unknown'=>0,'Minor'=>1,'Moderate'=>2,'Severe'=>3,'Extreme'=>4];$minimum=$rank[(string)Settings::get('weather_alerts.public_minimum_severity','Severe')]??3;
        $lines=static fn(string $value):array=>array_values(array_unique(array_filter(array_map('trim',preg_split('/[\r\n,]+/',strtolower($value))?:[]))));$include=$lines((string)Settings::get('weather_alerts.public_include_events',''));$exclude=$lines((string)Settings::get('weather_alerts.public_exclude_events',''));
        $rows=$pdo->query("SELECT id,event_name,headline,area_description,severity,expires_at,ends_at,geometry_json FROM weather_alerts WHERE is_active=1 AND provider_status='Actual' AND geometry_json IS NOT NULL AND (COALESCE(ends_at,expires_at) IS NULL OR COALESCE(ends_at,expires_at)>NOW()) ORDER BY FIELD(severity,'Extreme','Severe','Moderate','Minor','Unknown') LIMIT 100")->fetchAll();
        foreach($rows as$row){$event=strtolower(trim((string)$row['event_name']));if(($rank[$row['severity']]??0)<$minimum||($include&&!in_array($event,$include,true))||in_array($event,$exclude,true))continue;try{$geometry=json_decode((string)$row['geometry_json'],true,64,JSON_THROW_ON_ERROR);if(!is_array($geometry)||!in_array($geometry['type']??null,['Polygon','MultiPolygon'],true))continue;}catch(\Throwable){continue;}$result['features'][]=['type'=>'Feature','id'=>'weather-'.(int)$row['id'],'geometry'=>$geometry,'properties'=>['kind'=>'weather','title'=>$row['event_name'],'description'=>$row['headline']?:$row['area_description'],'area'=>$row['area_description'],'severity'=>$row['severity'],'expires_at'=>$row['ends_at']?:$row['expires_at'],'color'=>match($row['severity']){'Extreme'=>'#7f1d1d','Severe'=>'#dc3545','Moderate'=>'#fd7e14','Minor'=>'#ffc107',default=>'#6c757d'}]];}
        $result['available']=true;return$result;
    }
}
