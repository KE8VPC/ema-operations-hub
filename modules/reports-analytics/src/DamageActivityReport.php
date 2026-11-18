<?php
declare(strict_types=1);
namespace Modules\ReportsAnalytics;

use App\Core\{AgencyScope,Auth,Database,HttpException,ModuleRegistry,Request,SingleAgencyMode};

/** Current workflow activity; excludes addresses, people, coordinates, notes and photos. */
final class DamageActivityReport
{
    public const STATUSES=['draft','submitted','reviewed','verified','needs_correction'];
    public const TYPES=['structure','infrastructure','roadway','utility','agriculture','debris','other'];
    public const CLASSIFICATIONS=['Operational','Exercise','Training','Test'];
    private const MAX_ROWS=10000;

    public static function available(): bool
    {
        $modules=ModuleRegistry::available();
        return isset($modules['damage-assessment'],$modules['incidents']) && Auth::can('damage_assessment.view') && Auth::can('reports.run_organization');
    }

    public static function requireAccess(): void
    {
        Auth::requirePermission('reports.run_organization');
        Auth::requirePermission('damage_assessment.view');
        foreach(['reports-analytics','damage-assessment','incidents'] as $module){
            ModuleRegistry::requireActive($module);
            if(!isset(ModuleRegistry::available()[$module]))throw new HttpException(409,'Enable Reports, Incidents and Damage Assessment before running this report.');
        }
    }

    public static function filters(): array
    {
        self::requireAccess();
        $today=new \DateTimeImmutable('today');
        $period=ReportPeriods::selection($today);
        $start=self::date($period['start']??self::text('start'),$today->modify('-29 days'));
        $end=self::date($period['end']??self::text('end'),$today);
        if($start>$end||$start->diff($end)->days>=366)throw new HttpException(422,'Choose an ordered report period of 366 days or fewer.');
        $filters=['start'=>$start->format('Y-m-d'),'end'=>$end->format('Y-m-d')];
        foreach(['status'=>self::STATUSES,'assessment_type'=>self::TYPES,'classification'=>self::CLASSIFICATIONS] as $key=>$allowed){
            $value=self::text($key);
            if($value!==''&&!in_array($value,$allowed,true))throw new HttpException(422,'Select a valid report filter.');
            $filters[$key]=$value;
        }
        $org=self::text('organization_id');
        if($org!==''&&(!ctype_digit($org)||strlen($org)>10))throw new HttpException(422,'Select a valid agency.');
        if((int)$org!==0&&(int)$org!==SingleAgencyMode::organizationId())throw new HttpException(403,'This report is limited to the configured agency.');
        return $filters;
    }

    public static function run(array $filters): array
    {
        self::requireAccess();
        [$scope,$args]=AgencyScope::incidentSql('i');
        [$restriction,$restrictedArgs]=AgencyScope::restrictionSql('i');
        $where=['i.voided_at IS NULL','d.deleted_at IS NULL','('.$scope.')','('.$restriction.')','d.organization_id=?','d.created_at>=?','d.created_at<?'];
        $args=[...$args,...$restrictedArgs,SingleAgencyMode::organizationId(),$filters['start'].' 00:00:00',(new \DateTimeImmutable($filters['end']))->modify('+1 day')->format('Y-m-d').' 00:00:00'];
        foreach(['status'=>'d.status','assessment_type'=>'d.assessment_type','classification'=>'i.record_classification'] as $key=>$column){
            if($filters[$key]!==''){$where[]=$column.'=?';$args[]=$filters[$key];}
        }
        $query=Database::connection()->prepare('SELECT d.id,d.assessment_uuid,d.incident_id,d.organization_id,d.status,d.assessment_type,d.severity,d.verified_severity,d.created_at,i.incident_number,i.name incident_name,i.record_classification FROM damage_assessments d JOIN incidents i ON i.id=d.incident_id WHERE '.implode(' AND ',$where).' ORDER BY d.created_at DESC,d.id DESC LIMIT '.(self::MAX_ROWS+1));
        $query->execute($args);$rows=$query->fetchAll();
        if(count($rows)>self::MAX_ROWS)throw new HttpException(422,'This report exceeds 10,000 assessments. Narrow the dates or filters.');
        $summary=['total'=>count($rows),'verified'=>0,'submitted'=>0,'needs_correction'=>0,'verified_without_severity'=>0];
        $groups=['status'=>[],'type'=>[],'initial_severity'=>[],'verified_severity'=>[]];
        $increment=static function(array &$group,?string $key):void{$key=$key===null||$key===''?'Not recorded':$key;$group[$key]=($group[$key]??0)+1;};
        foreach($rows as &$row){
            $increment($groups['status'],$row['status']);
            $increment($groups['type'],$row['assessment_type']);
            $increment($groups['initial_severity'],$row['severity']);
            $row['current_verified_severity']=null;
            if(in_array($row['status'],['verified','submitted','needs_correction'],true))++$summary[$row['status']];
            if($row['status']==='verified'){
                $row['current_verified_severity']=$row['verified_severity'];
                $increment($groups['verified_severity'],$row['verified_severity']);
                if($row['verified_severity']===null||$row['verified_severity']==='')++$summary['verified_without_severity'];
            }
            // Retained older review values cannot appear as a current verified result.
            unset($row['verified_severity']);
        }
        unset($row);foreach($groups as &$group)ksort($group,SORT_NATURAL|SORT_FLAG_CASE);unset($group);
        $query=Database::connection()->prepare('SELECT id,name,logo_file,report_header_text,report_footer_text FROM organizations WHERE id=? AND is_active=1');$query->execute([SingleAgencyMode::organizationId()]);
        return ['organization_id'=>SingleAgencyMode::organizationId(),'filters'=>$filters,'rows'=>$rows,'summary'=>$summary,'groups'=>$groups,'branding'=>$query->fetch()?:null,'timezone'=>date_default_timezone_get()];
    }

    private static function text(string $key): string
    {
        $value=Request::input($key,'');if(!is_string($value))throw new HttpException(422,'Report filters must be text.');return trim($value);
    }
    private static function date(string $value,\DateTimeImmutable $default): \DateTimeImmutable
    {
        if($value==='')return $default;
        if(!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$value))throw new HttpException(422,'Enter a valid report date.');
        $date=\DateTimeImmutable::createFromFormat('!Y-m-d',$value);
        if(!$date||$date->format('Y-m-d')!==$value)throw new HttpException(422,'Enter a valid report date.');return $date;
    }
}
