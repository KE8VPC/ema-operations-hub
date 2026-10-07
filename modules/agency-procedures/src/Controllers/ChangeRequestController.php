<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Auth,Csrf,Database,HttpException,Request,Session,Url,View};
use Modules\AgencyProcedures\{DocumentChangePolicy,Procedures};
final class ChangeRequestController
{
 private function authorize():void{Auth::requirePermission('procedures.view');if(!Auth::can('procedures.manage')&&!Auth::can('procedures.approve'))throw new HttpException(403,'Document management or approval permission is required.');}
 private function text(string $key):string{$v=Request::input($key,'');if(!is_string($v))throw new HttpException(422,'Invalid form value.');return trim($v);}
 public function index():void{$this->authorize();$requests=DocumentChangePolicy::requests();$ready=DocumentChangePolicy::ready();View::renderModule('agency-procedures','change-requests',compact('requests','ready'));}
 public function create():void{$this->authorize();Csrf::verify();$document=Procedures::document((int)$this->text('document_id'),true);DocumentChangePolicy::create($document,$this->text('request_type'),$this->text('reason'),(int)$this->text('reviewer_organization_id')?:null);Session::flash('success','Change request queued. The approved document remains available until a reviewer decides.');Url::redirect('procedures/change-requests');}
 public function decide():void{$this->authorize();Csrf::verify();DocumentChangePolicy::decide((int)$this->text('id'),$this->text('decision'),$this->text('review_note'));Session::flash('success','Review decision saved. An authorized revision still needs final approval after editing.');Url::redirect('procedures/change-requests');}
 public function cancel():void{$this->authorize();Csrf::verify();DocumentChangePolicy::cancel((int)$this->text('id'));Session::flash('success','Pending request cancelled.');Url::redirect('procedures/change-requests');}
}
