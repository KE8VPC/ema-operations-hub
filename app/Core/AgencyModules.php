<?php
declare(strict_types=1);
namespace App\Core;
final class AgencyModules
{
    private static ?array $preferences=null;
    private static bool $schemaReady=false;
    public static function reset():void{self::$preferences=null;self::$schemaReady=false;}
    private static function schemaReady():bool{if(self::$schemaReady)return true;return self::$schemaReady=ConfigurationBackup::exists(Database::connection(),'agency_module_preferences');}
    private static function preferences():array
    {
        if(self::$preferences!==null)return self::$preferences;
        if(!self::schemaReady())return self::$preferences=[];
        $rows=Database::connection()->query('SELECT organization_id,module_id,is_enabled FROM agency_module_preferences')->fetchAll();self::$preferences=[];foreach($rows as $row)self::$preferences[(int)$row['organization_id']][$row['module_id']]=(bool)$row['is_enabled'];return self::$preferences;
    }
    public static function allows(string $module,int $organization,array $seen=[]):bool
    {
        if(ModuleRegistry::retired($module))return false;
        if($organization>0&&SingleAgencyMode::enabled()&&!SingleAgencyMode::allowsOrganization($organization))return false;
        if($organization<=0)return true;$manifest=ModuleRegistry::get($module);if(!$manifest||!empty($manifest['core']))return true;
        if(in_array($module,$seen,true))return false;$seen[]=$module;
        if((self::preferences()[$organization][$module]??true)===false)return false;if(!empty($manifest['component_of'])&&!self::allows($manifest['component_of'],$organization,$seen))return false;
        foreach($manifest['dependencies'] as $dependency)if(!self::allows($dependency,$organization,$seen))return false;return true;
    }
    public static function preference(string $module,int $organization):bool{return self::preferences()[$organization][$module]??true;}
    public static function forUser(string $module):bool
    {
        if(ModuleRegistry::retired($module))return false;
        $user=Auth::user();if(!$user)return false;$organization=(int)($user['organization_id']??0);if(Auth::isSystemAdmin()&&(!SingleAgencyMode::enabled()||$organization===0))return true;return self::allows($module,$organization);
    }
    public static function requireForUser(string $module):void{if(!self::forUser($module))throw new HttpException(409,'This module is turned off for your agency. An Agency Administrator can re-enable it under Agency module availability.');}
    public static function permissionAllowed(string $permission,int $organization):bool
    {
        if(preg_match('/^(incidents|incident_activity|incident_narratives|incident_config)\./',$permission)&&(!isset(ModuleRegistry::enabled()['incidents'])||!self::allows('incidents',$organization)))return false;
        if($permission==='pager_config.manage'&&!self::allows('pager-audio',$organization))return false;
        foreach(ModuleRegistry::all() as $id=>$module)foreach($module['permissions']??[] as $item)if(($item['slug']??'')===$permission&&!self::allows($id,$organization))return false;return true;
    }
    public static function sql(string $module,string $organizationColumn):string
    {
        if(!preg_match('/^[a-zA-Z_][a-zA-Z0-9_.]*$/D',$organizationColumn)||!preg_match('/^[a-z0-9-]+$/D',$module))throw new \LogicException('Invalid agency module SQL identifier');
        $scope=SingleAgencyMode::enabled()?$organizationColumn.'='.(int)SingleAgencyMode::organizationId():'1=1';
        if(!self::schemaReady())return $scope;
        $parent=(string)(ModuleRegistry::get($module)['component_of']??'');if($parent!==''&&!preg_match('/^[a-z0-9-]+$/D',$parent))throw new \LogicException('Invalid parent module identifier');$ids="'".$module."'".($parent!==''?",'".$parent."'":'');
        return "($scope AND NOT EXISTS(SELECT 1 FROM agency_module_preferences amp WHERE amp.organization_id=$organizationColumn AND amp.module_id IN ($ids) AND amp.is_enabled=0))";
    }
    public static function anyAgency(string $module):bool{$rows=Database::connection()->query('SELECT id FROM organizations WHERE is_active=1')->fetchAll(\PDO::FETCH_COLUMN);foreach($rows as $org)if(self::allows($module,(int)$org))return true;return false;}
    public static function notificationAllowed(?int $user,string $category,?string $dedupe=null):bool
    {
        $module=match($category){'pager_detected'=>'pager-audio','river_alert','river_alert_external'=>'river-gauges','weather_alert'=>'weather-alerts',default=>null};if(!$module)return true;
        if($user){if(Auth::isSystemAdmin($user))return true;
            if(preg_match('/^river-alert-([0-9]+)-/', $dedupe??'', $match)){$q=Database::connection()->prepare('SELECT s.organization_id FROM river_gauge_alert_events e JOIN river_gauge_stations s ON s.id=e.station_id WHERE e.id=?');$q->execute([(int)$match[1]]);$org=$q->fetchColumn();if($org===false)return false;return self::allows($module,(int)$org)&&(bool)Database::connection()->query('SELECT '.AgencyWorkspace::permissionSql((string)$user,(string)(int)$org,'river_gauges.view'))->fetchColumn();}
            if(preg_match('/^pager-detected-([0-9]+)-/', $dedupe??'', $match)){$q=Database::connection()->prepare('SELECT organization_id FROM pager_audio_files WHERE id=?');$q->execute([(int)$match[1]]);$org=$q->fetchColumn();if(!$org)return false;return self::allows($module,(int)$org)&&(bool)Database::connection()->query('SELECT '.AgencyWorkspace::permissionSql((string)$user,(string)(int)$org,'pager_audio.view'))->fetchColumn();}
            $q=Database::connection()->prepare('SELECT organization_id FROM users WHERE id=?');$q->execute([$user]);return self::allows($module,(int)$q->fetchColumn());}
        if($category==='river_alert_external'&&preg_match('/^river-alert-external-([0-9]+)-/',$dedupe??'',$match)){$q=Database::connection()->prepare('SELECT s.organization_id FROM river_gauge_alert_events e JOIN river_gauge_stations s ON s.id=e.station_id WHERE e.id=?');$q->execute([(int)$match[1]]);$org=$q->fetchColumn();return $org!==false&&self::allows($module,(int)$org);}return true;
    }
    public static function connectionNeeded(int $connection,int $owner):bool
    {
        if($owner>0&&self::allows('active911-cad',$owner))return true;if($owner<=0&&self::anyAgency('active911-cad'))return true;
        $q=Database::connection()->prepare('SELECT r.organization_id FROM cad_connection_routes r JOIN organizations o ON o.id=r.organization_id AND o.is_active=1 WHERE r.connection_id=? AND r.is_active=1');$q->execute([$connection]);foreach($q->fetchAll(\PDO::FETCH_COLUMN) as $org)if(self::allows('active911-cad',(int)$org))return true;
        if(ConfigurationBackup::exists(Database::connection(),'cad_connection_route_participants')){$q=Database::connection()->prepare('SELECT p.organization_id FROM cad_connection_route_participants p JOIN cad_connection_routes r ON r.id=p.route_id JOIN organizations o ON o.id=p.organization_id AND o.is_active=1 WHERE r.connection_id=? AND r.is_active=1');$q->execute([$connection]);foreach($q->fetchAll(\PDO::FETCH_COLUMN) as $org)if(self::allows('active911-cad',(int)$org))return true;}return false;
    }
}
