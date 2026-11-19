<?php
declare(strict_types=1);
namespace App\Core {
    class Database { public static \PDO $pdo; public static function connection():\PDO{return self::$pdo;} }
    class Auth { public static array $permissions=['eoc.view','eoc.print']; public static function requirePermission($p):void{if(!in_array($p,self::$permissions,true))throw new HttpException(403,'Denied');} }
    class AgencyScope { public static bool $restricted=false; public static function eocSql($alias):array{return [$alias.'.organization_id=?',[1]];} public static function canViewRestricted($id):bool{return self::$restricted;} }
    class Request { public static array $input=[]; public static function input($key,$default=null){return self::$input[$key]??$default;} }
    class Url { public static function to($path):string{return '/'.$path;} }
    class Config { public static function get($key){return 'Test report';} }
    class ReportBranding { public static function fromData($data):array{return ['report_header_text'=>'Synthetic report header','report_footer_text'=>'Synthetic report footer'];} }
    class AgencyPreview { public static function active():bool{return false;} }
    class View {
        public static array $data=[]; public static string $html='';
        public static function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
        public static function dateTime($v):string{return (string)$v;}
        public static function renderModule($module,$view,$data,$layout):void{
            if($layout!=='print')throw new \RuntimeException('Wrong layout'); self::$data=$data;
            extract($data);ob_start();require dirname(__DIR__,2).'/modules/'.$module.'/Views/'.$view.'.php';$content=ob_get_clean();
            ob_start();require dirname(__DIR__,2).'/app/Views/layouts/print.php';self::$html=ob_get_clean();
        }
    }
}
namespace {
    use App\Core\{AgencyScope,Auth,Database,HttpException,Request,View};
    require dirname(__DIR__,2).'/app/Core/HttpException.php';
    require dirname(__DIR__,2).'/modules/eoc-coordination/src/Controllers/ResourceReportController.php';
    $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
    $pdo->exec("CREATE TABLE organizations(id INT,name TEXT,logo_file TEXT);INSERT INTO organizations VALUES(1,'Synthetic agency',''),(2,'Other','');
        CREATE TABLE users(id INT,name TEXT);INSERT INTO users VALUES(1,'Synthetic operator');
        CREATE TABLE eoc_activations(id INT,organization_id INT,activation_number TEXT,name TEXT,status TEXT,record_classification TEXT,voided_at TEXT);
        INSERT INTO eoc_activations VALUES(1,1,'TEST-1','Synthetic activation','active','exercise',NULL),(2,2,'OTHER','Foreign activation','active','operational',NULL);
        CREATE TABLE operational_periods(id INT,activation_id INT,period_number INT,start_at TEXT,end_at TEXT);
        INSERT INTO operational_periods VALUES(10,1,1,'2026-11-19 08:00',NULL),(20,2,1,'2026-11-19 08:00',NULL);
        CREATE TABLE eoc_resource_requests(id INT,activation_id INT,operational_period_id INT,request_number INT,requesting_organization_id INT,supplying_organization_id INT,updated_by INT,status TEXT,sensitivity TEXT,resource_name TEXT,priority TEXT,quantity TEXT,quantity_unit TEXT,requested_by TEXT,assigned_resource TEXT,needed_at TEXT,fulfilled_at TEXT,updated_at TEXT,description TEXT,notes TEXT);");
    $insert=$pdo->prepare('INSERT INTO eoc_resource_requests VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach([[1,1,null,'requested','internal','Cases'],[2,1,10,'fulfilled','restricted','Vehicles'],[3,2,20,'requested','internal','Foreign']] as [$id,$activation,$period,$status,$sensitivity,$unit]){
        $insert->execute([$id,$activation,$period,$id,1,null,1,$status,$sensitivity,'Resource <script>alert(1)</script> '.$id,'high','2.00',$unit,'Operator','',null,null,'2026-11-19 12:00','Description & detail',str_repeat('Synthetic long status note for pagination. ',180).' END-REQUEST-'.$id]);
    }
    $controller=new Modules\EocCoordination\Controllers\ResourceReportController;
    $checks=0;$check=static function($ok,$message)use(&$checks){if(!$ok)throw new RuntimeException($message);$checks++;};
    $run=static function(array $input=[])use($controller){Request::$input=$input+['id'=>'1'];$controller->report();};
    $reject=static function(array $input,int $status)use($run,$check){try{$run($input);throw new RuntimeException('Unexpected acceptance');}catch(HttpException $e){$check($e->status===$status,'Expected HTTP '.$status);}};
    $run();$check(count(View::$data['requests'])===1,'Restricted and foreign records excluded');$check(array_sum(View::$data['counts'])===1,'Counts exclude hidden records');
    $check(!str_contains(View::$html,'<script>'),'Names escaped');$check(str_contains(View::$html,'&lt;script&gt;'),'Escaped source retained');
    foreach(['eoc.view','eoc.print'] as $permission){Auth::$permissions=[$permission];$reject([],403);}Auth::$permissions=['eoc.view','eoc.print'];
    foreach([['id'=>'2'],['id'=>'0'],['id'=>['1']]] as $input)$reject($input,404);
    foreach([['period'=>'20'],['period'=>'999999999999999999999'],['period'=>['10']],['status'=>['requested']],['status'=>"requested' OR 1=1"]] as $input)$reject($input,422);
    $run(['period'=>'10']);$check(View::$data['requests']===[],'Restricted period empty for ordinary viewer');
    AgencyScope::$restricted=true;$run(['period'=>'10','status'=>'fulfilled']);$check(array_column(View::$data['requests'],'id')===[2],'Combined filters match authorized request');
    $run(['period'=>'0']);$check(array_column(View::$data['requests'],'id')===[1],'Activation-wide filter');
    $run(['status'=>'denied']);$check(str_contains(View::$html,'No viewable resource requests'),'Empty report');
    $pdo->exec("UPDATE eoc_resource_requests SET operational_period_id=999,quantity='0',quantity_unit='' WHERE id=1;UPDATE eoc_activations SET voided_at='2026-11-19' WHERE id=1");
    $run();$check(str_contains(View::$html,'Period unavailable'),'Missing period not mislabeled');$check(str_contains(View::$html,'0 (unit not recorded)'),'Zero and missing unit retained');$check(str_contains(View::$html,'Voided activation'),'Voided activation identified');
    $check(str_contains(View::$html,'Synthetic report header')&&str_contains(View::$html,'Synthetic report footer'),'Shared report branding');
    $check((int)$pdo->query('SELECT COUNT(*) FROM eoc_resource_requests')->fetchColumn()===3,'Read-only report retains records');
    $out=dirname(__DIR__,2).'/outputs/eoc-resource-report';if(!is_dir($out))mkdir($out,0700,true);file_put_contents($out.'/report.html',View::$html);
    echo "$checks EOC resource report checks passed (SQLite queries and identity adapters; not hosted acceptance).\n";
}
