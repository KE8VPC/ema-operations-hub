<?php
namespace App\Core {
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
 class Auth {public static array $permissions=['procedures.view'=>true];public static function requirePermission($p){if(!self::can($p))throw new HttpException(403,'Denied');}public static function can($p){return self::$permissions[$p]??false;}}
 class Request {public static array $values=[];public static function input($key,$default=null){return self::$values[$key]??$default;}}
 class Database {public static \PDO $pdo;public static function connection(){return self::$pdo;}}
 class Url {public static function to($path){return '/EOCHUB/'.$path;}}
 class View {public static array $data=[];public static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}public static function renderModule($m,$v,$d){self::$data=$d;}}
 class Sent extends \RuntimeException {public function __construct(public array $response){parent::__construct('sent');}}
 class ProtectedFileResponse {public static function send($path,$mime,$name,$inline=false,$range=false):never{throw new Sent(compact('path','mime','name','inline','range'));}}
}
namespace Modules\AgencyProcedures {
 class Procedures {public static bool $allowed=true;public static bool $restricted=false;public static function document($id,$manage=false){if(!self::$allowed)throw new \App\Core\HttpException(403,'Wrong agency');if(self::$restricted&&!\App\Core\Auth::can('procedures.restricted'))throw new \App\Core\HttpException(403,'Restricted');return ['id'=>$id,'title'=>'Plan <draft>','revision'=>$manage?2:1];}}
}
namespace {
$root=dirname(__DIR__,2);define('ROOT_PATH',$root.'/outputs/document-preview-fixture');@mkdir(ROOT_PATH.'/storage/document-library',0750,true);
require $root.'/modules/agency-procedures/src/DocumentFiles.php';require $root.'/modules/agency-procedures/src/Controllers/ReaderController.php';
use App\Core\{Auth,Database,Request,View,HttpException,Sent};use Modules\AgencyProcedures\{DocumentFiles,Procedures};
Database::$pdo=new PDO('sqlite::memory:');Database::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
Database::$pdo->exec('CREATE TABLE document_library_files(id INTEGER,document_id INTEGER,revision_number INTEGER,original_name TEXT,stored_name TEXT,mime_type TEXT,caption TEXT,size_bytes INTEGER)');
$files=[[1,1,1,'Plan <one>.pdf','one.pdf','application/pdf','Plan',100],[2,1,2,'Draft.png','two.png','image/png','',100],[3,1,1,'Word.docx','three.docx','application/zip','',100],[4,1,1,'Photo.jpg','four.jpg','image/jpeg','',100],[5,1,1,'fake.html','five.html','application/pdf','',100]];
$q=Database::$pdo->prepare('INSERT INTO document_library_files VALUES(?,?,?,?,?,?,?,?)');foreach($files as $f){$q->execute($f);file_put_contents(ROOT_PATH.'/storage/document-library/'.$f[4],'fixture');}
$c=new Modules\AgencyProcedures\Controllers\ReaderController();$count=0;
function check($ok,$label){global $count;if(!$ok)throw new RuntimeException($label);$count++;}
function denied($action,$status){try{$action();throw new RuntimeException('Expected rejection');}catch(HttpException $e){check($e->status===$status,'Expected rejection status');}}
function response($action){try{$action();throw new RuntimeException('Expected response');}catch(Sent $e){return $e->response;}}
Request::$values=['id'=>1];$c->preview();check(View::$data['managing']===false&&View::$data['attachment']['id']===1,'Reader preview');
$r=response(fn()=>$c->inlineFile());check($r['inline']&&$r['range'],'PDF served inline with byte ranges');$r=response(fn()=>$c->download());check(!$r['inline']&&!$r['range'],'Download remains attachment');
Request::$values=['id'=>2];denied(fn()=>$c->preview(),404);denied(fn()=>$c->inlineFile(),404);denied(fn()=>$c->download(),404);
Request::$values=['id'=>2,'manage'=>1];denied(fn()=>$c->preview(),403);Auth::$permissions['procedures.manage']=true;$c->preview();check(View::$data['managing'],'Manager can preview current draft');$r=response(fn()=>$c->inlineFile());check($r['inline']&&!$r['range'],'Image served inline');
Procedures::$allowed=false;denied(fn()=>$c->preview(),403);denied(fn()=>$c->inlineFile(),403);Procedures::$allowed=true;Procedures::$restricted=true;denied(fn()=>$c->preview(),403);denied(fn()=>$c->inlineFile(),403);Procedures::$restricted=false;
Auth::$permissions=[];denied(fn()=>$c->preview(),403);Auth::$permissions=['procedures.view'=>true];
Request::$values=['id'=>3];denied(fn()=>$c->preview(),415);denied(fn()=>$c->inlineFile(),415);check(!response(fn()=>$c->download())['inline'],'Word stays downloadable');
Request::$values=['id'=>5];denied(fn()=>$c->inlineFile(),415);Request::$values=['id'=>999];denied(fn()=>$c->preview(),404);
Request::$values=['id'=>1];$c->preview();extract(View::$data);ob_start();require $root.'/modules/agency-procedures/Views/attachment-preview.php';$pdfHtml=ob_get_clean();check(str_contains($pdfHtml,'<iframe')&&str_contains($pdfHtml,'open the PDF in a new tab')&&str_contains($pdfHtml,'Plan &lt;one&gt;.pdf'),'PDF viewer and escaped filename');
$files=Database::$pdo->query('SELECT * FROM document_library_files')->fetchAll();$managing=true;ob_start();require $root.'/modules/agency-procedures/Views/attachments.php';$html=ob_get_clean();check(substr_count($html,'>View</a>')===3&&substr_count($html,'>Download</a>')===5,'View only for supported safe types');check(str_contains($html,'&amp;manage=1'),'Management context retained');
foreach(['pdf'=>$pdfHtml,'attachments'=>$html] as $name=>$body)file_put_contents($root.'/outputs/document-preview-'.$name.'.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="p-3">'.$body.'</body></html>');
echo "$count document preview access and rendering checks passed.\n";
}
