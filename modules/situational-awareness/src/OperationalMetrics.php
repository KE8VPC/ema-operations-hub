<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\{AgencyScope,Auth,Database,ErrorHandler};

final class OperationalMetrics
{
    public const RANKING_PERIODS=['today'=>'Today','seven_days'=>'Last 7 days','month'=>'This month','thirty_days'=>'Last 30 days','year'=>'Year to date'];
    public static function callVolume(?int $organizationId):array
    {
        $empty=['state'=>'restricted','scope'=>'Restricted','open'=>null,'closed'=>null,'today'=>null,'month'=>null,'year'=>null,'monthly_average'=>null,'updated'=>null];
        if(!Auth::can('incidents.view'))return $empty;
        if(\App\Core\SingleAgencyMode::enabled()){$organizationId=$organizationId?:\App\Core\SingleAgencyMode::organizationId();if(!\App\Core\SingleAgencyMode::allowsOrganization($organizationId))return $empty;}if($organizationId&&!Auth::isSystemAdmin()&&!in_array($organizationId,AgencyScope::organizationIds(null,'view'),true))return $empty;
        try{
            $scopeLabel='Your authorized agencies';$organizationSql='';$organizationArgs=[];
            if($organizationId){$name=Database::connection()->prepare('SELECT name FROM organizations WHERE id=? AND is_active=1');$name->execute([$organizationId]);$scopeLabel=(string)$name->fetchColumn();if($scopeLabel==='')return $empty;$organizationSql=' AND i.organization_id=?';$organizationArgs=[$organizationId];}
            [$scope,$args]=AgencyScope::incidentSql('i');
            $sql="SELECT i.organization_id,i.is_restricted,SUM(s.is_closed=0) open_count,SUM(s.is_closed=1) closed_count,SUM(i.opened_at>=CURRENT_DATE() AND i.opened_at<CURRENT_DATE()+INTERVAL 1 DAY) today_count,SUM(i.opened_at>=DATE_FORMAT(NOW(),'%Y-%m-01') AND i.opened_at<DATE_FORMAT(NOW(),'%Y-%m-01')+INTERVAL 1 MONTH) month_count,SUM(i.opened_at>=MAKEDATE(YEAR(NOW()),1) AND i.opened_at<MAKEDATE(YEAR(NOW())+1,1)) year_count FROM incidents i JOIN incident_statuses s ON s.id=i.status_id WHERE i.voided_at IS NULL AND $scope$organizationSql GROUP BY i.organization_id,i.is_restricted";
            $stmt=Database::connection()->prepare($sql);$stmt->execute([...$args,...$organizationArgs]);$counts=['open'=>0,'closed'=>0,'today'=>0,'month'=>0,'year'=>0];
            foreach($stmt->fetchAll() as $row){if($row['is_restricted']&&!AgencyScope::canViewRestricted((int)$row['organization_id']))continue;foreach(['open','closed','today','month','year'] as $key)$counts[$key]+=(int)$row[$key.'_count'];}
            return ['state'=>'available','scope'=>$scopeLabel,...$counts,'monthly_average'=>round($counts['year']/max(1,(int)date('n')),1),'updated'=>date('c')];
        }catch(\Throwable $error){ErrorHandler::log($error,'situational-call-volume');$empty['state']='unavailable';$empty['scope']='Unavailable';return $empty;}
    }

    public static function roadClosures(?int $organizationId):array
    {
        $empty=['state'=>'restricted','scope'=>'Restricted','total'=>null,'local'=>null,'published'=>null,'ohgo'=>null,'updated'=>null,'can_open'=>false];
        if(!Auth::can('mapping.view'))return $empty;
        if(\App\Core\SingleAgencyMode::enabled()){$organizationId=$organizationId?:\App\Core\SingleAgencyMode::organizationId();if(!\App\Core\SingleAgencyMode::allowsOrganization($organizationId))return $empty;}
        if($organizationId&&!Auth::isSystemAdmin()&&!in_array($organizationId,AgencyScope::organizationIds(null,'view'),true))return $empty;
        try{
            $module=\App\Core\ModuleRegistry::get('operational-map');if(!$module||empty($module['enabled'])){$empty['state']='unavailable';$empty['scope']='Operational Mapping is not active';return $empty;}
            $pdo=Database::connection();$tables=array_flip($pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('operational_map_features','operational_map_public_closures','ohgo_provider_records','ohgo_provider_actions')")->fetchAll(\PDO::FETCH_COLUMN));
            if(!isset($tables['operational_map_features'])){$empty['state']='unavailable';$empty['scope']='Road-closure tables are unavailable';return $empty;}
            $ids=$organizationId?[$organizationId]:(Auth::isSystemAdmin()?[]:AgencyScope::organizationIds(null,'view'));
            if(!Auth::isSystemAdmin()&&!$ids)return $empty;
            $where="f.category='road_closure' AND f.is_active=1";$args=[];
            if($ids){$where.=' AND f.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;}
            [$incidentScope,$incidentArgs]=AgencyScope::incidentSql('ci');[$restrictedScope,$restrictedArgs]=AgencyScope::restrictionSql('ci');
            $where.=" AND (f.incident_id IS NULL OR EXISTS(SELECT 1 FROM incidents ci WHERE ci.id=f.incident_id AND $incidentScope AND $restrictedScope))";
            $args=[...$args,...$incidentArgs,...$restrictedArgs];
            $local=$pdo->prepare("SELECT COUNT(*) FROM operational_map_features f WHERE $where");$local->execute($args);$localCount=(int)$local->fetchColumn();
            $publishedCount=0;if(isset($tables['operational_map_public_closures'])){$published=$pdo->prepare("SELECT COUNT(*) FROM operational_map_features f JOIN operational_map_public_closures p ON p.feature_id=f.id WHERE $where AND p.status='published' AND (p.expires_at IS NULL OR p.expires_at>NOW())");$published->execute($args);$publishedCount=(int)$published->fetchColumn();}
            $ohgoCount=0;if(isset($tables['ohgo_provider_records'])){$exclude=isset($tables['ohgo_provider_actions'])?' AND NOT EXISTS(SELECT 1 FROM ohgo_provider_actions a WHERE a.provider_record_id=r.id)':'';$ohgoCount=(int)$pdo->query("SELECT COUNT(*) FROM ohgo_provider_records r WHERE r.is_active=1 AND (r.end_at IS NULL OR r.end_at>NOW())$exclude")->fetchColumn();}
            $scopeLabel=$organizationId?self::organizationName($organizationId):(Auth::isSystemAdmin()?'All organizations':'Your authorized agencies');
            return ['state'=>'available','scope'=>$scopeLabel,'total'=>$localCount+$ohgoCount,'local'=>$localCount,'published'=>$publishedCount,'ohgo'=>$ohgoCount,'updated'=>date('c'),'can_open'=>true];
        }catch(\Throwable $error){ErrorHandler::log($error,'situational-road-closures');$empty['state']='unavailable';$empty['scope']='Unavailable';return $empty;}
    }

    public static function agencyActivity(string $period,int $limit):array
    {
        $empty=['state'=>'restricted','period'=>self::RANKING_PERIODS[$period]??'Restricted','limit'=>$limit,'agencies'=>[],'updated'=>null];
        if(!Auth::isSystemAdmin()||!Auth::can('incidents.view'))return $empty;
        if(!isset(self::RANKING_PERIODS[$period])||!in_array($limit,[1,3,5],true))return $empty;
        try{
            $where=match($period){'today'=>'i.opened_at>=CURRENT_DATE() AND i.opened_at<CURRENT_DATE()+INTERVAL 1 DAY','seven_days'=>'i.opened_at>=NOW()-INTERVAL 7 DAY','month'=>"i.opened_at>=DATE_FORMAT(NOW(),'%Y-%m-01') AND i.opened_at<DATE_FORMAT(NOW(),'%Y-%m-01')+INTERVAL 1 MONTH",'thirty_days'=>'i.opened_at>=NOW()-INTERVAL 30 DAY','year'=>'i.opened_at>=MAKEDATE(YEAR(NOW()),1) AND i.opened_at<MAKEDATE(YEAR(NOW())+1,1)'};$args=[];if(\App\Core\SingleAgencyMode::enabled()){$where.=' AND i.organization_id=?';$args[] = \App\Core\SingleAgencyMode::organizationId();}
            $statement=Database::connection()->prepare("SELECT o.id organization_id,o.name,COUNT(*) incident_count FROM incidents i JOIN organizations o ON o.id=i.organization_id AND o.is_active=1 WHERE i.voided_at IS NULL AND $where GROUP BY o.id,o.name ORDER BY incident_count DESC,o.name LIMIT $limit");$statement->execute($args);
            return ['state'=>'available','period'=>self::RANKING_PERIODS[$period],'limit'=>$limit,'agencies'=>array_map(static fn(array $row):array=>['organization_id'=>(int)$row['organization_id'],'name'=>(string)$row['name'],'count'=>(int)$row['incident_count']],$statement->fetchAll()),'updated'=>date('c')];
        }catch(\Throwable $error){ErrorHandler::log($error,'situational-agency-activity');$empty['state']='unavailable';$empty['period']=self::RANKING_PERIODS[$period];return $empty;}
    }

    public static function activeUsers(?int $organizationId,int $minutes):array
    {
        $minutes=in_array($minutes,[5,10,15,30],true)?$minutes:15;$empty=['state'=>'restricted','scope'=>'Restricted','count'=>null,'minutes'=>$minutes,'users'=>[],'names_visible'=>false,'updated'=>null];
        if(\App\Core\SingleAgencyMode::enabled()){$organizationId=$organizationId?:\App\Core\SingleAgencyMode::organizationId();if(!\App\Core\SingleAgencyMode::allowsOrganization($organizationId))return $empty;}$ids=$organizationId?[$organizationId]:(Auth::isSystemAdmin()?[]:AgencyScope::organizationIds(null,'view'));
        if($organizationId&&!Auth::isSystemAdmin()&&!in_array($organizationId,AgencyScope::organizationIds(null,'view'),true))return $empty;
        if(!Auth::isSystemAdmin()&&!$ids)return $empty;
        try{
            $pdo=Database::connection();$where='u.is_active=1 AND s.revoked_at IS NULL AND s.last_activity_at>=NOW()-INTERVAL '.$minutes.' MINUTE';$args=[];
            if($ids){$marks=implode(',',array_fill(0,count($ids),'?'));$where.=" AND (u.organization_id IN ($marks) OR EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=u.id AND uo.is_active=1 AND uo.organization_id IN ($marks)))";$args=[...$ids,...$ids];}
            $statement=$pdo->prepare("SELECT u.id,u.name,MAX(s.last_activity_at) last_activity_at FROM users u JOIN app_sessions s ON s.user_id=u.id WHERE $where GROUP BY u.id,u.name ORDER BY last_activity_at DESC,u.name");$statement->execute($args);$rows=$statement->fetchAll();
            $namesVisible=Auth::isSystemAdmin()||($organizationId&&self::canManageUsers($organizationId));$users=$namesVisible?array_map(static fn(array $row):array=>['id'=>(int)$row['id'],'name'=>(string)$row['name'],'last_activity_at'=>(string)$row['last_activity_at']],array_slice($rows,0,5)):[];
            $scopeLabel=$organizationId?self::organizationName($organizationId):(Auth::isSystemAdmin()?'All organizations':'Your authorized agencies');
            return ['state'=>'available','scope'=>$scopeLabel,'count'=>count($rows),'minutes'=>$minutes,'users'=>$users,'names_visible'=>$namesVisible,'updated'=>date('c')];
        }catch(\Throwable $error){ErrorHandler::log($error,'situational-active-users');$empty['state']='unavailable';$empty['scope']='Unavailable';return $empty;}
    }

    private static function organizationName(int $organizationId):string
    {
        $statement=Database::connection()->prepare('SELECT name FROM organizations WHERE id=? AND is_active=1');$statement->execute([$organizationId]);return(string)($statement->fetchColumn()?:'Organization');
    }
    private static function canManageUsers(int $organizationId):bool
    {
        if(Auth::isSystemAdmin())return !\App\Core\SingleAgencyMode::enabled()||$organizationId===\App\Core\SingleAgencyMode::organizationId();if(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active())return \App\Core\AgencyWorkspace::canManage($organizationId);$statement=Database::connection()->prepare('SELECT COUNT(*) FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND can_manage_users=1');$statement->execute([(int)Auth::user()['id'],$organizationId]);return(bool)$statement->fetchColumn();
    }
}
