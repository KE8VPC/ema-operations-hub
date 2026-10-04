<?php
declare(strict_types=1);
namespace Modules\Active911Cad;
use App\Core\AgencyScope;
use App\Core\Auth;
final class EventScope
{
 public static function sql(string $alias='e'):array
 {
  if(Auth::isSystemAdmin())return ['1=1',[]];$ids=AgencyScope::organizationIds();if(!$ids)return ["$alias.organization_id IS NULL AND 1=0",[]];$marks=implode(',',array_fill(0,count($ids),'?'));return ["($alias.organization_id IN ($marks) OR EXISTS(SELECT 1 FROM cad_event_agency_proposals shared WHERE shared.cad_event_id=$alias.id AND shared.organization_id IN ($marks) AND shared.proposal_state IN ('pending','accepted')))",[...$ids,...$ids]];
 }
}