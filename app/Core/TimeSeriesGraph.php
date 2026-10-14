<?php
declare(strict_types=1);
namespace App\Core;
/** Shared server-rendered chart, also usable for immutable report copies. */
final class TimeSeriesGraph
{
 public static function svg(array $group,int $start,int $end,?string $timezone=null):string
 {
  $points=$group['points'];if(!$points)return '';$values=array_column($points,'value');$min=min($values);$max=max($values);$padding=max(($max-$min)*0.1,abs($max)*0.01,0.05);$low=$min-$padding;$high=$max+$padding;$range=max(1,$end-$start);
  $escape=static fn(mixed $value):string=>View::e($value);$number=static fn(float $value):string=>rtrim(rtrim(number_format($value,3,'.',''),'0'),'.');
  $title=$group['measurement'].' · '.$group['source'].' · '.$group['unit'];$svg='<svg viewBox="0 0 640 260" role="img" aria-label="'.$escape($title).'" style="width:100%;height:auto;display:block"><title>'.$escape($title).'</title><desc>'.$escape($group['description']??(count($points).' observations. Dashed lines connect manual observations and do not imply continuous measurements; USGS lines break across gaps over three hours. The vertical scale is fitted to these readings.')).'</desc>';
  for($tick=0;$tick<=4;$tick++){$y=24+$tick*45;$value=$high-($high-$low)*$tick/4;$svg.='<line x1="76" y1="'.$y.'" x2="624" y2="'.$y.'" stroke="currentColor" opacity="0.15"/><text x="68" y="'.($y+4).'" text-anchor="end" font-size="12" fill="currentColor">'.$escape($number($value)).'</text>';}
  $svg.='<line x1="76" y1="204" x2="624" y2="204" stroke="currentColor" opacity="0.5"/>';$zone=new \DateTimeZone($timezone??(string)Config::get('app.timezone','America/New_York'));
  foreach([0,0.5,1] as $tick){$label=(new \DateTimeImmutable('@'.(int)round($start+$range*$tick)))->setTimezone($zone)->format('n/j H:i');$x=76+548*$tick;$anchor=$tick===0?'start':($tick===1?'end':'middle');$svg.='<text x="'.$x.'" y="231" text-anchor="'.$anchor.'" font-size="12" fill="currentColor">'.$escape($label).'</text>';}
  $segments=[];$segment=[];$previous=null;$dots='';$color=$group['source']==='Manual'?'#a34d00':'#146cba';
  foreach($points as $point){if($point['time']<$start||$point['time']>$end)continue;$x=76+548*($point['time']-$start)/$range;$y=204-180*($point['value']-$low)/($high-$low);$coordinate=number_format($x,2,'.','').','.number_format($y,2,'.','');if(($group['source']==='USGS'||isset($group['gap_seconds']))&&$previous!==null&&$point['time']-$previous>(int)($group['gap_seconds']??10800)){$segments[]=$segment;$segment=[];}$segment[]=$coordinate;$previous=$point['time'];$dots.='<circle cx="'.number_format($x,2,'.','').'" cy="'.number_format($y,2,'.','').'" r="'.($group['source']==='Manual'?'4':'2').'" fill="'.$color.'"><title>'.$escape($point['label'].' · '.$number($point['value']).' '.$group['unit'].' · '.$point['detail']).'</title></circle>';}
  $segments[]=$segment;foreach($segments as $line)if(count($line)>1)$svg.='<polyline points="'.implode(' ',$line).'" fill="none" stroke="'.$color.'" stroke-width="2"'.($group['source']==='Manual'?' stroke-dasharray="6 4"':'').'/>';
  return $svg.$dots.'</svg>';
 }
}
