<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\{AgencyModules,Auth,HttpException,ModuleRegistry};
final class UtilityMonitor
{
 public static function allowed(int $agency):bool
 {
  return \App\Core\SingleAgencyMode::allowsOrganization($agency)&&$agency>0&&isset(ModuleRegistry::enabled()['utility-outages'])&&AgencyModules::allows('utility-outages',$agency)&&Auth::can('utility_outages.view')&&(Auth::isSystemAdmin()||(int)(Auth::user()['organization_id']??0)===$agency);
 }
 public static function requireAgency(int $agency):void
 {
  if(!self::allowed($agency))throw new HttpException(403,'Choose your agency with Utility Power Outages enabled and view permission.');
 }
}
