<?php
declare(strict_types=1);
namespace Modules\WeatherAlerts;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Settings;

final class DashboardAlertFeed
{
    public static function current(int $limit=5):array
    {
        $result=['state'=>'unavailable','message'=>'Weather alert information is unavailable.','count'=>0,'highest_severity'=>'Unknown','alerts'=>[],'can_open'=>false];
        if(!Auth::can('weather_alerts.view')){$result['state']='restricted';$result['message']='Your account does not have permission to view internal weather alerts.';return $result;}
        $result['can_open']=true;
        if(Settings::get('weather_alerts.enabled','0')!=='1'){$result['message']='NWS alert polling is disabled.';return $result;}
        $last=(string)Settings::get('weather_alerts.last_success_at','');
        $interval=(int)(Database::connection()->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn()?:300);
        $syncDelayed=$last===''||time()-(int)strtotime($last)>max(900,$interval*3);
        $limit=max(1,min(10,$limit));
        $pdo=Database::connection();$scope=\App\Core\WeatherPreferences::alertClause('weather_alerts');
        $countSql="SELECT COUNT(*) FROM weather_alerts WHERE $scope AND is_active=1 AND provider_status='Actual' AND (COALESCE(ends_at,expires_at) IS NULL OR COALESCE(ends_at,expires_at)>NOW())";
        $result['count']=(int)$pdo->query($countSql)->fetchColumn();
        $sql="SELECT id,event_name,headline,area_description,severity,expires_at,ends_at FROM weather_alerts WHERE $scope AND is_active=1 AND provider_status='Actual' AND (COALESCE(ends_at,expires_at) IS NULL OR COALESCE(ends_at,expires_at)>NOW()) ORDER BY FIELD(severity,'Extreme','Severe','Moderate','Minor','Unknown'),COALESCE(onset_at,effective_at) DESC LIMIT ".$limit;
        $result['alerts']=$pdo->query($sql)->fetchAll();
        if(!$result['alerts']){$result['state']=$syncDelayed?'stale':'normal';$result['message']=$syncDelayed?'NWS synchronization is delayed. No unexpired alerts are currently stored; confirm conditions through official warning sources.':'No active NWS alerts are stored for the monitored area.';return $result;}
        $result['state']='active';$result['highest_severity']=(string)($result['alerts'][0]['severity']?:'Unknown');$result['message']=$result['count'].' active, unexpired NWS alert'.($result['count']===1?'':'s').' for the monitored area.'.($syncDelayed?' Provider synchronization is delayed; confirm current conditions through official warning sources.':'');
        return $result;
    }
}
