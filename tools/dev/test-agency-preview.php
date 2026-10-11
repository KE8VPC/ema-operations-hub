<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{AgencyPreview,AgencyScope,Audit,Auth,Config,Database,HttpException,Session,SessionRegistry};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only');
Session::start();$pdo=Database::connection();$pdo->beginTransaction();$n=0;$check=static function(bool $ok,string $message)use(&$n):void{if(!$ok)throw new RuntimeException($message);$n++;};
try{
 Session::put('user_id',1);$check(SessionRegistry::register(1),'Real admin session registered');Auth::refresh();$check(Auth::isSystemAdmin(),'Baseline administrator access');
 $suffix=bin2hex(random_bytes(5));$pdo->prepare("INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(?,?,'other',1,NOW(),NOW())")->execute(['Preview fixture','preview-'.$suffix]);$org=(int)$pdo->lastInsertId();
 $pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,created_at,updated_at) VALUES(?,?,?,?,NOW(),NOW())')->execute([$org,'Preview user','preview-'.$suffix.'@example.invalid',password_hash('fixture-not-used',PASSWORD_DEFAULT)]);$target=(int)$pdo->lastInsertId();
 $pdo->prepare('INSERT INTO roles(name,slug,is_system,created_at) VALUES(?,?,0,NOW())')->execute(['Preview fixture role','preview-'.$suffix]);$role=(int)$pdo->lastInsertId();$pdo->prepare('INSERT INTO user_roles(user_id,role_id) VALUES(?,?)')->execute([$target,$role]);
 $pdo->prepare("INSERT INTO role_permissions(role_id,permission_id) SELECT ?,id FROM permissions WHERE slug IN ('agency_admin.manage','incidents.view')")->execute([$role]);
 $pdo->prepare('INSERT INTO user_organizations(user_id,organization_id,is_primary,is_active,can_view_incidents,can_manage_users,created_at,updated_at) VALUES(?,?,1,1,1,1,NOW(),NOW())')->execute([$target,$org]);
 if(\App\Core\AgencyWorkspace::ready())$pdo->prepare('INSERT INTO agency_user_roles(user_id,organization_id,role_id,updated_at) VALUES(?,?,?,NOW())')->execute([$target,$org,$role]);
 try{AgencyPreview::begin($org,1);$check(false,'Administrator target accepted');}catch(HttpException $e){$check($e->status===422,'Administrator target blocked');}
 try{AgencyPreview::begin($org+100000,$target);$check(false,'Wrong agency target accepted');}catch(HttpException $e){$check($e->status===422,'Wrong agency target blocked');}
 $csrfBefore=(string)Session::get('_csrf');AgencyPreview::begin($org,$target);
 $check((int)Auth::user()['id']===$target&&(int)Auth::realUser()['id']===1,'Effective user changes; authenticated identity preserved');
 $check(!Auth::isSystemAdmin()&&!Auth::can('modules.manage')&&Auth::can('agency_admin.manage'),'Real target permissions without administrator bypass');
 $check(AgencyScope::organizationIds()===[$org],'Membership agency scope follows target');
 $check((int)Session::get('user_id')===1&&SessionRegistry::valid(1),'Real session registry unchanged');
 $check((string)Session::get('_csrf')!==$csrfBefore,'CSRF rotated when entering preview');
 try{AgencyPreview::begin($org,$target);$check(false,'Nested preview allowed');}catch(HttpException $e){$check($e->status===403,'Nested preview blocked');}
 $_SERVER['REQUEST_METHOD']='POST';AgencyPreview::guard('/agency-admin');$check(Auth::can('agency_admin.manage')&&!Auth::can('modules.manage'),'Writes allowed within target permissions');
 AgencyPreview::guard('/admin/agency-preview/stop');$check(true,'Exit remains allowed');$_SERVER['REQUEST_METHOD']='GET';
 foreach(['/account/security','/verify-email','/agency-admin/google/callback'] as $path){try{AgencyPreview::guard($path);$check(false,'Sensitive GET allowed');}catch(HttpException $e){$check($e->status===409,'Sensitive GET blocked');}}
 Audit::log('fixture.preview_read','user',$target);$audit=$pdo->query("SELECT user_id,details FROM audit_logs WHERE action='fixture.preview_read' ORDER BY id DESC LIMIT 1")->fetch();$check((int)$audit['user_id']===1&&(int)json_decode($audit['details'],true)['agency_preview']['user_id']===$target,'Audit attribution retained for real administrator');
 $state=Session::get('agency_preview');$state['expires_at']=time()-1;Session::put('agency_preview',$state);$_SERVER['REQUEST_METHOD']='POST';try{AgencyPreview::guard('/admin/modules/activate');$check(false,'Expired preview form gained admin write');}catch(HttpException $e){$check($e->status===409,'Expired preview write fails closed');}
 $check(!AgencyPreview::active()&&Auth::isSystemAdmin(),'Expiry restores original access');
 AgencyPreview::begin($org,$target);$pdo->prepare('UPDATE users SET is_active=0 WHERE id=?')->execute([$target]);Auth::refresh();$check(!AgencyPreview::active()&&Auth::isSystemAdmin(),'Deactivated target ends preview');$pdo->prepare('UPDATE users SET is_active=1 WHERE id=?')->execute([$target]);
 Session::put('user_id',$target);SessionRegistry::register($target);Auth::refresh();try{AgencyPreview::begin($org,$target);$check(false,'Non-admin started preview');}catch(HttpException $e){$check($e->status===403,'Non-administrator cannot start preview');}
 echo $n.' agency preview identity, role, scope, read-only, expiry, session and audit checks passed.';
}finally{AgencyPreview::clear();$pdo->rollBack();Session::forget('user_id');Auth::refresh();$_SERVER['REQUEST_METHOD']='GET';}
