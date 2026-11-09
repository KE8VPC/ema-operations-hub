<?php
declare(strict_types=1);
namespace App\Core;

/** The configured agency is fixed; authenticated identities and member roles are preserved. */
final class AgencyWorkspace
{
 private static ?bool $ready=null;
 private static ?array $effective=null;
 public static function reset():void{self::$effective=null;}
 public static function ready():bool{return self::$ready??=ConfigurationBackup::exists(Database::connection(),'agency_user_roles');}
 public static function support():bool{return false;}
 public static function id():int{return SingleAgencyMode::organizationId();}
 public static function choices(array $real):array{return SingleAgencyMode::organizations('id,name');}
 public static function effectiveUser(array $user):array
 {
  if(AgencyPreview::active())return $user;if(self::$effective!==null&&(int)self::$effective['id']===(int)$user['id'])return self::$effective;self::$effective=null;
  // In a single-agency installation the Site Administrator is also the
  // Agency Administrator. Resolve that agency before relying on the optional
  // workspace-membership schema so this remains true on older installations.
  if(SingleAgencyMode::enabled()){
   $id=SingleAgencyMode::organizationId();if(!Auth::isSystemAdmin((int)$user['id'])&&!SingleAgencyMode::allowsUser((int)$user['id']))$id=0;$agency=null;if($id>0){$q=Database::connection()->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$agency=$q->fetch()?:null;}
   $user['organization_id']=$agency?(int)$agency['id']:null;$user['organization_name']=$agency?$agency['name']:null;return self::$effective=$user;
  }
  return $user;
 }
 public static function switchTo(int $id,bool $support=false):void
 {
  Auth::requireLogin();throw new HttpException(409,'OPSHUB supports one agency per installation. Workspace switching and agency assistance are retired.');
 }
 public static function guard(string $path):void
 {
  $legacy=Session::get('agency_workspace_support',false)||Session::get('agency_workspace_id',0);
  foreach(['agency_workspace_support','agency_workspace_id','agency_workspace_expires_at','agency_workspace_selected'] as $key)Session::forget($key);
  if($legacy&&Request::isPost())throw new HttpException(409,'Workspace switching has been retired. Reload the page before making changes.');
 }
 public static function canManage(int $id):bool
 {
  if(SingleAgencyMode::enabled()){
   if($id<=0||$id!==SingleAgencyMode::organizationId())return false;
   if(Auth::isSystemAdmin()&&!AgencyPreview::active())return true;
  }
  if(Auth::isSystemAdmin())return true;
  if($id!== (int)(Auth::user()['organization_id']??0))return false;
  if(self::support())return true;
  $q=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND can_manage_users=1');$q->execute([(int)Auth::user()['id'],$id]);return (bool)$q->fetchColumn();
 }
 public static function permissions(array $user):array
 {
  $pdo=Database::connection();$id=(int)($user['organization_id']??0);if(!$id)return [];
  // Accounts without legacy memberships use their assigned local role immediately.
  // An explicit legacy membership (including a denial) must never become a fallback grant.
  if(SingleAgencyMode::enabled()){
   $membership=$pdo->prepare('SELECT 1 FROM user_organizations WHERE user_id=? LIMIT 1');$membership->execute([(int)$user['id']]);
   if(!$membership->fetchColumn()&&SingleAgencyMode::allowsUser((int)$user['id'])){
    $q=$pdo->prepare('SELECT DISTINCT p.slug FROM user_roles ur JOIN role_permissions rp ON rp.role_id=ur.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ur.user_id=?');$q->execute([(int)$user['id']]);
    return array_fill_keys($q->fetchAll(\PDO::FETCH_COLUMN),true);
   }
  }
  if(self::support()){$q=$pdo->query("SELECT DISTINCT p.slug FROM roles r JOIN role_permissions rp ON rp.role_id=r.id JOIN permissions p ON p.id=rp.permission_id WHERE r.slug='agency-admin'");}
  else{$q=$pdo->prepare('SELECT DISTINCT p.slug FROM agency_user_roles ar JOIN user_organizations m ON m.user_id=ar.user_id AND m.organization_id=ar.organization_id AND m.is_active=1 JOIN roles r ON r.id=ar.role_id AND r.slug<>\'system-admin\' JOIN role_permissions rp ON rp.role_id=ar.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ar.user_id=? AND ar.organization_id=?');$q->execute([(int)$user['id'],$id]);}
  return array_fill_keys(array_filter($q->fetchAll(\PDO::FETCH_COLUMN),static fn($p)=>!in_array($p,['modules.manage','scheduler.manage','roles.manage','users.manage','organizations.manage','security.2fa.manage','email.manage','settings.footer','settings.public_home','changelog.manage','audit.view','health.view','incident_config.manage','backups.manage_site'],true)),true);
 }
 public static function permissionSql(string $userColumn,string $organizationColumn,string $permission):string
 {
  foreach([$userColumn,$organizationColumn] as $column)if(!preg_match('/^(?:[a-zA-Z_][a-zA-Z0-9_]*\.)?[a-zA-Z_][a-zA-Z0-9_]*$|^[0-9]+$/D',$column))throw new \LogicException('Invalid permission SQL identifier');
  if(!preg_match('/^[a-zA-Z0-9_.-]+$/D',$permission))throw new \LogicException('Invalid permission');
  $system="EXISTS(SELECT 1 FROM user_roles pur JOIN roles pr ON pr.id=pur.role_id WHERE pur.user_id=$userColumn AND pr.slug='system-admin')";
  if(!self::ready())return "($system OR EXISTS(SELECT 1 FROM user_roles ur JOIN role_permissions rp ON rp.role_id=ur.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ur.user_id=$userColumn AND p.slug='$permission'))";
  $local='';
  if(SingleAgencyMode::enabled()){
   $installation=SingleAgencyMode::organizationId();
   if($installation>0)$local=" OR ($organizationColumn=$installation AND EXISTS(SELECT 1 FROM users local_user JOIN user_roles local_role ON local_role.user_id=local_user.id JOIN role_permissions local_grant ON local_grant.role_id=local_role.role_id JOIN permissions local_permission ON local_permission.id=local_grant.permission_id WHERE local_user.id=$userColumn AND (local_user.organization_id=$installation OR local_user.organization_id IS NULL) AND NOT EXISTS(SELECT 1 FROM user_organizations legacy_member WHERE legacy_member.user_id=local_user.id) AND local_permission.slug='$permission'))";
  }
  return "($system OR EXISTS(SELECT 1 FROM agency_user_roles ar JOIN user_organizations am ON am.user_id=ar.user_id AND am.organization_id=ar.organization_id AND am.is_active=1 JOIN roles r ON r.id=ar.role_id AND r.slug<>'system-admin' JOIN role_permissions rp ON rp.role_id=ar.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ar.user_id=$userColumn AND ar.organization_id=$organizationColumn AND p.slug='$permission')$local)";
 }

}
