<?php
declare(strict_types=1);
namespace App\Core;
/** Shared incident availability checks also used by independent importers. */
final class IncidentAvailability
{
 public static function forAgency(int $organization):bool{return $organization>0&&isset(ModuleRegistry::enabled()['incidents'])&&AgencyModules::allows('incidents',$organization);}
 public static function forUser():bool{return isset(ModuleRegistry::enabled()['incidents'])&&(Auth::isSystemAdmin()||self::forAgency((int)(Auth::user()['organization_id']??0)));}
 public static function requireAgency(int $organization):void{if(!self::forAgency($organization))throw new HttpException(409,'Incidents is turned off for this agency. Enable it under Agency module availability before creating or changing incident records.');}
}
