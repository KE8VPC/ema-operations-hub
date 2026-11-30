<?php
declare(strict_types=1);
namespace Modules\ReportsAnalytics;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;

final class UnitActivityReport
{
    private const MAX_DAYS=366;
    private const MAX_ROWS=20000;

    public static function filters():array
    {
        $today=new \DateTimeImmutable('today');
        $period=ReportPeriods::selection($today);
        $start=self::date($period['start']??self::text('start'),$today->modify('-29 days'));
        $end=self::date($period['end']??self::text('end'),$today);
        if($start>$end)throw new HttpException(422,'The report start date must not be after the end date.');
        if($start->diff($end)->days>=self::MAX_DAYS)throw new HttpException(422,'Choose a report period of 366 days or fewer.');
        $chartStyle=self::text('chart_style','bar');if(!in_array($chartStyle,['bar','pie','donut','table'],true))$chartStyle='bar';
        return ['start'=>$start->format('Y-m-d'),'end'=>$end->format('Y-m-d'),'organization_id'=>self::identifier('organization_id'),'chart_style'=>$chartStyle];
    }

    public static function run(array $filters):array
    {
        Auth::requirePermission('reports.run_organization');
        Auth::requirePermission('incident_narratives.view');
        $pdo=Database::connection();
        $organizations=self::organizations();
        if($filters['organization_id']&&!in_array((int)$filters['organization_id'],array_map('intval',array_column($organizations,'id')),true))throw new HttpException(403,'The selected organization is outside your reporting scope.');
        [$incidentScope,$scopeArgs]=AgencyScope::incidentSql('i');
        [$incidentRestriction,$restrictionArgs]=AgencyScope::restrictionSql('i');
        [$narrativeRestriction,$narrativeArgs]=self::narrativeRestriction('n');
        $where=['i.voided_at IS NULL',"n.status<>'draft'",$incidentScope,$incidentRestriction,$narrativeRestriction,'i.opened_at>=?','i.opened_at<?'];
        $args=[...$scopeArgs,...$restrictionArgs,...$narrativeArgs,$filters['start'].' 00:00:00',(new \DateTimeImmutable($filters['end']))->modify('+1 day')->format('Y-m-d').' 00:00:00'];
        if($filters['organization_id']){$where[]='n.organization_id=?';$args[]=$filters['organization_id'];}
        $sql="SELECT n.id,n.incident_id,n.organization_id,o.name organization_name,COALESCE(NULLIF(TRIM(n.unit_name),''),'Unspecified unit') unit_name,n.response_at,n.arrival_at,n.clear_at,i.reported_at,i.opened_at
              FROM incident_narratives n JOIN incidents i ON i.id=n.incident_id JOIN organizations o ON o.id=n.organization_id
              WHERE ".implode(' AND ',$where).' ORDER BY o.name,unit_name,n.id LIMIT '.(self::MAX_ROWS+1);
        $stmt=$pdo->prepare($sql);$stmt->execute($args);$rows=$stmt->fetchAll();
        if(count($rows)>self::MAX_ROWS)throw new HttpException(422,'This report exceeds 20,000 submitted unit records. Narrow the date range or organization.');
        $groups=[];
        foreach($rows as $row){
            $key=$row['organization_id'].'|'.$row['unit_name'];
            if(!isset($groups[$key]))$groups[$key]=['organization_id'=>(int)$row['organization_id'],'organization_name'=>$row['organization_name'],'unit_name'=>$row['unit_name'],'narratives'=>0,'incidents'=>[],'response_values'=>[],'arrival_values'=>[],'scene_values'=>[]];
            $reference=$row['reported_at']?:$row['opened_at'];$groups[$key]['narratives']++;$groups[$key]['incidents'][(int)$row['incident_id']]=true;
            foreach(['response_values'=>self::duration($reference,$row['response_at']),'arrival_values'=>self::duration($reference,$row['arrival_at']),'scene_values'=>self::duration($row['arrival_at'],$row['clear_at'])] as $metric=>$value)if($value!==null)$groups[$key][$metric][]=$value;
        }
        $result=[];
        foreach($groups as $group){$group['incident_count']=count($group['incidents']);unset($group['incidents']);foreach(['response','arrival','scene'] as $metric){$values=$group[$metric.'_values'];$group[$metric.'_average']=$values?(int)round(array_sum($values)/count($values)):null;$group[$metric.'_sample']=count($values);unset($group[$metric.'_values']);}$result[]=$group;}
        usort($result,static fn(array $a,array $b):int=>$b['incident_count']<=>$a['incident_count']?:$b['narratives']<=>$a['narratives']?:strnatcasecmp($a['organization_name'].' '.$a['unit_name'],$b['organization_name'].' '.$b['unit_name']));
        return ['filters'=>$filters,'rows'=>$result,'summary'=>['submitted_records'=>count($rows),'units'=>count($result),'incidents'=>count(array_unique(array_map('intval',array_column($rows,'incident_id'))))],'organizations'=>$organizations,'branding'=>self::branding($filters,$result),'query'=>http_build_query(array_filter($filters,static fn($value):bool=>$value!==0&&$value!==''))];
    }

    private static function narrativeRestriction(string $alias):array
    {
        $scope=\App\Core\SingleAgencyMode::enabled()?"$alias.organization_id=?":'1=1';
        $args=\App\Core\SingleAgencyMode::enabled()?[\App\Core\SingleAgencyMode::organizationId()]:[];
        if(Auth::isSystemAdmin())return [$scope,$args];
        if(!Auth::can('incidents.view_restricted'))return ["($scope) AND $alias.is_restricted=0",$args];
        $ids=AgencyScope::organizationIds(null,'restricted');
        if(!$ids)return ["($scope) AND $alias.is_restricted=0",$args];
        return ["($scope) AND ($alias.is_restricted=0 OR $alias.organization_id IN (".implode(',',array_fill(0,count($ids),'?')).'))',[...$args,...$ids]];
    }

    private static function organizations():array
    {
        $pdo=Database::connection();[$scope,$args]=AgencyScope::incidentSql('i');[$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');[$narrativeRestriction,$narrativeArgs]=self::narrativeRestriction('n');
        $stmt=$pdo->prepare("SELECT DISTINCT o.id,o.name FROM incident_narratives n JOIN incidents i ON i.id=n.incident_id JOIN organizations o ON o.id=n.organization_id WHERE i.voided_at IS NULL AND n.status<>'draft' AND $scope AND $restriction AND $narrativeRestriction ORDER BY o.name");
        $stmt->execute([...$args,...$restrictionArgs,...$narrativeArgs]);return $stmt->fetchAll();
    }

    private static function branding(array $filters,array $rows):?array
    {
        $organizationId=(int)$filters['organization_id'];
        if(!$organizationId){$ids=array_values(array_unique(array_map('intval',array_column($rows,'organization_id'))));if(count($ids)!==1)return null;$organizationId=$ids[0];}
        $stmt=Database::connection()->prepare('SELECT id,name,logo_file,report_header_text,report_footer_text,non_emergency_phone,contact_email,website,physical_address FROM organizations WHERE id=? AND is_active=1');$stmt->execute([$organizationId]);$branding=$stmt->fetch();return $branding?:null;
    }

    private static function duration(?string $start,?string $end):?int
    {
        if(!$start||!$end)return null;$a=strtotime($start);$b=strtotime($end);return $a===false||$b===false||$b<$a?null:$b-$a;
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
}
