<?php
declare(strict_types=1);
namespace App\Core {
    class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    class Auth {public static bool $login=true,$admin=true;public static ?array $user=null;public static function requireLogin():void{if(!self::$login)throw new HttpException(401,'Login');}public static function realUser():array{return self::$user??['id'=>1,'password_hash'=>'test'];}public static function isSystemAdmin($id=null):bool{return self::$admin;}}
    class AgencyPreview {public static bool $active=false;public static function active():bool{return self::$active;}}
    class AgencyWorkspace {public static bool $active=false;public static function support():bool{return self::$active;}}
    class Csrf {public static bool $valid=false;public static function verify():void{if(!self::$valid)throw new HttpException(419,'CSRF');}}
    class Request {public static array $values=[];public static function input($k,$d=null){return self::$values[$k]??($k==='run'?'synthetic':$d);}}
    class Session {public static array $values=[];public static function get($k,$d=null){return self::$values[$k]??$d;}public static function put($k,$v){self::$values[$k]=$v;}public static function flash($k,$v){self::$values['flash:'.$k]=$v;}}
    class Passkeys {public static function verifiedFor($user,$recent){throw new \RuntimeException('Unexpected extra passkey verification');}}
    class ApplicationUpdateNotice {public static function current(int $userId):array{return ['available'=>true,'build'=>3];}}
    class ApplicationUpdateQueue {
        public static array $calls=[];
        public static function assertNoPending():void{}
        public static function stage(...$args){self::$calls[]='stage';}
        public static function begin(...$args){self::$calls[]='begin';}
        public static function step(...$args){self::$calls[]='step';return ['phase'=>'complete'];}
        public static function cancel(...$args){self::$calls[]='cancel';}
    }
    class TwoFactor {public static function recentlyVerified($user){throw new \RuntimeException('Unexpected extra authenticator verification');}}
    class Url {public static function redirect($path){throw new \RuntimeException('fixture redirect');}}
}
namespace App\Updates {
    class Setup {public static function prepare($owner){throw new \RuntimeException('Injected storage permission error');}}
    class Service {
        public static array $run=['id'=>'synthetic','phase'=>'staged','copy_index'=>1,'migration_index'=>0,'manifest'=>['files'=>[['path'=>'app/example.php']]]];
        public static array $actions=[];
        public static function active(){return self::$run;}
        public static function action($action,$id,$owner){self::$actions[]=$action;if($action==='begin')self::$run['phase']='backup';if($action==='step')self::$run['phase']='copy';return self::$run;}
    }
}
namespace {
    require dirname(__DIR__,2).'/app/Controllers/ApplicationUpdateController.php';$count=0;
    foreach(['index','notice','setup','source','check','schedule','stage','stageLocal','begin','step','cancel','queueStage','queueBegin','queueStep','queueCancel'] as $method)foreach(['anonymous','nonadmin','preview','support'] as $case){
        App\Core\Auth::$login=$case!=='anonymous';App\Core\Auth::$admin=$case!=='nonadmin';App\Core\AgencyPreview::$active=$case==='preview';App\Core\AgencyWorkspace::$active=$case==='support';
        try{(new App\Controllers\ApplicationUpdateController())->$method();throw new RuntimeException('Access was granted');}catch(App\Core\HttpException $e){if(!in_array($e->status,[401,403],true))throw $e;$count++;}
    }
    App\Core\Auth::$login=App\Core\Auth::$admin=true;App\Core\AgencyPreview::$active=App\Core\AgencyWorkspace::$active=false;
    foreach(['setup','source','check','schedule','stage','stageLocal','begin','step','cancel','queueStage','queueBegin','queueStep','queueCancel'] as $method)try{(new App\Controllers\ApplicationUpdateController())->$method();throw new RuntimeException('Missing CSRF accepted');}catch(App\Core\HttpException $e){if($e->status!==419)throw $e;$count++;}
    App\Core\Csrf::$valid=true;try{(new App\Controllers\ApplicationUpdateController())->step();throw new RuntimeException('Missing run approval accepted');}catch(App\Core\HttpException $e){if($e->status!==403)throw $e;$count++;}
    $controller=new App\Controllers\ApplicationUpdateController();
    try{$controller->queueStep();throw new RuntimeException('Unapproved queue advanced');}catch(App\Core\HttpException $e){if($e->status!==403)throw $e;$count++;}
    ob_start();$controller->notice();$notice=json_decode(ob_get_clean(),true,16,JSON_THROW_ON_ERROR);
    if($notice!==['available'=>true,'build'=>3]||App\Updates\Service::$actions!==[])throw new RuntimeException('Read-only notifier response failed');$count++;
    $redirect=static function(callable $call):void{try{$call();throw new LogicException('Expected redirect');}catch(RuntimeException $error){if($error->getMessage()!=='fixture redirect')throw $error;}};
    App\Core\Session::$values=['update_password_attempts'=>array_fill(0,5,time())];App\Core\Request::$values=[];
    for($i=0;$i<6;$i++){
        $redirect($controller->setup(...));
        if((App\Core\Session::$values['flash:error']??'')!=='Injected storage permission error')throw new RuntimeException('Session-authorized setup did not reach storage handling');$count++;
    }
    try{$controller->begin();throw new RuntimeException('Installation confirmation not required');}catch(App\Core\HttpException $error){if($error->status!==422)throw $error;$count++;}
    if(isset(App\Core\Session::$values['application_update_grant']))throw new RuntimeException('Grant created before explicit confirmation');$count++;
    foreach(['','0','on','true',1,['1']] as $invalidReview){
        foreach(['begin','queueBegin'] as $method){
            App\Core\Request::$values=['reviewed_update'=>$invalidReview,'queue'=>'queue-fixture','confirmation'=>'INSTALL UPDATES'];
            try{$controller->$method();throw new RuntimeException('Invalid review acknowledgement accepted');}catch(App\Core\HttpException $error){if($error->status!==422)throw $error;$count++;}
            if(App\Updates\Service::$actions!==[]||App\Core\ApplicationUpdateQueue::$calls!==[]||isset(App\Core\Session::$values['application_update_grant'])||isset(App\Core\Session::$values['application_update_queue_grant']))throw new RuntimeException('Update action or grant created without a checked review acknowledgement');$count++;
        }
    }
    App\Core\Request::$values=['reviewed_update'=>'1'];$redirect($controller->begin(...));
    $grant=App\Core\Session::$values['application_update_grant'];if($grant['run']!=='synthetic'||$grant['expires']<=time()||$grant['binding']!==hash('sha256','1|test')||App\Updates\Service::$actions!==['begin'])throw new RuntimeException('Explicit administrator approval did not create a bound grant');$count++;
    ob_start();$controller->step();$response=json_decode(ob_get_clean(),true,16,JSON_THROW_ON_ERROR);if($response['phase']!=='copy')throw new RuntimeException('Approved step failed');$count++;
    foreach(['expired','other-run','changed-password','role-revoked'] as $case){
        App\Core\Session::$values['application_update_grant']=$grant;App\Core\Auth::$user=null;App\Core\Auth::$admin=true;
        if($case==='expired')App\Core\Session::$values['application_update_grant']['expires']=time()-1;
        if($case==='other-run')App\Core\Session::$values['application_update_grant']['run']='different';
        if($case==='changed-password')App\Core\Auth::$user=['id'=>1,'password_hash'=>'changed'];
        if($case==='role-revoked')App\Core\Auth::$admin=false;
        try{$controller->step();throw new RuntimeException('Invalid or unauthorized grant accepted');}catch(App\Core\HttpException $error){if($error->status!==403)throw $error;$count++;}
    }
    App\Core\Auth::$user=null;App\Core\Auth::$admin=true;App\Core\Session::$values['application_update_grant']['expires']=time()-1;
    $redirect($controller->begin(...));if(App\Core\Session::$values['application_update_grant']['expires']<=time())throw new RuntimeException('Authenticated resume did not renew explicit approval');$count++;
    $redirect($controller->cancel(...));if(end(App\Updates\Service::$actions)!=='cancel')throw new RuntimeException('Cancellation failed');$count++;
    App\Core\Request::$values=['queue'=>'queue-fixture','reviewed_update'=>'0'];
    try{$controller->queueBegin();throw new RuntimeException('Queue confirmation not required');}catch(App\Core\HttpException $e){if($e->status!==422)throw $e;$count++;}
    if(App\Core\ApplicationUpdateQueue::$calls!==[])throw new RuntimeException('Queue action ran before approval');$count++;
    App\Core\Request::$values['reviewed_update']='1';$redirect($controller->queueBegin(...));
    $queueGrant=App\Core\Session::$values['application_update_queue_grant'];
    if($queueGrant['queue']!=='queue-fixture'||$queueGrant['binding']!==hash('sha256','1|test')||$queueGrant['expires']<=time())throw new RuntimeException('Unbound queue approval');$count++;
    ob_start();$controller->queueStep();$response=json_decode(ob_get_clean(),true,16,JSON_THROW_ON_ERROR);if($response['phase']!=='complete')throw new RuntimeException('Approved queue step failed');$count++;
    foreach(['expired','other-queue','changed-password'] as $case){
        App\Core\Session::$values['application_update_queue_grant']=$queueGrant;App\Core\Auth::$user=null;
        if($case==='expired')App\Core\Session::$values['application_update_queue_grant']['expires']=time()-1;
        if($case==='other-queue')App\Core\Session::$values['application_update_queue_grant']['queue']='other';
        if($case==='changed-password')App\Core\Auth::$user=['id'=>1,'password_hash'=>'changed'];
        try{$controller->queueStep();throw new RuntimeException('Invalid queue approval accepted');}catch(App\Core\HttpException $e){if($e->status!==403)throw $e;$count++;}
    }
    echo "PASS $count actual-controller administrator/session/CSRF gates, explicit approval, retries and bound resume checks without repeated credentials. Storage and update services are synthetic.\n";
}
