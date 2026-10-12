<?php
declare(strict_types=1);
namespace Modules\RiverGauges\Controllers;
use App\Core\{AgencyScope,Audit,Auth,Csrf,Database,HttpException,ModuleRegistry,Request,Session,Url,View};
use Modules\RiverGauges\Snapshots;
final class SnapshotController
{
 public function save():void
 {
  ModuleRegistry::requireActive('river-gauges');Auth::requirePermission('river_gauges.manage');Csrf::verify();$id=(int)Request::input('station_id');$q=Database::connection()->prepare('SELECT organization_id FROM river_gauge_stations WHERE id=?');$q->execute([$id]);$org=(int)$q->fetchColumn();if(!$org||!AgencyScope::ownsOrganization($org,'update'))throw new HttpException(404,'Gauge not found.');
  $incident=(int)Request::input('incident_id')?:null;if($incident){Auth::requirePermission('incidents.update');if(!AgencyScope::incidentCan($incident,'collaborate'))throw new HttpException(403,'Choose an incident you can update.');[$where,$args]=AgencyScope::restrictionSql('i');$q=Database::connection()->prepare('SELECT i.id FROM incidents i WHERE i.id=? AND i.voided_at IS NULL AND '.$where);$q->execute([$incident,...$args]);if(!$q->fetchColumn())throw new HttpException(404,'Incident not found.');}
  $pdo=Database::connection();$pdo->beginTransaction();try{$lock=$pdo->prepare('SELECT organization_id FROM river_gauge_stations WHERE id=? FOR UPDATE');$lock->execute([$id]);$lockedOrg=(int)$lock->fetchColumn();if(!$lockedOrg||!AgencyScope::ownsOrganization($lockedOrg,'update'))throw new HttpException(404,'Gauge not found.');$snapshot=Snapshots::capture($id,$incident,trim((string)Request::input('title')),trim((string)Request::input('notes','')),(int)Auth::user()['id'],Request::input('include_graph')==='1',(int)Request::input('graph_hours',72),trim((string)Request::input('graph_date','')));$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}$weatherSnapshot=\App\Core\WeatherEvidence::ready()?\App\Core\WeatherEvidence::importNative('river',$snapshot):null;Audit::log('river_gauge.snapshot_saved','river_gauge_snapshot',$snapshot,['station_id'=>$id,'incident_id'=>$incident]);Session::flash('success','Gauge snapshot saved. Its values will remain unchanged for reports.');Url::redirect($weatherSnapshot?'weather/snapshots/view?id='.$weatherSnapshot:'river-gauges/snapshot?id='.$snapshot);
 }
 public function delete():void
 {
  Csrf::verify();$station=Snapshots::delete((int)Request::input('id'),(string)Request::input('snapshot_sha256'),trim((string)Request::input('confirmation')));
  Session::flash('success','Saved snapshot deleted. Gauge readings and copies already saved in SITREPs are unchanged.');$q=Database::connection()->prepare('SELECT id FROM river_gauge_stations WHERE id=?');$q->execute([$station]);Url::redirect($q->fetchColumn()?'river-gauges/view?station_id='.$station:'river-gauges');
 }
 public function view():void
 {
  $snapshot=Snapshots::find((int)Request::input('id'));View::renderModule('river-gauges','snapshot-view',compact('snapshot'),Request::input('print')==='1'?'print':'app');
 }
}
