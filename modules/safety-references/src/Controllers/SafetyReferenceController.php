<?php
declare(strict_types=1);
namespace Modules\SafetyReferences\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\ErrorHandler;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;
use Modules\SafetyReferences\NioshOfficialImporter;

final class SafetyReferenceController
{
    private const STATUSES=['current','supported_legacy','superseded','withdrawn','verification_needed'];

    public function index():void
    {
        $pdo=Database::connection();
        $q=trim((string)Request::input('q'));
        $edition=trim((string)Request::input('edition'));
        $status=trim((string)Request::input('status'));
        $sql="SELECT r.id,r.title,r.edition,r.method_number,r.cas_number,r.analytes,r.source_status,c.name catalog_name FROM safety_references r JOIN safety_reference_catalogs c ON c.id=r.catalog_id WHERE r.is_enabled=1 AND c.is_enabled=1";
        $args=[];
        if($q!==''){$sql.=" AND (r.title LIKE ? OR r.method_number LIKE ? OR r.cas_number LIKE ? OR r.analytes LIKE ? OR r.technique LIKE ? OR r.sampling_medium LIKE ? OR r.keywords LIKE ?)";$term='%'.$q.'%';$args=array_fill(0,7,$term);}
        if($edition!==''){$sql.=' AND r.edition=?';$args[]=$edition;}
        if(in_array($status,self::STATUSES,true)){$sql.=' AND r.source_status=?';$args[]=$status;}
        $sql.=' ORDER BY c.name,r.method_number,r.title LIMIT 250';
        $stmt=$pdo->prepare($sql);$stmt->execute($args);$references=$stmt->fetchAll();
        $editions=$pdo->query("SELECT DISTINCT edition FROM safety_references WHERE is_enabled=1 AND edition IS NOT NULL AND edition<>'' ORDER BY edition")->fetchAll(\PDO::FETCH_COLUMN);
        View::renderModule('safety-references','index',compact('references','q','edition','status','editions'));
    }

    public function show():void
    {
        $id=(int)Request::input('id');$pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT r.*,c.name catalog_name,c.publisher,c.official_url catalog_url,u.name verifier_name FROM safety_references r JOIN safety_reference_catalogs c ON c.id=r.catalog_id LEFT JOIN users u ON u.id=r.last_verified_by WHERE r.id=? AND r.is_enabled=1 AND c.is_enabled=1');
        $stmt->execute([$id]);$reference=$stmt->fetch();if(!$reference)throw new HttpException(404,'Safety reference not found.');
        $stmt=$pdo->prepare('SELECT v.*,u.name verifier_name FROM safety_reference_verifications v JOIN users u ON u.id=v.verified_by WHERE v.safety_reference_id=? ORDER BY v.verified_at DESC LIMIT 20');$stmt->execute([$id]);$verifications=$stmt->fetchAll();
        [$scope,$args]=AgencyScope::incidentSql('i');
        $stmt=$pdo->prepare("SELECT i.id,i.organization_id,i.is_restricted,i.incident_number,i.name,sri.link_note,sri.linked_at FROM safety_reference_incidents sri JOIN incidents i ON i.id=sri.incident_id WHERE sri.safety_reference_id=? AND $scope ORDER BY sri.linked_at DESC");$stmt->execute([$id,...$args]);$linkedIncidents=array_values(array_filter($stmt->fetchAll(),fn(array $incident):bool=>!$incident['is_restricted']||AgencyScope::canViewRestricted((int)$incident['organization_id'])));
        $availableIncidents=[];if(Auth::can('safety_references.link')){$stmt=$pdo->prepare("SELECT i.id,i.organization_id,i.is_restricted,i.incident_number,i.name FROM incidents i WHERE $scope ORDER BY i.opened_at DESC LIMIT 100");$stmt->execute($args);$availableIncidents=array_values(array_filter($stmt->fetchAll(),fn(array $incident):bool=>(!$incident['is_restricted']||AgencyScope::canViewRestricted((int)$incident['organization_id']))&&AgencyScope::incidentCan((int)$incident['id'],'collaborate')));}
        View::renderModule('safety-references','show',compact('reference','verifications','linkedIncidents','availableIncidents'));
    }

    public function manage():void
    {
        $stmt=Database::connection()->query('SELECT r.*,c.name catalog_name,u.name verifier_name FROM safety_references r JOIN safety_reference_catalogs c ON c.id=r.catalog_id LEFT JOIN users u ON u.id=r.last_verified_by ORDER BY r.updated_at DESC LIMIT 500');$references=$stmt->fetchAll();
        View::renderModule('safety-references','manage',compact('references'));
    }

    public function form():void
    {
        $id=(int)Request::input('id');$pdo=Database::connection();$reference=null;
        if($id){$stmt=$pdo->prepare('SELECT * FROM safety_references WHERE id=?');$stmt->execute([$id]);$reference=$stmt->fetch();if(!$reference)throw new HttpException(404,'Safety reference not found.');}
        $catalogs=$pdo->query('SELECT * FROM safety_reference_catalogs WHERE is_enabled=1 ORDER BY name')->fetchAll();
        View::renderModule('safety-references','form',compact('reference','catalogs'));
    }

    public function save():void
    {
        Csrf::verify();$pdo=Database::connection();$id=(int)Request::input('id');$userId=(int)Auth::user()['id'];
        $catalogId=(int)Request::input('catalog_id');$key=$this->text('reference_key',150,true);if(!preg_match('/^[a-z0-9][a-z0-9._-]{1,149}$/',$key))throw new HttpException(422,'Reference key must use 2–150 lowercase letters, numbers, periods, underscores, or hyphens.');$title=$this->text('title',500,true);$url=$this->url('official_url');
        $fields=['edition'=>$this->text('edition',100),'revision_label'=>$this->text('revision_label',150),'method_number'=>$this->text('method_number',50),'cas_number'=>$this->text('cas_number',50),'analytes'=>$this->text('analytes',5000),'sampling_medium'=>$this->text('sampling_medium',255),'technique'=>$this->text('technique',255),'keywords'=>$this->text('keywords',5000),'summary'=>$this->text('summary',10000)];
        $published=$this->date('published_on');$check=$pdo->prepare('SELECT COUNT(*) FROM safety_reference_catalogs WHERE id=? AND is_enabled=1');$check->execute([$catalogId]);if(!(int)$check->fetchColumn())throw new HttpException(422,'Select an enabled reference catalog.');
        $values=[$catalogId,$key,$title,$fields['edition'],$fields['revision_label'],$fields['method_number'],$fields['cas_number'],$fields['analytes'],$fields['sampling_medium'],$fields['technique'],$fields['keywords'],$fields['summary'],$url,$published];
        try{if($id){$stmt=$pdo->prepare('UPDATE safety_references SET catalog_id=?,reference_key=?,title=?,edition=?,revision_label=?,method_number=?,cas_number=?,analytes=?,sampling_medium=?,technique=?,keywords=?,summary=?,official_url=?,published_on=?,updated_by=?,updated_at=NOW() WHERE id=?');$stmt->execute([...$values,$userId,$id]);}else{$stmt=$pdo->prepare("INSERT INTO safety_references(catalog_id,reference_key,title,edition,revision_label,method_number,cas_number,analytes,sampling_medium,technique,keywords,summary,official_url,published_on,source_status,is_enabled,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,'verification_needed',1,?,?,NOW(),NOW())");$stmt->execute([...$values,$userId,$userId]);$id=(int)$pdo->lastInsertId();}}catch(\PDOException $e){if((string)$e->getCode()==='23000')throw new HttpException(422,'That reference key is already used in this catalog.');throw $e;}
        Audit::log('safety_reference.saved','safety_reference',$id,['reference_key'=>$key]);Session::flash('success','Safety reference saved. Verify it against the authoritative source before operational use.');Url::redirect('admin/safety-references/form?id='.$id);
    }

    public function status():void
    {
        Csrf::verify();$id=(int)Request::input('id');$enabled=Request::input('enabled')==='1';
        $stmt=Database::connection()->prepare('UPDATE safety_references SET is_enabled=?,updated_by=?,updated_at=NOW() WHERE id=?');$stmt->execute([$enabled?1:0,(int)Auth::user()['id'],$id]);if(!$stmt->rowCount())throw new HttpException(404,'Safety reference not found.');
        Audit::log($enabled?'safety_reference.activated':'safety_reference.deactivated','safety_reference',$id);Session::flash('success',$enabled?'Safety reference activated.':'Safety reference deactivated; existing audit and incident links were retained.');Url::redirect('admin/safety-references');
    }

    public function verify():void
    {
        Csrf::verify();$id=(int)Request::input('id');$status=(string)Request::input('source_status');$notes=$this->text('verification_notes',5000,true);$url=$this->url('official_url');if(!in_array($status,self::STATUSES,true))throw new HttpException(422,'Select a valid source status.');
        $pdo=Database::connection();$userId=(int)Auth::user()['id'];$pdo->beginTransaction();try{$stmt=$pdo->prepare('UPDATE safety_references SET source_status=?,official_url=?,last_verified_at=NOW(),last_verified_by=?,verification_notes=?,updated_by=?,updated_at=NOW() WHERE id=?');$stmt->execute([$status,$url,$userId,$notes,$userId,$id]);if(!$stmt->rowCount())throw new HttpException(404,'Safety reference not found.');$pdo->prepare('INSERT INTO safety_reference_verifications(safety_reference_id,verified_by,source_status,official_url,notes,verified_at) VALUES(?,?,?,?,?,NOW())')->execute([$id,$userId,$status,$url,$notes]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        Audit::log('safety_reference.verified','safety_reference',$id,['source_status'=>$status]);Session::flash('success','Authoritative-source verification recorded.');Url::redirect('safety-references/view?id='.$id);
    }

    public function importNiosh():void
    {
        Csrf::verify();$dataset=(string)Request::input('dataset');$userId=(int)Auth::user()['id'];$importer=new NioshOfficialImporter();$html=$this->uploadedNioshHtml();
        try{if($dataset==='npg')$result=$importer->importPocketGuideLetter((string)Request::input('letter'),$userId,$html);elseif($dataset==='nmam')$result=$importer->importNmam($userId,$html);else throw new HttpException(422,'Select a supported official NIOSH dataset.');}catch(\RuntimeException $error){ErrorHandler::log($error,'niosh-import');Session::flash('error',$error->getMessage().' If direct CDC access is unavailable, save the official index page as HTML in your browser and upload it here.');Url::redirect('admin/safety-references');}
        Audit::log('safety_reference.official_import','safety_reference',null,$result);Session::flash('success',sprintf('%s import completed: %d scanned, %d created, %d updated, %d unchanged.',$result['dataset'],$result['scanned'],$result['created'],$result['updated'],$result['unchanged']));Url::redirect('admin/safety-references');
    }

    private function uploadedNioshHtml():?string
    {
        $file=$_FILES['source_html']??null;if(!is_array($file))return null;$uploadError=(int)($file['error']??UPLOAD_ERR_NO_FILE);if($uploadError===UPLOAD_ERR_NO_FILE)return null;if($uploadError!==UPLOAD_ERR_OK||!is_uploaded_file((string)($file['tmp_name']??'')))throw new HttpException(422,'The CDC HTML upload did not complete successfully.');$size=(int)($file['size']??0);if($size<100||$size>5000000)throw new HttpException(422,'The CDC HTML file must be between 100 bytes and 5 MB.');$extension=strtolower(pathinfo((string)($file['name']??''),PATHINFO_EXTENSION));if(!in_array($extension,['html','htm'],true))throw new HttpException(422,'Upload an HTML page saved directly from the official CDC website.');$html=file_get_contents((string)$file['tmp_name']);if($html===false||!preg_match('/<(?:!doctype|html|table)\b/i',substr($html,0,10000)))throw new HttpException(422,'The uploaded file does not appear to be an HTML page.');return $html;
    }

    public function link():void
    {
        Auth::requirePermission('safety_references.link');Csrf::verify();$referenceId=(int)Request::input('reference_id');$incidentId=(int)Request::input('incident_id');$this->requireVisibleIncident($incidentId,true);$note=$this->text('link_note',500);
        $stmt=Database::connection()->prepare("SELECT COUNT(*) FROM safety_references r JOIN safety_reference_catalogs c ON c.id=r.catalog_id WHERE r.id=? AND r.is_enabled=1 AND c.is_enabled=1 AND r.source_status NOT IN ('withdrawn','superseded')");$stmt->execute([$referenceId]);if(!(int)$stmt->fetchColumn())throw new HttpException(422,'Only enabled, non-withdrawn references can be linked.');
        Database::connection()->prepare('INSERT INTO safety_reference_incidents(safety_reference_id,incident_id,linked_by,link_note,linked_at) VALUES(?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE linked_by=VALUES(linked_by),link_note=VALUES(link_note),linked_at=NOW()')->execute([$referenceId,$incidentId,(int)Auth::user()['id'],$note]);Audit::log('safety_reference.linked','incident',$incidentId,['safety_reference_id'=>$referenceId]);Session::flash('success','Safety reference linked to the incident.');Url::redirect('safety-references/view?id='.$referenceId);
    }

    public function unlink():void
    {
        Auth::requirePermission('safety_references.link');Csrf::verify();$referenceId=(int)Request::input('reference_id');$incidentId=(int)Request::input('incident_id');$this->requireVisibleIncident($incidentId,true);Database::connection()->prepare('DELETE FROM safety_reference_incidents WHERE safety_reference_id=? AND incident_id=?')->execute([$referenceId,$incidentId]);Audit::log('safety_reference.unlinked','incident',$incidentId,['safety_reference_id'=>$referenceId]);Session::flash('success','Safety reference unlinked.');Url::redirect('safety-references/view?id='.$referenceId);
    }

    public function export():void
    {
        $rows=Database::connection()->query('SELECT c.name catalog,r.reference_key,r.title,r.edition,r.revision_label,r.method_number,r.cas_number,r.analytes,r.sampling_medium,r.technique,r.source_status,r.official_url,r.published_on,r.last_verified_at,r.is_enabled FROM safety_references r JOIN safety_reference_catalogs c ON c.id=r.catalog_id ORDER BY c.name,r.method_number,r.title')->fetchAll();
        $headers=array_keys($rows[0]??['catalog'=>'','reference_key'=>'','title'=>'','edition'=>'','revision_label'=>'','method_number'=>'','cas_number'=>'','analytes'=>'','sampling_medium'=>'','technique'=>'','source_status'=>'','official_url'=>'','published_on'=>'','last_verified_at'=>'','is_enabled'=>'']);$out=fopen('php://temp','w+b');if($out===false)throw new \RuntimeException('CSV output is unavailable.');fwrite($out,"\xEF\xBB\xBF");fputcsv($out,$headers,',','"','');foreach($rows as $row)fputcsv($out,array_map(fn(mixed $value):string=>$this->csvCell($value),$row),',','"','');rewind($out);$csv=stream_get_contents($out);fclose($out);if($csv===false)throw new \RuntimeException('CSV generation failed.');Audit::log('safety_reference.exported','safety_reference',null,['records'=>count($rows),'bytes'=>strlen($csv)]);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="safety-references-'.date('Ymd-His').'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }

    private function text(string $key,int $max,bool $required=false):?string{$value=trim((string)Request::input($key));if($required&&$value==='')throw new HttpException(422,ucwords(str_replace('_',' ',$key)).' is required.');if(mb_strlen($value)>$max)throw new HttpException(422,ucwords(str_replace('_',' ',$key)).' is too long.');return $value===''?null:$value;}
    private function url(string $key):string{$url=trim((string)Request::input($key));if(strlen($url)>1000||filter_var($url,FILTER_VALIDATE_URL)===false||strtolower((string)parse_url($url,PHP_URL_SCHEME))!=='https')throw new HttpException(422,'Enter a valid HTTPS authoritative-source URL.');return $url;}
    private function date(string $key):?string{$value=trim((string)Request::input($key));if($value==='')return null;$date=\DateTimeImmutable::createFromFormat('!Y-m-d',$value);if(!$date||$date->format('Y-m-d')!==$value)throw new HttpException(422,'Enter a valid publication date.');return $value;}
    private function csvCell(mixed $value):string{return \App\Core\Csv::cell($value,true);}
    private function requireVisibleIncident(int $incidentId,bool $edit=false):void{$stmt=Database::connection()->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=?');$stmt->execute([$incidentId]);$incident=$stmt->fetch();if(!$incident||!AgencyScope::incidentCan($incidentId,'view')||($incident['is_restricted']&&!AgencyScope::canViewRestricted((int)$incident['organization_id'])))throw new HttpException(404,'Incident not found.');if($edit&&!AgencyScope::incidentCan($incidentId,'collaborate'))throw new HttpException(403,'Incident collaboration access is required to change HazMat references.');}
}
