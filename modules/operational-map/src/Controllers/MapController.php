<?php
declare(strict_types=1);

namespace Modules\OperationalMap\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Settings;
use App\Core\Url;
use App\Core\View;

final class MapController
{
    public function index(): void
    {
        $pdo=Database::connection();
        $organizationIds=AgencyScope::organizationIds();
        $membershipIds=array_fill_keys($organizationIds,true);
        $rows=$pdo->query("SELECT f.id,f.organization_id,f.name,f.station_number,f.facility_type,f.address_line1,f.address_line2,f.city,f.county,f.state,f.postal_code,f.phone,f.latitude,f.longitude,f.map_visibility,f.is_primary,o.name organization_name,o.type organization_type,o.is_external FROM organization_facilities f JOIN organizations o ON o.id=f.organization_id WHERE f.is_active=1 AND o.is_active=1 AND f.latitude IS NOT NULL AND f.longitude IS NOT NULL AND f.map_visibility<>'hidden' ORDER BY o.name,f.is_primary DESC,f.name")->fetchAll();
        $facilities=[];
        foreach($rows as $row){
            if($row['map_visibility']==='organization'&&!Auth::isSystemAdmin()&&!isset($membershipIds[(int)$row['organization_id']]))continue;
            $latitude=(float)$row['latitude'];$longitude=(float)$row['longitude'];
            if($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180)continue;
            $facilities[]=[
                'id'=>(int)$row['id'],'organization_id'=>(int)$row['organization_id'],'organization'=>$row['organization_name'],
                'organization_type'=>$row['organization_type'],'name'=>$row['name'],'station_number'=>$row['station_number'],
                'facility_type'=>$row['facility_type'],'address'=>trim(implode(', ',array_filter([$row['address_line1'],$row['address_line2'],$row['city'],$row['county'],$row['state'],$row['postal_code']]))),
                'phone'=>$row['phone'],'latitude'=>$latitude,'longitude'=>$longitude,'visibility'=>$row['map_visibility'],
                'is_primary'=>(bool)$row['is_primary'],'is_external'=>(bool)$row['is_external'],
            ];
        }
        $settings=$this->mapSettings();
        View::renderModule('operational-map','index',compact('facilities','settings'));
    }

    public function settings(): void
    {
        $settings=$this->mapSettings();
        View::renderModule('operational-map','settings',compact('settings'));
    }

    public function saveSettings(): void
    {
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

    private function mapSettings(): array
    {
        $styles=$this->openFreeMapStyles();
        $style=(string)Settings::get('mapping.openfreemap_style','liberty');
        if(!isset($styles[$style]))$style='liberty';
        return [
            'provider'=>'openfreemap','basemap_enabled'=>(string)Settings::get('mapping.basemap_enabled','1')==='1',
            'openfreemap_style'=>$style,'style_url'=>'https://tiles.openfreemap.org/styles/'.$style,
            'styles'=>$styles,
            'max_zoom'=>min(22,max(1,(int)Settings::get('mapping.max_zoom','19'))),
            'default_latitude'=>(string)Settings::get('mapping.default_latitude',''),
            'default_longitude'=>(string)Settings::get('mapping.default_longitude',''),
            'default_zoom'=>min(22,max(1,(int)Settings::get('mapping.default_zoom','9'))),
        ];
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
