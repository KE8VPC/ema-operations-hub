<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\{AgencyModules,Auth,Database,HttpException,ModuleRegistry};
final class WindMonitor
{
 public static function allowed(int $org):bool
 {
  if(!\App\Core\SingleAgencyMode::allowsOrganization($org)||$org<1||!isset(ModuleRegistry::enabled()['wind-conditions'])||!AgencyModules::allows('wind-conditions',$org)||!Auth::can('wind.view')||(!Auth::isSystemAdmin()&&(int)(Auth::user()['organization_id']??0)!==$org))return false;
  if(!\App\Core\ConfigurationBackup::exists(Database::connection(),'wind_readings'))return false;$q=Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$org]);return (bool)$q->fetchColumn();
 }
 public static function requireAgency(int $org):void{if(!self::allowed($org))throw new HttpException(403,'Choose an authorized agency with Wind and conditions enabled.');}
}
