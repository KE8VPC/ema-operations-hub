<?php
declare(strict_types=1);
namespace Modules\ReportsAnalytics;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;

final class IncidentReport
{
    private const MAX_DAYS=366;
    private const MAX_ROWS=10000;

    public static function filters():array
    {
        $today=new \DateTimeImmutable('today');
        $period=ReportPeriods::selection($today);
        $defaultStart=$today->modify('-29 days');
        $start=self::date($period['start']??self::text('start'),$defaultStart);
        $end=self::date($period['end']??self::text('end'),$today);
        if($start>$end)throw new HttpException(422,'The report start date must not be after the end date.');
        if($start->diff($end)->days>=self::MAX_DAYS)throw new HttpException(422,'Choose a report period of 366 days or fewer.');
        $chartStyle=self::text('chart_style','bar');
        if(!in_array($chartStyle,['bar','pie','donut','table'],true))$chartStyle='bar';
        return [
            'start'=>$start->format('Y-m-d'),'end'=>$end->format('Y-m-d'),
            'organization_id'=>self::identifier('organization_id'),
            'type_id'=>self::identifier('type_id'),
            'status_id'=>self::identifier('status_id'),
            'priority_id'=>self::identifier('priority_id'),
            'chart_style'=>$chartStyle,
        ];
    }

    public static function run(array $filters):array
    {
        $pdo=Database::connection();
        [$scope,$scopeArgs]=AgencyScope::incidentSql('i');
        [$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');
        [$narrativeRestriction,$narrativeArgs]=AgencyScope::restrictionSql('nr');
        if (\App\Core\SingleAgencyMode::enabled()) {
            $narrativeRestriction='('.$narrativeRestriction.') AND nr.organization_id=?';
            $narrativeArgs[]=\App\Core\SingleAgencyMode::organizationId();
        }
        if(!Auth::can('incident_narratives.view')){$narrativeRestriction='1=0';$narrativeArgs=[];}
        $where=["i.voided_at IS NULL",$scope,$restriction,'i.opened_at>=?','i.opened_at<?'];
        $args=[...$scopeArgs,...$restrictionArgs,$filters['start'].' 00:00:00',(new \DateTimeImmutable($filters['end']))->modify('+1 day')->format('Y-m-d').' 00:00:00'];
        foreach(['organization_id'=>'i.organization_id','type_id'=>'i.type_id','status_id'=>'i.status_id','priority_id'=>'i.priority_id'] as $key=>$column){
            if($filters[$key]){$where[]="$column=?";$args[]=$filters[$key];}
        }
        if($filters['organization_id']&&!self::organizationAllowed($filters['organization_id']))throw new HttpException(403,'The selected organization is outside your reporting scope.');
        $sql="SELECT i.id,i.incident_number,i.name,i.organization_id,o.name organization_name,t.name type_name,s.name status_name,s.is_closed status_is_closed,p.name priority_name,i.reported_at,i.opened_at,i.closed_at,
                    n.first_response_at,n.first_arrival_at,n.last_clear_at,COALESCE(m.mutual_aid_count,0) mutual_aid_count
              FROM incidents i
              JOIN organizations o ON o.id=i.organization_id
              JOIN incident_types t ON t.id=i.type_id
              JOIN incident_statuses s ON s.id=i.status_id
              JOIN incident_priorities p ON p.id=i.priority_id
              LEFT JOIN (SELECT nr.incident_id,MIN(nr.response_at) first_response_at,MIN(nr.arrival_at) first_arrival_at,MAX(nr.clear_at) last_clear_at FROM incident_narratives nr WHERE nr.status<>'draft' AND $narrativeRestriction GROUP BY nr.incident_id) n ON n.incident_id=i.id
              LEFT JOIN (SELECT incident_id,COUNT(*) mutual_aid_count FROM incident_organizations WHERE participation_type='mutual_aid' GROUP BY incident_id) m ON m.incident_id=i.id
              WHERE ".implode(' AND ',$where).' ORDER BY i.opened_at DESC,i.id DESC LIMIT '.(self::MAX_ROWS+1);
        $stmt=$pdo->prepare($sql);$stmt->execute([...$narrativeArgs,...$args]);$rows=$stmt->fetchAll();
        if(count($rows)>self::MAX_ROWS)throw new HttpException(422,'This report exceeds 10,000 incidents. Narrow the date range or filters.');
        foreach($rows as &$row){
            $reference=$row['reported_at']?:$row['opened_at'];
            $row['response_seconds']=self::duration($reference,$row['first_response_at']);
            $row['arrival_seconds']=self::duration($reference,$row['first_arrival_at']);
            $row['scene_seconds']=self::duration($row['first_arrival_at'],$row['last_clear_at']?:$row['closed_at']);
            $row['total_seconds']=self::duration($reference,$row['closed_at']?:$row['last_clear_at']);
        }unset($row);
        return ['filters'=>$filters,'rows'=>$rows,'summary'=>self::summary($rows),'groups'=>self::groups($rows),'options'=>self::options(),'branding'=>self::branding($filters,$rows)];
    }

    public static function query(array $filters):string
    {
        return http_build_query(array_filter($filters,static fn($value):bool=>$value!==0&&$value!==''));
    }

    private static function text(string $key,string $default=''):string
    {
        $value=Request::input($key,$default);
        if(!is_string($value))throw new HttpException(422,'Report filters must be text.');
        return $value;
    }

    private static function identifier(string $key):int
    {
        $value=Request::input($key,'0');
        if(!is_string($value)&&!is_int($value))throw new HttpException(422,'Select a valid report filter.');
        $text=(string)$value;
        if($text==='')return 0;
        if(!ctype_digit($text))throw new HttpException(422,'Select a valid report filter.');
        $digits=ltrim($text,'0');$maximum=(string)PHP_INT_MAX;
        if(strlen($digits)>strlen($maximum)||(strlen($digits)===strlen($maximum)&&strcmp($digits,$maximum)>0))throw new HttpException(422,'Select a valid report filter.');
        return (int)$text;
    }

    private static function date(string $value,\DateTimeImmutable $fallback):\DateTimeImmutable
    {
        if($value==='')return $fallback;
        if(!preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/D',$value))throw new HttpException(422,'Enter valid report dates.');
        $date=\DateTimeImmutable::createFromFormat('!Y-m-d',$value);
        if(!$date||$date->format('Y-m-d')!==$value)throw new HttpException(422,'Enter valid report dates.');
        return $date;
    }

    private static function duration(?string $start,?string $end):?int
    {
        if(!$start||!$end)return null;$a=strtotime($start);$b=strtotime($end);
        if($a===false||$b===false||$b<$a)return null;return $b-$a;
    }

    private static function summary(array $rows):array
    {
        $metrics=[];foreach(['response_seconds','arrival_seconds','scene_seconds','total_seconds'] as $key){$values=array_values(array_filter(array_column($rows,$key),static fn($v):bool=>$v!==null));$metrics[$key]=['average'=>$values?(int)round(array_sum($values)/count($values)):null,'sample'=>count($values),'excluded'=>count($rows)-count($values)];}
        return ['incidents'=>count($rows),'open'=>count(array_filter($rows,static fn($r):bool=>(int)$r['status_is_closed']===0)),'closed'=>count(array_filter($rows,static fn($r):bool=>(int)$r['status_is_closed']===1)),'mutual_aid_assignments'=>array_sum(array_map('intval',array_column($rows,'mutual_aid_count'))),'metrics'=>$metrics];
    }

    private static function groups(array $rows):array
    {
        $groups=['day'=>[],'organization'=>[],'type'=>[],'status'=>[],'priority'=>[]];
        foreach($rows as $row){foreach(['day'=>substr((string)$row['opened_at'],0,10),'organization'=>$row['organization_name'],'type'=>$row['type_name'],'status'=>$row['status_name'],'priority'=>$row['priority_name']] as $key=>$label){$label=(string)$label;$groups[$key][$label]=($groups[$key][$label]??0)+1;}}
        ksort($groups['day']);foreach(['organization','type','status','priority'] as $key)arsort($groups[$key]);return $groups;
    }

    private static function organizationAllowed(int $organizationId):bool
    {
        if(Auth::can('reports.run_system'))return true;
        [$scope,$args]=AgencyScope::incidentSql('i');[$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');
        $stmt=Database::connection()->prepare("SELECT 1 FROM incidents i WHERE i.organization_id=? AND i.voided_at IS NULL AND $scope AND $restriction LIMIT 1");
        $stmt->execute([$organizationId,...$args,...$restrictionArgs]);return (bool)$stmt->fetchColumn();
    }

    private static function branding(array $filters,array $rows):?array
    {
        $organizationId=(int)$filters['organization_id'];
        if(!$organizationId){
            $ids=array_values(array_unique(array_map('intval',array_column($rows,'organization_id'))));
            if(count($ids)!==1)return null;
            $organizationId=$ids[0];
        }
        $stmt=Database::connection()->prepare('SELECT id,name,logo_file,report_header_text,report_footer_text,non_emergency_phone,contact_email,website,physical_address FROM organizations WHERE id=? AND is_active=1');
        $stmt->execute([$organizationId]);
        $branding=$stmt->fetch();
        return $branding?:null;
    }

    private static function options():array
    {
        $pdo=Database::connection();[$scope,$args]=AgencyScope::incidentSql('i');[$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');
        $org=$pdo->prepare("SELECT DISTINCT o.id,o.name FROM organizations o JOIN incidents i ON i.organization_id=o.id WHERE i.voided_at IS NULL AND $scope AND $restriction ORDER BY o.name");$org->execute([...$args,...$restrictionArgs]);
        return ['organizations'=>$org->fetchAll(),'types'=>$pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll(),'statuses'=>$pdo->query('SELECT id,name FROM incident_statuses WHERE is_active=1 ORDER BY sort_order,name')->fetchAll(),'priorities'=>$pdo->query('SELECT id,name FROM incident_priorities WHERE is_active=1 ORDER BY level,name')->fetchAll()];
    }
}
