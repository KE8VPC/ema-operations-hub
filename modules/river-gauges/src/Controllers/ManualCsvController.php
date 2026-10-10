<?php
declare(strict_types=1);
namespace Modules\RiverGauges\Controllers;
use App\Core\{AgencyScope,Audit,Auth,Csrf,Database,HttpException,Request,Session,Url,View,ModuleRegistry};
use Modules\RiverGauges\ManualCsv;
final class ManualCsvController
{
 private function station():array
 {
  ModuleRegistry::requireActive('river-gauges');Auth::requirePermission('river_gauges.manage');$q=Database::connection()->prepare('SELECT * FROM river_gauge_stations WHERE id=?');$q->execute([(int)Request::input('station_id')]);$s=$q->fetch();if(!$s||!AgencyScope::ownsOrganization((int)$s['organization_id'],'update'))throw new HttpException(404,'Gauge not found.');if($s['usgs_id'])throw new HttpException(422,'Add a local gauge to import historical manual records. USGS gauges use provider observations only.');return $s;
 }
 public function index():void{$station=$this->station();View::renderModule('river-gauges','csv-import',['station'=>$station,'step'=>'upload']);}
 private function pending(array $station):array
 {
  $pending=Session::get('river_manual_csv');$token=Request::input('token','');if(!is_array($pending)||!is_string($token)||!hash_equals($pending['token'],$token)||$pending['user']!==(int)Auth::user()['id']||$pending['station']!==(int)$station['id']||$pending['expires']<time())throw new HttpException(422,'This CSV preview expired or belongs to another gauge. Upload it again.');return $pending;
 }
 public function upload():void
 {
  $station=$this->station();Csrf::verify();$file=$_FILES['csv']??null;
  if(!is_array($file)||($file['error']??1)!==UPLOAD_ERR_OK||!is_string($file['tmp_name']??null)||!is_uploaded_file($file['tmp_name'])||strtolower(pathinfo((string)($file['name']??''),PATHINFO_EXTENSION))!=='csv'||($file['size']??0)>2097152)throw new HttpException(422,'Upload a CSV file up to 2 MiB.');
  $raw=file_get_contents($file['tmp_name']);if($raw===false)throw new HttpException(503,'The uploaded CSV could not be read. Try again.');$separator=match(Request::input('separator')){'comma'=>',','semicolon'=>';','tab'=>"\t",default=>''};$encoding=Request::input('encoding');if(!is_string($encoding))throw new HttpException(422,'Choose a file encoding.');$csv=ManualCsv::read($raw,$separator,Request::input('header')==='1',$encoding);
  $pending=['token'=>bin2hex(random_bytes(24)),'user'=>(int)Auth::user()['id'],'station'=>(int)$station['id'],'expires'=>time()+1200,'csv'=>$csv,'name'=>mb_substr(basename((string)$file['name']),0,190)];Session::put('river_manual_csv',$pending);View::renderModule('river-gauges','csv-import',['station'=>$station,'step'=>'map','pending'=>$pending,'map'=>[]]);
 }
 public function preview():void
 {
  $station=$this->station();Csrf::verify();$pending=$this->pending($station);$map=ManualCsv::mapping(Request::post(),$pending['csv']['width']);$review=ManualCsv::preview($pending['csv'],$map);$pending['map']=$map;$pending['ready']=$review['error_count']===0;Session::put('river_manual_csv',$pending);View::renderModule('river-gauges','csv-import',compact('station','pending','map','review')+['step'=>'review']);
 }
 public function commit():void
 {
  $station=$this->station();Csrf::verify();$pending=$this->pending($station);if(empty($pending['ready'])||empty($pending['map']))throw new HttpException(422,'Review the mapped data before importing it.');$review=ManualCsv::preview($pending['csv'],$pending['map']);if($review['error_count'])throw new HttpException(422,'The CSV contains invalid readings. Review its mappings again.');
  $counts=ManualCsv::save((int)$station['id'],$review['rows'],(int)Auth::user()['id']);Session::forget('river_manual_csv');Audit::log('river_gauge.historical_csv_import','river_gauge',(int)$station['id'],['filename'=>$pending['name'],...$counts]);Session::flash('success','Historical CSV imported: '.$counts['imported'].' readings added; '.$counts['duplicates'].' duplicates skipped. No alert emails or incidents were generated.');Url::redirect('river-gauges/view?station_id='.(int)$station['id']);
 }
}
