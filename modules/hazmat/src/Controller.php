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
  $pubchemRequested=Request::input('online_lookup','')==='pubchem';$pubchemResults=[];$pubchemError='';
  if($pubchemRequested){
   if(mb_strlen($query)<2)throw new HttpException(422,'Enter at least two characters for the PubChem online lookup.');
   try{$pubchemResults=(new PubChemClient())->lookup($query);}
   catch(\RuntimeException $e){$pubchemError=$e->getMessage();}
  }
  View::renderModule('hazmat','index',compact('query','results','number','reportUrl','pubchemRequested','pubchemResults','pubchemError'));
 }
}
