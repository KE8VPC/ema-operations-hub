<?php
declare(strict_types=1);

namespace Modules\OperationalMap\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Settings;
use App\Core\Url;
use App\Core\View;
use App\Core\Database;
use Modules\OperationalMap\MapData;

final class MapController
{
    public function index(): void
    {
        $windMapAvailable=false;
        if(isset(\App\Core\ModuleRegistry::available()['wind-conditions'])&&Auth::can('wind.view')){
            $org=\App\Core\SingleAgencyMode::organizationId();
            if($org>0&&\App\Core\AgencyScope::ownsOrganization($org))$windMapAvailable=(bool)\Modules\WindConditions\Store::stations($org);
        }
        View::renderModule('operational-map','hub',compact('windMapAvailable'));
    }

    public function combined(): void
    {
        $this->renderWorkspace('combined');
    }

    public function facilities(): void
    {
        $this->renderWorkspace('facilities');
    }

    public function incidents(): void
    {
        $this->renderWorkspace('incidents');
    }

    public function gisReference(): void
    {
        $this->renderWorkspace('gis');
    }

    public function searchRescue(): void
    {
        $this->renderWorkspace('sar');
    }

    public function publicConditions(): void
    {
        $this->renderWorkspace('public');
    }

    private function renderWorkspace(string $workspace): void
    {
        $facilities=in_array($workspace,['combined','facilities'],true)?MapData::facilities():[];
        $sarIncidents=[]; $sarIncidentId=null;
        if ($workspace==='sar') {
            $sarIncidents=MapData::manageableIncidents(); $requested=(int)Request::input('incident_id');
            if ($requested>0) { foreach ($sarIncidents as $incident) { if ((int)$incident['id']===$requested) { $sarIncidentId=$requested; break; } }
                if ($sarIncidentId===null) throw new HttpException(403,'You cannot view Search and Rescue data for that incident.');
            }
        }        $features=match($workspace){
            'combined'=>MapData::features(),
            'facilities'=>MapData::features(['hydrant']),
            'incidents'=>MapData::features(['road_closure']),
            'sar'=>$sarIncidentId===null ? [] : MapData::features(['search_area','search_track','hazard','resource','other'], true, $sarIncidentId),
            'public'=>MapData::features(['road_closure']),
            default=>[],
        };
        $renderFeatures=MapData::renderFeatures($features);
        $incidents=in_array($workspace,['combined','incidents'],true)?MapData::incidents():[];
        $damageAssessments=in_array($workspace,['combined','incidents'],true)?MapData::damageAssessments():[];
        $weatherAlerts=in_array($workspace,['combined','incidents','public'],true)?MapData::weatherAlerts():['available'=>false,'stale'=>false,'features'=>[]];
        $ohgoTraffic=in_array($workspace,['combined','incidents','public'],true)?MapData::ohgoTraffic():['available'=>false,'enabled'=>false,'stale'=>false,'last_success_at'=>'','features'=>[]];
        $categories=MapData::categories();
        $settings=$this->mapSettings();
        $gisSources=[];
        if($workspace==='gis')$gisSources=Database::connection()->query("SELECT catalog_key,display_name FROM gis_snapshot_sources WHERE active_run_id IS NOT NULL ORDER BY display_name,id")->fetchAll();
        View::renderModule('operational-map','index',compact('workspace','facilities','features','renderFeatures','incidents','damageAssessments','weatherAlerts','ohgoTraffic','categories','settings','gisSources','sarIncidents','sarIncidentId'));
    }

    public function settings(): void
    {
        $this->requireSiteSettings();
        $settings=$this->mapSettings();
        $facilities=MapData::editableFacilities();
        View::renderModule('operational-map','settings',compact('settings','facilities'));
    }

    public function saveSettings(): void
    {
        $this->requireSiteSettings();
        Csrf::verify();
        $basemapEnabled=Request::input('basemap_enabled')==='1';
        $style=trim((string)Request::input('openfreemap_style'));
        $maxZoom=(int)Request::input('max_zoom');
        $defaultLatitude=$this->coordinate(Request::input('default_latitude'),-90,90);
        $defaultLongitude=$this->coordinate(Request::input('default_longitude'),-180,180);
        $defaultZoom=(int)Request::input('default_zoom');
        if(($defaultLatitude===null)!==($defaultLongitude===null))throw new HttpException(422,'Enter both default coordinates, or leave both blank.');
        if(!array_key_exists($style,$this->openFreeMapStyles()))throw new HttpException(422,'Choose an available OpenFreeMap style.');
        if($maxZoom<1||$maxZoom>22||$defaultZoom<1||$defaultZoom>$maxZoom)throw new HttpException(422,'Choose a default zoom between 1 and the configured maximum zoom.');
        $userId=(int)Auth::user()['id'];
        foreach([
            'mapping.basemap_enabled'=>$basemapEnabled?'1':'0','mapping.openfreemap_style'=>$style,'mapping.max_zoom'=>(string)$maxZoom,
            'mapping.default_latitude'=>$defaultLatitude===null?'':(string)$defaultLatitude,
            'mapping.default_longitude'=>$defaultLongitude===null?'':(string)$defaultLongitude,
            'mapping.default_zoom'=>(string)$defaultZoom,
        ] as $key=>$value)Settings::set($key,$value,$userId);
        Audit::log('mapping.settings_saved','module',null,['provider'=>'openfreemap','basemap_enabled'=>$basemapEnabled,'style'=>$style,'max_zoom'=>$maxZoom,'default_coordinates'=>$defaultLatitude!==null]);
        Session::flash('success','Operational map settings saved.');
        Url::redirect('admin/operational-map');
    }

    private function requireSiteSettings(): void
    {
        Auth::requirePermission('mapping.manage');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Shared map display settings require the Site Administration workspace. Agency map workspaces remain available under Maps.');
    }

    private function mapSettings(): array
    {
        return MapData::displaySettings();
    }

    private function openFreeMapStyles(): array
    {
        return ['liberty'=>'Liberty','positron'=>'Positron','bright'=>'Bright','dark'=>'Dark','fiord'=>'Fiord'];
    }

    private function coordinate(mixed $value,float $minimum,float $maximum): ?float
    {
        $value=trim((string)$value);if($value==='')return null;if(!is_numeric($value))throw new HttpException(422,'Coordinates must be numeric.');
        $coordinate=(float)$value;if(!is_finite($coordinate)||$coordinate<$minimum||$coordinate>$maximum)throw new HttpException(422,'A coordinate is outside the permitted range.');
        return round($coordinate,7);
    }
}
