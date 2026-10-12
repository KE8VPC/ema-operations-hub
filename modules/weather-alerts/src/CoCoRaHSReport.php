<?php
declare(strict_types=1);
namespace Modules\WeatherAlerts;
use App\Core\{Database,HttpException,View};
final class CoCoRaHSReport
{
 public static function load(string $number,int $days=30,string $date=''):array
 {
  [$state,$counties]=CoCoRaHSImporter::regions();$q=Database::connection()->prepare('SELECT * FROM cocorahs_stations WHERE station_number=? AND state_code=? AND is_monitored=1');$q->execute([$number,$state]);$station=$q->fetch();
  if(!$station||!in_array($station['county_code'],$counties,true))throw new HttpException(404,'Monitored station not found.');
  if(!in_array($days,[7,30,90],true))throw new HttpException(422,'Choose 7, 30 or 90 days.');
  $end=new \DateTimeImmutable('tomorrow');$start=$end->modify('-'.$days.' days');
  if($date!==''){$start=\DateTimeImmutable::createFromFormat('!Y-m-d',$date);if(!$start||$start->format('Y-m-d')!==$date||$start>new \DateTimeImmutable('today'))throw new HttpException(422,'Choose a valid start date that is not in the future.');$candidate=$start->modify('+'.$days.' days');if($candidate<$end)$end=$candidate;}
  $utc=new \DateTimeZone('UTC');$q=Database::connection()->prepare('SELECT * FROM cocorahs_observations WHERE station_number=? AND observed_at_utc>=? AND observed_at_utc<? ORDER BY observed_at_utc DESC LIMIT 1000');$q->execute([$number,$start->setTimezone($utc)->format('Y-m-d H:i:s'),$end->setTimezone($utc)->format('Y-m-d H:i:s')]);$rows=$q->fetchAll();foreach($rows as &$row)$row['payload']=json_decode($row['payload_json'],true,32,JSON_THROW_ON_ERROR);unset($row);
  return ['station'=>$station,'rows'=>$rows,'start'=>$start->format('Y-m-d'),'end'=>$end->modify('-1 second')->format('Y-m-d'),'days'=>$days,'date'=>$date,'timezone'=>date_default_timezone_get(),'graph_svg'=>self::graph($rows)];
 }
 public static function value(array $row,string $field):string{$v=$row['payload'][$field]??'NA';return in_array(strtoupper($v),['','NA'],true)?'Not reported':(in_array(strtoupper($v),['T','TRACE'],true)?'Trace':$v);}
 public static function graph(array $rows):string
 {
  if(!$rows)return '<p>No saved reports in this period.</p>';
  $sorted=array_reverse($rows);$maximum=0.0;foreach($sorted as $r){$v=$r['payload']['TotalPrecipAmt']??'NA';if(is_numeric($v)&&is_finite((float)$v)&&(float)$v>=0)$maximum=max($maximum,(float)$v);}$scale=$maximum>0?$maximum*1.1:1;$n=count($sorted);$slot=548/$n;$bar=max(.5,min(28,$slot*.7));
  $svg='<svg viewBox="0 0 640 280" role="img" aria-label="Saved daily precipitation observations" style="width:100%;height:auto"><title>Saved daily precipitation observations</title><desc>Bars show reported numeric precipitation in provider units. T marks trace and X marks missing readings. No value is assumed for dates without a report.</desc>';
  for($i=0;$i<=4;$i++){$y=24+45*$i;$label=rtrim(rtrim(number_format($scale*(4-$i)/4,3,'.',''),'0'),'.');$svg.='<line x1="72" y1="'.$y.'" x2="620" y2="'.$y.'" stroke="currentColor" opacity=".15"/><text x="65" y="'.($y+4).'" text-anchor="end" font-size="12" fill="currentColor">'.$label.'</text>';}
  foreach($sorted as $i=>$r){$x=72+$slot*($i+.5);$v=$r['payload']['TotalPrecipAmt']??'NA';$title=View::e($r['observed_at'].' · '.self::value($r,'TotalPrecipAmt').' provider units');$position=number_format($x,2,'.','');
   if(is_numeric($v)&&is_finite((float)$v)&&(float)$v>=0){$height=max(1,180*(float)$v/$scale);$svg.='<rect x="'.number_format($x-$bar/2,2,'.','').'" y="'.number_format(204-$height,2,'.','').'" width="'.$bar.'" height="'.number_format($height,2,'.','').'" fill="#146cba"><title>'.$title.'</title></rect>';}
   else{$mark=in_array(strtoupper($v),['T','TRACE'],true)?'T':'X';$svg.='<text x="'.$position.'" y="200" text-anchor="middle" font-size="12" fill="currentColor"><title>'.$title.'</title>'.$mark.'</text>';}
   if($i===0||$i===$n-1||$i===(int)floor($n/2))$svg.='<text x="'.$position.'" y="232" text-anchor="middle" font-size="11" fill="currentColor">'.View::e(substr($r['observed_at'],5,5)).'</text>';
  }return $svg.'<text x="320" y="263" text-anchor="middle" font-size="12" fill="currentColor">Observation date · provider units</text></svg>';
 }
}
