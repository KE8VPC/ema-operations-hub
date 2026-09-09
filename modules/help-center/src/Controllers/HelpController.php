<?php
declare(strict_types=1);
namespace Modules\HelpCenter\Controllers;
use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
final class HelpController
{
    public function index(): void
    {
        $this->render(false);
    }

    public function report(): void
    {
        Auth::requirePermission('help-center.print');
        $this->render(true);
    }

    private function render(bool $print): void
    {
        Auth::requirePermission('help-center.view');
        $input = Request::input('q', '');
        $query = is_string($input) ? mb_substr(trim($input), 0, 200) : '';
        $guides = require dirname(__DIR__, 2).'/guides.php';
        $guides = array_values(array_filter($guides, static function(array $guide) use ($query): bool {
            if ($guide['permission'] !== '' && !Auth::can($guide['permission'])) return false;
            return $query === '' || mb_stripos($guide['title'].' '.implode(' ', $guide['steps']), $query) !== false;
        }));
        View::renderModule('help-center', $print ? 'report' : 'index', compact('guides', 'query'), $print ? 'print' : 'app');
    }
}
