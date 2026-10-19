<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{AgencyWorkspace,Audit,Auth,Csrf,Database,HttpException,Request,Session,SiteDefaultAgency,Url,View};
final class WorkspaceController
{
 public function index():void{Auth::requireLogin();if(\App\Core\SingleAgencyMode::enabled()){Url::redirect('dashboard');}$real=Auth::realUser();$preview=\App\Core\AgencyPreview::active();$site=!$preview&&Auth::isSystemAdmin((int)$real['id']);$agencies=AgencyWorkspace::choices($preview?Auth::user():$real);$defaultAgency=$site?SiteDefaultAgency::current():null;View::render('admin/workspaces',compact('site','agencies','defaultAgency'));}
 public function select():void{Csrf::verify();AgencyWorkspace::switchTo((int)Request::input('organization_id'),Request::input('mode')==='support');Url::redirect(AgencyWorkspace::id()>0&&Auth::can('agency_admin.manage')?'agency-admin':'dashboard');}
 public function saveDefault():void
 {
  if(\App\Core\SingleAgencyMode::enabled())throw new HttpException(409,'This installation has one agency and does not use workspace defaults.');Csrf::verify();$id=Request::input('organization_id','0');if(!is_string($id)||!ctype_digit($id))throw new HttpException(422,'Choose a valid agency.');SiteDefaultAgency::designate((int)$id);Session::flash('success','Site Default Agency designation saved. No agency records or memberships were moved.');Url::redirect('workspaces');
 }
 public function enterDefault():void
 {
  if(\App\Core\SingleAgencyMode::enabled())throw new HttpException(409,'This installation already combines Site and Agency Administration.');Csrf::verify();SiteDefaultAgency::enter();Session::flash('success','Working as Agency Administrator in the Site Default Agency. This is a normal workspace, not a timed assistance session.');Url::redirect('agency-admin');
 }
 private function agency():array{Auth::requirePermission('agency_admin.manage');$id=(int)(Auth::user()['organization_id']??0);if(!$id||!AgencyWorkspace::canManage($id))throw new HttpException(403,'Choose an agency workspace you administer.');$q=Database::connection()->prepare('SELECT * FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);return $q->fetch()?:throw new HttpException(403,'Agency unavailable.');}
 public function members():void
 {
  $agency=$this->agency();if(!AgencyWorkspace::ready())throw new HttpException(409,'Apply migration 106 first.');$pdo=Database::connection();
  $q=$pdo->prepare("SELECT u.id,u.name,u.email,m.is_active,m.is_primary,m.unit_identifier,GROUP_CONCAT(DISTINCT r.name ORDER BY r.name SEPARATOR ', ') roles FROM user_organizations m JOIN users u ON u.id=m.user_id LEFT JOIN agency_user_roles ar ON ar.user_id=m.user_id AND ar.organization_id=m.organization_id LEFT JOIN roles r ON r.id=ar.role_id WHERE m.organization_id=? GROUP BY u.id,u.name,u.email,m.is_active,m.is_primary,m.unit_identifier ORDER BY u.name");$q->execute([$agency['id']]);$deletedIds=\App\Core\DeletedUsers::ids();$members=array_values(array_filter($q->fetchAll(),static fn($member)=>!in_array((int)$member['id'],$deletedIds,true)));
  $roles=$pdo->query("SELECT id,name FROM roles WHERE slug IN('agency-admin','operator','viewer') ORDER BY name")->fetchAll();View::render('admin/workspace-members',compact('agency','members','roles'));
 }
 public function saveRole():void
 {
  Csrf::verify();$agency=$this->agency();if(!AgencyWorkspace::ready())throw new HttpException(409,'Apply migration 106 first.');$user=(int)Request::input('user_id');$role=(int)Request::input('role_id');$pdo=Database::connection();$pdo->beginTransaction();
  try{$q=$pdo->prepare('SELECT is_active FROM user_organizations WHERE user_id=? AND organization_id=? FOR UPDATE');$q->execute([$user,$agency['id']]);if($q->fetchColumn()===false)throw new HttpException(404,'This person is not a member of your agency.');
   $q=$pdo->prepare("SELECT slug FROM roles WHERE id=? AND slug IN('agency-admin','operator','viewer')");$q->execute([$role]);$slug=$q->fetchColumn();if(!$slug)throw new HttpException(422,'Choose an agency role from the list.');
   if($user===(int)Auth::realUser()['id']&&!AgencyWorkspace::support()&&$slug!=='agency-admin')throw new HttpException(409,'Ask another administrator to change your own agency administration role.');
   $pdo->prepare('DELETE FROM agency_user_roles WHERE user_id=? AND organization_id=?')->execute([$user,$agency['id']]);$pdo->prepare('INSERT INTO agency_user_roles(user_id,organization_id,role_id,updated_by,updated_at) VALUES(?,?,?,?,NOW())')->execute([$user,$agency['id'],$role,Auth::realUser()['id']]);
   $pdo->prepare('UPDATE user_organizations SET can_manage_users=?,updated_by=?,updated_at=NOW() WHERE user_id=? AND organization_id=?')->execute([$slug==='agency-admin'?1:0,Auth::realUser()['id'],$user,$agency['id']]);$pdo->commit();
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  Auth::refresh();Audit::log('agency.member_role_saved','user',$user,['organization_id'=>$agency['id'],'role'=>$slug]);Session::flash('success','Agency role saved. Other agency roles and platform access are unchanged.');Url::redirect('agency-admin/access');
 }
 public function branding():void{$agency=$this->agency();View::render('admin/workspace-branding',compact('agency'));}
 public function saveBranding():void
 {
  Csrf::verify();$agency=$this->agency();$header=trim((string)Request::input('report_header_text'));$footer=trim((string)Request::input('report_footer_text'));
  foreach([$header,$footer] as $value)if(mb_strlen($value)>500||preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',$value))throw new HttpException(422,'Use up to 500 characters of plain text for each report field.');
  Database::connection()->prepare('UPDATE organizations SET report_header_text=?,report_footer_text=?,updated_at=NOW() WHERE id=?')->execute([$header?:null,$footer?:null,$agency['id']]);Audit::log('agency.report_branding_saved','organization',(int)$agency['id']);Session::flash('success','Agency report text saved.');Url::redirect('agency-admin/report-branding');
 }
}
