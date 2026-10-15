<?php
declare(strict_types=1);
namespace App\Core;
/** Explicit default workspace, not an implicit owner or a settings publisher. */
final class SiteDefaultAgency
{
 public const KEY='administration.default_agency_id';
 public static function administrator():bool
 {
  $real=Auth::realUser();return $real&&!AgencyPreview::active()&&Auth::isSystemAdmin((int)$real['id']);
 }
 private static function requireAdministrator():array
 {
  Auth::requireLogin();if(!self::administrator())throw new HttpException(403,'Only a Site Administrator outside member preview can configure or enter the Site Default Agency.');return Auth::realUser();
 }
 public static function current():?array
 {
  $id=(int)Settings::get(self::KEY,'0');if($id<=0)return null;
  $q=Database::connection()->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);return $q->fetch()?:null;
 }
 public static function designate(int $id):void
 {
  $real=self::requireAdministrator();if(AgencyWorkspace::id()>0)throw new HttpException(409,'Return to Site Administration before changing the default agency.');
  if($id<0)throw new HttpException(422,'Choose an active agency or no default.');
  $pdo=Database::connection();$pdo->beginTransaction();try{
   if($id){$q=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);if(!$q->fetchColumn())throw new HttpException(422,'Choose an active existing agency.');}
   Settings::set(self::KEY,(string)$id,(int)$real['id']);$pdo->commit();
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  Audit::log('admin.default_agency_designated','organization',$id?:null,['organization_id'=>$id?:null]);
 }
 public static function enter():void
 {
  $real=self::requireAdministrator();if(!AgencyWorkspace::ready())throw new HttpException(409,'Apply the agency workspace migration first.');
  $pdo=Database::connection();$pdo->beginTransaction();try{
   $lock=$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='mysql'?' FOR UPDATE':'';
   $q=$pdo->prepare('SELECT setting_value FROM app_settings WHERE setting_key=?'.$lock);$q->execute([self::KEY]);$id=(int)$q->fetchColumn();
   $q=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1'.$lock);$q->execute([$id]);if(!$id||!$q->fetchColumn())throw new HttpException(409,'Designate an active Site Default Agency first.');
   $q=$pdo->query("SELECT id FROM roles WHERE slug='agency-admin'");$role=(int)$q->fetchColumn();if(!$role)throw new HttpException(409,'The Agency Administrator role is unavailable.');
   // Only the administrator explicitly pressing Enter gains this membership.
   $pdo->prepare("INSERT INTO user_organizations(user_id,organization_id,membership_role,is_primary,is_active,can_view_incidents,can_create_incidents,can_update_incidents,can_view_restricted,can_manage_users,created_by,updated_by,created_at,updated_at) VALUES(?,?,'administrator',0,1,1,1,1,1,1,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE membership_role=VALUES(membership_role),is_active=1,can_view_incidents=1,can_create_incidents=1,can_update_incidents=1,can_view_restricted=1,can_manage_users=1,updated_by=VALUES(updated_by),updated_at=NOW()")
    ->execute([$real['id'],$id,$real['id'],$real['id']]);
   $pdo->prepare('INSERT IGNORE INTO agency_user_roles(user_id,organization_id,role_id,updated_by,updated_at) VALUES(?,?,?,?,NOW())')->execute([$real['id'],$id,$role,$real['id']]);
   // Supplement missing monitoring grants without changing the shared agency-admin template.
   $slug='site-default-monitoring';
   $q=$pdo->prepare('SELECT id,is_system FROM roles WHERE slug=?');$q->execute([$slug]);$monitorRole=$q->fetch();
   if($monitorRole&&!(bool)$monitorRole['is_system'])throw new HttpException(409,'The reserved default-monitoring role conflicts with a custom role. Ask the Site Administrator to review it.');
   if(!$monitorRole){$pdo->prepare('INSERT INTO roles(name,slug,description,is_system,created_at) VALUES(?,?,?,?,NOW())')->execute(['Site Default Agency monitoring',$slug,'Monitoring permissions for an explicitly enrolled Site Administrator in the designated agency.',1]);$monitorId=(int)$pdo->lastInsertId();}else $monitorId=(int)$monitorRole['id'];
   $permissions=['river_gauges.view','river_gauges.manage','weather.view','weather.snapshots','weather_alerts.view','weather_alerts.manage','cocorahs.view','cocorahs.manage','wind.view','wind.manage','utility_outages.view','utility_outages.manage'];
   $pdo->prepare('INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT ?,id FROM permissions WHERE slug IN ('.implode(',',array_fill(0,count($permissions),'?')).')')->execute([$monitorId,...$permissions]);
   $pdo->prepare('INSERT IGNORE INTO agency_user_roles(user_id,organization_id,role_id,updated_by,updated_at) VALUES(?,?,?,?,NOW())')->execute([$real['id'],$id,$monitorId,$real['id']]);

   $pdo->commit();
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  Auth::refresh();Audit::log('admin.default_agency_membership_enabled','organization',$id,['organization_id'=>$id,'role'=>'agency-admin']);AgencyWorkspace::switchTo($id,false);
 }
}
