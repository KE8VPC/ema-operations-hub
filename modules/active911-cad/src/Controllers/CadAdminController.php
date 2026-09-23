<?php
declare(strict_types=1);
namespace Modules\Active911Cad\Controllers;

use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Database;use App\Core\HttpException;use App\Core\Request;use App\Core\Session;use App\Core\Settings;use App\Core\Url;use App\Core\View;use Modules\Active911Cad\CadIngest;

final class CadAdminController
{
 public function settings():void
 {
  $pdo=Database::connection();$profile=$pdo->query("SELECT * FROM cad_provider_profiles WHERE provider_key='active911' LIMIT 1")->fetch();
  $mappings=$pdo->query("SELECT m.*,o.name organization_name FROM cad_agency_mappings m JOIN organizations o ON o.id=m.organization_id ORDER BY m.external_agency_key")->fetchAll();
  $organizations=$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();
  $types=$pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();$priorities=$pdo->query('SELECT id,name FROM incident_priorities WHERE is_active=1 ORDER BY level')->fetchAll();
  $valueMappings=$pdo->query('SELECT m.*,t.name type_name,p.name priority_name FROM cad_value_mappings m LEFT JOIN incident_types t ON t.id=m.incident_type_id LEFT JOIN incident_priorities p ON p.id=m.incident_priority_id ORDER BY m.mapping_kind,m.external_value')->fetchAll();
  $settings=['mode'=>Settings::get('active911.mode','offline'),'auto_create'=>Settings::get('active911.auto_create','0'),'outbound_enabled'=>Settings::get('active911.outbound_enabled','0')];
  View::renderModule('active911-cad','settings',compact('profile','mappings','organizations','settings','types','priorities','valueMappings'));
 }
 public function saveSettings():void
 {
  Csrf::verify();$mode=(string)Request::input('mode');if($mode!=='offline')throw new HttpException(422,'Only offline mode is available in this untested foundation.');
  $user=(int)Auth::user()['id'];Settings::set('active911.mode','offline',$user);Settings::set('active911.auto_create','0',$user);Settings::set('active911.outbound_enabled','0',$user);
  Database::connection()->exec("UPDATE cad_provider_profiles SET adapter_type='offline_fixture',is_enabled=0,updated_at=NOW() WHERE provider_key='active911'");Audit::log('active911.settings_updated','settings',null,['mode'=>'offline','provider_enabled'=>false,'auto_create'=>false,'outbound'=>false]);Session::flash('success','Receive-only CAD settings saved. Live provider access and outbound alerts remain disabled.');Url::redirect('admin/cad-intake');
 }
 public function saveMapping():void
 {
  Csrf::verify();$key=trim((string)Request::input('external_agency_key'));$organization=(int)Request::input('organization_id');if($key===''||mb_strlen($key)>190||!$organization)throw new HttpException(422,'Enter a valid external agency key and organization.');
  $pdo=Database::connection();$profile=(int)$pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911'")->fetchColumn();$valid=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$valid->execute([$organization]);if(!$valid->fetchColumn())throw new HttpException(422,'Select an active organization.');
  $pdo->prepare('INSERT INTO cad_agency_mappings(provider_profile_id,external_agency_key,organization_id,is_active,created_by,created_at,updated_at) VALUES(?,?,?,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE organization_id=VALUES(organization_id),is_active=1,updated_at=NOW()')->execute([$profile,$key,$organization,(int)Auth::user()['id']]);
  $pdo->prepare('UPDATE cad_events SET organization_id=? WHERE provider_profile_id=? AND LOWER(external_agency_key)=LOWER(?) AND organization_id IS NULL')->execute([$organization,$profile,$key]);$pdo->prepare('UPDATE cad_event_agency_proposals SET organization_id=? WHERE LOWER(external_agency_key)=LOWER(?) AND organization_id IS NULL')->execute([$organization,$key]);Audit::log('active911.agency_mapping_saved','organization',$organization,['external_agency_key'=>$key]);Session::flash('success','CAD agency mapping saved. Existing unmapped matching fixtures and agency proposals were assigned for review.');Url::redirect('admin/cad-intake');
 }
 public function saveValueMapping():void
 {
  Csrf::verify();$kind=(string)Request::input('mapping_kind');$external=trim((string)Request::input('external_value'));if(!in_array($kind,['call_type','priority'],true)||$external===''||mb_strlen($external)>190)throw new HttpException(422,'Enter a valid mapping kind and external value.');
  $type=$kind==='call_type'?(int)Request::input('incident_type_id'):0;$priority=$kind==='priority'?(int)Request::input('incident_priority_id'):0;$pdo=Database::connection();
  if($kind==='call_type'){$valid=$pdo->prepare('SELECT id FROM incident_types WHERE id=? AND is_active=1');$valid->execute([$type]);if(!$valid->fetchColumn())throw new HttpException(422,'Select an active incident type.');}
  else{$valid=$pdo->prepare('SELECT id FROM incident_priorities WHERE id=? AND is_active=1');$valid->execute([$priority]);if(!$valid->fetchColumn())throw new HttpException(422,'Select an active incident priority.');}
  $profile=(int)$pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911'")->fetchColumn();$pdo->prepare('INSERT INTO cad_value_mappings(provider_profile_id,mapping_kind,external_value,incident_type_id,incident_priority_id,is_active,created_by,created_at,updated_at) VALUES(?,?,?,?,?,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE incident_type_id=VALUES(incident_type_id),incident_priority_id=VALUES(incident_priority_id),is_active=1,updated_at=NOW()')->execute([$profile,$kind,$external,$type?:null,$priority?:null,(int)Auth::user()['id']]);
  Audit::log('active911.value_mapping_saved','settings',null,['kind'=>$kind,'external_value'=>$external]);Session::flash('success','CAD value mapping saved.');Url::redirect('admin/cad-intake');
 }
 public function importFixture():void
 {
  Csrf::verify();$payload=(string)Request::input('payload');$format=(string)Request::input('format','auto');try{$result=(new CadIngest())->fixture($payload,$format,(int)Auth::user()['id']);}catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
  Audit::log('active911.fixture_'.$result['state'],'cad_event',(int)$result['id'],['format'=>$format,'parse_status'=>$result['parsed']['parse_status']]);Session::flash($result['state']==='duplicate'?'warning':'success',$result['state']==='duplicate'?'That exact fictional payload was already imported.':'Fictional offline CAD payload imported for review.');Url::redirect('cad-intake/view?id='.(int)$result['id']);
 }
}
