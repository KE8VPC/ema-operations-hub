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
        $ohgo=['available'=>false,'stale'=>false,'last_success_at'=>'','features'=>[]];
        if(Settings::get('mapping.ohgo.public_enabled','0')==='1')$ohgo=MapData::ohgoTraffic();
        $weather=$this->weather();$settings=MapData::displaySettings();
        // Keep the complete county visible even when current conditions are
        // clustered in only one part of it.
        // The public frame intentionally includes the full north-to-south
        // county extent plus a small context margin around Minster and the
        // southern mutual-aid area.
        $settings['public_bounds']=[[-84.55,40.28],[-83.80,40.84]];
        $embedded=Request::input('embed')==='1';View::renderModule('operational-map','public-map',compact('ohgo','weather','settings','embedded'),$embedded?'embed':'public');
    }

    private function weather():array
    {
        $result=['available'=>false,'stale'=>false,'features'=>[]];
        if(Settings::get('weather_alerts.public_enabled','0')!=='1'||Settings::get('weather_alerts.enabled','0')!=='1')return$result;
        $pdo=Database::connection();$column=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='weather_alerts' AND COLUMN_NAME='geometry_json'")->fetchColumn();if($column!==1)return$result;
        $last=(string)Settings::get('weather_alerts.last_success_at','');$interval=(int)($pdo->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn()?:300);$result['stale']=$last===''||time()-(int)strtotime($last)>max(900,$interval*3);if($result['stale'])return$result;
        $rank=['Unknown'=>0,'Minor'=>1,'Moderate'=>2,'Severe'=>3,'Extreme'=>4];$minimum=$rank[(string)Settings::get('weather_alerts.public_minimum_severity','Severe')]??3;
        $lines=static fn(string $value):array=>array_values(array_unique(array_filter(array_map('trim',preg_split('/[\r\n,]+/',strtolower($value))?:[]))));$include=$lines((string)Settings::get('weather_alerts.public_include_events',''));$exclude=$lines((string)Settings::get('weather_alerts.public_exclude_events',''));
        $rows=$pdo->query("SELECT id,event_name,headline,area_description,severity,expires_at,ends_at,geometry_json FROM weather_alerts WHERE is_active=1 AND provider_status='Actual' AND geometry_json IS NOT NULL AND (COALESCE(ends_at,expires_at) IS NULL OR COALESCE(ends_at,expires_at)>NOW()) ORDER BY FIELD(severity,'Extreme','Severe','Moderate','Minor','Unknown') LIMIT 100")->fetchAll();
        foreach($rows as$row){$event=strtolower(trim((string)$row['event_name']));if(($rank[$row['severity']]??0)<$minimum||($include&&!in_array($event,$include,true))||in_array($event,$exclude,true))continue;try{$geometry=json_decode((string)$row['geometry_json'],true,64,JSON_THROW_ON_ERROR);if(!is_array($geometry)||!in_array($geometry['type']??null,['Polygon','MultiPolygon'],true))continue;}catch(\Throwable){continue;}$result['features'][]=['type'=>'Feature','id'=>'weather-'.(int)$row['id'],'geometry'=>$geometry,'properties'=>['kind'=>'weather','title'=>$row['event_name'],'description'=>$row['headline']?:$row['area_description'],'area'=>$row['area_description'],'severity'=>$row['severity'],'expires_at'=>$row['ends_at']?:$row['expires_at'],'color'=>match($row['severity']){'Extreme'=>'#7f1d1d','Severe'=>'#dc3545','Moderate'=>'#fd7e14','Minor'=>'#ffc107',default=>'#6c757d'}]];}
        $result['available']=true;return$result;
    }
}
