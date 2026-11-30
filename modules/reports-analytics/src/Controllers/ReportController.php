<?php
declare(strict_types=1);
namespace Modules\ReportsAnalytics\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\View;
use Modules\ReportsAnalytics\IncidentReport;
use Modules\ReportsAnalytics\UnitActivityReport;

final class ReportController
{
    public function index():void{View::renderModule('reports-analytics','index');}
    public function incidents():void{$report=IncidentReport::run(IncidentReport::filters());header('Cache-Control: private, no-store');View::renderModule('reports-analytics','incidents',compact('report'));}
    public function printIncidents():void{Auth::requirePermission('reports.run_organization');$report=IncidentReport::run(IncidentReport::filters());Audit::log('reports.incidents_printed','report',null,['records'=>count($report['rows']),'filters'=>$report['filters']]);header('Cache-Control: private, no-store');View::renderModule('reports-analytics','incident-print',compact('report'),'print');}
    public function unitActivity():void{Auth::requirePermission('reports.run_organization');Auth::requirePermission('incident_narratives.view');$report=UnitActivityReport::run(UnitActivityReport::filters());header('Cache-Control: private, no-store');View::renderModule('reports-analytics','unit-activity',compact('report'));}
    public function printUnitActivity():void{Auth::requirePermission('reports.run_organization');Auth::requirePermission('incident_narratives.view');$report=UnitActivityReport::run(UnitActivityReport::filters());Audit::log('reports.unit_activity_printed','report',null,['records'=>count($report['rows']),'filters'=>$report['filters']]);header('Cache-Control: private, no-store');View::renderModule('reports-analytics','unit-activity-print',compact('report'),'print');}
    public function exportUnitActivity():never
    {
        Auth::requirePermission('reports.run_organization');Auth::requirePermission('incident_narratives.view');$report=UnitActivityReport::run(UnitActivityReport::filters());$output=fopen('php://temp','w+b');if($output===false)throw new \RuntimeException('CSV output is unavailable.');fwrite($output,"\xEF\xBB\xBF");
        fputcsv($output,['organization','unit_member_or_apparatus','distinct_incidents','submitted_records','average_en_route_minutes','en_route_sample','average_arrival_minutes','arrival_sample','average_on_scene_minutes','on_scene_sample','timezone'],',','"','');
        foreach($report['rows'] as $row)fputcsv($output,array_map([$this,'csvCell'],[$row['organization_name'],$row['unit_name'],$row['incident_count'],$row['narratives'],self::minutes($row['response_average']),$row['response_sample'],self::minutes($row['arrival_average']),$row['arrival_sample'],self::minutes($row['scene_average']),$row['scene_sample'],date_default_timezone_get()]),',','"','');
        rewind($output);$csv=stream_get_contents($output);fclose($output);if($csv===false)throw new \RuntimeException('CSV generation failed.');Audit::log('reports.unit_activity_exported','report',null,['records'=>count($report['rows']),'filters'=>$report['filters'],'bytes'=>strlen($csv)]);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="unit-activity-'.$report['filters']['start'].'-to-'.$report['filters']['end'].'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }
    public function exportIncidents():never
    {
        Auth::requirePermission('reports.run_organization');$report=IncidentReport::run(IncidentReport::filters());$output=fopen('php://temp','w+b');if($output===false)throw new \RuntimeException('CSV output is unavailable.');fwrite($output,"\xEF\xBB\xBF");
        fputcsv($output,['incident_number','incident_name','organization','type','status','priority','opened_at','closed_at','first_en_route_at','first_arrival_at','last_clear_at','dispatch_reference_to_en_route_minutes','dispatch_reference_to_arrival_minutes','on_scene_minutes','total_incident_minutes','mutual_aid_assignments','timezone'],',','"','');
        foreach($report['rows'] as $row)fputcsv($output,array_map([$this,'csvCell'],[$row['incident_number'],$row['name'],$row['organization_name'],$row['type_name'],$row['status_name'],$row['priority_name'],$row['opened_at'],$row['closed_at'],$row['first_response_at'],$row['first_arrival_at'],$row['last_clear_at'],self::minutes($row['response_seconds']),self::minutes($row['arrival_seconds']),self::minutes($row['scene_seconds']),self::minutes($row['total_seconds']),$row['mutual_aid_count'],date_default_timezone_get()]),',','"','');
        rewind($output);$csv=stream_get_contents($output);fclose($output);if($csv===false)throw new \RuntimeException('CSV generation failed.');Audit::log('reports.incidents_exported','report',null,['records'=>count($report['rows']),'filters'=>$report['filters'],'bytes'=>strlen($csv)]);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="incident-report-'.$report['filters']['start'].'-to-'.$report['filters']['end'].'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }
    public function eoc(): void
    {
        $report=\Modules\ReportsAnalytics\EocActivationReport::run(\Modules\ReportsAnalytics\EocActivationReport::filters());
        header('Cache-Control: private, no-store');
        View::renderModule('reports-analytics','eoc',compact('report'));
    }
    public function printEoc(): void
    {
        Auth::requirePermission('reports.print');
        $report=\Modules\ReportsAnalytics\EocActivationReport::run(\Modules\ReportsAnalytics\EocActivationReport::filters());
        Audit::log('reports.eoc_printed','report',null,['records'=>count($report['rows']),'filters'=>$report['filters']]);
        header('Cache-Control: private, no-store');
        View::renderModule('reports-analytics','eoc-print',compact('report'),'print');
    }
    public function exportEoc(): never
    {
        Auth::requirePermission('reports.export');
        $report=\Modules\ReportsAnalytics\EocActivationReport::run(\Modules\ReportsAnalytics\EocActivationReport::filters());
        $output=fopen('php://temp','w+b');if($output===false)throw new \RuntimeException('CSV output is unavailable.');
        fwrite($output,"\xEF\xBB\xBF");
        fputcsv($output,['activation_number','name','activation_level','current_status','classification','activated_at','deactivated_at','recorded_duration_minutes','timezone'],',','"','');
        foreach($report['rows'] as $row)fputcsv($output,array_map([$this,'csvCell'],[$row['activation_number'],$row['name'],$row['activation_level'],$row['status'],$row['record_classification'],$row['activated_at'],$row['deactivated_at'],self::minutes($row['duration_seconds']),$report['timezone']]),',','"','');
        rewind($output);$csv=stream_get_contents($output);fclose($output);if($csv===false)throw new \RuntimeException('CSV generation failed.');
        Audit::log('reports.eoc_exported','report',null,['records'=>count($report['rows']),'filters'=>$report['filters'],'bytes'=>strlen($csv)]);
        header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="eoc-activations-'.$report['filters']['start'].'-to-'.$report['filters']['end'].'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }
    public function damage(): void
    {
        $report=\Modules\ReportsAnalytics\DamageActivityReport::run(\Modules\ReportsAnalytics\DamageActivityReport::filters());
        header('Cache-Control: private, no-store');View::renderModule('reports-analytics','damage',compact('report'));
    }
    public function printDamage(): void
    {
        Auth::requirePermission('reports.print');Auth::requirePermission('damage_assessment.print');
        $report=\Modules\ReportsAnalytics\DamageActivityReport::run(\Modules\ReportsAnalytics\DamageActivityReport::filters());
        Audit::log('reports.damage_printed','report',null,['records'=>count($report['rows']),'filters'=>$report['filters']]);
        header('Cache-Control: private, no-store');View::renderModule('reports-analytics','damage-print',compact('report'),'print');
    }
    public function exportDamage(): never
    {
        Auth::requirePermission('reports.export');Auth::requirePermission('damage_assessment.export');
        $report=\Modules\ReportsAnalytics\DamageActivityReport::run(\Modules\ReportsAnalytics\DamageActivityReport::filters());
        $output=fopen('php://temp','w+b');if($output===false)throw new \RuntimeException('CSV output is unavailable.');fwrite($output,"\xEF\xBB\xBF");
        fputcsv($output,['assessment_uuid','incident_number','incident_name','incident_classification','created_at','current_status','assessment_type','initial_severity','current_verified_severity','timezone'],',','"','');
        foreach($report['rows'] as $row)fputcsv($output,array_map([$this,'csvCell'],[$row['assessment_uuid'],$row['incident_number'],$row['incident_name'],$row['record_classification'],$row['created_at'],$row['status'],$row['assessment_type'],$row['severity'],$row['current_verified_severity'],$report['timezone']]),',','"','');
        rewind($output);$csv=stream_get_contents($output);fclose($output);if($csv===false)throw new \RuntimeException('CSV generation failed.');
        Audit::log('reports.damage_exported','report',null,['records'=>count($report['rows']),'filters'=>$report['filters'],'bytes'=>strlen($csv)]);
        header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="damage-activity-'.$report['filters']['start'].'-to-'.$report['filters']['end'].'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }
    public function csvCell(mixed $value):string{return \App\Core\Csv::cell($value);}
    private static function minutes(?int $seconds):string{return $seconds===null?'':number_format($seconds/60,1,'.','');}
}
