<?php
declare(strict_types=1);
namespace Modules\UtilityOutages\Controllers;
use App\Core\{AgencyModules,Auth,ConfigurationBackup,Csrf,Database,HttpException,ModuleRegistry,Request,Session,Url,UtilityEvidence,View};
use Modules\UtilityOutages\Snapshots;
final class EvidenceController
{
 public function __construct(){ModuleRegistry::requireActive('utility-outages');}
 private function org():int
 {
  $org=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(Auth::isSystemAdmin()?(int)Request::input('organization_id'):(int)(Auth::user()['organization_id']??0));
  if($org){$q=Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$org]);if(!$q->fetchColumn()||!AgencyModules::allows('utility-outages',$org))throw new HttpException(403,'Choose an active agency with Utility Power Outages enabled.');}return $org;
 }
 public function index():void
 {
  $org=$this->org();$organizations=Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()?Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll():[];$snapshots=$org?UtilityEvidence::choices($org):[];$targets=[];
  if($org&&Auth::can('utility_outages.manage'))foreach(['incident'=>['incidents','incidents.update','incident_number','name'],'sitrep'=>['situation_reports','sitreps.update','report_number','title'],'eoc'=>['eoc_activations','eoc.manage','activation_number','name']] as $type=>[$table,$permission,$number,$title]){
   $module=$type==='incident'?'incidents':'eoc-coordination';if(!isset(ModuleRegistry::enabled()[$module])||!Auth::can($permission)||!ConfigurationBackup::exists(Database::connection(),$table))continue;
   $where=$type==='sitrep'?" AND workflow_status='draft'":' AND voided_at IS NULL';
   $q=Database::connection()->prepare("SELECT id,$number number,$title title FROM $table WHERE organization_id=?$where ORDER BY id DESC LIMIT 30");$q->execute([$org]);foreach($q->fetchAll() as $r)try{UtilityEvidence::target($type,(int)$r['id'],true);$targets[]=['value'=>$type.':'.$r['id'],'label'=>($type==='sitrep'?'SITREP':ucfirst($type)).' | '.$r['number'].' | '.$r['title']];}catch(HttpException){}
  }
  View::renderModule('utility-outages','snapshots',compact('org','organizations','snapshots','targets'));
 }
 public function capture():void
 {
  Csrf::verify();$org=$this->org();if(!$org)throw new HttpException(422,'Choose the agency saving this snapshot.');
  $id=Snapshots::capture($org,trim((string)Request::input('title')),Request::input('include_chart')==='1',Request::input('is_restricted')==='1');Session::flash('success','Fixed outage snapshot saved. Later feed updates will not change it.');Url::redirect('utility-outages/snapshots/view?id='.$id);
 }
 public function view():void
 {
  $snapshot=UtilityEvidence::find((int)Request::input('id'));$q=Database::connection()->prepare('SELECT name,logo_file,report_header_text report_header,report_footer_text report_footer FROM organizations WHERE id=?');$q->execute([$snapshot['organization_id']]);$owner=$q->fetch();View::renderModule('utility-outages','snapshot',compact('snapshot','owner'),Request::input('print')==='1'?'print':'app');
 }
 public function attach():void
 {
  Csrf::verify();$target=(string)Request::input('target');if(!preg_match('/^(incident|sitrep|eoc):([1-9][0-9]*)$/D',$target,$m))throw new HttpException(422,'Choose a destination record.');
  UtilityEvidence::attach((int)Request::input('snapshot_id'),$m[1],(int)$m[2]);Session::flash('success','Fixed utility snapshot attached.');Url::redirect('utility-outages/snapshots?organization_id='.(int)UtilityEvidence::find((int)Request::input('snapshot_id'))['organization_id']);
 }
 public function detach():void
 {
  Csrf::verify();$type=(string)Request::input('target_type');$id=(int)Request::input('target_id');UtilityEvidence::detach((int)Request::input('snapshot_id'),$type,$id);Session::flash('success','Snapshot removed from this record. The library copy remains.');Url::redirect(match($type){'incident'=>'incidents/view?id='.$id,'sitrep'=>'sitreps/view?id='.$id,'eoc'=>'eoc/view?id='.$id});
 }
 public function delete():void
 {
  Csrf::verify();$row=UtilityEvidence::find((int)Request::input('id'));UtilityEvidence::delete((int)$row['id'],(string)Request::input('snapshot_sha256'),trim((string)Request::input('confirmation')));Session::flash('success','Library snapshot deleted. Existing SITREP copies are preserved.');Url::redirect('utility-outages/snapshots?organization_id='.(int)$row['organization_id']);
 }
}
