<?php
declare(strict_types=1);
namespace Modules\Hazmat;
use App\Core\{Auth,HubSearch,HttpException,ModuleRegistry,Request,View};
final class Controller
{
 public function index():void
 {
  Auth::requirePermission('hazmat.view');ModuleRegistry::requireActive('hazmat');if(!isset(ModuleRegistry::available()['hazmat']))throw new HttpException(403,'HazMat is not available in this agency workspace.');header('Cache-Control: private, no-store');
  $query=Request::input('q','');if(!is_string($query))throw new HttpException(422,'Enter a chemical name, CAS number or UN/NA number.');$query=mb_substr(trim($query),0,200);
  $number=Request::input('unna','');if(!is_string($number))throw new HttpException(422,'Enter a four-digit UN/NA number.');$number=trim($number);$reportUrl=null;
  if($number!==''){if(!preg_match('/^(?:UN|NA)?\s*([0-9]{4})$/iD',$number,$match))throw new HttpException(422,'Enter four digits, such as the UN/NA number shown on the placard.');$number=$match[1];$reportUrl='https://cameochemicals.noaa.gov/report?key=UN'.$number;}
  $results=[];if(mb_strlen($query)>=2){foreach(['erg','safety','documents'] as $type)$results+=HubSearch::search($query,0,$type);}
  $regulatoryResults=[];$regulatoryMeta=null;$regulatoryUnavailable=false;
  try{$catalog=new RegulatoryCatalog();$regulatoryMeta=$catalog->metadata();$regulatoryResults=$catalog->search($query);}catch(\Throwable $e){$regulatoryUnavailable=true;\App\Core\ErrorHandler::log($e,'hazmat-catalog');}
  $pubchemRequested=Request::input('online_lookup','')==='pubchem';$pubchemResults=[];$pubchemError='';
  if($pubchemRequested){
   if(mb_strlen($query)<2)throw new HttpException(422,'Enter at least two characters for the PubChem online lookup.');
   try{$pubchemResults=(new PubChemClient())->lookup($query);}
   catch(\RuntimeException $e){$pubchemError=$e->getMessage();}
  }
  View::renderModule('hazmat','index',compact('query','results','number','reportUrl','pubchemRequested','pubchemResults','pubchemError','regulatoryResults','regulatoryMeta','regulatoryUnavailable'));
 }

 public function epa():void
 {
  Auth::requirePermission('hazmat.view');
  ModuleRegistry::requireActive('hazmat');
  if(!isset(ModuleRegistry::available()['hazmat']))throw new HttpException(403,'HazMat is unavailable.');
  header('Cache-Control: private, no-store');
  $query=Request::input('q','');$page=Request::input('page','1');
  if(!is_string($query)||!mb_check_encoding($query,'UTF-8')||!is_scalar($page)||!preg_match('/^[1-9][0-9]{0,5}$/D',(string)$page))throw new HttpException(422,'Enter a chemical search and a valid page number.');
  $query=mb_substr(trim($query),0,200);
  if($query!==''&&mb_strlen($query)<2)throw new HttpException(422,'Enter at least two characters or clear the search to browse all EPA entries.');
  try{$catalog=new RegulatoryCatalog();$metadata=$catalog->metadata();$listing=$catalog->browse($query,(int)$page);}
  catch(\Throwable $e){\App\Core\ErrorHandler::log($e,'hazmat-catalog');throw new HttpException(503,'The local EPA reference catalog is temporarily unavailable.');}
  View::renderModule('hazmat','epa-list',compact('query','listing','metadata'));
 }

 public function regulatory():void
 {
  [$catalog,$record]=$this->reference();
  $metadata=$catalog->metadata();
  View::renderModule('hazmat','regulatory',compact('record','metadata'));
 }

 public function regulatoryPrint():void
 {
  $this->referenceOutput(false);
 }

 public function regulatoryDownload():void
 {
  $this->referenceOutput(true);
 }

 private function referenceOutput(bool $download):void
 {
  [$catalog,$record]=$this->reference();
  $metadata=$catalog->metadata();
  if($download){
   header('Content-Type: application/json; charset=utf-8');
   header('Content-Disposition: attachment; filename="hazmat-epa-'.$record['id'].'.json"');
   header('X-Content-Type-Options: nosniff');
   echo json_encode($catalog->export($record),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
   return;
  }
  View::renderModule('hazmat','regulatory',compact('record','metadata'),'print');
 }

 private function reference():array
 {
  Auth::requirePermission('hazmat.view');
  ModuleRegistry::requireActive('hazmat');
  if(!isset(ModuleRegistry::available()['hazmat']))throw new HttpException(403,'HazMat is unavailable.');
  $id=Request::input('id','');
  if(!is_string($id)||!preg_match('/^[a-f0-9]{12}-[0-9]{1,5}$/D',$id))throw new HttpException(404,'Reference row not found.');
  try{$catalog=new RegulatoryCatalog();}
  catch(\Throwable $e){
   \App\Core\ErrorHandler::log($e,'hazmat-catalog');
   throw new HttpException(503,'The local EPA reference catalog is temporarily unavailable.');
  }
  $record=$catalog->find($id);
  if(!$record)throw new HttpException(404,'This reference edition or row is unavailable.');
  header('Cache-Control: private, no-store');
  return [$catalog,$record];
 }

 public function manage():void
 {
  Auth::requirePermission('modules.manage');ModuleRegistry::requireActive('hazmat');
  if(!isset(ModuleRegistry::available()['hazmat']))throw new HttpException(403,'HazMat is unavailable.');
  header('Cache-Control: private, no-store');
  $metadata=null;$unavailable=false;try{$metadata=(new RegulatoryCatalog())->metadata();}catch(\Throwable $e){$unavailable=true;\App\Core\ErrorHandler::log($e,'hazmat-catalog');}
  View::renderModule('hazmat','manage',compact('metadata','unavailable'));
 }
}
