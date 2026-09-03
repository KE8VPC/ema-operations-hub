<?php
declare(strict_types=1);

namespace Modules\SituationalAwareness\Controllers;

use App\Core\Request;
use App\Core\View;
use Modules\SituationalAwareness\DashboardRepository;

final class DashboardController
{
    public function index(): void
    {
        $dashboard=DashboardRepository::visible(trim((string)Request::input('dashboard')));
        $this->securityHeaders($dashboard);
        View::renderModule('situational-awareness','index',compact('dashboard'));
    }

    public function wallboard(): void
    {
        $dashboard=DashboardRepository::visible(trim((string)Request::input('dashboard')));
        $this->securityHeaders($dashboard);
        View::renderModule('situational-awareness','wallboard',compact('dashboard'),'wallboard');
    }

    private function securityHeaders(?array $dashboard):void
    {
        $hosts=[];foreach($dashboard['tiles']??[] as $tile)foreach($tile['sources']??[] as $source){$host=strtolower((string)($source['source_host']??''));if($host!==''&&preg_match('/^[a-z0-9.-]+$/',$host))$hosts[]='https://'.$host;}
        $external=implode(' ',array_unique($hosts));$external=$external!==''?' '.$external:'';
        header("Content-Security-Policy: default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data:$external; media-src 'self'$external; frame-src 'self'$external; connect-src 'self'");
        header('Referrer-Policy: no-referrer');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header('X-Content-Type-Options: nosniff');
    }
}
