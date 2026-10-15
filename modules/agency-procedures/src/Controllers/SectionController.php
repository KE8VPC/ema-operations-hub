<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Auth,HttpException,Request,View};
use Modules\AgencyProcedures\Procedures;
final class SectionController
{
 public function forms():void{$this->show('Forms and templates','forms',['form']);}
 public function plans():void{$this->show('Plans','plans',['plan']);}
 public function policies():void{$this->show('Policies and procedures','policies-procedures',['policy','procedure']);}
 public function checklists():void{$this->show('Checklists','checklists',['checklist']);}
 private function show(string $title,string $section,array $types):void
 {
  Auth::requirePermission('procedures.view');header('Cache-Control: private, no-store');$query=Request::input('q','');$page=Request::input('page','1');
  if(!is_string($query)||!is_scalar($page)||!ctype_digit((string)$page))throw new HttpException(422,'Enter valid search and page values.');
  $query=mb_substr(trim($query),0,200);$canManage=Auth::can('procedures.manage');$listing=Procedures::sectionPage($types,$query,max(1,(int)$page),$canManage);
  View::renderModule('agency-procedures','section',compact('title','section','types','query','listing','canManage'));
 }
}
