<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Auth,Request,View};
use Modules\AgencyProcedures\Procedures;
final class ReaderController
{
 public function index():void {$this->render(false);}
 public function report():void {Auth::requirePermission('procedures.print');$this->render(true);}
 private function render(bool $print):void {
  Auth::requirePermission('procedures.view');
  $input=Request::input('q','');
  $query=is_string($input)?mb_substr(trim($input),0,200):'';
  $procedures=Procedures::listing($query);
  View::renderModule('agency-procedures',$print?'report':'index',compact('procedures','query'),$print?'print':'app');
 }
}

