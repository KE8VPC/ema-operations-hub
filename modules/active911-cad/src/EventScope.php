<?php
declare(strict_types=1);
namespace Modules\Active911Cad;
use App\Core\AgencyScope;
use App\Core\Auth;
final class EventScope
{
 public static function sql(string $alias='e'):array
 {
  if(Auth::isSystemAdmin())return ['1=1',[]];$ids=AgencyScope::organizationIds();
  if(!$ids)return ["$alias.organization_id IS NULL AND 1=0",[]];
  return ["$alias.organization_id IN (".implode(',',array_fill(0,count($ids),'?')).')',$ids];
 }
}
