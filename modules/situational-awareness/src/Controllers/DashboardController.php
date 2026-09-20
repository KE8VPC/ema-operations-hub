<?php
declare(strict_types=1);

namespace Modules\SituationalAwareness\Controllers;

use App\Core\Auth;
use App\Core\EocStatus;
use App\Core\Request;
use App\Core\Settings;
use App\Core\View;
use Modules\SituationalAwareness\DashboardRepository;

final class DashboardController
{
    public function incidentSummary():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $period=(string)Request::input('period');
        if(!isset(\Modules\SituationalAwareness\IncidentSummary::TYPES[$period]))throw new \App\Core\HttpException(422,'Select a valid incident period.');
        header('Cache-Control: no-store, private');header('Content-Type: application/json');
        echo json_encode(\Modules\SituationalAwareness\IncidentSummary::current($period),JSON_THROW_ON_ERROR);
    }
    public function index(): void
    {
        $dashboard=DashboardRepository::visible(trim((string)Request::input('dashboard')));
        $dashboards=DashboardRepository::active();
        $formalStatus=$this->formalStatus();
        $this->securityHeaders($dashboard);
        View::renderModule('situational-awareness','index',compact('dashboard','dashboards','formalStatus'));
    }

    public function wallboard(): void
    {
        $dashboard=DashboardRepository::visible(trim((string)Request::input('dashboard')));
        $formalStatus=$this->formalStatus();
        $this->securityHeaders($dashboard);
        View::renderModule('situational-awareness','wallboard',compact('dashboard','formalStatus'),'wallboard');
    }

    private function formalStatus():?array
    {
        if(!Auth::can('eoc_status.view'))return null;
        $organizationId=(int)Settings::get('public_home.organization_id','');
        return $organizationId>0?EocStatus::internalForOrganization($organizationId):null;
    }

    private function securityHeaders(?array $dashboard):void
    {
        header('Cache-Control: no-store, private');
        $hosts=[];foreach($dashboard['tiles']??[] as $tile)foreach($tile['sources']??[] as $source){$host=strtolower((string)($source['source_host']??''));if($host!==''&&preg_match('/^[a-z0-9.-]+$/',$host))$hosts[]='https://'.$host;}
        $external=implode(' ',array_unique($hosts));$external=$external!==''?' '.$external:'';
        header("Content-Security-Policy: default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data:$external; media-src 'self'$external; frame-src 'self'$external; connect-src 'self'");
        header('Referrer-Policy: no-referrer');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header('X-Content-Type-Options: nosniff');
    }
}
