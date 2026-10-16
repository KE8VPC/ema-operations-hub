<?php
declare(strict_types=1);
namespace App\Core {
    final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    final class Auth {
        public static bool $admin=false;public static bool $restricted=false;public static bool $narratives=true;
        public static function user():array{return ['id'=>7,'organization_id'=>1];}
        public static function isSystemAdmin():bool{return self::$admin;}
        public static function can(string $permission):bool{return match($permission){'incidents.view_restricted'=>self::$restricted,'incident_narratives.view'=>self::$narratives,'reports.run_system'=>false,default=>true};}
    }
    final class AgencyWorkspace {public static function ready():bool{return true;}public static function id():int{return 1;}public static function support():bool{return false;}}
    final class IncidentAvailability {public static function forUser():bool{return true;}}
}
namespace {
    $root=dirname(__DIR__,2);
    require $root.'/app/Core/HttpException.php';
    require $root.'/app/Core/AgencyScope.php';
    require $root.'/modules/reports-analytics/src/IncidentReport.php';
    use App\Core\{Auth,Database};
    use Modules\ReportsAnalytics\IncidentReport;
    $sqlite=class_exists('Pdo\\Sqlite')?'Pdo\\Sqlite':PDO::class;
    $pdo=new $sqlite('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
    if(method_exists($pdo,'createFunction'))$pdo->createFunction('NOW',static fn()=>'2026-10-16 12:00:00');
    else $pdo->sqliteCreateFunction('NOW',static fn()=>'2026-10-16 12:00:00');
    $pdo->exec("CREATE TABLE incident_shares(incident_id INT,organization_id INT,revoked_at TEXT,expires_at TEXT);
      CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,can_view_incidents INT,can_view_restricted INT);
      INSERT INTO user_organizations VALUES(7,1,1,1,0);
      CREATE TABLE organizations(id INT,name TEXT,is_active INT,logo_file TEXT,report_header_text TEXT,report_footer_text TEXT,non_emergency_phone TEXT,contact_email TEXT,website TEXT,physical_address TEXT);
      INSERT INTO organizations(id,name,is_active) VALUES(1,'Agency A',1),(2,'Agency B',1);
      CREATE TABLE incidents(id INT,incident_number TEXT,name TEXT,organization_id INT,type_id INT,status_id INT,priority_id INT,reported_at TEXT,opened_at TEXT,closed_at TEXT,voided_at TEXT,is_restricted INT);
      INSERT INTO incidents VALUES(1,'A1','Accessible incident',1,1,1,1,'2026-10-16 12:00:00','2026-10-16 12:00:00',NULL,NULL,0);
      CREATE TABLE incident_types(id INT,name TEXT,is_active INT,sort_order INT);INSERT INTO incident_types VALUES(1,'Fire',1,1);
      CREATE TABLE incident_statuses(id INT,name TEXT,is_active INT,sort_order INT,is_closed INT);INSERT INTO incident_statuses VALUES(1,'Open',1,1,0);
      CREATE TABLE incident_priorities(id INT,name TEXT,is_active INT,level INT);INSERT INTO incident_priorities VALUES(1,'Normal',1,1);
      CREATE TABLE incident_organizations(incident_id INT,participation_type TEXT);
      CREATE TABLE incident_narratives(id INT,incident_id INT,organization_id INT,status TEXT,is_restricted INT,response_at TEXT,arrival_at TEXT,clear_at TEXT);
      INSERT INTO incident_narratives VALUES
      (1,1,1,'submitted',0,'2026-10-16 12:10:00','2026-10-16 12:20:00','2026-10-16 13:00:00'),
      (2,1,2,'submitted',1,'2026-10-16 12:01:00','2026-10-16 12:02:00','2026-10-16 15:00:00'),
      (3,1,1,'draft',0,'2026-10-16 12:00:01','2026-10-16 12:00:02','2026-10-16 18:00:00');");
    $filters=['start'=>'2026-10-16','end'=>'2026-10-16','organization_id'=>0,'type_id'=>0,'status_id'=>0,'priority_id'=>0,'chart_style'=>'bar'];
    $count=0;$check=static function(bool $ok,string $label)use(&$count):void{if(!$ok)throw new RuntimeException($label);$count++;};
    $row=static fn()=>IncidentReport::run($filters)['rows'][0];
    $assertTimes=static function(array $r,string $response,string $arrival,string $clear)use($check):void{
        $check($r['first_response_at']===$response,'First response visibility');$check($r['first_arrival_at']===$arrival,'First arrival visibility');$check($r['last_clear_at']===$clear,'Last clear visibility');
    };
    if(in_array('--observe-baseline',$argv,true))$pdo->exec("DELETE FROM incident_narratives WHERE status='draft'");
    $r=$row();
    if(in_array('--observe-baseline',$argv,true)){echo json_encode(array_intersect_key($r,array_flip(['first_response_at','first_arrival_at','last_clear_at','response_seconds']))),"\n";exit;}
    $assertTimes($r,'2026-10-16 12:10:00','2026-10-16 12:20:00','2026-10-16 13:00:00');
    $check($r['response_seconds']===600,'Derived metric excludes inaccessible times');
    Auth::$narratives=false;
    $r=$row();$check($r['first_response_at']===null&&$r['first_arrival_at']===null&&$r['last_clear_at']===null,'Report-only reader receives no narrative timestamps');
    $check(count(IncidentReport::run($filters)['rows'])===1,'Report-only reader retains incident volume');
    $pdo->exec("UPDATE incidents SET closed_at='2026-10-16 14:00:00'");
    $check($row()['total_seconds']===7200,'Incident-derived total remains available without narrative permission');
    $pdo->exec('UPDATE incidents SET closed_at=NULL');Auth::$narratives=true;
    Auth::$restricted=true;
    $assertTimes($row(),'2026-10-16 12:10:00','2026-10-16 12:20:00','2026-10-16 13:00:00');
    $pdo->exec('UPDATE user_organizations SET can_view_restricted=1');
    // A permission in the current agency does not expose another agency's restricted record.
    $assertTimes($row(),'2026-10-16 12:10:00','2026-10-16 12:20:00','2026-10-16 13:00:00');
    $pdo->exec('UPDATE incident_narratives SET organization_id=1 WHERE id=2');
    $assertTimes($row(),'2026-10-16 12:01:00','2026-10-16 12:02:00','2026-10-16 15:00:00');
    Auth::$admin=true;
    $assertTimes($row(),'2026-10-16 12:01:00','2026-10-16 12:02:00','2026-10-16 15:00:00');
    $pdo->exec("DELETE FROM incident_narratives WHERE status<>'draft'");
    $r=$row();$check($r['first_response_at']===null&&$r['first_arrival_at']===null&&$r['last_clear_at']===null,'No eligible readings remain null');
    $check($r['response_seconds']===null,'Missing timings are not zero');
    $check(count(IncidentReport::run($filters)['rows'])===1,'Incident with no eligible timing remains in volume');
    echo "$count incident report timing visibility checks passed (SQLite, mocked identity).\n";
}
