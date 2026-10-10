<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{AgencyScope,Auth,Config,Database,HttpException,ModuleRegistry};

final class ManualCsv
{
 public const FORMATS=['Y-m-d H:i:s'=>'2026-10-09 14:30:00','Y-m-d H:i'=>'2026-10-09 14:30','Y-m-d\TH:i:s'=>'2026-10-09T14:30:00','Y-m-d\TH:i'=>'2026-10-09T14:30','m/d/Y H:i:s'=>'10/09/2026 14:30:00','m/d/Y H:i'=>'10/09/2026 14:30','m/d/Y g:i A'=>'10/09/2026 2:30 PM','d/m/Y H:i:s'=>'09/10/2026 14:30:00','d/m/Y H:i'=>'09/10/2026 14:30'];
 public const DATES=['Y-m-d'=>'2026-10-09','m/d/Y'=>'10/09/2026','n/j/Y'=>'10/9/2026','d/m/Y'=>'09/10/2026'];
 public const TIMES=['H:i:s'=>'14:30:00','H:i'=>'14:30','g:i A'=>'2:30 PM','g:i:s A'=>'2:30:00 PM'];
 public static function read(string $raw,string $separator,bool $header,string $encoding):array
 {
  if($raw===''||strlen($raw)>2097152)throw new HttpException(422,'Choose a nonempty CSV file up to 2 MiB.');
  if(!in_array($encoding,['UTF-8','Windows-1252'],true)||!in_array($separator,[',',';',"\t"],true))throw new HttpException(422,'Choose the file encoding and separator.');
  if($encoding==='Windows-1252')$raw=mb_convert_encoding($raw,'UTF-8','Windows-1252');
  if(!mb_check_encoding($raw,'UTF-8')||str_contains($raw,"\0"))throw new HttpException(422,'The CSV must contain readable text. Check its encoding or save it as UTF-8 CSV.');
  $raw=preg_replace('/^\xEF\xBB\xBF/','',$raw);$stream=fopen('php://temp','w+');fwrite($stream,$raw);rewind($stream);$rows=[];$headers=null;$width=0;$record=0;
  try{
   while(($row=fgetcsv($stream,null,$separator,'"',''))!==false){$record++;if(count($row)===1&&trim((string)$row[0])==='')continue;
    if(!$width){$width=count($row);if($width>30)throw new HttpException(422,'The CSV has more than 30 columns. Keep only the columns needed for this import.');if($header){$headers=$row;continue;}}
    if(count($row)!==$width)throw new HttpException(422,'CSV record '.$record.' has a different number of columns. Check the separator and quoted fields.');
    foreach($row as &$cell){$cell=(string)$cell;if(mb_strlen($cell)>4000)throw new HttpException(422,'CSV record '.$record.' contains a field longer than 4,000 characters.');}unset($cell);
    $rows[]=['record'=>$record,'cells'=>$row];if(count($rows)>5000)throw new HttpException(422,'Import up to 5,000 readings at a time. Split this CSV into smaller files.');
   }
  }finally{fclose($stream);}
  if(!$rows)throw new HttpException(422,'This CSV has no data rows.');
  return ['headers'=>$headers??array_fill(0,$width,''),'rows'=>$rows,'width'=>$width];
 }
 public static function mapping(array $input,int $width):array
 {
  $map=[];
  foreach(['date','time','value','inches','unit','observer','notes'] as $key){$raw=$input['column_'.$key]??'';if(!is_string($raw)||($raw!==''&&(!ctype_digit($raw)||(int)$raw>=$width)))throw new HttpException(422,'Choose valid CSV columns.');$map[$key]=$raw===''?null:(int)$raw;}
  if($map['date']===null||$map['value']===null)throw new HttpException(422,'Select the observation date/time and reading value columns.');
  foreach(['mode','format','date_format','time_format','fixed_time','fixed_unit','fixed_observer'] as $key){if(!is_string($input[$key]??''))throw new HttpException(422,'Choose valid import settings.');$map[$key]=trim($input[$key]??'');}
  if(!in_array($map['mode'],['combined','separate'],true))throw new HttpException(422,'Choose whether date and time are in one column or separate columns.');
  if($map['mode']==='combined'){if(!isset(self::FORMATS[$map['format']]))throw new HttpException(422,'Choose the exact date/time format.');if($map['time']!==null)throw new HttpException(422,'Leave the separate time column blank for a combined date/time.');}
  else{if(!isset(self::DATES[$map['date_format']],self::TIMES[$map['time_format']]))throw new HttpException(422,'Choose the date and time formats.');if($map['time']===null&&$map['fixed_time']==='')throw new HttpException(422,'Select a time column or enter a fixed observation time.');}
  if($map['unit']===null&&!in_array($map['fixed_unit'],['ft','m','in'],true))throw new HttpException(422,'Select a unit column or choose a fixed unit.');
  if($map['observer']===null&&($map['fixed_observer']===''||mb_strlen($map['fixed_observer'])>190))throw new HttpException(422,'Select an observer column or enter an observer/source name.');
  return $map;
 }
 public static function preview(array $csv,array $map):array
 {
  $result=['rows'=>[],'errors'=>[],'error_count'=>0];$seen=[];$zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));
  foreach($csv['rows'] as $record){$cells=$record['cells'];$get=static fn(string $key):string=>$map[$key]===null?'':trim($cells[$map[$key]]);
   try{
    $text=$get('date');$format=$map['format'];if($map['mode']==='separate'){$text.=' '.($map['time']===null?$map['fixed_time']:$get('time'));$format=$map['date_format'].' '.$map['time_format'];}
    $date=\DateTimeImmutable::createFromFormat('!'.$format,$text,$zone);$errors=\DateTimeImmutable::getLastErrors();
    if(!$date||($errors&&($errors['warning_count']||$errors['error_count']))||$date->format($format)!==$text||$date->getTimestamp()>time())throw new HttpException(422,'Date/time does not match the selected format or is in the future.');
    $unit=$map['unit']===null?$map['fixed_unit']:strtolower($get('unit'));$unit=match($unit){'feet','foot'=>'ft','meters','metres','meter','metre'=>'m','inches','inch'=>'in',default=>$unit};
    $value=ManualReading::value($get('value'),$unit,$get('inches'));$observer=$map['observer']===null?$map['fixed_observer']:$get('observer');
    if($observer===''||mb_strlen($observer)>190)throw new HttpException(422,'Observer/source name is blank or longer than 190 characters.');
    $row=['record'=>$record['record'],'observed_at'=>$date->format('Y-m-d H:i:s'),'value'=>$value,'unit'=>$unit,'observer'=>$observer,'notes'=>$get('notes')];$key=$row['observed_at'].'|'.$unit;
    if(isset($seen[$key])&&(float)$seen[$key]!== (float)$value)throw new HttpException(422,'This file has conflicting values for the same time and unit.');$seen[$key]=$value;$result['rows'][]=$row;
   }catch(HttpException $e){$result['error_count']++;if(count($result['errors'])<20)$result['errors'][]='Record '.$record['record'].': '.$e->getMessage();}
  }
  return $result;
 }
 public static function save(int $stationId,array $rows,int $user):array
 {
  ModuleRegistry::requireActive('river-gauges');Auth::requirePermission('river_gauges.manage');if((int)(Auth::user()['id']??0)!==$user)throw new HttpException(403,'The import must use the signed-in account.');$pdo=Database::connection();$pdo->beginTransaction();$counts=['imported'=>0,'duplicates'=>0];
  try{
   $q=$pdo->prepare('SELECT * FROM river_gauge_stations WHERE id=? FOR UPDATE');$q->execute([$stationId]);$station=$q->fetch();if(!$station||!AgencyScope::ownsOrganization((int)$station['organization_id'],'update'))throw new HttpException(404,'Gauge not found.');if($station['usgs_id'])throw new HttpException(422,'Historical manual CSV imports require a local gauge, separate from USGS.');
   $find=$pdo->prepare("SELECT value_text FROM river_gauge_readings WHERE station_id=? AND source='Manual' AND parameter_code='00065' AND observed_at=? AND unit=?");
   $insert=$pdo->prepare("INSERT INTO river_gauge_readings(station_id,source,parameter_code,series_id,value_text,unit,observed_at,fetched_at,quality,observer_name,entered_by,notes) VALUES(?,'Manual','00065',?,?,?,?,NOW(),'Historical CSV import',?,?,?)");
   foreach($rows as $row){$find->execute([$stationId,$row['observed_at'],$row['unit']]);$existing=$find->fetchAll(\PDO::FETCH_COLUMN);
    if($existing){foreach($existing as $value)if((float)$value!==(float)$row['value'])throw new HttpException(422,'Record '.$row['record'].' conflicts with an existing manual reading at '.$row['observed_at'].'. No rows were imported.');$counts['duplicates']++;continue;}
    $series='csv-'.hash('sha256',$stationId.'|'.$row['observed_at'].'|'.$row['unit']);$insert->execute([$stationId,$series,$row['value'],$row['unit'],$row['observed_at'],$row['observer'],$user,$row['notes']]);$counts['imported']++;
   }
   $pdo->commit();return $counts; // Deliberately no alert-action call for historical data.
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 }
}
