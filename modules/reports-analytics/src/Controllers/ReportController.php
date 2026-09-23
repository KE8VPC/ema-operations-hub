<?php
declare(strict_types=1);
namespace Modules\ReportsAnalytics\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\View;
use Modules\ReportsAnalytics\IncidentReport;

final class ReportController
{
    public function index():void{View::renderModule('reports-analytics','index');}
    public function incidents():void{$report=IncidentReport::run(IncidentReport::filters());View::renderModule('reports-analytics','incidents',compact('report'));}
    public function printIncidents():void{Auth::requirePermission('reports.run_organization');$report=IncidentReport::run(IncidentReport::filters());Audit::log('reports.incidents_printed','report',null,['records'=>count($report['rows']),'filters'=>$report['filters']]);View::renderModule('reports-analytics','incident-print',compact('report'),'print');}
    public function exportIncidents():never
    {
        Auth::requirePermission('reports.run_organization');$report=IncidentReport::run(IncidentReport::filters());$output=fopen('php://temp','w+b');if($output===false)throw new \RuntimeException('CSV output is unavailable.');fwrite($output,"\xEF\xBB\xBF");
        fputcsv($output,['incident_number','incident_name','organization','type','status','priority','opened_at','closed_at','first_en_route_at','first_arrival_at','last_clear_at','dispatch_reference_to_en_route_minutes','dispatch_reference_to_arrival_minutes','on_scene_minutes','total_incident_minutes','mutual_aid_assignments'],',','"','');
        foreach($report['rows'] as $row)fputcsv($output,array_map([$this,'csvCell'],[$row['incident_number'],$row['name'],$row['organization_name'],$row['type_name'],$row['status_name'],$row['priority_name'],$row['opened_at'],$row['closed_at'],$row['first_response_at'],$row['first_arrival_at'],$row['last_clear_at'],self::minutes($row['response_seconds']),self::minutes($row['arrival_seconds']),self::minutes($row['scene_seconds']),self::minutes($row['total_seconds']),$row['mutual_aid_count']]),',','"','');
        rewind($output);$csv=stream_get_contents($output);fclose($output);if($csv===false)throw new \RuntimeException('CSV generation failed.');Audit::log('reports.incidents_exported','report',null,['records'=>count($report['rows']),'filters'=>$report['filters'],'bytes'=>strlen($csv)]);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="incident-report-'.$report['filters']['start'].'-to-'.$report['filters']['end'].'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }
    public function csvCell(mixed $value):string{$cell=(string)($value??'');return preg_match('/^[=+\-@]/',$cell)?"'".$cell:$cell;}
    private static function minutes(?int $seconds):string{return $seconds===null?'':number_format($seconds/60,1,'.','');}
}
