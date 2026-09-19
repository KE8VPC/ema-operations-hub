<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\{AgencyScope,Auth,Database,ErrorHandler};
final class IncidentSummary
{
    public const TYPES=['incidents_today'=>'Today','incidents_month'=>'This month','incidents_year'=>'This year','incidents_all'=>'All time'];
    public static function current(string $type):array
    {
        if(!isset(self::TYPES[$type])) throw new \InvalidArgumentException('Invalid incident period.');
        $result=['state'=>'restricted','active'=>null,'total'=>null,'period'=>self::TYPES[$type],'updated'=>null];
        if(!Auth::can('incidents.view')) return $result;
        try {
            [$scope,$args]=AgencyScope::incidentSql('i');
            $period=match($type){'incidents_today'=>'i.opened_at>=CURRENT_DATE() AND i.opened_at<CURRENT_DATE()+INTERVAL 1 DAY','incidents_month'=>"i.opened_at>=DATE_FORMAT(NOW(),'%Y-%m-01') AND i.opened_at<DATE_FORMAT(NOW(),'%Y-%m-01')+INTERVAL 1 MONTH",'incidents_year'=>"i.opened_at>=MAKEDATE(YEAR(NOW()),1) AND i.opened_at<MAKEDATE(YEAR(NOW())+1,1)",default=>'1=1'};
            $stmt=Database::connection()->prepare("SELECT i.organization_id,i.is_restricted,SUM(s.is_closed=0) active_count,SUM(CASE WHEN $period THEN 1 ELSE 0 END) total_count FROM incidents i JOIN incident_statuses s ON s.id=i.status_id WHERE i.voided_at IS NULL AND $scope GROUP BY i.organization_id,i.is_restricted");
            $stmt->execute($args);$active=0;$total=0;
            foreach($stmt->fetchAll() as $row){if($row['is_restricted']&&!AgencyScope::canViewRestricted((int)$row['organization_id']))continue;$active+=(int)$row['active_count'];$total+=(int)$row['total_count'];}
            return ['state'=>'available','active'=>$active,'total'=>$total,'period'=>self::TYPES[$type],'updated'=>date('c')];
        }catch(\Throwable $e){ErrorHandler::log($e,'situational-incident-summary');$result['state']='unavailable';return $result;}
    }
}
