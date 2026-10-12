<?php
namespace App\Core {
 class ModuleRegistry {public static function get($id){return ['enabled'=>true,'path'=>dirname(__DIR__,2).'/modules/reports-analytics'];}}
 class ReportBranding {public static function fromData($data){return [];}}
 class AgencyPreview {public static function active(){return false;}}
 class Config {public static function get($key){return 'Operations Hub';}}
 class Url {public static function to($path){return '/EOCHUB/'.$path;}}
}
namespace {
 $root=dirname(__DIR__,2);define('ROOT_PATH',$root);require $root.'/app/Core/View.php';
 $metrics=[];foreach(['response_seconds','arrival_seconds','scene_seconds','total_seconds'] as $key)$metrics[$key]=['average'=>60,'sample'=>1,'excluded'=>0];
 $base=['filters'=>['start'=>'2026-09-08','end'=>'2026-10-07','chart_style'=>'bar'],'branding'=>null,'summary'=>['incidents'=>1,'open'=>1,'closed'=>0,'mutual_aid_assignments'=>0,'metrics'=>$metrics],'groups'=>['organization'=>['Agency <A>'=>3,'Agency B'=>1],'type'=>['EMS'=>3,'Fire'=>1],'status'=>['Open'=>4],'priority'=>['Normal'=>4]],'rows'=>[['incident_number'=>'CAD-1','name'=>'Test call','opened_at'=>'2026-10-07 13:00:00','organization_name'=>'Agency A','type_name'=>'EMS','status_name'=>'Open','response_seconds'=>60,'arrival_seconds'=>120,'total_seconds'=>null]]];
 $count=0;set_error_handler(static function($level,$message,$file,$line){throw new \ErrorException($message,0,$level,$file,$line);});
 foreach(['bar','pie','donut','table'] as $style)foreach(['populated','empty','numeric'] as $scenario){$report=$base;$report['filters']['chart_style']=$style;if($scenario==='empty'){foreach($report['groups'] as &$group)$group=[];unset($group);$report['rows']=[];}elseif($scenario==='numeric'){foreach($report['groups'] as &$group)$group=[123=>3,999=>1];unset($group);}
  ob_start();try{\App\Core\View::renderModule('reports-analytics','incident-print',compact('report'),'print');$html=ob_get_clean();}catch(\Throwable $e){while(ob_get_level())ob_end_clean();throw $e;}
  if($style==='bar'&&$scenario==='populated')file_put_contents($root.'/outputs/print-review-fixture.html',$html);
  if(!str_contains($html,'Incident Volume and Response-Time Report'))throw new \RuntimeException('Missing report heading');if($scenario==='populated'&&(!str_contains($html,'Agency &lt;A&gt;')||str_contains($html,'Test call')))throw new \RuntimeException('Missing escaped category or unexpected incident listing');if($style==='bar'&&$scenario==='populated'&&!str_contains($html,'background:#dc3545'))throw new \RuntimeException('Second category color missing');$count++;
 }
 restore_error_handler();echo "$count incident print cases passed through the real module renderer and print layout.\n";
}
