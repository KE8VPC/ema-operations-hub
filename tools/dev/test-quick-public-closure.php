<?php
declare(strict_types=1);
namespace App\Core {
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
 class Auth {public static bool $allowed=true;public static bool $publisher=true;public static function can($p){return self::$allowed&&($p==='mapping.import'||$p==='mapping.public_closures.manage'&&self::$publisher);}public static function requirePermission($p){if(!self::can($p))throw new HttpException(403,'Denied');}public static function user(){return ['id'=>7,'organization_id'=>1];}}
 class Csrf {public static function verify(){}}
 class AgencyScope {public static function ownsOrganization($id,$level){return $id===1;}}
 class Request {public static array $values=[];public static function input($k,$d=null){return self::$values[$k]??$d;}}
 class Database {public static \PDO $pdo;public static function connection(){return self::$pdo;}}
 class Audit {public static array $events=[];public static function log(...$args){self::$events[]=$args;}}
 class Session {public static function flash(...$args){}}
 class Redirect extends \RuntimeException{}
 class Url {public static function redirect($p){throw new Redirect($p);}}
}
namespace Modules\OperationalMap {class MapData {public static function uuid(){return bin2hex(random_bytes(16));}}}
namespace {
require dirname(__DIR__,2).'/modules/operational-map/src/RoadClosurePublication.php';require dirname(__DIR__,2).'/modules/operational-map/src/Controllers/RoadClosureController.php';
class FixtureDb extends \Pdo\Sqlite {
 public function prepare(string $query,array $options=[]):PDOStatement|false{$query=str_replace(' FOR UPDATE','',$query);if(str_contains($query,'ON DUPLICATE KEY UPDATE')){$query=str_replace('ON DUPLICATE KEY UPDATE','ON CONFLICT(feature_id) DO UPDATE SET',$query);$query=preg_replace('/VALUES\((\w+)\)/','excluded.$1',$query);}return parent::prepare($query,$options);}
 public function query(string $query,?int $fetchMode=null,mixed ...$fetchModeArgs):PDOStatement|false{if(str_contains($query,'information_schema.TABLES'))$query='SELECT 1';return $fetchMode===null?parent::query($query):parent::query($query,$fetchMode,...$fetchModeArgs);}
}
$p=new FixtureDb('sqlite::memory:');$p->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$p->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);$p->createFunction('NOW',fn()=>'2026-10-06 20:00:00');App\Core\Database::$pdo=$p;
$p->exec('CREATE TABLE operational_map_collections(id INTEGER PRIMARY KEY,collection_uuid TEXT,organization_id INTEGER,incident_id INTEGER,source_import_id INTEGER,name TEXT,category TEXT,visibility TEXT,description TEXT,is_active INTEGER,created_by INTEGER,updated_by INTEGER,created_at TEXT,updated_at TEXT);CREATE TABLE operational_map_features(id INTEGER PRIMARY KEY,feature_uuid TEXT,collection_id INTEGER,organization_id INTEGER,incident_id INTEGER,name TEXT,category TEXT,geometry_type TEXT,geometry_json TEXT,properties_json TEXT,is_active INTEGER,created_by INTEGER,updated_by INTEGER,created_at TEXT,updated_at TEXT);CREATE TABLE operational_map_public_closures(id INTEGER PRIMARY KEY,feature_id INTEGER UNIQUE,status TEXT,public_title TEXT,public_description TEXT,road_name TEXT,closure_limits TEXT,direction TEXT,reason_category TEXT,detour_text TEXT,effective_at TEXT,expected_reopen_at TEXT,expires_at TEXT,last_verified_at TEXT,geometry_json TEXT,published_by INTEGER,published_at TEXT,updated_by INTEGER,updated_at TEXT,withdrawn_by INTEGER,withdrawn_at TEXT)');
$c=new Modules\OperationalMap\Controllers\RoadClosureController();$base=['organization_id'=>'1','name'=>'Main Street closed','description'=>'INTERNAL NOTE','reason'=>'Flooding','start_longitude'=>'-84.3','start_latitude'=>'40.5','end_latitude'=>'','end_longitude'=>'','effective_at'=>'2026-10-06T12:00','is_active'=>'1','publication_settings_present'=>'1','make_public'=>'1','public_description'=>'Use posted detour'];$checks=0;
function check($value,$name){global $checks;if(!$value)throw new RuntimeException($name);$checks++;}
function save($values){global $c;App\Core\Request::$values=$values;try{$c->save();}catch(App\Core\Redirect){return;}throw new RuntimeException('Save did not redirect');}
save($base);$row=$p->query('SELECT * FROM operational_map_public_closures')->fetch();check($row['status']==='published','Authorized immediate publication');check($row['public_description']==='Use posted detour'&&!str_contains(json_encode($row),'INTERNAL NOTE'),'No internal note leak');check($row['reason_category']==='Flooding','Public reason');check(json_decode($row['geometry_json'],true)['type']==='Point','Exact point published');
$edit=$base+['id'=>'1'];$edit['name']='Updated road name';save($edit);check((int)$p->query('SELECT COUNT(*) FROM operational_map_public_closures')->fetchColumn()===1&&$p->query('SELECT public_title FROM operational_map_public_closures')->fetchColumn()==='Updated road name','Update no duplicate');
$edit['make_public']='';save($edit);check($p->query('SELECT status FROM operational_map_public_closures')->fetchColumn()==='withdrawn','Uncheck withdraws');$edit['make_public']='1';save($edit);check($p->query('SELECT status FROM operational_map_public_closures')->fetchColumn()==='published','Republish');$edit['is_active']='';save($edit);check($p->query('SELECT status FROM operational_map_public_closures')->fetchColumn()==='withdrawn','Clearing withdraws even if checkbox checked');
$private=$base;$private['make_public']='';save($private);check((int)$p->query('SELECT COUNT(*) FROM operational_map_features')->fetchColumn()===2&&(int)$p->query('SELECT COUNT(*) FROM operational_map_public_closures')->fetchColumn()===1,'Private closure does not publish');
$bad=$base;$bad['organization_id']='2';App\Core\Request::$values=$bad;try{$c->save();throw new RuntimeException('Cross-agency write allowed');}catch(App\Core\HttpException $e){check($e->status===403,'Other agency denied');}
$bad=$base;$bad['public_description']=str_repeat('x',1001);App\Core\Request::$values=$bad;try{$c->save();throw new RuntimeException('Long note allowed');}catch(App\Core\HttpException $e){check($e->status===422,'Public note length');}
// A mapping editor cannot mutate the public projection, including through forged fields.
App\Core\Auth::$publisher=false;
$before=$p->query('SELECT COUNT(*) FROM operational_map_features')->fetchColumn();
foreach([['make_public'=>'1'],['publication_settings_present'=>'1']] as $fields){$attempt=$base;unset($attempt['publication_settings_present'],$attempt['make_public']);$attempt=array_merge($attempt,$fields);App\Core\Request::$values=$attempt;try{$c->save();throw new RuntimeException('Nonpublisher public write allowed');}catch(App\Core\HttpException $e){check($e->status===403,'Forged publication intent denied');}}
check($before===$p->query('SELECT COUNT(*) FROM operational_map_features')->fetchColumn(),'Denied publication makes no operational record');
$internal=$base;unset($internal['publication_settings_present'],$internal['make_public']);save($internal);check((int)$p->query('SELECT COUNT(*) FROM operational_map_features')->fetchColumn()===3,'Nonpublisher can create internal closure');
App\Core\Auth::$publisher=true;$edit['is_active']='1';save($edit);
App\Core\Auth::$publisher=false;$internalEdit=$edit;unset($internalEdit['publication_settings_present'],$internalEdit['make_public']);$internalEdit['name']='Internal renamed';$publicBefore=$p->query('SELECT * FROM operational_map_public_closures WHERE feature_id=1')->fetch();save($internalEdit);check($publicBefore===$p->query('SELECT * FROM operational_map_public_closures WHERE feature_id=1')->fetch(),'Internal edit preserves public projection exactly');
$internalEdit['is_active']='';App\Core\Request::$values=$internalEdit;try{$c->save();throw new RuntimeException('Nonpublisher cleared published closure');}catch(App\Core\HttpException $e){check($e->status===403,'Clearing published closure requires publisher');}
try{Modules\OperationalMap\RoadClosurePublication::save($p,1,false,[],7);throw new RuntimeException('Writer bypass');}catch(App\Core\HttpException $e){check($e->status===403,'Shared writer rejects nonpublisher');}
App\Core\Auth::$publisher=true;
// Roll back the internal closure as well if its public projection cannot be saved.
$p->exec("CREATE TRIGGER fail_public BEFORE INSERT ON operational_map_public_closures BEGIN SELECT RAISE(ABORT,'fixture publication failure'); END");App\Core\Request::$values=$base;try{$c->save();throw new RuntimeException('Expected write failure');}catch(PDOException){}check((int)$p->query('SELECT COUNT(*) FROM operational_map_features')->fetchColumn()===3,'Atomic save rollback');
echo "Quick public closure: $checks checks passed using an isolated SQLite adaptation of the MySQL writes.\n";
}
