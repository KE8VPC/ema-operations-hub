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
        View::renderModule('situational-awareness','index',compact('dashboard'));
    }

    public function wallboard(): void
    {
        $dashboard=DashboardRepository::visible(trim((string)Request::input('dashboard')));
        View::renderModule('situational-awareness','wallboard',compact('dashboard'),'wallboard');
    }
}
