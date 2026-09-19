<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\View;
use Modules\OperationalMap\MapData;
final class IncidentMapController
{
 public function panel():void
 {
  $incidentId=(int)Request::input('incident_id');if($incidentId<1)throw new HttpException(422,'Select an incident.');
  $mapData=MapData::incidentMap($incidentId);
  View::renderModulePartial('operational-map','incident-panel',compact('mapData'));
 }
}
