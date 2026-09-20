<?php
declare(strict_types=1);
namespace Modules\WeatherAlerts;

use App\Core\Database;
use App\Core\Settings;

final class PublicAlertFeed
{
    private const RANK=['Unknown'=>0,'Minor'=>1,'Moderate'=>2,'Severe'=>3,'Extreme'=>4];

    public static function current():array
    {
        $enabled=Settings::get('weather_alerts.public_enabled','0')==='1';
        $result=['enabled'=>$enabled,'available'=>false,'stale'=>false,'message'=>'','alerts'=>[]];
        if(!$enabled)return $result;
        if(Settings::get('weather_alerts.enabled','0')!=='1'){$result['message']='Current NWS alert information is temporarily unavailable. Use official local warning sources for current information.';return $result;}
        $last=(string)Settings::get('weather_alerts.last_success_at','');
        $interval=(int)(Database::connection()->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn()?:300);
        $stale=$last===''||time()-(int)strtotime($last)>max(900,$interval*3);
        if($stale){$result['stale']=true;$result['message']=Settings::get('weather_alerts.public_show_stale_notice','1')==='1'?'NWS synchronization is delayed. Alerts shown below remain within their provider-stated effective periods; confirm current conditions through official warning sources.':'';}
        $minimum=(string)Settings::get('weather_alerts.public_minimum_severity','Severe');$minRank=self::RANK[$minimum]??3;
        $include=self::lines((string)Settings::get('weather_alerts.public_include_events',''));$exclude=self::lines((string)Settings::get('weather_alerts.public_exclude_events',''));
        $max=min(10,max(1,(int)Settings::get('weather_alerts.public_max_alerts','3')));
        $rows=Database::connection()->query("SELECT id,event_name,headline,area_description,severity,effective_at,onset_at,expires_at,ends_at,description,instruction,source_url FROM weather_alerts WHERE is_active=1 AND provider_status='Actual' AND (COALESCE(ends_at,expires_at) IS NULL OR COALESCE(ends_at,expires_at)>NOW()) ORDER BY FIELD(severity,'Extreme','Severe','Moderate','Minor','Unknown'),COALESCE(onset_at,effective_at) DESC LIMIT 100")->fetchAll();
        foreach($rows as $row){$event=strtolower(trim((string)$row['event_name']));$rank=self::RANK[(string)$row['severity']]??0;if($rank<$minRank||($include&&!in_array($event,$include,true))||in_array($event,$exclude,true))continue;$result['alerts'][]=$row;if(count($result['alerts'])>=$max)break;}
        $result['available']=true;return $result;
    }
    private static function lines(string $raw):array{$parts=preg_split('/[\r\n,]+/',strtolower($raw))?:[];return array_values(array_unique(array_filter(array_map('trim',$parts))));}
}
