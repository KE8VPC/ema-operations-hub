<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Audit,Auth,Csrf,Database,HttpException,Request,Session,Url,View};use Modules\AgencyProcedures\{AgreementMetadata,DocumentFiles,Procedures};
final class ReaderController
{
 public function index():void
 {
  Auth::requirePermission('procedures.view');$query=$this->input('q',200);$type=$this->input('type',60);if($type!==''&&!isset(Procedures::TYPES[$type]))throw new HttpException(422,'Select a valid document type.');$category=(int)$this->input('category',20);$documents=Procedures::listing($query,$type,$category);$categories=Procedures::categories();View::renderModule('agency-procedures','index',compact('documents','categories','query','type','category'));
 }
 public function show():void
 {
  Auth::requirePermission('procedures.view');$document=Procedures::document((int)Request::input('id'));$agreement=AgreementMetadata::forRevision($document);$pdo=Database::connection();$q=$pdo->prepare('SELECT id,original_name,mime_type,size_bytes,caption,created_at FROM document_library_files WHERE document_id=? AND (revision_number IS NULL OR revision_number<=?) ORDER BY created_at DESC');$q->execute([$document['id'],$document['revision']]);$files=$q->fetchAll();$q=$pdo->prepare('SELECT id FROM help_local_procedures WHERE parent_document_id=? ORDER BY COALESCE(document_code,\'\'),title');$q->execute([$document['id']]);$children=[];foreach($q->fetchAll(\PDO::FETCH_COLUMN) as $childId){try{$children[]=Procedures::document((int)$childId);}catch(HttpException){}}$q=$pdo->prepare('SELECT r.*,CASE WHEN r.document_id=? THEN r.related_document_id ELSE r.document_id END other_id FROM document_library_relationships r JOIN help_local_procedures source ON source.id=r.document_id WHERE ((r.document_id=? AND r.revision_number=?) OR (r.related_document_id=? AND r.revision_number=COALESCE(source.approved_revision_number,source.revision))) ORDER BY r.relationship_type,r.id');$q->execute([$document['id'],$document['id'],$document['revision'],$document['id']]);$relationships=[];foreach($q->fetchAll() as $link){try{$related=Procedures::document((int)$link['other_id']);$link['related']=$related;$link['direction']=(int)$link['document_id']===(int)$document['id']?'outgoing':'incoming';$relationships[]=$link;}catch(HttpException){}}$q=$pdo->prepare('SELECT acknowledged_at FROM document_library_acknowledgments WHERE document_id=? AND revision_number=? AND user_id=?');$q->execute([$document['id'],$document['revision'],Auth::user()['id']]);$acknowledgedAt=$q->fetchColumn()?:null;View::renderModule('agency-procedures','view',compact('document','agreement','files','children','relationships','acknowledgedAt'));
 }
 public function report():void{Auth::requirePermission('procedures.print');$id=(int)Request::input('id');$documents=$id?[Procedures::document($id)]:Procedures::listing($this->input('q',200),$this->input('type',60),(int)$this->input('category',20));$query=$this->input('q',200);View::renderModule('agency-procedures','report',compact('documents','query'),'print');}
 public function download():void
 {
  [$file]=$this->attachment();DocumentFiles::send($file);
 }
 public function preview():void
 {
  [$file,$document,$managing]=$this->attachment();if(!DocumentFiles::canPreview($file))throw new HttpException(415,'This file type is available as a download only.');$attachment=$file;View::renderModule('agency-procedures','attachment-preview',compact('attachment','document','managing'));
 }
 public function inlineFile():void
 {
  [$file]=$this->attachment();DocumentFiles::send($file,true);
 }
 private function attachment():array
 {
  Auth::requirePermission('procedures.view');$managing=(string)Request::input('manage','')==='1';
  if($managing&&!Auth::can('procedures.manage')&&!Auth::can('procedures.approve'))throw new HttpException(403,'You do not have permission to view working document attachments.');
  $q=Database::connection()->prepare('SELECT f.* FROM document_library_files f WHERE f.id=?');$q->execute([(int)Request::input('id')]);$file=$q->fetch();if(!$file)throw new HttpException(404,'Document file not found.');
  $document=Procedures::document((int)$file['document_id'],$managing);if($file['revision_number']!==null&&(int)$file['revision_number']>(int)$document['revision'])throw new HttpException(404,'Document file not found.');return [$file,$document,$managing];
 }
 public function acknowledge():void
 {
  Auth::requirePermission('procedures.view');
  Auth::requirePermission('procedures.acknowledge');
  Csrf::verify();
  $id = filter_var(Request::input('document_id'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
  if (!$id) throw new HttpException(404, 'Document not found.');
  $document = Procedures::document($id);
  $revision = filter_var(Request::input('revision'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
  if ($revision !== (int)$document['revision']) {
      throw new HttpException(409, 'The current revision changed. Reopen the document and read it before acknowledging.');
  }
  if (Request::input('read_confirmed') !== '1') {
      throw new HttpException(422, 'Confirm that you have read this revision before acknowledging.');
  }
  $insert = Database::connection()->prepare('INSERT IGNORE INTO document_library_acknowledgments
      (document_id,revision_number,user_id,acknowledged_at) VALUES(?,?,?,NOW())');
  $insert->execute([$id, $revision, Auth::user()['id']]);
  if ($insert->rowCount() === 1) {
      Audit::log('document.acknowledged', 'help_local_procedure', $id, ['revision'=>$revision]);
  }
  Session::flash('success', 'Document revision acknowledged.');
  Url::redirect('procedures/view?id='.$id);
 }
 private function input(string $key,int $limit):string{$value=Request::input($key,'');return is_string($value)?mb_substr(trim($value),0,$limit):'';}
}
