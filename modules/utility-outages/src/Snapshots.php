<?php
declare(strict_types=1);
namespace Modules\UtilityOutages;
use App\Core\{AgencyModules,Auth,Config,Database,HttpException,ModuleRegistry,UtilityEvidence,View};
final class Snapshots
{
 public static function capture(int $org,string $title,bool $chart,bool $restricted=false):int
 {
  ModuleRegistry::requireActive('utility-outages');Auth::requirePermission('utility_outages.manage');if(!\App\Core\AgencyScope::ownsOrganization($org,'update'))throw new HttpException(403,'Choose a snapshot agency you can manage.');if(!AgencyModules::allows('utility-outages',$org))throw new HttpException(409,'Utility monitoring is off for this agency.');
  $summary=Store::summary($org);$q=Database::connection()->prepare('SELECT * FROM utility_manual_observations WHERE organization_id=? AND resolved_at IS NULL AND expires_at>=NOW() ORDER BY observed_at DESC LIMIT 100');$q->execute([$org]);$manual=$q->fetchAll();
  if(!$summary['rows']&&!$manual)throw new HttpException(422,'Choose monitored counties or add a manual observation before saving a snapshot.');
  $zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));$rows=[];
  foreach($summary['rows'] as $r)$rows[]=['Source'=>Providers::SOURCES[$r['provider']]['name'],'County / location'=>$r['county'],'Customers out'=>$r['reading']===null?'Unknown':(string)$r['reading']['out'],'Status'=>$r['status'],'Observed / updated'=>$r['source_at_utc']?(new \DateTimeImmutable($r['source_at_utc'],new \DateTimeZone('UTC')))->setTimezone($zone)->format('Y-m-d H:i:s P'):'Not received','Notes'=>'Selected provider county total; approximate coverage'];
  foreach($manual as $r)$rows[]=['Source'=>'Manual: '.$r['source_name'],'County / location'=>$r['title'].' | '.$r['latitude'].', '.$r['longitude'],'Customers out'=>$r['customers_out']===null?'Unknown':(string)$r['customers_out'],'Status'=>'Manual observation (separate)','Observed / updated'=>$r['observed_at'].' '.$zone->getName(),'Notes'=>($r['notes']??'').' | Map expiry: '.$r['expires_at']];
  $facts=['Coverage'=>'Partial: selected providers and counties only. Manual observations are separate and not added to utility totals.','Current provider total'=>$summary['total']===null?'Unknown':number_format($summary['total']).' customers without power','Current readings'=>$summary['fresh'].' of '.$summary['selected'].' selected provider/county readings','Captured'=>date('Y-m-d H:i:s').' '.$zone->getName(),'Status policy'=>'Missing, stale or failed readings remain labeled and are excluded from the current total. No new provider request was made when saving this snapshot.'];
  $graphs=$chart?[self::chart($summary['rows'])]:[];if($chart)$facts['Chart scope']='Current provider readings only; first 20 readings. Unknown and stale readings and manual observations are not graphed. All selected readings are in the table.';
  return UtilityEvidence::archive('utility',null,$org,$title,['version'=>1,'facts'=>$facts,'rows'=>$rows,'graphs'=>$graphs,'provider_details'=>$summary,'manual_observations'=>$manual],$restricted);
 }
 private static function chart(array $rows):string
 {
  $current=array_slice(array_values(array_filter($rows,static fn($r)=>$r['status']==='Current')),0,20);
  if(!$current)return '<svg xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;display:block" viewBox="0 0 900 80" role="img" aria-label="No current readings to chart"><text x="20" y="45" font-size="20">No current provider readings to chart</text></svg>';
  $max=max(1,...array_map(static fn($r)=>(int)$r['reading']['out'],$current));$height=70+count($current)*34;
  $svg='<svg xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;display:block" viewBox="0 0 900 '.$height.'" role="img" aria-label="Saved provider customer outage counts"><rect width="900" height="'.$height.'" fill="white"/><text x="20" y="26" font-size="20" fill="#111827">Customers without power at capture (partial coverage)</text>';
  foreach($current as $i=>$r){$y=62+$i*34;$width=round($r['reading']['out']/$max*360,2);$label=Providers::SOURCES[$r['provider']]['name'].' / '.$r['county'];$svg.='<text x="20" y="'.$y.'" font-size="15" fill="#111827">'.View::e(mb_strimwidth($label,0,42,'...')).'</text><rect x="440" y="'.($y-18).'" width="'.$width.'" height="22" fill="#1d4ed8"/><text x="'.(450+$width).'" y="'.$y.'" font-size="15" fill="#111827">'.number_format($r['reading']['out']).'</text>';}
  return $svg.'</svg>';
 }
}
