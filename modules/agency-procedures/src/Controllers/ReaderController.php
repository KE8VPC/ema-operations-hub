<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Auth,Database,HttpException,Request,View};use Modules\AgencyProcedures\{DocumentFiles,Procedures};
final class ReaderController
{
 public function index():void
 {
  Auth::requirePermission('procedures.view');$query=$this->input('q',200);$type=$this->input('type',60);if($type!==''&&!isset(Procedures::TYPES[$type]))throw new HttpException(422,'Select a valid document type.');$category=(int)$this->input('category',20);$documents=Procedures::listing($query,$type,$category);$categories=Procedures::categories();View::renderModule('agency-procedures','index',compact('documents','categories','query','type','category'));
 }
 public function show():void
 {
  Auth::requirePermission('procedures.view');$document=Procedures::document((int)Request::input('id'));$pdo=Database::connection();$q=$pdo->prepare('SELECT id,original_name,mime_type,size_bytes,caption,created_at FROM document_library_files WHERE document_id=? ORDER BY created_at DESC');$q->execute([$document['id']]);$files=$q->fetchAll();$q=$pdo->prepare("SELECT id,title,document_code FROM help_local_procedures WHERE parent_document_id=? AND status IN ('published','approved') ORDER BY COALESCE(document_code,''),title");$q->execute([$document['id']]);$children=$q->fetchAll();View::renderModule('agency-procedures','view',compact('document','files','children'));
 }
 public function report():void{Auth::requirePermission('procedures.print');$id=(int)Request::input('id');$documents=$id?[Procedures::document($id)]:Procedures::listing($this->input('q',200),$this->input('type',60),(int)$this->input('category',20));$query=$this->input('q',200);View::renderModule('agency-procedures','report',compact('documents','query'),'print');}
 public function download():void
 {
  Auth::requirePermission('procedures.view');$id=(int)Request::input('id');$q=Database::connection()->prepare('SELECT f.*,p.status,p.visibility FROM document_library_files f JOIN help_local_procedures p ON p.id=f.document_id WHERE f.id=?');$q->execute([$id]);$file=$q->fetch();if(!$file)throw new HttpException(404,'Document file not found.');Procedures::document((int)$file['document_id']);DocumentFiles::send($file);
 }
 private function input(string $key,int $limit):string{$value=Request::input($key,'');return is_string($value)?mb_substr(trim($value),0,$limit):'';}
}
