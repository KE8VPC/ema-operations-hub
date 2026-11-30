<?php
declare(strict_types=1);
namespace App\Core {
    final class Auth {public static function requirePermission(string $permission):void {}}
    final class Audit {public static function log(...$args):void {}}
    final class View {public static function renderModule(...$args):void {echo 'Synthetic report view';}}
}
namespace Modules\ReportsAnalytics {
    class IncidentReport {
        public static function filters():array {return ['start'=>'2026-11-01','end'=>'2026-11-30'];}
        public static function run(array $filters):array {
            $row=['incident_number'=>'TEST-1','name'=>'=synthetic','organization_name'=>'Test agency','type_name'=>'Exercise','status_name'=>'Open','priority_name'=>'Low','opened_at'=>'2026-11-01 12:00:00','closed_at'=>null,'first_response_at'=>null,'first_arrival_at'=>null,'last_clear_at'=>null,'response_seconds'=>null,'arrival_seconds'=>null,'scene_seconds'=>null,'total_seconds'=>null,'mutual_aid_count'=>0,'unit_name'=>'Test unit','incident_count'=>1,'narratives'=>1,'response_average'=>null,'response_sample'=>0,'arrival_average'=>null,'arrival_sample'=>0,'scene_average'=>null,'scene_sample'=>0];
            return ['filters'=>$filters,'rows'=>($GLOBALS['empty']??false)?[]:[$row]];
        }
    }
    final class UnitActivityReport extends IncidentReport {}
}
namespace {
    $root=dirname(__DIR__,2);
    require $root.'/app/Core/Csv.php';
    require $root.'/modules/reports-analytics/src/Controllers/ReportController.php';
    if(PHP_SAPI==='cli-server') {
        $action=$_GET['action']??'';
        if(!in_array($action,['incidents','printIncidents','unitActivity','printUnitActivity'],true)){http_response_code(404);exit;}
        (new \Modules\ReportsAnalytics\Controllers\ReportController())->{$action}();exit;
    }
    if(isset($argv[1])) {
        date_default_timezone_set($argv[2]);$GLOBALS['empty']=$argv[3]==='empty';
        $controller=new \Modules\ReportsAnalytics\Controllers\ReportController();
        $controller->{$argv[1]}();
    }
    $checks=0;
    foreach(['exportIncidents','exportUnitActivity'] as $method)foreach(['America/New_York','UTC','Asia/Kolkata'] as $zone)foreach(['populated','empty'] as $state) {
        $process=proc_open([PHP_BINARY,__FILE__,$method,$zone,$state],[['pipe','r'],['pipe','w'],['pipe','w']],$pipes);
        fclose($pipes[0]);$csv=stream_get_contents($pipes[1]);$errors=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);
        if(proc_close($process)!==0||$errors!=='')throw new RuntimeException('Export failed: '.$errors);
        $lines=explode("\n",trim(substr($csv,3)));$header=str_getcsv(array_shift($lines),',','"','');
        if(end($header)!=='timezone')throw new RuntimeException('Missing trailing timezone header');++$checks;
        if($state==='empty') {if($lines)throw new RuntimeException('Unexpected empty-report rows');++$checks;continue;}
        $row=str_getcsv($lines[0],',','"','');
        if(count($row)!==count($header)||end($row)!==$zone)throw new RuntimeException('Wrong timezone or CSV shape');++$checks;
        if($method==='exportIncidents'&&$row[1]!=="'=synthetic")throw new RuntimeException('Formula protection changed');++$checks;
    }
    $socket=stream_socket_server('tcp://127.0.0.1:0',$errno,$message);
    if(!$socket)throw new RuntimeException('Cannot reserve local test port');
    $address=stream_socket_get_name($socket,false);fclose($socket);
    $server=proc_open([PHP_BINARY,'-S',$address,__FILE__],[['pipe','r'],['file',$root.'/outputs/report-header-server.log','a'],['file',$root.'/outputs/report-header-server.log','a']],$pipes);
    if(!is_resource($server))throw new RuntimeException('Cannot start local header test');
    fclose($pipes[0]);
    try {
        foreach(['incidents','printIncidents','unitActivity','printUnitActivity'] as $action) {
            $response=false;
            for($attempt=0;$attempt<30;$attempt++) {
                $response=@file_get_contents('http://'.$address.'/?action='.$action,false,stream_context_create(['http'=>['timeout'=>1]]));
                if($response!==false)break;usleep(100000);
            }
            if($response!=='Synthetic report view')throw new RuntimeException('Local report response failed');++$checks;
            $headers=implode("\n",http_get_last_response_headers()??[]);
            if(!preg_match('/Cache-Control: private, no-store/i',$headers))throw new RuntimeException('Missing private no-store HTTP policy');++$checks;
        }
    } finally {proc_terminate($server);proc_close($server);}
    echo "$checks actual CSV serialization and local HTTP cache-policy checks passed with synthetic report sources; no hosted data used.\n";
}
