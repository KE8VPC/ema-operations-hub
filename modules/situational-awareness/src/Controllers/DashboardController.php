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
    public function wind():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $tile=DashboardRepository::tile((int)Request::input('tile'));$dashboard=$tile?DashboardRepository::find((int)$tile['dashboard_id']):null;
        if(!$tile||($tile['tile_type']??'')!=='wind_conditions'||empty($tile['is_enabled'])||!$dashboard||empty($dashboard['is_enabled'])||!DashboardRepository::canAccess($dashboard))throw new \App\Core\HttpException(404,'Wind tile not found.');
        header('Cache-Control: private, no-store');header('Content-Type: text/html; charset=utf-8');View::renderModulePartial('situational-awareness','wind-content',compact('tile'));
    }
    public function riverGauges():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $tile=DashboardRepository::tile((int)Request::input('tile'));$dashboard=$tile?DashboardRepository::find((int)$tile['dashboard_id']):null;
        if(!$tile||!in_array($tile['tile_type'],['river_gauges','river_graph'],true)||!$tile['is_enabled']||!$dashboard||!$dashboard['is_enabled']||!DashboardRepository::canAccess($dashboard))throw new \App\Core\HttpException(404,'River monitoring tile not found.');
        header('Cache-Control: no-store, private');header('Content-Type: text/html; charset=UTF-8');if($tile['tile_type']==='river_graph'){$riverData=\Modules\SituationalAwareness\RiverMonitor::graph(!empty($tile['organization_id'])?(int)$tile['organization_id']:null,\Modules\SituationalAwareness\RiverMonitor::selected((int)$tile['id']),\Modules\SituationalAwareness\RiverMonitor::hours((int)$tile['id']));View::renderModulePartial('situational-awareness','river-graph-content',compact('riverData'));return;}$riverData=\Modules\SituationalAwareness\RiverMonitor::current(!empty($tile['organization_id'])?(int)$tile['organization_id']:null,\Modules\SituationalAwareness\RiverMonitor::selected((int)$tile['id']));View::renderModulePartial('situational-awareness','river-content',compact('riverData'));
    }
    public function rss():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $tile=DashboardRepository::tileWithSources((int)Request::input('tile'),true);
        if(!$tile||($tile['tile_type']??'')!=='rss_feed'||empty($tile['is_enabled']))throw new \App\Core\HttpException(404,'RSS tile not found.');
        header('Cache-Control: no-store, private');header('Content-Type: application/json');
        echo json_encode(\Modules\SituationalAwareness\RssFeed::tile($tile),JSON_THROW_ON_ERROR);
    }
    public function callVolume():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $tile=DashboardRepository::tile((int)Request::input('tile'));
        if(!$tile||($tile['tile_type']??'')!=='call_volume'||empty($tile['is_enabled']))throw new \App\Core\HttpException(404,'Call-volume tile not found.');
        header('Cache-Control: no-store, private');header('Content-Type: application/json');
        echo json_encode(\Modules\SituationalAwareness\OperationalMetrics::callVolume(!empty($tile['organization_id'])?(int)$tile['organization_id']:null),JSON_THROW_ON_ERROR);
    }
    public function roadClosures():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $tile=DashboardRepository::tile((int)Request::input('tile'));
        if(!$tile||($tile['tile_type']??'')!=='road_closures'||empty($tile['is_enabled']))throw new \App\Core\HttpException(404,'Road-closure tile not found.');
        header('Cache-Control: no-store, private');header('Content-Type: application/json');
        echo json_encode(\Modules\SituationalAwareness\OperationalMetrics::roadClosures(!empty($tile['organization_id'])?(int)$tile['organization_id']:null),JSON_THROW_ON_ERROR);
    }
    public function agencyActivity():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $tile=DashboardRepository::tile((int)Request::input('tile'));
        if(!$tile||($tile['tile_type']??'')!=='agency_activity'||empty($tile['is_enabled']))throw new \App\Core\HttpException(404,'Agency-activity tile not found.');
        header('Cache-Control: no-store, private');header('Content-Type: application/json');
        echo json_encode(\Modules\SituationalAwareness\OperationalMetrics::agencyActivity((string)($tile['metric_period']??'month'),(int)($tile['ranking_limit']??3)),JSON_THROW_ON_ERROR);
    }
    public function activeUsers():void
    {
        if(!Auth::can('situational_awareness.view')&&!Auth::can('situational_awareness.wallboard'))throw new \App\Core\HttpException(403,'Dashboard access required.');
        $tile=DashboardRepository::tile((int)Request::input('tile'));
        if(!$tile||($tile['tile_type']??'')!=='active_users'||empty($tile['is_enabled']))throw new \App\Core\HttpException(404,'Active-users tile not found.');
        header('Cache-Control: no-store, private');header('Content-Type: application/json');
        echo json_encode(\Modules\SituationalAwareness\OperationalMetrics::activeUsers(!empty($tile['organization_id'])?(int)$tile['organization_id']:null,(int)($tile['active_minutes']??15)),JSON_THROW_ON_ERROR);
    }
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
        // YouTube requires an origin referrer to identify the embedding client.
        // Cross-origin requests receive only the site origin, never its path or query.
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header('X-Content-Type-Options: nosniff');
    }
}
