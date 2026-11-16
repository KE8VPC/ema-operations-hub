<?php
namespace App\Core {
 class SingleAgencyMode {public static function enabled():bool{return false;}public static function organizationId():int{return 0;}}
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
 class Auth {public static array $perms=['procedures.view'=>true,'procedures.approve'=>true];public static function can($p){return self::$perms[$p]??false;}public static function requirePermission($p){if(!self::can($p))throw new HttpException(403,'Denied');}public static function isSystemAdmin(){return true;}public static function user(){return ['id'=>7,'organization_name'=>'Example agency'];}}
 class Csrf {public static bool $valid=true;public static function verify(){if(!self::$valid)throw new HttpException(403,'Invalid CSRF');}public static function field(){return '';}}
 class Database {public static \PDO $pdo;public static function connection(){return self::$pdo;}}
 class Audit {public static array $events=[];public static function log($a,$t,$i,$data){self::$events[]=$data;}}
 class Request {public static array $values=[];public static function input($key,$default=null){return self::$values[$key]??$default;}}
 class Session {public static function flash($key,$value){}}
 class Redirect extends \RuntimeException {}
 class Url {public static function to($path){return '/EOCHUB/'.$path;}public static function redirect($path):never{throw new Redirect($path);}}
 class ModuleRegistry {public static function enabled(){return [];}public static function available(){return self::enabled();}}
 class View {public static function e($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}public static function renderModulePartial($module,$view,$data){extract($data);require dirname(__DIR__,2).'/modules/agency-procedures/Views/'.$view.'.php';}}
}
namespace Modules\AgencyProcedures {
 class Procedures {
  public const TYPES=['plan'=>'Emergency Plan'];public const STATUSES=['draft'=>'Draft','under_review'=>'Under review','approved'=>'Approved'];public static bool $allowed=true;public static bool $stale=false;
  public static function requireOrganization($id){if(!self::$allowed)throw new \App\Core\HttpException(403,'Wrong agency');}
  public static function document($id,$manage=false){self::requireOrganization(1);$q=\App\Core\Database::$pdo->prepare('SELECT * FROM help_local_procedures WHERE id=?');$q->execute([$id]);$r=$q->fetch();if(!$r)throw new \App\Core\HttpException(404,'Missing');if(self::$stale)$r['revision']=0;return $r;}
 }
}
namespace {
$root=dirname(__DIR__,2);define('ROOT_PATH',$root);require $root.'/modules/agency-procedures/src/DocumentChangePolicy.php';require $root.'/modules/agency-procedures/src/Controllers/ProcedureController.php';require $root.'/modules/agency-procedures/src/DocumentFiles.php';require $root.'/modules/agency-procedures/src/AcknowledgmentReport.php';
use App\Core\{Auth,Csrf,Database,Request,Audit,HttpException,Redirect};use Modules\AgencyProcedures\Procedures;
class FixturePdo extends Pdo\Sqlite {public function prepare(string $query,array $options=[]):PDOStatement|false{return parent::prepare(str_replace(' FOR UPDATE','',$query),$options);}}
$p=new FixturePdo('sqlite::memory:');$p->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);$p->createFunction('NOW',fn()=>'2026-10-07 12:00:00');Database::$pdo=$p;
$p->exec('CREATE TABLE help_local_procedures(id INTEGER PRIMARY KEY,status TEXT,revision INTEGER,organization_id INTEGER,approval_authority TEXT,approved_revision_number INTEGER,approved_by INTEGER,approved_at TEXT,updated_by INTEGER,updated_at TEXT,submitted_by INTEGER,submitted_at TEXT);CREATE TABLE document_library_revisions(document_id INTEGER,revision_number INTEGER,metadata_json TEXT);CREATE TABLE document_library_workflow_events(document_id INTEGER,revision_number INTEGER,from_status TEXT,to_status TEXT,reason TEXT,acted_by INTEGER,created_at TEXT)');
function resetDoc(){global $p;$p->exec("DELETE FROM help_local_procedures;DELETE FROM document_library_revisions;DELETE FROM document_library_workflow_events;INSERT INTO help_local_procedures(id,status,revision,organization_id) VALUES(1,'under_review',1,1);INSERT INTO document_library_revisions VALUES(1,1,'{\"approval_authority\":null,\"summary\":\"Keep this\"}')");Auth::$perms=['procedures.view'=>true,'procedures.approve'=>true];Csrf::$valid=true;Procedures::$allowed=true;Procedures::$stale=false;Audit::$events=[];Request::$values=['id'=>'1','target'=>'approved','approval_authority'=>'Agency Director'];}
$c=new Modules\AgencyProcedures\Controllers\ProcedureController();$count=0;
function check($ok,$label){global $count;if(!$ok)throw new RuntimeException($label);$count++;}
function approve(){global $c;try{$c->workflow();throw new RuntimeException('Expected redirect');}catch(Redirect $e){}}
function rejected($status){global $c;try{$c->workflow();throw new RuntimeException('Expected rejection');}catch(HttpException $e){check($e->status===$status,'Expected status');}}
resetDoc();approve();$r=$p->query('SELECT * FROM help_local_procedures')->fetch();$metadata=json_decode($p->query('SELECT metadata_json FROM document_library_revisions')->fetchColumn(),true);check($r['status']==='approved'&&$r['approval_authority']==='Agency Director'&&$r['approved_by']===7,'Approve with newly supplied authority');check($metadata['approval_authority']==='Agency Director'&&$metadata['summary']==='Keep this','Approved snapshot authority matches and other metadata preserved');check(Audit::$events[0]['approval_authority_after']==='Agency Director','Authority audited');check((int)$p->query('SELECT COUNT(*) FROM document_library_workflow_events')->fetchColumn()===1,'Workflow recorded once');
resetDoc();Request::$values['approval_authority']='';rejected(422);check($p->query('SELECT status FROM help_local_procedures')->fetchColumn()==='under_review','Blank authority cannot approve');
resetDoc();Request::$values['approval_authority']=str_repeat('x',191);rejected(422);
resetDoc();Auth::$perms['procedures.approve']=false;rejected(409);
resetDoc();Procedures::$allowed=false;rejected(403);
resetDoc();Csrf::$valid=false;rejected(403);
resetDoc();Procedures::$stale=true;rejected(409);
foreach(['missing','invalid'] as $case){resetDoc();$p->exec($case==='missing'?'DELETE FROM document_library_revisions':"UPDATE document_library_revisions SET metadata_json='broken'");rejected(409);check($p->query('SELECT status FROM help_local_procedures')->fetchColumn()==='under_review'&&$p->query('SELECT approval_authority FROM help_local_procedures')->fetchColumn()===null,'Snapshot error rolls back approval');check((int)$p->query('SELECT COUNT(*) FROM document_library_workflow_events')->fetchColumn()===0,'Failed approval records no transition');}
resetDoc();$p->exec("UPDATE help_local_procedures SET approval_authority='Chief'");unset(Request::$values['approval_authority']);approve();check($p->query('SELECT approval_authority FROM help_local_procedures')->fetchColumn()==='Chief','Existing saved authority remains usable');
resetDoc();Request::$values=['id'=>'1','target'=>'draft','reason'=>'Needs corrections','approval_authority'=>'Ignore this'];approve();check($p->query('SELECT approval_authority FROM help_local_procedures')->fetchColumn()===null,'Return-to-draft does not change authority');
$editing=['id'=>1,'status'=>'under_review','revision'=>1,'organization_id'=>1,'approval_authority'=>null,'approved_revision_number'=>null,'document_type'=>'plan','document_code'=>null,'hierarchy_style'=>'none','category_id'=>null,'parent_document_id'=>null,'title'=>'Example plan','summary'=>'','body'=>'','tags'=>'','visibility'=>'organization','effective_date'=>null,'review_date'=>null];$documents=[];$organizations=[['id'=>1,'name'=>'Example agency']];$reviewDue=[];$listing=['total'=>1,'page'=>1,'pages'=>1];$query=$filter=$type='';$categories=$files=$revisions=$relationships=$workflowEvents=$parentDocuments=[];$agreement=null;
ob_start();require $root.'/modules/agency-procedures/Views/manage.php';$html=ob_get_clean();$dom=new DOMDocument();@$dom->loadHTML($html);$xp=new DOMXPath($dom);check($xp->query('//input[@id="approval-step-authority" and @required and not(ancestor::fieldset[@disabled])]')->length===1,'Required approval input outside locked content form');file_put_contents($root.'/outputs/document-approval-fixture.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="p-3">'.$html.'</body></html>');
echo "$count document approval authority checks passed.\n";
}
