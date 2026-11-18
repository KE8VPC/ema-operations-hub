<?php
declare(strict_types=1);
namespace Modules\ReportsAnalytics;

use App\Core\{AgencyScope,Auth,Database,HttpException,ModuleRegistry,Request,SingleAgencyMode};

/** Read-only activation register. Staffing, logs and current public status are separate records. */
final class EocActivationReport
{
    public const STATUSES = ['Active','Monitoring','Deactivated'];
    public const CLASSIFICATIONS = ['Operational','Exercise','Training','Test'];
    private const MAX_ROWS = 10000;

    public static function available(): bool
    {
        return isset(ModuleRegistry::available()['eoc-coordination']) && Auth::can('eoc.view') && Auth::can('reports.run_organization');
    }

    public static function requireAccess(): void
    {
        Auth::requirePermission('reports.run_organization');
        Auth::requirePermission('eoc.view');
        ModuleRegistry::requireActive('reports-analytics');
        ModuleRegistry::requireActive('eoc-coordination');
        $modules = ModuleRegistry::available();
        if (!isset($modules['reports-analytics'],$modules['eoc-coordination'])) throw new HttpException(409,'Enable Reports and EOC Coordination before running this report.');
    }

    public static function filters(): array
    {
        self::requireAccess();
        $today = new \DateTimeImmutable('today');
        $period = ReportPeriods::selection($today);
        $start = self::date($period['start']??self::text('start'),$today->modify('-29 days'));
        $end = self::date($period['end']??self::text('end'),$today);
        if ($start > $end || $start->diff($end)->days >= 366) throw new HttpException(422,'Choose an ordered report period of 366 days or fewer.');
        $status = self::text('status');
        $classification = self::text('classification');
        if ($status !== '' && !in_array($status,self::STATUSES,true)) throw new HttpException(422,'Select a valid activation status.');
        if ($classification !== '' && !in_array($classification,self::CLASSIFICATIONS,true)) throw new HttpException(422,'Select a valid record classification.');
        // Retired multi-agency parameters cannot switch this installation's reporting owner.
        $organization = self::text('organization_id');
        if ($organization !== '' && (!ctype_digit($organization) || strlen($organization)>10)) throw new HttpException(422,'Select a valid agency.');
        if ((int)$organization !== 0 && (int)$organization !== SingleAgencyMode::organizationId()) throw new HttpException(403,'This report is limited to the configured agency.');
        return ['start'=>$start->format('Y-m-d'),'end'=>$end->format('Y-m-d'),'status'=>$status,'classification'=>$classification];
    }

    public static function run(array $filters): array
    {
        self::requireAccess();
        [$scope,$args] = AgencyScope::eocSql('e');
        $where = ['e.voided_at IS NULL','('.$scope.')','e.activated_at>=?','e.activated_at<?'];
        $args = [...$args,$filters['start'].' 00:00:00',(new \DateTimeImmutable($filters['end']))->modify('+1 day')->format('Y-m-d').' 00:00:00'];
        foreach (['status','classification'] as $key) {
            if ($filters[$key] !== '') {
                $where[] = ($key==='classification'?'e.record_classification':'e.status').'=?';
                $args[] = $filters[$key];
            }
        }
        $query = Database::connection()->prepare('SELECT e.id,e.organization_id,e.activation_number,e.name,e.activation_level,e.status,e.record_classification,e.activated_at,e.deactivated_at FROM eoc_activations e WHERE '.implode(' AND ',$where).' ORDER BY e.activated_at DESC,e.id DESC LIMIT '.(self::MAX_ROWS+1));
        $query->execute($args);
        $rows = $query->fetchAll();
        if (count($rows)>self::MAX_ROWS) throw new HttpException(422,'This report exceeds 10,000 activations. Narrow the dates or filters.');
        $summary = ['total'=>count($rows),'active'=>0,'monitoring'=>0,'deactivated'=>0,'other_status'=>0,'duration_sample'=>0,'duration_excluded'=>0,'duration_average'=>null];
        $durationTotal = 0;
        foreach ($rows as &$row) {
            $key = match($row['status']) {'Active'=>'active','Monitoring'=>'monitoring','Deactivated'=>'deactivated',default=>'other_status'};
            ++$summary[$key];
            $row['duration_seconds'] = null;
            if ($row['status']==='Deactivated') {
                $start = self::timestamp($row['activated_at']);
                $end = self::timestamp($row['deactivated_at']);
                if ($start !== null && $end !== null && $end >= $start) {
                    $row['duration_seconds'] = $end-$start;
                    $durationTotal += $row['duration_seconds'];
                    ++$summary['duration_sample'];
                } else ++$summary['duration_excluded'];
            }
        }
        unset($row);
        if ($summary['duration_sample']) $summary['duration_average'] = $durationTotal/$summary['duration_sample'];
        // Branding stays with the configured owner even when a filtered report has no rows.
        $query = Database::connection()->prepare('SELECT id,name,logo_file,report_header_text,report_footer_text FROM organizations WHERE id=? AND is_active=1');
        $query->execute([SingleAgencyMode::organizationId()]);
        return ['filters'=>$filters,'rows'=>$rows,'summary'=>$summary,'branding'=>$query->fetch()?:null,'timezone'=>date_default_timezone_get()];
    }

    private static function text(string $key): string
    {
        $value = Request::input($key,'');
        if (!is_string($value)) throw new HttpException(422,'Report filters must be text.');
        return trim($value);
    }

    private static function date(string $value,\DateTimeImmutable $default): \DateTimeImmutable
    {
        if ($value === '') return $default;
        if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$value)) throw new HttpException(422,'Enter a valid report date.');
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d',$value);
        if (!$date || $date->format('Y-m-d') !== $value) throw new HttpException(422,'Enter a valid report date.');
        return $date;
    }

    private static function timestamp(?string $value): ?int
    {
        if (!$value || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2} [0-9]{2}:[0-9]{2}:[0-9]{2}$/D',$value)) return null;
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$value);
        return $date && $date->format('Y-m-d H:i:s') === $value ? $date->getTimestamp() : null;
    }
}
