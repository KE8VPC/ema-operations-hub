<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{AgencyWorkspace,Auth,Config,Csrf,Database,HttpException,Session};use App\Controllers\BackupController;
set_exception_handler(static function(Throwable $error):void{fwrite(STDERR,$error->getMessage()."\n");exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$tag=bin2hex(random_bytes(5));$org=0;$user=0;$count=0;
function actor(array $user):void{Session::put('user_id',(int)$user['id']);Session::forget('agency_workspace_id');Session::forget('agency_workspace_support');Session::forget('agency_workspace_selected');AgencyWorkspace::reset();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$user);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,null);}
function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
try{
    $pdo->prepare('INSERT INTO organizations(name,slug,is_active,created_at,updated_at) VALUES(?,?,1,NOW(),NOW())')->execute(['Backup access fixture','backup-access-'.$tag]);$org=(int)$pdo->lastInsertId();
    $pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,created_at,updated_at) VALUES(?,?,?,?,1,NOW(),NOW())')->execute([$org,'Backup agency actor','backup-'.$tag.'@example.invalid','unused']);$user=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO user_roles(user_id,role_id) SELECT ?,id FROM roles WHERE slug='agency-admin'")->execute([$user]);
    $pdo->prepare('INSERT INTO user_organizations(user_id,organization_id,is_active,can_manage_users,created_at,updated_at) VALUES(?,?,1,1,NOW(),NOW())')->execute([$user,$org]);
    $pdo->prepare("INSERT INTO agency_user_roles(user_id,organization_id,role_id,updated_at) SELECT ?,?,id,NOW() FROM roles WHERE slug='agency-admin'")->execute([$user,$org]);
    actor($pdo->query('SELECT * FROM users WHERE id='.$user)->fetch());
    $ids=array_map('intval',array_column(BackupController::agencies(),'id'));check($ids===[$org],'Agency administrator sees only managed agency');
    $controller=new BackupController();$scope=new ReflectionMethod($controller,'scope');$_POST=['organization_id'=>(string)$org];check($scope->invoke($controller)===$org,'Owned agency scope accepted');
    foreach(['site','1'] as $target){$_POST=['organization_id'=>$target];$blocked=false;try{$scope->invoke($controller);}catch(HttpException $error){$blocked=$error->status===403;}check($blocked,'Site and other-agency scope denied');}
    $_SESSION=['_csrf'=>'fixture'];$_POST=['organization_id'=>(string)$org,'_csrf'=>'wrong'];$blocked=false;try{$controller->download();}catch(HttpException $error){$blocked=$error->status===419;}check($blocked,'Backup download requires CSRF');
    $pdo->prepare('UPDATE user_organizations SET can_manage_users=0 WHERE user_id=?')->execute([$user]); $blocked=false;try{BackupController::agencies();}catch(HttpException $error){$blocked=$error->status===403;}check($blocked,'Ordinary agency membership does not grant full-data backup');
    actor($pdo->query('SELECT * FROM users WHERE id=1')->fetch());$_POST=['organization_id'=>'site'];check($scope->invoke($controller)===null,'Site Administrator may select site scope');
}finally{if($user)$pdo->exec('DELETE FROM users WHERE id='.$user);if($org)$pdo->exec('DELETE FROM organizations WHERE id='.$org);}
echo "$count backup access checks passed. No downloads or email sent.\n";
