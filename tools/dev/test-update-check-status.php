<?php
declare(strict_types=1);
namespace App\Core {
    final class Auth {public static bool $admin=true;public static function requireLogin():void {}public static function realUser():array{return ['id'=>1,'password_hash'=>'fixture'];}public static function isSystemAdmin(int $id):bool{return self::$admin;}}
    final class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    final class AgencyPreview {public static function active():bool{return false;}}
    final class AgencyWorkspace {public static function support():bool{return false;}}
    final class Database {public static \PDO $pdo;public static int $calls=0;public static function connection():\PDO{++self::$calls;return self::$pdo;}}
    final class Session {public static function get(string $key):mixed{return null;}}
    final class ApplicationUpdateQueue {public static function active():mixed{return null;}}
    final class LocalUpdateCatalog {public static function scan(...$args):array{return [];}}
    final class UploadedUpdateStatus {public static function describe(...$args):array{return ['state'=>'absent'];}}
    final class Url {public static function to(string $path):string{return 'https://opshub.test/customer/'.$path;}}
    final class View {
        public static array $data=[];
        public static function render(string $path,array $data,string $layout):void{self::$data=$data;}
        public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
        public static function dateTime(string $value):string{return $value;}
    }
}
namespace App\Updates {
    final class Trust {public static function json(string $data):array{return json_decode($data,true,flags:JSON_THROW_ON_ERROR);}}
    final class Gate {public static function maintenance():bool{return false;}}
    final class Service {
        public static function configured():bool{return true;}public static function mode():string{return 'server';}public static function remoteEnabled():bool{return true;}
        public static function offer():mixed{return null;}public static function active():mixed{return null;}public static function key():string{return str_repeat('x',32);}public static function floor():int{return 0;}
        public static function sourceEditable():bool{return true;}public static function selectedChannel():string{return 'stable';}public static function automaticEnabled():bool{return false;}
    }
}
namespace {
    $root=dirname(__DIR__,2);$temp=sys_get_temp_dir().'/opshub-check-status-'.bin2hex(random_bytes(6));mkdir($temp);mkdir($temp.'/app');file_put_contents($temp.'/app/release.json','{"build":2026113005,"version":"1.3.57"}');define('ROOT_PATH',$temp);
    require $root.'/app/Controllers/ApplicationUpdateController.php';
    use App\Core\{Auth,Database,HttpException,View};
    Database::$pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    Database::$pdo->exec('CREATE TABLE scheduled_jobs(job_key TEXT,is_enabled INT,last_completed_at TEXT,last_success_at TEXT,next_run_at TEXT,consecutive_failures INT,last_result TEXT)');
    $checks=0;$check=static function(bool $ok,string $why)use(&$checks):void{if(!$ok)throw new RuntimeException($why);++$checks;};
    $out=$root.'/outputs/update-check-status';if(!is_dir($out))mkdir($out,0777,true);
    try {
        foreach(['missing','never','success','failed','disabled'] as $scenario){
            Database::$pdo->exec('DELETE FROM scheduled_jobs');
            if($scenario!=='missing'){
                $completed=$scenario==='never'?null:'2026-11-30 10:00:00';$success=$scenario==='never'?null:'2026-11-30 09:00:00';
                Database::$pdo->prepare('INSERT INTO scheduled_jobs VALUES(?,?,?,?,?,?,?)')->execute(['application_update_check',$scenario==='disabled'?0:1,$completed,$success,null,$scenario==='failed'?2:0,$scenario==='failed'?'<script>not markup</script>':null]);
            }
            $before=Database::$pdo->query('SELECT total_changes()')->fetchColumn();
            (new \App\Controllers\ApplicationUpdateController())->index();
            $check($before===Database::$pdo->query('SELECT total_changes()')->fetchColumn(),'Status page must not change jobs');
            $data=View::$data;$check($data['automatic']===!in_array($scenario,['missing','disabled'],true),'Checkbox follows actual scheduled job');
            extract($data,EXTR_OVERWRITE);ob_start();require $root.'/app/Views/admin/application-update-check-status.php';$html=ob_get_clean();
            $check(str_contains($html,'https://opshub.test/customer/admin/scheduled-jobs'),'Subfolder-aware job link');
            if($scenario==='missing')$check(str_contains($html,'No scheduled release checker is registered'),'Missing job is explicit');
            if($scenario==='never')$check(substr_count($html,'Never')===2&&str_contains($html,'Due when the scheduler runs'),'Never is not success');
            if($scenario==='failed')$check(str_contains($html,'2 consecutive failures')&&str_contains($html,'&lt;script&gt;')&&!str_contains($html,'<script>'),'Failures remain visible and escaped');
            if($scenario==='disabled')$check(str_contains($html,'Not scheduled')&&str_contains($html,'2026-11-30 09:00:00'),'Disabling preserves last success');
            file_put_contents($out.'/'.$scenario.'.html','<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"></head><body><main class="container py-3">'.$html.'</main></body></html>');
        }
        Database::$pdo->exec('DROP TABLE scheduled_jobs');
        (new \App\Controllers\ApplicationUpdateController())->index();
        $data=View::$data;$check($data['checkStatusAvailable']===false&&$data['error']!==null,'Query failure is unavailable, not a missing job');
        extract($data,EXTR_OVERWRITE);ob_start();require $root.'/app/Views/admin/application-update-check-status.php';$html=ob_get_clean();
        $check(str_contains($html,'status is unavailable')&&!str_contains($html,'No scheduled release checker is registered'),'Unavailable state is explicit');
        Auth::$admin=false;$calls=Database::$calls;
        try{(new \App\Controllers\ApplicationUpdateController())->index();throw new RuntimeException('Expected access denial');}catch(HttpException $error){$check($error->status===403&&Database::$calls===$calls,'Unauthorized viewer rejected before query');}
        echo "$checks actual controller/SQLite/read-only status and template checks passed; synthetic identity/service adapters only.\n";
    } finally {unlink($temp.'/app/release.json');rmdir($temp.'/app');rmdir($temp);}
}
