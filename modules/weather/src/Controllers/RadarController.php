<?php
declare(strict_types=1);
namespace Modules\Weather\Controllers;

use App\Core\{AgencyModules,AgencyWorkspace,Audit,Auth,Csrf,HttpException,Request,Session,SingleAgencyMode,Url,View,WeatherPreferences};
use Modules\Weather\RadarSources;

final class RadarController
{
    public function __construct()
    {
        \App\Core\ModuleRegistry::requireActive('weather');
    }

    private function organization(bool $manage = false): int
    {
        Auth::requirePermission($manage ? 'agency_admin.manage' : 'weather.view');
        AgencyModules::requireForUser('weather');
        $organization = SingleAgencyMode::organizationId();
        SingleAgencyMode::requireOrganization($organization);
        if (!AgencyModules::allows('weather', $organization) || ($manage && !AgencyWorkspace::canManage($organization))) {
            throw new HttpException(403, 'Weather is not available for this account.');
        }
        return $organization;
    }

    public function index(): void
    {
        $sources = RadarSources::forOrganization($this->organization());
        $selection = Request::input('source', '0');
        $radarSelection = is_string($selection) && ctype_digit($selection) ? (int)$selection : 0;
        if (!isset($sources[$radarSelection])) $radarSelection = 0;
        View::renderModule('weather', 'radar', compact('sources','radarSelection'));
    }

    public function settings(): void
    {
        $sources = RadarSources::forOrganization($this->organization(true));
        View::renderModule('weather', 'radar-settings', compact('sources'));
    }

    public function save(): void
    {
        $organization = $this->organization(true);
        Csrf::verify();
        $sources = RadarSources::validate(Request::input('sources', []));
        WeatherPreferences::save($organization, 'radar', ['sources'=>$sources], (int)Auth::realUser()['id']);
        Audit::log('weather.radar_sources_saved', 'organization', $organization, ['source_count'=>count($sources)]);
        Session::flash('success', 'Radar sources saved.');
        Url::redirect('agency-admin/weather/radar');
    }
}
