<?php
declare(strict_types=1);
namespace App\Core {
 final class Config {public static function get(string $key,mixed $default=null):mixed{return $key==='app.timezone'?'America/New_York':$default;}}
 final class View {public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
}
namespace {
 require __DIR__.'/../../modules/river-gauges/src/Measurements.php';
 require __DIR__.'/../../app/Core/TimeSeriesGraph.php';
 require __DIR__.'/../../modules/river-gauges/src/ReadingGraph.php';
 use Modules\RiverGauges\ReadingGraph;
 $count=0;$check=static function(bool $ok)use(&$count):void{if(!$ok)throw new RuntimeException('Check '.($count+1).' failed');$count++;};
 $row=['parameter_code'=>'00065','source'=>'USGS','unit'=>'ft','series_id'=>'sensor-a','value_text'=>'2.5','observed_at'=>'2026-10-09 08:00:00','quality'=>'Provisional'];
 $rows=[$row,array_replace($row,['value_text'=>'2.7','observed_at'=>'2026-10-09 09:00:00']),array_replace($row,['value_text'=>'2.3','observed_at'=>'2026-10-09 14:00:00']),array_replace($row,['series_id'=>'sensor-b']),array_replace($row,['source'=>'Manual','series_id'=>'report-1','observer_name'=>'A <script>']),array_replace($row,['source'=>'Manual','series_id'=>'report-2','value_text'=>'0','observer_name'=>'B']),array_replace($row,['unit'=>'m']),array_replace($row,['parameter_code'=>'00060','unit'=>'ft3/s']),array_replace($row,['value_text'=>null])];
 $groups=ReadingGraph::groups($rows);$check(count($groups)===5);$manual=array_values(array_filter($groups,static fn($g)=>$g['source']==='Manual'))[0];$check(count($manual['points'])===2);$check(in_array(0.0,array_column($manual['points'],'value'),true));
 $zone=new DateTimeZone('America/New_York');$start=(new DateTimeImmutable('2026-10-09 00:00:00',$zone))->getTimestamp();$end=$start+86400;$svg=ReadingGraph::svg($groups[0],$start,$end);$check(substr_count($svg,'<polyline')===1);$check(substr_count($svg,'<circle')===3);$check(str_contains($svg,'Provisional'));$check(str_contains($svg,'10/9 08:00')===false);
 $svg=ReadingGraph::svg($manual,$start,$end);$check(str_contains($svg,'<polyline')&&str_contains($svg,'stroke-dasharray'));$check(str_contains($svg,'&lt;script&gt;'));$check(!str_contains($svg,'NaN')&&!str_contains($svg,'INF'));
 $svg=ReadingGraph::svg($groups[1],$start,$end);$check(!str_contains($svg,'NaN')&&!str_contains($svg,'INF'));$check(str_contains($svg,'role="img"'));
 $single=$manual;$single['points']=array_slice($manual['points'],0,1);$check(!str_contains(ReadingGraph::svg($single,$start,$end),'<polyline'));
 $document=new DOMDocument();$check($document->loadXML($svg));
 if(isset($argv[1])){$html='<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>River graph preview</title><style>body{font:16px system-ui;margin:20px;color:#222}figure{max-width:650px;margin:0 0 20px;border:1px solid #ccc;padding:12px}</style><h1>River graph preview</h1>';foreach($groups as $group)$html.='<figure><figcaption>'.App\Core\View::e($group['measurement'].' · '.$group['source'].' · '.$group['unit']).'</figcaption>'.ReadingGraph::svg($group,$start,$end).'</figure>';file_put_contents($argv[1],$html);}
 echo "$count graph grouping, gaps, missing/zero values, escaping and SVG checks passed.\n";
}
