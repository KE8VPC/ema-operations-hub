<?php
declare(strict_types=1);
namespace App\Core {
class Database{public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
class Auth{public static bool $allowed=true;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function user():array{return ['id'=>1];}public static function isSystemAdmin():bool{return true;}}
class AgencyScope{public static bool $own=true;public static function ownsOrganization(int $id,string $mode):bool{return self::$own;}public static function canViewRestricted(int $id):bool{return true;}}
class SingleAgencyMode{public static function enabled():bool{return true;}public static function organizationId():int{return 1;}}
class Request{public static array $values=[];public static function input(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}}
class Csrf{public static function verify():void{}}
class Audit{public static function log(...$args):void{}}
class EventBus{public static function publish(...$args):void{}}
class Session{public static function flash(...$args):void{}}
class Redirect extends \RuntimeException{}
class Url{public static function redirect(string $path):never{throw new Redirect($path);}}
class View{public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}}
}
namespace {
// SQLite exercises controller behavior only; it cannot prove MySQL row-lock concurrency.
final class SitrepFixtureDatabase extends \Pdo\Sqlite {
 public int $lockReads=0;
 public bool $simulateRevisionChange=false;
 public function prepare(string $query,array $options=[]):\PDOStatement|false {
  if($query==='SELECT revision_number,workflow_status FROM situation_reports WHERE id=? FOR UPDATE'){
   $this->lockReads++;
   if($this->simulateRevisionChange){$this->simulateRevisionChange=false;$this->exec('UPDATE situation_reports SET revision_number=revision_number+1');}
   $query=substr($query,0,-strlen(' FOR UPDATE'));
  }
  return parent::prepare($query,$options);
 }
}
use App\Core\{Database,Request,SitrepDetails,HttpException,Auth,AgencyScope,Redirect};
require __DIR__.'/../../app/Core/HttpException.php';require __DIR__.'/../../app/Core/SitrepDetails.php';require __DIR__.'/../../app/Core/HazmatEvidence.php';require __DIR__.'/../../app/Controllers/SitrepController.php';
$count=0;function check(bool $v,string $label):void{global $count;if(!$v)throw new RuntimeException($label);$count++;}
function rejects(callable $f,int $status=422):void{try{$f();}catch(HttpException $e){check($e->status===$status,'Expected denial');return;}throw new RuntimeException('Expected failure');}
$details=SitrepDetails::validate(['prepared_name'=>'Test Preparer','prepared_title'=>'Duty officer','prepared_agency'=>'Agency A','declaration_status'=>'yes','declaration_date'=>'2026-10-07','power_customers'=>['status'=>'estimated','value'=>'120','source'=>'Utility','as_of'=>'2026-10-07T10:00'],'fatalities'=>['status'=>'confirmed','value'=>'0'],'next_priorities'=>'Restore power']);
check($details['fatalities']['value']===0,'Confirmed zero preserved');check($details['injuries']['value']===null,'Missing is not zero');check($details['injuries']['status']==='not_reported','Missing status');
foreach(['unknown','not_reported','not_applicable'] as $s){$v=SitrepDetails::validate(['injuries'=>['status'=>$s]]);check($v['injuries']['value']===null,'Unavailable count');}
rejects(fn()=>SitrepDetails::validate(['declaration_status'=>'yes']));rejects(fn()=>SitrepDetails::validate(['declaration_status'=>'yes','declaration_date'=>'2026-02-30']));rejects(fn()=>SitrepDetails::validate(['declaration_status'=>'no','declaration_date'=>'2026-10-07']));
foreach(['-1','1.5','1000000000','abc',''] as $v)rejects(fn()=>SitrepDetails::validate(['fatalities'=>['status'=>'confirmed','value'=>$v]]));
rejects(fn()=>SitrepDetails::validate(['fatalities'=>['status'=>'unknown','value'=>'0']]));rejects(fn()=>SitrepDetails::validate(['fatalities'=>['status'=>'estimated','value'=>'1','as_of'=>'bad']]));rejects(fn()=>SitrepDetails::validate(['prepared_name'=>['bad']]));
Database::$pdo=new SitrepFixtureDatabase('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo=Database::$pdo;$pdo->createFunction('NOW',fn()=>date('Y-m-d H:i:s'));$pdo->createFunction('IF',fn($condition,$yes,$no)=>$condition?$yes:$no);
$pdo->exec('CREATE TABLE situation_reports(id INTEGER PRIMARY KEY,organization_id INTEGER,report_number TEXT,title TEXT,activation_id INTEGER,operational_period_id INTEGER,primary_incident_id INTEGER,record_classification TEXT,distribution_classification TEXT,period_start TEXT,period_end TEXT,executive_summary TEXT,current_situation TEXT,impacts TEXT,actions_completed TEXT,planned_actions TEXT,resource_status TEXT,unmet_needs TEXT,weather_summary TEXT,map_reference TEXT,distribution_notes TEXT,reporting_details_json TEXT,created_by INTEGER,updated_by INTEGER,created_at TEXT,updated_at TEXT,revision_number INTEGER DEFAULT 1,workflow_status TEXT DEFAULT "draft",submitted_by INTEGER,submitted_at TEXT,approved_by INTEGER,approved_at TEXT);CREATE TABLE organizations(id INTEGER,name TEXT,logo_file TEXT,report_header_text TEXT,report_footer_text TEXT,non_emergency_phone TEXT,contact_email TEXT,website TEXT);CREATE TABLE eoc_activations(id INTEGER,activation_number TEXT,name TEXT);CREATE TABLE operational_periods(id INTEGER,period_number INTEGER);CREATE TABLE incidents(id INTEGER,incident_number TEXT,name TEXT);CREATE TABLE users(id INTEGER,name TEXT);CREATE TABLE situation_report_revisions(situation_report_id INTEGER,revision_number INTEGER,snapshot_json TEXT,snapshot_sha256 TEXT,change_reason TEXT,changed_by INTEGER,created_at TEXT);INSERT INTO organizations(id,name) VALUES(1,"Agency A");INSERT INTO users VALUES(1,"Creator");');
Request::$values=['organization_id'=>2,'title'=>'Test SITREP','period_start'=>'2026-10-07T08:00','period_end'=>'2026-10-07T20:00','details'=>$details];
$controller=new \App\Controllers\SitrepController();
// Request data uses strings even after a previous decode; validator accepts typed counts too.
try{$controller->store();}catch(Redirect $r){}
$saved=$pdo->query('SELECT * FROM situation_reports')->fetch();check((bool)$saved,'Actual create');check((int)$saved['organization_id']===1,'Posted legacy agency cannot change report ownership');check(SitrepDetails::decode($saved['reporting_details_json'])['power_customers']['value']===120,'Stored structured count');
Request::$values['id']=$saved['id'];Request::$values['change_reason']='Corrected utility count';Request::$values['details']['power_customers']['value']=100;
try{$controller->update();}catch(Redirect $r){}
$saved=$pdo->query('SELECT * FROM situation_reports')->fetch();check($saved['revision_number']===2,'Actual update revision');check(SitrepDetails::decode($saved['reporting_details_json'])['power_customers']['value']===100,'Updated count');$snapshot=$pdo->query('SELECT * FROM situation_report_revisions')->fetch();check(json_decode($snapshot['snapshot_json'],true)['reporting_details_json']!==$saved['reporting_details_json'],'Prior facts retained');check(hash('sha256',$snapshot['snapshot_json'])===$snapshot['snapshot_sha256'],'Snapshot hash');
check($pdo->lockReads===1,'Update requests production row lock');$pdo->simulateRevisionChange=true;rejects(fn()=>$controller->update(),409);check(!$pdo->inTransaction(),'Stale revision rolls back');check((int)$pdo->query('SELECT revision_number FROM situation_reports')->fetchColumn()===2,'Rejected edit preserves revision');check((int)$pdo->query('SELECT COUNT(*) FROM situation_report_revisions')->fetchColumn()===1,'Rejected edit adds no history');
$pdo->exec('UPDATE situation_reports SET workflow_status="approved"');rejects(fn()=>$controller->update(),409);Auth::$allowed=false;rejects(fn()=>$controller->store(),403);Auth::$allowed=true;AgencyScope::$own=false;rejects(fn()=>$controller->store(),403);AgencyScope::$own=true;
$report=$saved;ob_start();require __DIR__.'/../../app/Views/sitreps/details-report.php';$html=ob_get_clean();check(str_contains($html,'Confirmed: <strong>0</strong>'),'Print zero');check(str_contains($html,'Restore power'),'Print priorities');
$report=['reporting_details_json'=>null];ob_start();require __DIR__.'/../../app/Views/sitreps/details-report.php';$legacy=ob_get_clean();check(str_contains($legacy,'Not recorded on this report'),'Legacy absent');
$report=$saved;ob_start();require __DIR__.'/../../app/Views/sitreps/details-form.php';$form=ob_get_clean();file_put_contents(__DIR__.'/../../outputs/sitrep-details-fixture.html','<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"><main class="container"><form><div class="row g-3">'.$form.'</div></form></main>');
check(str_contains($form,'value="0"'),'Edit zero');$details['next_priorities']='<script>alert(1)</script>';$report=['reporting_details_json'=>json_encode($details)];ob_start();require __DIR__.'/../../app/Views/sitreps/details-report.php';$safe=ob_get_clean();check(!str_contains($safe,'<script>'),'Escaped notes');
$pdo->exec('ALTER TABLE situation_reports DROP COLUMN reporting_details_json');rejects(fn()=>$controller->store(),409);
echo "$count SITREP validation, actual save/update, immutable history, access and display checks passed.\n";
}
