<?php
declare(strict_types=1);
namespace App\Core {
    final class SingleAgencyMode {public static function organizationId():int{return 1;}}
    final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    final class Auth {
        public static bool $allowed=true;
        public static function user():array{return ['id'=>1];}
        public static function requirePermission(string $permission):void{if(!self::$allowed)throw new HttpException(403,'Denied');}
    }
    final class AgencyScope {public static bool $allowed=true;public static function incidentCan(int $id,string $level):bool{return self::$allowed&&in_array($id,[10,11],true);}}
    final class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'Invalid CSRF');}}
    final class Request {public static array $values=[];public static function input(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}}
    final class Audit {public static array $events=[];public static function log(...$args):void{self::$events[]=$args;}}
    final class Session {public static function flash(...$args):void{}}
    final class ReviewFixtureRedirect extends \RuntimeException {}
    final class Url {public static function redirect(string $path):never{throw new ReviewFixtureRedirect($path);}}
}
namespace {
    use App\Core\{AgencyScope,Audit,Auth,Csrf,Database,HttpException,Request,ReviewFixtureRedirect};
    use Modules\Active911Cad\Controllers\CadController;

    $root=dirname(__DIR__,2);
    require $root.'/app/Core/HttpException.php';
    require $root.'/modules/active911-cad/src/EventScope.php';
    require $root.'/modules/active911-cad/src/Controllers/CadController.php';
    $pdo=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
    $schema='ema_cad_review_'.bin2hex(random_bytes(6));$pdo->exec('CREATE DATABASE `'.$schema.'`');$pdo->exec('USE `'.$schema.'`');Database::$pdo=$pdo;
    $checks=0;$check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);++$checks;};
    $controller=new CadController();
    $post=static function(string $method,array $input)use($controller):void{Request::$values=$input;try{$controller->$method();}catch(ReviewFixtureRedirect){return;}throw new RuntimeException('Expected completed review action.');};
    $deny=static function(string $method,array $input,int $status)use($post,$check,$pdo):void{try{$post($method,$input);}catch(HttpException $e){$check($e->status===$status,'Expected HTTP '.$status.' for '.$method);$check(!$pdo->inTransaction(),'Rejected review releases transaction');return;}throw new RuntimeException('Expected review rejection.');};
    try{
        $pdo->exec("CREATE TABLE organizations(id INT PRIMARY KEY,name VARCHAR(100));INSERT INTO organizations VALUES(1,'Fictional agency'),(2,'Other legacy agency');
CREATE TABLE cad_provider_profiles(id INT PRIMARY KEY,display_name VARCHAR(100));INSERT INTO cad_provider_profiles VALUES(1,'Fictional offline provider');
CREATE TABLE cad_provider_connections(id INT PRIMARY KEY,organization_id INT,connection_name VARCHAR(100),adapter_mode VARCHAR(30));INSERT INTO cad_provider_connections VALUES(1,1,'Offline fixture','offline_fixture');
CREATE TABLE cad_events(id INT PRIMARY KEY,organization_id INT,provider_profile_id INT,event_type VARCHAR(100),details TEXT,unit_text TEXT,lifecycle_state VARCHAR(30),review_state VARCHAR(30),reviewed_by INT,reviewed_at DATETIME,review_note TEXT);INSERT INTO cad_events VALUES(1,1,1,'Fictional test','No real call is represented.','TEST1','cancelled','pending',NULL,NULL,NULL),(2,2,1,'Other legacy call','Retain source',NULL,'active','pending',NULL,NULL,NULL);
CREATE TABLE cad_event_sources(id INT PRIMARY KEY,cad_event_id INT,connection_id INT);INSERT INTO cad_event_sources VALUES(1,1,1);
CREATE TABLE cad_incident_links(cad_event_id INT,incident_id INT,link_type VARCHAR(30),linked_by INT,linked_at DATETIME,unlinked_by INT,unlinked_at DATETIME,unlink_reason TEXT,PRIMARY KEY(cad_event_id,incident_id));
CREATE TABLE cad_event_actions(id INT AUTO_INCREMENT PRIMARY KEY,cad_event_id INT,incident_id INT,action_type VARCHAR(100),action_note TEXT,acted_by INT,acted_at DATETIME);
CREATE TABLE incident_activity(id INT AUTO_INCREMENT PRIMARY KEY,incident_id INT,activity_type VARCHAR(100),content TEXT,is_significant INT,is_pinned INT,created_by INT,created_at DATETIME);");
        $snapshot=static function()use($pdo):array{return [$pdo->query('SELECT * FROM cad_events ORDER BY id')->fetchAll(),$pdo->query('SELECT * FROM cad_incident_links ORDER BY cad_event_id,incident_id')->fetchAll(),$pdo->query('SELECT * FROM incident_activity ORDER BY id')->fetchAll(),$pdo->query('SELECT * FROM cad_event_actions ORDER BY id')->fetchAll()];};
        $post('link',['event_id'=>1,'incident_id'=>10,'note'=>'Fictional reviewed link']);
        $check($pdo->query('SELECT review_state FROM cad_events WHERE id=1')->fetchColumn()==='linked','Linked call state is recorded');
        $check((int)$pdo->query('SELECT COUNT(*) FROM cad_event_actions')->fetchColumn()===1,'Link has its review-history entry');
        $post('link',['event_id'=>1,'incident_id'=>11]);
        $post('unlink',['event_id'=>1,'incident_id'=>10,'reason'=>'Fictional unlink reason']);
        $check($pdo->query('SELECT review_state FROM cad_events WHERE id=1')->fetchColumn()==='linked','Another active link keeps the call linked');
        $post('unlink',['event_id'=>1,'incident_id'=>11,'reason'=>'Fictional final unlink']);
        $check($pdo->query('SELECT review_state FROM cad_events WHERE id=1')->fetchColumn()==='pending','Removing the final link returns call to pending');
        $check((int)$pdo->query('SELECT COUNT(*) FROM cad_incident_links WHERE unlinked_at IS NOT NULL')->fetchColumn()===2,'Unlink preserves original link rows');
        $deny('unlink',['event_id'=>1,'incident_id'=>11,'reason'=>'Repeated fictional unlink'],409);
        $post('link',['event_id'=>1,'incident_id'=>10]);
        $pdo->exec("CREATE TRIGGER fixture_action_failure BEFORE INSERT ON cad_event_actions FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fictional review recorder failure'");
        foreach(['link'=>['event_id'=>1,'incident_id'=>11],'unlink'=>['event_id'=>1,'incident_id'=>10,'reason'=>'Fictional failed unlink'],'applyUpdate'=>['event_id'=>1,'incident_id'=>10],'dismiss'=>['event_id'=>1,'reason'=>'Fictional failed dismissal']] as $method=>$input){
            $before=$snapshot();$audits=count(Audit::$events);$failed=false;
            try{$post($method,$input);}catch(PDOException $e){if(!str_contains($e->getMessage(),'Fictional review recorder failure'))throw $e;$failed=true;}
            $check($failed,'Injected native history failure reached '.$method);
            $check($snapshot()===$before,'Failed '.$method.' preserves links, call state, timeline and review history');
            $check(!$pdo->inTransaction(),'Failed '.$method.' rolls back');
            $check(count(Audit::$events)===$audits,'Failed '.$method.' is not logged as a successful action');
        }
        $pdo->exec('DROP TRIGGER fixture_action_failure');
        $post('applyUpdate',['event_id'=>1,'incident_id'=>10]);
        $activity=$pdo->query('SELECT * FROM incident_activity ORDER BY id DESC LIMIT 1')->fetch();
        $check($activity['activity_type']==='Significant Event'&&(int)$activity['is_significant']===1,'Reviewed cancellation retains significant timeline classification');
        $check(str_contains($activity['content'],'No real call is represented.'),'Timeline retains the reviewed source text');
        $post('dismiss',['event_id'=>1,'reason'=>'Fictional reviewed dismissal']);
        $check($pdo->query('SELECT review_state FROM cad_events WHERE id=1')->fetchColumn()==='dismissed','Dismissal succeeds with history');
        $deny('link',['event_id'=>2,'incident_id'=>10],404);
        $deny('unlink',['event_id'=>1,'incident_id'=>10,'reason'=>'No'],422);
        AgencyScope::$allowed=false;$deny('link',['event_id'=>1,'incident_id'=>10],403);AgencyScope::$allowed=true;
        Csrf::$valid=false;foreach(['link','unlink','applyUpdate','dismiss'] as $method)$deny($method,['event_id'=>1,'incident_id'=>10,'reason'=>'Fictional reason'],419);Csrf::$valid=true;
        Auth::$allowed=false;$deny('applyUpdate',['event_id'=>1,'incident_id'=>10],403);Auth::$allowed=true;
        $blocking=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$schema,'root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $blocking->beginTransaction();$blocking->query('SELECT id FROM cad_events WHERE id=1 FOR UPDATE')->fetchColumn();
        try{
            $pdo->exec('SET SESSION innodb_lock_wait_timeout=1');$before=$snapshot();$audits=count(Audit::$events);
            $deny('link',['event_id'=>1,'incident_id'=>11],409);
            $check($snapshot()===$before,'Native call-lock conflict leaves review state unchanged');
            $check(count(Audit::$events)===$audits,'Call-lock conflict is not recorded as a successful review');
        }finally{$blocking->rollBack();}
        echo "$checks Active911 reviewed-link, timeline, dismissal, history-failure rollback and access checks passed. Native disposable MySQL with fictional calls; identity/permissions are adapters.\n";
    }finally{if($pdo->inTransaction())$pdo->rollBack();$pdo->exec('DROP DATABASE `'.$schema.'`');}
}
