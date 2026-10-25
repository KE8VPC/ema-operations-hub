<?php
declare(strict_types=1);
namespace App\Core;

/** Working agency is session context; it never changes the authenticated identity. */
final class AgencyWorkspace
{
 private static ?bool $ready=null;
 private static ?array $effective=null;
 public static function reset():void{self::$effective=null;}
 public static function ready():bool{return self::$ready??=ConfigurationBackup::exists(Database::connection(),'agency_user_roles');}
 public static function support():bool{$real=Auth::realUser();return $real&&Auth::isSystemAdmin((int)$real['id'])&&Session::get('agency_workspace_support',false)===true&&self::id()>0;}
 public static function id():int{$single=SingleAgencyMode::organizationId();return $single?: (SingleAgencyMode::enabled()?0:(int)Session::get('agency_workspace_id',0));}
 public static function choices(array $real):array
 {
  $pdo=Database::connection();
  if(SingleAgencyMode::enabled()){$rows=SingleAgencyMode::organizations('id,name');foreach($rows as &$row)$row['can_enter_member']=1;unset($row);return $rows;}
  if(Auth::isSystemAdmin((int)$real['id'])){$q=$pdo->prepare('SELECT o.id,o.name,EXISTS(SELECT 1 FROM user_organizations m WHERE m.organization_id=o.id AND m.user_id=? AND m.is_active=1) can_enter_member FROM organizations o WHERE o.is_active=1 ORDER BY o.name');$q->execute([(int)$real['id']]);return $q->fetchAll();}
  $q=$pdo->prepare('SELECT o.id,o.name FROM organizations o JOIN user_organizations m ON m.organization_id=o.id WHERE m.user_id=? AND m.is_active=1 AND o.is_active=1 ORDER BY m.is_primary DESC,o.name');$q->execute([(int)$real['id']]);return $q->fetchAll();
 }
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
  if(!self::ready())return $user;
  $site=Auth::isSystemAdmin((int)$user['id']);$id=self::id();
  if(SingleAgencyMode::enabled())$id=SingleAgencyMode::organizationId();
  $invalidSupport=Session::get('agency_workspace_support')&&(!$site||(int)Session::get('agency_workspace_expires_at',0)<=time());
  if(!$id&&!$site&&!Session::get('agency_workspace_selected')){
   $rows=self::choices($user);$id=(int)($rows[0]['id']??0);if($id)Session::put('agency_workspace_id',$id);
  }
  $q=Database::connection()->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$agency=$q->fetch();if($invalidSupport)$agency=false;
  if($agency&&!$site){$m=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1');$m->execute([(int)$user['id'],$id]);if(!$m->fetchColumn())$agency=false;}
  if($site&&$agency&&!Session::get('agency_workspace_support')&&!SingleAgencyMode::enabled()){$m=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1');$m->execute([(int)$user['id'],$id]);if(!$m->fetchColumn())$agency=false;}
  if(!$agency){if($id){Session::put('agency_workspace_selected',true);Session::put('_csrf',bin2hex(random_bytes(32)));}Session::forget('agency_workspace_id');Session::forget('agency_workspace_support');$id=0;}
  $user['organization_id']=$id?:null;$user['organization_name']=$agency?$agency['name']:null;return self::$effective=$user;
 }
 public static function switchTo(int $id,bool $support=false):void
 {
  Auth::requireLogin();if(SingleAgencyMode::enabled())throw new HttpException(409,'This installation has one agency. Site and agency administration are available together without switching workspaces.');if(AgencyPreview::active())throw new HttpException(409,'End member preview before changing workspaces.');
  if(!self::ready())throw new HttpException(409,'Apply migration 106 before choosing a workspace.');
  $real=Auth::realUser();$site=Auth::isSystemAdmin((int)$real['id']);
  if(!$id&&!$site)throw new HttpException(403,'Only a Site Administrator may enter Site Administration.');
  if($support&&!$site)throw new HttpException(403,'Only a Site Administrator may assist an agency.');
  if($id){$choices=self::choices($real);if(!in_array($id,array_map('intval',array_column($choices,'id')),true))throw new HttpException(403,'That agency workspace is not available to your account.');
   if($site&&!$support){$q=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1');$q->execute([(int)$real['id'],$id]);if(!$q->fetchColumn())throw new HttpException(403,'Use Assist agency when you do not have a membership.');}}
  Session::put('agency_workspace_id',$id);Session::put('agency_workspace_support',$id>0&&$support);Session::put('agency_workspace_selected',true);Session::put('agency_workspace_expires_at',$support?time()+1800:0);Session::put('_csrf',bin2hex(random_bytes(32)));Auth::refresh();
  Audit::log('workspace.selected','organization',$id?:null,['support'=>$support&&$id>0]);
 }
 public static function guard(string $path):void
 {
  if(!self::ready()||AgencyPreview::active())return;
  $before=self::id();$real=Auth::realUser();if(!$real)return;self::effectiveUser($real);
  if($before&&!self::id()&&Request::isPost())throw new HttpException(409,'Agency access ended. Reload the page before making changes.');
  if(self::support()&&str_starts_with($path,'/account'))throw new HttpException(409,'Return to Site Administration to change your account settings.');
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
  return "($system OR EXISTS(SELECT 1 FROM agency_user_roles ar JOIN user_organizations am ON am.user_id=ar.user_id AND am.organization_id=ar.organization_id AND am.is_active=1 JOIN roles r ON r.id=ar.role_id AND r.slug<>'system-admin' JOIN role_permissions rp ON rp.role_id=ar.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ar.user_id=$userColumn AND ar.organization_id=$organizationColumn AND p.slug='$permission'))";
 }

}
