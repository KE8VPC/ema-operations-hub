<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class Settings {public static string $mode='';public static function get($key,$default=''){return $key==='installation.mode'?self::$mode:($key===SiteDefaultAgency::KEY?'1':$default);}}
    class SiteDefaultAgency {const KEY='site.default_agency';}
    class Auth {public static function can($p):bool{return true;}public static bool $admin=false;public static function isSystemAdmin():bool{return self::$admin;}}
    class Url {public static function to($path):string{return '/'.$path;}}
    class Csrf {public static function field():string{return '';}}
    class View {public static function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}}
    class AgencyScope {public static array $ids=[1];public static function organizationIds():array{return self::$ids;}}
}
namespace {
    use App\Core\{AgencyScope, Auth, Database, HttpException, Settings};
    use Modules\EocCoordination\Core\StaffingDirectory;
    $root=dirname(__DIR__,2);
    require $root.'/app/Core/HttpException.php';
    require $root.'/app/Core/SingleAgencyMode.php';
    require $root.'/modules/eoc-coordination/src/Core/StaffingDirectory.php';
    $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
    $pdo->exec("CREATE TABLE organizations(id INT,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1),(3,'Inactive',0);
        CREATE TABLE users(id INT,name TEXT,is_active INT);INSERT INTO users VALUES(1,'Local',1),(2,'Unrelated',1),(3,'Dual',1),(4,'Inactive user',0),(5,'Inactive membership',1),(6,'Inactive organization',1);
        CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT);INSERT INTO user_organizations VALUES(1,1,1),(2,2,1),(3,1,1),(3,2,1),(4,1,1),(5,1,0),(6,3,1);");
    $n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
    $rows=StaffingDirectory::users();$check(array_column($rows,'id')===[3,1],'Only active local and dual members visible');
    $check(!array_key_exists('email',$rows[0]),'No email addresses exposed in directory');
    $check(StaffingDirectory::accountName(1,1)==='Local','Authorized linked account resolves');
    foreach([[2,2],[2,3],[1,4],[1,5],[3,6]] as [$org,$id]){
        try{StaffingDirectory::accountName($org,$id);throw new RuntimeException('Unrelated/inactive account resolved');}catch(HttpException $e){$check($e->status===422,'Submitted account lookup enforces same scope');}
    }
    AgencyScope::$ids=[];$check(StaffingDirectory::users()===[],'Empty scope reveals no accounts');
    try{StaffingDirectory::accountName(1,1);throw new RuntimeException('Empty scope resolved an account');}catch(HttpException $e){$check($e->status===422,'Account name lookup also requires current agency access');}
    AgencyScope::$ids=[2];$check(StaffingDirectory::users()===[],'Legacy agency scope cannot expose accounts from this installation');
    Auth::$admin=true;$check(count(StaffingDirectory::users())===2,'Administrator directory contains only configured-agency members');
    Settings::$mode='single_agency';$rows=StaffingDirectory::users();$check(array_unique(array_column($rows,'organization_id'))===[1],'Single agency constrains administrator directory');
    try{StaffingDirectory::accountName(2,2);throw new RuntimeException('Solo account lookup escaped');}catch(HttpException $e){$check($e->status===422,'Single agency lookup rejects legacy agency');}
    Settings::$mode='';Auth::$admin=false;AgencyScope::$ids=[1];$staffingUsers=StaffingDirectory::users();
    $staffingOrganizations=[['id'=>1,'name'=>'Agency A'],['id'=>2,'name'=>'Agency B']];$staffingAssignments=$periods=[];$activation=['id'=>1,'organization_id'=>1,'voided_at'=>null];
    foreach([[2,2,'Recorded external member'],[4,1,'Recorded inactive member']] as [$id,$org,$name]){
        $editingStaffing=['id'=>20,'user_id'=>$id,'organization_id'=>$org,'person_name'=>$name];
        ob_start();require $root.'/modules/eoc-coordination/Views/eoc/staffing.php';$html=ob_get_clean();
        $dom=new DOMDocument();@$dom->loadHTML($html);$xp=new DOMXPath($dom);
        $check($xp->query('//select[@name="user_id"]/option[@selected and @value="'.$id.'"]')->length===1,'Historical linked account stays selected without directory lookup');
        $check(str_contains($html,$name.' · Existing assignment'),'Existing roster name retained for historical link');
    }
    echo "$n staffing directory checks passed (real queries, SQLite, identity/scope adapters).\n";
}
