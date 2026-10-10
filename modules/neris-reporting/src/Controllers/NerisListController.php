<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{AgencyScope,Auth,Database,ModuleRegistry,Request,View};
final class NerisListController
{
 public function index():void
 {
  ModuleRegistry::requireActive('neris-reporting');Auth::requirePermission('neris_reports.view');
  [$scope,$params]=AgencyScope::incidentSql('i');[$restriction,$restrictedParams]=AgencyScope::restrictionSql('i');$params=array_merge($params,$restrictedParams);
  $search=mb_substr(trim((string)Request::input('q','')),0,190);$where='i.voided_at IS NULL AND '.$scope.' AND '.$restriction;
  if($search!==''){$where.=' AND (i.name LIKE ? OR i.incident_number LIKE ? OR i.address LIKE ?)';array_push($params,'%'.$search.'%','%'.$search.'%','%'.$search.'%');}
  $pdo=Database::connection();$q=$pdo->prepare('SELECT COUNT(*) FROM incidents i WHERE '.$where);$q->execute($params);$total=(int)$q->fetchColumn();$pages=max(1,(int)ceil($total/10));$page=max(1,min($pages,(int)Request::input('page',1)));$offset=($page-1)*10;
  $q=$pdo->prepare('SELECT i.id,i.incident_number,i.name,i.address,o.name organization_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE '.$where.' ORDER BY i.opened_at DESC,i.id DESC LIMIT 10 OFFSET '.$offset);$q->execute($params);$incidents=$q->fetchAll();View::renderModule('neris-reporting','list',compact('incidents','search','page','pages','total'));
 }
}
