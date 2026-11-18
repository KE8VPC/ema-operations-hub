<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static int $org=1;public static bool $admin=false;public static bool $logged=true;public static array $denied=[];public static function user():array{return ['id'=>1,'organization_id'=>self::$org];}public static function isSystemAdmin():bool{return self::$admin;}public static function requireLogin():void{if(!self::$logged)throw new HttpException(403,'Login');}public static function can(string $p):bool{return !in_array($p,self::$denied,true);}public static function requirePermission(string $p):void{self::requireLogin();if(!self::can($p))throw new HttpException(403,'Denied');}}
 final class AgencyWorkspace {public static function ready():bool{return true;}public static function id():int{return Auth::$org;}public static function support():bool{return false;}}
 final class AgencyPreview {public static function active():bool{return false;}}
 final class IncidentAvailability {public static function forUser():bool{return isset(ModuleRegistry::available()['incidents']);}}
 final class ModuleRegistry {public static array $off=[];public static function available():array{return array_diff_key(array_fill_keys(['hazmat','incidents','agency-procedures','eoc-coordination','emergency-response-guidebook','safety-references','operational-map'],[]),array_fill_keys(self::$off,[]));}public static function requireActive(string $id):void{if(!isset(self::available()[$id]))throw new HttpException(409,'Off');}}
 final class Request {public static array $data=[];public static function input(string $key,mixed $default=null):mixed{return self::$data[$key]??$default;}}
 final class Url {public static function to(string $path):string{return '/OPSHUB/'.$path;}}
 final class View {public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}public static function render(string $v,array $data):void{extract($data);require ROOT_PATH.'/app/Views/'.$v.'.php';}public static function renderModule(string $m,string $v,array $data):void{extract($data);require ROOT_PATH.'/modules/'.$m.'/Views/'.$v.'.php';}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));
 spl_autoload_register(static function($class){foreach(['App\\'=>ROOT_PATH.'/app/','Modules\\AgencyProcedures\\'=>ROOT_PATH.'/modules/agency-procedures/src/','Modules\\Hazmat\\'=>ROOT_PATH.'/modules/hazmat/src/'] as $prefix=>$base)if(str_starts_with($class,$prefix)){$f=$base.str_replace('\\','/',substr($class,strlen($prefix))).'.php';if(is_file($f))require $f;}});
 use App\Core\{Auth,Database,HubSearch,ModuleRegistry,Request};
 $mysql=in_array('--mysql',$argv,true);$admin=null;$database=null;
 if($mysql){$admin=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$database='ema_smoke_hazmat_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$database.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$database.';charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);$pdo->exec("SET timestamp=1792065600");}
 else{$sqliteClass=class_exists('Pdo\\Sqlite')?'Pdo\\Sqlite':PDO::class;$pdo=new $sqliteClass('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$register=static function($name,$fn)use($pdo){if(method_exists($pdo,'createFunction'))$pdo->createFunction($name,$fn);else $pdo->sqliteCreateFunction($name,$fn);};$register('NOW',static fn()=>'2026-10-15 12:00:00');$register('LOCATE',static fn($q,$s)=>($n=mb_stripos((string)$s,(string)$q))===false?0:$n+1);$register('JSON_UNQUOTE',static fn($s)=>$s);}
 Database::$pdo=$pdo;
 try{
 $pdo->exec("CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INT); INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1),(3,'Hidden agency',1);
 CREATE TABLE app_settings(setting_key VARCHAR(100),setting_value VARCHAR(100));INSERT INTO app_settings VALUES('installation.agency_id','1');
 CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,can_view_incidents INT,can_view_restricted INT); INSERT INTO user_organizations VALUES(1,1,1,1,0),(1,2,1,1,0);
 CREATE TABLE incidents(id INT,organization_id INT,name TEXT,incident_number TEXT,is_restricted INT,voided_at TEXT,opened_at TEXT);
 INSERT INTO incidents VALUES(1,1,'Needle own','A1',0,NULL,'2026-10-15'),(2,2,'Needle shared','B1',0,NULL,'2026-10-15'),(3,3,'Needle hidden','C1',0,NULL,'2026-10-15'),(4,1,'Needle restricted','A2',1,NULL,'2026-10-15'),(5,1,'Needle void','A3',0,'2026-10-15','2026-10-15'),(6,3,'Needle revoked','C2',0,NULL,'2026-10-15'),(7,3,'Needle expired','C3',0,NULL,'2026-10-15');
 CREATE TABLE incident_shares(incident_id INT,organization_id INT,revoked_at TEXT,expires_at TEXT);INSERT INTO incident_shares VALUES(2,1,NULL,NULL),(6,1,'2026-10-14',NULL),(7,1,NULL,'2026-10-14');
 CREATE TABLE eoc_activations(id INT,organization_id INT,name TEXT,voided_at TEXT,activated_at TEXT);INSERT INTO eoc_activations VALUES(1,1,'Needle activation',NULL,'2026-10-15'),(2,2,'Needle other activation',NULL,'2026-10-15');
 CREATE TABLE help_local_procedures(id INTEGER PRIMARY KEY,organization_id INT,title TEXT,body TEXT,summary TEXT,tags TEXT,document_code TEXT,visibility TEXT,status TEXT,approved_revision_number INT);
 CREATE TABLE document_library_revisions(document_id INT,revision_number INT,title TEXT,body TEXT,metadata_json TEXT);
 CREATE TABLE erg_editions(id INT,is_enabled INT);INSERT INTO erg_editions VALUES(1,1),(2,0);
 CREATE TABLE erg_materials(id INT,edition_id INT,material_name TEXT,un_na_number TEXT,guide_number INT,is_enabled INT);INSERT INTO erg_materials VALUES(1,1,'Needle chemical','1234',111,1),(2,2,'Needle old','9999',222,1);
 CREATE TABLE safety_reference_catalogs(id INT,is_enabled INT);INSERT INTO safety_reference_catalogs VALUES(1,1);
 CREATE TABLE safety_references(id INT,catalog_id INT,title TEXT,cas_number TEXT,keywords TEXT,analytes TEXT,is_enabled INT);INSERT INTO safety_references VALUES(1,1,'Needle safety','12-34-5','Test','',1);");
 $checks=0;$check=static function($ok,$why)use(&$checks){if(!$ok)throw new RuntimeException($why);$checks++;};$reject=static function($fn,$why)use($check){try{$fn();}catch(App\Core\HttpException){$check(true,$why);return;}$check(false,$why);};
 $insert=$pdo->prepare('INSERT INTO help_local_procedures VALUES(?,?,?,?,?,?,?,?,?,?)');
 foreach([[1,1,'Secret draft title','DraftOnlyLeak','','','D1','restricted','under_review',1],[2,1,'Needle private','secret','','','D2','restricted','approved',null],[3,2,'Needle other document','','','','D3','organization','approved',null],[4,1,'Needle draft','','','','D4','organization','draft',null],[5,1,'Needle public working copy','','','','D5','organization','under_review',1]] as $r)$insert->execute($r);
 $meta=json_encode(['visibility'=>'organization','summary'=>'Needle approved summary','tags'=>'policy','document_code'=>'P1']);$q=$pdo->prepare('INSERT INTO document_library_revisions VALUES(1,1,?,?,?)');$q->execute(['Approved policy','Approved body',$meta]);
 $q=$pdo->prepare('INSERT INTO document_library_revisions VALUES(5,1,?,?,?)');$q->execute(['Needle restricted approved','',json_encode(['visibility'=>'restricted'])]);
 // More than the reader's 250-row display limit: search must still find older matches.
 for($i=10;$i<310;$i++)$insert->execute([$i,1,'Unrelated title','','','','','organization','approved',null]);
 Auth::$denied=['procedures.restricted','incidents.view_restricted'];
 $groups=HubSearch::search('Needle');$check(array_column($groups['incidents'],'id')===[1],'Only configured agency incidents, excluding restricted and void records');
 $beforeSearch=(int)$pdo->query('SELECT COUNT(*) FROM incidents')->fetchColumn();
 foreach(["' OR 1=1 --",'" UNION SELECT 1 --',"'; DELETE FROM incidents; --",'%_'] as $literal){
  $check(HubSearch::search($literal,0,'incidents')['incidents']===[],'SQL-shaped and wildcard search input remains literal');
 }
 $check((int)$pdo->query('SELECT COUNT(*) FROM incidents')->fetchColumn()===$beforeSearch,'Search cannot mutate incident rows');
 $check(array_column($groups['documents'],'id')===[1],'Approved metadata searched beyond 250 documents');$check($groups['documents'][0]['title']==='Approved policy','Approved title, not draft');
 $check(HubSearch::search('DraftOnlyLeak',0,'documents')['documents']===[],'Draft body cannot leak');
 $check(count($groups['eoc'])===1&&count($groups['erg'])===1&&count($groups['safety'])===1,'EOC scoped and enabled reference catalogs');
 $filtered=HubSearch::search('Needle',2);$check($filtered['incidents']===[]&&$filtered['documents']===[]&&!isset($filtered['erg']),'Legacy agency filter cannot reveal records or global references');
 $check(HubSearch::search('Needle',3,'incidents')['incidents']===[],'Forged agency ID cannot expand access');
 $check(HubSearch::search("' OR 1=1 --",0,'incidents')['incidents']===[],'SQL syntax treated as literal query');
 $check(count(HubSearch::search('UN1234',0,'erg')['erg'])===1,'UN number lookup');
 $check(count(HubSearch::search('111',0,'erg')['erg'])===1,'ERG guide lookup');
 $check(array_column(HubSearch::agencies(),'id')===[1],'Agency selector includes only the configured agency');
 ModuleRegistry::$off=['incidents','safety-references'];$check(!isset(HubSearch::search('Needle')['incidents'])&&!isset(HubSearch::types()['safety']),'Disabled sources absent from query and picker');ModuleRegistry::$off=[];
 Auth::$denied[]='eoc.view';$check(!isset(HubSearch::search('Needle')['eoc']),'Permission denied source not searched');
 Auth::$org=2;App\Core\AgencyScope::resetCaches();(new ReflectionProperty(Modules\AgencyProcedures\Procedures::class,'organizations'))->setValue(null,null);
 $check(array_column(HubSearch::search('Needle',0,'incidents')['incidents'],'id')===[1],'Legacy primary agency cannot switch search away from configured agency');$check(array_column(HubSearch::search('Needle',0,'documents')['documents'],'id')===[1],'Documents remain in the configured agency');
 Auth::$org=1;Auth::$admin=true;App\Core\AgencyScope::resetCaches();(new ReflectionProperty(Modules\AgencyProcedures\Procedures::class,'organizations'))->setValue(null,null);Auth::$denied=[];
 $check(count(HubSearch::search('Needle',0,'incidents')['incidents'])===2,'Administrator sees only configured agency records and omits void records');
 $reject(fn()=>HubSearch::search('Needle',-1),'Negative agency rejected');$reject(fn()=>HubSearch::search('Needle',0,'unknown'),'Unknown source rejected');
 Auth::$logged=false;$reject(fn()=>HubSearch::search('Needle'),'Login required');Auth::$logged=true;
 Request::$data=['q'=>['bad']];$reject(fn()=>(new App\Controllers\SearchController())->index(),'Array query rejected');
 Request::$data=['agency'=>'1x'];$reject(fn()=>(new App\Controllers\SearchController())->index(),'Invalid agency rejected');
 Request::$data=['q'=>'<script>alert(1)</script>'];ob_start();(new App\Controllers\SearchController())->index();$html=ob_get_clean();$check(!str_contains($html,'<script>')&&str_contains($html,'&lt;script&gt;'),'Search output escaped');
 Request::$data=['q'=>'Needle'];ob_start();(new Modules\Hazmat\Controller())->index();$hazmat=ob_get_clean();$check(str_contains($hazmat,'CAMEO Chemicals')&&str_contains($hazmat,'external website'),'External resources labeled');$check(!str_contains($hazmat,'https://cameochemicals.noaa.gov/?'),'Query not sent externally');


 $check(!str_contains($hazmat,'<iframe'),'No external report loaded before explicit selection');
 Request::$data=['unna'=>'NA 1017'];ob_start();(new Modules\Hazmat\Controller())->index();$report=ob_get_clean();$check(str_contains($report,'src="https://cameochemicals.noaa.gov/report?key=UN1017"')&&str_contains($report,'Open separately / print'),'Validated UN/NA report and fallback');$check(str_contains($report,'referrerpolicy="no-referrer"')&&str_contains($report,'sandbox='),'External report has isolation and referrer controls');
 foreach(['https://localhost/','1017&key=CH1','101','10170','<script>'] as $bad){Request::$data=['unna'=>$bad];$reject(fn()=>(new Modules\Hazmat\Controller())->index(),'Invalid external report input rejected');}
 Request::$data=['unna'=>['1017']];$reject(fn()=>(new Modules\Hazmat\Controller())->index(),'Array UN number rejected');Request::$data=['q'=>'Needle'];
 $check(str_contains($hazmat,'Documents and policies')&&str_contains($hazmat,'Approved policy'),'HazMat searches approved agency documents');
 Auth::$admin=false;Auth::$org=1;Auth::$denied=['procedures.restricted'];App\Core\AgencyScope::resetCaches();(new ReflectionProperty(Modules\AgencyProcedures\Procedures::class,'organizations'))->setValue(null,null);
 ob_start();(new Modules\Hazmat\Controller())->index();$agencyHazmat=ob_get_clean();$check(!str_contains($agencyHazmat,'Needle other document')&&!str_contains($agencyHazmat,'Needle restricted approved')&&!str_contains($agencyHazmat,'Secret draft title'),'HazMat document matches retain agency and approved visibility');
 Auth::$denied[]='procedures.view';ob_start();(new Modules\Hazmat\Controller())->index();$noDocuments=ob_get_clean();$check(!str_contains($noDocuments,'Documents and policies')&&!str_contains($noDocuments,'Open Document Library'),'No library results or shortcut without permission');Auth::$denied=[];
 $pathActive=static fn($paths)=>false;$resourceNavigation=[['module_id'=>'hazmat','url'=>'hazmat','label'=>'HazMat'],['module_id'=>'safety-references','url'=>'safety-references','label'=>'NIOSH'],['module_id'=>'emergency-response-guidebook','url'=>'erg','label'=>'ERG']];$documentNavigation=[['module_id'=>'agency-procedures']];
 ob_start();require ROOT_PATH.'/app/Views/partials/reference-navigation.php';$nav=ob_get_clean();$check(str_contains($nav,'>HazMat</a>')&&str_contains($nav,'>Document Library</a>')&&!str_contains($nav,'>Resources<'),'Separate HazMat and Document Library entries');$check(str_contains($nav,'MOUs and agreements')&&str_contains($nav,'procedures/policies-procedures')&&!str_contains($nav,'href="/OPSHUB/erg"'),'Document categories and no duplicate chemical links');
 $resourceNavigation=array_slice($resourceNavigation,1);$documentNavigation=[];ob_start();require ROOT_PATH.'/app/Views/partials/reference-navigation.php';$fallback=ob_get_clean();$check(str_contains($fallback,'>NIOSH</a>')&&!str_contains($fallback,'>Document Library</a>'),'Existing references remain reachable without HazMat; unavailable library hidden');
 ModuleRegistry::$off=['operational-map'];ob_start();(new Modules\Hazmat\Controller())->index();$limited=ob_get_clean();$check(!str_contains($limited,'href="/OPSHUB/operational-map'),'Disabled map links hidden');ModuleRegistry::$off=['hazmat'];$reject(fn()=>(new Modules\Hazmat\Controller())->index(),'Disabled HazMat rejected');ModuleRegistry::$off=[];Auth::$denied=['hazmat.view'];$reject(fn()=>(new Modules\Hazmat\Controller())->index(),'HazMat permission required');

 $pdo->exec("ALTER TABLE help_local_procedures ADD COLUMN document_type VARCHAR(30) DEFAULT 'plan';ALTER TABLE help_local_procedures ADD COLUMN revision INT DEFAULT 1;UPDATE help_local_procedures SET document_type='form' WHERE id=3;UPDATE help_local_procedures SET document_type='procedure' WHERE id=1;");
 $meta=json_encode(['visibility'=>'organization','document_type'=>'policy']);$q=$pdo->prepare('UPDATE document_library_revisions SET metadata_json=? WHERE document_id=1');$q->execute([$meta]);
 $pdo->exec("INSERT INTO help_local_procedures(id,organization_id,title,body,visibility,status,document_type,revision) VALUES(500,1,'Existing form','', 'organization','approved','form',1),(501,1,'Existing procedure','','organization','approved','procedure',1),(502,1,'Existing checklist','','organization','approved','checklist',1),(503,1,'Old deleted form','','organization','deleted','form',1)");
 Auth::$admin=false;Auth::$org=1;Auth::$denied=['procedures.restricted'];App\Core\AgencyScope::resetCaches();(new ReflectionProperty(Modules\AgencyProcedures\Procedures::class,'organizations'))->setValue(null,null);
 $forms=Modules\AgencyProcedures\Procedures::sectionPage(['form'],'',1);$check(array_column($forms['rows'],'id')===[500],'Forms page includes existing own form, excludes other agency and deleted');
 $policies=Modules\AgencyProcedures\Procedures::sectionPage(['policy','procedure'],'',1);$check(array_column($policies['rows'],'id')===[501,1]&&$policies['rows'][1]['title']==='Approved policy','Combined policy/procedure page uses approved revision');
 $plans=Modules\AgencyProcedures\Procedures::sectionPage(['plan'],'',2);$check(count($plans['rows'])===20&&$plans['pages']>12,'Section pagination covers more than 250 records');
 $manager=Modules\AgencyProcedures\Procedures::sectionPage(['plan'],'Needle',1,true);$check(in_array(4,array_column($manager['rows'],'id'),true)&&!in_array(5,array_column($manager['rows'],'id'),true),'Managers see drafts while approved restricted visibility stays enforced');
 $controller=new Modules\AgencyProcedures\Controllers\SectionController();Request::$data=[];foreach(['forms'=>'Forms and templates','plans'=>'Plans','policies'=>'Policies and procedures','checklists'=>'Checklists'] as $method=>$label){ob_start();$controller->$method();$sectionHtml=ob_get_clean();$check(str_contains($sectionHtml,'<h1 class="h2">'.$label.'</h1>'),'Named section renders');if(isset($argv[1])&&$argv[1]!=='--mysql'){if(!is_dir($argv[1]))mkdir($argv[1],0777,true);file_put_contents($argv[1].'/section-'.$method.'.html',$sectionHtml);}}
 Request::$data=['q'=>'NoSuchDocument'];ob_start();$controller->forms();$emptySection=ob_get_clean();$check(str_contains($emptySection,'No accessible forms and templates')&&str_contains($emptySection,'Previously entered documents appear automatically'),'Empty section explains how existing documents appear');Request::$data=[];
 $check(!str_contains($nav,'SOP')&&substr_count($nav,'Policies and procedures')===1,'Combined navigation removes SOP label');
 Request::$data=['q'=>['bad']];$reject(fn()=>$controller->forms(),'Section array input rejected');Request::$data=[];Auth::$denied=['procedures.view'];$reject(fn()=>$controller->forms(),'Section viewing permission required');Auth::$denied=[];
 // More than two result pages per source, with invisible matches interleaved before limiting.
 $needle='Paged & <sample>';
 $insIncident=$pdo->prepare('INSERT INTO incidents VALUES(?,?,?,?,?,?,?)');
 $insEoc=$pdo->prepare('INSERT INTO eoc_activations VALUES(?,?,?,?,?)');
 $insDoc=$pdo->prepare('INSERT INTO help_local_procedures(id,organization_id,title,visibility,status) VALUES(?,?,?,?,?)');
 $insErg=$pdo->prepare('INSERT INTO erg_materials VALUES(?,?,?,?,?,?)');
 $insSafety=$pdo->prepare('INSERT INTO safety_references VALUES(?,?,?,?,?,?,?)');
 for($id=1000;$id<1106;$id++){
  $title=$needle.' '.str_repeat('LongName',12).' '.$id;
  $insIncident->execute([$id,1,$title,'INC-'.$id,0,null,'2026-11-17']);
  $insEoc->execute([$id,1,$title,null,'2026-11-17']);
  $insDoc->execute([$id,1,$title,'organization','approved']);
  $insErg->execute([$id,1,$title,(string)$id,111,1]);
  $insSafety->execute([$id,1,$title,'12-34-5','','',1]);
  $hidden=$id+1000;
  $insIncident->execute([$hidden,2,$title,'HIDDEN',0,null,'2026-11-18']);
  $insEoc->execute([$hidden,2,$title,null,'2026-11-18']);
  $insDoc->execute([$hidden,1,$title,'organization','draft']);
  $insErg->execute([$hidden,2,$title,(string)$hidden,111,1]);
  $insSafety->execute([$hidden,1,$title,'12-34-5','','',0]);
 }
 foreach(array_keys(HubSearch::TYPES) as $source){
  $seen=[];
  foreach([1=>51,2=>51,3=>6,4=>0] as $number=>$expected){
   $rows=HubSearch::search($needle,0,$source,$number)[$source];
   $check(count($rows)===$expected,$source.' bounded page '.$number);
   $seen=[...$seen,...array_column(array_slice($rows,0,50),'id')];
  }
  $check(count(array_unique($seen))===106&&min($seen)===1000&&max($seen)===1105,$source.' pages have no missing, duplicate or hidden records');
 }
 foreach([['page'=>['2']],['page'=>'0'],['page'=>'-1'],['page'=>'1x'],['page'=>'1.5'],['page'=>'1001'],['page'=>'999999999999999999999'],['page'=>'2','type'=>'']] as $bad){Request::$data=['q'=>$needle,'type'=>'incidents',...$bad];$reject(fn()=>(new App\Controllers\SearchController())->index(),'Malformed or unbounded page rejected');}
 $reject(fn()=>HubSearch::search($needle,0,'incidents',0),'Direct invalid page rejected');
 $reject(fn()=>Modules\AgencyProcedures\Procedures::search($needle,0,1001),'Document direct unbounded page rejected');
 Auth::$denied=['incidents.view'];$check(HubSearch::search($needle,0,'incidents',2)===[],'Later pages recheck source permission');Auth::$denied=[];
 ModuleRegistry::$off=['eoc-coordination'];$check(HubSearch::search($needle,0,'eoc',2)===[],'Later pages recheck module activation');ModuleRegistry::$off=[];
 $check(HubSearch::search($needle,2,'documents',2)['documents']===[],'Later document pages cannot reveal foreign records');
 foreach(['all'=>['type'=>'','page'=>'1'],'middle'=>['type'=>'incidents','page'=>'2'],'last'=>['type'=>'incidents','page'=>'3'],'empty'=>['type'=>'incidents','page'=>'4'],'limit'=>['type'=>'incidents','page'=>'1000']] as $fixture=>$params){
  Request::$data=['q'=>$needle,...$params];ob_start();(new App\Controllers\SearchController())->index();$pagedHtml=ob_get_clean();
  $check(!str_contains($pagedHtml,'<sample>')&&str_contains($pagedHtml,'&lt;sample&gt;'),'Paged output is escaped');
  if($fixture==='middle'){$check(str_contains($pagedHtml,'page=1')&&str_contains($pagedHtml,'page=3')&&str_contains($pagedHtml,'q=Paged%20%26%20%3Csample%3E'),'Previous/next preserve escaped query and category');$check(substr_count($pagedHtml,'class="list-group-item text-break"')===50,'Displayed page is 50 rows, excluding lookahead');}
  if($fixture==='last')$check(str_contains($pagedHtml,'rel="prev"')&&!str_contains($pagedHtml,'rel="next"'),'Final partial page has previous without next');
  if($fixture==='empty')$check(str_contains($pagedHtml,'No accessible matches on this page')&&str_contains($pagedHtml,'rel="prev"'),'Out-of-range page keeps backward navigation');
  if(isset($argv[1])&&$argv[1]!=='--mysql')file_put_contents($argv[1].'/pagination-'.$fixture.'.html',$pagedHtml);
 }
 if($mysql){$pdo->exec("CREATE TABLE permissions(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(190),slug VARCHAR(190) UNIQUE,description TEXT);CREATE TABLE roles(id INT PRIMARY KEY,slug VARCHAR(100));CREATE TABLE role_permissions(role_id INT,permission_id INT,PRIMARY KEY(role_id,permission_id));INSERT INTO roles VALUES(1,'system-admin'),(2,'agency-admin'),(3,'viewer');");for($pass=0;$pass<2;$pass++)foreach(explode(';',file_get_contents(ROOT_PATH.'/modules/hazmat/migrations/001_hazmat_permissions.sql')) as $sql)if(trim($sql)!=='')$pdo->exec($sql);$check((int)$pdo->query('SELECT COUNT(*) FROM role_permissions')->fetchColumn()===2,'HazMat migration is retry-safe and grants only admin templates');}
 if(isset($argv[1])&&$argv[1]!=='--mysql'){if(!is_dir($argv[1]))mkdir($argv[1],0777,true);file_put_contents($argv[1].'/search.html',$html);file_put_contents($argv[1].'/hazmat.html',$hazmat);file_put_contents($argv[1].'/cameo-report.html',$report);}
 echo "$checks HazMat / hub search checks passed (".($mysql?'MySQL':'SQLite')."). No hosted or provider data changed.\n";
 }finally{if($admin&&$database)$admin->exec('DROP DATABASE `'.$database.'`');}
}
