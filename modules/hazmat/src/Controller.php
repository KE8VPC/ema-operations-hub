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
  $results=[];if(mb_strlen($query)>=2){foreach(['erg','safety','documents'] as $type)$results+=HubSearch::search($query,0,$type);}
  View::renderModule('hazmat','index',compact('query','results'));
 }
}
