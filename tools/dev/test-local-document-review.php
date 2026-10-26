<?php
namespace App\Core {
 class SingleAgencyMode {public static function enabled():bool{return true;}public static function organizationId():int{return 1;}public static function allowsOrganization(int $id):bool{return $id===1;}public static function allowsUser(int $id):bool{$q=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=1 AND is_active=1');$q->execute([$id]);return (bool)$q->fetchColumn();}}
 class AgencyScope {public static function organizationIds():array{return SingleAgencyMode::allowsUser(Auth::$id)?[1]:[];}}
 class AgencyWorkspace {public static function ready():bool{return false;}}
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
 class Auth {public static int $id=1;public static bool $admin=false;public static array $perms=['procedures.view'=>true,'procedures.manage'=>true,'procedures.approve'=>true];public static function can($p){return self::$perms[$p]??false;}public static function requirePermission($p){if(!self::can($p))throw new HttpException(403,'Denied');}public static function user(){return ['id'=>self::$id];}public static function isSystemAdmin(){return self::$admin;}}
 class Database {public static \PDO $pdo;public static function connection(){return self::$pdo;}}
 class Audit {public static function log(...$args){}}
 class Csrf {public static function verify(){}public static function field(){return '';}}
 class Request {public static array $values=[];public static function input($key,$default=null){return self::$values[$key]??$default;}}
 class Session {public static function flash(...$args){}}
 class Redirect extends \RuntimeException {}
 class Url {public static function redirect($p):never{throw new Redirect($p);}public static function to($p){return '/EOCHUB/'.$p;}}
 class View {public static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}public static function dateTime($v){return $v;}}
}
namespace {
use App\Core\{Auth,Database,HttpException,Request,Redirect};use Modules\AgencyProcedures\{DocumentChangePolicy as Policy,Procedures};
$root=dirname(__DIR__,2);require $root.'/modules/agency-procedures/src/DocumentChangePolicy.php';require $root.'/modules/agency-procedures/src/Procedures.php';require $root.'/modules/agency-procedures/src/Controllers/ProcedureController.php';
class FixturePdo extends Pdo\Sqlite {public function prepare(string $q,array $options=[]):PDOStatement|false{return parent::prepare(str_replace(' FOR UPDATE','',$q),$options);}}
$p=new FixturePdo('sqlite::memory:');$p->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);$p->createFunction('NOW',fn()=>'2026-10-07 12:00:00');$p->createFunction('JSON_UNQUOTE',fn($value)=>$value);Database::$pdo=$p;
$p->exec('CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INTEGER,logo_file TEXT,report_header_text TEXT);CREATE TABLE users(id INTEGER PRIMARY KEY,name TEXT);CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER);CREATE TABLE document_library_categories(id INTEGER,name TEXT,code TEXT);CREATE TABLE help_local_procedures(id INTEGER PRIMARY KEY,organization_id INTEGER,title TEXT,body TEXT,visibility TEXT,status TEXT,revision INTEGER,approved_revision_number INTEGER,approved_by INTEGER,approved_at TEXT,approval_authority TEXT,updated_by INTEGER,updated_at TEXT,submitted_by INTEGER,submitted_at TEXT,category_id INTEGER,parent_document_id INTEGER,document_code TEXT);CREATE TABLE document_library_revisions(document_id INTEGER,revision_number INTEGER,title TEXT,body TEXT,metadata_json TEXT,change_note TEXT,created_by INTEGER,created_at TEXT, UNIQUE(document_id,revision_number));CREATE TABLE document_library_change_requests(id INTEGER PRIMARY KEY AUTOINCREMENT,document_id INTEGER,owner_organization_id INTEGER,reviewer_organization_id INTEGER,base_revision INTEGER,request_type TEXT,status TEXT,reason TEXT,requested_by INTEGER,requested_at TEXT,reviewed_by INTEGER,reviewed_organization_id INTEGER,review_note TEXT,reviewed_at TEXT,completed_at TEXT);CREATE TABLE document_library_relationships(id INTEGER PRIMARY KEY,document_id INTEGER,revision_number INTEGER,related_document_id INTEGER,relationship_type TEXT,note TEXT,created_by INTEGER,created_at TEXT,UNIQUE(document_id,revision_number,related_document_id,relationship_type));CREATE TABLE document_library_workflow_events(document_id INTEGER,revision_number INTEGER,from_status TEXT,to_status TEXT,reason TEXT,acted_by INTEGER,created_at TEXT);CREATE TABLE document_library_files(id INTEGER,document_id INTEGER,revision_number INTEGER);');
$p->exec("INSERT INTO organizations VALUES(1,'Agency A',1,NULL,NULL),(2,'Agency B',1,NULL,NULL),(3,'Agency C',1,NULL,NULL);INSERT INTO users VALUES(1,'Owner'),(2,'Reviewer'),(3,'Other'),(4,'Site Admin');INSERT INTO user_organizations VALUES(1,1,1),(2,2,1),(3,3,1);INSERT INTO help_local_procedures(id,organization_id,title,body,visibility,status,revision,approved_revision_number) VALUES(1,1,'Approved plan','Old content','organization','approved',1,1);INSERT INTO document_library_revisions VALUES(1,1,'Approved plan','Old content','{\"visibility\":\"organization\"}',NULL,1,NOW());INSERT INTO document_library_relationships VALUES(1,1,1,99,'references','Original',1,NOW());INSERT INTO document_library_files VALUES(1,1,1)");

$p->exec('UPDATE user_organizations SET organization_id=1 WHERE user_id=2');
$count=0;function check($v,$message){global $count;if(!$v)throw new RuntimeException($message);$count++;}
function deny($f,$status){try{$f();throw new RuntimeException('Expected denial');}catch(HttpException $e){check($e->status===$status,'Expected '.$status.' got '.$e->status.' '.$e->getMessage());}}
function doc(){return Procedures::document(1,true);}function user($id,$admin=false){Auth::$id=$id;Auth::$admin=$admin;}
$id=Policy::create(doc(),'revision','Local revision review',null);
check(!Policy::canReviewRequest(Policy::request($id)),'Requester cannot review own request');deny(fn()=>Policy::decide($id,'approve',''),403);
user(3);check(!Policy::canReviewRequest(['owner_organization_id'=>1,'requested_by'=>1]),'Foreign approver blocked');deny(fn()=>Policy::request($id),404);
user(2);check(Policy::canReviewDocument(1,1),'Local approver can inspect the request');
Auth::$perms['procedures.approve']=false;deny(fn()=>Policy::decide($id,'approve',''),403);Auth::$perms['procedures.approve']=true;
$p->exec("UPDATE help_local_procedures SET visibility='restricted'");deny(fn()=>Policy::decide($id,'approve',''),403);$p->exec("UPDATE help_local_procedures SET visibility='organization'");
$requests=Policy::requests();$ready=true;ob_start();require $root.'/modules/agency-procedures/Views/change-requests.php';$html=ob_get_clean();check(str_contains($html,'Authorize replacement draft'),'Local approver queue offers review');
file_put_contents($root.'/outputs/single-agency-settings-fixtures/document-review.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../bootstrap-5.3.8-ui-test.css"></head><body><main class="container py-4">'.$html.'</main></body></html>');
Policy::decide($id,'approve','Local review');check(doc()['status']==='draft','Local reviewer authorizes draft');
check((int)$p->query('SELECT reviewed_organization_id FROM document_library_change_requests')->fetchColumn()===1,'Local agency recorded in review evidence');
user(1);deny(fn()=>Policy::requireApproval(doc()),403);Policy::requireWritable(doc());
$p->exec("UPDATE help_local_procedures SET status='under_review',submitted_by=1");user(2);check(Policy::canApproveRevision(doc()),'Independent local reviewer can approve replacement');
$p->exec('UPDATE help_local_procedures SET submitted_by=2');deny(fn()=>Policy::requireApproval(doc()),403);
user(4,true);check(Policy::canApproveRevision(doc()),'Administrator override retained for submitted replacement');
$p->exec("UPDATE help_local_procedures SET submitted_by=1,body='Local replacement';UPDATE document_library_revisions SET body='Local replacement' WHERE revision_number=2");user(2);
$c=new Modules\AgencyProcedures\Controllers\ProcedureController();Request::$values=['id'=>'1','target'=>'approved','approval_authority'=>'Local document approver'];try{$c->workflow();}catch(Redirect){}
check(Policy::latest(1)['status']==='completed','Local final approval completes revision request');
user(1);$delete=Policy::create(doc(),'deletion','Retire obsolete policy',null);deny(fn()=>Policy::decide($delete,'approve',''),403);user(2);Policy::decide($delete,'reject','Retain for now');check(doc()['status']==='approved','Rejection preserves approved policy');
user(4,true);$delete=Policy::create(doc(),'deletion','Administrator override review',null);Policy::decide($delete,'approve','Override');check(doc()['status']==='deleted','Existing administrator self-request override preserved');
check((int)$p->query('SELECT COUNT(*) FROM document_library_files')->fetchColumn()===1,'Attachments retained');check((int)$p->query('SELECT COUNT(*) FROM document_library_revisions')->fetchColumn()===2,'Original revisions retained');
echo "$count local document review checks passed (real policy/controller; SQLite lock adapter, no hosted changes).\n";
}
