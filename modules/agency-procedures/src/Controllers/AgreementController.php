<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Auth,HttpException,Request,View};
use Modules\AgencyProcedures\{AgreementMetadata,Procedures};

final class AgreementController
{
 public function index():void
 {
  Auth::requirePermission('procedures.view');
  $canManage=Auth::can('procedures.manage');
  $documents=$canManage?Procedures::listing('','',0,true):Procedures::listing('','mou');
  $documents=array_values(array_filter($documents,static fn(array $row):bool=>($row['document_type']??'')==='mou'));
  $rows=[];
  foreach($documents as $document){$document['agreement']=AgreementMetadata::forRevision($document);$rows[]=$document;}
  $selected=null;$agreement=null;$id=(int)Request::input('id');
  if($id){$selected=Procedures::document($id,$canManage);if($selected['document_type']!=='mou')throw new HttpException(404,'Agreement not found.');$agreement=AgreementMetadata::forRevision($selected);}
  View::renderModule('agency-procedures','agreements',compact('rows','selected','agreement','canManage'));
 }
}
