<?php
declare(strict_types=1);
namespace App\Core {
    final class Database { public static \PDO $pdo; public static function connection():\PDO{return self::$pdo;} }
    final class Auth {
        public static array $denied=[];
        public static function requirePermission(string $p):void{if(!self::can($p))throw new HttpException(403,'Denied');}
        public static function can(string $p):bool{return !in_array($p,self::$denied,true);}
        public static function user():array{return ['id'=>1,'name'=>'Synthetic local tester','organization_id'=>1];}
    }
    final class AgencyScope {
        public static bool $restricted=true; public static bool $contribute=true;
        public static function ownsOrganization(int $id,string $mode='view'):bool{return $id===1&&($mode!=='update'||self::$contribute);}
        public static function incidentCan(int $id,string $mode):bool{$q=Database::connection()->prepare('SELECT organization_id FROM incidents WHERE id=?');$q->execute([$id]);return (int)$q->fetchColumn()===1&&($mode==='view'||self::$contribute);}
        public static function canViewRestricted(int $id):bool{return self::$restricted&&$id===1;}
    }
    final class ModuleRegistry {
        public static array $off=[];
        public static function requireActive(string $id):void{if(in_array($id,self::$off,true))throw new HttpException(404,'Disabled');}
        public static function available():array{return in_array('hazmat',self::$off,true)?[]:['hazmat'=>[]];}
    }
    final class AgencyModules { public static bool $on=true; public static function allows(string $id,int $org):bool{return self::$on&&$org===1;} }
    final class Audit {public static array $events=[];public static function log(...$args):void{self::$events[]=$args;}}
    final class Session {public static array $values=[];public static function get(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}public static function put(string $key,mixed $value):void{self::$values[$key]=$value;}public static function flash(...$args):void{}}
    final class Request {public static function input(string $key,mixed $default=null):mixed{return $_POST[$key]??$_GET[$key]??$default;}}
    final class Url {public static function to(string $path):string{return str_starts_with($path,'public/')?'file:///'.str_replace('\\','/',ROOT_PATH.'/'.$path):'/hub/'.$path;}public static function redirect(string $path):never{throw new \TestRedirect($path);}}
    final class View {public static array $last=[];public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}public static function renderModule(string $module,string $view,array $data=[]):void{self::$last=compact('module','view','data');}public static function dateTime(?string $value):string{return $value??'Not recorded';}public static function incidentLabel(string $number,string $name,?string $opened=null):string{return $number.' - '.$name;}}
    final class Settings {public static function get(string $key,mixed $default=''):mixed{return $default;}}
    final class SafeHtml {public static function footer(string $value):string{return View::e($value);}}
    final class ErrorHandler {public static function log(...$args):void{}}
    final class Config {public static function get(string $key,mixed $default=null):mixed{return $key==='app.name'?'Synthetic HazMat evidence':$default;}}
    final class AgencyPreview {public static function active():bool{return false;}}
}
namespace {
    define('ROOT_PATH',dirname(__DIR__,2));
    final class TestRedirect extends RuntimeException {}
    require ROOT_PATH.'/app/Core/HttpException.php';require ROOT_PATH.'/app/Core/Csrf.php';require ROOT_PATH.'/app/Core/ConfigurationBackup.php';
    require ROOT_PATH.'/app/Core/HazmatEvidence.php';require ROOT_PATH.'/app/Core/ReportBranding.php';
    require ROOT_PATH.'/app/Core/WeatherEvidence.php';require ROOT_PATH.'/app/Core/WeatherForecast.php';require ROOT_PATH.'/app/Core/UtilityEvidence.php';
    require ROOT_PATH.'/modules/eoc-coordination/src/Core/SitrepDetails.php';class_alias(Modules\EocCoordination\Core\SitrepDetails::class,'App\Core\SitrepDetails');
    require ROOT_PATH.'/modules/hazmat/src/RegulatoryCatalog.php';require ROOT_PATH.'/modules/hazmat/src/EvidenceController.php';
    use App\Core\{AgencyModules,AgencyScope,Auth,Csrf,Database,HazmatEvidence,HttpException,ModuleRegistry,View};
    set_error_handler(static function(int $severity,string $message,string $file,int $line):never{throw new ErrorException($message,0,$severity,$file,$line);});
    $checks=0;function check(bool $v,string $message):void{global $checks;$checks++;if(!$v)throw new RuntimeException($message);}
    function denied(callable $call,int $status):void{try{$call();throw new RuntimeException('Expected denial '.$status);}catch(HttpException $e){check($e->status===$status,'Wrong status: '.$e->getMessage());}}
    $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
    $pdo->exec('PRAGMA foreign_keys=ON;CREATE TABLE organizations(id INTEGER PRIMARY KEY);INSERT INTO organizations VALUES(1),(2);CREATE TABLE users(id INTEGER PRIMARY KEY);INSERT INTO users VALUES(1);CREATE TABLE roles(id INTEGER PRIMARY KEY,slug TEXT);INSERT INTO roles VALUES(1,"system-admin"),(2,"agency-admin"),(3,"viewer");CREATE TABLE permissions(id INTEGER PRIMARY KEY,name TEXT,slug TEXT UNIQUE,description TEXT);CREATE TABLE role_permissions(role_id INTEGER,permission_id INTEGER,PRIMARY KEY(role_id,permission_id));');
    $pdo->exec('CREATE TABLE incidents(id INTEGER PRIMARY KEY,organization_id INTEGER,is_restricted INTEGER DEFAULT 0,voided_at TEXT,incident_number TEXT,name TEXT);INSERT INTO incidents(id,organization_id,incident_number,name) VALUES(1,1,"TEST-1","Synthetic incident"),(2,2,"PRIVATE-2","Other agency");CREATE TABLE eoc_activations(id INTEGER PRIMARY KEY,organization_id INTEGER,is_restricted INTEGER DEFAULT 0,voided_at TEXT,activation_number TEXT,name TEXT);INSERT INTO eoc_activations(id,organization_id,activation_number,name) VALUES(1,1,"EOC-TEST","Synthetic activation");CREATE TABLE situation_reports(id INTEGER PRIMARY KEY,organization_id INTEGER,workflow_status TEXT,distribution_classification TEXT,record_classification TEXT,reporting_details_json TEXT,revision_number INTEGER,updated_by INTEGER,updated_at TEXT,report_number TEXT,title TEXT);INSERT INTO situation_reports VALUES(1,1,"draft","internal","operational","{}",1,1,NULL,"SITREP-TEST","Synthetic report");CREATE TABLE situation_report_revisions(id INTEGER PRIMARY KEY,situation_report_id INTEGER,revision_number INTEGER,snapshot_json TEXT,snapshot_sha256 TEXT,change_reason TEXT,changed_by INTEGER,created_at TEXT,UNIQUE(situation_report_id,revision_number));');
    $migration=file_get_contents(ROOT_PATH.'/modules/hazmat/migrations/002_fixed_reference_evidence.sql');
    check(!preg_match('/(?:^|;)\s*(DROP|DELETE|TRUNCATE|ALTER)\b/i',$migration),'Migration is not additive.');
    // Exercise equivalent DDL and exact DML locally; this does not certify MySQL migration/locking.
    $sqlite=preg_replace('/^\s*INDEX .*\n/m','',$migration);
    $sqlite=str_replace('id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY','id INTEGER PRIMARY KEY AUTOINCREMENT',$sqlite);
    $sqlite=preg_replace('/\) ENGINE=InnoDB[^;]+;/',');',$sqlite);
    $sqlite=str_replace('INSERT IGNORE','INSERT OR IGNORE',$sqlite);
    $pdo->exec($sqlite);$pdo->exec($sqlite);
    check((int)$pdo->query('SELECT COUNT(*) FROM role_permissions')->fetchColumn()===2,'Link grant is not admin-only/idempotent.');
    $catalog=new Modules\Hazmat\RegulatoryCatalog();$source=$catalog->search('7782-50-5')[0]['id'];
    $copyId=HazmatEvidence::attach('incident',1,$source,'Synthetic operational context');
    $copies=HazmatEvidence::forTarget('incident',1);check(count($copies)===1,'Incident attachment missing.');
    $frozen=$copies[0]['snapshot_json'];check($copies[0]['data']['reference']['record']['fields']['identifier']==='7782-50-5','Wrong frozen source.');
    check(HazmatEvidence::attach('incident',1,$source,'Changed context')===$copyId,'Repeated submission duplicated evidence.');
    check(HazmatEvidence::forTarget('incident',1)[0]['snapshot_json']===$frozen,'Duplicate request rewrote evidence.');
    Auth::$denied=['hazmat.view','hazmat.link'];check(HazmatEvidence::forTarget('incident',1)[0]['snapshot_json']===$frozen,'Record reader lost frozen evidence with catalog permissions off.');Auth::$denied=[];
    denied(fn()=>HazmatEvidence::attach('incident',2,$source,''),404);
    denied(fn()=>HazmatEvidence::forTarget('incident',2),404);
    foreach(['hazmat.view','hazmat.link','incidents.update'] as $permission){Auth::$denied=[$permission];denied(fn()=>HazmatEvidence::attach('incident',1,$source,''),403);denied(fn()=>HazmatEvidence::detach('incident',1,$copyId),403);}Auth::$denied=[];
    AgencyScope::$contribute=false;denied(fn()=>HazmatEvidence::attach('incident',1,$source,''),404);denied(fn()=>HazmatEvidence::detach('incident',1,$copyId),404);AgencyScope::$contribute=true;
    foreach(['hazmat','incidents'] as $module){ModuleRegistry::$off=[$module];denied(fn()=>HazmatEvidence::attach('incident',1,$source,''),404);}ModuleRegistry::$off=['hazmat'];
    check(HazmatEvidence::forTarget('incident',1)[0]['snapshot_json']===$frozen,'Module-off read lost frozen data.');ModuleRegistry::$off=[];
    AgencyModules::$on=false;denied(fn()=>HazmatEvidence::attach('incident',1,$source,''),409);AgencyModules::$on=true;
    $pdo->exec('UPDATE incidents SET is_restricted=1 WHERE id=1');AgencyScope::$restricted=false;denied(fn()=>HazmatEvidence::forTarget('incident',1),404);AgencyScope::$restricted=true;$pdo->exec('UPDATE incidents SET is_restricted=0 WHERE id=1');
    $pdo->exec('UPDATE incidents SET voided_at="2026-01-01" WHERE id=1');denied(fn()=>HazmatEvidence::attach('incident',1,$source,''),404);$pdo->exec('UPDATE incidents SET voided_at=NULL WHERE id=1');
    denied(fn()=>HazmatEvidence::attach('incident',1,'../../config/app.php',''),404);
    denied(fn()=>HazmatEvidence::attach('incident',1,$source,str_repeat('x',501)),422);
    denied(fn()=>HazmatEvidence::attach('incident',1,$source,"\xff"),422);
    $altered=$copies[0];$altered['snapshot_json'].=' ';denied(fn()=>HazmatEvidence::decode($altered),409);
    $altered=$copies[0];$altered['target_id']=2;denied(fn()=>HazmatEvidence::decode($altered),409);
    $altered=$copies[0];$payload=json_decode($frozen,true);$payload['reference']['record']['fields']['name']='tampered';$altered['snapshot_json']=json_encode($payload,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);$altered['snapshot_sha256']=hash('sha256',$altered['snapshot_json']);denied(fn()=>HazmatEvidence::decode($altered),409);
    $eocId=HazmatEvidence::attach('eoc',1,$source,'EOC context');check(count(HazmatEvidence::forTarget('eoc',1))===1,'EOC attachment missing.');denied(fn()=>HazmatEvidence::detach('incident',1,$eocId),404);
    HazmatEvidence::attach('eoc',1,$catalog->search('71751-41-2')[0]['id'],'Second synthetic chemical');
    $sitrepId=HazmatEvidence::attach('sitrep',1,$source,'SITREP context');check(count(HazmatEvidence::forTarget('sitrep',1))===1,'SITREP copy missing.');
    $saved=$pdo->query('SELECT * FROM situation_reports WHERE id=1')->fetch();check((int)$saved['revision_number']===2,'SITREP revision not incremented.');
    check(count(HazmatEvidence::preserveSitrep($saved,1,'internal'))===1,'Ordinary SITREP edit lost evidence.');denied(fn()=>HazmatEvidence::preserveSitrep($saved,2,'internal'),422);
    $pdo->exec('UPDATE situation_reports SET workflow_status="approved" WHERE id=1');denied(fn()=>HazmatEvidence::attach('sitrep',1,$source,''),409);denied(fn()=>HazmatEvidence::detach('sitrep',1,$sitrepId),409);$pdo->exec('UPDATE situation_reports SET workflow_status="draft" WHERE id=1');
    HazmatEvidence::detach('sitrep',1,$sitrepId);check(!HazmatEvidence::forTarget('sitrep',1),'SITREP removal failed.');
    check(count(HazmatEvidence::forTarget('sitrep',1,$saved))===1,'Prior saved revision lost evidence.');
    $revision=json_decode($pdo->query('SELECT snapshot_json FROM situation_report_revisions WHERE revision_number=2')->fetchColumn(),true);check(count(json_decode($revision['reporting_details_json'],true)['hazmat_references'])===1,'Revision did not retain removed evidence.');
    check($pdo->query('SELECT removed_at FROM hazmat_reference_copies WHERE id='.$sitrepId)->fetchColumn()!==null,'Original SITREP copy not retained.');
    $pdo->exec('UPDATE situation_reports SET distribution_classification="restricted" WHERE id=1');$restrictedId=HazmatEvidence::attach('sitrep',1,$source,'Restricted context');$restricted=$pdo->query('SELECT * FROM situation_reports WHERE id=1')->fetch();denied(fn()=>HazmatEvidence::preserveSitrep($restricted,1,'internal'),422);HazmatEvidence::detach('sitrep',1,$restrictedId);
    HazmatEvidence::detach('incident',1,$copyId);check(!HazmatEvidence::forTarget('incident',1),'Incident removal failed.');check($pdo->query('SELECT snapshot_json FROM hazmat_reference_copies WHERE id='.$copyId)->fetchColumn()===$frozen,'Removal erased original source data.');
    $all=json_decode(file_get_contents(ROOT_PATH.'/modules/hazmat/data/epa-list-of-lists.json'),true)['records'];foreach(array_slice($all,0,20) as $record)HazmatEvidence::attach('incident',1,$record['id'],'');denied(fn()=>HazmatEvidence::attach('incident',1,$all[21]['id'],''),422);check(count(HazmatEvidence::forTarget('incident',1))===20,'Attachment limit differs.');
    $controller=new Modules\Hazmat\EvidenceController();$_GET=[];$_POST=['target_type'=>'eoc','target_id'=>'1','source_id'=>$source];denied(fn()=>$controller->attach(),419);
    $_POST['copy_id']=$eocId;denied(fn()=>$controller->detach(),419);
    $_POST['_csrf']=Csrf::token();$_POST['target_type']=['invalid'];denied(fn()=>$controller->attach(),422);$_POST['target_type']='eoc';
    try{$controller->attach();throw new RuntimeException('Attach did not redirect.');}catch(TestRedirect $e){check($e->getMessage()==='eoc/view?id=1','Unsafe redirect.');}
    $_POST=[];$_GET=['target_type'=>'eoc','target_id'=>'1','q'=>'chlorine','source_id'=>$source];$controller->index();check(View::$last['data']['selected']['id']===$source,'Picker did not select pinned row.');
    $pickerData=View::$last['data'];Auth::$denied=['eoc.manage'];$controller->index();check(View::$last['data']['canAttach']===false,'Read-only viewer received attach controls.');Auth::$denied=[];
    foreach([['target_type'=>'users','target_id'=>'1'],['target_type'=>'eoc','target_id'=>'1 OR 1=1'],['target_type'=>'eoc','target_id'=>['1']]] as $input){$_GET=$input;denied(fn()=>$controller->index(),422);}$_GET=[];
    $before=(int)$pdo->query('SELECT COUNT(*) FROM hazmat_reference_copies')->fetchColumn();$revisionBefore=(int)$pdo->query('SELECT revision_number FROM situation_reports WHERE id=1')->fetchColumn();$pdo->prepare('UPDATE situation_reports SET reporting_details_json=? WHERE id=1')->execute([json_encode(['existing_large_evidence'=>str_repeat('x',4194300)])]);
    denied(fn()=>HazmatEvidence::attach('sitrep',1,$source,''),422);check((int)$pdo->query('SELECT COUNT(*) FROM hazmat_reference_copies')->fetchColumn()===$before,'Failed SITREP save left an orphan copy.');check((int)$pdo->query('SELECT revision_number FROM situation_reports WHERE id=1')->fetchColumn()===$revisionBefore,'Failed save changed the revision.');
    $output=ROOT_PATH.'/outputs/hazmat-evidence-checks';if(!is_dir($output))mkdir($output,0750,true);
    $picker=(static function(array $values):string{extract($values);ob_start();require ROOT_PATH.'/modules/hazmat/Views/attachments.php';return ob_get_clean();})($pickerData);
    $shell=static fn(string $content):string=>'<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css').'"></head><body><main class="container py-3">'.$content.'</main></body></html>';
    file_put_contents($output.'/picker.html',$shell($picker));
    $controls=(static function():string{$hazmatTargetType='eoc';$hazmatTargetId=1;ob_start();require ROOT_PATH.'/app/Views/partials/hazmat-evidence.php';return ob_get_clean();})();
    check(str_contains($controls,'Attach local HazMat reference')&&substr_count($controls,'Remove from current record')===2,'Record controls omitted allowed actions.');file_put_contents($output.'/record-controls.html',$shell($controls));
    Auth::$denied=['hazmat.link'];$readonly=(static function():string{$hazmatTargetType='eoc';$hazmatTargetId=1;ob_start();require ROOT_PATH.'/app/Views/partials/hazmat-evidence.php';return ob_get_clean();})();check(!str_contains($readonly,'Remove from current record')&&!str_contains($readonly,'Attach local HazMat reference')&&str_contains($readonly,'Chlorine'),'Read-only record controls widened permissions.');Auth::$denied=[];
    ModuleRegistry::$off=['hazmat'];$disabled=(static function():string{$hazmatTargetType='eoc';$hazmatTargetId=1;ob_start();require ROOT_PATH.'/app/Views/partials/hazmat-evidence.php';return ob_get_clean();})();check(str_contains($disabled,'Chlorine')&&!str_contains($disabled,'Attach local HazMat reference'),'Module-off record lost frozen values or exposed mutation.');ModuleRegistry::$off=[];
    $two=HazmatEvidence::forTarget('eoc',1);ob_start();HazmatEvidence::render($two);$content=ob_get_clean();check(substr_count($content,'HazMat source notes')===1,'Shared source appendix duplicated.');check(str_contains($content,'Workbook row 1994'),'Report omitted final source note.');
    $data=[];ob_start();require ROOT_PATH.'/app/Views/layouts/print.php';$html=ob_get_clean();file_put_contents($output.'/report.html',$html);
    $escaped=$two[0];$d=json_decode($escaped['snapshot_json'],true);$d['context']='<script>alert(1)</script>';$escaped['snapshot_json']=json_encode($d,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);$escaped['snapshot_sha256']=hash('sha256',$escaped['snapshot_json']);ob_start();HazmatEvidence::render([$escaped]);$html=ob_get_clean();check(!str_contains($html,'<script>alert(1)')&&str_contains($html,'&lt;script&gt;'),'Evidence context was not escaped.');
    $defaults=static function(string $file,string $variable):array{preg_match_all('/\$'.preg_quote($variable,'/').'\[\x27([^\x27]+)\x27\]/',file_get_contents(ROOT_PATH.'/'.$file),$m);return array_fill_keys($m[1],null);};
    foreach(['incident','eoc','sitrep'] as $kind){
        $file=match($kind){'incident'=>'app/Views/incidents/report.php','eoc'=>'modules/eoc-coordination/Views/eoc/report.php','sitrep'=>'modules/eoc-coordination/Views/sitreps/report.php'};
        $variable=match($kind){'incident'=>'incident','eoc'=>'activation','sitrep'=>'report'};
        $recordDefaults=$defaults($file,$variable)+array_fill_keys(['objectives','priorities','situation_summary','unmet_needs','planned_actions','executive_summary','current_situation','impacts','actions_completed','resource_status','weather_summary'],null);
        $recordDefaults=array_replace($recordDefaults,['id'=>1,'organization_id'=>1,'organization_name'=>'Synthetic test agency','name'=>'Synthetic incident / activation','title'=>'Synthetic report','incident_number'=>'TEST-1','activation_number'=>'EOC-TEST','report_number'=>'SITREP-TEST','record_classification'=>'Test']);
        if($kind==='sitrep')$recordDefaults=array_replace($recordDefaults,$saved,['incident_number'=>null,'activation_number'=>null]);
        $html=(static function(string $file,string $variable,array $row):string{
            ${$variable}=$row;$participants=$activity=$narratives=$photos=$otherAttachments=$periods=$incidents=[];$mapSummary=null;
            ob_start();require ROOT_PATH.'/'.$file;$content=ob_get_clean();$data=[];
            ob_start();require ROOT_PATH.'/app/Views/layouts/print.php';return ob_get_clean();
        })($file,$variable,$recordDefaults);
        check(str_contains($html,'Fixed HazMat reference evidence')&&str_contains($html,'Workbook row 1994'),$kind.' actual report omitted frozen evidence.');
        file_put_contents($output.'/'.$kind.'-report.html',$html);
    }
    $pdo->exec('DROP TABLE hazmat_reference_copies');check(!HazmatEvidence::canAttach('incident',1),'Attach enabled before migration.');check(!HazmatEvidence::forTarget('incident',1),'Unmigrated incident did not degrade gracefully.');check(count(HazmatEvidence::forTarget('sitrep',1,$saved))===1,'Independent SITREP copy depended on the source table.');
    $_POST=[];$_GET=['target_type'=>'eoc','target_id'=>'1'];$controller->index();check(View::$last['data']['ready']===false&&View::$last['data']['canAttach']===false,'Unmigrated picker did not explain pending migration.');
    echo "$checks HazMat evidence SQLite/permission/CSRF/revision/fixture checks passed. MySQL migration/locking and hosted acceptance remain separate.\n";
}
