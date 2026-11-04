<?php
declare(strict_types=1);
namespace App\Core {
    final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    final class Migrations {const APP_VERSION='1.3.57';}
    final class Session {public static function get(string $key):mixed{return null;}}
    final class ErrorHandler {public static function log(\Throwable $error,string $context):void{throw $error;}}
    final class AgencyWorkspace {public static function effectiveUser(array $user):array{return $user;}public static function canManage(int $id):bool{return $id===1;}public static function ready():bool{return false;}}
    final class AgencyPreview {public static function effectiveUser(array $user):array{return $user;}}
    final class SingleAgencyMode {public static function enabled():bool{return false;}}
    final class Csrf {public static function verify():void{if(($_POST['_csrf']??'')!=='fixture')throw new HttpException(419,'CSRF');}public static function field():string{return '';}}
    final class Url {public static function to(string $path):string{return '/hub/'.$path;}}
}
namespace {
    if(PHP_SAPI!=='cli')exit(2);
    $source=dirname(__DIR__,2);$temp=sys_get_temp_dir().'/opshub-epcr-retirement-'.bin2hex(random_bytes(6));mkdir($temp,0700);define('ROOT_PATH',$temp);
    foreach(['Auth','AgencyModules','HttpException','InstallationBoundary','ModuleRegistry','Request','View'] as $name)require $source.'/app/Core/'.$name.'.php';
    require $source.'/app/Controllers/AgencyAdminController.php';
    use App\Core\{Auth,AgencyModules,Database,HttpException,InstallationBoundary,ModuleRegistry};
    $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;$pdo->sqliteCreateFunction('NOW',static fn()=>'2026-11-04 12:00:00');
    $pdo->exec("CREATE TABLE modules(module_id TEXT PRIMARY KEY,is_enabled INT,updated_at TEXT);INSERT INTO modules VALUES('epcr',1,NULL),('ordinary',1,NULL);
        CREATE TABLE agency_module_preferences(organization_id INT,module_id TEXT,is_enabled INT,updated_at TEXT);INSERT INTO agency_module_preferences VALUES(1,'epcr',1,NULL),(1,'ordinary',1,NULL);
        CREATE TABLE epcr_drafts(id INT,run_number TEXT);INSERT INTO epcr_drafts VALUES(9,'Retained draft');
        CREATE TABLE reporting_system_entities(reporting_system TEXT,state_reporting_id TEXT);INSERT INTO reporting_system_entities VALUES('epcr','Retained identifier');
        CREATE TABLE audit_logs(id INT,message TEXT);INSERT INTO audit_logs VALUES(1,'Retained audit');
        CREATE TABLE organizations(id INT,is_active INT);INSERT INTO organizations VALUES(1,1);");
    $checks=0;$check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
    try {
        // Simulate an old upload-only server with its enabled manifest and executable files intact.
        foreach(['epcr','ordinary'] as $id){mkdir($temp.'/modules/'.$id,0700,true);file_put_contents($temp.'/modules/'.$id.'/module.json',json_encode(['id'=>$id,'name'=>$id,'version'=>'1.0.0','namespace'=>'Fixture\\'.ucfirst($id).'\\','dependencies'=>[]]));}
        foreach(['bootstrap.php','routes.php','navigation.php'] as $file)file_put_contents($temp.'/modules/epcr/'.$file,'<?php throw new RuntimeException("Retired module executed");');
        $check(ModuleRegistry::get('epcr')===null,'Old manifest must be ignored despite enabled DB state');
        $check(!isset(ModuleRegistry::catalog()['epcr'])&&!isset(ModuleRegistry::enabled()['epcr']),'No setup/admin/health catalog entry');
        ModuleRegistry::boot();$check(ModuleRegistry::routes()===[],'No retired routes loaded');
        $check(ModuleRegistry::navigation()===[],'No retired navigation loaded');
        $check(isset(ModuleRegistry::enabled()['ordinary']),'Unrelated enabled module is preserved');
        foreach(['epcr.view','epcr.manage','epcr.future'] as $permission){$check(InstallationBoundary::retiredPermission($permission),'Permission retired');$check(!Auth::can($permission)&&!Auth::hasAssignedPermission($permission),'Retired permissions denied before role/admin shortcuts');}
        $check(!InstallationBoundary::retiredPermission('neris_reports.view'),'NERIS permission unchanged');
        $check(!AgencyModules::allows('epcr',1)&&!AgencyModules::allows('epcr',0)&&!AgencyModules::forUser('epcr'),'No agency or administrator availability');
        (new ReflectionProperty(Auth::class,'user'))->setValue(null,['id'=>1,'organization_id'=>1]);(new ReflectionProperty(Auth::class,'systemAdmin'))->setValue(null,[1=>true]);
        foreach(['/epcr','/epcr/new','/epcr/view','/epcr/edit','/epcr/save','/epcr/delete'] as $path){try{InstallationBoundary::guard($path);throw new RuntimeException('Route accepted');}catch(HttpException $error){$check($error->status===410,'Retired route denied');}}
        $check(!InstallationBoundary::retired('/epcra')&&!InstallationBoundary::retired('/incidents'),'Unrelated paths unchanged');
        $_POST=['_csrf'=>'fixture','action'=>'save-epcr-identity','epcr_agency_id'=>'Unwanted replacement'];
        try{(new App\Controllers\AgencyAdminController())->save();throw new RuntimeException('Saved retired identity');}catch(HttpException $error){$check($error->status===410,'Legacy save action rejected');}
        $_POST['_csrf']='wrong';try{(new App\Controllers\AgencyAdminController())->save();throw new RuntimeException('CSRF accepted');}catch(HttpException $error){$check($error->status===419,'CSRF remains enforced');}
        $pdo->exec(file_get_contents($source.'/database/migrations/116_retire_epcr.sql'));$pdo->exec(file_get_contents($source.'/database/migrations/116_retire_epcr.sql'));
        $check((int)$pdo->query("SELECT is_enabled FROM modules WHERE module_id='epcr'")->fetchColumn()===0,'Legacy module flag disabled idempotently');
        $check((int)$pdo->query("SELECT is_enabled FROM agency_module_preferences WHERE module_id='epcr'")->fetchColumn()===0,'Legacy agency flag disabled');
        $check((int)$pdo->query("SELECT is_enabled FROM modules WHERE module_id='ordinary'")->fetchColumn()===1,'Other activation flag preserved');
        foreach(['epcr_drafts'=>'Retained draft','reporting_system_entities'=>'Retained identifier','audit_logs'=>'Retained audit'] as $table=>$value){$row=$pdo->query('SELECT * FROM '.$table)->fetch();$check(in_array($value,$row,true),'Legacy data preserved');}
        $guides=require $source.'/modules/help-center/guides.php';$check(!array_filter($guides,static fn($guide)=>str_starts_with($guide['permission']??'','epcr.')),'No ePCR Help guide');
        $organization=['name'=>'Test Agency'];$nerisModuleEnabled=true;$nerisIdentity=[];ob_start();require $source.'/app/Views/admin/agency-reporting-identity.php';$html=ob_get_clean();$check(!str_contains(strtolower($html),'epcr')&&str_contains($html,'NERIS Entity ID'),'Reporting form retains NERIS only');
        echo "PASS $checks ePCR retirement checks, including leftover server code, real permission/route/controller denials, and SQLite migration/data preservation. Native MySQL/hosted acceptance remains separate.\n";
    }finally{
        $real=realpath($temp);if($real&&str_starts_with($real,realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR.'opshub-epcr-retirement-')){$items=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($real,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);foreach($items as $item){if($item->isDir()&&!$item->isLink())rmdir($item->getPathname());else unlink($item->getPathname());}rmdir($real);}
    }
}
